<?php
/**
 * Panel de configuración centralizada para superadmin (/admin/settings).
 *
 * @var array<string, int|string> $config
 * @var array<string, array{value:string,updated_at:?string,updated_by:?int,updated_by_email:?string}> $meta
 * @var array<string, string> $periods
 * @var string $userEmail
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var string $methodologyUrl
 * @var string $settingsUrl
 * @var string $profileUrl
 * @var int    $recentRegCount
 * @var string $logoutUrl
 * @var string $csrf
 * @var string $csrfHeader
 * @var string $saveUrl
 */
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - Configuración del sistema</title>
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
  .topbar {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 12px 24px; border-bottom: 1px solid var(--line); background: var(--surface);
  }
  .brand-mini {
    font-family: Outfit, sans-serif; font-weight: 600; font-size: 22px; text-decoration: none;
    display: inline-flex; letter-spacing: -.5px;
  }
  .brand-mini span:nth-child(4n+1) { color: var(--blue); }
  .brand-mini span:nth-child(4n+2) { color: var(--red); }
  .brand-mini span:nth-child(4n+3) { color: var(--yellow); }
  .brand-mini span:nth-child(4n+4) { color: var(--green); }
  .top-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  .btn-link {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px;
    background: var(--blue); color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; border: 0; cursor: pointer;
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

  main { width: 100%; max-width: 1080px; margin: 32px auto; padding: 0 24px; flex: 1; }
  h1 { margin: 0 0 6px; font-size: 26px; font-weight: 500; }
  .sub { margin: 0 0 24px; color: var(--muted); font-size: 15px; }

  .card {
    background: var(--surface); border: 1px solid var(--line); border-radius: 14px;
    padding: 24px; margin-bottom: 20px;
  }
  .card h2 { margin: 0 0 6px; font-size: 19px; font-weight: 500; }
  .card .lead { margin: 0 0 20px; color: var(--muted); font-size: 14px; line-height: 1.5; }

  .settings-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
  .setting-row {
    padding: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--chip);
    display: grid; grid-template-columns: 1fr 220px; gap: 16px; align-items: start;
  }
  .setting-info label { display: block; font-size: 15px; font-weight: 500; margin-bottom: 4px; }
  .setting-info p { margin: 0 0 6px; font-size: 13px; color: var(--muted); line-height: 1.45; }
  .setting-meta { font-size: 11.5px; color: var(--muted); }
  .setting-control input, .setting-control select {
    width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--bg); color: var(--text); font: 14px Roboto, Arial, sans-serif;
  }

  .msg { margin: 14px 0 0; padding: 10px 12px; border-radius: 8px; font-size: 13.5px; }
  .msg.error { color: var(--red); background: color-mix(in srgb, var(--red) 12%, transparent); }
  .msg.ok { color: var(--green); background: color-mix(in srgb, var(--green) 12%, transparent); }
  .msg[hidden] { display: none; }
  .actions-row { display: flex; justify-content: flex-end; margin-top: 18px; }

  footer {
    width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted);
    text-align: center; background: var(--chip); border-top: 1px solid var(--line);
  }
  @media (max-width: 680px) {
    .setting-row { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<?= view('partials/admin_topbar', [
    'adminUrl'       => $adminUrl,
    'usersUrl'       => $usersUrl,
    'analyticsUrl'   => $analyticsUrl,
    'methodologyUrl' => $methodologyUrl,
    'settingsUrl'    => $settingsUrl,
    'profileUrl'     => $profileUrl,
    'recentRegCount' => $recentRegCount,
    'userEmail'      => $userEmail,
    'logoutUrl'      => $logoutUrl,
    'activePage'     => 'settings',
    'badgeTitle'     => 'Registros en las últimas 24h',
]) ?>

<main>
  <h1>Configuración del sistema</h1>
  <p class="sub">Ajustes persistentes en base de datos aplicados inmediatamente sin reiniciar ni redesplegar.</p>

  <section class="card">
    <h2>Límites de uso y generaciones</h2>
    <p class="lead">
      Define cuántas generaciones finales puede realizar cada tipo de usuario.
      En los límites numéricos de generaciones, el valor <strong>0 significa 0 permitidas (acceso bloqueado)</strong>, nunca acceso ilimitado.
    </p>

    <form id="settingsForm">
      <div class="settings-grid">
        <?php
          $fields = [
              'visitor_max_generations' => [
                  'title' => 'Máximo de generaciones gratuitas por visitante',
                  'desc'  => 'Número máximo de prompts finales gratuitos por navegador (cookie pf_vid) dentro de la ventana de visitantes. 0 = visitantes bloqueados.',
                  'type'  => 'number',
                  'min'   => 0,
              ],
              'visitor_window_days' => [
                  'title' => 'Duración de la ventana gratuita de visitantes (días)',
                  'desc'  => 'Días hacia atrás que se contabilizan para los límites de visitante y de IP. Mínimo 1 día.',
                  'type'  => 'number',
                  'min'   => 1,
              ],
              'ip_max_generations' => [
                  'title' => 'Máximo de generaciones gratuitas por IP',
                  'desc'  => 'Tope adicional por dirección IP (hash) dentro de la ventana de visitantes para frenar abusos. 0 = bloqueado.',
                  'type'  => 'number',
                  'min'   => 0,
              ],
              'user_max_generations' => [
                  'title' => 'Máximo de generaciones por usuario registrado',
                  'desc'  => 'Límite compartido entre dispositivos y navegadores para cada usuario registrado durante el período activo (los superadmin no quedan bloqueados). 0 = 0 permitidas.',
                  'type'  => 'number',
                  'min'   => 0,
              ],
              'user_quota_period' => [
                  'title' => 'Período de consumo del usuario registrado',
                  'desc'  => 'Intervalo de renovación automática del contador de usuarios registrados (por defecto, mes natural).',
                  'type'  => 'select',
              ],
              'visitor_history_max' => [
                  'title' => 'Máximo de historial para visitantes',
                  'desc'  => 'Número máximo de prompts no favoritos guardados por navegador anónimo. 0 = historial desactivado.',
                  'type'  => 'number',
                  'min'   => 0,
              ],
              'user_history_max' => [
                  'title' => 'Máximo de historial para usuarios registrados',
                  'desc'  => 'Número máximo de prompts no favoritos guardados en la cuenta del usuario registrado (compartido entre dispositivos). 0 = historial desactivado.',
                  'type'  => 'number',
                  'min'   => 0,
              ],
              'deepseek_max_tokens' => [
                  'title' => 'Tokens máximos de respuesta de la IA',
                  'desc'  => 'Límite de tokens de salida por llamada a DeepSeek (entre 1000 y 8192). Valores altos evitan cortes JSON en prompts largos como Proyecto/App.',
                  'type'  => 'number',
                  'min'   => 1000,
                  'max'   => 8192,
              ],
          ];
        ?>

        <?php foreach ($fields as $key => $f): ?>
          <?php
            $m          = $meta[$key] ?? ['value' => (string) ($config[$key] ?? ''), 'updated_at' => null, 'updated_by_email' => null];
            $updatedStr = $m['updated_at']
                ? ('Último cambio: ' . $m['updated_at'] . ($m['updated_by_email'] ? ' por ' . $m['updated_by_email'] : ' (inicialización)'))
                : 'Valor inicial del sistema';
          ?>
          <div class="setting-row">
            <div class="setting-info">
              <label for="s_<?= esc($key, 'attr') ?>"><?= esc($f['title']) ?></label>
              <p><?= esc($f['desc']) ?></p>
              <div class="setting-meta" data-meta-for="<?= esc($key, 'attr') ?>">
                Vigente: <strong><?= esc((string) ($config[$key] ?? '')) ?></strong> · <?= esc($updatedStr) ?>
              </div>
            </div>
            <div class="setting-control">
              <?php if ($f['type'] === 'select'): ?>
                <select id="s_<?= esc($key, 'attr') ?>" name="<?= esc($key, 'attr') ?>">
                  <?php foreach ($periods as $pKey => $pLabel): ?>
                    <option value="<?= esc($pKey, 'attr') ?>"<?= (string) ($config[$key] ?? '') === $pKey ? ' selected' : '' ?>>
                      <?= esc($pLabel) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              <?php else: ?>
                <input
                  id="s_<?= esc($key, 'attr') ?>"
                  name="<?= esc($key, 'attr') ?>"
                  type="number"
                  step="1"
                  min="<?= (int) $f['min'] ?>"
                  <?= isset($f['max']) ? 'max="' . (int) $f['max'] . '"' : '' ?>
                  required
                  value="<?= esc((string) ($config[$key] ?? ''), 'attr') ?>"
                >
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <p class="msg" id="settingsMsg" hidden></p>
      <div class="actions-row">
        <button type="submit" class="btn-link" id="btnSaveSettings">Guardar configuración</button>
      </div>
    </form>
  </section>
</main>

<footer>Promptiful · Panel de configuración (Superadmin)</footer>

<script>
  (function () {
    const CSRF = { token: <?= json_encode($csrf, $jsonFlags) ?>, header: <?= json_encode($csrfHeader, $jsonFlags) ?> };
    const SAVE_URL = <?= json_encode($saveUrl, $jsonFlags) ?>;
    const form = document.getElementById('settingsForm');
    const msg = document.getElementById('settingsMsg');

    form.addEventListener('submit', async e => {
      e.preventDefault();
      msg.hidden = true;

      const payload = {
        visitor_max_generations: Number(document.getElementById('s_visitor_max_generations').value),
        visitor_window_days: Number(document.getElementById('s_visitor_window_days').value),
        ip_max_generations: Number(document.getElementById('s_ip_max_generations').value),
        user_max_generations: Number(document.getElementById('s_user_max_generations').value),
        user_quota_period: document.getElementById('s_user_quota_period').value,
        visitor_history_max: Number(document.getElementById('s_visitor_history_max').value),
        user_history_max: Number(document.getElementById('s_user_history_max').value),
      };

      try {
        const res = await fetch(SAVE_URL, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            [CSRF.header]: CSRF.token,
          },
          body: JSON.stringify(payload),
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.ok) {
          throw new Error(json.error || 'No se pudo guardar la configuración.');
        }

        if (json.meta) {
          Object.entries(json.meta).forEach(([k, m]) => {
            const el = document.querySelector(`[data-meta-for="${k}"]`);
            if (!el) return;
            const who = m.updated_by_email ? ` por ${m.updated_by_email}` : '';
            const when = m.updated_at ? `Último cambio: ${m.updated_at}${who}` : 'Valor inicial';
            el.innerHTML = `Vigente: <strong>${String(m.value)}</strong> · ${when}`;
          });
        }

        msg.className = 'msg ok';
        msg.textContent = 'Configuración guardada y aplicada correctamente.';
        msg.hidden = false;
      } catch (err) {
        msg.className = 'msg error';
        msg.textContent = err.message || 'No se pudo guardar la configuración.';
        msg.hidden = false;
      }
    });
  })();
</script>
</body>
</html>
