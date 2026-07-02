<?php
/**
 * Modelo Favorito
 * 
 * Gestiona los favoritos de los usuarios: agregar, eliminar,
 * y verificar estado.
 */

class Favorito {
    private $db;

    public function __construct() {
        $this->db = Database::obtenerInstancia();
    }

    /**
     * Agrega un episodio a favoritos
     */
    public function agregar(int $usuario_id, int $episodio_id): array {
        try {
            $stmt = $this->db->preparar(
                "INSERT IGNORE INTO favoritos (usuario_id, episodio_id) VALUES (?, ?)"
            );
            $stmt->execute([$usuario_id, $episodio_id]);
            return ['exito' => true];
        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al agregar a favoritos.'];
        }
    }

    /**
     * Elimina un episodio de favoritos
     */
    public function eliminar(int $usuario_id, int $episodio_id): array {
        try {
            $stmt = $this->db->preparar(
                "DELETE FROM favoritos WHERE usuario_id = ? AND episodio_id = ?"
            );
            $stmt->execute([$usuario_id, $episodio_id]);
            return ['exito' => true];
        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al eliminar de favoritos.'];
        }
    }

    /**
     * Verifica si un episodio esta en favoritos
     */
    public function estaEnFavoritos(int $usuario_id, int $episodio_id): bool {
        $stmt = $this->db->preparar(
            "SELECT id FROM favoritos WHERE usuario_id = ? AND episodio_id = ?"
        );
        $stmt->execute([$usuario_id, $episodio_id]);
        return $stmt->fetch() !== false;
    }

    /**
     * Obtiene los favoritos de un usuario
     */
    public function obtenerPorUsuario(int $usuario_id): array {
        $stmt = $this->db->preparar(
            "SELECT f.*, e.titulo, e.numero, e.miniatura, e.duracion, e.visualizaciones,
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
     * Cuenta los favoritos de un usuario
     */
    public function contarPorUsuario(int $usuario_id): int {
        $stmt = $this->db->preparar(
            "SELECT COUNT(*) as total FROM favoritos WHERE usuario_id = ?"
        );
        $stmt->execute([$usuario_id]);
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Cuenta total de favoritos (admin)
     */
    public function contarFavoritos(): int {
        $stmt = $this->db->preparar("SELECT COUNT(*) as total FROM favoritos");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }
}
