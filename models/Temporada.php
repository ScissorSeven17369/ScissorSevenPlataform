<?php
/**
 * Modelo Temporada
 * 
 * Gestiona las temporadas: CRUD, ordenamiento, y consultas
 * relacionadas con episodios.
 */

class Temporada {
    private $db;

    public function __construct() {
        $this->db = Database::obtenerInstancia();
    }

    /**
     * Obtiene todas las temporadas activas ordenadas
     */
    public function obtenerActivas(): array {
        $stmt = $this->db->preparar(
            "SELECT t.*, 
                    (SELECT COUNT(*) FROM episodios WHERE temporada_id = t.id AND estado = 'activo') as total_episodios
             FROM temporadas t
             WHERE t.estado = 'activo'
             ORDER BY t.orden ASC, t.numero ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene todas las temporadas (para admin)
     */
    public function obtenerTodas(): array {
        $stmt = $this->db->preparar(
            "SELECT t.*, 
                    (SELECT COUNT(*) FROM episodios WHERE temporada_id = t.id) as total_episodios
             FROM temporadas t
             ORDER BY t.orden ASC, t.numero ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una temporada por ID
     */
    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->preparar(
            "SELECT t.*, 
                    (SELECT COUNT(*) FROM episodios WHERE temporada_id = t.id AND estado = 'activo') as total_episodios
             FROM temporadas t WHERE t.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Crea una nueva temporada
     */
    public function crear(array $datos): int {
        $stmt = $this->db->preparar(
            "INSERT INTO temporadas (nombre, numero, descripcion, poster, banner, estado, orden) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $datos['nombre'],
            $datos['numero'],
            $datos['descripcion'] ?? null,
            $datos['poster'] ?? null,
            $datos['banner'] ?? null,
            $datos['estado'] ?? 'activo',
            $datos['orden'] ?? 0
        ]);
        return (int)$this->db->ultimoId();
    }

    /**
     * Actualiza una temporada
     */
    public function actualizar(int $id, array $datos): bool {
        $campos = [];
        $valores = [];

        foreach (['nombre', 'numero', 'descripcion', 'poster', 'banner', 'estado', 'orden'] as $campo) {
            if (isset($datos[$campo])) {
                $campos[] = "$campo = ?";
                $valores[] = $datos[$campo];
            }
        }

        if (empty($campos)) return false;

        $valores[] = $id;
        $sql = "UPDATE temporadas SET " . implode(', ', $campos) . " WHERE id = ?";
        $stmt = $this->db->preparar($sql);
        return $stmt->execute($valores);
    }

    /**
     * Elimina una temporada
     */
    public function eliminar(int $id): bool {
        $stmt = $this->db->preparar("DELETE FROM temporadas WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Obtiene episodios de una temporada
     */
    public function obtenerEpisodios(int $temporada_id, string $estado = 'activo'): array {
        $sql = "SELECT e.* FROM episodios e 
                WHERE e.temporada_id = ?";
        if ($estado !== 'todos') {
            $sql .= " AND e.estado = ?";
        }
        $sql .= " ORDER BY e.orden ASC, e.numero ASC";

        $stmt = $this->db->preparar($sql);
        if ($estado !== 'todos') {
            $stmt->execute([$temporada_id, $estado]);
        } else {
            $stmt->execute([$temporada_id]);
        }
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de temporadas
     */
    public function contarTemporadas(): int {
        $stmt = $this->db->preparar("SELECT COUNT(*) as total FROM temporadas");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Obtiene la temporada mas reciente
     */
    public function obtenerUltima(): ?array {
        $stmt = $this->db->preparar(
            "SELECT * FROM temporadas WHERE estado = 'activo' 
             ORDER BY numero DESC LIMIT 1"
        );
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    /**
     * Actualiza el orden de las temporadas
     */
    public function actualizarOrden(int $id, int $orden): bool {
        $stmt = $this->db->preparar("UPDATE temporadas SET orden = ? WHERE id = ?");
        return $stmt->execute([$orden, $id]);
    }
}
