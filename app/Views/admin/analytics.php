<?php
/**
 * Panel de analítica separado en Nivel 1 (medición agregada sin cookies) y Nivel 2 (analítica avanzada con consentimiento).
 *
 * @var string $range
 * @var array  $daily
 * @var array  $data
 * @var int    $recentRegCount
 * @var string $userEmail
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var string $logoutUrl
 */
$t1   = $daily['totals'];
$k2   = $data['kpis'];
$has2 = $k2['totalVisitors'] > 0;

$totalVisitsSum = 0;
foreach ($data['recentVisitors'] as $rv) {
    $totalVisitsSum += (int) ($rv['visits_count'] ?? 1);
}
$avgSessionsPerVisitor = $has2 && count($data['recentVisitors']) > 0
    ? round($totalVisitsSum / count($data['recentVisitors']), 2)
    : null;

$genPerPageview = $t1['pageviewsAll'] > 0
    ? round(($t1['prompts'] / $t1['pageviewsAll']) * 100, 1)
    : 0.0;
$regRateGlobal = $t1['pageviewsAll'] > 0
    ? round(($t1['registrations'] / $t1['pageviewsAll']) * 100, 1)
    : 0.0;

function fmtReturn(?int $seconds): string
{
    if ($seconds === null) {
        return 'No disponible';
    }
    if ($seconds < 3600) {
        return max(1, (int) round($seconds / 60)) . ' min';
    }
    if ($seconds < 86400) {
        return round($seconds / 3600, 1) . ' h';
    }
    return round($seconds / 86400, 1) . ' días';
}

