<?php
/**
 * Dashboard principal de resumen para superadmin (/admin/dashboard).
 *
 * @var string              $range
 * @var array<string,int>   $userStats
 * @var array<string,mixed> $daily
 * @var list<array<string,mixed>> $series
 * @var array<string,mixed> $visitorData
 * @var array<string,array<string,mixed>> $methodologyStats
 * @var int                 $recentRegCount
 * @var string              $userEmail
 * @var string              $adminUrl
 * @var string              $dashboardUrl
 * @var string              $usersUrl
 * @var string              $analyticsUrl
 * @var string              $methodologyUrl
 * @var string              $settingsUrl
 * @var string              $profileUrl
 * @var string              $logoutUrl
 */
$t1 = $daily['totals'] ?? [
    'pageviewsHome' => 0, 'pageviewsApp' => 0, 'pageviewsAll' => 0,
    'desktop' => 0, 'mobile' => 0, 'tablet' => 0,
    'questions' => 0, 'prompts' => 0, 'registrations' => 0,
];
$t2 = $visitorData['totals'] ?? [
    'uniqueVisitors' => 0, 'returningVisitors' => 0, 'conversions' => 0,
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$chartPayload = [
    'series'      => $series,
    'categories'  => $daily['categories'] ?? [],
    'devices'     => [
        'Escritorio' => (int) ($t1['desktop'] ?? 0),
        'Móvil'      => (int) ($t1['mobile'] ?? 0),
        'Tablet'     => (int) ($t1['tablet'] ?? 0),
    ],
    'channels'    => $daily['channels'] ?? [],
    'methodology' => array_values($methodologyStats),
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - Dashboard</title>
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
      --text: #e8eaed; --muted: #9aa0a6; --line: #3c4043;
      --bg: #202124; --surface: #292a2d; --chip: #303134;
    }
  }
  * { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; }
  body {
    font-family: Roboto, Arial, sans-serif; color: var(--text); background: var(--bg);
    min-height: 100dvh; display: flex; flex-direction: column;
  }

  main { width: 100%; max-width: 1080px; margin: 32px auto; padding: 0 24px 48px; flex: 1; }
  .head-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
  h1 { margin: 0 0 6px; font-family: "Product Sans", "Google Sans", Outfit, sans-serif; font-size: 28px; font-weight: 500; }
  .sub { margin: 0; color: var(--muted); font-size: 15px; }

  .range-pills { display: flex; gap: 6px; flex-wrap: wrap; }
  .range-pill {
    padding: 7px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--surface);
    color: var(--text); text-decoration: none; font-size: 13px; font-weight: 500;
  }
  .range-pill:hover { border-color: var(--blue); }
  .range-pill.active { background: var(--blue); border-color: var(--blue); color: #fff; }

  .section-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    margin: 30px 0 14px; padding-top: 10px;
  }
  .section-head:first-of-type { margin-top: 8px; padding-top: 0; }
  .section-title {
    margin: 0; font-family: "Product Sans", "Google Sans", Outfit, sans-serif;
    font-size: 19px; font-weight: 500; display: flex; align-items: center; gap: 10px;
  }
  .section-link {
    font-size: 13.5px; font-weight: 500; color: var(--blue); text-decoration: none;
    display: inline-flex; align-items: center; gap: 4px;
  }
  .section-link:hover { text-decoration: underline; }

  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 18px; }
  .stat-card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 16px 20px; }
  .stat-label { font-size: 13px; color: var(--muted); margin-bottom: 6px; }
  .stat-value { font-size: 28px; font-weight: 600; font-family: Outfit, sans-serif; line-height: 1.15; }
  .stat-sub { font-size: 12.5px; color: var(--muted); margin-top: 6px; }

  .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
  .card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 18px 20px; }
  .card.full { grid-column: 1 / -1; }
  .card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
  .card h3 { margin: 0; font-size: 16px; font-weight: 500; }
  .legend { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 12.5px; color: var(--muted); }
  .legend-item { display: inline-flex; align-items: center; gap: 6px; }
  .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex: none; }

  .chart-wrap { position: relative; width: 100%; }
  .chart-wrap svg { display: block; width: 100%; height: auto; overflow: visible; }
  .chart-empty { padding: 28px 12px; text-align: center; font-size: 13.5px; color: var(--muted); background: var(--chip); border-radius: 10px; }

  .donut-layout { display: grid; grid-template-columns: 160px 1fr; gap: 18px; align-items: center; }
  .donut-layout svg { width: 140px; height: 140px; margin: 0 auto; }
  .kv-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; font-size: 13.5px; }
  .kv-list li { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 6px 0; border-bottom: 1px solid var(--line); }
  .kv-list li:last-child { border-bottom: 0; }
  .kv-name { display: inline-flex; align-items: center; gap: 8px; }
  .pill { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 12px; font-weight: 500; background: var(--chip); border: 1px solid var(--line); }

  .chart-tip {
    position: fixed; z-index: 95; pointer-events: none;
    padding: 7px 11px; border-radius: 8px; font-size: 12.5px; line-height: 1.45;
    background: var(--surface); color: var(--text); border: 1px solid var(--line);
    box-shadow: 0 8px 24px rgba(0,0,0,.22);
  }
  .chart-tip[hidden] { display: none; }

  @media (max-width: 820px) {
    .grid-2 { grid-template-columns: 1fr; }
    .donut-layout { grid-template-columns: 1fr; justify-items: center; }
    .donut-layout .kv-list { width: 100%; }
  }

  footer {
    width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted);
    text-align: center; background: var(--chip); border-top: 1px solid var(--line);
  }
