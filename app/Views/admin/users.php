<?php
/**
 * Vista de usuarios registrados para el superadmin (/admin/users).
 *
 * @var list<array<string,mixed>> $users
 * @var string $userEmail
 * @var string $adminUrl
 * @var string $analyticsUrl
 * @var int    $recentRegCount
 * @var string $logoutUrl
 */
$totalUsers     = count($users);
$totalAdmins    = count(array_filter($users, static fn (array $u): bool => ($u['role'] ?? 'user') === 'superadmin'));
$recentRegCount = $recentRegCount ?? 0;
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
    width: 100%; max-width: 960px; margin: 32px auto; padding: 0 20px; flex: 1;
  }
  h1 { margin: 0 0 6px; font-size: 26px; font-weight: 500; }
  .sub { margin: 0 0 24px; color: var(--muted); font-size: 15px; }

  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
  .stat-card {
    background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 16px 20px;
  }
  .stat-label { font-size: 13px; color: var(--muted); margin-bottom: 6px; }
  .stat-value { font-size: 28px; font-weight: 600; font-family: Outfit, sans-serif; }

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
  .empty-msg { padding: 28px; text-align: center; color: var(--muted); }
  footer {
    width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted);
    text-align: center; background: var(--chip); border-top: 1px solid var(--line);
  }
</style>
</head>
<body>

<header class="topbar">
  <a class="brand-mini" href="<?= esc($adminUrl, 'attr') ?>" aria-label="Promptiful"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></a>
  <div class="top-actions">
    <a href="<?= esc($adminUrl, 'attr') ?>" class="btn-ghost">Abrir generador</a>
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
  <h1>Usuarios registrados</h1>
  <p class="sub">Listado de cuentas registradas en Promptiful.</p>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-label">Total de usuarios</div>
      <div class="stat-value"><?= $totalUsers ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Superadmins</div>
      <div class="stat-value"><?= $totalAdmins ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Usuarios estándar</div>
      <div class="stat-value"><?= $totalUsers - $totalAdmins ?></div>
    </div>
  </div>

  <div class="toolbar">
    <input type="search" id="userSearch" class="search-input" placeholder="Buscar por correo o rol..." aria-label="Buscar usuarios">
  </div>

  <div class="table-wrap">
    <?php if ($users === []): ?>
      <p class="empty-msg">Todavía no hay usuarios registrados.</p>
    <?php else: ?>
      <table id="usersTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Correo electrónico</th>
            <th>Rol</th>
            <th>Fecha de registro</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <?php $role = ($u['role'] ?? 'user') === 'superadmin' ? 'superadmin' : 'user'; ?>
            <tr data-search="<?= esc(mb_strtolower(($u['email'] ?? '') . ' ' . $role), 'attr') ?>">
              <td><?= (int) $u['id'] ?></td>
              <td><?= esc((string) ($u['email'] ?? '')) ?></td>
              <td>
                <span class="role-badge <?= $role ?>">
                  <?= $role === 'superadmin' ? 'Superadmin' : 'Usuario' ?>
                </span>
              </td>
              <td><?= esc((string) ($u['created_at'] ?? '—')) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</main>

<footer>Promptiful · Panel de administración</footer>

<script>
  (function () {
    const input = document.getElementById('userSearch');
    const rows = document.querySelectorAll('#usersTable tbody tr');
    if (!input || !rows.length) return;
    input.addEventListener('input', () => {
      const q = input.value.trim().toLowerCase();
      rows.forEach(tr => {
        tr.hidden = q !== '' && !(tr.dataset.search || '').includes(q);
      });
    });
  })();
</script>
</body>
</html>
