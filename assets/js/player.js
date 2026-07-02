/**
 * Scissor Seven Streaming - Video Player
 * Vanilla JS - Full featured video player with intro, controls, progress saving
 */

(function() {
    'use strict';

    var video = document.getElementById('video');
    if (!video || !window.EPISODE_DATA) return;

    var data = window.EPISODE_DATA;
    var player = document.getElementById('videoPlayer');
    var controls = document.getElementById('videoControls');
    var playBtn = document.getElementById('playBtn');
    var playSmallBtn = document.getElementById('playSmallBtn');
    var pauseOverlay = document.getElementById('pauseOverlay');
    var progressRange = document.getElementById('progressRange');
    var progressPlayed = document.getElementById('progressPlayed');
    var progressBuffer = document.getElementById('progressBuffer');
    var currentTimeEl = document.getElementById('currentTime');
    var totalTimeEl = document.getElementById('totalTime');
    var volumeBtn = document.getElementById('volumeBtn');
    var volumeRange = document.getElementById('volumeRange');
    var fullscreenBtn = document.getElementById('fullscreenBtn');
    var speedBtn = document.getElementById('speedBtn');
    var speedDisplay = document.getElementById('speedDisplay');
    var rewindBtn = document.getElementById('rewindBtn');
    var forwardBtn = document.getElementById('forwardBtn');
    var progressContainer = document.getElementById('progressContainer');

    var introOverlay = document.getElementById('introOverlay');
    var introVideo = document.getElementById('introVideo');
    var introSkipBtn = document.getElementById('introSkipBtn');

    // ----- State -----
    var isPlaying = false;
    var controlsTimeout = null;
    var wasPlayingBeforeSeek = false;
    var currentSpeed = 1;
    var saveTimeout = null;
    var introPlaying = false;
    var introSkipped = false;

    // ----- Format Time -----
    function formatTime(seconds) {
        if (isNaN(seconds) || !isFinite(seconds)) return '0:00';
        var h = Math.floor(seconds / 3600);
        var m = Math.floor((seconds % 3600) / 60);
        var s = Math.floor(seconds % 60);
        if (h > 0) {
            return h + ':' + (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }
        return m + ':' + (s < 10 ? '0' : '') + s;
    }

    // ----- Play / Pause -----
    function togglePlay() {
        if (video.paused) {
            video.play().catch(function() {});
        } else {
            video.pause();
        }
    }

    function setPlayState(playing) {
        isPlaying = playing;
        var icon = playing ? 'pause' : 'play';
        if (playBtn) playBtn.innerHTML = '<i class="fas fa-' + icon + '"></i>';
        if (playSmallBtn) playSmallBtn.innerHTML = '<i class="fas fa-' + icon + '"></i>';
        if (pauseOverlay) {
            pauseOverlay.style.opacity = playing ? '0' : '1';
        }
    }

    // ----- Controls Visibility -----
    function showControls(show) {
        if (controls) {
            controls.classList.toggle('visible', show);
        }
        if (controlsTimeout) {
            clearTimeout(controlsTimeout);
            controlsTimeout = null;
        }
        if (show && isPlaying && !introPlaying) {
            controlsTimeout = setTimeout(function() {
                controls.classList.remove('visible');
            }, 3000);
        }
    }

    // ----- Progress -----
    function updateProgress() {
        if (!video.duration) return;
        var pct = (video.currentTime / video.duration) * 100;
        progressRange.value = pct;
        progressPlayed.style.width = pct + '%';
        currentTimeEl.textContent = formatTime(video.currentTime);
        totalTimeEl.textContent = formatTime(video.duration);
    }

    function updateBuffer() {
        if (!video.buffered.length || !video.duration) return;
        var end = video.buffered.end(video.buffered.length - 1);
        var pct = (end / video.duration) * 100;
        progressBuffer.style.width = pct + '%';
    }

    function seekTo(e) {
        var rect = progressContainer.getBoundingClientRect();
        var x = (e.clientX - rect.left) / rect.width;
        var time = x * video.duration;
        if (isFinite(time)) {
            video.currentTime = time;
        }
    }

    // ----- Volume -----
    function setVolume(vol) {
        video.volume = vol;
        volumeRange.value = vol;
        var icon = 'volume-up';
        if (vol === 0) icon = 'volume-mute';
        else if (vol < 0.5) icon = 'volume-down';
        volumeBtn.innerHTML = '<i class="fas fa-' + icon + '"></i>';
    }

    // ----- Speed -----
    function cycleSpeed() {
        var speeds = [0.5, 0.75, 1, 1.25, 1.5, 2];
        var idx = speeds.indexOf(currentSpeed);
        currentSpeed = speeds[(idx + 1) % speeds.length];
        video.playbackRate = currentSpeed;
        speedDisplay.textContent = currentSpeed + 'x';
    }

    // ----- Fullscreen -----
    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            if (player.requestFullscreen) {
                player.requestFullscreen();
            } else if (player.webkitRequestFullscreen) {
                player.webkitRequestFullscreen();
            } else if (player.msRequestFullscreen) {
                player.msRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) {
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) {
                document.msExitFullscreen();
            }
        }
    }

    // ----- Save Progress -----
    function saveProgress() {
        if (!data.id || !data.temporadaId) return;
        var tiempo = Math.floor(video.currentTime);
        if (tiempo < 5) return;

        var xhr = new XMLHttpRequest();
        xhr.open('POST', BASE_URL + '/ajax/save_progress.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('episodio_id=' + data.id + '&temporada_id=' + data.temporadaId + '&tiempo=' + tiempo);
    }

    // ----- Intro Handling -----
    function playIntro() {
        if (!data.introActiva || !introVideo || !introOverlay) return false;
        if (introSkipped) return false;

        introPlaying = true;
        introOverlay.style.display = 'flex';

        if (introSkipBtn) {
            introSkipBtn.style.display = 'none';
            setTimeout(function() {
                if (introPlaying && introSkipBtn) {
                    introSkipBtn.style.display = 'flex';
                }
            }, (data.introSkipTiempo || 5) * 1000);
        }

        introVideo.currentTime = 0;
        introVideo.play().catch(function() {});

        return true;
    }

    function skipIntro() {
        if (introVideo) {
            introVideo.pause();
            introVideo.currentTime = 0;
        }
        if (introOverlay) {
            introOverlay.style.display = 'none';
        }
        introPlaying = false;
        introSkipped = true;
        video.play().catch(function() {});
    }

    // ----- Event Listeners -----
    if (playBtn) playBtn.addEventListener('click', togglePlay);
    if (playSmallBtn) playSmallBtn.addEventListener('click', togglePlay);
    if (pauseOverlay) pauseOverlay.addEventListener('click', togglePlay);
    if (video) {
        video.addEventListener('click', togglePlay);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

        switch (e.key) {
            case ' ':
            case 'k':
                e.preventDefault();
                togglePlay();
                break;
            case 'f':
                toggleFullscreen();
                break;
            case 'm':
                setVolume(video.volume > 0 ? 0 : 1);
                break;
            case 'ArrowLeft':
                video.currentTime = Math.max(0, video.currentTime - 10);
                break;
            case 'ArrowRight':
                video.currentTime = Math.min(video.duration, video.currentTime + 10);
                break;
            case 'ArrowUp':
                setVolume(Math.min(1, video.volume + 0.1));
                break;
            case 'ArrowDown':
                setVolume(Math.max(0, video.volume - 0.1));
                break;
        }
    });

    // Controls show/hide
    if (player) {
        player.addEventListener('mouseenter', function() { showControls(true); });
        player.addEventListener('mouseleave', function() { showControls(false); });
        player.addEventListener('mousemove', function() { showControls(true); });
    }

    // Video events
    video.addEventListener('play', function() { setPlayState(true); });
    video.addEventListener('pause', function() { setPlayState(false); });
    video.addEventListener('timeupdate', function() {
        updateProgress();
        // Auto-save every 10 seconds
        if (saveTimeout) clearTimeout(saveTimeout);
        saveTimeout = setTimeout(saveProgress, 10000);
    });
    video.addEventListener('progress', updateBuffer);
    video.addEventListener('loadedmetadata', function() {
        totalTimeEl.textContent = formatTime(video.duration);
        // Set initial progress
        if (data.progreso > 5 && data.progreso < video.duration - 10) {
            video.currentTime = data.progreso;
        }
    });

    // Progress seek
    if (progressRange) {
        progressRange.addEventListener('input', function() {
            var pct = parseFloat(this.value);
            var time = (pct / 100) * video.duration;
            if (isFinite(time)) {
                video.currentTime = time;
                progressPlayed.style.width = pct + '%';
                currentTimeEl.textContent = formatTime(time);
            }
        });
    }

    if (progressContainer) {
        progressContainer.addEventListener('click', seekTo);
    }

    // Volume
    if (volumeRange) {
        volumeRange.addEventListener('input', function() {
            setVolume(parseFloat(this.value));
        });
    }

    if (volumeBtn) {
        volumeBtn.addEventListener('click', function() {
            setVolume(video.volume > 0 ? 0 : 1);
        });
    }

    // Speed
    if (speedBtn) {
        speedBtn.addEventListener('click', cycleSpeed);
    }

    // Fullscreen
    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', toggleFullscreen);
    }

    document.addEventListener('fullscreenchange', function() {
        var icon = document.fullscreenElement ? 'compress' : 'expand';
        fullscreenBtn.innerHTML = '<i class="fas fa-' + icon + '"></i>';
    });

    // Rewind / Forward
    if (rewindBtn) {
        rewindBtn.addEventListener('click', function() {
            video.currentTime = Math.max(0, video.currentTime - 10);
        });
    }

    if (forwardBtn) {
        forwardBtn.addEventListener('click', function() {
            video.currentTime = Math.min(video.duration, video.currentTime + 10);
        });
    }

    // PiP
    var pipBtn = document.getElementById('pipBtn');
    if (pipBtn) {
        pipBtn.addEventListener('click', function() {
            if (document.pictureInPictureElement) {
                document.exitPictureInPicture().catch(function() {});
            } else {
                video.requestPictureInPicture().catch(function() {});
            }
        });
    }

    // Progress save on page unload
    window.addEventListener('beforeunload', function() {
        saveProgress();
    });

    // Mark as completed when video ends
    video.addEventListener('ended', function() {
        setPlayState(false);
        // Save as completed
        var xhr = new XMLHttpRequest();
        xhr.open('POST', BASE_URL + '/ajax/mark_completed.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('episodio_id=' + data.id);

        // Auto-play next episode
        if (data.siguienteId && data.autoplay !== false) {
            setTimeout(function() {
                window.location.href = BASE_URL + '/views/watch.php?id=' + data.siguienteId;
            }, 5000);
        }
    });

    // ----- Intro Events -----
    if (introVideo) {
        introVideo.addEventListener('ended', function() {
            skipIntro();
        });

        introVideo.addEventListener('timeupdate', function() {
            if (introVideo.currentTime >= (data.introDuracion || 0) && !introPlaying === false) {
                skipIntro();
            }
        });
    }

    if (introSkipBtn) {
        introSkipBtn.addEventListener('click', skipIntro);
    }

    // ----- Start Playback -----
    function startPlayback() {
        var hasIntro = playIntro();
        if (!hasIntro) {
            video.play().catch(function() {});
        }
    }

    // ----- Like/Dislike -----
    var likeBtn = document.getElementById('likeBtn');
    var dislikeBtn = document.getElementById('dislikeBtn');

    function handleVote(tipo) {
        if (likeBtn && dislikeBtn) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', BASE_URL + '/ajax/vote.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.exito) {
                            var likeCount = document.getElementById('likeCount');
                            var dislikeCount = document.getElementById('dislikeCount');
                            if (likeCount) likeCount.textContent = resp.likes;
                            if (dislikeCount) dislikeCount.textContent = resp.dislikes;

                            likeBtn.classList.toggle('active', resp.voto_actual === 'like');
                            dislikeBtn.classList.toggle('active', resp.voto_actual === 'dislike');
                        }
                    } catch(e) {}
                }
            };
            xhr.send('episodio_id=' + data.id + '&tipo=' + tipo);
        }
    }

    if (likeBtn) {
        likeBtn.addEventListener('click', function() { handleVote('like'); });
    }
    if (dislikeBtn) {
        dislikeBtn.addEventListener('click', function() { handleVote('dislike'); });
    }

    // ----- Favorite -----
    var favBtn = document.getElementById('favBtn');
    if (favBtn) {
        favBtn.addEventListener('click', function() {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', BASE_URL + '/ajax/favorite.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.exito) {
                            favBtn.classList.toggle('active');
                            showToast(resp.mensaje || (favBtn.classList.contains('active') ? 'Agregado a favoritos' : 'Eliminado de favoritos'), 'success');
                        }
                    } catch(e) {}
                }
            };
            xhr.send('episodio_id=' + data.id);
        });
    }

    // ----- Season Selector -----
    var seasonSelect = document.getElementById('seasonSelect');
    if (seasonSelect) {
        seasonSelect.addEventListener('change', function() {
            var seasonId = this.value;
            var xhr = new XMLHttpRequest();
            xhr.open('GET', BASE_URL + '/ajax/episodes.php?temporada_id=' + seasonId, true);
            xhr.onload = function() {
                var list = document.getElementById('episodeList');
                if (list) {
                    list.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        });
    }

    // ----- Start the player! -----
    startPlayback();

})();