</style>
</head>
<body>

<?= view('partials/admin_topbar', [
    'adminUrl'       => $adminUrl,
    'dashboardUrl'   => $dashboardUrl,
    'usersUrl'       => $usersUrl,
    'analyticsUrl'   => $analyticsUrl,
    'methodologyUrl' => $methodologyUrl,
    'settingsUrl'    => $settingsUrl,
    'profileUrl'     => $profileUrl,
    'recentRegCount' => $recentRegCount,
    'userEmail'      => $userEmail,
    'logoutUrl'      => $logoutUrl,
    'activePage'     => 'dashboard',
]) ?>

<main>
  <div class="head-row">
    <div>
      <h1>Dashboard de administración</h1>
      <p class="sub">Resumen ejecutivo de usuarios, analítica de uso y metodología oficial de Promptiful.</p>
    </div>
    <div class="range-pills" aria-label="Periodo de analítica">
      <?php foreach (['today' => 'Hoy', '7d' => '7 días', '30d' => '30 días', 'all' => 'Todo'] as $rKey => $rLabel): ?>
        <a href="<?= esc($dashboardUrl . '?range=' . $rKey, 'attr') ?>" class="range-pill<?= $range === $rKey ? ' active' : '' ?>"><?= $rLabel ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- BLOQUE 1: USUARIOS -->
  <div class="section-head">
    <h2 class="section-title">Usuarios registrados</h2>
    <a class="section-link" href="<?= esc($usersUrl, 'attr') ?>">Ver todos →</a>
  </div>
  <div class="stats">
    <div class="stat-card">
      <div class="stat-label">Total registrados</div>
      <div class="stat-value"><?= (int) $userStats['total'] ?></div>
      <div class="stat-sub">Cuentas en plataforma</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Usuarios activos</div>
      <div class="stat-value" style="color:var(--green)"><?= (int) $userStats['active'] ?></div>
      <div class="stat-sub">Con acceso habilitado</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Bloqueados</div>
      <div class="stat-value" style="color:<?= (int) $userStats['blocked'] > 0 ? 'var(--red)' : 'var(--muted)' ?>"><?= (int) $userStats['blocked'] ?></div>
      <div class="stat-sub">Acceso restringido</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Superadmins</div>
      <div class="stat-value" style="color:var(--blue)"><?= (int) $userStats['superadmins'] ?></div>
      <div class="stat-sub">Nuevos (24h, Nivel 2): <?= (int) $recentRegCount ?></div>
    </div>
  </div>

  <!-- BLOQUE 2: ANALÍTICA -->
  <div class="section-head">
    <h2 class="section-title">Analítica y uso</h2>
    <a class="section-link" href="<?= esc($analyticsUrl . '?range=' . $range, 'attr') ?>">Ver analítica completa →</a>
  </div>
  <div class="stats">
    <div class="stat-card">
      <div class="stat-label">Páginas vistas</div>
      <div class="stat-value"><?= (int) $t1['pageviewsAll'] ?></div>
      <div class="stat-sub">Portada: <?= (int) $t1['pageviewsHome'] ?> · Herramienta: <?= (int) $t1['pageviewsApp'] ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Prompts generados</div>
      <div class="stat-value" style="color:var(--green)"><?= (int) $t1['prompts'] ?></div>
      <div class="stat-sub">Rondas de preguntas: <?= (int) $t1['questions'] ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Registros en el periodo</div>
      <div class="stat-value" style="color:var(--blue)"><?= (int) $t1['registrations'] ?></div>
      <div class="stat-sub">Conversiones Nivel 2: <?= (int) $t2['conversions'] ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Visitantes únicos (Nivel 2)</div>
      <div class="stat-value"><?= (int) $t2['uniqueVisitors'] ?></div>
      <div class="stat-sub">Recurrentes: <?= (int) $t2['returningVisitors'] ?></div>
    </div>
  </div>

  <div class="grid-2">
    <section class="card full">
      <div class="card-head">
        <h3>Evolución diaria (vistas y prompts)</h3>
        <div class="legend">
          <span class="legend-item"><i class="legend-dot" style="background:var(--blue)"></i>Páginas vistas</span>
          <span class="legend-item"><i class="legend-dot" style="background:var(--green)"></i>Prompts generados</span>
        </div>
      </div>
      <div class="chart-wrap" id="chartDaily"></div>
    </section>

    <section class="card">
      <div class="card-head">
        <h3>Prompts por categoría</h3>
      </div>
      <div class="chart-wrap" id="chartCategories"></div>
    </section>

    <section class="card">
      <div class="card-head">
        <h3>Dispositivos y procedencia</h3>
      </div>
      <div class="chart-wrap" id="chartDevices"></div>
    </section>
  </div>

  <!-- BLOQUE 3: METODOLOGÍA -->
  <div class="section-head">
    <h2 class="section-title">Metodología oficial</h2>
    <a class="section-link" href="<?= esc($methodologyUrl, 'attr') ?>">Editar metodología →</a>
  </div>
  <div class="stats">
    <?php foreach ($methodologyStats as $mItem): ?>
      <div class="stat-card">
        <div class="stat-label"><?= esc($mItem['label']) ?></div>
        <div class="stat-value"><?= (int) $mItem['active'] ?><span style="font-size:16px;font-weight:400;color:var(--muted)"> / <?= (int) $mItem['total'] ?></span></div>
        <div class="stat-sub"><?= (int) $mItem['inactive'] ?> inactivas</div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="grid-2">
    <section class="card full">
      <div class="card-head">
        <h3>Cobertura de metodología (activas vs inactivas)</h3>
        <div class="legend">
          <span class="legend-item"><i class="legend-dot" style="background:var(--green)"></i>Activas</span>
          <span class="legend-item"><i class="legend-dot" style="background:var(--line)"></i>Inactivas</span>
        </div>
      </div>
      <div class="chart-wrap" id="chartMethodology"></div>
    </section>
  </div>
