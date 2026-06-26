<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Calendario Escolar';
$activeNav = 'calendario';

$db = getDB();

// Mes/año a mostrar
$mes  = (int)($_GET['mes']  ?? date('n'));
$anio = (int)($_GET['anio'] ?? date('Y'));
// Validar rangos
if ($mes < 1)  { $mes = 12; $anio--; }
if ($mes > 12) { $mes = 1;  $anio++; }

$mesSig  = $mes  === 12 ? 1  : $mes + 1;
$anioSig = $mes  === 12 ? $anio + 1 : $anio;
$mesAnt  = $mes  === 1  ? 12 : $mes - 1;
$anioAnt = $mes  === 1  ? $anio - 1 : $anio;

// Primer y último día del mes
$primerDia  = mktime(0,0,0,$mes,1,$anio);
$ultimoDia  = mktime(0,0,0,$mes+1,0,$anio);
$diasMes    = (int)date('t', $primerDia);
$inicioSem  = (int)date('w', $primerDia); // 0=dom
// Ajustar para semana que inicia lunes
$inicioSem  = ($inicioSem === 0) ? 6 : $inicioSem - 1;

// Eventos del mes
$stmt = $db->prepare("
    SELECT * FROM eventos_calendario
    WHERE (YEAR(fecha_inicio)=? AND MONTH(fecha_inicio)=?)
       OR (fecha_fin IS NOT NULL AND fecha_inicio <= ? AND fecha_fin >= ?)
    ORDER BY fecha_inicio
");
$primerStr = date('Y-m-01', $primerDia);
$ultimoStr = date('Y-m-t', $primerDia);
$stmt->execute([$anio, $mes, $ultimoStr, $primerStr]);
$eventos = $stmt->fetchAll();

// Indexar eventos por día
$eventosPorDia = [];
foreach ($eventos as $ev) {
    $inicio = strtotime($ev['fecha_inicio']);
    $fin    = $ev['fecha_fin'] ? strtotime($ev['fecha_fin']) : $inicio;
    for ($d = $inicio; $d <= $fin; $d = strtotime('+1 day', $d)) {
        if (date('n',$d) == $mes && date('Y',$d) == $anio) {
            $dia = (int)date('j',$d);
            $eventosPorDia[$dia][] = $ev;
        }
    }
}

// Todos los eventos futuros para lista lateral
$eventosFuturos = $db->query("
    SELECT * FROM eventos_calendario WHERE fecha_inicio >= CURDATE() ORDER BY fecha_inicio LIMIT 10
")->fetchAll();

$nombresMes = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$tipoLabel = ['academico'=>'Académico','extracurricular'=>'Extracurricular','feriado'=>'Feriado','examen'=>'Examen','reunion'=>'Reunión'];

include __DIR__ . '/includes/header.php';
?>

<div style="background:var(--green-main);color:white;padding:2.5rem 0;">
    <div class="container">
        <div style="display:flex;align-items:center;gap:.5rem;opacity:.8;font-size:.85rem;margin-bottom:.5rem;">
            <a href="index.php" style="color:white;">Inicio</a> <span>/</span> <span>Calendario</span>
        </div>
        <h1 style="font-family:var(--font-display);font-size:2rem;">Calendario Escolar <?= $anio ?></h1>
        <p style="opacity:.85;margin-top:.4rem;">Actividades académicas, exámenes y eventos institucionales</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 320px;gap:2rem;align-items:start;">

            <!-- CALENDARIO -->
            <div>
                <!-- Navegación -->
                <div class="cal-nav">
                    <a href="calendario.php?mes=<?= $mesAnt ?>&anio=<?= $anioAnt ?>" class="cal-btn">
                        <i data-feather="chevron-left" style="width:16px;height:16px;vertical-align:middle;"></i> Anterior
                    </a>
                    <h3><?= $nombresMes[$mes] ?> <?= $anio ?></h3>
                    <a href="calendario.php?mes=<?= $mesSig ?>&anio=<?= $anioSig ?>" class="cal-btn">
                        Siguiente <i data-feather="chevron-right" style="width:16px;height:16px;vertical-align:middle;"></i>
                    </a>
                </div>

                <!-- Grid -->
                <div class="calendar-grid">
                    <?php foreach (['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'] as $dia): ?>
                    <div class="cal-header"><?= $dia ?></div>
                    <?php endforeach; ?>

                    <!-- Días vacíos al inicio -->
                    <?php for ($i = 0; $i < $inicioSem; $i++): ?>
                    <div class="cal-day other-month"></div>
                    <?php endfor; ?>

                    <!-- Días del mes -->
                    <?php for ($d = 1; $d <= $diasMes; $d++):
                        $esHoy = ($d == date('j') && $mes == date('n') && $anio == date('Y'));
                    ?>
                    <div class="cal-day <?= $esHoy ? 'today' : '' ?>" title="<?= $d ?> <?= $nombresMes[$mes] ?>">
                        <span class="cal-num"><?= $d ?></span>
                        <?php if (!empty($eventosPorDia[$d])): ?>
                            <?php foreach (array_slice($eventosPorDia[$d], 0, 2) as $ev): ?>
                            <span class="cal-event-dot" style="background:<?= htmlspecialchars($ev['color']) ?>;" title="<?= htmlspecialchars($ev['titulo']) ?>">
                                <?= htmlspecialchars(mb_substr($ev['titulo'],0,14)) ?>
                            </span>
                            <?php endforeach; ?>
                            <?php if (count($eventosPorDia[$d]) > 2): ?>
                            <span style="font-size:.58rem;color:var(--gray-500);">+<?= count($eventosPorDia[$d])-2 ?> más</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- Leyenda tipos -->
                <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:1.25rem;">
                    <?php
                    $tipos = [
                        ['academico','#2E7D32'],['examen','#E65100'],
                        ['extracurricular','#1565C0'],['feriado','#C62828'],['reunion','#7B1FA2']
                    ];
                    foreach ($tipos as [$tipo,$color]): ?>
                    <div style="display:flex;align-items:center;gap:.4rem;font-size:.78rem;color:var(--gray-700);">
                        <span style="width:12px;height:12px;border-radius:3px;background:<?= $color ?>;display:inline-block;"></span>
                        <?= $tipoLabel[$tipo] ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Eventos del mes actual -->
                <?php $evMes = array_values($eventosPorDia); $evMesFlat = [];
                foreach ($eventosPorDia as $day => $evList) {
                    foreach ($evList as $ev) {
                        $key = $ev['id'];
                        if (!isset($evMesFlat[$key])) $evMesFlat[$key] = $ev;
                    }
                }
                if (!empty($evMesFlat)): ?>
                <div style="margin-top:2rem;">
                    <h3 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1rem;">Eventos de <?= $nombresMes[$mes] ?></h3>
                    <div class="events-list">
                        <?php foreach ($evMesFlat as $ev): ?>
                        <div class="event-item">
                            <div class="event-color-bar" style="background:<?= htmlspecialchars($ev['color']) ?>;"></div>
                            <div class="event-info">
                                <strong><?= htmlspecialchars($ev['titulo']) ?></strong>
                                <span>
                                    <?= date('d/m/Y', strtotime($ev['fecha_inicio'])) ?>
                                    <?= $ev['fecha_fin'] ? ' — ' . date('d/m/Y', strtotime($ev['fecha_fin'])) : '' ?>
                                </span>
                                <?php if ($ev['descripcion']): ?>
                                <p style="font-size:.8rem;color:var(--gray-600);margin-top:.2rem;"><?= htmlspecialchars($ev['descripcion']) ?></p>
                                <?php endif; ?>
                            </div>
                            <span class="event-type-badge"><?= $tipoLabel[$ev['tipo']] ?? $ev['tipo'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- PANEL LATERAL: próximos eventos -->
            <div>
                <div class="card">
                    <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--gray-200);display:flex;align-items:center;gap:.6rem;">
                        <i data-feather="clock" style="color:var(--green-main);width:18px;height:18px;"></i>
                        <h3 style="font-family:var(--font-display);color:var(--green-dark);">Próximos Eventos</h3>
                    </div>
                    <div style="padding:1rem 1.25rem;">
                        <?php if (empty($eventosFuturos)): ?>
                        <p class="text-muted text-sm">No hay eventos próximos.</p>
                        <?php else: ?>
                        <div style="display:flex;flex-direction:column;gap:.85rem;">
                            <?php foreach ($eventosFuturos as $ev): ?>
                            <div style="display:flex;gap:.75rem;align-items:flex-start;">
                                <div style="background:<?= htmlspecialchars($ev['color']) ?>;color:white;border-radius:var(--radius-sm);padding:.3rem .5rem;text-align:center;min-width:44px;flex-shrink:0;">
                                    <span style="display:block;font-size:.7rem;font-weight:600;text-transform:uppercase;"><?= date('M', strtotime($ev['fecha_inicio'])) ?></span>
                                    <span style="display:block;font-size:1.2rem;font-weight:800;line-height:1;"><?= date('d', strtotime($ev['fecha_inicio'])) ?></span>
                                </div>
                                <div>
                                    <strong style="font-size:.88rem;color:var(--gray-900);display:block;"><?= htmlspecialchars($ev['titulo']) ?></strong>
                                    <span style="font-size:.75rem;color:var(--gray-600);"><?= $tipoLabel[$ev['tipo']] ?? $ev['tipo'] ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Ir a hoy -->
                <div style="margin-top:1rem;">
                    <a href="calendario.php?mes=<?= date('n') ?>&anio=<?= date('Y') ?>" class="btn btn-outline-green w-100" style="justify-content:center;">
                        <i data-feather="calendar"></i> Ir al mes actual
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
