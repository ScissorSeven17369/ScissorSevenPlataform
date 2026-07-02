-- ============================================================
-- Scissor Seven Streaming Platform - Database Schema
-- ============================================================
-- Compatible with MySQL 8+
-- Engine: InnoDB for foreign key support
-- Charset: utf8mb4 for full Unicode support
-- ============================================================

CREATE DATABASE IF NOT EXISTS scissor_seven
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE scissor_seven;

-- ============================================================
-- TABLA: roles
-- ============================================================
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: usuarios
-- ============================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL DEFAULT 2,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    token_recuperacion VARCHAR(255) DEFAULT NULL,
    token_expiracion DATETIME DEFAULT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: sesiones
-- ============================================================
CREATE TABLE IF NOT EXISTS sesiones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(500) DEFAULT NULL,
    expiracion DATETIME NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: tokens_recuperacion
-- ============================================================
CREATE TABLE IF NOT EXISTS tokens_recuperacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    tipo ENUM('password', 'email') NOT NULL DEFAULT 'password',
    usado TINYINT(1) NOT NULL DEFAULT 0,
    expiracion DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: temporadas
-- ============================================================
CREATE TABLE IF NOT EXISTS temporadas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    numero INT NOT NULL,
    descripcion TEXT DEFAULT NULL,
    poster VARCHAR(255) DEFAULT NULL,
    banner VARCHAR(255) DEFAULT NULL,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    orden INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: episodios
