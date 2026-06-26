<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();

$db  = getDB();
$msg = '';
$id  = (int)($_GET['ver'] ?? 0);

// Marcar como leído si se abre
if ($id > 0) {
    $db->prepare("UPDATE contactos SET leido=1 WHERE id=?")->execute([$id]);
}

// Marcar como respondido
if (isset($_GET['respondido']) && (int)$_GET['respondido'] > 0) {
    $db->prepare("UPDATE contactos SET respondido=1 WHERE id=?")->execute([(int)$_GET['respondido']]);
    $msg = '✅ Consulta marcada como respondida.';
    $id  = (int)$_GET['respondido'];
}

// Eliminar
if (isset($_GET['eliminar']) && (int)$_GET['eliminar'] > 0) {
    $db->prepare("DELETE FROM contactos WHERE id=?")->execute([(int)$_GET['eliminar']]);
    $msg = '🗑️ Consulta eliminada.';
    $id  = 0;
}

// Cargar consulta específica
$consulta = null;
if ($id > 0) {
    $s = $db->prepare("SELECT * FROM contactos WHERE id=?");
    $s->execute([$id]);
    $consulta = $s->fetch();
}

// Lista de consultas
$filtro = $_GET['filtro'] ?? 'todas';
$where  = "WHERE 1=1";
if ($filtro === 'nuevas')     $where = "WHERE leido=0";
if ($filtro === 'respondidas') $where = "WHERE respondido=1";
if ($filtro === 'pendientes') $where = "WHERE leido=1 AND respondido=0";

$contactos = $db->query("SELECT * FROM contactos $where ORDER BY creado_en DESC")->fetchAll();

// Conteos para tabs
$cNuevas      = $db->query("SELECT COUNT(*) FROM contactos WHERE leido=0")->fetchColumn();
$cPendientes  = $db->query("SELECT COUNT(*) FROM contactos WHERE leido=1 AND respondido=0")->fetchColumn();
$cRespondidas = $db->query("SELECT COUNT(*) FROM contactos WHERE respondido=1")->fetchColumn();
$cTodas       = $db->query("SELECT COUNT(*) FROM contactos")->fetchColumn();

$pageTitle  = 'Consultas de Contacto';
$activeMenu = 'contactos';
include __DIR__ . '/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:<?= $consulta ? '1fr 1.2fr' : '1fr' ?>;gap:1.5rem;align-items:start;">

    <!-- LISTA -->
    <div>
        <!-- Filtros -->
        <div style="display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:1.25rem;">
            <?php $filtros = ['todas'=>"Todas ($cTodas)",'nuevas'=>"Sin leer ($cNuevas)",'pendientes'=>"Pendientes ($cPendientes)",'respondidas'=>"Respondidas ($cRespondidas)"]; ?>
            <?php foreach ($filtros as $key => $label): ?>
            <a href="contactos.php?filtro=<?= $key ?>" class="filter-chip <?= $filtro===$key?'active':'' ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <div class="table-card">
            <?php if (empty($contactos)): ?>
            <div class="empty-state" style="padding:2.5rem;"><i data-feather="mail" style="width:40px;height:40px;display:block;margin:0 auto 1rem;opacity:.3;"></i><p>No hay consultas en esta sección.</p></div>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;">
                <?php foreach ($contactos as $c): ?>
                <a href="contactos.php?ver=<?= $c['id'] ?>&filtro=<?= $filtro ?>"
                   style="padding:1rem 1.25rem;border-bottom:1px solid var(--gray-100);text-decoration:none;display:block;transition:background .2s;background:<?= ($id===$c['id'])?'var(--green-pale)':($c['leido']?'white':'#F0FFF4') ?>;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.2rem;">
                                <?php if (!$c['leido']): ?>
                                <span style="width:8px;height:8px;border-radius:50%;background:var(--green-main);flex-shrink:0;display:inline-block;"></span>
                                <?php endif; ?>
                                <strong style="color:var(--gray-900);font-size:.9rem;"><?= htmlspecialchars($c['nombre']) ?></strong>
                            </div>
                            <p style="color:var(--gray-700);font-size:.82rem;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($c['asunto']) ?></p>
                        </div>
                        <div style="text-align:right;flex-shrink:0;">
                            <span style="font-size:.72rem;color:var(--gray-500);"><?= date('d/m/Y', strtotime($c['creado_en'])) ?></span>
                            <?php if ($c['respondido']): ?>
                            <span style="display:block;font-size:.65rem;color:#2E7D32;font-weight:700;">✓ Respondida</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- DETALLE -->
    <?php if ($consulta): ?>
    <div class="table-card">
        <div style="padding:1.5rem;border-bottom:1px solid var(--gray-200);">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
                <h3 style="font-family:var(--font-display);color:var(--green-dark);"><?= htmlspecialchars($consulta['asunto']) ?></h3>
                <a href="contactos.php?filtro=<?= $filtro ?>" class="btn btn-sm btn-secondary"><i data-feather="x"></i></a>
            </div>
        </div>
        <div style="padding:1.5rem;">
            <!-- Datos del remitente -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
                <div>
                    <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-500);">Nombre</span>
                    <p style="margin:.2rem 0 0;color:var(--gray-900);font-weight:600;"><?= htmlspecialchars($consulta['nombre']) ?></p>
                </div>
                <div>
                    <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-500);">Correo</span>
                    <p style="margin:.2rem 0 0;"><a href="mailto:<?= htmlspecialchars($consulta['email']) ?>"><?= htmlspecialchars($consulta['email']) ?></a></p>
                </div>
                <?php if ($consulta['telefono']): ?>
                <div>
                    <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-500);">Teléfono</span>
                    <p style="margin:.2rem 0 0;color:var(--gray-900);"><?= htmlspecialchars($consulta['telefono']) ?></p>
                </div>
                <?php endif; ?>
                <div>
                    <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-500);">Fecha</span>
                    <p style="margin:.2rem 0 0;color:var(--gray-900);"><?= date('d/m/Y H:i', strtotime($consulta['creado_en'])) ?></p>
                </div>
            </div>

            <!-- Mensaje -->
            <div style="background:var(--gray-50);border-radius:var(--radius-sm);padding:1.25rem;margin-bottom:1.5rem;border:1px solid var(--gray-200);">
                <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-500);display:block;margin-bottom:.6rem;">Mensaje</span>
                <p style="color:var(--gray-800);line-height:1.7;margin:0;"><?= nl2br(htmlspecialchars($consulta['mensaje'])) ?></p>
            </div>

            <!-- Acciones -->
            <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                <a href="mailto:<?= htmlspecialchars($consulta['email']) ?>?subject=Re: <?= urlencode($consulta['asunto']) ?>" class="btn btn-primary btn-sm">
                    <i data-feather="mail"></i> Responder por correo
                </a>
                <?php if (!$consulta['respondido']): ?>
                <a href="contactos.php?respondido=<?= $consulta['id'] ?>&filtro=<?= $filtro ?>" class="btn btn-outline-green btn-sm">
                    <i data-feather="check"></i> Marcar como respondida
                </a>
                <?php endif; ?>
                <a href="contactos.php?eliminar=<?= $consulta['id'] ?>&filtro=<?= $filtro ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar esta consulta?')">
                    <i data-feather="trash-2"></i> Eliminar
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
