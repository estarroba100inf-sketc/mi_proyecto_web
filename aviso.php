<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';

$db = getDB();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("
    SELECT a.*, c.nombre AS cat_nombre, c.color AS cat_color, ad.nombre AS admin_nombre
    FROM avisos a
    LEFT JOIN categorias_avisos c ON a.categoria_id = c.id
    LEFT JOIN administradores ad ON a.admin_id = ad.id
    WHERE a.id = ? AND a.publicado = 1
");
$stmt->execute([$id]);
$aviso = $stmt->fetch();

if (!$aviso) {
    header('Location: avisos.php');
    exit;
}

$pageTitle = $aviso['titulo'];
$activeNav = 'avisos';
include __DIR__ . '/includes/header.php';
?>

<div style="background:var(--green-main);color:white;padding:2rem 0;">
    <div class="container">
        <div style="display:flex;align-items:center;gap:.5rem;opacity:.8;font-size:.85rem;margin-bottom:.5rem;">
            <a href="index.php" style="color:white;">Inicio</a> <span>/</span>
            <a href="avisos.php" style="color:white;">Avisos</a> <span>/</span>
            <span><?= htmlspecialchars(mb_substr($aviso['titulo'],0,40)) ?>...</span>
        </div>
        <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.75rem;">
            <?php if ($aviso['urgente']): ?>
            <span class="badge-urgente" style="background:rgba(255,255,255,.2);color:white;border-color:rgba(255,255,255,.4);">
                <i data-feather="alert-circle" style="width:11px;height:11px;"></i> URGENTE
            </span>
            <?php endif; ?>
            <?php if ($aviso['cat_nombre']): ?>
            <span class="badge-cat" style="background:rgba(255,255,255,.15);color:white;border-color:rgba(255,255,255,.3);">
                <?= htmlspecialchars($aviso['cat_nombre']) ?>
            </span>
            <?php endif; ?>
        </div>
        <h1 style="font-family:var(--font-display);font-size:clamp(1.4rem,3vw,2.2rem);line-height:1.25;"><?= htmlspecialchars($aviso['titulo']) ?></h1>
        <div style="display:flex;gap:1.5rem;margin-top:1rem;flex-wrap:wrap;opacity:.85;font-size:.85rem;">
            <span style="display:flex;align-items:center;gap:.4rem;"><i data-feather="calendar" style="width:14px;height:14px;"></i><?= date('d \d\e F \d\e Y', strtotime($aviso['creado_en'])) ?></span>
            <span style="display:flex;align-items:center;gap:.4rem;"><i data-feather="user" style="width:14px;height:14px;"></i><?= htmlspecialchars($aviso['admin_nombre']) ?></span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:820px;">
        <div class="card">
            <div class="card-body" style="padding:2rem;line-height:1.85;font-size:1rem;color:var(--gray-800);">
                <?= nl2br(htmlspecialchars($aviso['contenido'])) ?>
            </div>
        </div>
        <div style="margin-top:1.5rem;display:flex;gap:.75rem;flex-wrap:wrap;">
            <a href="avisos.php" class="btn btn-outline-green"><i data-feather="arrow-left"></i> Volver a avisos</a>
            <a href="index.php" class="btn btn-secondary"><i data-feather="home"></i> Inicio</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