-- ============================================================
CREATE TABLE IF NOT EXISTS episodios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    temporada_id INT NOT NULL,
    numero INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    sinopsis TEXT DEFAULT NULL,
    poster VARCHAR(255) DEFAULT NULL,
    miniatura VARCHAR(255) DEFAULT NULL,
    archivo_video VARCHAR(255) NOT NULL,
    duracion INT NOT NULL DEFAULT 0 COMMENT 'Duracion en segundos',
    fecha_publicacion DATE DEFAULT NULL,
    estado ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    orden INT NOT NULL DEFAULT 0,
    intro_inicio INT NOT NULL DEFAULT 0 COMMENT 'Tiempo de inicio de intro en segundos',
    intro_fin INT NOT NULL DEFAULT 0 COMMENT 'Tiempo de fin de intro en segundos',
    creditos_inicio INT NOT NULL DEFAULT 0 COMMENT 'Tiempo de inicio de creditos en segundos',
    idioma VARCHAR(10) DEFAULT 'es',
    subtitulos TINYINT(1) NOT NULL DEFAULT 0,
    visualizaciones INT NOT NULL DEFAULT 0,
    likes INT NOT NULL DEFAULT 0,
    dislikes INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (temporada_id) REFERENCES temporadas(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: comentarios
-- ============================================================
CREATE TABLE IF NOT EXISTS comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    episodio_id INT NOT NULL,
    usuario_id INT NOT NULL,
    padre_id INT DEFAULT NULL COMMENT 'NULL = comentario principal, ID = respuesta',
    contenido TEXT NOT NULL,
    reportado TINYINT(1) NOT NULL DEFAULT 0,
    moderado TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=pendiente, 1=aprobado, 2=rechazado',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (padre_id) REFERENCES comentarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: favoritos
-- ============================================================
CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    episodio_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorito (usuario_id, episodio_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: historial
-- ============================================================
CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    episodio_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: continuar_viendo
-- ============================================================
CREATE TABLE IF NOT EXISTS continuar_viendo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    episodio_id INT NOT NULL,
    temporada_id INT NOT NULL,
    tiempo_video INT NOT NULL DEFAULT 0 COMMENT 'Tiempo en segundos',
    completado TINYINT(1) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_progreso (usuario_id, episodio_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (temporada_id) REFERENCES temporadas(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: likes_dislikes
-- ============================================================
CREATE TABLE IF NOT EXISTS likes_dislikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    episodio_id INT NOT NULL,
    tipo ENUM('like', 'dislike') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_voto (usuario_id, episodio_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: visualizaciones
-- ============================================================
CREATE TABLE IF NOT EXISTS visualizaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    episodio_id INT NOT NULL,
    usuario_id INT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: intro
-- ============================================================
CREATE TABLE IF NOT EXISTS intro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    activo TINYINT(1) NOT NULL DEFAULT 0,
    video_intro VARCHAR(255) DEFAULT NULL,
    imagen_intro VARCHAR(255) DEFAULT NULL,
    audio_intro VARCHAR(255) DEFAULT NULL,
    duracion INT NOT NULL DEFAULT 0 COMMENT 'Duracion en segundos',
    skip_tiempo INT NOT NULL DEFAULT 5 COMMENT 'Segundos para mostrar boton saltar',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: configuracion
-- ============================================================
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: configuracion_usuario
-- ============================================================
CREATE TABLE IF NOT EXISTS configuracion_usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    modo_oscuro TINYINT(1) NOT NULL DEFAULT 0,
    autoplay TINYINT(1) NOT NULL DEFAULT 1,
    subtitulos TINYINT(1) NOT NULL DEFAULT 0,
    idioma VARCHAR(10) DEFAULT 'es',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_config (usuario_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: subtitulos
-- ============================================================
CREATE TABLE IF NOT EXISTS subtitulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    episodio_id INT NOT NULL,
    idioma VARCHAR(10) NOT NULL,
    archivo VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: idiomas
-- ============================================================
CREATE TABLE IF NOT EXISTS idiomas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(10) NOT NULL UNIQUE,
    nombre VARCHAR(50) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: notificaciones
-- ============================================================
CREATE TABLE IF NOT EXISTS notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT DEFAULT NULL COMMENT 'NULL = global',
    titulo VARCHAR(255) NOT NULL,
    mensaje TEXT NOT NULL,
    tipo ENUM('info', 'success', 'warning', 'error') NOT NULL DEFAULT 'info',
    leido TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: episodios_vistos
-- ============================================================
CREATE TABLE IF NOT EXISTS episodios_vistos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    episodio_id INT NOT NULL,
    completado TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_visto (usuario_id, episodio_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (episodio_id) REFERENCES episodios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATOS INICIALES
-- ============================================================

-- Roles por defecto
INSERT INTO roles (nombre, descripcion) VALUES
    ('Administrador', 'Acceso total a la plataforma'),
    ('Usuario', 'Acceso limitado a visualizacion de contenido')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Usuario administrador por defecto (password: admin123)
INSERT INTO usuarios (rol_id, nombre, email, password) VALUES
    (1, 'Administrador', 'admin@scissorseven.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- Configuracion por defecto
INSERT INTO configuracion (clave, valor) VALUES
    ('site_name', 'Scissor Seven'),
    ('site_description', 'Plataforma de streaming dedicada a la serie Scissor Seven'),
    ('intro_activa', '0'),
    ('max_upload_size', '500'),
    ('allowed_extensions', 'mp4,webm,ogg'),
    ('items_per_page', '20'),
    ('maintenance_mode', '0')
ON DUPLICATE KEY UPDATE clave = VALUES(clave);

-- Idiomas por defecto
INSERT INTO idiomas (codigo, nombre) VALUES
    ('es', 'Espanol'),
    ('en', 'English'),
    ('ja', 'Japones'),
    ('zh', 'Chino'),
    ('pt', 'Portugues')
ON DUPLICATE KEY UPDATE codigo = VALUES(codigo);

-- Indices para optimizacion
CREATE INDEX idx_episodios_temporada ON episodios(temporada_id);
CREATE INDEX idx_episodios_estado ON episodios(estado);
CREATE INDEX idx_episodios_numero ON episodios(numero);
CREATE INDEX idx_comentarios_episodio ON comentarios(episodio_id);
CREATE INDEX idx_comentarios_usuario ON comentarios(usuario_id);
CREATE INDEX idx_favoritos_usuario ON favoritos(usuario_id);
CREATE INDEX idx_historial_usuario ON historial(usuario_id);
CREATE INDEX idx_continuar_viendo_usuario ON continuar_viendo(usuario_id);
CREATE INDEX idx_visualizaciones_episodio ON visualizaciones(episodio_id);
CREATE INDEX idx_notificaciones_usuario ON notificaciones(usuario_id);
