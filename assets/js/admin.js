/**
 * Scissor Seven Streaming - Admin JavaScript
 * Vanilla JS - Sidebar toggle, form validation
 */

(function() {
    'use strict';

    // ----- Sidebar Toggle (mobile) -----
    var sidebarToggle = document.getElementById('sidebarToggle');
    var sidebar = document.querySelector('.admin-sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });

        // Close sidebar on click outside (mobile)
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }

    // ----- File input preview -----
    document.querySelectorAll('input[type="file"]').forEach(function(input) {
        input.addEventListener('change', function() {
            if (this.accept && this.accept.includes('image') && this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = input.parentElement.querySelector('.preview-img');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'preview-img';
                        preview.style.cssText = 'max-width:200px;margin-top:10px;border-radius:4px;border:1px solid #ddd;';
                        input.parentElement.appendChild(preview);
                    }
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // ----- Confirm delete forms -----
    document.querySelectorAll('form[onsubmit]').forEach(function(form) {
        var original = form.onsubmit;
        form.onsubmit = null;
        form.addEventListener('submit', function(e) {
            if (typeof original === 'string') {
                if (!confirm(original.replace('return confirm(\'', '').replace('\')', ''))) {
                    e.preventDefault();
                }
            }
        });
    });

    console.log('Admin panel initialized');
})();
