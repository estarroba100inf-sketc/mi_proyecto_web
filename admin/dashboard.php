<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();

$db = getDB();

// Estadísticas reales
$stats = [
    'avisos'     => $db->query("SELECT COUNT(*) FROM avisos WHERE publicado=1")->fetchColumn(),
    'documentos' => $db->query("SELECT COUNT(*) FROM documentos WHERE publicado=1")->fetchColumn(),
    'eventos'    => $db->query("SELECT COUNT(*) FROM eventos_calendario")->fetchColumn(),
    'consultas'  => $db->query("SELECT COUNT(*) FROM contactos WHERE leido=0")->fetchColumn(),
];

// Últimos avisos
$ultimosAvisos = $db->query("SELECT a.*, c.nombre AS cat FROM avisos a LEFT JOIN categorias_avisos c ON a.categoria_id=c.id ORDER BY a.creado_en DESC LIMIT 5")->fetchAll();

// Próximos eventos
$proximosEventos = $db->query("SELECT * FROM eventos_calendario WHERE fecha_inicio >= CURDATE() ORDER BY fecha_inicio LIMIT 5")->fetchAll();

// Últimas consultas sin leer
$consultasSinLeer = $db->query("SELECT * FROM contactos WHERE leido=0 ORDER BY creado_en DESC LIMIT 5")->fetchAll();

// Descargas totales
$totalDescargas = $db->query("SELECT COALESCE(SUM(descargas),0) FROM documentos")->fetchColumn();

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
include __DIR__ . '/admin_header.php';
?>

<!-- Stats -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon green"><i data-feather="bell"></i></div>
        <div>
            <div class="stat-num"><?= $stats['avisos'] ?></div>
            <div class="stat-label">Avisos publicados</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i data-feather="file-text"></i></div>
        <div>
            <div class="stat-num"><?= $stats['documentos'] ?></div>
            <div class="stat-label">Documentos activos</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i data-feather="calendar"></i></div>
        <div>
            <div class="stat-num"><?= $stats['eventos'] ?></div>
            <div class="stat-label">Eventos en calendario</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i data-feather="mail"></i></div>
        <div>
            <div class="stat-num"><?= $stats['consultas'] ?></div>
            <div class="stat-label">Consultas sin leer</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i data-feather="download"></i></div>
        <div>
            <div class="stat-num"><?= $totalDescargas ?></div>
            <div class="stat-label">Descargas totales</div>
        </div>
    </div>
</div>

<!-- Acciones rápidas -->
<div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:2rem;">
    <a href="avisos.php?accion=nuevo" class="btn btn-primary btn-sm"><i data-feather="plus"></i> Nuevo aviso</a>
    <a href="documentos.php?accion=nuevo" class="btn btn-outline-green btn-sm"><i data-feather="upload"></i> Subir documento</a>
    <a href="calendario.php?accion=nuevo" class="btn btn-outline-green btn-sm"><i data-feather="calendar"></i> Nuevo evento</a>
    <a href="contactos.php" class="btn btn-secondary btn-sm"><i data-feather="mail"></i> Ver consultas <?php if($stats['consultas']>0): ?>(<?= $stats['consultas'] ?>)<?php endif; ?></a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

    <!-- Últimos avisos -->
    <div class="table-card">
        <div class="table-header">
            <h3>Últimos Avisos</h3>
            <a href="avisos.php" class="btn btn-sm btn-outline-green">Ver todos</a>
        </div>
        <table class="admin-table">
            <thead><tr>
                <th>Título</th><th>Categoría</th><th>Fecha</th><th></th>
            </tr></thead>
            <tbody>
            <?php foreach ($ultimosAvisos as $av): ?>
            <tr>
                <td>
                    <?php if ($av['urgente']): ?><span class="badge-urgente" style="margin-right:.4rem;">🔴</span><?php endif; ?>
                    <?= htmlspecialchars(mb_substr($av['titulo'],0,40)) ?>
                </td>
                <td><?= htmlspecialchars($av['cat'] ?? '—') ?></td>
                <td><?= date('d/m/Y', strtotime($av['creado_en'])) ?></td>
                <td>
                    <a href="avisos.php?accion=editar&id=<?= $av['id'] ?>" class="btn btn-sm btn-secondary"><i data-feather="edit-2" style="width:13px;height:13px;"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Próximos eventos -->
    <div class="table-card">
        <div class="table-header">
            <h3>Próximos Eventos</h3>
            <a href="calendario.php" class="btn btn-sm btn-outline-green">Ver todos</a>
        </div>
        <?php if (empty($proximosEventos)): ?>
        <div class="empty-state" style="padding:2rem;"><p>No hay eventos próximos.</p></div>
        <?php else: ?>
        <div style="padding:1rem;display:flex;flex-direction:column;gap:.75rem;">
            <?php foreach ($proximosEventos as $ev): ?>
            <div style="display:flex;align-items:center;gap:.75rem;">
                <div style="background:<?= htmlspecialchars($ev['color']) ?>;color:white;border-radius:var(--radius-sm);padding:.25rem .5rem;text-align:center;min-width:42px;flex-shrink:0;">
                    <span style="display:block;font-size:.65rem;font-weight:600;"><?= date('M',strtotime($ev['fecha_inicio'])) ?></span>
                    <span style="display:block;font-size:1.1rem;font-weight:800;line-height:1;"><?= date('d',strtotime($ev['fecha_inicio'])) ?></span>
                </div>
                <span style="font-size:.88rem;color:var(--gray-800);"><?= htmlspecialchars($ev['titulo']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- Consultas sin leer -->
<?php if (!empty($consultasSinLeer)): ?>
<div class="table-card mt-3" style="margin-top:1.5rem;">
    <div class="table-header">
        <h3>Consultas Nuevas <span style="background:var(--red);color:white;font-size:.75rem;padding:.1rem .5rem;border-radius:100px;margin-left:.5rem;"><?= count($consultasSinLeer) ?></span></h3>
        <a href="contactos.php" class="btn btn-sm btn-outline-green">Ver todas</a>
    </div>
    <table class="admin-table">
        <thead><tr><th>Nombre</th><th>Asunto</th><th>Fecha</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($consultasSinLeer as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['nombre']) ?></td>
            <td><?= htmlspecialchars(mb_substr($c['asunto'],0,50)) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($c['creado_en'])) ?></td>
            <td><a href="contactos.php?ver=<?= $c['id'] ?>" class="btn btn-sm btn-primary">Ver</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include __DIR__ . '/admin_footer.php'; ?>
