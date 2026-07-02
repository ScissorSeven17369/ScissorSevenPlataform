<?php
/**
 * Modelo Episodio
 * 
 * Gestiona los episodios: CRUD, consultas, filtros,
 * control de visualizaciones, likes/dislikes, y progreso.
 */

class Episodio {
    private $db;

    public function __construct() {
        $this->db = Database::obtenerInstancia();
    }

    /**
     * Obtiene un episodio por su ID
     */
    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->preparar(
            "SELECT e.*, t.nombre as temporada_nombre, t.numero as temporada_numero,
                    t.poster as temporada_poster
             FROM episodios e
             JOIN temporadas t ON e.temporada_id = t.id
             WHERE e.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Obtiene episodios de una temporada
     */
    public function obtenerPorTemporada(int $temporada_id, string $estado = 'activo'): array {
        $sql = "SELECT e.* FROM episodios e WHERE e.temporada_id = ?";
        if ($estado !== 'todos') {
            $sql .= " AND e.estado = ?";
        }
        $sql .= " ORDER BY e.orden ASC, e.numero ASC";

        $stmt = $this->db->preparar($sql);
        $params = [$temporada_id];
        if ($estado !== 'todos') $params[] = $estado;
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene todos los episodios (para admin)
     */
    public function obtenerTodos(int $limite = 50, int $offset = 0): array {
        $stmt = $this->db->preparar(
            "SELECT e.*, t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM episodios e
             JOIN temporadas t ON e.temporada_id = t.id
             ORDER BY e.created_at DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->execute([$limite, $offset]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los episodios recientes
     */
    public function obtenerRecientes(int $limite = 10): array {
        $stmt = $this->db->preparar(
            "SELECT e.*, t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM episodios e
             JOIN temporadas t ON e.temporada_id = t.id
             WHERE e.estado = 'activo' AND t.estado = 'activo'
             ORDER BY e.created_at DESC
             LIMIT ?"
        );
        $stmt->execute([$limite]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los episodios populares (mas vistos)
     */
    public function obtenerPopulares(int $limite = 10): array {
        $stmt = $this->db->preparar(
            "SELECT e.*, t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM episodios e
             JOIN temporadas t ON e.temporada_id = t.id
             WHERE e.estado = 'activo' AND t.estado = 'activo'
             ORDER BY e.visualizaciones DESC
             LIMIT ?"
        );
        $stmt->execute([$limite]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los episodios recomendados (aleatorios)
     */
    public function obtenerRecomendados(int $limite = 10, ?int $excluir_id = null): array {
        $sql = "SELECT e.*, t.nombre as temporada_nombre, t.numero as temporada_numero
                FROM episodios e
                JOIN temporadas t ON e.temporada_id = t.id
                WHERE e.estado = 'activo' AND t.estado = 'activo'";
        if ($excluir_id) {
            $sql .= " AND e.id != ?";
        }
        $sql .= " ORDER BY RAND() LIMIT ?";

        $stmt = $this->db->preparar($sql);
        $params = $excluir_id ? [$excluir_id, $limite] : [$limite];
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene el episodio siguiente
     */
    public function obtenerSiguiente(int $temporada_id, int $numero): ?array {
        $stmt = $this->db->preparar(
            "SELECT e.* FROM episodios e
             WHERE e.temporada_id = ? AND e.numero > ? AND e.estado = 'activo'
             ORDER BY e.numero ASC
             LIMIT 1"
        );
        $stmt->execute([$temporada_id, $numero]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Obtiene el episodio anterior
     */
    public function obtenerAnterior(int $temporada_id, int $numero): ?array {
        $stmt = $this->db->preparar(
            "SELECT e.* FROM episodios e
             WHERE e.temporada_id = ? AND e.numero < ? AND e.estado = 'activo'
             ORDER BY e.numero DESC
             LIMIT 1"
        );
        $stmt->execute([$temporada_id, $numero]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Crea un nuevo episodio
     */
    public function crear(array $datos): int {
        $stmt = $this->db->preparar(
            "INSERT INTO episodios 
             (temporada_id, numero, titulo, sinopsis, poster, miniatura, archivo_video, 
              duracion, fecha_publicacion, estado, orden, idioma, subtitulos) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $datos['temporada_id'],
            $datos['numero'],
            $datos['titulo'],
            $datos['sinopsis'] ?? null,
            $datos['poster'] ?? null,
            $datos['miniatura'] ?? null,
            $datos['archivo_video'],
            $datos['duracion'] ?? 0,
            $datos['fecha_publicacion'] ?? date('Y-m-d'),
            $datos['estado'] ?? 'activo',
            $datos['orden'] ?? 0,
            $datos['idioma'] ?? 'es',
            $datos['subtitulos'] ?? 0
        ]);
        return (int)$this->db->ultimoId();
    }

    /**
     * Actualiza un episodio
     */
    public function actualizar(int $id, array $datos): bool {
        $permitidos = [
            'temporada_id', 'numero', 'titulo', 'sinopsis', 'poster', 'miniatura',
            'archivo_video', 'duracion', 'fecha_publicacion', 'estado', 'orden',
            'idioma', 'subtitulos', 'intro_inicio', 'intro_fin', 'creditos_inicio'
        ];

        $campos = [];
        $valores = [];

        foreach ($permitidos as $campo) {
            if (isset($datos[$campo])) {
                $campos[] = "$campo = ?";
                $valores[] = $datos[$campo];
            }
        }

        if (empty($campos)) return false;

        $valores[] = $id;
        $sql = "UPDATE episodios SET " . implode(', ', $campos) . " WHERE id = ?";
        $stmt = $this->db->preparar($sql);
        return $stmt->execute($valores);
    }

    /**
     * Elimina un episodio
     */
    public function eliminar(int $id): bool {
        $stmt = $this->db->preparar("DELETE FROM episodios WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Incrementa el contador de visualizaciones
     */
    public function incrementarVisualizaciones(int $id): void {
        $stmt = $this->db->preparar(
            "UPDATE episodios SET visualizaciones = visualizaciones + 1 WHERE id = ?"
        );
        $stmt->execute([$id]);
    }

    /**
     * Registra una visualizacion en la tabla de visualizaciones
     */
    public function registrarVisualizacion(int $episodio_id, ?int $usuario_id = null): void {
        $stmt = $this->db->preparar(
            "INSERT INTO visualizaciones (episodio_id, usuario_id, ip_address, user_agent) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$episodio_id, $usuario_id, obtener_ip(), obtener_user_agent()]);
    }

    /**
     * Verifica si el usuario ya dio like/dislike
     */
    public function obtenerVotoUsuario(int $episodio_id, int $usuario_id): ?array {
        $stmt = $this->db->preparar(
            "SELECT * FROM likes_dislikes WHERE episodio_id = ? AND usuario_id = ?"
        );
        $stmt->execute([$episodio_id, $usuario_id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Procesa like/dislike
     */
    public function procesarVoto(int $episodio_id, int $usuario_id, string $tipo): array {
        $voto_existente = $this->obtenerVotoUsuario($episodio_id, $usuario_id);

        try {
            if ($voto_existente) {
                if ($voto_existente['tipo'] === $tipo) {
                    // Eliminar voto si es el mismo
                    $stmt = $this->db->preparar("DELETE FROM likes_dislikes WHERE id = ?");
                    $stmt->execute([$voto_existente['id']]);
                    $accion = 'removido';
                } else {
                    // Cambiar de like a dislike o viceversa
                    $stmt = $this->db->preparar("UPDATE likes_dislikes SET tipo = ? WHERE id = ?");
                    $stmt->execute([$tipo, $voto_existente['id']]);
                    $accion = 'cambiado';
                }
            } else {
                // Nuevo voto
                $stmt = $this->db->preparar(
                    "INSERT INTO likes_dislikes (usuario_id, episodio_id, tipo) VALUES (?, ?, ?)"
                );
                $stmt->execute([$usuario_id, $episodio_id, $tipo]);
                $accion = 'agregado';
            }

            // Recalcular contadores
            $this->recalcularVotos($episodio_id);

            return ['exito' => true, 'accion' => $accion];

        } catch (PDOException $e) {
            return ['exito' => false, 'mensaje' => 'Error al procesar el voto.'];
        }
    }

    /**
     * Recalcula los contadores de likes/dislikes de un episodio
     */
    private function recalcularVotos(int $episodio_id): void {
        $stmt = $this->db->preparar(
            "SELECT 
                SUM(CASE WHEN tipo = 'like' THEN 1 ELSE 0 END) as total_likes,
                SUM(CASE WHEN tipo = 'dislike' THEN 1 ELSE 0 END) as total_dislikes
             FROM likes_dislikes WHERE episodio_id = ?"
        );
        $stmt->execute([$episodio_id]);
        $resultado = $stmt->fetch();

        $stmt = $this->db->preparar(
            "UPDATE episodios SET likes = ?, dislikes = ? WHERE id = ?"
        );
        $stmt->execute([
            $resultado['total_likes'] ?? 0,
            $resultado['total_dislikes'] ?? 0,
            $episodio_id
        ]);
    }

    /**
     * Busca episodios
     */
    public function buscar(string $termino, int $limite = 20): array {
        $termino = '%' . $termino . '%';
        $stmt = $this->db->preparar(
            "SELECT e.*, t.nombre as temporada_nombre, t.numero as temporada_numero
             FROM episodios e
             JOIN temporadas t ON e.temporada_id = t.id
             WHERE (e.titulo LIKE ? OR e.sinopsis LIKE ? OR CAST(e.numero AS CHAR) LIKE ?)
             AND e.estado = 'activo' AND t.estado = 'activo'
             ORDER BY e.visualizaciones DESC
             LIMIT ?"
        );
        $stmt->execute([$termino, $termino, $termino, $limite]);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de episodios
     */
    public function contarEpisodios(): int {
        $stmt = $this->db->preparar("SELECT COUNT(*) as total FROM episodios");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Cuenta episodios activos
     */
    public function contarActivos(): int {
        $stmt = $this->db->preparar(
            "SELECT COUNT(*) as total FROM episodios WHERE estado = 'activo'"
        );
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Guardar progreso de visualizacion
     */
    public function guardarProgreso(int $usuario_id, int $episodio_id, int $temporada_id, int $tiempo): void {
        $stmt = $this->db->preparar(
            "INSERT INTO continuar_viendo (usuario_id, episodio_id, temporada_id, tiempo_video) 
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE tiempo_video = ?, updated_at = NOW()"
        );
        $stmt->execute([$usuario_id, $episodio_id, $temporada_id, $tiempo, $tiempo]);

        // Registrar en historial
        $stmt = $this->db->preparar(
            "INSERT IGNORE INTO historial (usuario_id, episodio_id) VALUES (?, ?)"
        );
        $stmt->execute([$usuario_id, $episodio_id]);
    }

    /**
     * Marcar episodio como completado
     */
    public function marcarCompletado(int $usuario_id, int $episodio_id): void {
        $stmt = $this->db->preparar(
            "UPDATE continuar_viendo SET completado = 1, updated_at = NOW() 
             WHERE usuario_id = ? AND episodio_id = ?"
        );
        $stmt->execute([$usuario_id, $episodio_id]);

        $stmt = $this->db->preparar(
            "INSERT INTO episodios_vistos (usuario_id, episodio_id, completado) 
             VALUES (?, ?, 1)
             ON DUPLICATE KEY UPDATE completado = 1"
        );
        $stmt->execute([$usuario_id, $episodio_id]);
    }

    /**
     * Obtener total de visualizaciones (suma de todas)
     */
    public function contarVisualizaciones(): int {
        $stmt = $this->db->preparar("SELECT SUM(visualizaciones) as total FROM episodios");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Obtener total de likes
     */
    public function contarLikes(): int {
        $stmt = $this->db->preparar("SELECT SUM(likes) as total FROM episodios");
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }
}
