<?php
/**
 * Modelo Comentario
 * 
 * Gestiona los comentarios de los episodios: CRUD, respuestas,
 * reportes, y moderacion.
 */

class Comentario {
    private $db;

    public function __construct() {
        $this->db = Database::obtenerInstancia();
    }

    /**
     * Obtiene comentarios de un episodio (principales, sin respuestas)
     */
    public function obtenerPorEpisodio(int $episodio_id): array {
        $stmt = $this->db->preparar(
            "SELECT c.*, u.nombre as usuario_nombre, u.avatar as usuario_avatar
             FROM comentarios c
             JOIN usuarios u ON c.usuario_id = u.id
             WHERE c.episodio_id = ? AND c.padre_id IS NULL AND c.activo = 1 AND c.moderado != 2
             ORDER BY c.created_at DESC"
        );
        $stmt->execute([$episodio_id]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene respuestas de un comentario
     */
    public function obtenerRespuestas(int $comentario_id): array {
        $stmt = $this->db->preparar(
            "SELECT c.*, u.nombre as usuario_nombre, u.avatar as usuario_avatar
             FROM comentarios c
             JOIN usuarios u ON c.usuario_id = u.id
             WHERE c.padre_id = ? AND c.activo = 1 AND c.moderado != 2
             ORDER BY c.created_at ASC"
        );
        $stmt->execute([$comentario_id]);
        return $stmt->fetchAll();
    }

    /**
     * Crea un comentario o respuesta
     */
    public function crear(int $episodio_id, int $usuario_id, string $contenido, ?int $padre_id = null): array {
        if (empty(trim($contenido))) {
            return ['exito' => false, 'mensaje' => 'El comentario no puede estar vacio.'];
        }

        if (strlen($contenido) > 2000) {
            return ['exito' => false, 'mensaje' => 'El comentario es demasiado largo (max 2000 caracteres).'];
        }

        try {
            $stmt = $this->db->preparar(
                "INSERT INTO comentarios (episodio_id, usuario_id, padre_id, contenido) 
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$episodio_id, $usuario_id, $padre_id, $contenido]);
            return ['exito' => true, 'id' => (int)$this->db->ultimoId()];
        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al publicar el comentario.'];
        }
    }

    /**
     * Elimina un comentario (solo el autor o admin)
     */
    public function eliminar(int $id, int $usuario_id, bool $es_admin = false): bool {
        if ($es_admin) {
            $stmt = $this->db->preparar("DELETE FROM comentarios WHERE id = ?");
            return $stmt->execute([$id]);
        }

        $stmt = $this->db->preparar(
            "DELETE FROM comentarios WHERE id = ? AND usuario_id = ?"
        );
        return $stmt->execute([$id, $usuario_id]);
    }

    /**
     * Reporta un comentario
     */
    public function reportar(int $id): bool {
        $stmt = $this->db->preparar("UPDATE comentarios SET reportado = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Aprueba un comentario (moderacion)
     */
    public function aprobar(int $id): bool {
        $stmt = $this->db->preparar("UPDATE comentarios SET moderado = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Rechaza un comentario (moderacion)
     */
    public function rechazar(int $id): bool {
        $stmt = $this->db->preparar("UPDATE comentarios SET moderado = 2 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Obtiene comentarios reportados (para admin)
     */
    public function obtenerReportados(): array {
        $stmt = $this->db->preparar(
            "SELECT c.*, u.nombre as usuario_nombre, e.titulo as episodio_titulo
             FROM comentarios c
             JOIN usuarios u ON c.usuario_id = u.id
             JOIN episodios e ON c.episodio_id = e.id
             WHERE c.reportado = 1
             ORDER BY c.created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene todos los comentarios (admin)
     */
    public function obtenerTodos(string $orden = 'created_at DESC', int $limite = 50): array {
        $stmt = $this->db->preparar(
            "SELECT c.*, u.nombre as usuario_nombre, e.titulo as episodio_titulo
             FROM comentarios c
             JOIN usuarios u ON c.usuario_id = u.id
             JOIN episodios e ON c.episodio_id = e.id
             ORDER BY {$orden}
             LIMIT ?"
        );
        $stmt->execute([$limite]);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta total de comentarios
     */
    public function contarComentarios(): int {
        $stmt = $this->db->preparar("SELECT COUNT(*) as total FROM comentarios");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }
}
