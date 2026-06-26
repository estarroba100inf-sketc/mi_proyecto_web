<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Documentos';
$activeNav = 'documentos';

$db = getDB();

$catFiltro = $_GET['cat'] ?? '';
$cats = ['formularios','reglamentos','utiles','circulares','otros'];

$where = "WHERE publicado = 1";
$params = [];
if ($catFiltro && in_array($catFiltro, $cats)) {
    $where .= " AND categoria = ?";
    $params[] = $catFiltro;
}

$docs = $db->prepare("SELECT * FROM documentos $where ORDER BY creado_en DESC");
$docs->execute($params);
$documentos = $docs->fetchAll();

// Conteo por categoría
$conteos = [];
foreach ($cats as $c) {
    $s = $db->prepare("SELECT COUNT(*) FROM documentos WHERE publicado=1 AND categoria=?");
    $s->execute([$c]);
    $conteos[$c] = $s->fetchColumn();
}
$totalAll = $db->query("SELECT COUNT(*) FROM documentos WHERE publicado=1")->fetchColumn();

$catLabels = [
    'formularios' => 'Formularios',
    'reglamentos' => 'Reglamentos',
    'utiles'      => 'Lista de Útiles',
    'circulares'  => 'Circulares',
    'otros'       => 'Otros',
];

// Registrar descarga y redirigir
if (isset($_GET['download']) && is_numeric($_GET['download'])) {
    $did = (int)$_GET['download'];
    $doc = $db->prepare("SELECT * FROM documentos WHERE id=? AND publicado=1");
    $doc->execute([$did]);
    $docData = $doc->fetch();
    if ($docData) {
        $db->prepare("UPDATE documentos SET descargas = descargas + 1 WHERE id=?")->execute([$did]);
        $ruta = __DIR__ . '/assets/' . $docData['ruta_archivo'];
        if (file_exists($ruta)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . basename($ruta) . '"');
            readfile($ruta);
            exit;
        }
    }
    header('Location: documentos.php?error=archivo_no_encontrado');
    exit;
}

include __DIR__ . '/includes/header.php';
?>

<div style="background:var(--green-main);color:white;padding:2.5rem 0;">
    <div class="container">
        <div style="display:flex;align-items:center;gap:.5rem;opacity:.8;font-size:.85rem;margin-bottom:.5rem;">
            <a href="index.php" style="color:white;">Inicio</a> <span>/</span> <span>Documentos</span>
        </div>
        <h1 style="font-family:var(--font-display);font-size:2rem;">Repositorio de Documentos</h1>
        <p style="opacity:.85;margin-top:.4rem;">Formularios, reglamentos y material de descarga oficial</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error mb-3">
            <i data-feather="alert-circle" style="width:18px;height:18px;"></i>
            El archivo solicitado no está disponible en este momento.
        </div>
        <?php endif; ?>

        <!-- Filtros por categoría -->
        <div class="filter-bar">
            <a href="documentos.php" class="filter-chip <?= !$catFiltro ? 'active' : '' ?>">
                Todos <span style="opacity:.7;">(<?= $totalAll ?>)</span>
            </a>
            <?php foreach ($cats as $cat): ?>
            <a href="documentos.php?cat=<?= $cat ?>" class="filter-chip <?= $catFiltro===$cat ? 'active' : '' ?>">
                <?= $catLabels[$cat] ?>
                <?php if ($conteos[$cat] > 0): ?>
                <span style="opacity:.75;">(<?= $conteos[$cat] ?>)</span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Lista de documentos -->
        <?php if (empty($documentos)): ?>
        <div class="empty-state">
            <i data-feather="file-text" style="width:56px;height:56px;margin:0 auto 1rem;display:block;opacity:.3;"></i>
            <p>No hay documentos disponibles en esta categoría.</p>
            <a href="documentos.php" class="btn btn-secondary btn-sm mt-2">Ver todos</a>
        </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:1rem;">
            <?php foreach ($documentos as $doc): ?>
            <div class="doc-card">
                <div class="doc-icon">
                    📄
                </div>
                <div class="doc-info">
                    <strong><?= htmlspecialchars($doc['nombre_publico']) ?></strong>
                    <?php if ($doc['descripcion']): ?>
                    <span><?= htmlspecialchars($doc['descripcion']) ?></span>
                    <?php endif; ?>
                    <div class="doc-meta">
                        <small>
                            <i data-feather="tag" style="width:11px;height:11px;"></i>
                            <?= $catLabels[$doc['categoria']] ?? $doc['categoria'] ?>
                        </small>
                        <?php if ($doc['tamanio_kb'] > 0): ?>
                        <small>
                            <i data-feather="hard-drive" style="width:11px;height:11px;"></i>
                            <?= $doc['tamanio_kb'] < 1024 ? $doc['tamanio_kb'] . ' KB' : round($doc['tamanio_kb']/1024, 1) . ' MB' ?>
                        </small>
                        <?php endif; ?>
                        <small>
                            <i data-feather="download" style="width:11px;height:11px;"></i>
                            <?= $doc['descargas'] ?> descargas
                        </small>
                        <small>
                            <i data-feather="calendar" style="width:11px;height:11px;"></i>
                            <?= date('d/m/Y', strtotime($doc['creado_en'])) ?>
                        </small>
                    </div>
                </div>
                <a href="documentos.php?download=<?= $doc['id'] ?>" class="btn btn-primary btn-sm">
                    <i data-feather="download"></i> Descargar
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Aviso informativo -->
        <div class="alert alert-info mt-4">
            <i data-feather="info" style="width:18px;height:18px;"></i>
            <span>Para documentos adicionales o actualizaciones, comuníquese con la secretaría de la unidad educativa.</span>
        </div>

    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
