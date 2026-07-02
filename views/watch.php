<?php
/**
 * Pagina de reproduccion de episodio
 * 
 * Reproductor de video completo con todas las funcionalidades:
 * - Intro personalizable
 * - Control de progreso
 * - Like/Dislike/Favorito
 * - Comentarios
 * - Siguiente/Anterior episodio
 * - Selector de temporadas
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

$id = (int)get('id');
if (!$id) {
    redirect(BASE_URL . '/index.php');
}

$episodioModel = new Episodio();
$episodio = $episodioModel->obtenerPorId($id);
if (!$episodio || $episodio['estado'] !== 'activo') {
    redirect(BASE_URL . '/index.php');
}

$temporadaModel = new Temporada();
$temporada = $temporadaModel->obtenerPorId($episodio['temporada_id']);

$introModel = new Intro();
$intro = $introModel->obtener();

$episodios_temporada = $episodioModel->obtenerPorTemporada($episodio['temporada_id']);
$siguiente = $episodioModel->obtenerSiguiente($episodio['temporada_id'], $episodio['numero']);
$anterior = $episodioModel->obtenerAnterior($episodio['temporada_id'], $episodio['numero']);
$recomendados = $episodioModel->obtenerRecomendados(6, $id);

$temporadas = $temporadaModel->obtenerActivas();
$comentarioModel = new Comentario();
$comentarios = $comentarioModel->obtenerPorEpisodio($id);

$es_favorito = false;
$voto_usuario = null;
$progreso = 0;

if (esta_logueado()) {
    $favoritoModel = new Favorito();
    $es_favorito = $favoritoModel->estaEnFavoritos($_SESSION['usuario_id'], $id);
    $voto_usuario = $episodioModel->obtenerVotoUsuario($id, $_SESSION['usuario_id']);

    // Obtener progreso guardado
    $db = Database::obtenerInstancia();
    $stmt = $db->preparar("SELECT tiempo_video FROM continuar_viendo WHERE usuario_id = ? AND episodio_id = ?");
    $stmt->execute([$_SESSION['usuario_id'], $id]);
    $progreso_data = $stmt->fetch();
    if ($progreso_data) {
        $progreso = (int)$progreso_data['tiempo_video'];
    }
}

// Incrementar visualizaciones
$episodioModel->incrementarVisualizaciones($id);
if (esta_logueado()) {
    $episodioModel->registrarVisualizacion($id, $_SESSION['usuario_id']);
} else {
    $episodioModel->registrarVisualizacion($id);
}

$titulo = $episodio['titulo'];
$scripts_adicionales = ['player.js', 'comments.js'];

// Procesar comentarios
if (es_post() && isset($_POST['comentar']) && esta_logueado()) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $comentarioModel->crear($id, $_SESSION['usuario_id'], post_raw('contenido'), post('padre_id'));
        redirect(BASE_URL . '/views/watch.php?id=' . $id . '#comentarios');
    }
}

require_once INCLUDES_PATH . 'header.php';
?>

<div class="watch-container">
    <!-- Reproductor de video -->
    <div class="video-player-wrapper">
        <div class="video-player" id="videoPlayer">
            <video id="video" preload="metadata" <?= $progreso > 0 ? '' : '' ?>>
                <source src="<?= UPLOADS_URL ?>/videos/<?= h($episodio['archivo_video']) ?>" type="video/mp4">
            </video>

            <!-- Intro overlay -->
            <div class="intro-overlay" id="introOverlay" style="display: none;">
                <video id="introVideo" preload="metadata">
                    <?php if ($intro && $intro['video_intro']): ?>
                        <source src="<?= UPLOADS_URL ?>/intros/<?= h($intro['video_intro']) ?>" type="video/mp4">
                    <?php endif; ?>
                </video>
                <button class="intro-skip-btn" id="introSkipBtn">Saltar Intro <i class="fas fa-forward"></i></button>
            </div>

            <!-- Controles del reproductor -->
            <div class="video-controls" id="videoControls">
                <div class="controls-top">
                    <button class="control-btn" id="pipBtn" title="Picture in Picture"><i class="fas fa-picture"></i></button>
                </div>

                <div class="controls-center">
                    <button class="control-btn control-lg" id="rewindBtn" title="Retroceder 10s">
                        <i class="fas fa-backward"></i>
                    </button>
                    <button class="control-btn control-lg" id="playBtn" title="Reproducir/Pausar">
                        <i class="fas fa-play"></i>
                    </button>
                    <button class="control-btn control-lg" id="forwardBtn" title="Avanzar 10s">
                        <i class="fas fa-forward"></i>
                    </button>
                </div>

                <div class="controls-bottom">
                    <div class="progress-container" id="progressContainer">
                        <div class="progress-buffer" id="progressBuffer"></div>
                        <div class="progress-played" id="progressPlayed"></div>
                        <div class="progress-seek" id="progressSeek"></div>
                        <input type="range" class="progress-range" id="progressRange" value="0" min="0" max="100" step="0.1">
                    </div>

                    <div class="controls-bottom-left">
                        <button class="control-btn" id="playSmallBtn"><i class="fas fa-play"></i></button>
                        <span class="time-display">
                            <span id="currentTime">0:00</span>
                            <span class="time-separator">/</span>
                            <span id="totalTime">0:00</span>
                        </span>
                    </div>

                    <div class="controls-bottom-right">
                        <button class="control-btn" id="qualityBtn" title="Calidad">
                            <i class="fas fa-cog"></i>
                        </button>
                        <button class="control-btn" id="speedBtn" title="Velocidad">
                            <span id="speedDisplay">1x</span>
                        </button>
                        <button class="control-btn" id="volumeBtn" title="Volumen">
                            <i class="fas fa-volume-up"></i>
                        </button>
                        <div class="volume-slider-container">
                            <input type="range" class="volume-slider" id="volumeRange" value="1" min="0" max="1" step="0.05">
                        </div>
                        <button class="control-btn" id="fullscreenBtn" title="Pantalla Completa">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Overlay de pausa -->
            <div class="pause-overlay" id="pauseOverlay">
                <i class="fas fa-play"></i>
            </div>
        </div>
    </div>

    <!-- Informacion del episodio -->
    <div class="watch-content">
        <div class="watch-main">
            <div class="episode-header">
                <div class="episode-header-info">
                    <h1 class="episode-title"><?= h($episodio['titulo']) ?></h1>
                    <div class="episode-meta">
                        <span class="meta-item"><i class="fas fa-tv"></i> <?= h($temporada['nombre'] ?? '') ?></span>
                        <span class="meta-item"><i class="fas fa-list"></i> Episodio <?= $episodio['numero'] ?></span>
                        <span class="meta-item"><i class="fas fa-clock"></i> <?= formatear_duracion($episodio['duracion']) ?></span>
                        <span class="meta-item"><i class="fas fa-calendar"></i> <?= formatear_fecha($episodio['fecha_publicacion'] ?? $episodio['created_at']) ?></span>
                        <span class="meta-item"><i class="fas fa-eye"></i> <?= formatear_numero($episodio['visualizaciones']) ?> visualizaciones</span>
                    </div>
                </div>

                <div class="episode-actions">
                    <?php if ($anterior): ?>
                        <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $anterior['id'] ?>" class="btn btn-action" title="Anterior">
                            <i class="fas fa-step-backward"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($siguiente): ?>
                        <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $siguiente['id'] ?>" class="btn btn-action" title="Siguiente">
                            <i class="fas fa-step-forward"></i>
                        </a>
                    <?php endif; ?>

                    <button class="btn btn-action <?= $es_favorito ? 'active' : '' ?>" id="favBtn" data-episodio="<?= $id ?>">
                        <i class="fas fa-heart"></i>
                    </button>

                    <button class="btn btn-action <?= ($voto_usuario && $voto_usuario['tipo'] === 'like') ? 'active' : '' ?>" 
                            id="likeBtn" data-episodio="<?= $id ?>" data-tipo="like">
                        <i class="fas fa-thumbs-up"></i>
                        <span id="likeCount"><?= $episodio['likes'] ?></span>
                    </button>
                    <button class="btn btn-action <?= ($voto_usuario && $voto_usuario['tipo'] === 'dislike') ? 'active' : '' ?>" 
                            id="dislikeBtn" data-episodio="<?= $id ?>" data-tipo="dislike">
                        <i class="fas fa-thumbs-down"></i>
                        <span id="dislikeCount"><?= $episodio['dislikes'] ?></span>
                    </button>

                    <button class="btn btn-action" id="shareBtn" title="Compartir">
                        <i class="fas fa-share-alt"></i>
                    </button>
                </div>
            </div>

            <!-- Sinopsis -->
            <?php if ($episodio['sinopsis']): ?>
            <div class="episode-synopsis">
                <h3>Sinopsis</h3>
                <p><?= nl2br(h($episodio['sinopsis'])) ?></p>
            </div>
            <?php endif; ?>

            <!-- Selector de episodios -->
            <div class="episode-selector">
                <div class="selector-header">
                    <h3>Selector de Episodios</h3>
                    <div class="selector-temporadas">
                        <label for="seasonSelect">Temporada:</label>
                        <select id="seasonSelect" class="form-control form-control-sm">
                            <?php foreach ($temporadas as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $t['id'] == $episodio['temporada_id'] ? 'selected' : '' ?>>
                                    <?= h($t['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="episode-list" id="episodeList">
                    <?php foreach ($episodios_temporada as $ep): ?>
                    <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $ep['id'] ?>" 
                       class="episode-list-item <?= $ep['id'] == $id ? 'active' : '' ?>">
                        <div class="episode-list-num"><?= $ep['numero'] ?></div>
                        <div class="episode-list-img">
                            <?php if ($ep['miniatura']): ?>
                                <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($ep['miniatura']) ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="episode-list-info">
                            <h4><?= h($ep['titulo']) ?></h4>
                            <span><?= formatear_duracion($ep['duracion']) ?></span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="watch-sidebar">
            <!-- Episodios recomendados -->
            <?php if (!empty($recomendados)): ?>
            <div class="sidebar-section">
                <h3>Recomendados</h3>
                <div class="sidebar-episodes">
                    <?php foreach ($recomendados as $rec): ?>
                    <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $rec['id'] ?>" class="sidebar-episode">
                        <div class="sidebar-episode-img">
                            <?php if ($rec['miniatura']): ?>
                                <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($rec['miniatura']) ?>" alt="">
                            <?php else: ?>
                                <div class="episode-card-placeholder-sm"><i class="fas fa-film"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="sidebar-episode-info">
                            <h4><?= h($rec['titulo']) ?></h4>
                            <p>Temp. <?= $rec['temporada_numero'] ?> · Ep. <?= $rec['numero'] ?></p>
                            <span class="sidebar-episode-meta"><?= formatear_duracion($rec['duracion']) ?></span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Comentarios -->
    <div class="comments-section" id="comentarios">
        <div class="comments-header">
            <h3>Comentarios</h3>
        </div>

        <?php if (esta_logueado()): ?>
        <form method="POST" action="" class="comment-form">
            <?= campo_csrf() ?>
            <input type="hidden" name="padre_id" id="padreId" value="">
            <div class="comment-form-input">
                <img src="<?= UPLOADS_URL ?>/avatars/<?= h($_SESSION['usuario_avatar'] ?? 'default-avatar.png') ?>" 
                     alt="" class="comment-avatar" onerror="this.src='<?= IMG_URL ?>/default-avatar.png'">
                <textarea name="contenido" id="comentarioInput" class="form-control" 
                          placeholder="Escribe un comentario..." required maxlength="2000" rows="2"></textarea>
            </div>
            <div class="comment-form-actions">
                <button type="button" class="btn btn-sm btn-outline" id="cancelReply" style="display:none;">Cancelar Respuesta</button>
                <button type="submit" name="comentar" class="btn btn-primary btn-sm">Publicar</button>
            </div>
        </form>
        <?php else: ?>
        <div class="comment-login-msg">
            <a href="<?= BASE_URL ?>/views/login.php">Inicia sesion</a> para dejar un comentario.
        </div>
        <?php endif; ?>

        <div class="comments-list" id="commentsList">
            <?php foreach ($comentarios as $comentario): ?>
            <div class="comment-item" id="comment-<?= $comentario['id'] ?>">
                <div class="comment-avatar">
                    <img src="<?= UPLOADS_URL ?>/avatars/<?= h($comentario['usuario_avatar'] ?? 'default-avatar.png') ?>" 
                         alt="" onerror="this.src='<?= IMG_URL ?>/default-avatar.png'">
                </div>
                <div class="comment-content">
                    <div class="comment-meta">
                        <strong><?= h($comentario['usuario_nombre']) ?></strong>
                        <span class="comment-date"><?= tiempo_transcurrido($comentario['created_at']) ?></span>
                    </div>
                    <p><?= nl2br(h($comentario['contenido'])) ?></p>
                    <div class="comment-actions">
                        <?php if (esta_logueado()): ?>
                            <button class="comment-action reply-btn" data-comentario="<?= $comentario['id'] ?>">
                                <i class="fas fa-reply"></i> Responder
                            </button>
                            <?php if ($_SESSION['usuario_id'] == $comentario['usuario_id'] || es_admin()): ?>
                                <button class="comment-action delete-comment" data-comentario="<?= $comentario['id'] ?>">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            <?php endif; ?>
                            <button class="comment-action report-comment" data-comentario="<?= $comentario['id'] ?>">
                                <i class="fas fa-flag"></i> Reportar
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php $respuestas = $comentarioModel->obtenerRespuestas($comentario['id']); ?>
                    <?php if (!empty($respuestas)): ?>
                    <div class="comment-replies">
                        <?php foreach ($respuestas as $respuesta): ?>
                        <div class="comment-item" id="comment-<?= $respuesta['id'] ?>">
                            <div class="comment-avatar">
                                <img src="<?= UPLOADS_URL ?>/avatars/<?= h($respuesta['usuario_avatar'] ?? 'default-avatar.png') ?>" 
                                     alt="" onerror="this.src='<?= IMG_URL ?>/default-avatar.png'">
                            </div>
                            <div class="comment-content">
                                <div class="comment-meta">
                                    <strong><?= h($respuesta['usuario_nombre']) ?></strong>
                                    <span class="comment-date"><?= tiempo_transcurrido($respuesta['created_at']) ?></span>
                                </div>
                                <p><?= nl2br(h($respuesta['contenido'])) ?></p>
                                <div class="comment-actions">
                                    <?php if (esta_logueado()): ?>
                                        <?php if ($_SESSION['usuario_id'] == $respuesta['usuario_id'] || es_admin()): ?>
                                            <button class="comment-action delete-comment" data-comentario="<?= $respuesta['id'] ?>">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        <?php endif; ?>
                                        <button class="comment-action report-comment" data-comentario="<?= $respuesta['id'] ?>">
                                            <i class="fas fa-flag"></i> Reportar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
// Pasar datos al JS
window.EPISODE_DATA = {
    id: <?= $id ?>,
    temporadaId: <?= $episodio['temporada_id'] ?>,
    duracion: <?= $episodio['duracion'] ?>,
    progreso: <?= $progreso ?>,
    siguienteId: <?= $siguiente ? $siguiente['id'] : 'null' ?>,
    anteriorId: <?= $anterior ? $anterior['id'] : 'null' ?>,
    introActiva: <?= ($intro && $intro['activo'] && $intro['video_intro']) ? 'true' : 'false' ?>,
    introDuracion: <?= (int)($intro['duracion'] ?? 0) ?>,
    introSkipTiempo: <?= (int)($intro['skip_tiempo'] ?? 5) ?>,
    introVideo: '<?= $intro && $intro['video_intro'] ? UPLOADS_URL . '/intros/' . $intro['video_intro'] : '' ?>',
    videoSrc: '<?= UPLOADS_URL ?>/videos/<?= h($episodio['archivo_video']) ?>',
    autoplay: true
};
</script>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
