<?php
/**
 * Vista parcial del componente Promptiful Tool (Web Component nativo).
 *
 * @var string    $appUrl      URL de la herramienta (/app)
 * @var array     $pf          Configuración de la API, cuota y CSRF
 * @var bool|null $showLogo    Mostrar u ocultar el logotipo de Promptiful (por defecto true)
 * @var bool|null $showHistory Mostrar u ocultar el panel/historial lateral (por defecto true)
 * @var bool|null $showTopbar  Mostrar u ocultar la barra superior con modales (por defecto true)
 * @var int|null  $limit       Límite de consultas en esta vista (ej. 5 en landing, null en /app)
 */
$showLogo    = $showLogo ?? true;
$showHistory = $showHistory ?? true;
$showTopbar  = $showTopbar ?? true;
$limit       = $limit ?? null;
$userEmail   = $userEmail ?? ($pf['userEmail'] ?? '');
$userRole    = $userRole ?? ($pf['userRole'] ?? 'user');
$usersUrl       = $pf['usersUrl'] ?? site_url('admin/users');
$dashboardUrl   = $pf['dashboardUrl'] ?? site_url('admin/dashboard');
$analyticsUrl   = $pf['analyticsUrl'] ?? site_url('admin/analytics');
$methodologyUrl = $pf['methodologyUrl'] ?? site_url('admin/methodology');
$cmsUrl         = $pf['cmsUrl'] ?? site_url('admin/cms');
$settingsUrl    = $pf['settingsUrl'] ?? site_url('admin/settings');
$profileUrl     = $pf['profileUrl'] ?? site_url('admin/profile');
$recentReg      = (int) ($pf['recentRegCount'] ?? 0);
$logoutUrl      = $pf['logoutUrl'] ?? site_url('logout');
$toolTexts      = is_array($toolTexts ?? null) ? $toolTexts : [];
$txtPlaceholder = trim((string) ($toolTexts['input_placeholder'] ?? '')) !== '' ? (string) $toolTexts['input_placeholder'] : 'Escribe tu idea, p. ej.: créame un post para mi blog sobre viajes por América';
$txtImprove     = trim((string) ($toolTexts['improve_label'] ?? '')) !== '' ? (string) $toolTexts['improve_label'] : 'Mejorar prompt';
$txtReset       = trim((string) ($toolTexts['reset_label'] ?? '')) !== '' ? (string) $toolTexts['reset_label'] : 'Empezar de nuevo';
$txtHint        = trim((string) ($toolTexts['hint_text'] ?? '')) !== '' ? (string) $toolTexts['hint_text'] : "Escribe lo que quieres pedirle a una IA, tal como se te ocurra.\nPromptiful te hará unas preguntas y lo convertirá en un prompt profesional.";
?>
<script>
  window.PF = <?= json_encode($pf, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
</script>

<style>
  :root {
    --blue: #4285f4;
    --red: #ea4335;
    --yellow: #fbbc05;
    --green: #34a853;
    --text: #202124;
    --muted: #5f6368;
    --line: #dfe1e5;
    --hover-shadow: 0 1px 6px rgba(32,33,36,.28);
    --bg: #fff;
    --surface: #fff;
    --chip: #f8f9fa;
    --rail: 56px;
    --panel: 300px;
  }
  @media (prefers-color-scheme: dark) {
    :root {
      --text: #e8eaed;
      --muted: #9aa0a6;
      --line: #5f6368;
      --bg: #202124;
      --surface: #303134;
      --chip: #303134;
      --hover-shadow: 0 1px 6px rgba(0,0,0,.6);
    }
  }

  body.tool-standalone {
    background: var(--bg);
    color: var(--text);
    font-family: Roboto, Arial, sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    box-sizing: border-box;
  }
  body.tool-standalone.has-history-rail {
    padding-left: var(--rail);
    transition: padding-left .2s ease;
  }
  body.tool-standalone.has-history-rail.side-open {
    padding-left: var(--panel);
  }

  promptiful-tool {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    box-sizing: border-box;
    font-family: Roboto, Arial, sans-serif;
    color: var(--text);
  }
  body.tool-standalone promptiful-tool {
    padding: 84px 20px 60px;
    margin: auto 0;
  }
  body.tool-standalone.has-output promptiful-tool {
    margin-top: 40px;
  }

  /* Logotipo */
  promptiful-tool .brand {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: inherit;
    border-radius: 8px;
    margin-bottom: 24px;
  }
  promptiful-tool .logo {
    font-family: "Product Sans", "Google Sans", Outfit, sans-serif;
    font-weight: 500;
    font-size: clamp(44px, 12vw, 76px);
    letter-spacing: -2px;
    line-height: 1;
    margin: 0 0 6px;
    user-select: none;
  }
  promptiful-tool .logo span:nth-child(5n+1) { color: var(--blue); }
  promptiful-tool .logo span:nth-child(5n+2) { color: var(--red); }
  promptiful-tool .logo span:nth-child(5n+3) { color: var(--yellow); }
  promptiful-tool .logo span:nth-child(5n+4) { color: var(--green); }
  promptiful-tool .logo span:nth-child(5n+5) { color: var(--red); }
  body.has-output promptiful-tool .logo { font-size: 40px; }
  promptiful-tool .tagline { margin: 0; font-size: 14px; color: var(--muted); letter-spacing: .4px; text-align: center; }

  /* Barra superior y modales */
  promptiful-tool .topbar {
    position: fixed; top: 0; left: 0; right: 0; z-index: 25;
    border-bottom: 1px solid var(--line);
    background: color-mix(in srgb, var(--bg) 88%, transparent); backdrop-filter: blur(8px);
    transition: left .2s ease;
  }
  body.tool-standalone.has-history-rail promptiful-tool .topbar { left: var(--rail); }
  body.tool-standalone.has-history-rail.side-open promptiful-tool .topbar { left: var(--panel); }
  promptiful-tool .pf-header-container { width: 100%; max-width: 1080px; margin: 0 auto; padding: 0 24px; box-sizing: border-box; }
  promptiful-tool .pf-header-bar { display: flex; align-items: center; gap: 20px; height: 64px; }
  promptiful-tool .wordmark {
    font-family: "Product Sans", "Google Sans", Outfit, sans-serif;
    font-weight: 500; font-size: 28px; letter-spacing: -1px; line-height: 1; text-decoration: none;
    display: inline-flex; flex: none;
  }
  promptiful-tool .wordmark span:nth-child(5n+1) { color: var(--blue); }
  promptiful-tool .wordmark span:nth-child(5n+2) { color: var(--red); }
  promptiful-tool .wordmark span:nth-child(5n+3) { color: var(--yellow); }
  promptiful-tool .wordmark span:nth-child(5n+4) { color: var(--green); }
  promptiful-tool .wordmark span:nth-child(5n+5) { color: var(--red); }

  promptiful-tool .pf-nav { display: flex; align-items: center; gap: 4px; margin-left: auto; }
  promptiful-tool .pf-nav a,
  promptiful-tool .pf-nav button.nav-link {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 12px; height: auto; border: 0; border-radius: 8px; background: transparent;
    text-decoration: none; font: 400 15px Roboto, Arial, sans-serif; color: var(--muted);
    white-space: nowrap; cursor: pointer; box-shadow: none;
    transition: background .15s, color .15s;
  }
  promptiful-tool .pf-nav a:hover,
  promptiful-tool .pf-nav button.nav-link:hover { background: var(--chip); color: var(--text); border: 0; box-shadow: none; }
  promptiful-tool .pf-nav a[aria-current="page"] { color: var(--text); font-weight: 500; background: var(--chip); }
  promptiful-tool .pf-nav .nav-badge {
    display: inline-grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px;
    border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600;
  }

  promptiful-tool .user-menu { position: relative; flex: none; }
  promptiful-tool .user-menu-btn {
    width: 38px; height: 38px; padding: 0; border-radius: 50%; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); cursor: pointer; box-shadow: none;
    display: inline-flex; align-items: center; justify-content: center;
    transition: background .15s, border-color .15s;
  }
  promptiful-tool .user-menu-btn:hover,
  promptiful-tool .user-menu-btn[aria-expanded="true"] { background: var(--chip); border-color: var(--blue); box-shadow: none; }
  promptiful-tool .user-menu-btn svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  promptiful-tool .user-menu-dropdown {
    position: absolute; top: calc(100% + 8px); right: 0; z-index: 80; text-align: left;
    min-width: 220px; max-width: 280px; padding: 6px; border-radius: 12px;
    background: var(--surface); border: 1px solid var(--line);
    box-shadow: 0 10px 28px rgba(0,0,0,.18);
  }
  promptiful-tool .user-menu-dropdown[hidden] { display: none; }
  promptiful-tool .user-menu-email {
    padding: 8px 12px 10px; margin-bottom: 4px; border-bottom: 1px solid var(--line);
    font-size: 13px; color: var(--muted); word-break: break-all;
  }
  promptiful-tool .user-menu-item {
    display: flex; align-items: center; gap: 8px; width: 100%; padding: 9px 12px; border-radius: 8px;
    text-decoration: none; font-size: 14px; font-weight: 500; color: var(--text); box-sizing: border-box;
  }
  promptiful-tool .user-menu-item:hover { background: var(--chip); }
  promptiful-tool .user-menu-item.logout { color: var(--red); }

  promptiful-tool .admin-nav-toggle {
    display: none; position: relative; align-items: center; justify-content: center;
    width: 40px; height: 40px; padding: 0; border-radius: 10px; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); cursor: pointer; flex: none; box-shadow: none;
  }
  promptiful-tool .admin-nav-toggle:hover { background: var(--chip); border-color: var(--line); box-shadow: none; }
  promptiful-tool .admin-nav-toggle svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
  promptiful-tool .admin-nav-dot {
    position: absolute; top: -5px; right: -5px; min-width: 18px; height: 18px; padding: 0 5px;
    border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600;
    display: inline-grid; place-items: center;
  }
  promptiful-tool .admin-nav-scrim {
    position: fixed; inset: 0; z-index: 60; background: rgba(32,33,36,.5);
    opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .22s ease, visibility .22s ease;
  }
  promptiful-tool .admin-nav-scrim.open { opacity: 1; visibility: visible; pointer-events: auto; }
  promptiful-tool .admin-drawer {
    position: fixed; top: 0; left: 0; bottom: 0; z-index: 70; width: min(300px, 85vw);
    background: var(--bg); border-right: 1px solid var(--line); box-shadow: 0 0 24px rgba(0,0,0,.35);
    display: flex; flex-direction: column; padding: 12px 16px 20px; text-align: left;
    transform: translateX(-100%); visibility: hidden; pointer-events: none;
    transition: transform .22s ease, visibility .22s ease;
  }
  promptiful-tool .admin-drawer.open { transform: translateX(0); visibility: visible; pointer-events: auto; }
  promptiful-tool .admin-drawer-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding-bottom: 12px; margin-bottom: 8px; border-bottom: 1px solid var(--line);
  }
  promptiful-tool .admin-drawer-head .wordmark { font-size: 24px; }
  promptiful-tool .admin-drawer-close {
    width: 36px; height: 36px; padding: 0; border-radius: 10px; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); font-size: 20px; line-height: 1;
    cursor: pointer; display: grid; place-items: center; flex: none; box-shadow: none;
  }
  promptiful-tool .admin-drawer-close:hover { background: var(--chip); border-color: var(--line); box-shadow: none; }
  promptiful-tool .admin-drawer-user {
    font-size: 13px; color: var(--muted); padding: 6px 10px 12px; margin-bottom: 6px;
    border-bottom: 1px solid var(--line); word-break: break-word;
  }
  promptiful-tool .admin-drawer-links { display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
  promptiful-tool .admin-drawer-links a,
  promptiful-tool .admin-drawer-links button {
    display: flex; align-items: center; justify-content: space-between; width: 100%; height: auto; padding: 11px 12px;
    border-radius: 10px; text-decoration: none; font: 400 15px Roboto, Arial, sans-serif;
    color: var(--text); border: 0; background: transparent; cursor: pointer; text-align: left; box-shadow: none;
  }
  promptiful-tool .admin-drawer-links a:hover,
  promptiful-tool .admin-drawer-links button:hover { background: var(--chip); border: 0; box-shadow: none; }
  promptiful-tool .admin-drawer-links a.primary { background: var(--chip); font-weight: 500; color: var(--blue); }
  promptiful-tool .admin-drawer-links a.logout { color: var(--red); margin-top: 6px; }
  promptiful-tool .admin-drawer-badge {
    display: inline-grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px;
    border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600;
  }
  body.admin-nav-open { overflow: hidden; }
  @media (max-width: 960px) {
    promptiful-tool.has-admin-nav .pf-nav,
    promptiful-tool.has-admin-nav .user-menu { display: none; }
    promptiful-tool.has-admin-nav .admin-nav-toggle { display: inline-flex; }
  }
  @media (max-width: 600px) {
    promptiful-tool .pf-header-container { padding: 0 16px; }
    promptiful-tool .pf-header-bar { gap: 10px; }
    promptiful-tool .pf-header-bar .wordmark { font-size: 23px; }
    promptiful-tool .admin-nav-toggle { width: 36px; height: 36px; }
  }
  dialog.pf-dialog {
    border: 0; padding: 0; border-radius: 16px; width: min(560px, calc(100% - 32px));
    background: var(--surface); color: var(--text); box-shadow: 0 8px 40px rgba(0,0,0,.35);
    max-height: calc(100dvh - 32px); overflow-y: auto;
  }
  dialog.pf-dialog::backdrop { background: rgba(32,33,36,.6); }
  .modal-body { padding: 28px; text-align: left; font-size: 15px; line-height: 1.6; }
  .modal-body h2 { margin: 0 0 12px; font-size: 20px; font-weight: 500; }
  .modal-body h3 { margin: 20px 0 8px; font-size: 15px; font-weight: 500; }
  .modal-body p { margin: 0 0 12px; }
  .modal-body ol { margin: 0 0 14px; padding-left: 22px; }
  .modal-body li { margin-bottom: 8px; }
  .modal-body .privacy { font-size: 13px; color: var(--muted); }
  .modal-body .badge { display: inline-block; margin-left: 8px; padding: 2px 10px; border-radius: 10px; font-size: 12px; font-weight: 500; vertical-align: middle; }
  .modal-body .badge.req { background: var(--blue); color: #fff; }
  .modal-body .badge.opt { background: var(--chip); color: var(--muted); border: 1px solid var(--line); }
  .modal-body .example { background: var(--chip); border-left: 3px solid var(--blue); border-radius: 6px; padding: 10px 14px; font-size: 14px; margin-bottom: 4px; }

  /* Cuadro de búsqueda */
  promptiful-tool .searchwrap { position: relative; width: 100%; box-sizing: border-box; }
  promptiful-tool .searchbox {
    width: 100%; display: flex; align-items: flex-start; gap: 12px;
    border: 1px solid var(--line); border-radius: 26px; padding: 10px 14px 10px 20px;
    background: var(--surface); transition: box-shadow .15s, border-color .15s; box-sizing: border-box;
  }
  promptiful-tool .searchbox:hover, promptiful-tool .searchbox:focus-within {
    box-shadow: var(--hover-shadow); border-color: transparent;
  }
  promptiful-tool .searchwrap.open .searchbox {
    border-radius: 26px 26px 0 0; box-shadow: var(--hover-shadow); border-color: transparent;
  }
  promptiful-tool .searchbox svg { flex: none; width: 20px; height: 20px; margin-top: 8px; fill: var(--muted); }
  promptiful-tool .searchbox textarea {
    flex: 1; border: 0; outline: 0; resize: none; background: transparent;
    color: var(--text); font: 16px/24px Roboto, Arial, sans-serif;
    min-height: 24px; max-height: 160px; padding: 5px 0; overflow-y: auto;
  }
  promptiful-tool .searchbox textarea::placeholder { color: var(--muted); }
  promptiful-tool .searchbox textarea:focus-visible { outline: 0; }

  /* Sugerencias recientes */
  promptiful-tool .suggest {
    position: absolute; left: 0; right: 0; top: 100%; z-index: 20; margin: 0; padding: 4px 0 12px; list-style: none;
    background: var(--surface); border-radius: 0 0 26px 26px; box-shadow: var(--hover-shadow);
    clip-path: inset(0 -12px -12px -12px); box-sizing: border-box;
  }
  promptiful-tool .suggest[hidden] { display: none; }
  promptiful-tool .suggest li { display: flex; align-items: center; gap: 14px; padding: 8px 20px; font-size: 15px; cursor: pointer; }
  promptiful-tool .suggest li svg { flex: none; width: 18px; height: 18px; fill: var(--muted); }
  promptiful-tool .suggest li span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  promptiful-tool .suggest li:hover, promptiful-tool .suggest li.active { background: var(--chip); }

  /* Botones principales y textos */
  promptiful-tool .actions { margin-top: 24px; display: flex; gap: 12px; justify-content: center; }
  promptiful-tool button {
    font: 14px Roboto, Arial, sans-serif; color: var(--text); background: var(--chip);
    border: 1px solid var(--chip); border-radius: 4px; padding: 0 18px; height: 36px; cursor: pointer;
    transition: background .15s, border-color .15s;
  }
  promptiful-tool button:hover { border-color: var(--line); box-shadow: 0 1px 1px rgba(0,0,0,.1); }
  promptiful-tool button.primary { background: var(--blue); border-color: var(--blue); color: #fff; }
  promptiful-tool button.primary:hover { background: #3b78e7; }
  promptiful-tool button:disabled { opacity: .55; cursor: not-allowed; box-shadow: none; }
  promptiful-tool .quota { margin: 8px 0 0; font-size: 13px; color: var(--muted); text-align: center; }
  promptiful-tool .quota.low { color: var(--red); font-weight: 500; }
  promptiful-tool .quota a { color: var(--blue); text-decoration: underline; font-weight: 500; }
  promptiful-tool .hint { margin-top: 20px; font-size: 14px; color: var(--muted); text-align: center; line-height: 1.5; }

  /* Bloques de contenido (preguntas, resultado) */
  promptiful-tool .panel { width: 100%; margin-top: 28px; text-align: left; box-sizing: border-box; }
  promptiful-tool .panel[hidden] { display: none; }
  promptiful-tool .panel.panel-busy { opacity: .65; pointer-events: none; transition: opacity .2s ease; }
  promptiful-tool .panel h2 { font-size: 18px; font-weight: 500; margin: 0 0 6px; }
  promptiful-tool .panel p.sub { margin: 0 0 16px; color: var(--muted); font-size: 14px; line-height: 1.5; }

  .c-blue { --c: var(--blue); } .c-red { --c: var(--red); } .c-yellow { --c: var(--yellow); } .c-green { --c: var(--green); }
  promptiful-tool .q-badge {
    display: inline-flex; align-items: center; gap: 6px; margin-right: 8px; padding: 1px 10px 1px 8px;
    border-radius: 999px; font-size: 12px; font-weight: 500; vertical-align: middle; color: var(--text);
    background: color-mix(in srgb, var(--c) 14%, transparent); border: 1px solid color-mix(in srgb, var(--c) 40%, transparent);
  }
  promptiful-tool .q-badge::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: var(--c); }
  promptiful-tool .question { margin-bottom: 20px; }
  promptiful-tool .question label.q-main-label { display: block; font-size: 14px; margin-bottom: 4px; line-height: 1.4; }
  promptiful-tool .q-help-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 18px; height: 18px; padding: 0; margin-left: 6px; vertical-align: middle;
    border-radius: 50%; border: 1px solid var(--line); background: var(--chip);
    color: var(--muted); font-size: 11px; font-weight: 600; cursor: pointer;
    transition: border-color .15s, color .15s, background .15s;
  }
  promptiful-tool .q-help-btn:hover,
  promptiful-tool .q-help-btn[aria-expanded="true"] {
    border-color: var(--blue); color: var(--blue);
    background: color-mix(in srgb, var(--blue) 12%, var(--surface));
  }
  promptiful-tool .q-help-tooltip {
    position: fixed; z-index: 95; max-width: min(300px, calc(100vw - 24px));
    padding: 9px 12px; border-radius: 10px;
    background: var(--surface); color: var(--text);
    border: 1px solid var(--line); border-left: 3px solid var(--blue);
    box-shadow: 0 10px 28px rgba(0,0,0,.22);
    font-size: 12.5px; line-height: 1.5; pointer-events: auto;
  }
  promptiful-tool .q-help-tooltip[hidden] { display: none; }
  promptiful-tool .q-type-hint { display: block; font-size: 12px; color: var(--muted); margin: 0 0 8px; }
  promptiful-tool .question input[type="text"] {
    width: 100%; font: 15px Roboto, Arial, sans-serif; color: var(--text); background: var(--surface);
    border: 1px solid var(--line); border-radius: 8px; padding: 10px 14px; box-sizing: border-box;
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  promptiful-tool .question input[type="text"]:focus {
    outline: none; border-color: var(--blue); box-shadow: 0 0 0 2px color-mix(in srgb, var(--blue) 20%, transparent);
  }
  promptiful-tool .q-options { display: flex; flex-wrap: wrap; gap: 8px; margin: 8px 0 10px; }
  promptiful-tool .q-option {
    display: inline-flex; align-items: center; gap: 7px; padding: 6px 14px;
    border-radius: 999px; font-size: 13px; cursor: pointer;
    border: 1px solid var(--line); background: var(--chip); color: var(--text);
    user-select: none; transition: all .15s ease; position: relative;
  }
  promptiful-tool .q-option:hover {
    border-color: var(--blue); background: color-mix(in srgb, var(--blue) 8%, var(--chip));
  }
  promptiful-tool .q-option.selected {
    border-color: var(--blue); background: color-mix(in srgb, var(--blue) 12%, var(--surface));
    color: var(--blue); font-weight: 500;
  }
  promptiful-tool .q-opt-input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
  promptiful-tool .q-opt-indicator {
    display: inline-block; width: 14px; height: 14px; border: 1.5px solid var(--muted);
    transition: all .15s ease; flex-shrink: 0; position: relative;
  }
  promptiful-tool .q-tipo-unica .q-opt-indicator { border-radius: 50%; }
  promptiful-tool .q-tipo-unica .q-option.selected .q-opt-indicator {
    border-color: var(--blue); background: var(--blue); box-shadow: inset 0 0 0 3px var(--surface);
  }
  promptiful-tool .q-tipo-multiple .q-opt-indicator { border-radius: 3px; }
  promptiful-tool .q-tipo-multiple .q-option.selected .q-opt-indicator {
    border-color: var(--blue); background: var(--blue);
  }
  promptiful-tool .q-tipo-multiple .q-option.selected .q-opt-indicator::after {
    content: ""; position: absolute; left: 4px; top: 1px; width: 3px; height: 7px;
    border: solid #fff; border-width: 0 2px 2px 0; transform: rotate(45deg);
  }
  promptiful-tool .q-custom-wrap { margin-top: 8px; animation: qFadeIn .2s ease; }
  promptiful-tool .q-custom-wrap[hidden] { display: none; }
  @keyframes qFadeIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }

  /* Selector de categoría */
  promptiful-tool .q-header-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 8px; flex-wrap: wrap; }
  promptiful-tool .q-header-titles { flex: 1; min-width: 240px; }
  promptiful-tool .q-category-picker {
    position: relative; display: flex; align-items: center; gap: 8px;
    background: var(--chip); border: 1px solid var(--line); border-radius: 999px;
    padding: 3px 5px 3px 12px; align-self: flex-start;
  }
  promptiful-tool .q-category-picker[hidden] { display: none; }
  promptiful-tool .q-cat-label { font-size: 12px; color: var(--muted); font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }
  promptiful-tool .q-cat-dropdown { position: relative; }
  promptiful-tool .q-cat-btn {
    display: inline-flex; align-items: center; gap: 6px; background: var(--surface);
    border: 1px solid var(--line); border-radius: 999px; padding: 4px 12px;
    font-size: 13px; font-weight: 500; color: var(--text); cursor: pointer;
    box-shadow: 0 1px 2px rgba(0,0,0,.05); transition: all .15s ease;
  }
  promptiful-tool .q-cat-btn:hover { border-color: var(--blue); }
  promptiful-tool .q-cat-arrow { font-size: 10px; color: var(--muted); transition: transform .15s ease; }
  promptiful-tool .q-cat-btn[aria-expanded="true"] .q-cat-arrow { transform: rotate(180deg); }
  promptiful-tool .q-cat-menu {
    position: absolute; top: calc(100% + 6px); right: 0; z-index: 50;
    min-width: 270px; background: var(--surface); border: 1px solid var(--line);
    border-radius: 12px; box-shadow: 0 6px 24px rgba(0,0,0,.18); padding: 6px;
    display: flex; flex-direction: column; gap: 2px; animation: qFadeIn .15s ease;
  }
  promptiful-tool .q-cat-menu[hidden] { display: none; }
  promptiful-tool .q-cat-item {
    display: flex; align-items: center; gap: 10px; padding: 8px 10px;
    border-radius: 8px; border: none; background: none; width: 100%; text-align: left;
    cursor: pointer; font-size: 13px; color: var(--text); transition: background .12s ease;
  }
  promptiful-tool .q-cat-item:hover { background: var(--chip); }
  promptiful-tool .q-cat-item.active {
    background: color-mix(in srgb, var(--blue) 12%, var(--surface));
    color: var(--blue); font-weight: 500;
  }
  promptiful-tool .q-cat-item-icon { font-size: 18px; flex-shrink: 0; line-height: 1; }
  promptiful-tool .q-cat-item-info { display: flex; flex-direction: column; gap: 1px; }
  promptiful-tool .q-cat-item-name { font-size: 13px; font-weight: 500; }
  promptiful-tool .q-cat-item-tools { font-size: 11px; color: var(--muted); }
  promptiful-tool .row { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 14px; }

  /* Resultado */
  promptiful-tool #output {
    width: 100%; min-height: 400px; resize: vertical; font: 14px/1.6 Roboto, Arial, sans-serif;
    color: var(--text); background: var(--surface); border: 1px solid var(--line);
    border-radius: 12px; padding: 16px; box-sizing: border-box;
  }
  promptiful-tool .ia-title { margin: 26px 0 10px; font-size: 14px; color: var(--muted); font-weight: 500; }
  promptiful-tool .ia-list { display: flex; flex-wrap: wrap; gap: 10px; }
  promptiful-tool .ia-list a {
    text-decoration: none; color: var(--text); font-size: 14px; border: 1px solid var(--line);
    border-radius: 18px; padding: 8px 16px; background: var(--surface);
  }
  promptiful-tool .ia-list a:hover { box-shadow: var(--hover-shadow); border-color: transparent; }
  promptiful-tool .ia-list a.dim { opacity: .55; }
  promptiful-tool .note[hidden] { display: none; }
  promptiful-tool #imgNote { margin: 0 0 12px; }
  promptiful-tool .note { margin-top: 12px; font-size: 13px; color: var(--muted); line-height: 1.5; }

  /* Recomendador de IA */
  promptiful-tool .rec-list { display: grid; gap: 10px; margin: 0 0 12px; padding: 0; list-style: none; }
  promptiful-tool .rec-item {
    display: flex; align-items: center; gap: 14px; padding: 14px 16px;
    background: var(--surface); border: 1px solid var(--line); border-radius: 14px;
  }
  promptiful-tool .rec-num {
    flex: none; display: grid; place-items: center; width: 36px; height: 36px;
    border-radius: 50%; background: var(--c); color: #fff; font: 600 18px Outfit, sans-serif;
  }
  promptiful-tool .rec-item.c-yellow .rec-num { color: #202124; }
  promptiful-tool .rec-body { flex: 1; min-width: 0; }
  promptiful-tool .rec-head { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; font-size: 16px; font-weight: 500; }
  promptiful-tool .rec-star {
    padding: 1px 9px; border-radius: 999px; font-size: 12px; font-weight: 500;
    background: color-mix(in srgb, var(--c) 14%, transparent); border: 1px solid color-mix(in srgb, var(--c) 40%, transparent);
  }
  promptiful-tool .rec-body p { margin: 2px 0 0; font-size: 13px; line-height: 1.45; color: var(--muted); }
  promptiful-tool .rec-open { flex: none; padding: 8px 16px; border-radius: 18px; background: #1a73e8; color: #fff; font-size: 14px; text-decoration: none; }
  promptiful-tool .rec-open:hover { background: #1765cc; }
  promptiful-tool .rec-more { margin-top: 4px; }
  promptiful-tool .rec-more summary { cursor: pointer; font-size: 14px; color: var(--muted); padding: 6px 0; }
  promptiful-tool .rec-group { margin: 10px 0; }
  promptiful-tool .rec-reason { margin: 0 0 6px; font-size: 13px; color: var(--muted); }

  /* Loader y Error */
  promptiful-tool .loader { display: flex; gap: 6px; justify-content: center; margin-top: 30px; }
  promptiful-tool .loader[hidden] { display: none; }
  promptiful-tool .loader i { width: 10px; height: 10px; border-radius: 50%; animation: bounce 1s infinite ease-in-out; }
  promptiful-tool .loader i:nth-child(1) { background: var(--blue); }
  promptiful-tool .loader i:nth-child(2) { background: var(--red); animation-delay: .15s; }
  promptiful-tool .loader i:nth-child(3) { background: var(--yellow); animation-delay: .3s; }
  promptiful-tool .loader i:nth-child(4) { background: var(--green); animation-delay: .45s; }
  @keyframes bounce { 0%, 80%, 100% { transform: translateY(0); } 40% { transform: translateY(-9px); } }
  promptiful-tool .error { color: var(--red); font-size: 14px; margin-top: 18px; text-align: center; }
  promptiful-tool .error[hidden] { display: none; }

  /* Historial lateral */
  promptiful-tool .sidebar {
    position: fixed; top: 0; left: 0; bottom: 0; z-index: 40; width: var(--rail);
    background: var(--chip); border-right: 1px solid var(--line);
    display: flex; flex-direction: column; overflow: hidden; transition: width .2s ease;
  }
  promptiful-tool .sidebar.open { width: var(--panel); }
  promptiful-tool .side-head { display: flex; align-items: center; gap: 8px; padding: 10px; min-height: 56px; flex: none; }
  promptiful-tool .side-title { display: none; font-size: 16px; font-weight: 500; white-space: nowrap; }
  promptiful-tool .sidebar.open .side-title { display: block; }
  promptiful-tool .rail-btn {
    width: 36px; height: 36px; padding: 0; flex: none; display: grid; place-items: center;
    background: none; border: 0; box-shadow: none; border-radius: 8px; color: var(--muted); cursor: pointer;
  }
  promptiful-tool .rail-btn:hover { background: var(--line); border: 0; box-shadow: none; color: var(--text); }
  promptiful-tool .rail-btn svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  promptiful-tool .side-content {
    display: none; flex-direction: column; flex: 1; min-height: 0;
    min-width: calc(var(--panel) - 1px); padding: 0 14px 14px; text-align: left;
  }
  promptiful-tool .sidebar.open .side-content { display: flex; }
  promptiful-tool .scrim { display: none; position: fixed; inset: 0; z-index: 30; background: rgba(32,33,36,.5); }

  promptiful-tool #historySearch {
    width: 100%; font: 14px Roboto, Arial, sans-serif; color: var(--text); background: var(--chip);
    border: 1px solid var(--line); border-radius: 20px; padding: 9px 14px; margin-bottom: 4px; box-sizing: border-box;
  }
  promptiful-tool .history-list { flex: 1; overflow-y: auto; margin: 0 -6px; padding: 0 6px; }
  promptiful-tool .h-group { margin: 14px 0 4px; font-size: 12px; font-weight: 500; color: var(--muted); }
  promptiful-tool .h-item { display: flex; align-items: center; gap: 2px; border-radius: 10px; }
  promptiful-tool .h-item:hover { background: var(--chip); }
  promptiful-tool .h-main {
    flex: 1; min-width: 0; text-align: left; background: none; border: 0; box-shadow: none; height: auto;
    padding: 8px 6px; border-radius: 8px; display: flex; flex-direction: column; gap: 2px; cursor: pointer;
  }
  promptiful-tool .h-main:hover { background: none; border: 0; box-shadow: none; }
  promptiful-tool .h-title { font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  promptiful-tool .h-meta { font-size: 12px; color: var(--muted); }
  promptiful-tool .h-actions { display: flex; flex: none; }
  promptiful-tool .h-edit {
    flex: 1; font: 14px Roboto, Arial, sans-serif; padding: 8px 10px; margin: 4px 0;
    border: 1px solid var(--blue); border-radius: 8px; background: var(--surface); color: var(--text);
  }
  promptiful-tool .h-empty { color: var(--muted); font-size: 14px; line-height: 1.5; padding: 12px 6px; }
  promptiful-tool .icon-btn {
    width: 30px; height: 30px; padding: 0; background: none; border: 0; border-radius: 50%;
    display: grid; place-items: center; box-shadow: none; flex: none; cursor: pointer;
  }
  promptiful-tool .icon-btn:hover { background: var(--line); border: 0; box-shadow: none; }
  promptiful-tool .icon-btn svg { width: 18px; height: 18px; fill: var(--muted); }
  promptiful-tool .icon-btn.on svg { fill: var(--yellow); }
  promptiful-tool .icon-btn.ok svg { fill: var(--green); }
  promptiful-tool .drawer-note { margin: 10px 0 6px; font-size: 12px; color: var(--muted); line-height: 1.4; }
  promptiful-tool .history-quota { margin: 8px 0 4px; font-size: 12.5px; color: var(--muted); line-height: 1.4; }
  promptiful-tool .history-quota.low { color: var(--red); font-weight: 500; }
  promptiful-tool .danger-link { align-self: flex-start; background: none; border: 0; box-shadow: none; height: auto; padding: 4px 0; color: var(--red); font-size: 13px; cursor: pointer; }
  promptiful-tool .danger-link:hover { text-decoration: underline; background: none; }
  promptiful-tool .danger-link[hidden] { display: none; }

  @media (max-width: 700px) {
    :root { --rail: 0px; }
    body.tool-standalone.has-history-rail, body.tool-standalone.has-history-rail.side-open { padding-left: 0; }
    body.tool-standalone.has-history-rail promptiful-tool .topbar, body.tool-standalone.has-history-rail.side-open promptiful-tool .topbar { left: 0; padding-left: 56px; }
    promptiful-tool .sidebar:not(.open) { width: auto; bottom: auto; background: none; border-right: 0; overflow: visible; pointer-events: none; }
    promptiful-tool .sidebar:not(.open) .rail-btn { pointer-events: auto; }
    promptiful-tool .sidebar.open { width: min(var(--panel), 85vw); box-shadow: 0 0 24px rgba(0,0,0,.35); }
    body.side-open promptiful-tool .scrim { display: block; }
  }

  /* Tour guiado para usuarios registrados (primera visita) */
  promptiful-tool .user-menu-item-btn {
    background: transparent; border: 0; width: 100%; height: auto; text-align: left; cursor: pointer;
    font-family: inherit; box-shadow: none;
  }
  promptiful-tool .user-menu-item-btn:hover { background: var(--chip); border: 0; box-shadow: none; }
  .pf-tour-spot {
    position: fixed; z-index: 120; pointer-events: none; border-radius: 12px;
    box-shadow: 0 0 0 9999px rgba(15, 17, 21, .62), 0 0 0 3px var(--blue);
    transition: top .22s ease, left .22s ease, width .22s ease, height .22s ease;
  }
  .pf-tour-spot[hidden] { display: none; }
  .pf-tour-card {
    position: fixed; z-index: 121; width: min(340px, calc(100vw - 24px));
    padding: 16px 18px; border-radius: 14px; background: var(--surface); color: var(--text);
    border: 1px solid var(--line); box-shadow: 0 16px 40px rgba(0,0,0,.32);
    font-family: Roboto, Arial, sans-serif; text-align: left; box-sizing: border-box;
  }
  .pf-tour-card[hidden] { display: none; }
  .pf-tour-step { font-size: 11.5px; font-weight: 600; color: var(--blue); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
  .pf-tour-card h3 { margin: 0 0 6px; font-size: 16px; font-weight: 500; color: var(--text); }
  .pf-tour-card p { margin: 0 0 14px; font-size: 13.5px; line-height: 1.5; color: var(--muted); }
  .pf-tour-actions { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
  .pf-tour-nav { display: flex; gap: 8px; }
  .pf-tour-btn {
    padding: 7px 13px; border-radius: 8px; font: 500 13px Roboto, Arial, sans-serif;
    border: 1px solid var(--line); background: var(--chip); color: var(--text); cursor: pointer;
  }
  .pf-tour-btn:hover { border-color: var(--blue); }
  .pf-tour-btn.primary { background: var(--blue); border-color: var(--blue); color: #fff; }
  .pf-tour-btn.primary:hover { background: #3b78e7; }
  .pf-tour-skip { background: none; border: 0; padding: 4px 2px; font-size: 12.5px; color: var(--muted); cursor: pointer; }
  .pf-tour-skip:hover { color: var(--text); text-decoration: underline; }
</style>

<promptiful-tool
  class="promptiful-tool<?= $userEmail !== '' ? ' has-admin-nav' : '' ?>"
  show-logo="<?= $showLogo ? 'true' : 'false' ?>"
  show-history="<?= $showHistory ? 'true' : 'false' ?>"
  show-topbar="<?= $showTopbar ? 'true' : 'false' ?>"
  <?= $limit !== null ? 'limit="' . (int) $limit . '"' : '' ?>
>
  <?php if ($showTopbar): ?>
  <header class="topbar">
    <div class="pf-header-container pf-header-bar">
      <?php if ($userEmail !== ''): ?>
        <button type="button" class="admin-nav-toggle" id="adminNavToggle" aria-expanded="false" aria-controls="adminDrawer" aria-label="Abrir menú">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          <?php if ($userRole === 'superadmin' && $recentReg > 0): ?>
            <span class="admin-nav-dot" aria-hidden="true"><?= $recentReg ?></span>
          <?php endif; ?>
        </button>
      <?php endif; ?>
      <a class="wordmark" href="<?= esc($appUrl, 'attr') ?>" aria-label="Promptiful"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></a>
      <nav class="pf-nav" aria-label="Principal">
        <?php if ($userEmail === ''): ?>
          <a href="<?= esc(site_url('/'), 'attr') ?>">Inicio</a>
        <?php endif; ?>
        <button type="button" class="nav-link" id="helpLink">Ayuda</button>
        <?php if ($userEmail !== ''): ?>
          <a href="<?= esc($appUrl, 'attr') ?>" aria-current="page">Abrir generador</a>
          <?php if ($userRole === 'superadmin'): ?>
            <a href="<?= esc($dashboardUrl, 'attr') ?>">Dashboard</a>
            <a href="<?= esc($usersUrl, 'attr') ?>">Usuarios</a>
            <a href="<?= esc($analyticsUrl, 'attr') ?>">
              Analítica
              <?php if ($recentReg > 0): ?>
                <span class="nav-badge"><?= $recentReg ?></span>
              <?php endif; ?>
            </a>
            <a href="<?= esc($methodologyUrl, 'attr') ?>">Metodología</a>
            <a href="<?= esc($cmsUrl, 'attr') ?>">CMS</a>
            <a href="<?= esc($settingsUrl, 'attr') ?>">Configuración</a>
          <?php endif; ?>
        <?php endif; ?>
      </nav>
      <?php if ($userEmail !== ''): ?>
        <div class="user-menu">
          <button type="button" class="user-menu-btn" id="userMenuBtn" aria-haspopup="menu" aria-expanded="false" aria-controls="userMenuDropdown" aria-label="Menú de usuario">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="8" r="4"/>
              <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"/>
            </svg>
          </button>
          <div class="user-menu-dropdown" id="userMenuDropdown" role="menu" hidden>
            <div class="user-menu-email"><?= esc($userEmail) ?></div>
            <?php if ($userRole !== 'superadmin' && ! empty($pf['tourCompleteUrl'])): ?>
              <button type="button" class="user-menu-item user-menu-item-btn" id="startTourBtn" role="menuitem">Ver guía rápida</button>
            <?php endif; ?>
            <a href="<?= esc($profileUrl, 'attr') ?>" class="user-menu-item" role="menuitem">Mi perfil</a>
            <a href="<?= esc($logoutUrl, 'attr') ?>" class="user-menu-item logout" role="menuitem">Cerrar sesión</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </header>

  <?php if ($userEmail !== ''): ?>
  <div class="admin-nav-scrim" id="adminNavScrim" aria-hidden="true"></div>
  <nav class="admin-drawer" id="adminDrawer" aria-label="Menú de administración" aria-hidden="true">
    <div class="admin-drawer-head">
      <span class="wordmark" aria-hidden="true"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></span>
      <button type="button" class="admin-drawer-close" id="adminNavClose" aria-label="Cerrar menú">×</button>
    </div>
    <div class="admin-drawer-user"><?= esc($userEmail) ?></div>
    <div class="admin-drawer-links">
      <button type="button" id="helpLinkMobile">Ayuda</button>
      <a href="<?= esc($appUrl, 'attr') ?>" class="primary" aria-current="page">Abrir generador</a>
      <?php if ($userRole === 'superadmin'): ?>
        <a href="<?= esc($dashboardUrl, 'attr') ?>">Dashboard</a>
        <a href="<?= esc($usersUrl, 'attr') ?>">Usuarios</a>
        <a href="<?= esc($analyticsUrl, 'attr') ?>">
          <span>Analítica</span>
          <?php if ($recentReg > 0): ?>
            <span class="admin-drawer-badge"><?= $recentReg ?></span>
          <?php endif; ?>
        </a>
        <a href="<?= esc($methodologyUrl, 'attr') ?>">Metodología</a>
        <a href="<?= esc($cmsUrl, 'attr') ?>">CMS</a>
        <a href="<?= esc($settingsUrl, 'attr') ?>">Configuración</a>
      <?php endif; ?>
      <a href="<?= esc($profileUrl, 'attr') ?>">Mi perfil</a>
      <?php if ($userRole !== 'superadmin' && ! empty($pf['tourCompleteUrl'])): ?>
        <button type="button" id="startTourBtnMobile">Ver guía rápida</button>
      <?php endif; ?>
      <a href="<?= esc($logoutUrl, 'attr') ?>" class="logout">Cerrar sesión</a>
    </div>
  </nav>
  <?php endif; ?>

  <?= view('partials/help_modal') ?>
  <?php endif; ?>

  <?php if ($showHistory): ?>
  <aside class="sidebar" id="sidebar" aria-label="Historial de prompts">
    <div class="side-head">
      <button type="button" class="rail-btn" id="sideToggle" aria-expanded="false" aria-controls="sideContent" aria-label="Abrir historial" title="Abrir historial">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3.5"/><path d="M9.5 4v16"/></svg>
      </button>
      <span class="side-title">Historial</span>
    </div>
    <div class="side-content" id="sideContent">
      <input type="search" id="historySearch" placeholder="Buscar en el historial" aria-label="Buscar en el historial" autocomplete="off">
      <p class="history-quota" id="historyQuota"></p>
      <div id="historyList" class="history-list"></div>
      <?php if ((int) ($pf['historyMax'] ?? 0) <= 0): ?>
        <p class="drawer-note" id="histNote">El guardado en historial está desactivado (<span id="histMax">0</span>).</p>
      <?php elseif ($userEmail !== ''): ?>
        <p class="drawer-note" id="histNote">Se guarda en tu cuenta (compartido entre dispositivos) hasta <span id="histMax"><?= (int) ($pf['historyMax'] ?? 50) ?></span> prompts.</p>
      <?php else: ?>
        <p class="drawer-note" id="histNote">Se guarda en el servidor, asociado a este navegador (sin cuenta), hasta <span id="histMax"><?= (int) ($pf['historyMax'] ?? 5) ?></span> prompts.</p>
      <?php endif; ?>
      <button type="button" class="danger-link" id="historyClear" hidden>Borrar todo el historial</button>
    </div>
  </aside>
  <div class="scrim" id="sideScrim"></div>
  <?php endif; ?>

  <?php if ($showLogo): ?>
  <a class="brand" id="brandLink" href="<?= esc($appUrl, 'attr') ?>" title="Ir al inicio">
    <h1 class="logo" aria-label="Promptiful"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></h1>
    <p class="tagline">beautiful prompt</p>
  </a>
  <?php endif; ?>

  <div class="searchwrap" id="searchWrap">
    <form class="searchbox" id="searchForm">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9l1.25-2.75L23 5l-2.75-1.25L19 1l-1.25 2.75L15 5l2.75 1.25L19 9zm-7.5.5L9 4 6.5 9.5 1 12l5.5 2.5L9 20l2.5-5.5L17 12l-5.5-2.5zM19 15l-1.25 2.75L15 19l2.75 1.25L19 23l1.25-2.75L23 19l-2.75-1.25L19 15z"/></svg>
      <textarea id="basicPrompt" rows="1" maxlength="1500" placeholder="<?= esc($txtPlaceholder, 'attr') ?>" aria-label="Tu prompt básico" autofocus></textarea>
    </form>
    <ul class="suggest" id="suggest" role="listbox" aria-label="Prompts recientes" hidden></ul>
  </div>

  <div class="actions" id="mainActions">
    <button type="button" class="primary" id="btnImprove"><?= esc($txtImprove) ?></button>
    <button type="button" id="btnReset"><?= esc($txtReset) ?></button>
  </div>

  <p class="hint" id="hint"><?= nl2br(esc($txtHint)) ?></p>
  <p class="quota" id="quotaLine"></p>

  <div class="loader" id="loader" hidden aria-live="polite" aria-label="Cargando"><i></i><i></i><i></i><i></i></div>
  <p class="error" id="error" role="alert" hidden></p>

  <!-- Preguntas de la IA -->
  <section class="panel" id="questionsPanel" hidden>
    <div class="q-header-row">
      <div class="q-header-titles">
        <h2 id="questionsIntro">Para afinar tu prompt, cuéntame un poco más</h2>
        <p class="sub">Responde lo que sepas. Lo que dejes en blanco lo decidiré yo.</p>
      </div>
      <div class="q-category-picker" id="categoryPickerWrap">
        <span class="q-cat-label">Categoría:</span>
        <div class="q-cat-dropdown">
          <button type="button" class="q-cat-btn" id="categoryBtn" aria-haspopup="listbox" aria-expanded="false" title="Cambiar categoría">
            <span id="categoryCurrentIcon">📝</span>
            <span id="categoryCurrentLabel">Texto</span>
            <span class="q-cat-arrow">▾</span>
          </button>
          <div class="q-cat-menu" id="categoryMenu" role="listbox" hidden></div>
        </div>
      </div>
      <div class="q-category-picker" id="modalityPickerWrap" hidden>
        <span class="q-cat-label">Modalidad:</span>
        <div class="q-cat-dropdown">
          <button type="button" class="q-cat-btn" id="modalityBtn" aria-haspopup="listbox" aria-expanded="false" title="Cambiar modalidad">
            <span id="modalityCurrentLabel">Música</span>
            <span class="q-cat-arrow">▾</span>
          </button>
          <div class="q-cat-menu" id="modalityMenu" role="listbox" hidden></div>
        </div>
      </div>
    </div>
    <form id="questionsForm"></form>
    <div class="row">
      <button type="button" class="primary" id="btnSendAnswers">Continuar</button>
      <button type="button" id="btnSkip">Omitir y generar ya</button>
    </div>
  </section>

  <!-- Resultado -->
  <section class="panel" id="resultPanel" hidden>
    <h2>Tu prompt profesional</h2>
    <p class="sub">Puedes editarlo antes de usarlo.</p>
    <textarea id="output" spellcheck="false" aria-label="Prompt profesional"></textarea>
    <div class="row">
      <button type="button" class="primary" id="btnCopy">Copiar prompt</button>
      <button type="button" id="btnRegenerate">Generar otra versión</button>
    </div>

    <p class="ia-title">Dónde usar este prompt</p>
    <p class="note" id="imgNote" hidden>Este prompt es para generar una imagen. Los generadores a veces fallan con textos largos y logotipos: si pasa, genera el fondo y la ilustración y añade los textos y logos oficiales después con un editor gráfico.</p>
    <ol class="rec-list" id="recList"></ol>
    <details class="rec-more" id="recMore">
      <summary>Otras opciones y por qué no son las primeras</summary>
      <div id="recOthers"></div>
    </details>
    <p class="note" id="recNote"></p>
    <p class="note" id="iaNote">Al pulsar, el prompt se copia al portapapeles. En las IAs que lo admiten se abre con el prompt ya escrito; en el resto, solo tienes que pegarlo (Ctrl+V).</p>
  </section>
  <div class="q-help-tooltip" id="qHelpTooltip" role="tooltip" hidden></div>
</promptiful-tool>

<script>
if (!customElements.get('promptiful-tool')) {
  class PromptifulTool extends HTMLElement {
    connectedCallback() {
      const host = this;
      if (host._initialized) return;
      host._initialized = true;

      const PF = window.PF || {};
      const API_URL = PF.api;
      const appUrl = PF.appUrl || '/app';

      const showLogo = host.getAttribute('show-logo') !== 'false';
      const showHistory = host.getAttribute('show-history') !== 'false';
      const showTopbar = host.getAttribute('show-topbar') !== 'false';
      const limitAttr = host.getAttribute('limit');
      const viewLimit = limitAttr ? parseInt(limitAttr, 10) : null;

      const $ = id => host.querySelector('#' + id);
      const el = {
        topbar: $('topbar'),
        sidebar: $('sidebar'),
        sideScrim: $('sideScrim'),
        brand: $('brandLink'),
        form: $('searchForm'), basic: $('basicPrompt'), improve: $('btnImprove'), reset: $('btnReset'),
        hint: $('hint'), loader: $('loader'), error: $('error'), quotaLine: $('quotaLine'),
        qPanel: $('questionsPanel'), qIntro: $('questionsIntro'), qForm: $('questionsForm'),
        send: $('btnSendAnswers'), skip: $('btnSkip'),
        categoryBtn: $('categoryBtn'),
        categoryCurrentIcon: $('categoryCurrentIcon'),
        categoryCurrentLabel: $('categoryCurrentLabel'),
        categoryMenu: $('categoryMenu'),
        categoryPickerWrap: $('categoryPickerWrap'),
        modalityBtn: $('modalityBtn'),
        modalityCurrentLabel: $('modalityCurrentLabel'),
        modalityMenu: $('modalityMenu'),
        modalityPickerWrap: $('modalityPickerWrap'),
        rPanel: $('resultPanel'), output: $('output'), copy: $('btnCopy'), regen: $('btnRegenerate'),
        recList: $('recList'), recOthers: $('recOthers'), recNote: $('recNote'), recMore: $('recMore'), imgNote: $('imgNote'),
        suggest: $('suggest'), searchWrap: $('searchWrap'),
      };

      if (showHistory && document.body.classList.contains('tool-standalone')) {
        document.body.classList.add('has-history-rail');
      }

      function pfHeaders(json = true) {
        const h = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', [PF.csrfHeader]: PF.csrf };
        if (json) h['Content-Type'] = 'application/json';
        return h;
      }
      const CSRF_MSG = 'La sesión de seguridad ha caducado. Recarga la página e inténtalo de nuevo.';

      function nextRequestId() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
          return window.crypto.randomUUID();
        }
        return 'req_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
      }

      function renderQuota(q) {
        if (!el.quotaLine || !q) return;
        const userType = q.user_type || 'visitor';
        const renewNote = q.renew_at ? ` · Renovación: ${q.renew_at}` : '';

        if (userType === 'superadmin') {
          el.improve.disabled = false;
          el.basic.disabled = false;
          el.quotaLine.classList.remove('low');
          el.quotaLine.textContent = `Superadmin (sin bloqueo por cuota) · Consumo del período: ${q.used ?? 0}${renewNote}`;
          return;
        }

        const isBlocked = Boolean(q.blocked) || (q.remaining ?? 0) <= 0 || (q.limit ?? 0) <= 0;
        if (isBlocked) {
          if (userType === 'visitor') {
            el.quotaLine.innerHTML = (q.limit ?? 0) <= 0
              ? `Las pruebas gratuitas para visitantes están desactivadas. <a href="#authModal" data-open-auth="register">Regístrate</a> o <a href="#authModal" data-open-auth="login">inicia sesión</a>.`
              : `Has agotado tus ${q.limit} generaciones gratuitas. Para seguir generando y guardar tu historial, <a href="#authModal" data-open-auth="register">regístrate gratis</a> o <a href="#authModal" data-open-auth="login">inicia sesión</a>.`;
          } else {
            el.quotaLine.textContent = `Has alcanzado tu límite de ${q.limit} generaciones del período (${q.used}/${q.limit})${renewNote}.`;
          }
          el.quotaLine.classList.add('low');
          el.improve.disabled = true;
          el.basic.disabled = true;
          return;
        }

        el.improve.disabled = false;
        el.basic.disabled = false;
        const label = userType === 'registered' ? 'generaciones disponibles en este período' : 'consultas de prueba gratuitas';
        el.quotaLine.textContent = `Te quedan ${q.remaining} de ${q.limit} ${label}${userType === 'registered' ? renewNote : ''}.`;
        el.quotaLine.classList.toggle('low', q.remaining === 1);
      }

      const MAX_ROUNDS = 2;
      let messages = [];
      let rounds = 0;
      let currentQuestions = [];
      let currentId = null;
      let currentRequest = '';

      const PROMPT_CONFIG = <?= json_encode(
        \App\Libraries\PromptRules::frontendConfig(),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
      ) ?>;
      const CATEGORIES = PROMPT_CONFIG.categories || {};
      const CATEGORY_ALIASES = PROMPT_CONFIG.categoryAliases || {};
      const SECTION_TITLE = PROMPT_CONFIG.sectionTitles || {};
      const BADGE_LABEL = PROMPT_CONFIG.badgeLabels || {};

      let currentCategory = CATEGORIES.text ? 'text' : (Object.keys(CATEGORIES)[0] || 'text');
      let currentModality = null;
      let gen = 0;

      function resolveCategoryKey(k) {
        if (!k) return currentCategory;
        if (CATEGORIES[k]) return k;
        return CATEGORY_ALIASES[k] && CATEGORIES[CATEGORY_ALIASES[k]] ? CATEGORY_ALIASES[k] : currentCategory;
      }

      function formatFallbackLabel(key) {
        const clean = String(key || '').replace(/_/g, ' ').trim();
        return clean ? clean.charAt(0).toUpperCase() + clean.slice(1) : '';
      }

      const TOOL_URL_PARAMS = {
        chatgpt: 'q',
        chatgpt_images: 'q',
        claude: 'q',
        claude_code: 'q',
        gemini: 'text',
        v0_vercel: 'q',
      };

      function getActiveModalityObj(catKey = currentCategory, modKey = currentModality) {
        const cat = CATEGORIES[resolveCategoryKey(catKey)];
        const mods = Array.isArray(cat?.modalities) ? cat.modalities : [];
        if (!mods.length) return null;
        return mods.find(m => m.code === modKey) || mods[0];
      }

      function updateModalityUI() {
        if (!el.modalityPickerWrap) return;
        const cat = CATEGORIES[currentCategory];
        const mods = Array.isArray(cat?.modalities) ? cat.modalities : [];
        if (!mods.length) {
          currentModality = null;
          el.modalityPickerWrap.hidden = true;
          return;
        }
        const activeMod = getActiveModalityObj(currentCategory, currentModality);
        currentModality = activeMod.code;
        el.modalityPickerWrap.hidden = false;
        if (el.modalityCurrentLabel) el.modalityCurrentLabel.textContent = activeMod.name;
        if (el.modalityMenu) {
          el.modalityMenu.replaceChildren();
          mods.forEach(m => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'q-cat-item' + (m.code === currentModality ? ' active' : '');
            item.dataset.mod = m.code;
            item.innerHTML = `<div class="q-cat-item-info"><span class="q-cat-item-name">${m.name}</span><span class="q-cat-item-tools">${m.tools}</span></div>`;
            item.addEventListener('click', () => switchModality(m.code));
            el.modalityMenu.append(item);
          });
        }
      }

      function updateCategoryUI() {
        const cat = CATEGORIES[currentCategory] || Object.values(CATEGORIES)[0];
        if (el.categoryPickerWrap) el.categoryPickerWrap.hidden = !cat;
        if (!cat) {
          if (el.modalityPickerWrap) el.modalityPickerWrap.hidden = true;
          return;
        }
        if (el.categoryCurrentIcon) el.categoryCurrentIcon.textContent = cat.icon;
        if (el.categoryCurrentLabel) el.categoryCurrentLabel.textContent = cat.label;
        if (el.categoryMenu) {
          el.categoryMenu.querySelectorAll('.q-cat-item').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.cat === currentCategory);
          });
        }
        updateModalityUI();
      }

      function initCategoryMenu() {
        if (!el.categoryMenu) return;
        el.categoryMenu.replaceChildren();
        Object.entries(CATEGORIES).forEach(([key, cat]) => {
          const item = document.createElement('button');
          item.type = 'button';
          item.className = 'q-cat-item' + (key === currentCategory ? ' active' : '');
          item.dataset.cat = key;
          item.innerHTML = `<span class="q-cat-item-icon">${cat.icon}</span><div class="q-cat-item-info"><span class="q-cat-item-name">${cat.label}</span><span class="q-cat-item-tools">${cat.tools}</span></div>`;
          item.addEventListener('click', () => switchCategory(key));
          el.categoryMenu.append(item);
        });

        if (el.categoryBtn) {
          el.categoryBtn.addEventListener('click', e => {
            e.stopPropagation();
            if (el.modalityMenu) {
              el.modalityMenu.hidden = true;
              el.modalityBtn?.setAttribute('aria-expanded', 'false');
            }
            const open = !el.categoryMenu.hidden;
            el.categoryMenu.hidden = open;
            el.categoryBtn.setAttribute('aria-expanded', !open);
          });
        }

        if (el.modalityBtn) {
          el.modalityBtn.addEventListener('click', e => {
            e.stopPropagation();
            if (el.categoryMenu) {
              el.categoryMenu.hidden = true;
              el.categoryBtn?.setAttribute('aria-expanded', 'false');
            }
            const open = !el.modalityMenu.hidden;
            el.modalityMenu.hidden = open;
            el.modalityBtn.setAttribute('aria-expanded', !open);
          });
        }

        document.addEventListener('click', e => {
          if (el.categoryPickerWrap && !el.categoryPickerWrap.contains(e.target)) {
            el.categoryMenu.hidden = true;
            el.categoryBtn?.setAttribute('aria-expanded', 'false');
          }
          if (el.modalityPickerWrap && !el.modalityPickerWrap.contains(e.target)) {
            if (el.modalityMenu) el.modalityMenu.hidden = true;
            el.modalityBtn?.setAttribute('aria-expanded', 'false');
          }
        });
      }

      function switchCategory(newCat) {
        if (newCat === currentCategory) {
          el.categoryMenu.hidden = true;
          el.categoryBtn?.setAttribute('aria-expanded', 'false');
          return;
        }
        currentCategory = newCat;
        const mods = CATEGORIES[newCat]?.modalities || [];
        currentModality = mods.length ? mods[0].code : null;
        updateCategoryUI();
        el.categoryMenu.hidden = true;
        el.categoryBtn?.setAttribute('aria-expanded', 'false');
        messages.push({ role: 'user', content: `Cambio de categoría solicitado por el usuario: Quiero que trabajes obligatoriamente en la categoría "${newCat}"${currentModality ? ` (modalidad "${currentModality}")` : ''}. Hazme las preguntas necesarias adaptadas a esta categoría.` });
        show(el.qPanel, false);
        callApi(false, newCat, currentModality);
      }

      function switchModality(newMod) {
        if (newMod === currentModality) {
          if (el.modalityMenu) el.modalityMenu.hidden = true;
          el.modalityBtn?.setAttribute('aria-expanded', 'false');
          return;
        }
        currentModality = newMod;
        updateModalityUI();
        if (el.modalityMenu) el.modalityMenu.hidden = true;
        el.modalityBtn?.setAttribute('aria-expanded', 'false');
        messages.push({ role: 'user', content: `Cambio de modalidad solicitado por el usuario: Dentro de "${currentCategory}", quiero trabajar en la modalidad "${newMod}". Hazme las preguntas necesarias para esta modalidad.` });
        show(el.qPanel, false);
        callApi(false, currentCategory, newMod);
      }

      function show(element, visible) { if (element) element.hidden = !visible; }
      function setBusy(busy) {
        show(el.loader, busy);
        el.improve.disabled = busy;
        el.reset.disabled = busy;
        if (el.send) el.send.disabled = busy;
        if (el.skip) el.skip.disabled = busy;
        if (el.regen) el.regen.disabled = busy;
        if (el.categoryBtn) el.categoryBtn.disabled = busy;
        if (el.modalityBtn) el.modalityBtn.disabled = busy;
        if (el.qPanel) el.qPanel.classList.toggle('panel-busy', busy);
        if (el.qForm) {
          el.qForm.querySelectorAll('input, button, select, textarea').forEach(inp => {
            inp.disabled = busy;
          });
        }
      }
      function showError(msg) {
        if (!el.error) return;
        el.error.textContent = msg;
        show(el.error, Boolean(msg));
      }
      function autoGrow() {
        if (!el.basic) return;
        el.basic.style.height = 'auto';
        el.basic.style.height = Math.min(el.basic.scrollHeight, 160) + 'px';
      }

      function resetAll() {
        messages = []; rounds = 0; currentQuestions = [];
        currentId = null; currentRequest = '';
        currentCategory = CATEGORIES.text ? 'text' : (Object.keys(CATEGORIES)[0] || 'text');
        currentModality = null;
        gen++;
        hideSuggest();
        updateCategoryUI();
        el.basic.value = ''; autoGrow();
        show(el.qPanel, false); show(el.rPanel, false); show(el.hint, true);
        showError(''); setBusy(false);
        document.body.classList.remove('has-output');
        host.classList.remove('has-output');
        el.basic.focus();
      }

      async function callApi(forceFinal = false, categoria = null, modalidad = null) {
        showError(''); setBusy(true);
        try {
          const payload = { messages, force_final: forceFinal, request_id: nextRequestId() };
          if (categoria) payload.categoria = categoria;
          if (modalidad) payload.modalidad = modalidad;
          const res = await fetch(API_URL, {
            method: 'POST',
            headers: pfHeaders(),
            body: JSON.stringify(payload),
          });
          if (res.status === 403) throw new Error(CSRF_MSG);
          let json;
          try { json = await res.json(); } catch { throw new Error('Respuesta no válida del servidor.'); }
          if (json.quota) {
            PF.quota = json.quota;
            renderQuota(json.quota);
          }
          if (!res.ok || !json.ok) throw new Error(json.error || 'Error inesperado.');

          messages.push({ role: 'assistant', content: json.raw || JSON.stringify(json.data) });
          handleResponse(json.data);
        } catch (err) {
          if (messages.length && messages[messages.length - 1].role === 'user') messages.pop();
          if (messages.length && el.rPanel.hidden && currentQuestions.length) show(el.qPanel, true);
          showError(err.message || 'No se pudo completar la petición.');
        } finally {
          setBusy(false);
        }
      }

      function handleResponse(data) {
        show(el.hint, false);
        document.body.classList.add('has-output');
        host.classList.add('has-output');
        if (data.categoria) {
          currentCategory = resolveCategoryKey(data.categoria);
        }
        if (data.modalidad !== undefined) {
          currentModality = data.modalidad || null;
        }
        updateCategoryUI();
        if (data.type === 'questions') {
          rounds++;
          renderQuestions(data);
        } else {
          const finalCat = resolveCategoryKey(data.categoria || data.prompt?.tipo_salida || currentCategory);
          const finalMod = data.modalidad || data.prompt?.modalidad || currentModality;
          renderResult(data.prompt, finalCat, finalMod);
          renderQuota(PF.quota);
        }
      }

      const LEGACY_PARAM_HELP = {
        rol: 'Indicar el perfil o especialidad ayuda a la IA a responder con el criterio y el vocabulario propios de ese profesional.',
        objetivo_principal: 'Definir exactamente qué quieres conseguir evita respuestas ambiguas y centra el prompt en el resultado útil.',
        tema: 'Definir exactamente qué quieres conseguir evita respuestas ambiguas y centra el prompt en el resultado útil.',
        contexto: 'Aportar la situación de partida y la finalidad reduce suposiciones y hace el resultado mucho más relevante.',
        tono_estilo: 'Elegir el tono (cercano, formal, técnico, persuasivo...) adapta la voz del resultado al canal y al lector.',
        tono: 'Elegir el tono (cercano, formal, técnico, persuasivo...) adapta la voz del resultado al canal y al lector.',
        estructura_formato: 'Indicar secciones, listas, tablas o extensión te entrega el resultado listo para usar sin tener que maquetarlo.',
        formato: 'Indicar secciones, listas, tablas o extensión te entrega el resultado listo para usar sin tener que maquetarlo.',
        publico_lector: 'Esta información permite adaptar el vocabulario, el nivel de detalle y los ejemplos al público que leerá el contenido.',
        restricciones: 'Fijar límites claros evita errores frecuentes, datos inventados, relleno innecesario o enfoques que quieres descartar.',
        ejemplos: 'Mostrar una referencia concreta es la forma más rápida de que la IA imite el estilo o el formato que buscas.',
        ejemplo: 'Mostrar una referencia concreta es la forma más rápida de que la IA imite el estilo o el formato que buscas.',
        sujeto_principal: 'Precisar quién o qué protagoniza la escena centra el foco del generador visual en el elemento principal.',
        estilo_artistico: 'Indicar fotografía, 3D, ilustración o estética evita imágenes genéricas y define el acabado visual.',
        composicion_encuadre: 'Definir el plano y la disposición en el lienzo controla el protagonismo y deja espacio libre si lo necesitas.',
        iluminacion: 'La luz aporta realismo, volumen y atmósfera emocional a la escena visual o audiovisual.',
        paleta_color: 'Fijar los colores dominantes ayuda a mantener coherencia con tu marca o con la sensación que buscas.',
        aspect_ratio: 'La proporción (16:9, 1:1, 9:16...) adapta la imagen al formato exacto donde la vas a publicar.',
        negative_prompt: 'Indicar qué elementos evitar reduce defectos visuales, textos borrosos o detalles no deseados.',
        escena_inicial: 'Establecer el punto de partida visual da coherencia al clip desde el primer segundo.',
        accion_movimiento: 'Describir qué ocurre en la toma evita vídeos estáticos y aporta movimiento natural.',
        movimiento_camara: 'Indicar cómo se desplaza la cámara (paneo, dron, zoom) aporta dinamismo cinematográfico.',
        duracion_ritmo: 'Controlar la duración y velocidad evita transiciones bruscas o movimientos poco naturales.',
        estilo_visual: 'Define el acabado cinematográfico o animado para unificar toda la secuencia.',
        consistencia_personaje: 'Fijar rasgos clave evita que los personajes o prendas cambien de aspecto durante el clip.',
        tipo_audio: 'Aclarar si buscas música, voz o efecto sonoro ajusta la estructura y el formato del resultado.',
        genero_emocion: 'Indicar el estilo o emoción guía la armonía, la energía y la expresividad del audio.',
        tempo_velocidad: 'El tempo (BPM) o velocidad de locución controla el ritmo y la intensidad de la pista.',
        instrumentacion_timbre: 'Especificar instrumentos o timbre vocal define la textura sonora exacta.',
        estructura_temporal: 'Organizar introducción, desarrollo y cierre evita cortes bruscos o repeticiones.',
        contexto_dataset: 'Explicar qué representan los datos ayuda a la IA a interpretar correctamente métricas y registros.',
        esquema_columnas: 'Conocer los nombres reales de columnas o tablas evita que la IA invente campos inexistentes.',
        objetivo_analisis: 'Concretar la métrica o limpieza necesaria orienta las fórmulas o consultas hacia el cálculo exacto.',
        formato_salida: 'Indicar SQL, Python, Excel o tabla entrega la solución lista para ejecutar en tu herramienta.',
        reglas_validacion: 'Definir cómo tratar nulos o duplicados previene errores silenciosos en los totales.',
        lenguaje_version: 'Indicar lenguaje y versión exacta evita sintaxis incompatible con tu proyecto.',
        contexto_entorno: 'Explicar dónde encaja el código ayuda a respetar las convenciones de tu arquitectura.',
        entrada_esperada: 'Precisar qué datos recibe el código garantiza contratos de tipos claros.',
        logica_requisitos: 'Detallar el comportamiento esperado traduce tu necesidad en reglas concretas.',
        manejo_errores: 'Definir cómo responder ante fallos produce código más seguro y estable.',
        restricciones_rendimiento: 'Marcar límites de dependencias o recursos evita soluciones pesadas o innecesarias.',
        casos_prueba: 'Aportar casos límite ayuda a verificar que el código funciona en escenarios reales.',
        vision_producto: 'Resumir el problema y los usuarios da coherencia a todas las pantallas de la app.',
        arquitectura_ui: 'Definir vistas y navegación ordena la interfaz antes de generar código.',
        design_system: 'Concretar paleta, tipografía y modo oscuro unifica el acabado visual de la aplicación.',
        funcionalidades_clave: 'Priorizar las acciones esenciales evita que se añadan funciones que no necesitas.',
        flujo_usuario: 'Explicar el recorrido paso a paso asegura que no falten estados intermedios.',
        preparacion_backend: 'Definir qué datos deben persistir facilita conectar la interfaz con tu servidor o base de datos.',
      };
      const PARAM_HELP = { ...LEGACY_PARAM_HELP, ...(PROMPT_CONFIG.paramHelp || {}) };

      function renderQuestions(data) {
        show(el.rPanel, false);
        currentQuestions = (data.questions || []).map(q => {
          if (typeof q === 'string') return { apartado: null, pregunta: q, tipo: 'abierta', opciones: [] };
          return {
            apartado: q.apartado || null,
            pregunta: q.pregunta || '',
            tipo: ['unica', 'multiple'].includes(q.tipo) ? q.tipo : 'abierta',
            opciones: Array.isArray(q.opciones) ? q.opciones.map(o => String(o).trim()).filter(Boolean) : [],
          };
        });

        el.qIntro.textContent = data.intro || 'Para afinar tu prompt, cuéntame un poco más';
        el.qForm.replaceChildren();

        const colors = ['c-blue', 'c-red', 'c-yellow', 'c-green'];
        currentQuestions.forEach((q, i) => {
          const wrap = document.createElement('div');
          wrap.className = 'question';

          const mainLabel = document.createElement('label');
          mainLabel.className = 'q-main-label';
          if (q.tipo === 'abierta') mainLabel.htmlFor = 'q' + i;

          if (q.apartado) {
            const badge = document.createElement('span');
            badge.className = 'q-badge ' + colors[i % colors.length];
            badge.textContent = BADGE_LABEL[q.apartado] || SECTION_TITLE[q.apartado] || formatFallbackLabel(q.apartado);
            mainLabel.append(badge);
          }
          const textSpan = document.createElement('span');
          textSpan.textContent = q.pregunta;
          mainLabel.append(textSpan);

          const helpText = q.apartado && PARAM_HELP[q.apartado] ? PARAM_HELP[q.apartado] : '';
          if (helpText) {
            const helpBtn = document.createElement('button');
            helpBtn.type = 'button';
            helpBtn.className = 'q-help-btn';
            helpBtn.textContent = 'i';
            helpBtn.dataset.help = helpText;
            helpBtn.setAttribute('aria-label', 'Más información sobre esta pregunta');
            helpBtn.setAttribute('aria-expanded', 'false');
            mainLabel.append(helpBtn);
          }

          wrap.append(mainLabel);

          if ((q.tipo === 'unica' || q.tipo === 'multiple') && q.opciones.length > 0) {
            const typeHint = document.createElement('small');
            typeHint.className = 'q-type-hint';
            typeHint.textContent = q.tipo === 'unica' ? 'Elige una opción' : 'Puedes elegir varias opciones';
            wrap.append(typeHint);

            const optContainer = document.createElement('div');
            optContainer.className = `q-options q-tipo-${q.tipo}`;
            const groupName = `q_opt_${i}`;
            const inputType = q.tipo === 'unica' ? 'radio' : 'checkbox';

            const customWrap = document.createElement('div');
            customWrap.className = 'q-custom-wrap';
            customWrap.hidden = true;
            const customInput = document.createElement('input');
            customInput.type = 'text';
            customInput.placeholder = 'Escribe tu respuesta personalizada...';
            customWrap.append(customInput);

            const updateSelectedClasses = () => {
              optContainer.querySelectorAll('.q-option').forEach(label => {
                const inp = label.querySelector('.q-opt-input');
                label.classList.toggle('selected', Boolean(inp && inp.checked));
              });
            };

            q.opciones.forEach((opText, opIdx) => {
              const label = document.createElement('label');
              label.className = 'q-option';
              const input = document.createElement('input');
              input.type = inputType;
              input.name = groupName;
              input.value = opText;
              input.className = 'q-opt-input';
              input.addEventListener('change', () => {
                if (q.tipo === 'unica' && otherInput.checked) {
                  otherInput.checked = false;
                  customWrap.hidden = true;
                }
                updateSelectedClasses();
              });
              const indicator = document.createElement('span');
              indicator.className = 'q-opt-indicator';
              const text = document.createElement('span');
              text.className = 'q-opt-text';
              text.textContent = opText;
              label.append(input, indicator, text);
              optContainer.append(label);
            });

            const otherLabel = document.createElement('label');
            otherLabel.className = 'q-option q-opt-other';
            const otherInput = document.createElement('input');
            otherInput.type = inputType;
            otherInput.name = groupName;
            otherInput.value = '__custom__';
            otherInput.className = 'q-opt-input q-opt-other-input';
            otherInput.addEventListener('change', () => {
              if (otherInput.checked) {
                customWrap.hidden = false;
                customInput.focus();
              } else {
                customWrap.hidden = true;
              }
              updateSelectedClasses();
            });
            customInput.addEventListener('input', () => {
              if (!otherInput.checked) {
                otherInput.checked = true;
                updateSelectedClasses();
              }
            });
            const otherIndicator = document.createElement('span');
            otherIndicator.className = 'q-opt-indicator';
            const otherTextSpan = document.createElement('span');
            otherTextSpan.className = 'q-opt-text';
            otherTextSpan.textContent = '+ Otra respuesta...';
            otherLabel.append(otherInput, otherIndicator, otherTextSpan);
            optContainer.append(otherLabel);
            wrap.append(optContainer, customWrap);
          } else {
            const input = document.createElement('input');
            input.type = 'text';
            input.id = 'q' + i;
            input.autocomplete = 'off';
            input.maxLength = 500;
            wrap.append(input);
          }

          el.qForm.append(wrap);
        });

        show(el.qPanel, true);
        const firstInp = el.qForm.querySelector('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"])');
        firstInp?.focus();
        setTimeout(() => {
          el.qPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 60);
      }

      function collectAnswers() {
        const lines = currentQuestions.map((q, i) => {
          let ansText = '';
          if (q.tipo === 'unica' || q.tipo === 'multiple') {
            const groupName = `q_opt_${i}`;
            const checkedInputs = Array.from(el.qForm.querySelectorAll(`input[name="${groupName}"]:checked`));
            const hasCustom = checkedInputs.some(inp => inp.value === '__custom__');
            const customVal = (el.qForm.querySelectorAll('.q-custom-wrap input')[i]?.value || '').trim();
            const selectedOps = checkedInputs.filter(inp => inp.value !== '__custom__').map(inp => inp.value);
            if (q.tipo === 'unica') {
              ansText = hasCustom && customVal ? customVal : (selectedOps[0] || '');
            } else {
              if (hasCustom && customVal) selectedOps.push(customVal);
              ansText = selectedOps.join(', ');
            }
          } else {
            ansText = (host.querySelector('#q' + i)?.value || '').trim();
          }
          return `${i + 1}. ${SECTION_TITLE[q.apartado] ? '[' + SECTION_TITLE[q.apartado] + '] ' : ''}${q.pregunta}\n   Respuesta: ${ansText || '(sin respuesta, decide tú lo más razonable)'}`;
        });
        return 'Mis respuestas a tus preguntas:\n' + lines.join('\n');
      }

      function submitAnswers(skip = false) {
        messages.push({ role: 'user', content: skip ? 'Prefiero no responder. Genera el prompt final con lo que ya sabes.' : collectAnswers() });
        callApi(skip || rounds >= MAX_ROUNDS, currentCategory, currentModality);
      }

      function assemble(p, tipo = currentCategory, mod = currentModality) {
        const catKey = resolveCategoryKey(tipo || p.tipo_salida);
        const cat = CATEGORIES[catKey] || Object.values(CATEGORIES)[0];
        const modObj = getActiveModalityObj(catKey, mod || p.modalidad);
        const sections = (modObj && Array.isArray(modObj.sections) && modObj.sections.length)
          ? modObj.sections
          : (cat?.sections || []);
        const parts = [];
        const usedKeys = new Set(['tipo_salida', 'necesita_fuentes', 'categoria', 'modalidad']);

        sections.forEach(([key, title]) => {
          const val = (p[key] || '').trim();
          if (val) {
            parts.push(`## ${title}\n${val}`);
            usedKeys.add(key);
          }
        });

        Object.entries(p).forEach(([key, val]) => {
          if (usedKeys.has(key)) return;
          if (typeof val === 'string' && val.trim()) {
            const title = SECTION_TITLE[key] || formatFallbackLabel(key);
            parts.push(`## ${title}\n${val.trim()}`);
          }
        });

        return parts.join('\n\n');
      }

      function renderResult(p, tipo = currentCategory, mod = currentModality) {
        show(el.qPanel, false);
        el.output.value = assemble(p, tipo, mod);
        show(el.rPanel, true);
        el.output.focus();
        buildAiLinks(tipo, Boolean(p.necesita_fuentes), mod);
        saveCurrent(tipo, Boolean(p.necesita_fuentes));
        setTimeout(() => {
          el.rPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 60);
      }

      async function copyText(text) {
        try { await navigator.clipboard.writeText(text); return true; }
        catch {
          const ta = document.createElement('textarea');
          ta.value = text; ta.style.cssText = 'position:fixed;opacity:0;';
          document.body.append(ta);
          ta.select();
          let ok = false;
          try { ok = document.execCommand('copy'); } catch {}
          ta.remove();
          return ok;
        }
      }

      function flash(btn, msg) {
        const old = btn.dataset.label || btn.textContent; btn.dataset.label = old;
        btn.textContent = msg; setTimeout(() => { btn.textContent = old; }, 1600);
      }

      function makeAiLink(ai, text, cls) {
        const a = document.createElement('a');
        const baseUrl = ai.url || 'https://chatgpt.com';
        const param = TOOL_URL_PARAMS[ai.code] || '';
        a.textContent = text; a.href = baseUrl; a.target = '_blank'; a.rel = 'noopener noreferrer';
        if (cls) a.className = cls;
        a.title = `Copia el prompt y abre ${ai.name}`;
        a.addEventListener('click', () => {
          const prompt = el.output.value.trim();
          copyText(prompt);
          const enc = encodeURIComponent(prompt);
          a.href = (param && enc.length <= 1800) ? `${baseUrl}?${param}=${enc}` : baseUrl;
        });
        return a;
      }

      function buildAiLinks(tipo, fuentes = false, mod = currentModality) {
        const catKey = resolveCategoryKey(tipo);
        show(el.imgNote, catKey === 'image');
        const cat = CATEGORIES[catKey];
        const modObj = getActiveModalityObj(catKey, mod);
        const tools = (modObj && Array.isArray(modObj.aiTools) && modObj.aiTools.length)
          ? modObj.aiTools
          : (cat?.aiTools || []);

        const top = tools.slice(0, 3);
        const rest = tools.slice(3);
        const colors = ['blue', 'red', 'yellow'];
        el.recList.replaceChildren();
        top.forEach((ai, i) => {
          const li = document.createElement('li'); li.className = 'rec-item c-' + colors[i];
          const num = document.createElement('span'); num.className = 'rec-num'; num.textContent = String(i + 1);
          const body = document.createElement('div'); body.className = 'rec-body';
          const head = document.createElement('div'); head.className = 'rec-head';
          const name = document.createElement('strong'); name.textContent = ai.name; head.append(name);
          if (i === 0) {
            const tag = document.createElement('span'); tag.className = 'rec-star'; tag.textContent = 'Recomendada'; head.append(tag);
          }
          const reason = document.createElement('p');
          reason.textContent = ai.note || ai.description || '';
          body.append(head, reason);
          const open = makeAiLink(ai, 'Abrir', 'rec-open');
          open.setAttribute('aria-label', `Copiar el prompt y abrir ${ai.name}`);
          li.append(num, body, open);
          el.recList.append(li);
        });
        el.recOthers.replaceChildren();
        if (rest.length) {
          const g = document.createElement('div'); g.className = 'rec-group';
          const r = document.createElement('p'); r.className = 'rec-reason'; r.textContent = 'Otras herramientas recomendadas para esta categoría:';
          const list = document.createElement('div'); list.className = 'ia-list';
          rest.forEach(ai => list.append(makeAiLink(ai, ai.name)));
          g.append(r, list);
          el.recOthers.append(g);
        }
        el.recMore.hidden = rest.length === 0;
        el.recMore.open = false;
        el.recNote.textContent = fuentes
          ? 'Esta tarea requiere información factual: recuerda verificar fuentes y datos recientes en la IA elegida.'
          : 'Recomendaciones cargadas desde la metodología oficial de Promptiful.';
      }

      // Guardar en historial (se ejecuta silenciosamente en segundo plano en ambas vistas)
      async function hApi(body) {
        if (!PF.history) return { ok: false };
        const res = await fetch(PF.history, body
          ? { method: 'POST', headers: pfHeaders(), body: JSON.stringify(body) }
          : { method: 'GET', headers: pfHeaders(false) });
        if (res.status === 403) throw new Error(CSRF_MSG);
        const json = await res.json();
        if (!res.ok || !json.ok) throw new Error(json.error || 'Error en el historial.');
        return json;
      }
      async function mutate(body) {
        try {
          const j = await hApi(body);
          if (showHistory && j) {
            if (typeof j.history_max === 'number') PF.historyMax = j.history_max;
            if (j.items) { historyItems = j.items; renderHistory(); }
            else { renderHistoryQuota(); }
          }
          return j;
        } catch { return null; }
      }
      async function saveCurrent(tipo, fuentes = false) {
        if (!currentRequest) return;
        const prompt = el.output.value;
        if (currentId) { await mutate({ action: 'update', id: currentId, prompt, messages }); return; }
        if (Number(PF.historyMax ?? 0) <= 0) return;
        const myGen = gen;
        const j = await mutate({ action: 'add', request: currentRequest, prompt, type: tipo || 'otro', fuentes, messages });
        if (j && j.id && myGen === gen) currentId = j.id;
      }

      // Historial lateral (solo se inicializa si showHistory === true)
      const TYPE_LABEL = {
        text: 'Texto', image: 'Imagen', video: 'Vídeo', audio_music: 'Audio/Música', data_sql: 'Datos/SQL', code: 'Código', project_app: 'Proyecto/App',
        texto: 'Texto', imagen: 'Imagen', audio: 'Audio', datos: 'Datos', codigo: 'Código', proyecto: 'Proyecto', otro: 'Otro',
      };
      const svgIcon = d => `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${d}"/></svg>`;
      const ICON = {
        clock: svgIcon('M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z'),
        starOn: svgIcon('M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z'),
        starOff: svgIcon('M22 9.24l-7.19-.62L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27 18.18 21l-1.63-7.03L22 9.24zM12 15.4l-3.76 2.27 1-4.28-3.32-2.88 4.38-.38L12 6.1l1.71 4.04 4.38.38-3.32 2.88 1 4.28L12 15.4z'),
        copy: svgIcon('M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z'),
        edit: svgIcon('M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a.996.996 0 0 0 0-1.41l-2.34-2.34a.996.996 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z'),
        trash: svgIcon('M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z'),
      };
      const norm = t => (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
      const mqMobile = window.matchMedia('(max-width: 700px)');

      let historyItems = [];
      let editingId = null;
      let sugItems = [], sugActive = -1;

      let editTimer = null;
      el.output.addEventListener('input', () => {
        if (!currentId) return;
        clearTimeout(editTimer);
        const id = currentId;
        editTimer = setTimeout(() => { if (id === currentId) mutate({ action: 'update', id, prompt: el.output.value }); }, 900);
      });

      function groupOf(ts) {
        const now = new Date(), day = 86400000;
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();
        const t = ts * 1000;
        if (t >= today) return 'Hoy';
        if (t >= today - day) return 'Ayer';
        if (t >= today - 7 * day) return 'Últimos 7 días';
        return 'Anteriores';
      }

      function fmtDate(ts) {
        const d = new Date(ts * 1000);
        return groupOf(ts) === 'Hoy'
          ? d.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
          : d.toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
      }

      function iconBtn(label, html, onClick, cls = '') {
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'icon-btn ' + cls; b.title = label; b.setAttribute('aria-label', label);
        b.innerHTML = html;
        b.addEventListener('click', e => { e.stopPropagation(); onClick(b); });
        return b;
      }

      async function openEntry(id) {
        let item;
        try { item = (await hApi({ action: 'get', id })).item; }
        catch { showError('No se pudo abrir ese prompt.'); return; }
        gen++;
        messages = Array.isArray(item.messages) ? item.messages : [];
        rounds = MAX_ROUNDS; currentQuestions = [];
        currentId = item.id; currentRequest = item.request;
        el.basic.value = item.request; autoGrow();
        showError(''); show(el.qPanel, false); show(el.hint, false);
        document.body.classList.add('has-output');
        host.classList.add('has-output');
        el.output.value = item.prompt;
        show(el.rPanel, true);
        buildAiLinks(item.type, !!item.fuentes);
        hideSuggest();
        if (showHistory && mqMobile.matches) {
          el.sidebar?.classList.remove('open');
          document.body.classList.remove('side-open');
          $('sideToggle')?.setAttribute('aria-expanded', 'false');
        }
        el.rPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }

      function historyRow(it) {
        const row = document.createElement('div'); row.className = 'h-item';
        if (editingId === it.id) {
          const input = document.createElement('input');
          input.type = 'text'; input.className = 'h-edit'; input.value = it.title || it.request || ''; input.maxLength = 120;
          input.setAttribute('aria-label', 'Nuevo título');
          let done = false;
          const finish = save => {
            if (done) return; done = true; editingId = null;
            const v = input.value.trim();
            if (save && v && v !== it.title) mutate({ action: 'update', id: it.id, title: v }); else renderHistory();
          };
          input.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); finish(true); }
            else if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); finish(false); }
          });
          input.addEventListener('blur', () => finish(true));
          row.append(input);
          setTimeout(() => { input.focus(); input.select(); });
          return row;
        }
        const main = document.createElement('button'); main.type = 'button'; main.className = 'h-main';
        const title = document.createElement('span'); title.className = 'h-title'; title.textContent = it.title || it.request;
        const meta = document.createElement('span'); meta.className = 'h-meta';
        meta.textContent = `${TYPE_LABEL[it.type] || 'Otro'} · ${fmtDate(it.updated)}`;
        main.append(title, meta);
        main.addEventListener('click', () => openEntry(it.id));
        const actions = document.createElement('div'); actions.className = 'h-actions';
        actions.append(
          iconBtn(it.fav ? 'Quitar de favoritos' : 'Marcar como favorito', it.fav ? ICON.starOn : ICON.starOff,
            () => mutate({ action: 'update', id: it.id, fav: !it.fav }), it.fav ? 'on' : ''),
          iconBtn('Copiar prompt', ICON.copy, async b => {
            if (await copyText(it.prompt)) { b.classList.add('ok'); setTimeout(() => b.classList.remove('ok'), 1200); }
          }),
          iconBtn('Renombrar', ICON.edit, () => { editingId = it.id; renderHistory(); }),
          iconBtn('Borrar', ICON.trash, () => { if (confirm('¿Borrar este prompt del historial?')) mutate({ action: 'delete', id: it.id }); })
        );
        row.append(main, actions);
        return row;
      }

      function renderHistoryQuota() {
        const qEl = $('historyQuota');
        const histMaxEl = $('histMax');
        const max = Number(PF.historyMax ?? 0);
        if (histMaxEl) histMaxEl.textContent = String(max);
        if (!qEl) return;
        const used = historyItems.length;
        if (max <= 0) {
          qEl.classList.add('low');
          qEl.textContent = 'Guardado en historial desactivado (límite: 0).';
          return;
        }
        if (used >= max) {
          qEl.classList.add('low');
          qEl.textContent = `Historial lleno (${used} de ${max}). Los nuevos prompts sustituirán al más antiguo no favorito.`;
          return;
        }
        const rem = Math.max(0, max - used);
        qEl.classList.toggle('low', rem === 1);
        qEl.textContent = `Te quedan ${rem} de ${max} espacios en el historial (${used} guardados).`;
      }

      function renderHistory() {
        if (!showHistory || !el.sidebar) return;
        renderHistoryQuota();
        const list = $('historyList');
        const searchInp = $('historySearch');
        const clearBtn = $('historyClear');
        if (!list) return;
        const q = norm((searchInp?.value || '').trim());
        if (clearBtn) clearBtn.hidden = !historyItems.length;
        const items = historyItems.filter(it => !q || norm(`${it.title} ${it.request} ${it.prompt}`).includes(q));
        list.replaceChildren();
        if (!items.length) {
          const p = document.createElement('p'); p.className = 'h-empty';
          p.textContent = historyItems.length ? 'Sin resultados.' : 'Aún no hay prompts guardados. Los que generes aparecerán aquí.';
          list.append(p); return;
        }
        const groups = new Map();
        items.forEach(it => {
          const g = it.fav ? 'Favoritos' : groupOf(it.updated);
          if (!groups.has(g)) groups.set(g, []);
          groups.get(g).push(it);
        });
        ['Favoritos', 'Hoy', 'Ayer', 'Últimos 7 días', 'Anteriores'].forEach(g => {
          if (!groups.has(g)) return;
          const h = document.createElement('h3'); h.className = 'h-group'; h.textContent = g; list.append(h);
          groups.get(g).forEach(it => list.append(historyRow(it)));
        });
      }

      function initHistory() {
        if (!showHistory || !el.sidebar) return;
        const toggle = $('sideToggle'), scrim = $('sideScrim');
        const setSidebar = (open, persist = true) => {
          el.sidebar.classList.toggle('open', open);
          document.body.classList.toggle('side-open', open);
          const label = open ? 'Cerrar historial' : 'Abrir historial';
          if (toggle) {
            toggle.setAttribute('aria-expanded', String(open));
            toggle.title = label;
            toggle.setAttribute('aria-label', label);
          }
          if (open) { editingId = null; renderHistory(); hApi().then(j => { if (j) { if (typeof j.history_max === 'number') PF.historyMax = j.history_max; if (j.items) historyItems = j.items; renderHistory(); } }).catch(() => {}); }
          if (persist) { try { localStorage.setItem('pf_side', open ? '1' : '0'); } catch {} }
        };
        toggle?.addEventListener('click', () => setSidebar(!el.sidebar.classList.contains('open')));
        scrim?.addEventListener('click', () => setSidebar(false));
        document.addEventListener('keydown', e => {
          if (e.key === 'Escape' && el.sidebar.classList.contains('open') && el.sidebar.contains(document.activeElement)) setSidebar(false);
        });
        let startOpen = false;
        try { startOpen = localStorage.getItem('pf_side') === '1'; } catch {}
        setSidebar(startOpen && !mqMobile.matches, false);
        $('historySearch')?.addEventListener('input', renderHistory);
        $('historyClear')?.addEventListener('click', () => {
          if (confirm('¿Borrar TODO el historial, incluidos los favoritos? No se puede deshacer.')) mutate({ action: 'clear' });
        });
        const histMax = $('histMax');
        if (histMax && PF.historyMax !== undefined && PF.historyMax !== null) histMax.textContent = PF.historyMax;
        renderHistoryQuota();
        hApi().then(j => {
          if (!j) return;
          if (typeof j.history_max === 'number') PF.historyMax = j.history_max;
          if (j.items) historyItems = j.items;
          renderHistory();
        }).catch(() => {});
      }

      // Diálogos informativos
      function wireDialog(dlgId, openId, closeId) {
        const dlg = $(dlgId), openBtn = $(openId), closeBtn = $(closeId);
        if (!dlg || !openBtn) return;
        openBtn.addEventListener('click', () => dlg.showModal());
        closeBtn?.addEventListener('click', () => dlg.close());
        dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
      }
      if (showTopbar) {
        wireDialog('helpDialog', 'helpLink', 'helpClose');

        const adminToggle = $('adminNavToggle');
        const adminClose = $('adminNavClose');
        const adminDrawer = $('adminDrawer');
        const adminScrim = $('adminNavScrim');
        const helpMobile = $('helpLinkMobile');
        if (adminToggle && adminDrawer && adminScrim) {
          function setAdminNavOpen(open) {
            adminDrawer.classList.toggle('open', open);
            adminScrim.classList.toggle('open', open);
            document.body.classList.toggle('admin-nav-open', open);
            adminDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            adminToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            adminToggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
            if (open && adminClose) adminClose.focus();
          }
          adminToggle.addEventListener('click', () => setAdminNavOpen(!adminDrawer.classList.contains('open')));
          adminClose?.addEventListener('click', () => { setAdminNavOpen(false); adminToggle.focus(); });
          adminScrim.addEventListener('click', () => setAdminNavOpen(false));
          adminDrawer.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setAdminNavOpen(false)));
          helpMobile?.addEventListener('click', () => {
            setAdminNavOpen(false);
            $('helpLink')?.click();
          });
          document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && adminDrawer.classList.contains('open')) {
              setAdminNavOpen(false);
              adminToggle.focus();
            }
          });
          window.matchMedia('(min-width: 961px)').addEventListener('change', e => {
            if (e.matches) setAdminNavOpen(false);
          });
        }

        const userBtn = $('userMenuBtn');
        const userDrop = $('userMenuDropdown');
        if (userBtn && userDrop) {
          function setUserOpen(open) {
            userDrop.hidden = !open;
            userBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
          }
          userBtn.addEventListener('click', e => {
            e.stopPropagation();
            setUserOpen(userDrop.hidden);
          });
          document.addEventListener('click', e => {
            if (!userDrop.hidden && !userDrop.contains(e.target) && e.target !== userBtn) {
              setUserOpen(false);
            }
          });
          document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !userDrop.hidden) {
              setUserOpen(false);
              userBtn.focus();
            }
          });
        }
      }

      // Sugerencias
      function hideSuggest() { if (el.suggest) { el.suggest.hidden = true; el.searchWrap?.classList.remove('open'); } }

      // Eventos de inicio y respuesta
      function start() {
        const text = el.basic.value.trim();
        if (!text) { el.basic.focus(); return; }
        messages = []; rounds = 0;
        currentId = null; currentRequest = text; gen++;
        hideSuggest();
        show(el.qPanel, false); show(el.rPanel, false);
        messages.push({ role: 'user', content: 'Petición del usuario: ' + text });
        callApi(false, null);
      }

      el.form.addEventListener('submit', e => { e.preventDefault(); start(); });
      el.improve.addEventListener('click', start);
      el.reset.addEventListener('click', resetAll);
      el.basic.addEventListener('input', autoGrow);

      if (el.brand) {
        el.brand.addEventListener('click', e => {
          if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
          e.preventDefault();
          resetAll();
          window.scrollTo(0, 0);
        });
      }

      el.send.addEventListener('click', () => submitAnswers(false));
      el.skip.addEventListener('click', () => submitAnswers(true));
      el.qForm.addEventListener('submit', e => { e.preventDefault(); submitAnswers(false); });
      el.copy.addEventListener('click', async () => flash(el.copy, (await copyText(el.output.value)) ? '¡Copiado!' : 'No se pudo copiar'));
      el.regen.addEventListener('click', () => {
        messages.push({ role: 'user', content: 'Genera otra versión distinta y mejorada del prompt final.' });
        callApi(true, currentCategory, currentModality);
      });

      initCategoryMenu();
      // Tooltips flotantes para iconos (i) de las preguntas dinámicas
      (() => {
        const qTip = $('qHelpTooltip');
        if (!qTip) return;
        let activeBtn = null;
        let pinned = false;
        let hideTimer = null;

        function pos(btn) {
          const rect = btn.getBoundingClientRect();
          qTip.style.left = '0px';
          qTip.style.top = '0px';
          const tr = qTip.getBoundingClientRect();
          const pad = 12;
          let left = rect.left + (rect.width - tr.width) / 2;
          left = Math.max(pad, Math.min(left, window.innerWidth - tr.width - pad));
          let top = rect.bottom + 8;
          if (top + tr.height > window.innerHeight - pad && rect.top - tr.height - 8 >= pad) {
            top = rect.top - tr.height - 8;
          }
          qTip.style.left = Math.round(left) + 'px';
          qTip.style.top = Math.round(top) + 'px';
        }
        function openTip(btn, pin = false) {
          const txt = btn.dataset.help || '';
          if (!txt) return;
          clearTimeout(hideTimer);
          if (activeBtn && activeBtn !== btn) activeBtn.setAttribute('aria-expanded', 'false');
          activeBtn = btn;
          pinned = pin || pinned;
          qTip.textContent = txt;
          qTip.hidden = false;
          btn.setAttribute('aria-expanded', 'true');
          pos(btn);
        }
        function closeTip(force = false) {
          if (pinned && !force) return;
          clearTimeout(hideTimer);
          if (activeBtn) activeBtn.setAttribute('aria-expanded', 'false');
          activeBtn = null;
          pinned = false;
          qTip.hidden = true;
        }
        function delayClose() {
          if (pinned) return;
          clearTimeout(hideTimer);
          hideTimer = setTimeout(() => closeTip(false), 120);
        }

        host.addEventListener('mouseover', e => {
          const btn = e.target.closest('.q-help-btn');
          if (btn && !pinned) openTip(btn, false);
        });
        host.addEventListener('mouseout', e => {
          const btn = e.target.closest('.q-help-btn');
          if (btn && !qTip.contains(e.relatedTarget)) delayClose();
        });
        qTip.addEventListener('mouseenter', () => clearTimeout(hideTimer));
        qTip.addEventListener('mouseleave', () => delayClose());
        host.addEventListener('focusin', e => {
          const btn = e.target.closest('.q-help-btn');
          if (btn) openTip(btn, false);
        });
        host.addEventListener('focusout', e => {
          const btn = e.target.closest('.q-help-btn');
          if (btn && !pinned) delayClose();
        });
        host.addEventListener('click', e => {
          const btn = e.target.closest('.q-help-btn');
          if (btn) {
            e.preventDefault();
            e.stopPropagation();
            if (activeBtn === btn && pinned && !qTip.hidden) closeTip(true);
            else { pinned = false; openTip(btn, true); }
            return;
          }
          if (!qTip.contains(e.target)) closeTip(true);
        });
        document.addEventListener('click', e => {
          if (!host.contains(e.target)) closeTip(true);
        });
        document.addEventListener('keydown', e => {
          if (e.key === 'Escape' && !qTip.hidden) {
            const prev = activeBtn;
            closeTip(true);
            prev?.focus();
          }
        });
        window.addEventListener('scroll', () => { if (!qTip.hidden && activeBtn) pos(activeBtn); }, true);
        window.addEventListener('resize', () => { if (!qTip.hidden && activeBtn) pos(activeBtn); });
      })();

      updateCategoryUI();
      renderQuota(PF.quota);
      if (showHistory) initHistory();

      // Tour guiado de primera vez (solo usuarios registrados con rol 'user')
      (function initTour() {
        if (!showTopbar || PF.userRole !== 'user') return;

        const spot = document.createElement('div');
        spot.className = 'pf-tour-spot';
        spot.hidden = true;

        const card = document.createElement('div');
        card.className = 'pf-tour-card';
        card.setAttribute('role', 'dialog');
        card.setAttribute('aria-modal', 'true');
        card.hidden = true;
        card.innerHTML = `
          <div class="pf-tour-step" id="pfTourStep"></div>
          <h3 id="pfTourTitle"></h3>
          <p id="pfTourBody"></p>
          <div class="pf-tour-actions">
            <button type="button" class="pf-tour-skip" id="pfTourSkip">Saltar guía</button>
            <div class="pf-tour-nav">
              <button type="button" class="pf-tour-btn" id="pfTourPrev">Anterior</button>
              <button type="button" class="pf-tour-btn primary" id="pfTourNext">Siguiente</button>
            </div>
          </div>
        `;
        document.body.append(spot, card);

        const steps = [
          {
            target: () => $('searchWrap'),
            title: '1. Escribe tu idea con tus palabras',
            body: 'Cuéntale a Promptiful lo que necesitas (un post, una imagen, código, datos...). No hace falta saber de prompt engineering.',
          },
          {
            target: () => $('mainActions'),
            title: '2. Mejora tu prompt paso a paso',
            body: 'Pulsa «Mejorar prompt» para que la IA te haga unas preguntas rápidas con chips y construya el prompt profesional.',
          },
          {
            target: () => $('quotaLine'),
            title: '3. Tus generaciones disponibles',
            body: 'Aquí verás siempre cuántas generaciones te quedan en tu periodo actual.',
          },
          {
            target: () => $('sideToggle'),
            title: '4. Tu historial y favoritos',
            body: 'Abre este panel lateral en cualquier momento para recuperar prompts anteriores, buscarlos o marcarlos como favoritos.',
          },
          {
            target: () => {
              const btn = $('userMenuBtn');
              if (btn && btn.offsetParent !== null) return btn;
              return $('adminNavToggle');
            },
            title: '5. Tu perfil y cuenta',
            body: 'Desde aquí puedes acceder a Mi perfil, cambiar tu correo o contraseña, repetir esta guía o cerrar sesión.',
          },
        ];

        let idx = 0;
        let active = false;
        const stepEl = card.querySelector('#pfTourStep');
        const titleEl = card.querySelector('#pfTourTitle');
        const bodyEl = card.querySelector('#pfTourBody');
        const prevBtn = card.querySelector('#pfTourPrev');
        const nextBtn = card.querySelector('#pfTourNext');
        const skipBtn = card.querySelector('#pfTourSkip');

        function positionStep() {
          if (!active) return;
          const s = steps[idx];
          const target = s.target();
          if (!target) return;
          const rect = target.getBoundingClientRect();
          const pad = 6;
          spot.style.top = Math.max(4, rect.top - pad) + 'px';
          spot.style.left = Math.max(4, rect.left - pad) + 'px';
          spot.style.width = Math.min(window.innerWidth - 8, rect.width + pad * 2) + 'px';
          spot.style.height = (rect.height + pad * 2) + 'px';

          const cRect = card.getBoundingClientRect();
          const margin = 12;
          let top = rect.bottom + 14;
          if (top + cRect.height > window.innerHeight - margin) {
            top = Math.max(margin, rect.top - cRect.height - 14);
          }
          let left = rect.left;
          if (left + cRect.width > window.innerWidth - margin) {
            left = window.innerWidth - cRect.width - margin;
          }
          card.style.top = Math.round(top) + 'px';
          card.style.left = Math.round(Math.max(margin, left)) + 'px';
        }

        function renderStep() {
          const s = steps[idx];
          const target = s.target();
          if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
          stepEl.textContent = `Paso ${idx + 1} de ${steps.length}`;
          titleEl.textContent = s.title;
          bodyEl.textContent = s.body;
          prevBtn.hidden = idx === 0;
          nextBtn.textContent = idx === steps.length - 1 ? 'Finalizar' : 'Siguiente';
          spot.hidden = false;
          card.hidden = false;
          requestAnimationFrame(positionStep);
        }

        async function markCompleted() {
          if (!PF.tourCompleteUrl) return;
          try {
            const res = await fetch(PF.tourCompleteUrl, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', [PF.csrfHeader]: PF.csrf },
              body: '{}',
            });
            const data = await res.json().catch(() => ({}));
            if (data.csrf) PF.csrf = data.csrf;
            PF.showTour = false;
          } catch (_) {}
        }

        function closeTour(persist) {
          active = false;
          spot.hidden = true;
          card.hidden = true;
          if (persist) markCompleted();
        }

        function startTour() {
          idx = 0;
          active = true;
          const userDrop = $('userMenuDropdown');
          const userBtn = $('userMenuBtn');
          if (userDrop && !userDrop.hidden) {
            userDrop.hidden = true;
            userBtn?.setAttribute('aria-expanded', 'false');
          }
          renderStep();
        }

        prevBtn.addEventListener('click', () => {
          if (idx > 0) { idx--; renderStep(); }
        });
        nextBtn.addEventListener('click', () => {
          if (idx < steps.length - 1) { idx++; renderStep(); }
          else closeTour(true);
        });
        skipBtn.addEventListener('click', () => closeTour(true));
        document.addEventListener('keydown', e => {
          if (e.key === 'Escape' && active) closeTour(true);
        });
        window.addEventListener('resize', positionStep);
        window.addEventListener('scroll', positionStep, true);

        $('startTourBtn')?.addEventListener('click', startTour);
        $('startTourBtnMobile')?.addEventListener('click', () => {
          $('adminNavClose')?.click();
          startTour();
        });

        const forceTour = new URLSearchParams(window.location.search).get('tour') === '1';
        if (PF.showTour || forceTour) {
          if (forceTour) {
            try {
              const u = new URL(window.location.href);
              u.searchParams.delete('tour');
              history.replaceState(null, '', u.toString());
            } catch (_) {}
          }
          setTimeout(startTour, 250);
        }
      })();

      // Recoger idea desde landing si se navega a /app
      if (!viewLimit) {
        try {
          const idea = sessionStorage.getItem('pf_idea');
          if (idea) {
            sessionStorage.removeItem('pf_idea');
            el.basic.value = idea.slice(0, 1500);
            autoGrow();
            start();
          }
        } catch (_) {}
      }
    }
  }
  customElements.define('promptiful-tool', PromptifulTool);
}
</script>
