<?php // includes/footer.php
// TODO: Revisar la optimización de este archivo php
?>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
                    <div class="navbar-logo" style="width:40px;height:40px;font-size:1rem;">I</div>
                    <div>
                        <strong style="display:block;color:white;font-family:var(--font-display);">U.E. Ingavi</strong>
                        <span style="font-size:.75rem;color:rgba(255,255,255,.6);">Unidad Educativa</span>
                    </div>
                </div>
                <p class="footer-desc">
                    Formando ciudadanos íntegros con valores y competencias para enfrentar los desafíos del siglo XXI. Zona Villa Ingavi, El Alto, La Paz — Bolivia.
                </p>
            </div>
            <div>
                <h4>Navegación</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>index.php">Inicio</a></li>
                    <li><a href="<?= BASE_URL ?>institucional.php">Institución</a></li>
                    <li><a href="<?= BASE_URL ?>avisos.php">Avisos y Noticias</a></li>
                    <li><a href="<?= BASE_URL ?>calendario.php">Calendario Escolar</a></li>
                    <li><a href="<?= BASE_URL ?>documentos.php">Repositorio de Documentos</a></li>
                    <li><a href="<?= BASE_URL ?>contacto.php">Contacto</a></li>
                </ul>
            </div>
            <div>
                <h4>Contacto</h4>
                <div class="footer-contact-item">
                    <i data-feather="map-pin" style="width:15px;height:15px;flex-shrink:0;margin-top:2px;"></i>
                    <span>Av. Arapata entre Av. Huatajata, Zona Villa Ingavi, El Alto</span>
                </div>
                <div class="footer-contact-item">
                    <i data-feather="clock" style="width:15px;height:15px;flex-shrink:0;"></i>
                    <span>Turno Tarde: 13:00 — 18:00</span>
                </div>
                <div class="footer-contact-item">
                    <i data-feather="users" style="width:15px;height:15px;flex-shrink:0;"></i>
                    <span>715 Estudiantes · 38 Docentes</span>
                </div>
                <div class="footer-contact-item">
                    <i data-feather="award" style="width:15px;height:15px;flex-shrink:0;"></i>
                    <span>Distrito Municipal N° 5</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> Unidad Educativa Ingavi — El Alto, Bolivia</span>
            <span>Sistema desarrollado con PHP + MySQL</span>
        </div>
    </div>
</footer>

<script>
// Feather icons
document.addEventListener('DOMContentLoaded', () => {
    if (typeof feather !== 'undefined') feather.replace();
    // Mobile menu
    const toggle = document.getElementById('navToggle');
    const menu   = document.getElementById('navMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => menu.classList.toggle('open'));
    }
});
</script>
</body>
</html>
