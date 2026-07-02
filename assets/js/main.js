/**
 * Scissor Seven Streaming - Main JavaScript
 * Vanilla JS - Navigation, UI interactions, Dropdowns, Carousel, Notifications
 */

document.addEventListener('DOMContentLoaded', function() {

    // ----- Navbar Toggle (Mobile) -----
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    const navbarOverlay = document.getElementById('navbarOverlay');

    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
            if (navbarOverlay) navbarOverlay.classList.toggle('active');
        });

        if (navbarOverlay) {
            navbarOverlay.addEventListener('click', function() {
                navbarMenu.classList.remove('active');
                navbarOverlay.classList.remove('active');
            });
        }
    }

    // ----- User Dropdown -----
    const userDropdownBtn = document.getElementById('userDropdownBtn');
    const userDropdownMenu = document.getElementById('userDropdownMenu');

    if (userDropdownBtn && userDropdownMenu) {
        userDropdownBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdownMenu.classList.toggle('active');
        });

        document.addEventListener('click', function() {
            userDropdownMenu.classList.remove('active');
        });

        userDropdownMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }

    // ----- Episode Carousels -----
    document.querySelectorAll('.episode-carousel').forEach(function(carousel) {
        const track = carousel.querySelector('.carousel-track');
        const prevBtn = carousel.querySelector('.carousel-prev');
        const nextBtn = carousel.querySelector('.carousel-next');

        if (!track || !prevBtn || !nextBtn) return;

        var scrollAmount = 300;

        prevBtn.addEventListener('click', function() {
            track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });

        nextBtn.addEventListener('click', function() {
            track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });
    });

    // ----- Auto-dismiss Notifications -----
    document.querySelectorAll('.notificacion').forEach(function(notif) {
        setTimeout(function() {
            if (notif.parentNode) {
                notif.style.transition = 'opacity 0.5s ease';
                notif.style.opacity = '0';
                setTimeout(function() {
                    if (notif.parentNode) notif.remove();
                }, 500);
            }
        }, 5000);
    });

    // ----- Avatar Upload (auto-submit) -----
    const avatarInput = document.getElementById('avatarInput');
    if (avatarInput) {
        avatarInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                document.getElementById('avatarForm').submit();
            }
        });
    }

    // ----- Share Button -----
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
        shareBtn.addEventListener('click', function() {
            if (navigator.share) {
                navigator.share({
                    title: document.title,
                    url: window.location.href
                }).catch(function() {});
            } else {
                // Fallback: copiar URL
                var tempInput = document.createElement('input');
                tempInput.value = window.location.href;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                showToast('URL copiada al portapapeles', 'success');
            }
        });
    }

    // ----- Toast Notification -----
    window.showToast = function(message, type) {
        type = type || 'info';
        var toast = document.createElement('div');
        toast.className = 'notificacion notificacion-' + type;
        toast.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle') + '"></i>' +
                          '<span>' + message + '</span>' +
                          '<button class="notificacion-cerrar" onclick="this.parentElement.remove()">&times;</button>';
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.style.transition = 'opacity 0.5s ease';
            toast.style.opacity = '0';
            setTimeout(function() {
                if (toast.parentNode) toast.remove();
            }, 500);
        }, 4000);
    };

    // ----- Confirm Dialogs -----
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm || 'Esta seguro?')) {
                e.preventDefault();
            }
        });
    });
});
