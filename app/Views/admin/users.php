<?php
/**
 * Vista de usuarios registrados para el superadmin (/admin/users).
 *
 * @var list<array<string,mixed>> $users
 * @var int    $currentUserId
 * @var string $userEmail
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var string $methodologyUrl
 * @var string $profileUrl
 * @var int    $recentRegCount
 * @var string $logoutUrl
 * @var string $csrf
 * @var string $csrfHeader
 * @var string $saveUserUrl
 * @var string $toggleUserUrl
 */
$totalUsers     = count($users);
$totalAdmins    = count(array_filter($users, static fn (array $u): bool => ($u['role'] ?? 'user') === 'superadmin'));
$totalBlocked   = count(array_filter($users, static fn (array $u): bool => (int) ($u['is_active'] ?? 1) !== 1));
$recentRegCount = $recentRegCount ?? 0;
$jsonFlags      = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - Usuarios registrados</title>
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
  .top-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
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

  main {
    width: 100%; max-width: 1080px; margin: 32px auto; padding: 0 24px; flex: 1;
  }
  h1 { margin: 0 0 6px; font-size: 26px; font-weight: 500; }
  .sub { margin: 0 0 24px; color: var(--muted); font-size: 15px; }

  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
  .stat-card {
    background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 16px 20px;
  }
  .stat-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px; }
  .stat-label { font-size: 13px; color: var(--muted); }
  .stat-value { font-size: 28px; font-weight: 600; font-family: Outfit, sans-serif; }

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
  .table-head-bar {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 12px 16px; border-bottom: 1px solid var(--line); background: var(--surface);
  }
  .table-head-bar h2 { margin: 0; font-size: 15px; font-weight: 500; }

  .toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; }
  .search-input {
    width: min(320px, 100%); padding: 9px 14px; border-radius: 999px;
    border: 1px solid var(--line); background: var(--surface); color: var(--text);
    font: 14px Roboto, Arial, sans-serif;
  }
  .search-input:focus { outline: none; border-color: var(--blue); }

  .table-wrap {
    background: var(--surface); border: 1px solid var(--line); border-radius: 14px; overflow-x: auto;
  }
  table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
  th, td { padding: 12px 16px; border-bottom: 1px solid var(--line); }
  th { font-weight: 500; color: var(--muted); font-size: 12.5px; text-transform: uppercase; letter-spacing: .4px; background: var(--chip); }
  tr:last-child td { border-bottom: 0; }
  tr:hover td { background: color-mix(in srgb, var(--blue) 4%, transparent); }

  .role-badge {
    display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 500;
  }
  .role-badge.superadmin {
    background: color-mix(in srgb, var(--blue) 15%, transparent);
    color: var(--blue); border: 1px solid color-mix(in srgb, var(--blue) 40%, transparent);
  }
  .role-badge.user {
    background: var(--chip); color: var(--muted); border: 1px solid var(--line);
  }
  .status-badge {
    display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 500;
  }
  .status-badge.active {
    background: color-mix(in srgb, var(--green) 14%, transparent);
    color: var(--green); border: 1px solid color-mix(in srgb, var(--green) 40%, transparent);
  }
  .status-badge.blocked {
    background: color-mix(in srgb, var(--red) 14%, transparent);
    color: var(--red); border: 1px solid color-mix(in srgb, var(--red) 40%, transparent);
  }
  tr.is-blocked td { opacity: .65; }
  .row-actions { display: flex; flex-wrap: wrap; gap: 6px; }
  .mini-btn {
    padding: 5px 10px; border-radius: 7px; border: 1px solid var(--line); background: var(--chip);
    color: var(--text); font: 500 12px Roboto, Arial, sans-serif; cursor: pointer;
  }
  .mini-btn:hover { border-color: var(--blue); color: var(--blue); }
  .mini-btn.danger:hover { border-color: var(--red); color: var(--red); }
  .mini-btn:disabled { opacity: .38; cursor: not-allowed; }
  .mini-btn:disabled:hover { border-color: var(--line); color: var(--text); }

  dialog.user-dlg {
    border: 0; padding: 0; border-radius: 16px; width: min(460px, calc(100% - 24px));
    background: var(--surface); color: var(--text); box-shadow: 0 16px 48px rgba(0,0,0,.45);
  }
  dialog.user-dlg::backdrop { background: rgba(32,33,36,.6); backdrop-filter: blur(2px); }
  .dlg-box { padding: 22px 24px; }
  .dlg-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
  .dlg-head h2 { margin: 0; font-size: 20px; font-weight: 500; }
  .dlg-close { width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--line); background: var(--chip); color: var(--muted); font-size: 18px; cursor: pointer; }
  .form-stack { display: flex; flex-direction: column; gap: 12px; }
  .form-field { display: flex; flex-direction: column; gap: 5px; }
  .form-field label { font-size: 12.5px; font-weight: 500; color: var(--muted); }
  .form-field input, .form-field select {
    width: 100%; padding: 9px 11px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--bg); color: var(--text); font: 14px Roboto, Arial, sans-serif;
  }
  .dlg-error { margin: 12px 0 0; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: var(--red); background: color-mix(in srgb, var(--red) 12%, transparent); }
  .dlg-error[hidden] { display: none; }
  .dlg-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
  .btn-link { cursor: pointer; border: 0; font-family: inherit; }
  .empty-msg { padding: 28px; text-align: center; color: var(--muted); }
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
    'logoutUrl'      => $logoutUrl,
    'activePage'     => 'users',
    'badgeTitle'     => 'Registros en las últimas 24h',
]) ?>

