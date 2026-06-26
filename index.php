<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Inicio';
$activeNav = 'inicio';

$db = getDB();

// Últimos 6 avisos publicados
$avisos = $db->query("
    SELECT a.*, c.nombre AS cat_nombre, c.color AS cat_color
    FROM avisos a
    LEFT JOIN categorias_avisos c ON a.categoria_id = c.id
    WHERE a.publicado = 1
    ORDER BY a.urgente DESC, a.creado_en DESC
    LIMIT 6
")->fetchAll();

// Próximos 5 eventos
$eventos = $db->query("
    SELECT * FROM eventos_calendario
    WHERE fecha_inicio >= CURDATE()
    ORDER BY fecha_inicio ASC
    LIMIT 5
")->fetchAll();

// Contadores para hero
$totalEst = 715;
$totalDoc = 38;
$anioFund = 1978;

// Búsqueda
$busqueda = '';
$resultados = [];
if (!empty($_GET['q'])) {
    $busqueda = trim($_GET['q']);
    $like = "%{$busqueda}%";
    $stmt = $db->prepare("
        SELECT a.*, c.nombre AS cat_nombre, c.color AS cat_color
        FROM avisos a
        LEFT JOIN categorias_avisos c ON a.categoria_id = c.id
        WHERE a.publicado = 1 AND (a.titulo LIKE ? OR a.contenido LIKE ?)
        ORDER BY a.creado_en DESC LIMIT 20
    ");
    $stmt->execute([$like, $like]);
    $resultados = $stmt->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-badge animate-up">
            <i data-feather="book-open" style="width:14px;height:14px;"></i>
            Gestión <?= date('Y') ?> — Villa Ingavi · El Alto
        </div>
        <h1 class="animate-up delay-1">Unidad Educativa<br><span style="color:var(--green-accent);">Ingavi</span></h1>
        <p class="animate-up delay-2">Plataforma oficial de información académica y administrativa para estudiantes, padres de familia y comunidad educativa.</p>
        <div class="hero-actions animate-up delay-3">
            <a href="avisos.php" class="btn btn-outline"><i data-feather="bell"></i> Ver Avisos</a>
            <a href="documentos.php" class="btn btn-outline"><i data-feather="download"></i> Documentos</a>
            <a href="calendario.php" class="btn btn-outline"><i data-feather="calendar"></i> Calendario</a>
        </div>
        <div class="hero-stat animate-up delay-4">
            <div class="stat-item">
                <strong><?= $totalEst ?>+</strong>
                <span>Estudiantes</span>
            </div>
            <div class="stat-item">
                <strong><?= $totalDoc ?></strong>
                <span>Docentes</span>
            </div>
            <div class="stat-item">
                <strong><?= date('Y') - $anioFund ?></strong>
                <span>Años de historia</span>
            </div>
            <div class="stat-item">
                <strong>6°</strong>
                <span>Niveles secundaria</span>
            </div>
        </div>
    </div>
</section>

<!-- BUSCADOR -->
<div class="container" style="margin-top:-1.5rem;position:relative;z-index:10;">
    <form method="GET" action="index.php" style="max-width:560px;margin:0 auto;">
        <div class="search-bar">
            <input type="text" name="q" placeholder="Buscar avisos, comunicados..." value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit"><i data-feather="search" style="width:15px;height:15px;"></i> Buscar</button>
        </div>
    </form>
</div>

<?php if ($busqueda): ?>
<!-- RESULTADOS DE BÚSQUEDA -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Resultados para "<?= htmlspecialchars($busqueda) ?>"</h2>
            <div class="section-divider"></div>
            <p><?= count($resultados) ?> resultado(s) encontrado(s)</p>
        </div>
        <?php if (empty($resultados)): ?>
        <div class="empty-state">
            <i data-feather="search" style="width:56px;height:56px;margin:0 auto 1rem;display:block;opacity:.3;"></i>
            <p>No se encontraron avisos con ese término.</p>
        </div>
        <?php else: ?>
        <div class="grid-3">
            <?php foreach ($resultados as $a): ?>
            <div class="card animate-up">
                <div class="card-body">
                    <div style="display:flex;gap:.5rem;margin-bottom:.75rem;flex-wrap:wrap;">
                        <?php if ($a['urgente']): ?>
                        <span class="badge-urgente"><i data-feather="alert-circle" style="width:11px;height:11px;"></i> URGENTE</span>
                        <?php endif; ?>
                        <?php if ($a['cat_nombre']): ?>
                        <span class="badge-cat"><?= htmlspecialchars($a['cat_nombre']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="card-title"><?= htmlspecialchars($a['titulo']) ?></h3>
                    <p class="card-text"><?= htmlspecialchars(mb_substr(strip_tags($a['contenido']), 0, 130)) ?>...</p>
                </div>
                <div class="card-footer">
                    <span class="card-meta"><i data-feather="calendar" style="width:13px;height:13px;"></i> <?= date('d/m/Y', strtotime($a['creado_en'])) ?></span>
                    <a href="aviso.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-green">Ver más</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-secondary btn-sm"><i data-feather="x"></i> Limpiar búsqueda</a>
        </div>
    </div>
</section>
<?php else: ?>

<!-- AVISOS RECIENTES -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Avisos y Comunicados</h2>
            <div class="section-divider"></div>
            <p>Mantente informado con los últimos comunicados de la institución</p>
        </div>
        <?php if (empty($avisos)): ?>
        <div class="empty-state">
            <i data-feather="bell"></i>
            <p>No hay avisos publicados aún.</p>
        </div>
        <?php else: ?>
        <div class="grid-3">
            <?php foreach ($avisos as $i => $a): ?>
            <div class="card animate-up delay-<?= min($i+1,4) ?>">
                <div class="card-body">
                    <div style="display:flex;gap:.5rem;margin-bottom:.75rem;flex-wrap:wrap;">
                        <?php if ($a['urgente']): ?>
                        <span class="badge-urgente"><i data-feather="alert-circle" style="width:11px;height:11px;"></i> URGENTE</span>
                        <?php endif; ?>
                        <?php if ($a['cat_nombre']): ?>
                        <span class="badge-cat"><?= htmlspecialchars($a['cat_nombre']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="card-title"><?= htmlspecialchars($a['titulo']) ?></h3>
                    <p class="card-text"><?= htmlspecialchars(mb_substr(strip_tags($a['contenido']), 0, 150)) ?>...</p>
                </div>
                <div class="card-footer">
                    <span class="card-meta"><i data-feather="calendar" style="width:13px;height:13px;"></i><?= date('d/m/Y', strtotime($a['creado_en'])) ?></span>
                    <a href="aviso.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-green">Ver más</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="avisos.php" class="btn btn-outline-green"><i data-feather="list"></i> Ver todos los avisos</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- PRÓXIMOS EVENTOS -->
<?php if (!empty($eventos)): ?>
<section class="section" style="background:var(--green-pale);border-top:1px solid rgba(46,125,50,.12);border-bottom:1px solid rgba(46,125,50,.12);">
    <div class="container">
        <div class="section-header">
            <h2>Próximos Eventos</h2>
            <div class="section-divider"></div>
            <p>Planifica con anticipación el calendario escolar</p>
        </div>
        <div class="grid-2" style="max-width:900px;margin:0 auto;">
            <?php foreach ($eventos as $ev): ?>
            <div class="event-item animate-up">
                <div class="event-color-bar" style="background:<?= htmlspecialchars($ev['color']) ?>;"></div>
                <div class="event-info">
                    <strong><?= htmlspecialchars($ev['titulo']) ?></strong>
                    <span><?= date('d \d\e F', strtotime($ev['fecha_inicio'])) ?></span>
                    <?php if ($ev['descripcion']): ?>
                    <p style="font-size:.8rem;color:var(--gray-600);margin-top:.25rem;"><?= htmlspecialchars(mb_substr($ev['descripcion'],0,80)) ?></p>
                    <?php endif; ?>
                </div>
                <span class="event-type-badge"><?= ucfirst($ev['tipo']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <a href="calendario.php" class="btn btn-primary"><i data-feather="calendar"></i> Ver calendario completo</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ACCESOS RÁPIDOS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Accesos Rápidos</h2>
            <div class="section-divider"></div>
        </div>
        <div class="grid-4">
            <a href="institucional.php" class="card" style="text-decoration:none;">
                <div class="card-body text-center" style="padding:2rem 1rem;">
                    <div style="width:56px;height:56px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:var(--green-main);">
                        <i data-feather="info" style="width:26px;height:26px;"></i>
                    </div>
                    <h4 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:.3rem;">Institución</h4>
                    <p class="text-sm text-muted">Misión, visión e historia</p>
                </div>
            </a>
            <a href="documentos.php" class="card" style="text-decoration:none;">
                <div class="card-body text-center" style="padding:2rem 1rem;">
                    <div style="width:56px;height:56px;background:#FFEBEE;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#C62828;">
                        <i data-feather="file-text" style="width:26px;height:26px;"></i>
                    </div>
                    <h4 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:.3rem;">Documentos</h4>
                    <p class="text-sm text-muted">Formularios y reglamentos</p>
                </div>
            </a>
            <a href="calendario.php" class="card" style="text-decoration:none;">
                <div class="card-body text-center" style="padding:2rem 1rem;">
                    <div style="width:56px;height:56px;background:#E3F2FD;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#1565C0;">
                        <i data-feather="calendar" style="width:26px;height:26px;"></i>
                    </div>
                    <h4 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:.3rem;">Calendario</h4>
                    <p class="text-sm text-muted">Actividades y exámenes</p>
                </div>
            </a>
            <a href="contacto.php" class="card" style="text-decoration:none;">
                <div class="card-body text-center" style="padding:2rem 1rem;">
                    <div style="width:56px;height:56px;background:#F3E5F5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:#7B1FA2;">
                        <i data-feather="mail" style="width:26px;height:26px;"></i>
                    </div>
                    <h4 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:.3rem;">Contacto</h4>
                    <p class="text-sm text-muted">Consultas administrativas</p>
                </div>
            </a>
        </div>
    </div>
</section>

<?php endif; // fin búsqueda ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
