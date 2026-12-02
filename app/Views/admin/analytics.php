<?php
/**
 * Panel de analítica de visitantes públicos, retorno, uso del generador y conversiones (/admin/analytics).
 *
 * @var string $range
 * @var array  $data
 * @var int    $recentRegCount
 * @var string $userEmail
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var string $logoutUrl
 */
$kpis = $data['kpis'];

function fmtReturn(?int $seconds): string
{
    if ($seconds === null) {
        return '—';
    }
    if ($seconds < 3600) {
        return max(1, (int) round($seconds / 60)) . ' min';
    }
    if ($seconds < 86400) {
        return round($seconds / 3600, 1) . ' h';
    }
    return round($seconds / 86400, 1) . ' días';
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
  body {
    background: var(--bg); color: var(--text); font-family: Roboto, Arial, sans-serif;
    display: flex; flex-direction: column;
  }
  header.topbar {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    padding: 14px 24px; border-bottom: 1px solid var(--line); background: var(--surface);
  }
  .brand-mini {
    font-family: "Product Sans", "Google Sans", Outfit, sans-serif;
    font-weight: 600; font-size: 22px; letter-spacing: -.5px; text-decoration: none;
  }
  .brand-mini span:nth-child(5n+1) { color: var(--blue); }
  .brand-mini span:nth-child(5n+2) { color: var(--red); }
  .brand-mini span:nth-child(5n+3) { color: var(--yellow); }
  .brand-mini span:nth-child(5n+4) { color: var(--green); }
  .brand-mini span:nth-child(5n+5) { color: var(--red); }
  .top-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  .btn-link {
    display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px;
    background: var(--blue); color: #fff; text-decoration: none; font-size: 14px; font-weight: 500;
  }
  .btn-link:hover { background: #3b78e7; }
  .btn-ghost {
    display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px;
    border: 1px solid var(--line); background: var(--chip); color: var(--text); text-decoration: none; font-size: 14px; font-weight: 500;
  }
  .btn-ghost:hover { border-color: var(--blue); }
  .nav-badge {
    display: inline-grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px;
    border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600;
  }
  .user-email { font-size: 13px; color: var(--muted); }
  .logout-link { font-size: 14px; color: var(--red); text-decoration: none; font-weight: 500; }
  .logout-link:hover { text-decoration: underline; }

  main { width: 100%; max-width: 1080px; margin: 32px auto; padding: 0 20px 48px; flex: 1; }
  .head-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
  h1 { margin: 0 0 6px; font-size: 26px; font-weight: 500; }
  .sub { margin: 0; color: var(--muted); font-size: 15px; }

  .range-pills { display: flex; gap: 6px; flex-wrap: wrap; }
  .range-pill {
    padding: 7px 14px; border-radius: 999px; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); text-decoration: none; font-size: 13px; font-weight: 500;
  }
  .range-pill:hover { border-color: var(--blue); }
  .range-pill.active { background: var(--blue); border-color: var(--blue); color: #fff; }

  .alert-banner {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 12px 18px; border-radius: 12px; margin-bottom: 22px;
    background: color-mix(in srgb, var(--green) 12%, var(--surface));
    border: 1px solid color-mix(in srgb, var(--green) 40%, transparent);
    font-size: 14px;
  }

  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 24px; }
  .stat-card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 16px 20px; }
  .stat-label { font-size: 13px; color: var(--muted); margin-bottom: 6px; }
  .stat-value { font-size: 28px; font-weight: 600; font-family: Outfit, sans-serif; }
  .stat-sub { margin-top: 4px; font-size: 12.5px; color: var(--muted); }

  .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 24px; }
  .card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 20px; }
  .card h2 { margin: 0 0 14px; font-size: 17px; font-weight: 500; }

  .mini-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .mini-box { background: var(--chip); border: 1px solid var(--line); border-radius: 10px; padding: 12px 14px; }
  .mini-box .k { font-size: 12px; color: var(--muted); }
  .mini-box .v { font-size: 20px; font-weight: 600; font-family: Outfit, sans-serif; margin-top: 2px; }

  .kv-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; }
  .kv-list li { display: flex; justify-content: space-between; align-items: center; font-size: 14px; padding: 6px 0; border-bottom: 1px solid var(--line); }
  .kv-list li:last-child { border-bottom: 0; }

  .table-wrap { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; overflow-x: auto; margin-bottom: 24px; }
  .table-head { padding: 16px 20px 8px; font-size: 17px; font-weight: 500; }
  table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px; }
  th, td { padding: 11px 16px; border-bottom: 1px solid var(--line); }
  th { font-weight: 500; color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .4px; background: var(--chip); }
  tr:last-child td { border-bottom: 0; }

  .pill {
    display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 12px; font-weight: 500;
    border: 1px solid var(--line); background: var(--chip); color: var(--muted);
  }
  .pill.green { background: color-mix(in srgb, var(--green) 14%, transparent); color: var(--green); border-color: color-mix(in srgb, var(--green) 40%, transparent); }
  .pill.blue { background: color-mix(in srgb, var(--blue) 14%, transparent); color: var(--blue); border-color: color-mix(in srgb, var(--blue) 40%, transparent); }
  .pill.yellow { background: color-mix(in srgb, var(--yellow) 18%, transparent); color: #b08000; border-color: color-mix(in srgb, var(--yellow) 45%, transparent); }

  .empty-msg { padding: 24px; text-align: center; color: var(--muted); font-size: 14px; }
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
        <span class="nav-badge" title="Registros en las últimas 24h"><?= (int) $recentRegCount ?></span>
      <?php endif; ?>
    </a>
    <span class="user-email"><?= esc($userEmail) ?></span>
    <a href="<?= esc($logoutUrl, 'attr') ?>" class="logout-link">Cerrar sesión</a>
  </div>
</header>

<main>
  <div class="head-row">
    <div>
      <h1>Analítica de visitantes</h1>
      <p class="sub">Seguimiento anónimo de visitas públicas, tiempos de retorno, uso del generador y conversiones a registro.</p>
    </div>
    <div class="range-pills">
      <?php foreach (['today' => 'Hoy', '7d' => '7 días', '30d' => '30 días', 'all' => 'Todo'] as $rKey => $rLabel): ?>
        <a href="<?= esc($analyticsUrl . '?range=' . $rKey, 'attr') ?>" class="range-pill<?= $range === $rKey ? ' active' : '' ?>"><?= $rLabel ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($recentRegCount > 0): ?>
    <div class="alert-banner">
      <span><strong>Aviso de actividad:</strong> Se <?= $recentRegCount === 1 ? 'ha registrado 1 usuario nuevo' : 'han registrado ' . (int) $recentRegCount . ' usuarios nuevos' ?> en las últimas 24 horas. Revisa abajo si llegaron en su 1.ª visita o tras probar la herramienta.</span>
    </div>
  <?php endif; ?>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-label">Visitantes únicos</div>
      <div class="stat-value"><?= (int) $kpis['totalVisitors'] ?></div>
      <div class="stat-sub">Con consentimiento de analítica</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Visitantes recurrentes</div>
      <div class="stat-value"><?= (int) $kpis['returningCount'] ?></div>
      <div class="stat-sub">Tasa de retorno: <?= $kpis['returnRate'] ?>%</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Tiempo medio en volver</div>
      <div class="stat-value"><?= esc(fmtReturn($kpis['avgReturnSeconds'])) ?></div>
      <div class="stat-sub">Entre sesiones (&ge; 30 min)</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Uso del generador</div>
      <div class="stat-value"><?= $kpis['usedGenRate'] ?>%</div>
      <div class="stat-sub"><?= (int) $kpis['usedGenCount'] ?> visitantes · <?= (int) $kpis['totalPrompts'] ?> prompts</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Conversiones a registro</div>
      <div class="stat-value"><?= (int) $kpis['convTotal'] ?></div>
      <div class="stat-sub">Tasa de registro: <?= $kpis['convRate'] ?>%</div>
    </div>
  </div>

  <div class="grid-2">
    <section class="card">
      <h2>Cómo se registran los usuarios</h2>
      <div class="mini-grid">
        <div class="mini-box">
          <div class="k">En su 1.ª visita</div>
          <div class="v"><?= (int) $kpis['convFirstVisit'] ?></div>
        </div>
        <div class="mini-box">
          <div class="k">En visitas sucesivas</div>
          <div class="v"><?= (int) $kpis['convReturning'] ?></div>
        </div>
        <div class="mini-box">
          <div class="k">Tras probar el generador</div>
          <div class="v"><?= (int) $kpis['convAfterTrial'] ?></div>
        </div>
        <div class="mini-box">
          <div class="k">Registro directo (sin probar)</div>
          <div class="v"><?= (int) $kpis['convDirect'] ?></div>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Categorías, dispositivos y origen</h2>
      <ul class="kv-list">
        <li>
          <span><strong>Categorías más generadas</strong></span>
          <span>
            <?php if ($data['categories'] === []): ?>
              <span class="pill">Sin datos aún</span>
            <?php else: ?>
              <?php foreach (array_slice($data['categories'], 0, 4) as $c): ?>
                <span class="pill blue"><?= esc((string) $c['category']) ?> (<?= (int) $c['total'] ?>)</span>
              <?php endforeach; ?>
            <?php endif; ?>
          </span>
        </li>
        <li>
          <span><strong>Dispositivos</strong></span>
          <span>
            <?php if ($data['devices'] === []): ?>
              <span class="pill">Sin datos aún</span>
            <?php else: ?>
              <?php foreach ($data['devices'] as $dev => $cnt): ?>
                <span class="pill"><?= esc((string) $dev) ?>: <?= (int) $cnt ?></span>
              <?php endforeach; ?>
            <?php endif; ?>
          </span>
        </li>
        <li>
          <span><strong>Principales orígenes</strong></span>
          <span>
            <?php if ($data['referrers'] === []): ?>
              <span class="pill">Sin datos aún</span>
            <?php else: ?>
              <?php foreach (array_slice($data['referrers'], 0, 3, true) as $ref => $cnt): ?>
                <span class="pill"><?= esc((string) $ref) ?> (<?= (int) $cnt ?>)</span>
              <?php endforeach; ?>
            <?php endif; ?>
          </span>
        </li>
      </ul>
    </section>
  </div>

  <section class="table-wrap">
    <div class="table-head">Últimos registros y su recorrido</div>
    <?php if ($data['recentConversions'] === []): ?>
      <p class="empty-msg">Todavía no hay registros capturados en este periodo.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Usuario</th>
            <th>Momento de registro</th>
            <th>Uso previo del generador</th>
            <th>Dispositivo / Origen</th>
            <th>Fecha de registro</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data['recentConversions'] as $c): ?>
            <?php $vNum = (int) ($c['converted_visit_num'] ?? 1); ?>
            <tr>
              <td><?= esc((string) ($c['email'] ?? 'Usuario #' . ($c['converted_user_id'] ?? ''))) ?></td>
              <td>
                <?php if ($vNum <= 1): ?>
                  <span class="pill green">1.ª visita</span>
                <?php else: ?>
                  <span class="pill blue">Visita #<?= $vNum ?> (sucesiva)</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if (! empty($c['converted_after_trial'])): ?>
                  <span class="pill yellow">Probó (<?= (int) $c['prompts_count'] ?> prompts / <?= (int) $c['questions_count'] ?> preg.)</span>
                <?php else: ?>
                  <span class="pill">Sin probar antes</span>
                <?php endif; ?>
              </td>
              <td><?= esc((string) ($c['device_type'] ?? 'desktop')) ?> · <?= esc((string) ($c['referrer_host'] ?? 'directo')) ?></td>
              <td><?= esc((string) ($c['converted_at'] ?? '—')) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>

  <section class="table-wrap">
    <div class="table-head">Visitantes públicos recientes</div>
    <?php if ($data['recentVisitors'] === []): ?>
      <p class="empty-msg">Todavía no hay visitas con analítica aceptada en este periodo.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Visitante (ID)</th>
            <th>Visitas / Vistas</th>
            <th>Uso generador</th>
            <th>Último retorno</th>
            <th>Dispositivo / Origen</th>
            <th>Estado</th>
            <th>Última actividad</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data['recentVisitors'] as $v): ?>
            <tr>
              <td><code><?= esc(substr((string) $v['visitor_id'], 0, 10)) ?>…</code></td>
              <td><?= (int) $v['visits_count'] ?> visitas · <?= (int) $v['pageviews_count'] ?> pág.</td>
              <td><?= (int) $v['prompts_count'] ?> prompts · <?= (int) $v['questions_count'] ?> preg.</td>
              <td><?= esc(fmtReturn($v['last_return_seconds'] !== null ? (int) $v['last_return_seconds'] : null)) ?></td>
              <td><?= esc((string) ($v['device_type'] ?? 'desktop')) ?> · <?= esc((string) ($v['referrer_host'] ?? 'directo')) ?></td>
              <td>
                <?php if (! empty($v['converted_at'])): ?>
                  <span class="pill green">Registrado</span>
                <?php else: ?>
                  <span class="pill">Visitante</span>
                <?php endif; ?>
              </td>
              <td><?= esc((string) $v['last_seen_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</main>

<footer>Promptiful · Panel de administración</footer>
</body>
</html>
