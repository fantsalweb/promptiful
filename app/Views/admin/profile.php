<?php
/**
 * Perfil del usuario autenticado (/admin/profile): editar correo/contraseña y eliminar cuenta.
 *
 * @var array<string,mixed> $user
 * @var string $userEmail
 * @var string $userRole
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var string $methodologyUrl
 * @var string $profileUrl
 * @var int    $recentRegCount
 * @var string $logoutUrl
 * @var string $csrf
 * @var string $csrfHeader
 * @var string $saveUrl
 * @var string $deleteUrl
 */
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - Mi perfil</title>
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
    display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px;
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
    padding: 22px 24px; margin-bottom: 20px;
  }
  .card h2 { margin: 0 0 6px; font-size: 18px; font-weight: 500; }
  .card p.hint { margin: 0 0 16px; color: var(--muted); font-size: 13.5px; }
  .card.danger { border-color: color-mix(in srgb, var(--red) 45%, var(--line)); }

  .form-stack { display: flex; flex-direction: column; gap: 14px; }
  .form-field { display: flex; flex-direction: column; gap: 5px; }
  .form-field label { font-size: 13px; font-weight: 500; color: var(--muted); }
  .form-field input {
    width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--bg); color: var(--text); font: 14px Roboto, Arial, sans-serif;
  }
  .msg { margin: 12px 0 0; padding: 9px 12px; border-radius: 8px; font-size: 13px; }
  .msg.error { color: var(--red); background: color-mix(in srgb, var(--red) 12%, transparent); }
  .msg.ok { color: var(--green); background: color-mix(in srgb, var(--green) 12%, transparent); }
  .msg[hidden] { display: none; }

  .btn-danger {
    display: inline-flex; align-items: center; justify-content: center; padding: 8px 16px; border-radius: 8px;
    background: var(--red); color: #fff; border: 0; font: 500 14px Roboto, Arial, sans-serif; cursor: pointer;
  }
  .btn-danger:hover { filter: brightness(.92); }
  .actions-row { display: flex; justify-content: flex-end; margin-top: 6px; }

  footer {
    width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted);
    text-align: center; background: var(--chip); border-top: 1px solid var(--line);
  }
</style>
</head>
<body>

<?= view('partials/admin_topbar', [
    'adminUrl'       => $adminUrl,
    'usersUrl'       => $usersUrl,
    'analyticsUrl'   => $analyticsUrl,
    'methodologyUrl' => $methodologyUrl,
    'profileUrl'     => $profileUrl,
    'recentRegCount' => $recentRegCount,
    'userEmail'      => $userEmail,
    'userRole'       => $userRole,
    'logoutUrl'      => $logoutUrl,
    'activePage'     => 'profile',
    'badgeTitle'     => 'Registros en las últimas 24h',
]) ?>

<main>
  <h1>Mi perfil</h1>
  <p class="sub">Gestiona tu correo electrónico, contraseña y cuenta en Promptiful.</p>

  <section class="card">
    <h2>Datos de la cuenta</h2>
    <p class="hint">Para guardar cambios debes confirmar tu contraseña actual. Rol: <strong><?= $userRole === 'superadmin' ? 'Superadmin' : 'Usuario registrado' ?></strong>.</p>
    <form class="form-stack" id="profileForm">
      <div class="form-field">
        <label for="pEmail">Correo electrónico</label>
        <input id="pEmail" name="email" type="email" required value="<?= esc($userEmail, 'attr') ?>">
      </div>
      <div class="form-field">
        <label for="pNewPass">Nueva contraseña (opcional, mín. 8 caracteres)</label>
        <input id="pNewPass" name="new_password" type="password" autocomplete="new-password" minlength="8" placeholder="Déjalo vacío para mantener la actual">
      </div>
      <div class="form-field">
        <label for="pNewPassConfirm">Confirmar nueva contraseña</label>
        <input id="pNewPassConfirm" name="new_password_confirm" type="password" autocomplete="new-password" minlength="8" placeholder="Repite la nueva contraseña">
      </div>
      <div class="form-field">
        <label for="pCurrentPass">Contraseña actual (obligatoria para guardar)</label>
        <input id="pCurrentPass" name="current_password" type="password" required autocomplete="current-password" placeholder="••••••••">
      </div>
      <p class="msg" id="profileMsg" hidden></p>
      <div class="actions-row">
        <button type="submit" class="btn-link">Guardar cambios</button>
      </div>
    </form>
  </section>

  <section class="card danger">
    <h2>Eliminar cuenta</h2>
    <p class="hint">Esta acción eliminará permanentemente tu cuenta y cerrará tu sesión. No se puede deshacer.</p>
    <form class="form-stack" id="deleteForm">
      <div class="form-field">
        <label for="dCurrentPass">Confirma tu contraseña actual</label>
        <input id="dCurrentPass" name="current_password" type="password" required autocomplete="current-password" placeholder="••••••••">
      </div>
      <p class="msg error" id="deleteMsg" hidden></p>
      <div class="actions-row">
        <button type="submit" class="btn-danger">Eliminar mi cuenta</button>
      </div>
    </form>
  </section>
</main>

<footer>Promptiful · Mi perfil</footer>

<script>
  (function () {
    const CSRF = { token: <?= json_encode($csrf, $jsonFlags) ?>, header: <?= json_encode($csrfHeader, $jsonFlags) ?> };
    const API = {
      save: <?= json_encode($saveUrl, $jsonFlags) ?>,
      del: <?= json_encode($deleteUrl, $jsonFlags) ?>,
    };

    async function postJson(url, payload) {
      const res = await fetch(url, {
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
      if (!res.ok || !json.ok) throw new Error(json.error || 'No se pudo completar la operación.');
      return json;
    }

    const pForm = document.getElementById('profileForm');
    const pMsg = document.getElementById('profileMsg');
    pForm.addEventListener('submit', async e => {
      e.preventDefault();
      pMsg.hidden = true;
      try {
        await postJson(API.save, {
          email: document.getElementById('pEmail').value.trim(),
          new_password: document.getElementById('pNewPass').value,
          new_password_confirm: document.getElementById('pNewPassConfirm').value,
          current_password: document.getElementById('pCurrentPass').value,
        });
        pMsg.className = 'msg ok';
        pMsg.textContent = 'Perfil actualizado correctamente.';
        pMsg.hidden = false;
        document.getElementById('pNewPass').value = '';
        document.getElementById('pNewPassConfirm').value = '';
        document.getElementById('pCurrentPass').value = '';
      } catch (err) {
        pMsg.className = 'msg error';
        pMsg.textContent = err.message || 'No se pudo actualizar el perfil.';
        pMsg.hidden = false;
      }
    });

    const dForm = document.getElementById('deleteForm');
    const dMsg = document.getElementById('deleteMsg');
    dForm.addEventListener('submit', async e => {
      e.preventDefault();
      dMsg.hidden = true;
      if (!confirm('¿Seguro que deseas eliminar tu cuenta permanentemente?')) return;
      try {
        const res = await postJson(API.del, {
          current_password: document.getElementById('dCurrentPass').value,
        });
        location.href = res.redirect || '/';
      } catch (err) {
        dMsg.textContent = err.message || 'No se pudo eliminar la cuenta.';
        dMsg.hidden = false;
      }
    });
  })();
</script>
</body>
</html>
