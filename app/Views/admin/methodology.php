<?php
/**
 * Panel CRUD de superadmin para la metodología oficial de Promptiful (/admin/methodology).
 *
 * @var list<array<string,mixed>> $categories
 * @var list<array<string,mixed>> $modalities
 * @var list<array<string,mixed>> $parameters
 * @var list<array<string,mixed>> $rules
 * @var list<array<string,mixed>> $aiTools
 * @var list<array<string,mixed>> $relations
 * @var string $userEmail
 * @var string $adminUrl
 * @var string $usersUrl
 * @var string $analyticsUrl
 * @var string $methodologyUrl
 * @var int    $recentRegCount
 * @var string $logoutUrl
 * @var string $csrf
 * @var string $csrfHeader
 * @var array<string,list<string>> $enums
 */
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - Metodología</title>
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
  .top-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
  .btn-link { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; background: var(--blue); color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; border: 0; cursor: pointer; }
  .btn-link:hover { background: #3b78e7; }
  .btn-ghost { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; border: 1px solid var(--line); background: var(--chip); color: var(--text); text-decoration: none; font-size: 14px; font-weight: 500; cursor: pointer; }
  .btn-ghost:hover { border-color: var(--blue); }
  .nav-badge { display: inline-grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px; background: var(--green); color: #fff; font-size: 11px; font-weight: 600; }
  .user-email { font-size: 13px; color: var(--muted); }
  .logout-link { font-size: 14px; color: var(--red); text-decoration: none; font-weight: 500; }
  .logout-link:hover { text-decoration: underline; }

  main { width: 100%; max-width: 1080px; margin: 28px auto 48px; padding: 0 24px; flex: 1; }
  h1 { margin: 0 0 6px; font-size: 26px; font-weight: 500; }
  .sub { margin: 0 0 20px; color: var(--muted); font-size: 14.5px; }

  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(155px, 1fr)); gap: 12px; margin-bottom: 22px; }
  .stat-card { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
  .stat-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 4px; }
  .stat-label { font-size: 12.5px; color: var(--muted); }
  .stat-value { font-size: 24px; font-weight: 600; font-family: Outfit, sans-serif; }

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
    padding: 12px 14px; border-bottom: 1px solid var(--line); background: var(--surface);
  }
  .table-head-bar h2 { margin: 0; font-size: 15px; font-weight: 500; }

  .tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
  .tab-btn {
    padding: 8px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--surface);
    color: var(--text); font: 500 13.5px Roboto, Arial, sans-serif; cursor: pointer;
  }
  .tab-btn:hover { border-color: var(--blue); }
  .tab-btn.active { background: var(--blue); border-color: var(--blue); color: #fff; }

  .toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; }
  .filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
  .filters select, .filters input {
    padding: 7px 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--surface);
    color: var(--text); font: 13.5px Roboto, Arial, sans-serif;
  }

  .table-wrap { background: var(--surface); border: 1px solid var(--line); border-radius: 14px; overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px; min-width: 720px; }
  th, td { padding: 10px 12px; border-bottom: 1px solid var(--line); vertical-align: top; }
  th { font-weight: 500; color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .4px; background: var(--chip); }
  tr:last-child td { border-bottom: 0; }
  tr.inactive td { opacity: .55; }

  .pill { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11.5px; font-weight: 500; border: 1px solid var(--line); background: var(--chip); color: var(--muted); }
  .pill.req { background: color-mix(in srgb, var(--red) 14%, transparent); color: var(--red); border-color: color-mix(in srgb, var(--red) 40%, transparent); }
  .pill.cond { background: color-mix(in srgb, var(--yellow) 18%, transparent); color: #9a6d00; border-color: color-mix(in srgb, var(--yellow) 45%, transparent); }
  .pill.on { background: color-mix(in srgb, var(--green) 14%, transparent); color: var(--green); border-color: color-mix(in srgb, var(--green) 40%, transparent); }
  .pill.blue { background: color-mix(in srgb, var(--blue) 14%, transparent); color: var(--blue); border-color: color-mix(in srgb, var(--blue) 40%, transparent); }

  .row-actions { display: flex; flex-wrap: wrap; gap: 6px; }
  .mini-btn {
    padding: 4px 9px; border-radius: 7px; border: 1px solid var(--line); background: var(--chip);
    color: var(--text); font: 500 12px Roboto, Arial, sans-serif; cursor: pointer;
  }
  .mini-btn:hover { border-color: var(--blue); color: var(--blue); }
  .mini-btn.danger:hover { border-color: var(--red); color: var(--red); }
  .mini-btn:disabled { opacity: .35; cursor: not-allowed; }
  .mini-btn:disabled:hover { border-color: var(--line); color: var(--text); }

  .desc-cell { max-width: 360px; color: var(--muted); font-size: 12.5px; line-height: 1.45; }
  .code-tag { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; color: var(--text); }

  dialog.crud-dlg {
    border: 0; padding: 0; border-radius: 16px; width: min(620px, calc(100% - 24px));
    max-height: min(90dvh, 780px); overflow-y: auto;
    background: var(--surface); color: var(--text); box-shadow: 0 16px 48px rgba(0,0,0,.45);
  }
  dialog.crud-dlg::backdrop { background: rgba(32,33,36,.6); backdrop-filter: blur(2px); }
  .dlg-box { padding: 22px 24px; }
  .dlg-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
  .dlg-head h2 { margin: 0; font-size: 20px; font-weight: 500; }
  .dlg-close { width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--line); background: var(--chip); color: var(--muted); font-size: 18px; cursor: pointer; }
  .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
  .form-field { display: flex; flex-direction: column; gap: 5px; }
  .form-field.full { grid-column: 1 / -1; }
  .form-field label { font-size: 12.5px; font-weight: 500; color: var(--muted); }
  .form-field input, .form-field select, .form-field textarea {
    width: 100%; padding: 9px 11px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--bg); color: var(--text); font: 14px Roboto, Arial, sans-serif;
  }
  .form-field textarea { min-height: 78px; resize: vertical; }
  .dlg-error { margin: 12px 0 0; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: var(--red); background: color-mix(in srgb, var(--red) 12%, transparent); }
  .dlg-error[hidden] { display: none; }
  .dlg-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
  .empty-msg { padding: 28px; text-align: center; color: var(--muted); }
  footer { width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted); text-align: center; background: var(--chip); border-top: 1px solid var(--line); }

  @media (max-width: 640px) {
    .form-grid { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<?= view('partials/admin_topbar', [
    'adminUrl'       => $adminUrl,
    'usersUrl'       => $usersUrl,
    'analyticsUrl'   => $analyticsUrl,
    'methodologyUrl' => $methodologyUrl,
    'recentRegCount' => $recentRegCount,
    'userEmail'      => $userEmail,
    'logoutUrl'      => $logoutUrl,
    'activePage'     => 'methodology',
    'badgeTitle'     => 'Registros en las últimas 24h',
]) ?>

<main>
  <h1>Metodología oficial de Promptiful</h1>
  <p class="sub">Administración centralizada de categorías, modalidades, parámetros, reglas particulares, catálogo de IAs y recomendaciones.</p>

  <div class="stats">
    <div class="stat-card">
      <div class="stat-head"><div class="stat-label">Categorías</div><button type="button" class="info-btn" data-info-target="info-m-cat" aria-label="Ver explicación" aria-expanded="false">i</button></div>
      <div class="stat-value"><?= count($categories) ?></div>
      <div class="info-box" id="info-m-cat" hidden>Tipos principales de prompt (Texto, Imagen, Vídeo, etc.). Controlan la clasificación de DeepSeek, Anatomía y Ejemplos de la landing.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head"><div class="stat-label">Modalidades</div><button type="button" class="info-btn" data-info-target="info-m-mod" aria-label="Ver explicación" aria-expanded="false">i</button></div>
      <div class="stat-value"><?= count($modalities) ?></div>
      <div class="info-box" id="info-m-mod" hidden>Subvariantes internas de una categoría (p. ej. Música, Voz y Efectos en Audio/Música) con sus propios parámetros y reglas.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head"><div class="stat-label">Parámetros</div><button type="button" class="info-btn" data-info-target="info-m-par" aria-label="Ver explicación" aria-expanded="false">i</button></div>
      <div class="stat-value"><?= count($parameters) ?></div>
      <div class="info-box" id="info-m-par" hidden>Apartados oficiales que componen cada prompt final y las preguntas dinámicas, con prioridad (<code>required</code>, <code>conditional</code>, <code>optional</code>).</div>
    </div>
    <div class="stat-card">
      <div class="stat-head"><div class="stat-label">Reglas</div><button type="button" class="info-btn" data-info-target="info-m-rul" aria-label="Ver explicación" aria-expanded="false">i</button></div>
      <div class="stat-value"><?= count($rules) ?></div>
      <div class="info-box" id="info-m-rul" hidden>Instrucciones técnicas y de validación inyectadas en el prompt de sistema que guía a DeepSeek por categoría o modalidad.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head"><div class="stat-label">Catálogo IAs</div><button type="button" class="info-btn" data-info-target="info-m-ai" aria-label="Ver explicación" aria-expanded="false">i</button></div>
      <div class="stat-value"><?= count($aiTools) ?></div>
      <div class="info-box" id="info-m-ai" hidden>Listado maestro de herramientas de IA externas disponibles para enlazar en el recomendador tras generar un prompt.</div>
    </div>
    <div class="stat-card">
      <div class="stat-head"><div class="stat-label">Recomendaciones</div><button type="button" class="info-btn" data-info-target="info-m-rec" aria-label="Ver explicación" aria-expanded="false">i</button></div>
      <div class="stat-value"><?= count($relations) ?></div>
      <div class="info-box" id="info-m-rec" hidden>Asignación ordenada de herramientas del catálogo a cada categoría o modalidad, mostrada en la landing y en el resultado final.</div>
    </div>
  </div>

  <div class="tabs" role="tablist" aria-label="Tablas de metodología">
    <button type="button" class="tab-btn active" data-tab="category">Categorías</button>
    <button type="button" class="tab-btn" data-tab="modality">Modalidades</button>
    <button type="button" class="tab-btn" data-tab="parameter">Parámetros</button>
    <button type="button" class="tab-btn" data-tab="rule">Reglas</button>
    <button type="button" class="tab-btn" data-tab="ai_tool">Catálogo IAs</button>
    <button type="button" class="tab-btn" data-tab="recommendation">Recomendaciones</button>
  </div>

  <div class="toolbar">
    <div class="filters" id="filterBar">
      <select id="filterCat" aria-label="Filtrar por categoría">
        <option value="">Todas las categorías</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['code']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <select id="filterMod" aria-label="Filtrar por modalidad">
        <option value="">Todas las modalidades</option>
        <?php foreach ($modalities as $m): ?>
          <option value="<?= (int) $m['id'] ?>"><?= esc($m['name']) ?> (<?= esc($m['code']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <select id="filterPriority" aria-label="Filtrar por prioridad">
        <option value="">Todas las prioridades</option>
        <?php foreach ($enums['priorities'] as $pr): ?>
          <option value="<?= esc($pr, 'attr') ?>"><?= esc($pr) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="search" id="filterSearch" placeholder="Buscar por código, nombre..." aria-label="Buscar">
    </div>
    <button type="button" class="btn-link" id="btnNew">+ Nuevo registro</button>
  </div>

  <div class="table-wrap">
    <div class="table-head-bar">
      <h2 id="tableTitle">Categorías</h2>
      <button type="button" class="info-btn" data-info-target="info-m-tbl" aria-label="Ver explicación" aria-expanded="false">i</button>
    </div>
    <div class="info-box" id="info-m-tbl" hidden style="margin: 10px 14px;"></div>
    <table>
      <thead id="tableHead"></thead>
      <tbody id="tableBody"></tbody>
    </table>
    <div class="empty-msg" id="emptyMsg" hidden>No hay registros que coincidan con el filtro.</div>
  </div>
</main>

<dialog class="crud-dlg" id="crudDialog" aria-labelledby="dlgTitle">
  <form class="dlg-box" id="crudForm">
    <div class="dlg-head">
      <h2 id="dlgTitle">Editar registro</h2>
      <button type="button" class="dlg-close" id="dlgClose" aria-label="Cerrar">×</button>
    </div>
    <div class="form-grid" id="formFields"></div>
    <p class="dlg-error" id="dlgError" hidden></p>
    <div class="dlg-actions">
      <button type="button" class="btn-ghost" id="dlgCancel">Cancelar</button>
      <button type="submit" class="btn-link" id="dlgSave">Guardar</button>
    </div>
  </form>
</dialog>

<footer>Promptiful · Panel de Metodología (Superadmin)</footer>

<script>
(() => {
  const DATA = <?= json_encode([
      'categories' => $categories,
      'modalities' => $modalities,
      'parameters' => $parameters,
      'rules'      => $rules,
      'aiTools'    => $aiTools,
      'relations'  => $relations,
  ], $jsonFlags) ?>;
  const ENUMS = <?= json_encode($enums, $jsonFlags) ?>;
  const CSRF = { token: <?= json_encode($csrf, $jsonFlags) ?>, header: <?= json_encode($csrfHeader, $jsonFlags) ?> };
  const API = {
    save: <?= json_encode(site_url('admin/methodology/save'), $jsonFlags) ?>,
    toggle: <?= json_encode(site_url('admin/methodology/toggle'), $jsonFlags) ?>,
    reorder: <?= json_encode(site_url('admin/methodology/reorder'), $jsonFlags) ?>,
    del: <?= json_encode(site_url('admin/methodology/delete'), $jsonFlags) ?>,
  };

  const VALID_TABS = ['category', 'modality', 'parameter', 'rule', 'ai_tool', 'recommendation'];
  let activeTab = 'category';
  const catMap = Object.fromEntries(DATA.categories.map(c => [Number(c.id), c]));
  const modMap = Object.fromEntries(DATA.modalities.map(m => [Number(m.id), m]));
  const toolMap = Object.fromEntries(DATA.aiTools.map(t => [Number(t.id), t]));

  const el = {
    tabs: document.querySelectorAll('.tab-btn'),
    filterCat: document.getElementById('filterCat'),
    filterMod: document.getElementById('filterMod'),
    filterPriority: document.getElementById('filterPriority'),
    filterSearch: document.getElementById('filterSearch'),
    btnNew: document.getElementById('btnNew'),
    head: document.getElementById('tableHead'),
    body: document.getElementById('tableBody'),
    empty: document.getElementById('emptyMsg'),
    tableTitle: document.getElementById('tableTitle'),
    tableInfo: document.getElementById('info-m-tbl'),
    dlg: document.getElementById('crudDialog'),
    dlgTitle: document.getElementById('dlgTitle'),
    dlgClose: document.getElementById('dlgClose'),
    dlgCancel: document.getElementById('dlgCancel'),
    form: document.getElementById('crudForm'),
    fields: document.getElementById('formFields'),
    err: document.getElementById('dlgError'),
  };

  function escHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
  }

  const listMap = {
    category: DATA.categories,
    modality: DATA.modalities,
    parameter: DATA.parameters,
    rule: DATA.rules,
    ai_tool: DATA.aiTools,
    recommendation: DATA.relations,
  };

  function syncUrlState() {
    const params = new URLSearchParams();
    if (activeTab !== 'category') params.set('tab', activeTab);
    if (el.filterCat.value) params.set('cat', el.filterCat.value);
    if (el.filterMod.value) params.set('mod', el.filterMod.value);
    if (el.filterPriority.value) params.set('priority', el.filterPriority.value);
    if (el.filterSearch.value.trim()) params.set('q', el.filterSearch.value.trim());
    const qs = params.toString();
    const nextUrl = window.location.pathname + (qs ? `?${qs}` : '') + window.location.hash;
    window.history.replaceState(null, '', nextUrl);
  }

  function restoreUrlState() {
    const params = new URLSearchParams(window.location.search);
    const tab = params.get('tab');
    if (tab && VALID_TABS.includes(tab)) {
      activeTab = tab;
    }
    el.tabs.forEach(b => b.classList.toggle('active', b.dataset.tab === activeTab));
    if (params.has('cat')) el.filterCat.value = params.get('cat') || '';
    if (params.has('mod')) el.filterMod.value = params.get('mod') || '';
    if (params.has('priority')) el.filterPriority.value = params.get('priority') || '';
    if (params.has('q')) el.filterSearch.value = params.get('q') || '';
  }

  function groupKey(r) {
    if (activeTab === 'category') return 'all';
    if (activeTab === 'modality') return String(r.category_id ?? '');
    return `${r.category_id ?? ''}:${r.modality_id ?? ''}`;
  }

  function getRows() {
    const q = el.filterSearch.value.trim().toLowerCase();
    const fc = Number(el.filterCat.value || 0);
    const fm = Number(el.filterMod.value || 0);
    const fp = el.filterPriority.value;

    return (listMap[activeTab] || []).filter(r => {
      if (fc && Number(r.category_id) !== fc && activeTab !== 'category' && activeTab !== 'ai_tool') return false;
      if (fm && Number(r.modality_id) !== fm && ['parameter', 'rule', 'recommendation'].includes(activeTab)) return false;
      if (fp && activeTab === 'parameter' && r.priority !== fp) return false;
      if (q) {
        const toolName = r.ai_tool_id && toolMap[Number(r.ai_tool_id)] ? toolMap[Number(r.ai_tool_id)].name : '';
        const hay = [r.code, r.name, r.title, r.description, r.recommendation_note, r.legacy_key, toolName].join(' ').toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });
  }

  function updateFilterVisibility() {
    el.filterCat.hidden = activeTab === 'category' || activeTab === 'ai_tool';
    el.filterMod.hidden = !['parameter', 'rule', 'recommendation'].includes(activeTab);
    el.filterPriority.hidden = activeTab !== 'parameter';
  }

  function priorityPill(p) {
    if (p === 'required') return '<span class="pill req">required</span>';
    if (p === 'conditional') return '<span class="pill cond">conditional</span>';
    return '<span class="pill">optional</span>';
  }

  function statusPill(active) {
    return Number(active) === 1 ? '<span class="pill on">Activa</span>' : '<span class="pill">Inactiva</span>';
  }

  function catModLabel(r) {
    const c = catMap[Number(r.category_id)]?.name || r.category_id;
    const m = r.modality_id ? (modMap[Number(r.modality_id)]?.name || r.modality_id) : '';
    return m ? `${escHtml(c)}<br><small style="color:var(--muted)">↳ ${escHtml(m)}</small>` : escHtml(c);
  }

  const TAB_INFO = {
    category: {
      title: 'Categorías',
      desc: 'Gestiona las categorías activas, su orden (▲/▼) y sus ejemplos de portada (example_quote y example_excerpt). Solo las activas aparecen en la landing y en el generador.',
    },
    modality: {
      title: 'Modalidades',
      desc: 'Subvariantes internas de una categoría (p. ej. Música, Voz y Efectos en Audio/Música). Se ordenan dentro de su categoría con ▲/▼.',
    },
    parameter: {
      title: 'Parámetros',
      desc: 'Apartados que DeepSeek pregunta al usuario y estructura en el prompt final. Su orden (display_order) dentro de cada categoría/modalidad define la secuencia oficial.',
    },
    rule: {
      title: 'Reglas particulares',
      desc: 'Directrices específicas de generación, validación o seguridad que se envían en el prompt de sistema para cada categoría o modalidad.',
    },
    ai_tool: {
      title: 'Catálogo de IAs',
      desc: 'Inventario centralizado de herramientas externas (ChatGPT, Claude, Midjourney, Veo, etc.). No se puede borrar una IA mientras esté recomendada en alguna categoría.',
    },
    recommendation: {
      title: 'Recomendaciones de IA',
      desc: 'Vincula herramientas del catálogo a una categoría o modalidad en orden de prioridad (▲/▼) con el motivo mostrado al usuario.',
    },
  };

  function renderTable() {
    updateFilterVisibility();
    const tabMeta = TAB_INFO[activeTab] || { title: '', desc: '' };
    if (el.tableTitle) el.tableTitle.textContent = tabMeta.title;
    if (el.tableInfo) el.tableInfo.textContent = tabMeta.desc;
    const rows = getRows();
    const headers = {
      category: ['Orden', 'Código', 'Nombre', 'Origen', 'Estado', 'Acciones'],
      modality: ['Orden', 'Categoría', 'Código', 'Nombre', 'Estado', 'Acciones'],
      parameter: ['Orden', 'Categoría / Mod.', 'Código / Legacy', 'Nombre y descripción', 'Prioridad / Captura', 'Estado', 'Acciones'],
      rule: ['Orden', 'Categoría / Mod.', 'Código', 'Título y regla', 'Tipo', 'Estado', 'Acciones'],
      ai_tool: ['Código', 'Nombre', 'Tipo', 'Descripción', 'Estado', 'Acciones'],
      recommendation: ['Orden', 'Categoría / Mod.', 'Herramienta IA', 'Motivo de recomendación', 'Estado', 'Acciones'],
    }[activeTab];

    el.head.innerHTML = '<tr>' + headers.map(h => `<th>${h}</th>`).join('') + '</tr>';
    el.body.replaceChildren();
    el.empty.hidden = rows.length > 0;

    const canReorder = activeTab !== 'ai_tool';
    const groupIds = {};
    if (canReorder) {
      (listMap[activeTab] || []).forEach(item => {
        const key = groupKey(item);
        if (!groupIds[key]) groupIds[key] = [];
        groupIds[key].push(Number(item.id));
      });
    }

    rows.forEach(r => {
      const tr = document.createElement('tr');
      if (Number(r.is_active) !== 1) tr.className = 'inactive';

      const grp = canReorder ? (groupIds[groupKey(r)] || []) : [];
      const rowId = Number(r.id);
      const isFirst = grp.length > 0 && grp[0] === rowId;
      const isLast = grp.length > 0 && grp[grp.length - 1] === rowId;
      const actions = `
        <div class="row-actions">
          <button type="button" class="mini-btn" data-act="edit">Editar</button>
          <button type="button" class="mini-btn" data-act="toggle">${Number(r.is_active) === 1 ? 'Desactivar' : 'Activar'}</button>
          ${canReorder ? `<button type="button" class="mini-btn" data-act="up" title="Subir orden"${isFirst ? ' disabled' : ''}>▲</button><button type="button" class="mini-btn" data-act="down" title="Bajar orden"${isLast ? ' disabled' : ''}>▼</button>` : ''}
          <button type="button" class="mini-btn danger" data-act="delete">Borrar</button>
        </div>`;

      if (activeTab === 'category') {
        tr.innerHTML = `<td>${r.display_order}</td><td class="code-tag">${escHtml(r.code)}</td><td><strong>${escHtml(r.name)}</strong><div class="desc-cell">${escHtml(r.description)}</div></td><td><span class="pill blue">${escHtml(r.methodology_origin)}</span> v${escHtml(r.methodology_version)}</td><td>${statusPill(r.is_active)}</td><td>${actions}</td>`;
      } else if (activeTab === 'modality') {
        tr.innerHTML = `<td>${r.display_order}</td><td>${escHtml(catMap[Number(r.category_id)]?.name || r.category_id)}</td><td class="code-tag">${escHtml(r.code)}</td><td><strong>${escHtml(r.name)}</strong><div class="desc-cell">${escHtml(r.description)}</div></td><td>${statusPill(r.is_active)}</td><td>${actions}</td>`;
      } else if (activeTab === 'parameter') {
        tr.innerHTML = `<td>${r.display_order}</td><td>${catModLabel(r)}</td><td class="code-tag">${escHtml(r.code)}${r.legacy_key ? `<div style="color:var(--muted);font-size:11px">legacy: ${escHtml(r.legacy_key)}</div>` : ''}</td><td><strong>${escHtml(r.name)}</strong><div class="desc-cell">${escHtml(r.description)}</div></td><td>${priorityPill(r.priority)}<div style="margin-top:4px;font-size:11.5px;color:var(--muted)">${escHtml(r.capture_mode)} · ${escHtml(r.input_type)}</div></td><td>${statusPill(r.is_active)}</td><td>${actions}</td>`;
      } else if (activeTab === 'rule') {
        tr.innerHTML = `<td>${r.display_order}</td><td>${catModLabel(r)}</td><td class="code-tag">${escHtml(r.code)}</td><td><strong>${escHtml(r.title)}</strong><div class="desc-cell">${escHtml(r.description)}</div></td><td><span class="pill blue">${escHtml(r.rule_type)}</span></td><td>${statusPill(r.is_active)}</td><td>${actions}</td>`;
      } else if (activeTab === 'ai_tool') {
        tr.innerHTML = `<td class="code-tag">${escHtml(r.code)}</td><td><strong>${escHtml(r.name)}</strong>${r.website_url ? `<div style="font-size:11.5px"><a href="${escHtml(r.website_url)}" target="_blank" rel="noopener">${escHtml(r.website_url)}</a></div>` : ''}</td><td><span class="pill blue">${escHtml(r.tool_type)}</span></td><td class="desc-cell">${escHtml(r.description)}</td><td>${statusPill(r.is_active)}</td><td>${actions}</td>`;
      } else if (activeTab === 'recommendation') {
        const t = toolMap[Number(r.ai_tool_id)];
        tr.innerHTML = `<td>${r.display_order}</td><td>${catModLabel(r)}</td><td><strong>${escHtml(t?.name || r.ai_tool_id)}</strong><div class="code-tag">${escHtml(t?.code || '')}</div></td><td class="desc-cell">${escHtml(r.recommendation_note)}</td><td>${statusPill(r.is_active)}</td><td>${actions}</td>`;
      }

      tr.querySelectorAll('[data-act]').forEach(btn => {
        btn.addEventListener('click', () => handleAction(btn.dataset.act, r));
      });
      el.body.append(tr);
    });
  }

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
    if (!res.ok || !json.ok) throw new Error(json.error || 'Error al guardar.');
    return json;
  }

  async function handleAction(act, row) {
    try {
      if (act === 'edit') {
        openModal(row);
        return;
      }
      if (act === 'toggle') {
        if (activeTab === 'category' || activeTab === 'modality') {
          const prev = await postJson(API.toggle, { entity: activeTab, id: row.id, preview: true });
          const verb = prev.new_state === 0 ? 'desactivar' : 'reactivar';
          const targetLabel = activeTab === 'category' ? `la categoría "${row.name || row.code}"` : `la modalidad "${row.name || row.code}"`;
          const c = prev.counts || {};
          const parts = [];
          if (c.modalities > 0) parts.push(`• ${c.modalities} modalidad(es)`);
          if (c.parameters > 0) parts.push(`• ${c.parameters} parámetro(s)`);
          if (c.rules > 0) parts.push(`• ${c.rules} regla(s)`);
          if (c.recommendations > 0) parts.push(`• ${c.recommendations} recomendación(es)`);
          if (c.ai_tools > 0) parts.push(`• ${c.ai_tools} IA(s) del catálogo`);
          const msg = parts.length > 0
            ? `¿Deseas ${verb} ${targetLabel}?\n\nTambién se van a ${verb}:\n${parts.join('\n')}`
            : `¿Deseas ${verb} ${targetLabel}? (No hay elementos dependientes que cambiar.)`;
          if (!confirm(msg)) return;
        }
        await postJson(API.toggle, { entity: activeTab, id: row.id });
        syncUrlState();
        location.reload();
        return;
      }
      if (act === 'up' || act === 'down') {
        await postJson(API.reorder, { entity: activeTab, id: row.id, direction: act });
        syncUrlState();
        location.reload();
        return;
      }
      if (act === 'delete') {
        if (!confirm('¿Seguro que deseas eliminar este registro?')) return;
        await postJson(API.del, { entity: activeTab, id: row.id });
        syncUrlState();
        location.reload();
      }
    } catch (e) {
      alert(e.message || 'No se pudo completar la acción.');
    }
  }

  function fieldHtml(name, label, type, val, opts = [], full = false) {
    const cls = full ? 'form-field full' : 'form-field';
    if (type === 'select') {
      const options = opts.map(([v, t]) => `<option value="${escHtml(v)}"${String(v) === String(val ?? '') ? ' selected' : ''}>${escHtml(t)}</option>`).join('');
      return `<div class="${cls}"><label for="f_${name}">${label}</label><select id="f_${name}" name="${name}">${options}</select></div>`;
    }
    if (type === 'textarea') {
      return `<div class="${cls}"><label for="f_${name}">${label}</label><textarea id="f_${name}" name="${name}">${escHtml(val ?? '')}</textarea></div>`;
    }
    return `<div class="${cls}"><label for="f_${name}">${label}</label><input id="f_${name}" name="${name}" type="${type}" value="${escHtml(val ?? '')}"></div>`;
  }

  function openModal(row = null) {
    el.err.hidden = true;
    el.dlgTitle.textContent = row ? 'Editar registro' : 'Nuevo registro';
    const catOpts = DATA.categories.map(c => [c.id, `${c.name} (${c.code})`]);
    const modOpts = [['', '— General de categoría —'], ...DATA.modalities.map(m => [m.id, `${catMap[Number(m.category_id)]?.name || ''}: ${m.name}`])];
    const toolOpts = DATA.aiTools.map(t => [t.id, `${t.name} (${t.code})`]);
    const activeOpts = [[1, 'Activa (1)'], [0, 'Inactiva (0)']];

    let html = `<input type="hidden" name="id" value="${row ? row.id : ''}">`;
    if (activeTab === 'category') {
      html += fieldHtml('code', 'Código', 'text', row?.code || '')
        + fieldHtml('name', 'Nombre', 'text', row?.name || '')
        + fieldHtml('methodology_origin', 'Origen', 'select', row?.methodology_origin || 'promptiful', ENUMS.origins.map(v => [v, v]))
        + fieldHtml('methodology_version', 'Versión', 'text', row?.methodology_version || '1.0')
        + fieldHtml('display_order', 'Orden (display_order)', 'number', row?.display_order ?? 1)
        + fieldHtml('is_active', 'Estado', 'select', row?.is_active ?? 1, activeOpts)
        + fieldHtml('description', 'Descripción', 'textarea', row?.description || '', [], true)
        + fieldHtml('example_quote', 'Ejemplo landing: idea inicial', 'textarea', row?.example_quote || '', [], true)
        + fieldHtml('example_excerpt', 'Ejemplo landing: extracto generado (usa **negrita**)', 'textarea', row?.example_excerpt || '', [], true);
    } else if (activeTab === 'modality') {
      html += fieldHtml('category_id', 'Categoría', 'select', row?.category_id || (el.filterCat.value || catOpts[0]?.[0]), catOpts)
        + fieldHtml('code', 'Código', 'text', row?.code || '')
        + fieldHtml('name', 'Nombre', 'text', row?.name || '')
        + fieldHtml('display_order', 'Orden (display_order)', 'number', row?.display_order ?? 1)
        + fieldHtml('is_active', 'Estado', 'select', row?.is_active ?? 1, activeOpts)
        + fieldHtml('description', 'Descripción', 'textarea', row?.description || '', [], true);
    } else if (activeTab === 'parameter') {
      html += fieldHtml('category_id', 'Categoría', 'select', row?.category_id || (el.filterCat.value || catOpts[0]?.[0]), catOpts)
        + fieldHtml('modality_id', 'Modalidad', 'select', row?.modality_id ?? (el.filterMod.value || ''), modOpts)
        + fieldHtml('code', 'Código estable', 'text', row?.code || '')
        + fieldHtml('name', 'Nombre oficial', 'text', row?.name || '')
        + fieldHtml('priority', 'Prioridad', 'select', row?.priority || 'optional', ENUMS.priorities.map(v => [v, v]))
        + fieldHtml('capture_mode', 'Modo de captura', 'select', row?.capture_mode || 'user', ENUMS.captureModes.map(v => [v, v]))
        + fieldHtml('input_type', 'Tipo de entrada', 'select', row?.input_type || 'text', ENUMS.inputTypes.map(v => [v, v]))
        + fieldHtml('prompt_section_key', 'Clave de sección', 'text', row?.prompt_section_key || '')
        + fieldHtml('legacy_key', 'Clave antigua (legacy_key)', 'text', row?.legacy_key || '')
        + fieldHtml('display_order', 'Orden oficial (display_order)', 'number', row?.display_order ?? 1)
        + fieldHtml('is_active', 'Estado', 'select', row?.is_active ?? 1, activeOpts)
        + fieldHtml('description', 'Descripción oficial', 'textarea', row?.description || '', [], true)
        + fieldHtml('ui_config', 'ui_config (JSON opcional)', 'textarea', row?.ui_config ? JSON.stringify(row.ui_config) : '', [], true)
        + fieldHtml('condition_config', 'condition_config (JSON opcional)', 'textarea', row?.condition_config ? JSON.stringify(row.condition_config) : '', [], true);
    } else if (activeTab === 'rule') {
      html += fieldHtml('category_id', 'Categoría', 'select', row?.category_id || (el.filterCat.value || catOpts[0]?.[0]), catOpts)
        + fieldHtml('modality_id', 'Modalidad', 'select', row?.modality_id ?? (el.filterMod.value || ''), modOpts)
        + fieldHtml('code', 'Código', 'text', row?.code || '')
        + fieldHtml('title', 'Título', 'text', row?.title || '')
        + fieldHtml('rule_type', 'Tipo de regla', 'select', row?.rule_type || 'generation', ENUMS.ruleTypes.map(v => [v, v]))
        + fieldHtml('display_order', 'Orden (display_order)', 'number', row?.display_order ?? 1)
        + fieldHtml('is_active', 'Estado', 'select', row?.is_active ?? 1, activeOpts)
        + fieldHtml('description', 'Descripción de la regla', 'textarea', row?.description || '', [], true);
    } else if (activeTab === 'ai_tool') {
      html += fieldHtml('code', 'Código único', 'text', row?.code || '')
        + fieldHtml('name', 'Nombre comercial', 'text', row?.name || '')
        + fieldHtml('tool_type', 'Tipo de herramienta', 'select', row?.tool_type || 'llm', ENUMS.toolTypes.map(v => [v, v]))
        + fieldHtml('website_url', 'Web oficial', 'url', row?.website_url || '')
        + fieldHtml('is_active', 'Estado', 'select', row?.is_active ?? 1, activeOpts)
        + fieldHtml('description', 'Descripción general', 'textarea', row?.description || '', [], true);
    } else if (activeTab === 'recommendation') {
      html += fieldHtml('category_id', 'Categoría', 'select', row?.category_id || (el.filterCat.value || catOpts[0]?.[0]), catOpts)
        + fieldHtml('modality_id', 'Modalidad', 'select', row?.modality_id ?? (el.filterMod.value || ''), modOpts)
        + fieldHtml('ai_tool_id', 'Herramienta IA', 'select', row?.ai_tool_id || toolOpts[0]?.[0], toolOpts)
        + fieldHtml('display_order', 'Orden (display_order)', 'number', row?.display_order ?? 1)
        + fieldHtml('is_active', 'Estado', 'select', row?.is_active ?? 1, activeOpts)
        + fieldHtml('recommendation_note', 'Motivo de recomendación', 'textarea', row?.recommendation_note || '', [], true);
    }

    el.fields.innerHTML = html;
    el.dlg.showModal();
  }

  el.form.addEventListener('submit', async e => {
    e.preventDefault();
    el.err.hidden = true;
    const fd = new FormData(el.form);
    const payload = { entity: activeTab };
    for (const [k, v] of fd.entries()) payload[k] = v;
    try {
      await postJson(API.save, payload);
      syncUrlState();
      location.reload();
    } catch (err) {
      el.err.textContent = err.message || 'No se pudo guardar.';
      el.err.hidden = false;
    }
  });

  el.tabs.forEach(btn => {
    btn.addEventListener('click', () => {
      el.tabs.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeTab = btn.dataset.tab;
      syncUrlState();
      renderTable();
    });
  });

  [el.filterCat, el.filterMod, el.filterPriority].forEach(s => s.addEventListener('change', () => {
    syncUrlState();
    renderTable();
  }));
  el.filterSearch.addEventListener('input', () => {
    syncUrlState();
    renderTable();
  });
  el.btnNew.addEventListener('click', () => openModal(null));
  el.dlgClose.addEventListener('click', () => el.dlg.close());
  el.dlgCancel.addEventListener('click', () => el.dlg.close());

  restoreUrlState();
  renderTable();
})();
</script>
</body>
</html>
