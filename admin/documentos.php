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

$catLabels = ['formularios'=>'Formularios','reglamentos'=>'Reglamentos','utiles'=>'Lista de Útiles','circulares'=>'Circulares','otros'=>'Otros'];

// Directorio de subida
$uploadDir = __DIR__ . '/../assets/uploads/pdfs/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// ── GUARDAR ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $nombre    = trim($_POST['nombre']    ?? '');
    $desc      = trim($_POST['descripcion'] ?? '');
    $categoria = $_POST['categoria'] ?? 'otros';
    $publicado = isset($_POST['publicado']) ? 1 : 0;
    $editId    = (int)($_POST['edit_id']  ?? 0);

    if (strlen($nombre) < 3) $error = 'El nombre es muy corto.';

    // Subida de archivo PDF
    $rutaArchivo = '';
    $tamanioKb   = 0;

    if (!$error && isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $tmpName  = $_FILES['archivo']['tmp_name'];
        $origName = basename($_FILES['archivo']['name']);
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        if ($ext !== 'pdf') {
            $error = 'Solo se permiten archivos PDF.';
        } elseif ($_FILES['archivo']['size'] > MAX_FILE_SIZE) {
            $error = 'El archivo excede el tamaño máximo de 10 MB.';
        } else {
            $newName     = uniqid('doc_') . '_' . preg_replace('/[^a-z0-9_.-]/i','_', $origName);
            $destino     = $uploadDir . $newName;
            if (move_uploaded_file($tmpName, $destino)) {
                $rutaArchivo = 'uploads/pdfs/' . $newName;
                $tamanioKb   = round($_FILES['archivo']['size'] / 1024);
            } else {
                $error = 'No se pudo guardar el archivo. Verifique permisos del directorio.';
            }
        }
    } elseif (!$error && $editId === 0 && empty($rutaArchivo)) {
        $error = 'Debe seleccionar un archivo PDF.';
    }

    if (!$error) {
        if ($editId > 0) {
            if ($rutaArchivo) {
                // Eliminar archivo anterior
                $old = $db->prepare("SELECT ruta_archivo FROM documentos WHERE id=?");
                $old->execute([$editId]);
                $oldData = $old->fetch();
                if ($oldData && file_exists(__DIR__ . '/../assets/' . $oldData['ruta_archivo'])) {
                    @unlink(__DIR__ . '/../assets/' . $oldData['ruta_archivo']);
                }
                $db->prepare("UPDATE documentos SET nombre_publico=?,descripcion=?,categoria=?,publicado=?,ruta_archivo=?,tamanio_kb=? WHERE id=?")
                   ->execute([$nombre,$desc,$categoria,$publicado,$rutaArchivo,$tamanioKb,$editId]);
            } else {
                $db->prepare("UPDATE documentos SET nombre_publico=?,descripcion=?,categoria=?,publicado=? WHERE id=?")
                   ->execute([$nombre,$desc,$categoria,$publicado,$editId]);
            }
            $msg = '✅ Documento actualizado.';
        } else {
            $db->prepare("INSERT INTO documentos (nombre_publico,descripcion,categoria,ruta_archivo,tamanio_kb,admin_id,publicado) VALUES (?,?,?,?,?,?,?)")
               ->execute([$nombre,$desc,$categoria,$rutaArchivo,$tamanioKb,$_SESSION['admin_id'],$publicado]);
            $msg = '✅ Documento subido correctamente.';
        }
        $accion = 'lista';
    } else {
        $accion = $editId > 0 ? 'editar' : 'nuevo';
    }
}

// ── ELIMINAR ──────────────────────────────────────────────────────
if ($accion === 'eliminar' && $id > 0) {
    $docDel = $db->prepare("SELECT ruta_archivo FROM documentos WHERE id=?");
    $docDel->execute([$id]);
    $docData = $docDel->fetch();
    if ($docData) {
        $ruta = __DIR__ . '/../assets/' . $docData['ruta_archivo'];
        if (file_exists($ruta)) @unlink($ruta);
    }
    $db->prepare("DELETE FROM documentos WHERE id=?")->execute([$id]);
    $msg    = '🗑️ Documento eliminado.';
    $accion = 'lista';
}

// ── TOGGLE ────────────────────────────────────────────────────────
if ($accion === 'toggle' && $id > 0) {
    $db->prepare("UPDATE documentos SET publicado = NOT publicado WHERE id=?")->execute([$id]);
    $accion = 'lista';
}

// ── CARGAR PARA EDITAR ────────────────────────────────────────────
$docCurrent = null;
if ($accion === 'editar' && $id > 0) {
    $s = $db->prepare("SELECT * FROM documentos WHERE id=?");
    $s->execute([$id]);
    $docCurrent = $s->fetch();
    if (!$docCurrent) $accion = 'lista';
}

// ── LISTA ─────────────────────────────────────────────────────────
$docs = $db->query("SELECT d.*, a.nombre AS admin_nombre FROM documentos d LEFT JOIN administradores a ON d.admin_id=a.id ORDER BY d.creado_en DESC")->fetchAll();

$pageTitle  = 'Gestión de Documentos';
$activeMenu = 'documentos';
include __DIR__ . '/admin_header.php';
?>

<?php if ($msg):   ?><div class="alert alert-success mb-3"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error mb-3"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($accion === 'nuevo' || $accion === 'editar'): ?>
<!-- ──────────────── FORMULARIO ──────────────── -->
<div style="margin-bottom:1.5rem;">
    <a href="documentos.php" class="btn btn-secondary btn-sm"><i data-feather="arrow-left"></i> Volver</a>
