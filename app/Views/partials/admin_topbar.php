<?php
/**
 * Barra superior compartida y drawer móvil/tablet derecho para /admin/users y /admin/analytics.
 *
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var int    $recentRegCount
 * @var string $userEmail
 * @var string $logoutUrl
 * @var bool   $showUsersLink
 * @var string $badgeTitle
 */
$recentRegCount = (int) ($recentRegCount ?? 0);
$userRole       = (string) ($userRole ?? 'superadmin');
$usersUrl       = $usersUrl ?? site_url('admin/users');
$methodologyUrl = $methodologyUrl ?? site_url('admin/methodology');
$settingsUrl    = $settingsUrl ?? site_url('admin/settings');
$profileUrl     = $profileUrl ?? site_url('admin/profile');
$activePage     = $activePage ?? '';
$badgeTitle     = $badgeTitle ?? 'Registros en las últimas 24h';
?>
<style>
  .admin-nav-toggle {
    display: none; position: relative; align-items: center; justify-content: center;
    width: 40px; height: 40px; padding: 0; border-radius: 10px; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); cursor: pointer; flex: none;
  }
  .admin-nav-toggle:hover { background: var(--chip); }
  .admin-nav-toggle svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
  .admin-nav-dot {
    position: absolute; top: -5px; right: -5px; min-width: 18px; height: 18px; padding: 0 5px;
    border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600;
    display: inline-grid; place-items: center;
  }
  .admin-nav-scrim {
    position: fixed; inset: 0; z-index: 60; background: rgba(32,33,36,.5);
    opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .22s ease, visibility .22s ease;
  }
  .admin-nav-scrim.open { opacity: 1; visibility: visible; pointer-events: auto; }
  .admin-drawer {
    position: fixed; top: 0; right: 0; bottom: 0; z-index: 70; width: min(300px, 85vw);
    background: var(--bg); border-left: 1px solid var(--line); box-shadow: 0 0 24px rgba(0,0,0,.35);
    display: flex; flex-direction: column; padding: 14px 16px 20px;
    transform: translateX(100%); visibility: hidden; pointer-events: none;
    transition: transform .22s ease, visibility .22s ease;
  }
  .admin-drawer.open { transform: translateX(0); visibility: visible; pointer-events: auto; }
  .admin-drawer-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding-bottom: 12px; margin-bottom: 10px; border-bottom: 1px solid var(--line);
  }
  .admin-drawer-close {
    width: 36px; height: 36px; padding: 0; border-radius: 10px; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); font-size: 20px; line-height: 1;
    cursor: pointer; display: grid; place-items: center; flex: none;
  }
  .admin-drawer-close:hover { background: var(--chip); }
  .admin-drawer-user {
    font-size: 13px; color: var(--muted); padding: 6px 10px 12px; margin-bottom: 6px;
    border-bottom: 1px solid var(--line); word-break: break-word;
  }
  .admin-drawer-links { display: flex; flex-direction: column; gap: 8px; overflow-y: auto; }
  .admin-drawer-links a {
    display: flex; align-items: center; justify-content: space-between; padding: 10px 12px;
    border-radius: 10px; text-decoration: none; font-size: 15px; font-weight: 500;
    color: var(--text); border: 1px solid var(--line); background: var(--surface);
  }
  .admin-drawer-links a:hover { border-color: var(--blue); background: var(--chip); }
  .admin-drawer-links a.primary { background: var(--blue); border-color: var(--blue); color: #fff; }
  .admin-drawer-links a.logout { color: var(--red); border-color: color-mix(in srgb, var(--red) 35%, var(--line)); margin-top: 6px; }
  body.admin-nav-open { overflow: hidden; }
  @media (max-width: 900px) {
    header.topbar .top-actions { display: none; }
    .admin-nav-toggle { display: inline-flex; }
  }
  .pf-tooltip {
    position: fixed; z-index: 90; max-width: min(320px, calc(100vw - 24px));
    padding: 10px 13px; border-radius: 10px;
    background: var(--surface); color: var(--text);
    border: 1px solid var(--line); border-left: 3px solid var(--blue);
    box-shadow: 0 10px 28px rgba(0,0,0,.22);
    font-size: 12.5px; line-height: 1.5; pointer-events: auto;
  }
  .pf-tooltip[hidden] { display: none; }
  .pf-tooltip code {
    padding: 1px 5px; border-radius: 4px; background: var(--chip);
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 11.5px;
  }
</style>

<header class="topbar">
  <a class="brand-mini" href="<?= esc($adminUrl, 'attr') ?>" aria-label="Promptiful"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></a>
  <div class="top-actions">
    <a href="<?= esc($adminUrl, 'attr') ?>" class="btn-ghost">Abrir generador</a>
    <?php if ($userRole === 'superadmin'): ?>
      <a href="<?= esc($usersUrl, 'attr') ?>" class="<?= $activePage === 'users' ? 'btn-link' : 'btn-ghost' ?>"<?= $activePage === 'users' ? ' aria-current="page"' : '' ?>>Usuarios</a>
      <a href="<?= esc($analyticsUrl, 'attr') ?>" class="<?= $activePage === 'analytics' ? 'btn-link' : 'btn-ghost' ?>"<?= $activePage === 'analytics' ? ' aria-current="page"' : '' ?>>
        Analítica
        <?php if ($recentRegCount > 0): ?>
          <span class="nav-badge" title="<?= esc($badgeTitle, 'attr') ?>"><?= $recentRegCount ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= esc($methodologyUrl, 'attr') ?>" class="<?= $activePage === 'methodology' ? 'btn-link' : 'btn-ghost' ?>"<?= $activePage === 'methodology' ? ' aria-current="page"' : '' ?>>Metodología</a>
      <a href="<?= esc($settingsUrl, 'attr') ?>" class="<?= $activePage === 'settings' ? 'btn-link' : 'btn-ghost' ?>"<?= $activePage === 'settings' ? ' aria-current="page"' : '' ?>>Configuración</a>
    <?php endif; ?>
    <a href="<?= esc($profileUrl, 'attr') ?>" class="<?= $activePage === 'profile' ? 'btn-link' : 'btn-ghost' ?>"<?= $activePage === 'profile' ? ' aria-current="page"' : '' ?>>Mi perfil</a>
    <span class="user-email"><?= esc($userEmail) ?></span>
    <a href="<?= esc($logoutUrl, 'attr') ?>" class="logout-link">Cerrar sesión</a>
  </div>
  <button type="button" class="admin-nav-toggle" id="adminNavToggle" aria-expanded="false" aria-controls="adminDrawer" aria-label="Abrir menú">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    <?php if ($userRole === 'superadmin' && $recentRegCount > 0): ?>
      <span class="admin-nav-dot" aria-hidden="true"><?= $recentRegCount ?></span>
    <?php endif; ?>
  </button>
</header>

<div class="admin-nav-scrim" id="adminNavScrim" aria-hidden="true"></div>
<nav class="admin-drawer" id="adminDrawer" aria-label="Menú de administración" aria-hidden="true">
  <div class="admin-drawer-head">
    <span class="brand-mini" aria-hidden="true"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></span>
    <button type="button" class="admin-drawer-close" id="adminNavClose" aria-label="Cerrar menú">×</button>
  </div>
  <div class="admin-drawer-user"><?= esc($userEmail) ?></div>
  <div class="admin-drawer-links">
    <a href="<?= esc($adminUrl, 'attr') ?>">Abrir generador</a>
    <?php if ($userRole === 'superadmin'): ?>
      <a href="<?= esc($usersUrl, 'attr') ?>"<?= $activePage === 'users' ? ' class="primary" aria-current="page"' : '' ?>>Usuarios</a>
      <a href="<?= esc($analyticsUrl, 'attr') ?>"<?= $activePage === 'analytics' ? ' class="primary" aria-current="page"' : '' ?>>
        <span>Analítica</span>
        <?php if ($recentRegCount > 0): ?>
          <span class="admin-drawer-badge" style="display:inline-grid;place-items:center;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--green);color:#fff;font-size:11px;font-weight:600;" title="<?= esc($badgeTitle, 'attr') ?>"><?= $recentRegCount ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= esc($methodologyUrl, 'attr') ?>"<?= $activePage === 'methodology' ? ' class="primary" aria-current="page"' : '' ?>>Metodología</a>
      <a href="<?= esc($settingsUrl, 'attr') ?>"<?= $activePage === 'settings' ? ' class="primary" aria-current="page"' : '' ?>>Configuración</a>
    <?php endif; ?>
    <a href="<?= esc($profileUrl, 'attr') ?>"<?= $activePage === 'profile' ? ' class="primary" aria-current="page"' : '' ?>>Mi perfil</a>
    <a href="<?= esc($logoutUrl, 'attr') ?>" class="logout">Cerrar sesión</a>
  </div>
</nav>

<script>
  (function () {
    const toggle = document.getElementById('adminNavToggle');
    const closeBtn = document.getElementById('adminNavClose');
    const drawer = document.getElementById('adminDrawer');
    const scrim = document.getElementById('adminNavScrim');
    if (!toggle || !drawer || !scrim) return;

    function setOpen(open) {
      drawer.classList.toggle('open', open);
      scrim.classList.toggle('open', open);
      document.body.classList.toggle('admin-nav-open', open);
      drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
      if (open && closeBtn) closeBtn.focus();
    }

    toggle.addEventListener('click', () => setOpen(!drawer.classList.contains('open')));
    if (closeBtn) closeBtn.addEventListener('click', () => { setOpen(false); toggle.focus(); });
    scrim.addEventListener('click', () => setOpen(false));
    drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && drawer.classList.contains('open')) {
        setOpen(false);
        toggle.focus();
      }
    });
    window.matchMedia('(min-width: 901px)').addEventListener('change', e => {
      if (e.matches) setOpen(false);
    });
  })();

  (function () {
    const tip = document.createElement('div');
    tip.id = 'pfInfoTooltip';
    tip.className = 'pf-tooltip';
    tip.setAttribute('role', 'tooltip');
    tip.hidden = true;
    document.body.appendChild(tip);

    let activeBtn = null;
    let pinned = false;
    let hideTimer = null;

    function positionTip(btn) {
      const rect = btn.getBoundingClientRect();
      tip.style.left = '0px';
      tip.style.top = '0px';
      const tipRect = tip.getBoundingClientRect();
      const pad = 12;
      let left = rect.left + (rect.width - tipRect.width) / 2;
      left = Math.max(pad, Math.min(left, window.innerWidth - tipRect.width - pad));
      let top = rect.bottom + 8;
      if (top + tipRect.height > window.innerHeight - pad && rect.top - tipRect.height - 8 >= pad) {
        top = rect.top - tipRect.height - 8;
      }
      tip.style.left = Math.round(left) + 'px';
      tip.style.top = Math.round(top) + 'px';
    }

    function showTip(btn, pin = false) {
      clearTimeout(hideTimer);
      const src = btn.dataset.infoTarget ? document.getElementById(btn.dataset.infoTarget) : null;
      const html = src ? src.innerHTML.trim() : (btn.dataset.infoText || '');
      if (!html) return;
      if (activeBtn && activeBtn !== btn) activeBtn.setAttribute('aria-expanded', 'false');
      activeBtn = btn;
      pinned = pin || pinned;
      tip.innerHTML = html;
      tip.hidden = false;
      btn.setAttribute('aria-expanded', 'true');
      positionTip(btn);
    }

    function hideTip(force = false) {
      if (pinned && !force) return;
      clearTimeout(hideTimer);
      if (activeBtn) activeBtn.setAttribute('aria-expanded', 'false');
      activeBtn = null;
      pinned = false;
      tip.hidden = true;
    }

    function scheduleHide() {
      if (pinned) return;
      clearTimeout(hideTimer);
      hideTimer = setTimeout(() => hideTip(false), 120);
    }

    document.addEventListener('mouseover', e => {
      const btn = e.target.closest('.info-btn[data-info-target]');
      if (btn && !pinned) showTip(btn, false);
    });
    document.addEventListener('mouseout', e => {
      const btn = e.target.closest('.info-btn[data-info-target]');
      if (btn && !tip.contains(e.relatedTarget)) scheduleHide();
    });
    tip.addEventListener('mouseenter', () => clearTimeout(hideTimer));
    tip.addEventListener('mouseleave', () => scheduleHide());
    document.addEventListener('focusin', e => {
      const btn = e.target.closest('.info-btn[data-info-target]');
      if (btn) showTip(btn, false);
    });
    document.addEventListener('focusout', e => {
      const btn = e.target.closest('.info-btn[data-info-target]');
      if (btn && !pinned) scheduleHide();
    });
    document.addEventListener('click', e => {
      const btn = e.target.closest('.info-btn[data-info-target]');
      if (btn) {
        e.preventDefault();
        e.stopPropagation();
        if (activeBtn === btn && pinned && !tip.hidden) {
          hideTip(true);
        } else {
          pinned = false;
          showTip(btn, true);
        }
        return;
      }
      if (!tip.contains(e.target)) hideTip(true);
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && !tip.hidden) {
        const prev = activeBtn;
        hideTip(true);
        prev?.focus();
      }
    });
    window.addEventListener('scroll', () => { if (!tip.hidden && activeBtn) positionTip(activeBtn); }, true);
    window.addEventListener('resize', () => { if (!tip.hidden && activeBtn) positionTip(activeBtn); });
  })();
</script>
