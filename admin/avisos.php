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

// Categorías
$categorias = $db->query("SELECT * FROM categorias_avisos ORDER BY nombre")->fetchAll();

// ── GUARDAR (nuevo o editar) ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $titulo     = trim($_POST['titulo']     ?? '');
    $contenido  = trim($_POST['contenido']  ?? '');
    $cat_id     = (int)($_POST['categoria_id'] ?? 0) ?: null;
    $urgente    = isset($_POST['urgente'])  ? 1 : 0;
    $publicado  = isset($_POST['publicado']) ? 1 : 0;
    $editId     = (int)($_POST['edit_id']  ?? 0);

    if (strlen($titulo) < 5)   $error = 'El título debe tener al menos 5 caracteres.';
    if (strlen($contenido) < 10) $error = 'El contenido es muy corto.';

    if (!$error) {
        if ($editId > 0) {
            $db->prepare("UPDATE avisos SET titulo=?,contenido=?,categoria_id=?,urgente=?,publicado=?,actualizado_en=NOW() WHERE id=?")
               ->execute([$titulo,$contenido,$cat_id,$urgente,$publicado,$editId]);
            $msg = '✅ Aviso actualizado correctamente.';
        } else {
            $db->prepare("INSERT INTO avisos (titulo,contenido,categoria_id,urgente,publicado,admin_id) VALUES (?,?,?,?,?,?)")
               ->execute([$titulo,$contenido,$cat_id,$urgente,$publicado,$_SESSION['admin_id']]);
            $msg = '✅ Aviso publicado correctamente.';
        }
        $accion = 'lista';
    } else {
        $accion = ($editId > 0) ? 'editar' : 'nuevo';
    }
}

// ── ELIMINAR ──────────────────────────────────────────────────────
if ($accion === 'eliminar' && $id > 0) {
    $db->prepare("DELETE FROM avisos WHERE id=?")->execute([$id]);
    $msg    = '🗑️ Aviso eliminado.';
    $accion = 'lista';
}

// ── TOGGLE PUBLICADO ──────────────────────────────────────────────
if ($accion === 'toggle' && $id > 0) {
    $db->prepare("UPDATE avisos SET publicado = NOT publicado WHERE id=?")->execute([$id]);
    $accion = 'lista';
}

// ── CARGAR AVISO PARA EDITAR ──────────────────────────────────────
$avisoCurrent = null;
if ($accion === 'editar' && $id > 0) {
    $avisoCurrent = $db->prepare("SELECT * FROM avisos WHERE id=?");
    $avisoCurrent->execute([$id]);
    $avisoCurrent = $avisoCurrent->fetch();
    if (!$avisoCurrent) { $accion = 'lista'; }
}

// ── LISTA ─────────────────────────────────────────────────────────
$busq  = trim($_GET['q'] ?? '');
$where = "WHERE 1=1";
$params= [];
if ($busq) { $where .= " AND (a.titulo LIKE ? OR a.contenido LIKE ?)"; $params[] = "%$busq%"; $params[] = "%$busq%"; }
$stmtList = $db->prepare("SELECT a.*, c.nombre AS cat FROM avisos a LEFT JOIN categorias_avisos c ON a.categoria_id=c.id $where ORDER BY a.creado_en DESC");
$stmtList->execute($params);
$avisos = $stmtList->fetchAll();

$pageTitle  = 'Gestión de Avisos';
$activeMenu = 'avisos';
include __DIR__ . '/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success mb-3"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error mb-3"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($accion === 'nuevo' || $accion === 'editar'): ?>
<!-- ──────────────── FORMULARIO ──────────────── -->
<div style="margin-bottom:1.5rem;">
    <a href="avisos.php" class="btn btn-secondary btn-sm"><i data-feather="arrow-left"></i> Volver a la lista</a>
</div>

