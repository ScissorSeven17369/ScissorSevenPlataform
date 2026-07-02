<?php
/**
 * Funciones globales de la aplicacion
 * 
 * Contiene funciones reutilizables para toda la plataforma:
 * sanitizacion, validacion, redireccion, generacion de tokens,
 * formateo de datos, y utilidades generales.
 */

/**
 * Sanitiza una cadena para prevenir XSS
 */
function h($string): string {
    return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Sanitiza un array completo recursivamente
 */
function sanitize_array(array $data): array {
    $sanitized = [];
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $sanitized[$key] = sanitize_array($value);
        } else {
            $sanitized[$key] = h($value);
        }
    }
    return $sanitized;
}

/**
 * Redirecciona a una URL
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Redirecciona a una ruta relativa
 */
function redirect_to(string $path): void {
    redirect(BASE_URL . '/' . ltrim($path, '/'));
}

/**
 * Genera un token CSRF y lo guarda en sesion
 */
function generar_token_csrf(): string {
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    $_SESSION['csrf_token_time'] = time();
    return $token;
}

/**
 * Obtiene el token CSRF actual o genera uno nuevo
 */
function obtener_token_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        return generar_token_csrf();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica un token CSRF
 */
function verificar_token_csrf(string $token): bool {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    // Token valido por 2 horas
    if (time() - $_SESSION['csrf_token_time'] > 7200) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Muestra un campo hidden con el token CSRF
 */
function campo_csrf(): string {
    return '<input type="hidden" name="csrf_token" value="' . obtener_token_csrf() . '">';
}

/**
 * Valida que el metodo de la request sea POST
 */
function es_post(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Valida que el metodo de la request sea GET
 */
function es_get(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Valida una direccion de email
 */
function validar_email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valida una URL
 */
function validar_url(string $url): bool {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Valida un numero entero
 */
function validar_int($valor, int $min = null, int $max = null): bool {
    if (!filter_var($valor, FILTER_VALIDATE_INT)) {
        return false;
    }
    if ($min !== null && $valor < $min) return false;
    if ($max !== null && $valor > $max) return false;
    return true;
}

/**
 * Obtiene el valor de un campo POST sanitizado
 */
function post(string $campo, $default = null) {
    return isset($_POST[$campo]) ? h(trim($_POST[$campo])) : $default;
}

/**
 * Obtiene el valor de un campo GET sanitizado
 */
function get(string $campo, $default = null) {
    return isset($_GET[$campo]) ? h(trim($_GET[$campo])) : $default;
}

/**
 * Obtiene el valor de un campo POST sin sanitizar (para contenido HTML)
 */
function post_raw(string $campo, $default = null) {
    return isset($_POST[$campo]) ? trim($_POST[$campo]) : $default;
}

/**
 * Muestra un mensaje flash y lo elimina de sesion
 */
function mensaje_flash(string $clave = 'mensaje'): ?string {
    if (isset($_SESSION[$clave])) {
        $mensaje = $_SESSION[$clave];
        unset($_SESSION[$clave]);
        return $mensaje;
    }
    return null;
}

/**
 * Guarda un mensaje flash en sesion
 */
function guardar_mensaje_flash(string $mensaje, string $clave = 'mensaje'): void {
    $_SESSION[$clave] = $mensaje;
}

/**
 * Muestra notificaciones flash con estilo
 */
 function mostrar_notificacion(string $mensaje, string $tipo = 'info'): string {
    $iconos = [
        'success' => 'check-circle',
        'error'   => 'exclamation-circle',
        'warning' => 'exclamation-triangle',
        'info'    => 'info-circle'
    ];
    $icono = $iconos[$tipo] ?? 'info-circle';
    return '<div class="notificacion notificacion-' . $tipo . '">
        <i class="fas fa-' . $icono . '"></i>
        <span>' . h($mensaje) . '</span>
        <button class="notificacion-cerrar" onclick="this.parentElement.remove()">&times;</button>
    </div>';
}

/**
 * Formatea una fecha legible
 */
function formatear_fecha(string $fecha, string $formato = 'd/m/Y'): string {
    $timestamp = strtotime($fecha);
    return $timestamp ? date($formato, $timestamp) : $fecha;
}

/**
 * Formatea el tiempo transcurrido (hace X minutos, etc)
 */
function tiempo_transcurrido(string $fecha): string {
    $timestamp = strtotime($fecha);
    $diferencia = time() - $timestamp;

    if ($diferencia < 60) return 'Ahora';
    if ($diferencia < 3600) return floor($diferencia / 60) . ' min';
    if ($diferencia < 86400) return floor($diferencia / 3600) . 'h';
    if ($diferencia < 2592000) return floor($diferencia / 86400) . 'd';
    if ($diferencia < 31536000) return floor($diferencia / 2592000) . 'mes';
    return floor($diferencia / 31536000) . 'a';
}

/**
 * Formatea la duracion de segundos a HH:MM:SS
 */
function formatear_duracion(int $segundos): string {
    $horas = floor($segundos / 3600);
    $minutos = floor(($segundos % 3600) / 60);
    $segs = $segundos % 60;

    if ($horas > 0) {
        return sprintf('%d:%02d:%02d', $horas, $minutos, $segs);
    }
    return sprintf('%d:%02d', $minutos, $segs);
}

/**
 * Formatea numeros (ej: 1500 -> 1.5K)
 */
function formatear_numero(int $numero): string {
    if ($numero >= 1000000) {
        return number_format($numero / 1000000, 1) . 'M';
    }
    if ($numero >= 1000) {
        return number_format($numero / 1000, 1) . 'K';
    }
    return number_format($numero);
}

/**
 * Genera un slug a partir de un texto
 */
function generar_slug(string $texto): string {
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9-]/', '-', $texto);
    $texto = preg_replace('/-+/', '-', $texto);
    return trim($texto, '-');
}

/**
 * Obtiene la IP real del usuario
 */
function obtener_ip(): string {
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Obtiene el User Agent
 */
function obtener_user_agent(): string {
    return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
}

/**
 * Verifica si el usuario esta logueado
 */
function esta_logueado(): bool {
    return isset($_SESSION['usuario_id']);
}

/**
 * Verifica si el usuario es administrador
 */
function es_admin(): bool {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrador';
}

/**
 * Verifica que el usuario esté autenticado, si no redirecciona
 */
function requiere_autenticacion(): void {
    if (!esta_logueado()) {
        guardar_mensaje_flash('Debes iniciar sesion para acceder a esta pagina.', 'error');
        redirect(BASE_URL . '/views/login.php');
    }
}

/**
 * Verifica que el usuario sea admin, si no redirecciona
 */
function requiere_admin(): void {
    requiere_autenticacion();
    if (!es_admin()) {
        guardar_mensaje_flash('No tienes permisos para acceder a esta pagina.', 'error');
        redirect(BASE_URL . '/index.php');
    }
}

/**
 * Obtiene la configuracion del sitio desde la base de datos
 */
function obtener_configuracion(string $clave, $default = null) {
    try {
        $db = Database::obtenerInstancia();
        $stmt = $db->preparar("SELECT valor FROM configuracion WHERE clave = ?");
        $stmt->execute([$clave]);
        $resultado = $stmt->fetch();
        return $resultado ? $resultado['valor'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Genera un nombre de archivo unico
 */
function generar_nombre_archivo(string $extension): string {
    return uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}

/**
 * Valida la extension de un archivo
 */
function validar_extension(string $archivo, array $extensiones_permitidas): bool {
    $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
    return in_array($extension, $extensiones_permitidas);
}

/**
 * Obtiene la extension de un archivo
 */
function obtener_extension(string $archivo): string {
    return strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
}
