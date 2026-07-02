/**
 * Scissor Seven Streaming - Comments functionality
 * Vanilla JS - Reply, Delete, Report comments
 */

(function() {
    'use strict';

    // ----- Reply to comment -----
    document.querySelectorAll('.reply-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var commentId = this.dataset.comentario;
            var padreInput = document.getElementById('padreId');
            var commentInput = document.getElementById('comentarioInput');
            var cancelBtn = document.getElementById('cancelReply');

            if (padreInput) {
                padreInput.value = commentId;
            }
            if (commentInput) {
                commentInput.focus();
                commentInput.placeholder = 'Escribiendo una respuesta...';
            }
            if (cancelBtn) {
                cancelBtn.style.display = 'inline-flex';
            }
        });
    });

    // ----- Cancel reply -----
    var cancelReply = document.getElementById('cancelReply');
    if (cancelReply) {
        cancelReply.addEventListener('click', function() {
            var padreInput = document.getElementById('padreId');
            var commentInput = document.getElementById('comentarioInput');
            if (padreInput) padreInput.value = '';
            if (commentInput) {
                commentInput.placeholder = 'Escribe un comentario...';
            }
            cancelReply.style.display = 'none';
        });
    }

    // ----- Delete comment -----
    document.querySelectorAll('.delete-comment').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (!confirm('Eliminar este comentario?')) return;

            var commentId = this.dataset.comentario;
            var xhr = new XMLHttpRequest();
            xhr.open('POST', BASE_URL + '/ajax/delete_comment.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.exito) {
                            var el = document.getElementById('comment-' + commentId);
                            if (el) {
                                el.style.transition = 'opacity 0.3s ease';
                                el.style.opacity = '0';
                                setTimeout(function() {
                                    if (el.parentNode) el.remove();
                                }, 300);
                            }
                            if (window.showToast) showToast('Comentario eliminado', 'success');
                        } else {
                            if (window.showToast) showToast(resp.mensaje || 'Error al eliminar', 'error');
                        }
                    } catch(e) {
                        if (window.showToast) showToast('Error al eliminar', 'error');
                    }
                }
            };
            xhr.send('comentario_id=' + commentId);
        });
    });

    // ----- Report comment -----
    document.querySelectorAll('.report-comment').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var commentId = this.dataset.comentario;

            var xhr = new XMLHttpRequest();
            xhr.open('POST', BASE_URL + '/ajax/report_comment.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.exito) {
                            if (window.showToast) showToast('Comentario reportado. Gracias por ayudar a mantener la comunidad.', 'success');
                        } else {
                            if (window.showToast) showToast(resp.mensaje || 'Error al reportar', 'error');
                        }
                    } catch(e) {
                        if (window.showToast) showToast('Error al reportar', 'error');
                    }
                }
            };
            xhr.send('comentario_id=' + commentId);
        });
    });
})();