function infoBtn(string $id): string
{
    return '<button type="button" class="info-btn" data-info-target="' . esc($id, 'attr') . '" aria-label="Ver explicación" aria-expanded="false">i</button>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - Analítica de visitantes</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ctext x='32' y='50' font-family='Arial' font-size='56' font-weight='700' text-anchor='middle' fill='%234285f4'%3EP%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --blue: #4285f4; --red: #ea4335; --yellow: #fbbc05; --green: #34a853;
    --text: #202124; --muted: #5f6368; --line: #dfe1e5;
    --bg: #fff; --surface: #fff; --chip: #f8f9fa;
  }
  @media (prefers-color-scheme: dark) {
    :root {
      --text: #e8eaed; --muted: #9aa0a6; --line: #5f6368;
      --bg: #202124; --surface: #303134; --chip: #303134;
    }
  }
  * { box-sizing: border-box; }
  html, body { height: 100%; margin: 0; }
  body { background: var(--bg); color: var(--text); font-family: Roboto, Arial, sans-serif; display: flex; flex-direction: column; }
  header.topbar {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    padding: 14px 24px; border-bottom: 1px solid var(--line); background: var(--surface);
  }
  .brand-mini { font-family: "Product Sans", "Google Sans", Outfit, sans-serif; font-weight: 600; font-size: 22px; letter-spacing: -.5px; text-decoration: none; }
  .brand-mini span:nth-child(5n+1) { color: var(--blue); }
  .brand-mini span:nth-child(5n+2) { color: var(--red); }
  .brand-mini span:nth-child(5n+3) { color: var(--yellow); }
  .brand-mini span:nth-child(5n+4) { color: var(--green); }
  .brand-mini span:nth-child(5n+5) { color: var(--red); }
  .top-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  .btn-link { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; background: var(--blue); color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; }
  .btn-ghost { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; border: 1px solid var(--line); background: var(--chip); color: var(--text); text-decoration: none; font-size: 14px; font-weight: 500; }
  .nav-badge { display: inline-grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600; }
  .user-email { font-size: 13px; color: var(--muted); }
  .logout-link { font-size: 14px; color: var(--red); text-decoration: none; font-weight: 500; }

  main { width: 100%; max-width: 1100px; margin: 32px auto; padding: 0 20px 48px; flex: 1; }
  .head-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
  h1 { margin: 0 0 6px; font-size: 26px; font-weight: 500; }
  .sub { margin: 0; color: var(--muted); font-size: 14.5px; }

  .range-pills { display: flex; gap: 6px; flex-wrap: wrap; }
  .range-pill { padding: 7px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--surface); color: var(--text); text-decoration: none; font-size: 13px; font-weight: 500; }
  .range-pill.active { background: var(--blue); border-color: var(--blue); color: #fff; }

  .alert-banner {
    padding: 12px 18px; border-radius: 12px; margin-bottom: 22px; font-size: 14px;
    background: color-mix(in srgb, var(--green) 12%, var(--surface));
    border: 1px solid color-mix(in srgb, var(--green) 40%, transparent);
  }
  .section-title { font-size: 18px; font-weight: 500; margin: 28px 0 6px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .section-desc { margin: 0 0 14px; font-size: 13.5px; color: var(--muted); }
  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 18px; }
  .stat-card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 16px 20px; }
  .stat-head, .card-head, .table-head-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
  .stat-label { font-size: 13px; color: var(--muted); margin-bottom: 6px; }
  .stat-head .stat-label { margin-bottom: 0; }
  .stat-value { font-size: 26px; font-weight: 600; font-family: Outfit, sans-serif; margin-top: 6px; }
  .stat-sub { margin-top: 4px; font-size: 12.5px; color: var(--muted); }

  .info-btn {
    display: inline-flex; align-items: center; justify-content: center; flex: none;
    width: 20px; height: 20px; padding: 0; border-radius: 50%;
    border: 1px solid var(--line); background: var(--chip); color: var(--muted);
    font: 600 11.5px Roboto, Arial, sans-serif; cursor: pointer; transition: all .15s;
  }
  .info-btn:hover, .info-btn[aria-expanded="true"] {
    border-color: var(--blue); color: var(--blue);
    background: color-mix(in srgb, var(--blue) 12%, var(--surface));
  }
  .info-box {
    margin-top: 10px; padding: 9px 12px; border-radius: 8px;
    background: var(--chip); border-left: 3px solid var(--blue);
    font-size: 12.5px; line-height: 1.5; color: var(--muted);
  }
  .info-box[hidden] { display: none; }

  dialog.help-dlg {
    border: 0; padding: 0; border-radius: 18px; width: min(680px, calc(100% - 24px));
    max-height: min(88dvh, 740px); overflow: hidden; display: flex; flex-direction: column;
    background: var(--surface); color: var(--text); box-shadow: 0 16px 48px rgba(0,0,0,.42);
  }
  dialog.help-dlg:not([open]) { display: none; }
  dialog.help-dlg::backdrop { background: rgba(32,33,36,.65); backdrop-filter: blur(2px); }
  .hd-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 24px; border-bottom: 1px solid var(--line); }
  .hd-head h2 { margin: 0; font-size: 19px; font-weight: 500; }
  .hd-close {
    width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--line);
    background: var(--chip); color: var(--muted); font-size: 18px; cursor: pointer; display: grid; place-items: center;
  }
  .hd-body { padding: 22px 24px; overflow-y: auto; font-size: 14px; line-height: 1.6; }
  .hd-body h3 { margin: 18px 0 6px; font-size: 16px; font-weight: 500; }
  .hd-body h3:first-child { margin-top: 0; }
  .hd-body p { margin: 0 0 10px; color: var(--muted); }
  .hd-body ul { margin: 0 0 12px; padding-left: 18px; color: var(--muted); }
  .hd-foot { padding: 12px 24px 16px; border-top: 1px solid var(--line); display: flex; justify-content: flex-end; }

  .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 16px; margin-bottom: 20px; }
  .card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 20px; }
  .card h3 { margin: 0 0 12px; font-size: 16px; font-weight: 500; }
  .kv-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; }
  .kv-list li { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 13.5px; padding: 6px 0; border-bottom: 1px solid var(--line); }
  .kv-list li:last-child { border-bottom: 0; }

  .table-wrap { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; overflow-x: auto; margin-bottom: 22px; }
  .table-head { padding: 16px 20px 8px; font-size: 16px; font-weight: 500; }
  table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px; }
  th, td { padding: 11px 16px; border-bottom: 1px solid var(--line); }
  th { font-weight: 500; color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .4px; background: var(--chip); }
  tr:last-child td { border-bottom: 0; }

  .pill { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 12px; font-weight: 500; border: 1px solid var(--line); background: var(--chip); color: var(--muted); }
  .pill.green { background: color-mix(in srgb, var(--green) 14%, transparent); color: var(--green); border-color: color-mix(in srgb, var(--green) 40%, transparent); }
  .pill.blue { background: color-mix(in srgb, var(--blue) 14%, transparent); color: var(--blue); border-color: color-mix(in srgb, var(--blue) 40%, transparent); }
  .pill.yellow { background: color-mix(in srgb, var(--yellow) 18%, transparent); color: #b08000; border-color: color-mix(in srgb, var(--yellow) 45%, transparent); }

  .empty-msg { padding: 22px; text-align: center; color: var(--muted); font-size: 14px; }
  footer { width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted); text-align: center; background: var(--chip); border-top: 1px solid var(--line); }
