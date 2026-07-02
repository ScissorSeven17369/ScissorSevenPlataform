/**
 * Scissor Seven Streaming - Search functionality
 * Vanilla JS - Live search with instant results
 */

(function() {
    'use strict';

    var searchInput = document.getElementById('searchInput');
    var searchResults = document.getElementById('searchResults');
    var searchTimeout = null;

    if (!searchInput || !searchResults) return;

    searchInput.addEventListener('input', function() {
        var query = this.value.trim();

        if (searchTimeout) clearTimeout(searchTimeout);

        if (query.length < 2) {
            searchResults.classList.remove('active');
            searchResults.innerHTML = '';
            return;
        }

        searchTimeout = setTimeout(function() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', BASE_URL + '/ajax/live_search.php?q=' + encodeURIComponent(query), true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var data = JSON.parse(xhr.responseText);
                        if (data.length > 0) {
                            var html = '';
                            data.forEach(function(item) {
                                var thumb = item.miniatura
                                    ? '<img src="' + BASE_URL + '/uploads/thumbnails/' + item.miniatura + '" alt="' + item.titulo + '">'
                                    : '<div style="width:80px;height:45px;background:#1a1a2e;border-radius:4px;display:flex;align-items:center;justify-content:center;color:#666;"><i class="fas fa-film"></i></div>';
                                html += '<a href="' + BASE_URL + '/views/watch.php?id=' + item.id + '" class="search-result-item">' +
                                    thumb +
                                    '<div class="search-result-info">' +
                                    '<h4>' + escapeHtml(item.titulo) + '</h4>' +
                                    '<p>Temp. ' + item.temporada_numero + ' · Ep. ' + item.numero + '</p>' +
                                    '</div></a>';
                            });
                            searchResults.innerHTML = html;
                            searchResults.classList.add('active');
                        } else {
                            searchResults.innerHTML = '<div style="padding:16px;text-align:center;color:#666;">No se encontraron resultados</div>';
                            searchResults.classList.add('active');
                        }
                    } catch (e) {
                        searchResults.classList.remove('active');
                    }
                }
            };
            xhr.send();
        }, 300);
    });

    // Close search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('active');
        }
    });

    // Cerrar con Escape
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            searchResults.classList.remove('active');
            this.blur();
        }
    });

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
})();
