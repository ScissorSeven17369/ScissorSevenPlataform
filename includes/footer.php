<?php
/**
 * Footer de la aplicacion
 * 
 * Incluye el pie de pagina con informacion, enlaces,
 * creditos, y los scripts JavaScript necesarios.
 */
?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>Scissor Seven</h3>
                    <p>Plataforma de streaming dedicada a la serie Scissor Seven. Disfruta de todos los episodios, temporadas y contenido exclusivo.</p>
                </div>
                <div class="footer-links">
                    <h4>Navegacion</h4>
                    <ul>
                        <li><a href="<?= BASE_URL ?>">Inicio</a></li>
                        <li><a href="<?= BASE_URL ?>/views/seasons.php">Temporadas</a></li>
                        <li><a href="<?= BASE_URL ?>/views/search.php">Buscar</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Cuenta</h4>
                    <ul>
                        <?php if (esta_logueado()): ?>
                            <li><a href="<?= BASE_URL ?>/views/profile.php">Mi Perfil</a></li>
                            <li><a href="<?= BASE_URL ?>/views/favorites.php">Favoritos</a></li>
                            <li><a href="<?= BASE_URL ?>/logout.php">Cerrar Sesion</a></li>
                        <?php else: ?>
                            <li><a href="<?= BASE_URL ?>/views/login.php">Iniciar Sesion</a></li>
                            <li><a href="<?= BASE_URL ?>/views/register.php">Registrarse</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Terminos de Uso</a></li>
                        <li><a href="#">Politica de Privacidad</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Scissor Seven Streaming. Todos los derechos reservados.</p>
                <p class="footer-credits">Desarrollado con PHP, MySQL, JavaScript Vanilla</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?= JS_URL ?>/main.js"></script>
    <script src="<?= JS_URL ?>/search.js"></script>

    <?php if (isset($scripts_adicionales)): ?>
        <?php foreach ($scripts_adicionales as $script): ?>
            <script src="<?= JS_URL ?>/<?= $script ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