<main>
  <h1>Usuarios registrados</h1>
  <p class="sub">Crea cuentas (estándar o superadmin), edita roles y bloquea o desbloquea accesos.</p>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Total de usuarios</div>
        <button type="button" class="info-btn" data-info-target="info-u-total" aria-label="Ver explicación" aria-expanded="false">i</button>
      </div>
      <div class="stat-value"><?= $totalUsers ?></div>
      <div class="info-box" id="info-u-total" hidden>Número total de cuentas registradas en la base de datos (activas y bloqueadas, incluyendo superadmins).</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Superadmins</div>
        <button type="button" class="info-btn" data-info-target="info-u-admin" aria-label="Ver explicación" aria-expanded="false">i</button>
      </div>
      <div class="stat-value"><?= $totalAdmins ?></div>
      <div class="info-box" id="info-u-admin" hidden>Cuentas con acceso completo al panel de administración (usuarios, analítica, metodología y configuración), sin bloqueo por cuota.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Usuarios estándar</div>
        <button type="button" class="info-btn" data-info-target="info-u-std" aria-label="Ver explicación" aria-expanded="false">i</button>
      </div>
      <div class="stat-value"><?= $totalUsers - $totalAdmins ?></div>
      <div class="info-box" id="info-u-std" hidden>Cuentas con rol <code>user</code>: acceden al generador en <code>/admin</code>, a su historial compartido y a su perfil en <code>/admin/profile</code>.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head">
        <div class="stat-label">Bloqueados</div>
        <button type="button" class="info-btn" data-info-target="info-u-blk" aria-label="Ver explicación" aria-expanded="false">i</button>
      </div>
      <div class="stat-value"><?= $totalBlocked ?></div>
      <div class="info-box" id="info-u-blk" hidden>Cuentas desactivadas (<code>is_active = 0</code>). No pueden iniciar sesión y sus sesiones activas quedan cerradas automáticamente.</div>
    </div>
  </div>

  <div class="toolbar">
    <input type="search" id="userSearch" class="search-input" placeholder="Buscar por correo o rol..." aria-label="Buscar usuarios">
    <button type="button" class="btn-link" id="btnNewUser">+ Nuevo usuario</button>
  </div>

  <div class="table-wrap">
    <div class="table-head-bar">
      <h2>Listado de cuentas</h2>
      <button type="button" class="info-btn" data-info-target="info-u-tbl" aria-label="Ver explicación" aria-expanded="false">i</button>
    </div>
    <div class="info-box" id="info-u-tbl" hidden style="margin: 10px 16px;">Desde aquí puedes crear cuentas nuevas (<code>user</code> o <code>superadmin</code>), editar su correo, rol o contraseña, y bloquear/desbloquear accesos. Por seguridad, no puedes bloquearte ni quitarte el rol de superadmin a ti mismo.</div>
    <?php if ($users === []): ?>
      <p class="empty-msg">Todavía no hay usuarios registrados.</p>
    <?php else: ?>
      <table id="usersTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Correo electrónico</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Fecha de registro</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <?php
              $uid      = (int) $u['id'];
              $role     = ($u['role'] ?? 'user') === 'superadmin' ? 'superadmin' : 'user';
              $isActive = (int) ($u['is_active'] ?? 1) === 1;
              $isSelf   = $uid === (int) $currentUserId;
            ?>
            <tr class="<?= $isActive ? '' : 'is-blocked' ?>" data-search="<?= esc(mb_strtolower(($u['email'] ?? '') . ' ' . $role . ' ' . ($isActive ? 'activa' : 'bloqueada')), 'attr') ?>">
              <td><?= $uid ?></td>
              <td><?= esc((string) ($u['email'] ?? '')) ?><?= $isSelf ? ' <small style="color:var(--muted)">(tú)</small>' : '' ?></td>
              <td>
                <span class="role-badge <?= $role ?>">
                  <?= $role === 'superadmin' ? 'Superadmin' : 'Usuario' ?>
                </span>
              </td>
              <td>
                <span class="status-badge <?= $isActive ? 'active' : 'blocked' ?>">
                  <?= $isActive ? 'Activa' : 'Bloqueada' ?>
                </span>
              </td>
              <td><?= esc((string) ($u['created_at'] ?? '—')) ?></td>
              <td>
                <div class="row-actions">
                  <button
                    type="button"
                    class="mini-btn"
                    data-act="edit"
                    data-id="<?= $uid ?>"
                    data-email="<?= esc((string) ($u['email'] ?? ''), 'attr') ?>"
                    data-role="<?= $role ?>"
                    data-self="<?= $isSelf ? '1' : '0' ?>"
                  >Editar</button>
                  <button
                    type="button"
                    class="mini-btn<?= $isActive ? ' danger' : '' ?>"
                    data-act="toggle"
                    data-id="<?= $uid ?>"
                    <?= $isSelf ? 'disabled title="No puedes bloquear tu propia cuenta"' : '' ?>
                  ><?= $isActive ? 'Bloquear' : 'Desbloquear' ?></button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</main>

