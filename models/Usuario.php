<?php
/**
 * Modelo Usuario
 * 
 * Gestiona las operaciones relacionadas con los usuarios:
 * consultas, actualizacion de perfil, avatar, y estadisticas.
 */

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::obtenerInstancia();
    }

    /**
     * Obtiene un usuario por su ID
     */
    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->preparar(
            "SELECT u.*, r.nombre as rol_nombre 
             FROM usuarios u 
             JOIN roles r ON u.rol_id = r.id 
             WHERE u.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Obtiene todos los usuarios (para admin)
     */
    public function obtenerTodos(string $orden = 'created_at DESC', int $limite = 50, int $offset = 0): array {
        $stmt = $this->db->preparar(
            "SELECT u.*, r.nombre as rol_nombre 
             FROM usuarios u 
             JOIN roles r ON u.rol_id = r.id 
             ORDER BY {$orden} 
             LIMIT ? OFFSET ?"
        );
        $stmt->execute([$limite, $offset]);
        return $stmt->fetchAll();
    }

    /**
     * Actualiza el avatar del usuario
     */
    public function actualizarAvatar(int $usuario_id, string $avatar): bool {
        $stmt = $this->db->preparar("UPDATE usuarios SET avatar = ? WHERE id = ?");
        $resultado = $stmt->execute([$avatar, $usuario_id]);
        if ($resultado) {
            $_SESSION['usuario_avatar'] = $avatar;
        }
        return $resultado;
    }

    /**
     * Obtiene el total de usuarios registrados
     */
    public function contarUsuarios(): int {
        $stmt = $this->db->preparar("SELECT COUNT(*) as total FROM usuarios");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Obtiene usuarios activos (conectados en las ultimas 24h)
     */
    public function contarUsuariosActivos(): int {
        $stmt = $this->db->preparar(
            "SELECT COUNT(*) as total FROM usuarios 
             WHERE ultimo_acceso >= DATE_SUB(NOW(), INTERVAL 24 HOUR)"
        );
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Obtiene los favoritos del usuario
     */
    public function obtenerFavoritos(int $usuario_id): array {
        $stmt = $this->db->preparar(
            "SELECT f.*, e.titulo, e.numero, e.miniatura, e.duracion,
                    t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM favoritos f
             JOIN episodios e ON f.episodio_id = e.id
             JOIN temporadas t ON e.temporada_id = t.id
             WHERE f.usuario_id = ?
             ORDER BY f.created_at DESC"
        );
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene el historial del usuario
     */
    public function obtenerHistorial(int $usuario_id, int $limite = 20): array {
        $stmt = $this->db->preparar(
            "SELECT h.*, e.titulo, e.numero, e.miniatura, e.duracion,
                    t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM historial h
             JOIN episodios e ON h.episodio_id = e.id
             JOIN temporadas t ON e.temporada_id = t.id
             WHERE h.usuario_id = ?
             ORDER BY h.created_at DESC
             LIMIT ?"
        );
        $stmt->execute([$usuario_id, $limite]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene "continuar viendo" del usuario
     */
    public function obtenerContinuarViendo(int $usuario_id): array {
        $stmt = $this->db->preparar(
            "SELECT cv.*, e.titulo, e.numero, e.miniatura, e.duracion, e.archivo_video,
                    t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM continuar_viendo cv
             JOIN episodios e ON cv.episodio_id = e.id
             JOIN temporadas t ON cv.temporada_id = t.id
             WHERE cv.usuario_id = ? AND cv.completado = 0
             ORDER BY cv.updated_at DESC
             LIMIT 10"
        );
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene la configuracion del usuario
     */
    public function obtenerConfiguracion(int $usuario_id): ?array {
        $stmt = $this->db->preparar(
            "SELECT * FROM configuracion_usuario WHERE usuario_id = ?"
        );
        $stmt->execute([$usuario_id]);
        $config = $stmt->fetch();
        if (!$config) {
            $stmt = $this->db->preparar("INSERT INTO configuracion_usuario (usuario_id) VALUES (?)");
            $stmt->execute([$usuario_id]);
            return [
                'modo_oscuro' => 0,
                'autoplay' => 1,
                'subtitulos' => 0,
                'idioma' => 'es'
            ];
        }
        return $config;
    }

    /**
     * Actualiza la configuracion del usuario
     */
    public function actualizarConfiguracion(int $usuario_id, array $config): bool {
        $stmt = $this->db->preparar(
            "UPDATE configuracion_usuario SET 
             modo_oscuro = ?, autoplay = ?, subtitulos = ?, idioma = ?
             WHERE usuario_id = ?"
        );
        return $stmt->execute([
            $config['modo_oscuro'] ?? 0,
            $config['autoplay'] ?? 1,
            $config['subtitulos'] ?? 0,
            $config['idioma'] ?? 'es',
            $usuario_id
        ]);
    }
}
