<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Institución';
$activeNav = 'institucional';

$db = getDB();
$info = [];
$rows = $db->query("SELECT seccion, contenido FROM informacion_institucional")->fetchAll();
foreach ($rows as $r) $info[$r['seccion']] = $r['contenido'];

include __DIR__ . '/includes/header.php';
?>

<div style="background:var(--green-main);color:white;padding:2.5rem 0;">
    <div class="container">
        <div style="display:flex;align-items:center;gap:.5rem;opacity:.8;font-size:.85rem;margin-bottom:.5rem;">
            <a href="index.php" style="color:white;">Inicio</a> <span>/</span> <span>Institución</span>
        </div>
        <h1 style="font-family:var(--font-display);font-size:2rem;">Información Institucional</h1>
        <p style="opacity:.85;margin-top:.4rem;">Conoce nuestra historia, misión, visión y valores</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- Tabs -->
        <div class="info-tabs" id="tabs">
            <button class="tab-btn active" data-tab="mision">
                <i data-feather="target" style="width:15px;height:15px;vertical-align:middle;margin-right:.3rem;"></i>Misión
            </button>
            <button class="tab-btn" data-tab="vision">
                <i data-feather="eye" style="width:15px;height:15px;vertical-align:middle;margin-right:.3rem;"></i>Visión
            </button>
            <button class="tab-btn" data-tab="historia">
                <i data-feather="book" style="width:15px;height:15px;vertical-align:middle;margin-right:.3rem;"></i>Historia
            </button>
            <button class="tab-btn" data-tab="valores">
                <i data-feather="star" style="width:15px;height:15px;vertical-align:middle;margin-right:.3rem;"></i>Valores
            </button>
        </div>

        <!-- Contenidos -->
        <div class="tab-content active" id="tab-mision">
            <div class="info-card">
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
                    <div style="width:52px;height:52px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                        <i data-feather="target" style="width:24px;height:24px;"></i>
                    </div>
                    <h2 style="font-family:var(--font-display);color:var(--green-dark);font-size:1.6rem;">Nuestra Misión</h2>
                </div>
                <p><?= nl2br(htmlspecialchars($info['mision'] ?? '')) ?></p>
            </div>
        </div>

        <div class="tab-content" id="tab-vision">
            <div class="info-card">
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
                    <div style="width:52px;height:52px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                        <i data-feather="eye" style="width:24px;height:24px;"></i>
                    </div>
                    <h2 style="font-family:var(--font-display);color:var(--green-dark);font-size:1.6rem;">Nuestra Visión</h2>
                </div>
                <p><?= nl2br(htmlspecialchars($info['vision'] ?? '')) ?></p>
            </div>
        </div>

        <div class="tab-content" id="tab-historia">
            <div class="info-card">
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
                    <div style="width:52px;height:52px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                        <i data-feather="book" style="width:24px;height:24px;"></i>
                    </div>
                    <h2 style="font-family:var(--font-display);color:var(--green-dark);font-size:1.6rem;">Nuestra Historia</h2>
                </div>
                <p><?= nl2br(htmlspecialchars($info['historia'] ?? '')) ?></p>
            </div>

            <!-- Timeline visual -->
            <div style="margin-top:2.5rem;">
                <h3 style="font-family:var(--font-display);color:var(--green-dark);margin-bottom:1.5rem;">Hitos Históricos</h3>
                <div style="position:relative;padding-left:2rem;border-left:3px solid var(--green-main);">
                    <?php
                    $hitos = [
                        ['1978','Fundación','La U.E. Ingavi abre sus puertas con 25 estudiantes en ambientes construidos por la junta vecinal.'],
                        ['1985','Crecimiento','Se amplía la infraestructura con nuevas aulas gracias al apoyo municipal.'],
                        ['1995','Secundaria','Se implementa el nivel secundario, completando la oferta educativa de la institución.'],
                        ['2010','Modernización','Se inicia la modernización de instalaciones y equipamiento tecnológico.'],
                        [date('Y'),'Presente','715 estudiantes, 38 docentes y plataforma digital al servicio de la comunidad.'],
                    ];
                    foreach ($hitos as $h): ?>
                    <div style="position:relative;margin-bottom:1.75rem;padding-left:1rem;">
                        <div style="position:absolute;left:-2.6rem;top:4px;width:16px;height:16px;border-radius:50%;background:var(--green-main);border:3px solid white;box-shadow:0 0 0 2px var(--green-main);"></div>
                        <span style="display:inline-block;background:var(--green-main);color:white;font-size:.75rem;font-weight:700;padding:.15rem .6rem;border-radius:100px;margin-bottom:.35rem;"><?= $h[0] ?></span>
                        <h4 style="color:var(--gray-900);margin-bottom:.2rem;"><?= $h[1] ?></h4>
                        <p style="color:var(--gray-600);font-size:.9rem;"><?= $h[2] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="tab-content" id="tab-valores">
            <div class="info-card">
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;">
                    <div style="width:52px;height:52px;background:var(--green-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                        <i data-feather="star" style="width:24px;height:24px;"></i>
                    </div>
                    <h2 style="font-family:var(--font-display);color:var(--green-dark);font-size:1.6rem;">Nuestros Valores</h2>
                </div>
                <?php
                $valoresText = $info['valores'] ?? '';
                $valoresList = array_map('trim', explode(',', $valoresText));
                $iconosValores = ['shield','heart','check-circle','users','award','flag','home'];
                ?>
                <div class="grid-4" style="margin-top:.5rem;">
                    <?php foreach ($valoresList as $i => $val): if(!$val) continue; ?>
                    <div style="background:var(--green-pale);border-radius:var(--radius);padding:1.5rem 1rem;text-align:center;border:1px solid rgba(46,125,50,.15);">
                        <div style="width:44px;height:44px;background:var(--green-main);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;color:white;">
                            <i data-feather="<?= $iconosValores[$i % count($iconosValores)] ?>" style="width:20px;height:20px;"></i>
                        </div>
                        <strong style="color:var(--green-dark);font-size:.95rem;"><?= htmlspecialchars($val) ?></strong>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Datos institucionales -->
        <div style="margin-top:3rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.25rem;">
            <?php
            $datos = [
                ['Año de Fundación','1978','calendar'],
                ['Municipio','El Alto','map-pin'],
                ['Zona','Villa Ingavi','map'],
                ['Distrito','Nº 5','layers'],
                ['Turno','Tarde (13:00–18:00)','clock'],
                ['Niveles','Primaria y Secundaria','book-open'],
            ];
            foreach ($datos as $d): ?>
            <div class="card">
                <div class="card-body" style="display:flex;align-items:center;gap:.85rem;">
                    <div style="width:40px;height:40px;background:var(--green-pale);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:var(--green-main);flex-shrink:0;">
                        <i data-feather="<?= $d[2] ?>" style="width:18px;height:18px;"></i>
                    </div>
                    <div>
                        <span style="display:block;font-size:.72rem;color:var(--gray-600);text-transform:uppercase;letter-spacing:.05em;font-weight:600;"><?= $d[0] ?></span>
                        <strong style="color:var(--gray-900);"><?= $d[1] ?></strong>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btns    = document.querySelectorAll('.tab-btn');
    const tabs    = document.querySelectorAll('.tab-content');
    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => b.classList.remove('active'));
            tabs.forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
            if (typeof feather !== 'undefined') feather.replace();
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