</style>
</head>
<body>

<header class="topbar">
  <a class="brand-mini" href="<?= esc($adminUrl, 'attr') ?>" aria-label="Promptiful"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></a>
  <div class="top-actions">
    <a href="<?= esc($adminUrl, 'attr') ?>" class="btn-ghost">Abrir generador</a>
    <a href="<?= esc($usersUrl, 'attr') ?>" class="btn-ghost">Usuarios</a>
    <a href="<?= esc($analyticsUrl, 'attr') ?>" class="btn-link">
      Analítica
      <?php if ($recentRegCount > 0): ?>
        <span class="nav-badge" title="Registros con consentimiento en últimas 24h"><?= (int) $recentRegCount ?></span>
      <?php endif; ?>
    </a>
    <span class="user-email"><?= esc($userEmail) ?></span>
    <a href="<?= esc($logoutUrl, 'attr') ?>" class="logout-link">Cerrar sesión</a>
  </div>
</header>

<main>
  <div class="head-row" style="flex-direction:column; align-items:stretch; gap:14px;">
    <div>
      <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
        <h1>Analítica de Promptiful</h1>
        <button type="button" class="btn-ghost" id="analyticsHelpBtn" style="cursor:pointer;">Ayuda</button>
      </div>
      <p class="sub">Separación estricta entre medición agregada sin identificadores (Nivel 1) y seguimiento consentido con <code>pf_aid</code> (Nivel 2).</p>
    </div>
    <div class="range-pills">
      <?php foreach (['today' => 'Hoy', '7d' => '7 días', '30d' => '30 días', 'all' => 'Todo'] as $rKey => $rLabel): ?>
        <a href="<?= esc($analyticsUrl . '?range=' . $rKey, 'attr') ?>" class="range-pill<?= $range === $rKey ? ' active' : '' ?>"><?= $rLabel ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($recentRegCount > 0): ?>
    <div class="alert-banner">
      <strong>Aviso de registros (Nivel 2):</strong> Se <?= $recentRegCount === 1 ? 'ha registrado 1 usuario con seguimiento consentido' : 'han registrado ' . (int) $recentRegCount . ' usuarios con seguimiento consentido' ?> en las últimas 24 horas.
    </div>
  <?php endif; ?>

  <!-- BLOQUE 1: ACTIVIDAD GENERAL (NIVEL 1 AGREGADO) -->
  <h2 class="section-title">Bloque 1 · Actividad general <span class="pill blue">Nivel 1 · Agregado sin cookies ni IDs</span></h2>
  <p class="section-desc">Contadores diarios anónimos sin identificadores individuales ni direcciones IP.</p>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Páginas vistas totales</div>
        <?= infoBtn('info-b1-pv') ?>
      </div>
      <div class="stat-value"><?= (int) $t1['pageviewsAll'] ?></div>
      <div class="stat-sub">Portada: <?= (int) $t1['pageviewsHome'] ?> · Herramienta: <?= (int) $t1['pageviewsApp'] ?></div>
      <div class="info-box" id="info-b1-pv" hidden>Suma diaria agregada de cargas de la portada (<code>/</code>) y de la herramienta pública (<code>/app</code>). Se mide en Nivel 1 sin cookies analíticas ni identificadores individuales.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Generaciones realizadas</div>
        <?= infoBtn('info-b1-gen') ?>
      </div>
      <div class="stat-value"><?= (int) $t1['prompts'] ?></div>
      <div class="stat-sub">Rondas de preguntas: <?= (int) $t1['questions'] ?></div>
      <div class="info-box" id="info-b1-gen" hidden>Total de prompts finales generados y rondas de preguntas completadas en el periodo. Conteo agregado en servidor sin asociar prompts a usuarios concretos.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Dispositivos (agregado)</div>
        <?= infoBtn('info-b1-dev') ?>
      </div>
      <div class="stat-value"><?= (int) $t1['desktop'] ?> / <?= (int) $t1['mobile'] ?></div>
      <div class="stat-sub">Escritorio / Móvil · Tablet: <?= (int) $t1['tablet'] ?></div>
      <div class="info-box" id="info-b1-dev" hidden>Distribución general en tres categorías (escritorio, móvil, tablet) detectada al vuelo sin almacenar el User-Agent completo ni crear huella digital.</div>
    </div>
  </div>

  <div class="grid-2">
    <section class="card">
      <div class="card-head">
        <h3>Procedencia y campañas UTM</h3>
        <?= infoBtn('info-b1-src') ?>
      </div>
      <div class="info-box" id="info-b1-src" hidden style="margin-bottom:12px;">Clasifica desde qué plataforma llegan las visitas (LinkedIn, Reddit, Facebook, X, buscadores o directo) y agrupa los parámetros <code>utm_source</code>, <code>utm_medium</code> y <code>utm_campaign</code> sanitizados, descartando cualquier dato personal.</div>
      <ul class="kv-list">
        <?php if ($daily['channels'] === []): ?>
          <li><span>Sin datos agregados en este periodo</span></li>
        <?php else: ?>
          <?php foreach ($daily['channels'] as $ch => $cnt): ?>
            <li><span><?= esc((string) $ch) ?></span><span class="pill"><?= (int) $cnt ?></span></li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
      <?php if ($daily['campaigns'] !== []): ?>
        <h3 style="margin-top:16px;">Campañas UTM activas</h3>
        <ul class="kv-list">
          <?php foreach ($daily['campaigns'] as $cmp): ?>
            <li>
              <span><code><?= esc($cmp['utm_source'] ?: '—') ?></code> / <?= esc($cmp['utm_campaign'] ?: 'sin campaña') ?></span>
              <span class="pill blue"><?= (int) $cmp['hits'] ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="card">
      <div class="card-head">
        <h3>Modalidades más utilizadas</h3>
        <?= infoBtn('info-b1-mod') ?>
      </div>
      <div class="info-box" id="info-b1-mod" hidden style="margin-bottom:12px;">Conteo agregado de prompts finales generados según la categoría (Texto, Imagen, Vídeo, Audio, Datos, Código o Proyecto). Permite validar qué casos de uso despiertan más interés.</div>
      <ul class="kv-list">
        <?php foreach ($daily['categories'] as $catKey => $catTotal): ?>
          <li>
            <span><?= esc(ucfirst((string) $catKey)) ?></span>
            <span class="pill<?= $catTotal > 0 ? ' blue' : '' ?>"><?= (int) $catTotal ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>

  <!-- BLOQUE 2: CONVERSIÓN -->
  <h2 class="section-title">Bloque 2 · Conversión <span class="pill">Nivel 1 agregado + desglose Nivel 2</span></h2>
  <p class="section-desc">Relación agregada de generaciones y altas. La atribución individual (tras probar vs directo) solo mide visitantes que aceptaron analíticas.</p>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Generaciones / Páginas vistas</div>
        <?= infoBtn('info-b2-gpv') ?>
      </div>
      <div class="stat-value"><?= $genPerPageview ?>%</div>
      <div class="stat-sub">Nivel 1 agregado</div>
      <div class="info-box" id="info-b2-gpv" hidden>Ratio agregado entre prompts finales generados y páginas vistas totales del periodo. Mide cuánto uso efectivo genera el tráfico que llega.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Registros totales</div>
        <?= infoBtn('info-b2-reg') ?>
      </div>
      <div class="stat-value"><?= (int) $t1['registrations'] ?></div>
      <div class="stat-sub">Tasa sobre vistas: <?= $regRateGlobal ?>% (Nivel 1)</div>
      <div class="info-box" id="info-b2-reg" hidden>Número total de altas nuevas en el periodo y su porcentaje respecto a las páginas vistas agregadas, sin vincular visitantes que rechazaron analítica.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Tras probar el generador</div>
        <?= infoBtn('info-b2-trial') ?>
      </div>
      <div class="stat-value"><?= $has2 ? (int) $k2['convAfterTrial'] : 'No disponible' ?></div>
      <div class="stat-sub">Cobertura: <?= (int) $k2['totalVisitors'] ?> visitantes con consentimiento</div>
      <div class="info-box" id="info-b2-trial" hidden>Usuarios con consentimiento analítico (Nivel 2) que probaron al menos una pregunta o prompt antes de crear su cuenta.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Registro directo (sin probar)</div>
        <?= infoBtn('info-b2-dir') ?>
      </div>
      <div class="stat-value"><?= $has2 ? (int) $k2['convDirect'] : 'No disponible' ?></div>
      <div class="stat-sub">Cobertura: <?= (int) $k2['totalVisitors'] ?> visitantes con consentimiento</div>
      <div class="info-box" id="info-b2-dir" hidden>Usuarios con consentimiento analítico (Nivel 2) que se registraron directamente sin haber usado antes el generador de prueba.</div>
    </div>
  </div>

  <!-- BLOQUE 3: RETORNO Y FIDELIZACIÓN (NIVEL 2 CONSENTIDO) -->
  <h2 class="section-title">Bloque 3 · Retorno y fidelización <span class="pill green">Nivel 2 · Solo con consentimiento (<code>pf_aid</code>)</span></h2>
  <p class="section-desc">
    Cobertura actual: <strong><?= (int) $k2['totalVisitors'] ?></strong> visitantes con analítica consentida activa.
    <?= ! $has2 ? 'Las métricas individuales de retorno se mostrarán como «No disponible» hasta que existan visitantes con consentimiento.' : '' ?>
  </p>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Visitantes únicos consentidos</div>
        <?= infoBtn('info-b3-uniq') ?>
      </div>
      <div class="stat-value"><?= (int) $k2['totalVisitors'] ?></div>
      <div class="stat-sub">Con identificador <code>pf_aid</code></div>
      <div class="info-box" id="info-b3-uniq" hidden>Total de navegadores distintos que aceptaron expresamente las cookies analíticas (Nivel 2) en el periodo seleccionado.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Visitantes recurrentes</div>
        <?= infoBtn('info-b3-ret') ?>
      </div>
      <div class="stat-value"><?= $has2 ? (int) $k2['returningCount'] : 'No disponible' ?></div>
      <div class="stat-sub"><?= $has2 ? 'Tasa de retorno: ' . $k2['returnRate'] . '%' : 'Sin consentimiento suficiente' ?></div>
      <div class="info-box" id="info-b3-ret" hidden>Visitantes consentidos que han vuelto en al menos dos sesiones separadas por 30 minutos o más, y su porcentaje sobre los únicos consentidos.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Tiempo medio entre visitas</div>
        <?= infoBtn('info-b3-time') ?>
      </div>
      <div class="stat-value"><?= $has2 ? esc(fmtReturn($k2['avgReturnSeconds'])) : 'No disponible' ?></div>
      <div class="stat-sub">Sesiones separadas &ge; 30 min</div>
      <div class="info-box" id="info-b3-time" hidden>Promedio de tiempo transcurrido entre sesiones sucesivas para los visitantes recurrentes con consentimiento analítico.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Sesiones por visitante</div>
        <?= infoBtn('info-b3-sess') ?>
      </div>
      <div class="stat-value"><?= $avgSessionsPerVisitor !== null ? $avgSessionsPerVisitor : 'No disponible' ?></div>
      <div class="stat-sub">1.ª visita: <?= $has2 ? (int) $k2['convFirstVisit'] : '—' ?> · Sucesivas: <?= $has2 ? (int) $k2['convReturning'] : '—' ?></div>
      <div class="info-box" id="info-b3-sess" hidden>Promedio de sesiones registradas por cada visitante consentido, junto al desglose de registros en primera visita frente a visitas posteriores.</div>
    </div>
  </div>

  <section class="table-wrap">
    <div class="table-head-row" style="padding: 16px 20px 8px;">
      <div class="table-head" style="padding:0;">Últimos registros con recorrido consentido (Nivel 2)</div>
      <?= infoBtn('info-b3-tbl') ?>
    </div>
    <div class="info-box" id="info-b3-tbl" hidden style="margin: 0 20px 12px;">Muestra el recorrido previo únicamente de usuarios que aceptaron las cookies analíticas antes de registrarse (si se registró en su 1.ª visita o tras varias, y cuántos prompts probó).</div>
    <?php if ($data['recentConversions'] === []): ?>
      <p class="empty-msg">Sin registros con seguimiento analítico consentido en este periodo.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Usuario</th>
            <th>Momento de registro</th>
            <th>Uso previo del generador</th>
            <th>Procedencia / UTM</th>
            <th>Fecha de registro</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data['recentConversions'] as $c): ?>
            <?php $vNum = (int) ($c['converted_visit_num'] ?? 1); ?>
            <tr>
              <td><?= esc((string) ($c['email'] ?? 'Usuario #' . ($c['converted_user_id'] ?? ''))) ?></td>
              <td><?= $vNum <= 1 ? '<span class="pill green">1.ª visita</span>' : '<span class="pill blue">Visita #' . $vNum . '</span>' ?></td>
              <td>
                <?php if (! empty($c['converted_after_trial'])): ?>
                  <span class="pill yellow">Probó (<?= (int) $c['prompts_count'] ?> prompts / <?= (int) $c['questions_count'] ?> preg.)</span>
                <?php else: ?>
                  <span class="pill">Sin probar antes</span>
                <?php endif; ?>
              </td>
              <td><?= esc((string) ($c['referrer_host'] ?? 'directo')) ?><?= ! empty($c['utm_source']) ? ' · ' . esc((string) $c['utm_source']) : '' ?></td>
              <td><?= esc((string) ($c['converted_at'] ?? '—')) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</main>

