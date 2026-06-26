<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Avisos';
$activeNav = 'avisos';

$db = getDB();

// Filtro por categoría
$catFiltro = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

// Búsqueda
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Paginación
$porPagina = 9;
$pagina    = max(1, (int)($_GET['p'] ?? 1));
$offset    = ($pagina - 1) * $porPagina;

$where = "WHERE a.publicado = 1";
$params = [];
if ($catFiltro > 0) { $where .= " AND a.categoria_id = ?"; $params[] = $catFiltro; }
if ($q !== '')       { $where .= " AND (a.titulo LIKE ? OR a.contenido LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }

// Total
$stmtTotal = $db->prepare("SELECT COUNT(*) FROM avisos a $where");
$stmtTotal->execute($params);
$total = $stmtTotal->fetchColumn();
$totalPaginas = ceil($total / $porPagina);

// Avisos
$stmtAv = $db->prepare("
    SELECT a.*, c.nombre AS cat_nombre, c.color AS cat_color
    FROM avisos a
    LEFT JOIN categorias_avisos c ON a.categoria_id = c.id
    $where
    ORDER BY a.urgente DESC, a.creado_en DESC
    LIMIT $porPagina OFFSET $offset
");
$stmtAv->execute($params);
$avisos = $stmtAv->fetchAll();

// Categorías para filtro
$categorias = $db->query("SELECT * FROM categorias_avisos ORDER BY nombre")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Cabecera -->
<div style="background:var(--green-main);color:white;padding:2.5rem 0;">
    <div class="container">
        <div style="display:flex;align-items:center;gap:.5rem;opacity:.8;font-size:.85rem;margin-bottom:.5rem;">
            <a href="index.php" style="color:white;">Inicio</a> <span>/</span> <span>Avisos</span>
        </div>
        <h1 style="font-family:var(--font-display);font-size:2rem;">Avisos y Comunicados</h1>
        <p style="opacity:.85;margin-top:.4rem;">Información oficial de la Unidad Educativa Ingavi</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- Filtros -->
        <div style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;margin-bottom:2rem;">
            <!-- Categorías -->
            <div class="filter-bar" style="margin-bottom:0;">
                <a href="avisos.php" class="filter-chip <?= $catFiltro===0?'active':'' ?>">Todos</a>
                <?php foreach ($categorias as $cat): ?>
                <a href="avisos.php?cat=<?= $cat['id'] ?><?= $q?"&q=".urlencode($q):'' ?>" class="filter-chip <?= $catFiltro===$cat['id']?'active':'' ?>">
                    <?= htmlspecialchars($cat['nombre']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <!-- Buscador inline -->
            <form method="GET" action="avisos.php" style="margin-left:auto;">
                <?php if ($catFiltro): ?><input type="hidden" name="cat" value="<?= $catFiltro ?>"><?php endif; ?>
                <div class="search-bar" style="max-width:300px;">
                    <input type="text" name="q" placeholder="Buscar aviso..." value="<?= htmlspecialchars($q) ?>">
                    <button type="submit"><i data-feather="search" style="width:14px;height:14px;"></i></button>
                </div>
            </form>
        </div>

        <!-- Resultados -->
        <p class="text-muted text-sm mb-2"><?= $total ?> aviso(s) encontrado(s)</p>

        <?php if (empty($avisos)): ?>
        <div class="empty-state">
            <i data-feather="bell" style="width:56px;height:56px;margin:0 auto 1rem;display:block;opacity:.3;"></i>
            <p>No hay avisos para mostrar.</p>
            <a href="avisos.php" class="btn btn-secondary btn-sm mt-2">Ver todos</a>
        </div>
        <?php else: ?>
        <div class="grid-3">
            <?php foreach ($avisos as $a): ?>
            <div class="card animate-up">
                <div class="card-body">
                    <div style="display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.75rem;">
                        <?php if ($a['urgente']): ?>
                        <span class="badge-urgente"><i data-feather="alert-circle" style="width:11px;height:11px;"></i> URGENTE</span>
                        <?php endif; ?>
                        <?php if ($a['cat_nombre']): ?>
                        <span class="badge-cat"><?= htmlspecialchars($a['cat_nombre']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="card-title"><?= htmlspecialchars($a['titulo']) ?></h3>
                    <p class="card-text"><?= htmlspecialchars(mb_substr(strip_tags($a['contenido']), 0, 160)) ?>...</p>
                </div>
                <div class="card-footer">
                    <span class="card-meta"><i data-feather="calendar" style="width:13px;height:13px;"></i><?= date('d/m/Y', strtotime($a['creado_en'])) ?></span>
                    <a href="aviso.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-green">Leer más</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Paginación -->
        <?php if ($totalPaginas > 1): ?>
        <div style="display:flex;gap:.5rem;justify-content:center;margin-top:2.5rem;flex-wrap:wrap;">
            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <a href="avisos.php?p=<?= $i ?><?= $catFiltro?"&cat=$catFiltro":'' ?><?= $q?"&q=".urlencode($q):'' ?>"
               style="width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:600;border:1.5px solid <?= $i===$pagina?'var(--green-main)':'var(--gray-300)' ?>;background:<?= $i===$pagina?'var(--green-main)':'white' ?>;color:<?= $i===$pagina?'white':'var(--gray-700)' ?>;text-decoration:none;transition:all .2s;">
                <?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
