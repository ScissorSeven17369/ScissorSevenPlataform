<?php
/**
 * Sistema de autenticacion
 * 
 * Maneja el registro, inicio de sesion, cierre de sesion,
 * recuperacion de contrasena, y validacion de usuarios.
 * Utiliza password_hash()/password_verify() y PDO.
 */

class Auth {
    private static $db = null;

    /**
     * Obtiene la conexion a la base de datos
     */
    private static function getDB(): PDO {
        if (self::$db === null) {
            self::$db = Database::obtenerInstancia()->getConexion();
        }
        return self::$db;
    }

    /**
     * Registra un nuevo usuario
     * 
     * @param array $datos  nombre, email, password
     * @return array  ['exito' => bool, 'mensaje' => string, 'usuario_id' => int|null]
     */
    public static function registrar(array $datos): array {
        $nombre   = trim($datos['nombre'] ?? '');
        $email    = trim($datos['email'] ?? '');
        $password = $datos['password'] ?? '';

        // Validaciones del lado del servidor
        if (empty($nombre) || empty($email) || empty($password)) {
            return ['exito' => false, 'mensaje' => 'Todos los campos son obligatorios.'];
        }

        if (!validar_email($email)) {
            return ['exito' => false, 'mensaje' => 'El formato del email no es valido.'];
        }

        if (strlen($nombre) < 2 || strlen($nombre) > 100) {
            return ['exito' => false, 'mensaje' => 'El nombre debe tener entre 2 y 100 caracteres.'];
        }

        if (strlen($password) < 6) {
            return ['exito' => false, 'mensaje' => 'La contrasena debe tener al menos 6 caracteres.'];
        }

        try {
            $db = self::getDB();

            // Verificar si el email ya existe
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                return ['exito' => false, 'mensaje' => 'El email ya esta registrado.'];
            }

            // Encriptar contrasena con password_hash()
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insertar usuario
            $stmt = $db->prepare(
                "INSERT INTO usuarios (rol_id, nombre, email, password) VALUES (2, ?, ?, ?)"
            );
            $stmt->execute([$nombre, $email, $password_hash]);
            $usuario_id = (int)$db->lastInsertId();

            // Crear configuracion por defecto para el usuario
            $stmt = $db->prepare(
                "INSERT INTO configuracion_usuario (usuario_id) VALUES (?)"
            );
            $stmt->execute([$usuario_id]);

            return [
                'exito'      => true,
                'mensaje'    => 'Cuenta creada exitosamente.',
                'usuario_id' => $usuario_id
            ];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al registrar. Intente nuevamente.'];
        }
    }

    /**
     * Inicia sesion de usuario
     * 
     * @param string $email
     * @param string $password
     * @param bool   $recordar  Cookie de sesion persistente
     * @return array  ['exito' => bool, 'mensaje' => string]
     */
    public static function login(string $email, string $password, bool $recordar = false): array {
        if (empty($email) || empty($password)) {
            return ['exito' => false, 'mensaje' => 'Todos los campos son obligatorios.'];
        }

        try {
            $db = self::getDB();

            // Buscar usuario por email
            $stmt = $db->prepare(
                "SELECT u.*, r.nombre as rol_nombre 
                 FROM usuarios u 
                 JOIN roles r ON u.rol_id = r.id 
                 WHERE u.email = ? AND u.activo = 1"
            );
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if (!$usuario || !password_verify($password, $usuario['password'])) {
                return ['exito' => false, 'mensaje' => 'Credenciales incorrectas.'];
            }

            // Regenerar ID de sesion por seguridad
            session_regenerate_id(true);

            // Guardar datos del usuario en sesion
            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email']  = $usuario['email'];
            $_SESSION['usuario_avatar'] = $usuario['avatar'];
            $_SESSION['rol']           = $usuario['rol_nombre'];
            $_SESSION['rol_id']        = $usuario['rol_id'];
            $_SESSION['logged_in']     = true;

            // Actualizar ultimo acceso
            $stmt = $db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
            $stmt->execute([$usuario['id']]);

            // Recordar sesion con cookie segura
            if ($recordar) {
                $token = bin2hex(random_bytes(64));
                $expiracion = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);

                $stmt = $db->prepare(
                    "INSERT INTO sesiones (usuario_id, token, ip_address, user_agent, expiracion) 
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([
                    $usuario['id'],
                    hash('sha256', $token),
                    obtener_ip(),
                    obtener_user_agent(),
                    $expiracion
                ]);

                setcookie('remember_token', $token, time() + SESSION_LIFETIME, '/', '', false, true);
            }

            return ['exito' => true, 'mensaje' => 'Inicio de sesion exitoso.'];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al iniciar sesion. Intente nuevamente.'];
        }
    }

    /**
     * Cierra la sesion del usuario
     */
    public static function logout(): void {
        // Eliminar cookie de sesion persistente
        if (isset($_COOKIE['remember_token'])) {
            try {
                $db = self::getDB();
                $token = hash('sha256', $_COOKIE['remember_token']);
                $stmt = $db->prepare("DELETE FROM sesiones WHERE token = ?");
                $stmt->execute([$token]);
            } catch (PDOException $e) {
                // Continuar con el cierre de sesion
            }

            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }

        // Destruir sesion
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    /**
     * Intenta autenticar mediante cookie de sesion persistente
     */
    public static function intentarRecordarSesion(): void {
        if (esta_logueado()) return;

        if (isset($_COOKIE['remember_token'])) {
            try {
                $db = self::getDB();
                $token = hash('sha256', $_COOKIE['remember_token']);

                $stmt = $db->prepare(
                    "SELECT s.usuario_id, u.nombre, u.email, u.avatar, u.rol_id, r.nombre as rol_nombre
                     FROM sesiones s
                     JOIN usuarios u ON s.usuario_id = u.id
                     JOIN roles r ON u.rol_id = r.id
                     WHERE s.token = ? AND s.activo = 1 AND s.expiracion > NOW() AND u.activo = 1"
                );
                $stmt->execute([$token]);
                $usuario = $stmt->fetch();

                if ($usuario) {
                    session_regenerate_id(true);

                    $_SESSION['usuario_id']    = $usuario['usuario_id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_email']  = $usuario['email'];
                    $_SESSION['usuario_avatar'] = $usuario['avatar'];
                    $_SESSION['rol']           = $usuario['rol_nombre'];
                    $_SESSION['rol_id']        = $usuario['rol_id'];
                    $_SESSION['logged_in']     = true;

                    // Actualizar ultimo acceso
                    $stmt = $db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
                    $stmt->execute([$usuario['usuario_id']]);
                }
            } catch (PDOException $e) {
                // No hacer nada si falla
            }
        }
    }

    /**
     * Solicita recuperacion de contrasena
     * 
     * @param string $email
     * @return array  ['exito' => bool, 'mensaje' => string]
     */
    public static function solicitarRecuperacion(string $email): array {
        if (empty($email) || !validar_email($email)) {
            return ['exito' => false, 'mensaje' => 'Email no valido.'];
        }

        try {
            $db = self::getDB();

            // Verificar que el email exista
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ? AND activo = 1");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if (!$usuario) {
                // No revelar si el email existe o no por seguridad
                return ['exito' => true, 'mensaje' => 'Si el email existe, recibiras instrucciones.'];
            }

            // Generar token unico
            $token = bin2hex(random_bytes(48));
            $expiracion = date('Y-m-d H:i:s', time() + 3600); // 1 hora

            // Invalidar tokens anteriores
            $stmt = $db->prepare(
                "UPDATE tokens_recuperacion SET usado = 1 WHERE usuario_id = ? AND tipo = 'password'"
            );
            $stmt->execute([$usuario['id']]);

            // Guardar nuevo token
            $stmt = $db->prepare(
                "INSERT INTO tokens_recuperacion (usuario_id, token, tipo, expiracion) 
                 VALUES (?, ?, 'password', ?)"
            );
            $stmt->execute([$usuario['id'], hash('sha256', $token), $expiracion]);

            // En un entorno real, enviar email con el token
            // Por ahora, redireccionar con el token en la URL (para desarrollo)
            // En produccion se debe enviar por email

            return [
                'exito' => true,
                'mensaje' => 'Si el email existe, recibiras instrucciones.',
                'token' => $token  // Solo para desarrollo
            ];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al procesar la solicitud.'];
        }
    }

    /**
     * Restablece la contrasena usando un token valido
     */
    public static function restablecerPassword(string $token, string $password): array {
        if (empty($token) || empty($password)) {
            return ['exito' => false, 'mensaje' => 'Datos incompletos.'];
        }

        if (strlen($password) < 6) {
            return ['exito' => false, 'mensaje' => 'La contrasena debe tener al menos 6 caracteres.'];
        }

        try {
            $db = self::getDB();

            // Buscar token valido
            $stmt = $db->prepare(
                "SELECT id, usuario_id FROM tokens_recuperacion 
                 WHERE token = ? AND tipo = 'password' AND usado = 0 AND expiracion > NOW()"
            );
            $stmt->execute([hash('sha256', $token)]);
            $token_data = $stmt->fetch();

            if (!$token_data) {
                return ['exito' => false, 'mensaje' => 'Token invalido o expirado.'];
            }

            // Actualizar contrasena
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->execute([$password_hash, $token_data['usuario_id']]);

            // Marcar token como usado
            $stmt = $db->prepare("UPDATE tokens_recuperacion SET usado = 1 WHERE id = ?");
            $stmt->execute([$token_data['id']]);

            // Invalidar sesiones existentes
            $stmt = $db->prepare("DELETE FROM sesiones WHERE usuario_id = ?");
            $stmt->execute([$token_data['usuario_id']]);

            return ['exito' => true, 'mensaje' => 'Contrasena actualizada exitosamente.'];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al restablecer la contrasena.'];
        }
    }

    /**
     * Cambia la contrasena del usuario actual
     */
    public static function cambiarPassword(int $usuario_id, string $password_actual, string $password_nueva): array {
        if (empty($password_actual) || empty($password_nueva)) {
            return ['exito' => false, 'mensaje' => 'Todos los campos son obligatorios.'];
        }

        if (strlen($password_nueva) < 6) {
            return ['exito' => false, 'mensaje' => 'La nueva contrasena debe tener al menos 6 caracteres.'];
        }

        try {
            $db = self::getDB();

            // Verificar contrasena actual
            $stmt = $db->prepare("SELECT password FROM usuarios WHERE id = ?");
            $stmt->execute([$usuario_id]);
            $usuario = $stmt->fetch();

            if (!$usuario || !password_verify($password_actual, $usuario['password'])) {
                return ['exito' => false, 'mensaje' => 'La contrasena actual es incorrecta.'];
            }

            // Actualizar contrasena
            $password_hash = password_hash($password_nueva, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->execute([$password_hash, $usuario_id]);

            // Invalidar otras sesiones (excepto la actual)
            $stmt = $db->prepare("DELETE FROM sesiones WHERE usuario_id = ?");
            $stmt->execute([$usuario_id]);

            return ['exito' => true, 'mensaje' => 'Contrasena actualizada exitosamente.'];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al cambiar la contrasena.'];
        }
    }

    /**
     * Obtiene los datos del usuario actual
     */
    public static function obtenerUsuario(int $usuario_id): ?array {
        try {
            $db = self::getDB();
            $stmt = $db->prepare(
                "SELECT u.*, r.nombre as rol_nombre 
                 FROM usuarios u 
                 JOIN roles r ON u.rol_id = r.id 
                 WHERE u.id = ?"
            );
            $stmt->execute([$usuario_id]);
            return $stmt->fetch() ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Actualiza el perfil del usuario
     */
    public static function actualizarPerfil(int $usuario_id, array $datos): array {
        try {
            $db = self::getDB();

            if (!empty($datos['nombre'])) {
                $stmt = $db->prepare("UPDATE usuarios SET nombre = ? WHERE id = ?");
                $stmt->execute([trim($datos['nombre']), $usuario_id]);
                $_SESSION['usuario_nombre'] = trim($datos['nombre']);
            }

            if (!empty($datos['email'])) {
                if (!validar_email($datos['email'])) {
                    return ['exito' => false, 'mensaje' => 'Email no valido.'];
                }
                // Verificar que el email no este en uso
                $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
                $stmt->execute([$datos['email'], $usuario_id]);
                if ($stmt->fetch()) {
                    return ['exito' => false, 'mensaje' => 'El email ya esta en uso.'];
                }
                $stmt = $db->prepare("UPDATE usuarios SET email = ? WHERE id = ?");
                $stmt->execute([$datos['email'], $usuario_id]);
                $_SESSION['usuario_email'] = $datos['email'];
            }

            return ['exito' => true, 'mensaje' => 'Perfil actualizado.'];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al actualizar el perfil.'];
        }
    }
}