<footer>Promptiful · Panel de administración</footer>

<dialog class="help-dlg" id="analyticsHelpDialog" aria-labelledby="ahTitle">
  <div class="hd-head">
    <h2 id="ahTitle">Cómo interpretar la analítica de Promptiful</h2>
    <button type="button" class="hd-close" id="ahCloseX" aria-label="Cerrar">&times;</button>
  </div>
  <div class="hd-body">
    <h3>Bloque 1 · Actividad general (Nivel 1 agregado)</h3>
    <p>Mide el volumen global de actividad mediante contadores diarios anónimos en el servidor, sin instalar cookies analíticas ni guardar direcciones IP o identificadores de usuario.</p>
    <ul>
      <li><strong>Páginas vistas y dispositivos:</strong> cuántas veces se cargan la portada (<code>/</code>) y la herramienta (<code>/app</code>), y la proporción entre escritorio, móvil y tablet.</li>
      <li><strong>Procedencia y campañas UTM:</strong> detecta si llegan desde LinkedIn, Reddit, Facebook, X, buscadores o acceso directo, y agrupa los parámetros <code>utm_source</code>, <code>utm_medium</code> y <code>utm_campaign</code> sanitizados.</li>
      <li><strong>Modalidades y generaciones:</strong> cuántos prompts finales y rondas de preguntas se han completado por cada categoría.</li>
    </ul>

    <h3>Bloque 2 · Conversión</h3>
    <p>Combina las proporciones globales agregadas (generaciones y registros respecto a páginas vistas) con el detalle individual de si el usuario probó antes el generador o se registró directamente (este último solo disponible para visitantes que aceptaron cookies analíticas).</p>

    <h3>Bloque 3 · Retorno y fidelización (Nivel 2 consentido)</h3>
    <p>Solo se activa cuando el visitante acepta expresamente las cookies analíticas en el banner o en el Centro de Preferencias, creando la cookie independiente <code>pf_aid</code> (180 días).</p>
    <ul>
      <li>Permite conocer visitantes únicos recurrentes, tasa de retorno, tiempo medio entre sesiones (&ge; 30 min), sesiones por visitante y si el registro ocurrió en la 1.ª visita o tras visitas sucesivas.</li>
      <li>Si ningún visitante ha aceptado analíticas en el periodo, las métricas aparecen como <strong>«No disponible»</strong> para no mostrar ceros engañosos.</li>
      <li>Si un usuario retira su consentimiento, <code>pf_aid</code> se elimina de su navegador y su histórico previo se desvincula del dispositivo.</li>
    </ul>
  </div>
  <div class="hd-foot">
    <button type="button" class="btn-link" id="ahClose" style="border:0; cursor:pointer;">Cerrar</button>
  </div>
</dialog>

<script>
  (function () {
    document.querySelectorAll('.info-btn[data-info-target]').forEach(btn => {
      btn.addEventListener('click', () => {
        const box = document.getElementById(btn.dataset.infoTarget);
        if (!box) return;
        const willOpen = box.hidden;
        box.hidden = !willOpen;
        btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      });
    });

    const dlg = document.getElementById('analyticsHelpDialog');
    const openBtn = document.getElementById('analyticsHelpBtn');
    const closeBtn = document.getElementById('ahClose');
    const closeX = document.getElementById('ahCloseX');
    if (dlg && openBtn) {
      openBtn.addEventListener('click', () => dlg.showModal());
      closeBtn?.addEventListener('click', () => dlg.close());
      closeX?.addEventListener('click', () => dlg.close());
      dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
    }
  })();
</script>
</body>
</html>
