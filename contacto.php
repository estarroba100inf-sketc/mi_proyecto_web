<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Contacto';
$activeNav = 'contacto';

$db = getDB();
$errores = [];
$exito   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $asunto  = trim($_POST['asunto']  ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    // Validaciones
    if (strlen($nombre)  < 3)  $errores['nombre']  = 'El nombre debe tener al menos 3 caracteres.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores['email'] = 'Ingrese un correo electrónico válido.';
    if (strlen($asunto)  < 5)  $errores['asunto']  = 'El asunto debe tener al menos 5 caracteres.';
    if (strlen($mensaje) < 20) $errores['mensaje'] = 'El mensaje debe tener al menos 20 caracteres.';

    if (empty($errores)) {
        $stmt = $db->prepare("INSERT INTO contactos (nombre, email, telefono, asunto, mensaje) VALUES (?,?,?,?,?)");
        $stmt->execute([$nombre, $email, $telefono ?: null, $asunto, $mensaje]);
        $exito = true;
        // Limpiar
        $nombre = $email = $telefono = $asunto = $mensaje = '';
    }
}

include __DIR__ . '/includes/header.php';
?>

<div style="background:var(--green-main);color:white;padding:2.5rem 0;">
    <div class="container">
        <div style="display:flex;align-items:center;gap:.5rem;opacity:.8;font-size:.85rem;margin-bottom:.5rem;">
            <a href="index.php" style="color:white;">Inicio</a> <span>/</span> <span>Contacto</span>
        </div>
        <h1 style="font-family:var(--font-display);font-size:2rem;">Contáctenos</h1>
        <p style="opacity:.85;margin-top:.4rem;">Resolveremos sus consultas a la brevedad posible</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:start;">

            <!-- FORMULARIO -->
            <div>
                <h2 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:.5rem;">Envíenos un mensaje</h2>
                <p class="text-muted text-sm mb-3">Complete el formulario y nos comunicaremos con usted.</p>

                <?php if ($exito): ?>
                <div class="alert alert-success">
                    <i data-feather="check-circle" style="width:20px;height:20px;"></i>
                    <div>
                        <strong>¡Mensaje enviado exitosamente!</strong><br>
                        <span style="font-size:.85rem;">Hemos recibido su consulta. Nos pondremos en contacto a la brevedad.</span>
                    </div>
                </div>
                <?php endif; ?>

                <form method="POST" action="contacto.php" class="form-card" style="max-width:100%;padding:0;border:none;box-shadow:none;background:transparent;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nombre completo *</label>
                            <input type="text" name="nombre" class="form-control <?= isset($errores['nombre'])?'border-red':'' ?>"
                                   value="<?= htmlspecialchars($nombre ?? '') ?>" placeholder="Ej: María Pérez">
                            <?php if (isset($errores['nombre'])): ?><span class="form-error"><?= $errores['nombre'] ?></span><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Correo electrónico *</label>
                            <input type="email" name="email" class="form-control <?= isset($errores['email'])?'border-red':'' ?>"
                                   value="<?= htmlspecialchars($email ?? '') ?>" placeholder="correo@ejemplo.com">
                            <?php if (isset($errores['email'])): ?><span class="form-error"><?= $errores['email'] ?></span><?php endif; ?>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Teléfono <span style="color:var(--gray-400);">(opcional)</span></label>
                            <input type="tel" name="telefono" class="form-control"
                                   value="<?= htmlspecialchars($telefono ?? '') ?>" placeholder="Ej: 77712345">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Asunto *</label>
                            <input type="text" name="asunto" class="form-control <?= isset($errores['asunto'])?'border-red':'' ?>"
                                   value="<?= htmlspecialchars($asunto ?? '') ?>" placeholder="Ej: Consulta sobre inscripción">
                            <?php if (isset($errores['asunto'])): ?><span class="form-error"><?= $errores['asunto'] ?></span><?php endif; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mensaje *</label>
                        <textarea name="mensaje" class="form-control <?= isset($errores['mensaje'])?'border-red':'' ?>"
                                  placeholder="Escriba aquí su consulta, comentario o sugerencia..."><?= htmlspecialchars($mensaje ?? '') ?></textarea>
                        <?php if (isset($errores['mensaje'])): ?><span class="form-error"><?= $errores['mensaje'] ?></span><?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        <i data-feather="send"></i> Enviar mensaje
                    </button>
                </form>
            </div>

            <!-- INFO DE CONTACTO -->
            <div>
                <h2 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:.5rem;">Información de contacto</h2>
                <p class="text-muted text-sm mb-3">También puede visitarnos directamente en nuestra institución.</p>

                <div style="display:flex;flex-direction:column;gap:1rem;">

                    <div class="card">
                        <div class="card-body" style="display:flex;gap:1rem;align-items:center;">
                            <div style="width:48px;height:48px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                                <i data-feather="map-pin" style="width:22px;height:22px;"></i>
                            </div>
                            <div>
                                <strong style="display:block;color:var(--gray-900);margin-bottom:.2rem;">Dirección</strong>
                                <span class="text-muted text-sm">Av. Arapata entre Av. Huatajata<br>Zona Villa Ingavi, El Alto — La Paz</span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body" style="display:flex;gap:1rem;align-items:center;">
                            <div style="width:48px;height:48px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                                <i data-feather="clock" style="width:22px;height:22px;"></i>
                            </div>
                            <div>
                                <strong style="display:block;color:var(--gray-900);margin-bottom:.2rem;">Horario de atención</strong>
                                <span class="text-muted text-sm">Lunes a Viernes<br>13:00 — 18:30</span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body" style="display:flex;gap:1rem;align-items:center;">
                            <div style="width:48px;height:48px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                                <i data-feather="users" style="width:22px;height:22px;"></i>
                            </div>
                            <div>
                                <strong style="display:block;color:var(--gray-900);margin-bottom:.2rem;">Secretaría</strong>
                                <span class="text-muted text-sm">Atención administrativa y académica<br>en horario de clases</span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body" style="display:flex;gap:1rem;align-items:center;">
                            <div style="width:48px;height:48px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                                <i data-feather="layers" style="width:22px;height:22px;"></i>
                            </div>
                            <div>
                                <strong style="display:block;color:var(--gray-900);margin-bottom:.2rem;">Distrito Educativo</strong>
                                <span class="text-muted text-sm">Distrito Municipal Nº 5<br>Subdirección de Educación El Alto</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mapa embed visual -->
                <div style="margin-top:1.5rem;background:var(--gray-100);border-radius:var(--radius);padding:1.5rem;text-align:center;border:1px solid var(--gray-200);">
                    <i data-feather="map" style="width:40px;height:40px;color:var(--green-light);margin-bottom:.75rem;"></i>
                    <p class="text-muted text-sm">Zona Villa Ingavi, El Alto — La Paz, Bolivia</p>
                    <a href="https://maps.google.com/?q=Villa+Ingavi+El+Alto+Bolivia" target="_blank" rel="noopener" class="btn btn-outline-green btn-sm mt-2">
                        <i data-feather="external-link"></i> Ver en Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.border-red { border-color: var(--red) !important; }
@media(max-width:768px) {
    .section .container > div { grid-template-columns: 1fr !important; }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