<dialog class="user-dlg" id="userDialog" aria-labelledby="dlgUserTitle">
  <form class="dlg-box" id="userForm">
    <div class="dlg-head">
      <h2 id="dlgUserTitle">Nuevo usuario</h2>
      <button type="button" class="dlg-close" id="dlgUserClose" aria-label="Cerrar">×</button>
    </div>
    <input type="hidden" name="id" id="fUserId" value="">
    <div class="form-stack">
      <div class="form-field">
        <label for="fUserEmail">Correo electrónico</label>
        <input id="fUserEmail" name="email" type="email" required autocomplete="off" placeholder="usuario@ejemplo.com">
      </div>
      <div class="form-field">
        <label for="fUserRole">Rol</label>
        <select id="fUserRole" name="role">
          <option value="user">Usuario registrado (estándar)</option>
          <option value="superadmin">Superadmin</option>
        </select>
      </div>
      <div class="form-field">
        <label for="fUserPass" id="fUserPassLabel">Contraseña (mín. 8 caracteres)</label>
        <input id="fUserPass" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="••••••••">
      </div>
    </div>
    <p class="dlg-error" id="dlgUserError" hidden></p>
    <div class="dlg-actions">
      <button type="button" class="btn-ghost" id="dlgUserCancel">Cancelar</button>
      <button type="submit" class="btn-link" id="dlgUserSave">Guardar</button>
    </div>
  </form>
</dialog>

<footer>Promptiful · Panel de administración</footer>

<script>
  (function () {
    const CSRF = { token: <?= json_encode($csrf, $jsonFlags) ?>, header: <?= json_encode($csrfHeader, $jsonFlags) ?> };
    const API = {
      save: <?= json_encode($saveUserUrl, $jsonFlags) ?>,
      toggle: <?= json_encode($toggleUserUrl, $jsonFlags) ?>,
    };

    const input = document.getElementById('userSearch');
    const rows = document.querySelectorAll('#usersTable tbody tr');
    if (input && rows.length) {
      input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        rows.forEach(tr => {
          tr.hidden = q !== '' && !(tr.dataset.search || '').includes(q);
        });
      });
    }

    const dlg = document.getElementById('userDialog');
    const form = document.getElementById('userForm');
    const title = document.getElementById('dlgUserTitle');
    const fId = document.getElementById('fUserId');
    const fEmail = document.getElementById('fUserEmail');
    const fRole = document.getElementById('fUserRole');
    const fPass = document.getElementById('fUserPass');
    const fPassLabel = document.getElementById('fUserPassLabel');
    const err = document.getElementById('dlgUserError');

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

    function openUserModal(data = null) {
      err.hidden = true;
      form.reset();
      if (data) {
        title.textContent = 'Editar usuario';
        fId.value = data.id;
        fEmail.value = data.email;
        fRole.value = data.role;
        fRole.disabled = data.isSelf;
        fPass.required = false;
        fPassLabel.textContent = 'Nueva contraseña (opcional, mín. 8 caracteres)';
      } else {
        title.textContent = 'Nuevo usuario';
        fId.value = '';
        fRole.value = 'user';
        fRole.disabled = false;
        fPass.required = true;
        fPassLabel.textContent = 'Contraseña (mín. 8 caracteres)';
      }
      dlg.showModal();
      fEmail.focus();
    }

    document.getElementById('btnNewUser').addEventListener('click', () => openUserModal(null));
    document.getElementById('dlgUserClose').addEventListener('click', () => dlg.close());
    document.getElementById('dlgUserCancel').addEventListener('click', () => dlg.close());

    document.querySelectorAll('[data-act="edit"]').forEach(btn => {
      btn.addEventListener('click', () => openUserModal({
        id: btn.dataset.id,
        email: btn.dataset.email || '',
        role: btn.dataset.role || 'user',
        isSelf: btn.dataset.self === '1',
      }));
    });

    document.querySelectorAll('[data-act="toggle"]').forEach(btn => {
      btn.addEventListener('click', async () => {
        try {
          await postJson(API.toggle, { id: Number(btn.dataset.id) });
          location.reload();
        } catch (e) {
          alert(e.message || 'No se pudo cambiar el estado del usuario.');
        }
      });
    });

    form.addEventListener('submit', async e => {
      e.preventDefault();
      err.hidden = true;
      const payload = {
        id: fId.value ? Number(fId.value) : null,
        email: fEmail.value.trim(),
        role: fRole.value,
        password: fPass.value,
      };
      try {
        await postJson(API.save, payload);
        location.reload();
      } catch (e2) {
        err.textContent = e2.message || 'No se pudo guardar el usuario.';
        err.hidden = false;
      }
    });
  })();
</script>
</body>
</html>