</main>

<div class="chart-tip" id="chartTip" role="tooltip" hidden></div>

<footer>Promptiful · beautiful prompt</footer>

<script>
  (function () {
    const data = <?= json_encode($chartPayload, $jsonFlags) ?>;
    const tip = document.getElementById('chartTip');
    const NS = 'http://www.w3.org/2000/svg';

    function el(tag, attrs, parent) {
      const node = document.createElementNS(NS, tag);
      if (attrs) Object.entries(attrs).forEach(([k, v]) => node.setAttribute(k, String(v)));
      if (parent) parent.appendChild(node);
      return node;
    }

    function showTip(evt, html) {
      tip.innerHTML = html;
      tip.hidden = false;
      const pad = 12;
      const rect = tip.getBoundingClientRect();
      let left = evt.clientX + 12;
      let top = evt.clientY - rect.height - 10;
      if (left + rect.width > window.innerWidth - pad) left = evt.clientX - rect.width - 12;
      if (top < pad) top = evt.clientY + 14;
      tip.style.left = Math.max(pad, left) + 'px';
      tip.style.top = Math.max(pad, top) + 'px';
    }
    function hideTip() { tip.hidden = true; }

    function attachTip(node, html) {
      node.style.cursor = 'pointer';
      node.addEventListener('mouseenter', e => showTip(e, html));
      node.addEventListener('mousemove', e => showTip(e, html));
      node.addEventListener('mouseleave', hideTip);
    }

    // 1. Evolución diaria (líneas/área)
    (function renderDaily() {
      const host = document.getElementById('chartDaily');
      const rows = data.series || [];
      if (!rows.length) {
        host.innerHTML = '<div class="chart-empty">Sin datos diarios en este periodo.</div>';
        return;
      }
      const W = 720, H = 220, padL = 38, padR = 16, padT = 16, padB = 30;
      const cw = W - padL - padR, ch = H - padT - padB;
      const maxVal = Math.max(1, ...rows.map(r => Math.max(r.pageviews, r.prompts)));
      const svg = el('svg', { viewBox: `0 0 ${W} ${H}`, role: 'img', 'aria-label': 'Evolución diaria de vistas y prompts' }, host);

      // Grid lines
      for (let i = 0; i <= 4; i++) {
        const y = padT + (ch * i) / 4;
        const val = Math.round(maxVal * (1 - i / 4));
        el('line', { x1: padL, y1: y, x2: W - padR, y2: y, stroke: 'var(--line)', 'stroke-dasharray': i === 4 ? '' : '3 3' }, svg);
        const txt = el('text', { x: padL - 8, y: y + 4, 'text-anchor': 'end', fill: 'var(--muted)', 'font-size': '11' }, svg);
        txt.textContent = String(val);
      }

      const xAt = i => rows.length === 1 ? padL + cw / 2 : padL + (cw * i) / (rows.length - 1);
      const yAt = v => padT + ch - (v / maxVal) * ch;

      function buildPath(key) {
        return rows.map((r, i) => `${i === 0 ? 'M' : 'L'}${xAt(i).toFixed(1)},${yAt(r[key]).toFixed(1)}`).join(' ');
      }

      if (rows.length > 1) {
        const pvArea = buildPath('pageviews') + ` L${xAt(rows.length - 1).toFixed(1)},${(padT + ch).toFixed(1)} L${xAt(0).toFixed(1)},${(padT + ch).toFixed(1)} Z`;
        el('path', { d: pvArea, fill: 'var(--blue)', opacity: '0.10' }, svg);
        el('path', { d: buildPath('pageviews'), fill: 'none', stroke: 'var(--blue)', 'stroke-width': '2.4', 'stroke-linejoin': 'round', 'stroke-linecap': 'round' }, svg);
        el('path', { d: buildPath('prompts'), fill: 'none', stroke: 'var(--green)', 'stroke-width': '2.4', 'stroke-linejoin': 'round', 'stroke-linecap': 'round' }, svg);
      }

      const labelStep = Math.max(1, Math.ceil(rows.length / 6));
      rows.forEach((r, i) => {
        const cx = xAt(i);
        const cyPv = yAt(r.pageviews);
        const cyPr = yAt(r.prompts);
        if (i % labelStep === 0 || i === rows.length - 1) {
          const lbl = el('text', { x: cx, y: H - 8, 'text-anchor': 'middle', fill: 'var(--muted)', 'font-size': '11' }, svg);
          lbl.textContent = r.date.slice(5);
        }
        const dotPv = el('circle', { cx, cy: cyPv, r: rows.length > 20 ? 3 : 4, fill: 'var(--blue)' }, svg);
        const dotPr = el('circle', { cx, cy: cyPr, r: rows.length > 20 ? 3 : 4, fill: 'var(--green)' }, svg);
        const hit = el('rect', { x: cx - 10, y: padT, width: 20, height: ch, fill: 'transparent' }, svg);
        const html = `<strong>${r.date}</strong><br>Vistas: ${r.pageviews}<br>Prompts: ${r.prompts}<br>Preguntas: ${r.questions}`;
        attachTip(hit, html);
        attachTip(dotPv, html);
        attachTip(dotPr, html);
      });
    })();

    // 2. Categorías de prompts (barras horizontales)
    (function renderCategories() {
      const host = document.getElementById('chartCategories');
      const entries = Object.entries(data.categories || {});
      const total = entries.reduce((acc, [, v]) => acc + Number(v || 0), 0);
      if (!entries.length || total === 0) {
        host.innerHTML = '<div class="chart-empty">Sin prompts categorizados en este periodo.</div>';
        return;
      }
      const colors = ['var(--blue)', 'var(--green)', 'var(--yellow)', 'var(--red)', '#7e57c2', '#00acc1', '#fb8c00'];
      const maxVal = Math.max(1, ...entries.map(([, v]) => Number(v || 0)));
      const rowH = 30, padL = 78, padR = 42, W = 420, H = entries.length * rowH + 8;
      const barW = W - padL - padR;
      const svg = el('svg', { viewBox: `0 0 ${W} ${H}`, role: 'img', 'aria-label': 'Prompts por categoría' }, host);

      entries.forEach(([cat, val], idx) => {
        const y = idx * rowH + 6;
        const n = Number(val || 0);
        const w = Math.max(n > 0 ? 4 : 0, (n / maxVal) * barW);
        const lbl = el('text', { x: padL - 10, y: y + 15, 'text-anchor': 'end', fill: 'var(--text)', 'font-size': '12.5' }, svg);
        lbl.textContent = cat.charAt(0).toUpperCase() + cat.slice(1);
        el('rect', { x: padL, y: y + 3, width: barW, height: 16, rx: 8, fill: 'var(--chip)' }, svg);
        const bar = el('rect', { x: padL, y: y + 3, width: w, height: 16, rx: 8, fill: colors[idx % colors.length] }, svg);
        const cnt = el('text', { x: padL + barW + 8, y: y + 15, fill: 'var(--muted)', 'font-size': '12' }, svg);
        cnt.textContent = String(n);
        attachTip(bar, `<strong>${cat}</strong>: ${n} prompts (${Math.round((n / total) * 100)}%)`);
      });
    })();

    // 3. Dispositivos (donut) + Canales principales
    (function renderDevices() {
      const host = document.getElementById('chartDevices');
      const devEntries = Object.entries(data.devices || {});
      const devTotal = devEntries.reduce((a, [, v]) => a + Number(v || 0), 0);
      const chEntries = Object.entries(data.channels || {}).slice(0, 4);

      if (devTotal === 0 && chEntries.length === 0) {
        host.innerHTML = '<div class="chart-empty">Sin datos de dispositivos ni procedencia en este periodo.</div>';
        return;
      }

      const layout = document.createElement('div');
      layout.className = 'donut-layout';
      host.appendChild(layout);

      const devColors = ['var(--blue)', 'var(--green)', 'var(--yellow)'];
      const svg = el('svg', { viewBox: '0 0 140 140', width: '140', height: '140', role: 'img', 'aria-label': 'Distribución de dispositivos' }, layout);
      const cx = 70, cy = 70, r = 50, C = 2 * Math.PI * r;
      el('circle', { cx, cy, r, fill: 'none', stroke: 'var(--chip)', 'stroke-width': '18' }, svg);

      if (devTotal > 0) {
        let offset = 0;
        devEntries.forEach(([name, val], i) => {
          const n = Number(val || 0);
          if (n <= 0) return;
          const frac = n / devTotal;
          const dash = frac * C;
          const seg = el('circle', {
            cx, cy, r, fill: 'none', stroke: devColors[i % devColors.length], 'stroke-width': '18',
            'stroke-dasharray': `${dash.toFixed(2)} ${(C - dash).toFixed(2)}`,
            'stroke-dashoffset': (-offset).toFixed(2),
            transform: `rotate(-90 ${cx} ${cy})`
          }, svg);
          offset += dash;
          attachTip(seg, `<strong>${name}</strong>: ${n} (${Math.round(frac * 100)}%)`);
        });
      }
      const centerTxt = el('text', { x: cx, y: cy + 5, 'text-anchor': 'middle', fill: 'var(--text)', 'font-size': '16', 'font-weight': '600' }, svg);
      centerTxt.textContent = String(devTotal);

      const list = document.createElement('ul');
      list.className = 'kv-list';
      devEntries.forEach(([name, val], i) => {
        const li = document.createElement('li');
        const pct = devTotal > 0 ? Math.round((Number(val || 0) / devTotal) * 100) : 0;
        li.innerHTML = `<span class="kv-name"><i class="legend-dot" style="background:${devColors[i % devColors.length]}"></i>${name}</span><span class="pill">${val} (${pct}%)</span>`;
        list.appendChild(li);
      });
      chEntries.forEach(([ch, cnt]) => {
        const li = document.createElement('li');
        li.innerHTML = `<span class="kv-name" style="color:var(--muted)">Canal: ${ch}</span><span class="pill">${cnt}</span>`;
        list.appendChild(li);
      });
      layout.appendChild(list);
    })();

    // 4. Cobertura de metodología (activas vs inactivas)
    (function renderMethodology() {
      const host = document.getElementById('chartMethodology');
      const items = data.methodology || [];
      const maxTotal = Math.max(1, ...items.map(i => Number(i.total || 0)));
      const rowH = 34, padL = 128, padR = 64, W = 720, H = items.length * rowH + 8;
      const barW = W - padL - padR;
      const svg = el('svg', { viewBox: `0 0 ${W} ${H}`, role: 'img', 'aria-label': 'Cobertura de metodología' }, host);

      items.forEach((item, idx) => {
        const y = idx * rowH + 6;
        const tot = Number(item.total || 0);
        const act = Number(item.active || 0);
        const inact = Number(item.inactive || 0);
        const wTot = (tot / maxTotal) * barW;
        const wAct = (act / maxTotal) * barW;

        const lbl = el('text', { x: padL - 12, y: y + 17, 'text-anchor': 'end', fill: 'var(--text)', 'font-size': '13' }, svg);
        lbl.textContent = item.label;

        el('rect', { x: padL, y: y + 4, width: barW, height: 18, rx: 9, fill: 'var(--chip)' }, svg);
        if (wTot > 0) {
          const bgBar = el('rect', { x: padL, y: y + 4, width: wTot, height: 18, rx: 9, fill: 'var(--line)' }, svg);
          attachTip(bgBar, `<strong>${item.label}</strong>: ${act} activas / ${inact} inactivas (total ${tot})`);
        }
        if (wAct > 0) {
          const actBar = el('rect', { x: padL, y: y + 4, width: wAct, height: 18, rx: 9, fill: 'var(--green)' }, svg);
          attachTip(actBar, `<strong>${item.label}</strong>: ${act} activas / ${tot} totales`);
        }
        const cnt = el('text', { x: padL + barW + 10, y: y + 17, fill: 'var(--muted)', 'font-size': '12.5' }, svg);
        cnt.textContent = `${act} / ${tot}`;
      });
    })();
  })();
</script>
</body>
</html>
