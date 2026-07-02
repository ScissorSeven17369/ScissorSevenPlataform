<?php
/**
 * Modelo Intro
 * 
 * Gestiona la introduccion personalizada que se reproduce
 * antes de cada episodio.
 */

class Intro {
    private $db;

    public function __construct() {
        $this->db = Database::obtenerInstancia();
    }

    /**
     * Obtiene la configuracion de la intro
     */
    public function obtener(): ?array {
        $stmt = $this->db->preparar("SELECT * FROM intro WHERE id = 1");
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    /**
     * Guarda o actualiza la intro
     */
    public function guardar(array $datos): bool {
        $existe = $this->obtener();

        if ($existe) {
            $campos = [];
            $valores = [];
            foreach (['activo', 'video_intro', 'imagen_intro', 'audio_intro', 'duracion', 'skip_tiempo'] as $campo) {
                if (isset($datos[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $datos[$campo];
                }
            }
            if (empty($campos)) return false;
            $valores[] = 1;
            $sql = "UPDATE intro SET " . implode(', ', $campos) . " WHERE id = ?";
            $stmt = $this->db->preparar($sql);
            return $stmt->execute($valores);
        } else {
            $stmt = $this->db->preparar(
                "INSERT INTO intro (activo, video_intro, imagen_intro, audio_intro, duracion, skip_tiempo) 
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            return $stmt->execute([
                $datos['activo'] ?? 0,
                $datos['video_intro'] ?? null,
                $datos['imagen_intro'] ?? null,
                $datos['audio_intro'] ?? null,
                $datos['duracion'] ?? 0,
                $datos['skip_tiempo'] ?? 5
            ]);
        }
    }

    /**
     * Verifica si la intro esta activa
     */
    public function estaActiva(): bool {
        $intro = $this->obtener();
        return $intro && $intro['activo'] && $intro['video_intro'];
    }
}
