<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();

$db  = getDB();
$msg = '';
$err = '';

$secciones = ['mision' => 'Misión', 'vision' => 'Visión', 'historia' => 'Historia', 'valores' => 'Valores'];
$seccionActiva = $_GET['seccion'] ?? 'mision';
if (!isset($secciones[$seccionActiva])) $seccionActiva = 'mision';

// Guardar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $sec      = $_POST['seccion'] ?? '';
    $contenido = trim($_POST['contenido'] ?? '');
    if (!isset($secciones[$sec])) { $err = 'Sección inválida.'; }
    elseif (strlen($contenido) < 10) { $err = 'El contenido es muy corto.'; }
    else {
        $stmt = $db->prepare("INSERT INTO informacion_institucional (seccion, contenido) VALUES (?,?) ON DUPLICATE KEY UPDATE contenido=?, actualizado_en=NOW()");
        $stmt->execute([$sec, $contenido, $contenido]);
        $msg = '✅ Información actualizada correctamente.';
        $seccionActiva = $sec;
    }
}

// Cargar contenidos actuales
$info = [];
$rows = $db->query("SELECT seccion, contenido, actualizado_en FROM informacion_institucional")->fetchAll();
foreach ($rows as $r) $info[$r['seccion']] = $r;

$pageTitle  = 'Información Institucional';
$activeMenu = 'institucional';
include __DIR__ . '/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error mb-3"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<p class="text-muted text-sm mb-3">Edite el contenido institucional que se muestra en el sitio público.</p>

<!-- Tabs de sección -->
<div class="info-tabs mb-3">
    <?php foreach ($secciones as $key => $label): ?>
    <a href="institucional.php?seccion=<?= $key ?>" class="tab-btn <?= $seccionActiva===$key?'active':'' ?>">
        <?= $label ?>
        <?php if (isset($info[$key])): ?>
        <span style="font-size:.65rem;color:var(--gray-500);display:block;">Actualizado: <?= date('d/m/Y', strtotime($info[$key]['actualizado_en'])) ?></span>
        <?php else: ?>
        <span style="font-size:.65rem;color:var(--red);">Sin contenido</span>
        <?php endif; ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="form-card" style="max-width:820px;">
    <h3 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1.25rem;">
        Editando: <?= $secciones[$seccionActiva] ?>
    </h3>
    <form method="POST" action="institucional.php">
        <input type="hidden" name="seccion" value="<?= htmlspecialchars($seccionActiva) ?>">

        <?php if ($seccionActiva === 'valores'): ?>
        <div class="alert alert-info mb-3">
            <i data-feather="info" style="width:16px;height:16px;"></i>
            Ingrese los valores separados por coma. Ej: Respeto, Honestidad, Solidaridad
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label class="form-label">Contenido de la sección "<?= $secciones[$seccionActiva] ?>"</label>
            <textarea name="contenido" class="form-control" rows="10" required
                      placeholder="Escriba el contenido..."><?= htmlspecialchars($info[$seccionActiva]['contenido'] ?? '') ?></textarea>
        </div>

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button type="submit" name="guardar" class="btn btn-primary">
                <i data-feather="save"></i> Guardar cambios
            </button>
            <a href="../institucional.php" target="_blank" class="btn btn-secondary">
                <i data-feather="external-link"></i> Ver en sitio
            </a>
        </div>
    </form>
</div>

<!-- Vista previa -->
<?php if (!empty($info[$seccionActiva]['contenido'])): ?>
<div style="margin-top:2rem;">
    <h4 style="color:var(--gray-600);font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.75rem;">Vista previa actual:</h4>
    <div class="info-card" style="max-width:820px;">
        <?= nl2br(htmlspecialchars($info[$seccionActiva]['contenido'])) ?>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/admin_footer.php'; ?>
