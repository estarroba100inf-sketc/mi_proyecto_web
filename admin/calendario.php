<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();

$db     = getDB();
$accion = $_GET['accion'] ?? 'lista';
$id     = (int)($_GET['id'] ?? 0);
$msg    = '';
$error  = '';

$tiposLabels = ['academico'=>'Académico','extracurricular'=>'Extracurricular','feriado'=>'Feriado','examen'=>'Examen','reunion'=>'Reunión'];
$tiposColores = ['academico'=>'#2E7D32','extracurricular'=>'#1565C0','feriado'=>'#C62828','examen'=>'#E65100','reunion'=>'#7B1FA2'];

// ── GUARDAR ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $titulo   = trim($_POST['titulo']   ?? '');
    $desc     = trim($_POST['descripcion'] ?? '');
    $finicio  = $_POST['fecha_inicio']  ?? '';
    $ffin     = $_POST['fecha_fin']     ?? '';
    $tipo     = $_POST['tipo']          ?? 'academico';
    $color    = $tiposColores[$tipo] ?? '#2E7D32';
    $editId   = (int)($_POST['edit_id'] ?? 0);

    if (strlen($titulo) < 3) $error = 'El título es muy corto.';
    if (!$finicio)            $error = 'La fecha de inicio es requerida.';

    if (!$error) {
        $ffin = $ffin ?: null;
        if ($editId > 0) {
            $db->prepare("UPDATE eventos_calendario SET titulo=?,descripcion=?,fecha_inicio=?,fecha_fin=?,tipo=?,color=? WHERE id=?")
               ->execute([$titulo,$desc,$finicio,$ffin,$tipo,$color,$editId]);
            $msg = '✅ Evento actualizado.';
        } else {
            $db->prepare("INSERT INTO eventos_calendario (titulo,descripcion,fecha_inicio,fecha_fin,tipo,color,admin_id) VALUES (?,?,?,?,?,?,?)")
               ->execute([$titulo,$desc,$finicio,$ffin,$tipo,$color,$_SESSION['admin_id']]);
            $msg = '✅ Evento creado.';
        }
        $accion = 'lista';
    } else {
        $accion = ($editId > 0) ? 'editar' : 'nuevo';
    }
}

// ── ELIMINAR ──────────────────────────────────────────────────────
if ($accion === 'eliminar' && $id > 0) {
    $db->prepare("DELETE FROM eventos_calendario WHERE id=?")->execute([$id]);
    $msg = '🗑️ Evento eliminado.'; $accion = 'lista';
}

// ── CARGAR PARA EDITAR ────────────────────────────────────────────
$evCurrent = null;
if ($accion === 'editar' && $id > 0) {
    $s = $db->prepare("SELECT * FROM eventos_calendario WHERE id=?");
    $s->execute([$id]); $evCurrent = $s->fetch();
    if (!$evCurrent) $accion = 'lista';
}

// ── LISTA ─────────────────────────────────────────────────────────
$eventos = $db->query("SELECT * FROM eventos_calendario ORDER BY fecha_inicio DESC")->fetchAll();

$pageTitle  = 'Calendario Escolar';
$activeMenu = 'calendario';
include __DIR__ . '/admin_header.php';
?>

<?php if ($msg):   ?><div class="alert alert-success mb-3"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error mb-3"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($accion === 'nuevo' || $accion === 'editar'): ?>
<div style="margin-bottom:1.5rem;">
    <a href="calendario.php" class="btn btn-secondary btn-sm"><i data-feather="arrow-left"></i> Volver</a>
</div>
<div class="form-card" style="max-width:700px;">
    <h2 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1.5rem;">
        <?= $accion==='editar' ? 'Editar evento' : 'Nuevo evento' ?>
    </h2>
    <form method="POST" action="calendario.php">
        <input type="hidden" name="edit_id" value="<?= $evCurrent['id'] ?? 0 ?>">

        <div class="form-group">
            <label class="form-label">Título del evento *</label>
            <input type="text" name="titulo" class="form-control" required
                   value="<?= htmlspecialchars($evCurrent['titulo'] ?? '') ?>"
                   placeholder="Ej: Inicio de exámenes primer trimestre">
        </div>

        <div class="form-group">
            <label class="form-label">Descripción (opcional)</label>
            <textarea name="descripcion" class="form-control" rows="3"
                      placeholder="Detalles adicionales del evento..."><?= htmlspecialchars($evCurrent['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Fecha de inicio *</label>
                <input type="date" name="fecha_inicio" class="form-control" required
                       value="<?= htmlspecialchars($evCurrent['fecha_inicio'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Fecha de fin <span style="color:var(--gray-400);">(opcional)</span></label>
                <input type="date" name="fecha_fin" class="form-control"
                       value="<?= htmlspecialchars($evCurrent['fecha_fin'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Tipo de evento *</label>
            <select name="tipo" class="form-control form-select" id="tipoSelect">
                <?php foreach ($tiposLabels as $key => $label): ?>
                <option value="<?= $key ?>"
                    data-color="<?= $tiposColores[$key] ?>"
                    <?= ($evCurrent['tipo'] ?? 'academico') === $key ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button type="submit" name="guardar" class="btn btn-primary">
                <i data-feather="save"></i> <?= $accion==='editar' ? 'Actualizar evento' : 'Crear evento' ?>
            </button>
            <a href="calendario.php" class="btn btn-secondary"><i data-feather="x"></i> Cancelar</a>
        </div>
    </form>
</div>

<?php else: ?>
<div style="display:flex;justify-content:flex-end;margin-bottom:1.5rem;">
    <a href="calendario.php?accion=nuevo" class="btn btn-primary"><i data-feather="plus"></i> Nuevo evento</a>
</div>

<div class="table-card">
    <table class="admin-table">
        <thead><tr><th>Título</th><th>Tipo</th><th>Fecha inicio</th><th>Fecha fin</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php if (empty($eventos)): ?>
        <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--gray-500);">No hay eventos.</td></tr>
        <?php else: ?>
        <?php foreach ($eventos as $ev): ?>
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:.6rem;">
                    <span style="width:12px;height:12px;border-radius:3px;background:<?= htmlspecialchars($ev['color']) ?>;flex-shrink:0;display:inline-block;"></span>
                    <?= htmlspecialchars($ev['titulo']) ?>
                </div>
            </td>
            <td><?= $tiposLabels[$ev['tipo']] ?? $ev['tipo'] ?></td>
            <td><?= date('d/m/Y', strtotime($ev['fecha_inicio'])) ?></td>
            <td><?= $ev['fecha_fin'] ? date('d/m/Y', strtotime($ev['fecha_fin'])) : '—' ?></td>
            <td>
                <div style="display:flex;gap:.4rem;">
                    <a href="calendario.php?accion=editar&id=<?= $ev['id'] ?>" class="btn btn-sm btn-warning">
                        <i data-feather="edit-2" style="width:13px;height:13px;"></i>
                    </a>
                    <a href="calendario.php?accion=eliminar&id=<?= $ev['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar este evento?')">
                        <i data-feather="trash-2" style="width:13px;height:13px;"></i>
                    </a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div style="margin-top:1.5rem;">
    <a href="../calendario.php" target="_blank" class="btn btn-outline-green btn-sm">
        <i data-feather="external-link"></i> Ver calendario en el sitio
    </a>
</div>

<?php endif; ?>

<?php include __DIR__ . '/admin_footer.php'; ?>
