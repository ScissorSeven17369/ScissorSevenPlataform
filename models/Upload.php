<?php
/**
 * Clase Upload
 * 
 * Maneja la subida de archivos (videos e imagenes) con validacion
 * de tipo, tamano, y redimensionamiento de imagenes.
 */

class Upload {
    private $directorio;
    private $max_size;
    private $extensiones_permitidas;

    /**
     * @param string $directorio  Ruta del directorio de subida
     * @param array  $extensiones Extensiones permitidas
     * @param int    $max_size    Tamano maximo en bytes
     */
    public function __construct(string $directorio, array $extensiones, int $max_size = MAX_UPLOAD_SIZE) {
        $this->directorio = $directorio;
        $this->max_size = $max_size;
        $this->extensiones_permitidas = array_map('strtolower', $extensiones);

        if (!is_dir($this->directorio)) {
            mkdir($this->directorio, 0755, true);
        }
    }

    /**
     * Sube un archivo y devuelve el nombre del archivo subido
     * 
     * @param array  $archivo  $_FILES['campo']
     * @param string $prefijo  Prefijo opcional para el nombre
     * @return array  ['exito' => bool, 'nombre' => string|null, 'mensaje' => string]
     */
    public function subir(array $archivo, string $prefijo = ''): array {
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            $mensajes = [
                UPLOAD_ERR_INI_SIZE   => 'El archivo excede el tamano permitido.',
                UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el tamano del formulario.',
                UPLOAD_ERR_PARTIAL    => 'El archivo se subio parcialmente.',
                UPLOAD_ERR_NO_FILE    => 'No se selecciono ningun archivo.',
                UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal.',
                UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo.',
            ];
            return [
                'exito'  => false,
                'nombre' => null,
                'mensaje' => $mensajes[$archivo['error']] ?? 'Error desconocido al subir.'
            ];
        }

        // Validar extension
        $extension = obtener_extension($archivo['name']);
        if (!in_array($extension, $this->extensiones_permitidas)) {
            return [
                'exito'  => false,
                'nombre' => null,
                'mensaje' => 'Tipo de archivo no permitido. Extensiones: ' . implode(', ', $this->extensiones_permitidas)
            ];
        }

        // Validar tamano
        if ($archivo['size'] > $this->max_size) {
            $max_mb = $this->max_size / (1024 * 1024);
            return [
                'exito'  => false,
                'nombre' => null,
                'mensaje' => "El archivo excede el tamano maximo de {$max_mb}MB."
            ];
        }

        // Generar nombre unico
        $nombre = ($prefijo ? $prefijo . '_' : '') . generar_nombre_archivo($extension);
        $ruta_destino = $this->directorio . $nombre;

        // Mover archivo
        if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
            // Si es imagen, redimensionar
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                $this->redimensionar($ruta_destino, $extension);
            }

            return [
                'exito'  => true,
                'nombre' => $nombre,
                'mensaje' => 'Archivo subido exitosamente.'
            ];
        }

        return [
            'exito'  => false,
            'nombre' => null,
            'mensaje' => 'Error al mover el archivo.'
        ];
    }

    /**
     * Redimensiona una imagen a dimensiones optimas
     */
    private function redimensionar(string $ruta, string $extension): void {
        list($ancho, $alto) = getimagesize($ruta);

        $max_ancho = 1920;
        $max_alto = 1080;

        if ($ancho <= $max_ancho && $alto <= $max_alto) return;

        $ratio = min($max_ancho / $ancho, $max_alto / $alto);
        $nuevo_ancho = (int)($ancho * $ratio);
        $nuevo_alto = (int)($alto * $ratio);

        $imagen_original = match ($extension) {
            'jpg', 'jpeg' => imagecreatefromjpeg($ruta),
            'png'         => imagecreatefrompng($ruta),
            'webp'        => imagecreatefromwebp($ruta),
            default       => null
        };

        if (!$imagen_original) return;

        $imagen_redimensionada = imagecreatetruecolor($nuevo_ancho, $nuevo_alto);

        if (in_array($extension, ['png', 'webp'])) {
            imagealphablending($imagen_redimensionada, false);
            imagesavealpha($imagen_redimensionada, true);
        }

        imagecopyresampled(
            $imagen_redimensionada, $imagen_original,
            0, 0, 0, 0,
            $nuevo_ancho, $nuevo_alto,
            $ancho, $alto
        );

        match ($extension) {
            'jpg', 'jpeg' => imagejpeg($imagen_redimensionada, $ruta, 85),
            'png'         => imagepng($imagen_redimensionada, $ruta, 6),
            'webp'        => imagewebp($imagen_redimensionada, $ruta, 85),
            default       => null
        };

        imagedestroy($imagen_original);
        imagedestroy($imagen_redimensionada);
    }

    /**
     * Elimina un archivo del directorio de subida
     */
    public function eliminar(string $nombre): bool {
        $ruta = $this->directorio . $nombre;
        if (file_exists($ruta)) {
            return unlink($ruta);
        }
        return true;
    }
}
