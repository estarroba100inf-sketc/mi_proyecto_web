<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();
if (!esSuperAdmin()) { header('Location: dashboard.php'); exit; }

$db     = getDB();
$accion = $_GET['accion'] ?? 'lista';
$id     = (int)($_GET['id'] ?? 0);
$msg    = '';
$error  = '';

// ── GUARDAR ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $nombre   = trim($_POST['nombre']   ?? '');
    $usuario  = trim($_POST['usuario']  ?? '');
    $password = trim($_POST['password'] ?? '');
    $rol      = $_POST['rol'] ?? 'secretaria';
    $editId   = (int)($_POST['edit_id'] ?? 0);

    if (strlen($nombre)  < 3) $error = 'El nombre es muy corto.';
    if (strlen($usuario) < 3) $error = 'El usuario es muy corto.';
    if (!$editId && strlen($password) < 6) $error = 'La contraseña debe tener al menos 6 caracteres.';

    // Verificar usuario único
    if (!$error) {
        $chk = $db->prepare("SELECT id FROM administradores WHERE usuario=? AND id != ?");
        $chk->execute([$usuario, $editId]);
        if ($chk->fetch()) $error = 'Ese nombre de usuario ya está en uso.';
    }

    if (!$error) {
        if ($editId > 0) {
            if ($password) {
                $db->prepare("UPDATE administradores SET nombre=?,usuario=?,password_hash=?,rol=? WHERE id=?")
                   ->execute([$nombre,$usuario,password_hash($password,PASSWORD_DEFAULT),$rol,$editId]);
            } else {
                $db->prepare("UPDATE administradores SET nombre=?,usuario=?,rol=? WHERE id=?")
                   ->execute([$nombre,$usuario,$rol,$editId]);
            }
            $msg = '✅ Usuario actualizado.';
        } else {
            $db->prepare("INSERT INTO administradores (nombre,usuario,password_hash,rol) VALUES (?,?,?,?)")
               ->execute([$nombre,$usuario,password_hash($password,PASSWORD_DEFAULT),$rol]);
            $msg = '✅ Usuario creado.';
        }
        $accion = 'lista';
    } else {
        $accion = $editId > 0 ? 'editar' : 'nuevo';
    }
}

// ── TOGGLE ACTIVO ─────────────────────────────────────────────────
if ($accion === 'toggle' && $id > 0 && $id !== (int)$_SESSION['admin_id']) {
    $db->prepare("UPDATE administradores SET activo = NOT activo WHERE id=?")->execute([$id]);
    $accion = 'lista';
}

// ── ELIMINAR ──────────────────────────────────────────────────────
if ($accion === 'eliminar' && $id > 0 && $id !== (int)$_SESSION['admin_id']) {
    $db->prepare("DELETE FROM administradores WHERE id=?")->execute([$id]);
    $msg = '🗑️ Usuario eliminado.'; $accion = 'lista';
}

// ── CARGAR PARA EDITAR ────────────────────────────────────────────
$usCurrent = null;
if ($accion === 'editar' && $id > 0) {
    $s = $db->prepare("SELECT * FROM administradores WHERE id=?");
    $s->execute([$id]); $usCurrent = $s->fetch();
    if (!$usCurrent) $accion = 'lista';
}

$usuarios = $db->query("SELECT * FROM administradores ORDER BY rol, nombre")->fetchAll();
$roles = ['superadmin'=>'Super Administrador','secretaria'=>'Secretaría','docente'=>'Docente'];

$pageTitle  = 'Usuarios Administradores';
$activeMenu = 'usuarios';
include __DIR__ . '/admin_header.php';
?>

<?php if ($msg):   ?><div class="alert alert-success mb-3"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error mb-3"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if ($accion === 'nuevo' || $accion === 'editar'): ?>
<div style="margin-bottom:1.5rem;">
    <a href="usuarios.php" class="btn btn-secondary btn-sm"><i data-feather="arrow-left"></i> Volver</a>
</div>
<div class="form-card" style="max-width:600px;">
    <h2 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1.5rem;">
        <?= $accion==='editar' ? 'Editar usuario' : 'Nuevo usuario administrador' ?>
    </h2>
    <form method="POST" action="usuarios.php">
        <input type="hidden" name="edit_id" value="<?= $usCurrent['id'] ?? 0 ?>">

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Nombre completo *</label>
                <input type="text" name="nombre" class="form-control" required
                       value="<?= htmlspecialchars($usCurrent['nombre'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Nombre de usuario *</label>
                <input type="text" name="usuario" class="form-control" required
                       value="<?= htmlspecialchars($usCurrent['usuario'] ?? '') ?>"
                       autocomplete="off">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Contraseña <?= $accion==='editar' ? '(dejar vacío para no cambiar)' : '*' ?></label>
                <input type="password" name="password" class="form-control"
                       <?= $accion==='nuevo' ? 'required' : '' ?>
                       placeholder="<?= $accion==='editar' ? 'Nueva contraseña (opcional)' : 'Mínimo 6 caracteres' ?>"
                       autocomplete="new-password">
            </div>
            <div class="form-group">
                <label class="form-label">Rol *</label>
                <select name="rol" class="form-control form-select">
                    <?php foreach ($roles as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($usCurrent['rol'] ?? 'secretaria') === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button type="submit" name="guardar" class="btn btn-primary">
                <i data-feather="save"></i> <?= $accion==='editar' ? 'Actualizar' : 'Crear usuario' ?>
            </button>
            <a href="usuarios.php" class="btn btn-secondary"><i data-feather="x"></i> Cancelar</a>
        </div>
    </form>
</div>

<?php else: ?>
<div style="display:flex;justify-content:flex-end;margin-bottom:1.5rem;">
    <a href="usuarios.php?accion=nuevo" class="btn btn-primary"><i data-feather="user-plus"></i> Nuevo usuario</a>
</div>

<div class="table-card">
    <table class="admin-table">
        <thead><tr><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Estado</th><th>Último acceso</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
            <td><code><?= htmlspecialchars($u['usuario']) ?></code></td>
            <td><?= $roles[$u['rol']] ?? $u['rol'] ?></td>
            <td>
                <?php if ($u['id'] == $_SESSION['admin_id']): ?>
                <span style="background:#E3F2FD;color:#1565C0;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">● Tú</span>
                <?php else: ?>
                <a href="usuarios.php?accion=toggle&id=<?= $u['id'] ?>">
                    <?php if ($u['activo']): ?>
                    <span style="background:#E8F5E9;color:#2E7D32;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">● Activo</span>
                    <?php else: ?>
                    <span style="background:#FFEBEE;color:#C62828;padding:.2rem .65rem;border-radius:100px;font-size:.75rem;font-weight:700;">○ Inactivo</span>
                    <?php endif; ?>
                </a>
                <?php endif; ?>
            </td>
            <td style="font-size:.82rem;color:var(--gray-600);">
                <?= $u['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($u['ultimo_acceso'])) : '—' ?>
            </td>
            <td>
                <div style="display:flex;gap:.4rem;">
                    <a href="usuarios.php?accion=editar&id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">
                        <i data-feather="edit-2" style="width:13px;height:13px;"></i>
                    </a>
                    <?php if ($u['id'] != $_SESSION['admin_id']): ?>
                    <a href="usuarios.php?accion=eliminar&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('¿Eliminar usuario <?= htmlspecialchars(addslashes($u['nombre'])) ?>?')">
                        <i data-feather="trash-2" style="width:13px;height:13px;"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include __DIR__ . '/admin_footer.php'; ?>