<div class="form-card" style="max-width:760px;">
    <h2 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1.5rem;">
        <?= $accion==='editar' ? 'Editar aviso' : 'Nuevo aviso' ?>
    </h2>
    <form method="POST" action="avisos.php">
        <input type="hidden" name="edit_id" value="<?= $avisoCurrent['id'] ?? 0 ?>">

        <div class="form-group">
            <label class="form-label">Título *</label>
            <input type="text" name="titulo" class="form-control" required
                   value="<?= htmlspecialchars($avisoCurrent['titulo'] ?? ($_POST['titulo'] ?? '')) ?>"
                   placeholder="Título del aviso o comunicado">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Categoría</label>
                <select name="categoria_id" class="form-control form-select">
                    <option value="">— Sin categoría —</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($avisoCurrent['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display:flex;flex-direction:column;justify-content:flex-end;gap:.75rem;padding-bottom:.1rem;">
                <label class="form-check">
                    <input type="checkbox" name="urgente" value="1" <?= ($avisoCurrent['urgente'] ?? 0) ? 'checked' : '' ?>>
                    <span>Marcar como <strong>URGENTE</strong></span>
                </label>
                <label class="form-check">
                    <input type="checkbox" name="publicado" value="1" <?= ($avisoCurrent['publicado'] ?? 1) ? 'checked' : '' ?>>
                    <span>Publicar en el sitio web</span>
                </label>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Contenido *</label>
            <textarea name="contenido" class="form-control" rows="8" required
                      placeholder="Escriba el contenido completo del aviso..."><?= htmlspecialchars($avisoCurrent['contenido'] ?? ($_POST['contenido'] ?? '')) ?></textarea>
        </div>

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button type="submit" name="guardar" class="btn btn-primary">
                <i data-feather="save"></i> <?= $accion==='editar' ? 'Actualizar aviso' : 'Publicar aviso' ?>
            </button>
            <a href="avisos.php" class="btn btn-secondary"><i data-feather="x"></i> Cancelar</a>
        </div>
    </form>
</div>

<?php else: ?>
<!-- ──────────────── LISTA ──────────────── -->
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
    <form method="GET" action="avisos.php">
        <div class="search-bar" style="max-width:320px;">
            <input type="text" name="q" placeholder="Buscar aviso..." value="<?= htmlspecialchars($busq) ?>">
            <button type="submit"><i data-feather="search" style="width:14px;height:14px;"></i></button>
        </div>
    </form>
    <a href="avisos.php?accion=nuevo" class="btn btn-primary"><i data-feather="plus"></i> Nuevo aviso</a>
</div>

<div class="table-card">
    <table class="admin-table">
        <thead><tr>
            <th>Título</th><th>Categoría</th><th>Estado</th><th>Urgente</th><th>Fecha</th><th>Acciones</th>
        </tr></thead>
        <tbody>
        <?php if (empty($avisos)): ?>
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--gray-500);">No hay avisos aún.</td></tr>
        <?php else: ?>
        <?php foreach ($avisos as $av): ?>
        <tr>
            <td style="max-width:280px;">
                <strong style="display:block;"><?= htmlspecialchars(mb_substr($av['titulo'],0,55)) ?></strong>
                <span style="font-size:.75rem;color:var(--gray-500);"><?= htmlspecialchars(mb_substr(strip_tags($av['contenido']),0,60)) ?>...</span>
            </td>
            <td><?= htmlspecialchars($av['cat'] ?? '—') ?></td>
            <td>
                <a href="avisos.php?accion=toggle&id=<?= $av['id'] ?>" title="Click para cambiar estado">
                    <?php if ($av['publicado']): ?>
                    <span style="background:#E8F5E9;color:#2E7D32;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">● Publicado</span>
                    <?php else: ?>
                    <span style="background:#F5F5F5;color:#757575;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">○ Borrador</span>
                    <?php endif; ?>
                </a>
            </td>
            <td>
                <?php if ($av['urgente']): ?>
                <span class="badge-urgente">🔴 Sí</span>
                <?php else: ?>
                <span style="color:var(--gray-400);font-size:.82rem;">—</span>
                <?php endif; ?>
            </td>
            <td style="white-space:nowrap;"><?= date('d/m/Y', strtotime($av['creado_en'])) ?></td>
            <td>
                <div style="display:flex;gap:.4rem;">
                    <a href="avisos.php?accion=editar&id=<?= $av['id'] ?>" class="btn btn-sm btn-warning" title="Editar">
                        <i data-feather="edit-2" style="width:13px;height:13px;"></i>
                    </a>
                    <a href="../aviso.php?id=<?= $av['id'] ?>" target="_blank" class="btn btn-sm btn-secondary" title="Ver en sitio">
                        <i data-feather="eye" style="width:13px;height:13px;"></i>
                    </a>
                    <a href="avisos.php?accion=eliminar&id=<?= $av['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar este aviso permanentemente?')" title="Eliminar">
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

<?php endif; ?>

<?php include __DIR__ . '/admin_footer.php'; ?>