</div>
<div class="form-card" style="max-width:700px;">
    <h2 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1.5rem;">
        <?= $accion==='editar' ? 'Editar documento' : 'Subir nuevo documento' ?>
    </h2>
    <form method="POST" action="documentos.php" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?= $docCurrent['id'] ?? 0 ?>">

        <div class="form-group">
            <label class="form-label">Nombre público del documento *</label>
            <input type="text" name="nombre" class="form-control" required
                   value="<?= htmlspecialchars($docCurrent['nombre_publico'] ?? '') ?>"
                   placeholder="Ej: Lista de útiles 2026 - Secundaria">
        </div>

        <div class="form-group">
            <label class="form-label">Descripción (opcional)</label>
            <textarea name="descripcion" class="form-control" rows="3"
                      placeholder="Breve descripción del documento..."><?= htmlspecialchars($docCurrent['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Categoría *</label>
                <select name="categoria" class="form-control form-select">
                    <?php foreach ($catLabels as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($docCurrent['categoria'] ?? 'otros') === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="display:flex;flex-direction:column;justify-content:flex-end;padding-bottom:.1rem;">
                <label class="form-check">
                    <input type="checkbox" name="publicado" value="1" <?= ($docCurrent['publicado'] ?? 1) ? 'checked' : '' ?>>
                    <span>Publicar en el sitio web</span>
                </label>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Archivo PDF <?= $accion==='editar' ? '(dejar vacío para mantener el actual)' : '*' ?></label>
            <input type="file" name="archivo" accept=".pdf" class="form-control" <?= $accion==='nuevo' ? 'required' : '' ?>>
            <?php if ($accion==='editar' && $docCurrent['ruta_archivo']): ?>
            <span style="font-size:.78rem;color:var(--gray-600);margin-top:.3rem;display:block;">
                Archivo actual: <strong><?= basename($docCurrent['ruta_archivo']) ?></strong>
                (<?= $docCurrent['tamanio_kb'] ?> KB)
            </span>
            <?php endif; ?>
            <span style="font-size:.75rem;color:var(--gray-500);margin-top:.2rem;display:block;">Máximo 10 MB. Solo archivos .pdf</span>
        </div>

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button type="submit" name="guardar" class="btn btn-primary">
                <i data-feather="upload"></i> <?= $accion==='editar' ? 'Actualizar' : 'Subir documento' ?>
            </button>
            <a href="documentos.php" class="btn btn-secondary"><i data-feather="x"></i> Cancelar</a>
        </div>
    </form>
</div>

<?php else: ?>
<!-- ──────────────── LISTA ──────────────── -->
<div style="display:flex;justify-content:flex-end;margin-bottom:1.5rem;">
    <a href="documentos.php?accion=nuevo" class="btn btn-primary"><i data-feather="upload"></i> Subir documento</a>
</div>

<div class="table-card">
    <table class="admin-table">
        <thead><tr><th>Nombre</th><th>Categoría</th><th>Tamaño</th><th>Descargas</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php if (empty($docs)): ?>
        <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--gray-500);">No hay documentos aún.</td></tr>
        <?php else: ?>
        <?php foreach ($docs as $doc): ?>
        <tr>
            <td>
                <strong><?= htmlspecialchars(mb_substr($doc['nombre_publico'],0,50)) ?></strong>
                <?php if ($doc['descripcion']): ?>
                <span style="display:block;font-size:.75rem;color:var(--gray-500);"><?= htmlspecialchars(mb_substr($doc['descripcion'],0,55)) ?></span>
                <?php endif; ?>
            </td>
            <td><?= $catLabels[$doc['categoria']] ?? $doc['categoria'] ?></td>
            <td><?= $doc['tamanio_kb'] < 1024 ? $doc['tamanio_kb'].' KB' : round($doc['tamanio_kb']/1024,1).' MB' ?></td>
            <td style="text-align:center;"><?= $doc['descargas'] ?></td>
            <td>
                <a href="documentos.php?accion=toggle&id=<?= $doc['id'] ?>">
                    <?php if ($doc['publicado']): ?>
                    <span style="background:#E8F5E9;color:#2E7D32;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">● Publicado</span>
                    <?php else: ?>
                    <span style="background:#F5F5F5;color:#757575;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">○ Oculto</span>
                    <?php endif; ?>
                </a>
            </td>
            <td style="white-space:nowrap;"><?= date('d/m/Y', strtotime($doc['creado_en'])) ?></td>
            <td>
                <div style="display:flex;gap:.4rem;">
                    <a href="documentos.php?accion=editar&id=<?= $doc['id'] ?>" class="btn btn-sm btn-warning" title="Editar">
                        <i data-feather="edit-2" style="width:13px;height:13px;"></i>
                    </a>
                    <?php
                    $ruta = __DIR__ . '/../assets/' . $doc['ruta_archivo'];
                    if (file_exists($ruta)): ?>
                    <a href="../documentos.php?download=<?= $doc['id'] ?>" class="btn btn-sm btn-secondary" title="Descargar" target="_blank">
                        <i data-feather="download" style="width:13px;height:13px;"></i>
                    </a>
                    <?php endif; ?>
                    <a href="documentos.php?accion=eliminar&id=<?= $doc['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar este documento permanentemente? Se borrará el archivo.')" title="Eliminar">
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
