<?php
/**
 * Panel CMS de la landing (/admin/cms).
 *
 * @var list<array<string,mixed>> $sections
 * @var list<string>              $validColors
 * @var list<string>              $validIcons
 * @var int                       $recentRegCount
 * @var string                    $userEmail
 * @var string                    $adminUrl
 * @var string                    $dashboardUrl
 * @var string                    $usersUrl
 * @var string                    $analyticsUrl
 * @var string                    $methodologyUrl
 * @var string                    $cmsUrl
 * @var string                    $settingsUrl
 * @var string                    $profileUrl
 * @var string                    $landingUrl
 * @var string                    $logoutUrl
 * @var string                    $csrf
 * @var string                    $csrfHeader
 * @var string                    $saveUrl
 * @var string                    $toggleUrl
 * @var string                    $reorderUrl
 */
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - CMS de la landing</title>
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
  .head-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
  h1 { margin: 0 0 6px; font-family: "Product Sans", "Google Sans", Outfit, sans-serif; font-size: 28px; font-weight: 500; }
  .sub { margin: 0; color: var(--muted); font-size: 15px; max-width: 60ch; }

  .btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    padding: 8px 16px; border-radius: 999px; font: 500 14px Roboto, Arial, sans-serif;
    border: 1px solid var(--line); background: var(--surface); color: var(--text);
    text-decoration: none; cursor: pointer; white-space: nowrap;
  }
  .btn:hover { border-color: var(--blue); background: var(--chip); }
  .btn.primary { background: var(--blue); border-color: var(--blue); color: #fff; }
  .btn.primary:hover { background: #3b78e7; }
  .btn.sm { padding: 6px 12px; font-size: 13px; border-radius: 8px; }
  .btn:disabled { opacity: .45; cursor: not-allowed; }

  .toast {
    margin-bottom: 16px; padding: 10px 14px; border-radius: 10px; font-size: 13.5px;
    border: 1px solid var(--line); background: var(--chip);
  }
  .toast.ok { border-color: color-mix(in srgb, var(--green) 45%, var(--line)); color: var(--green); }
  .toast.err { border-color: color-mix(in srgb, var(--red) 45%, var(--line)); color: var(--red); }
  .toast[hidden] { display: none; }

  .section-list { display: flex; flex-direction: column; gap: 12px; }
  .sec-card {
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    padding: 16px 20px; border-radius: 14px; background: var(--surface); border: 1px solid var(--line);
  }
  .sec-card.inactive { opacity: .65; }
  .sec-left { display: flex; align-items: center; gap: 14px; min-width: 0; flex: 1; }
  .sec-order {
    width: 30px; height: 30px; border-radius: 50%; flex: none; display: grid; place-items: center;
    background: var(--chip); border: 1px solid var(--line); font-weight: 600; font-size: 13px;
  }
  .sec-info { min-width: 0; }
  .sec-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .sec-title-row strong { font-size: 16px; font-weight: 500; }
  .sec-key { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; color: var(--muted); }
  .pill {
    display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 500;
    background: var(--chip); border: 1px solid var(--line); color: var(--muted);
  }
  .pill.on { background: color-mix(in srgb, var(--green) 14%, transparent); border-color: color-mix(in srgb, var(--green) 40%, transparent); color: var(--green); }
  .sec-preview { margin: 4px 0 0; font-size: 13px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 560px; }
  .sec-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

  dialog.cms-dialog {
    border: 0; padding: 0; border-radius: 18px; width: min(720px, calc(100% - 28px));
    max-height: calc(100dvh - 32px); background: var(--surface); color: var(--text);
    box-shadow: 0 18px 48px rgba(0,0,0,.35);
  }
  dialog.cms-dialog::backdrop { background: rgba(32,33,36,.6); backdrop-filter: blur(2px); }
  .dlg-head {
    position: sticky; top: 0; z-index: 2; display: flex; align-items: center; justify-content: space-between;
    padding: 16px 22px; border-bottom: 1px solid var(--line); background: var(--surface);
  }
  .dlg-head h2 { margin: 0; font-size: 19px; font-weight: 500; }
  .dlg-close {
    width: 34px; height: 34px; border-radius: 50%; border: 1px solid var(--line);
    background: var(--chip); color: var(--text); font-size: 20px; line-height: 1; cursor: pointer;
  }
  .dlg-body { padding: 18px 22px; display: flex; flex-direction: column; gap: 14px; }
  .dlg-foot {
    position: sticky; bottom: 0; display: flex; justify-content: flex-end; gap: 10px;
    padding: 14px 22px; border-top: 1px solid var(--line); background: var(--surface);
  }
  .field { display: flex; flex-direction: column; gap: 5px; }
  .field label { font-size: 13px; font-weight: 500; color: var(--muted); }
  .field input, .field textarea, .field select {
    width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid var(--line);
    background: var(--bg); color: var(--text); font: 14px Roboto, Arial, sans-serif;
  }
  .field textarea { min-height: 76px; resize: vertical; }
  .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .checks-row { display: flex; flex-wrap: wrap; gap: 10px 16px; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: var(--chip); }
  .check-item { display: inline-flex; align-items: center; gap: 7px; font-size: 13.5px; color: var(--text); cursor: pointer; user-select: none; }
  .check-item input { width: auto; margin: 0; accent-color: var(--blue); }
  .media-box { padding: 12px 14px; border-radius: 12px; border: 1px solid var(--line); background: var(--chip); display: flex; flex-direction: column; gap: 10px; }
  .media-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .media-row select { flex: 1; min-width: 180px; padding: 8px 10px; border-radius: 8px; border: 1px solid var(--line); background: var(--bg); color: var(--text); font: 13.5px Roboto, Arial, sans-serif; }
  .media-hint { font-size: 12px; color: var(--muted); }
  .media-status { font-size: 12.5px; color: var(--green); }
  .media-status.err { color: var(--red); }
  .items-box { display: flex; flex-direction: column; gap: 10px; margin-top: 4px; }
  .item-card {
    padding: 12px 14px; border-radius: 12px; border: 1px solid var(--line); background: var(--chip);
    display: flex; flex-direction: column; gap: 10px;
  }
  .item-card-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
  .item-card-head strong { font-size: 13px; color: var(--muted); }

  @media (max-width: 680px) {
    .row-2 { grid-template-columns: 1fr; }
    .sec-preview { max-width: 260px; }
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
    'cmsUrl'         => $cmsUrl,
    'settingsUrl'    => $settingsUrl,
    'profileUrl'     => $profileUrl,
    'recentRegCount' => $recentRegCount,
    'userEmail'      => $userEmail,
    'logoutUrl'      => $logoutUrl,
    'activePage'     => 'cms',
]) ?>

<main>
  <div class="head-row">
    <div>
      <h1>CMS de la landing</h1>
      <p class="sub">Edita los textos, tarjetas y preguntas de la portada, activa u oculta bloques y controla su orden de aparición. El fondo alterno y el menú superior se ajustan automáticamente.</p>
    </div>
    <a class="btn" href="<?= esc($landingUrl, 'attr') ?>" target="_blank" rel="noopener">Ver landing ↗</a>
  </div>

  <div class="toast" id="cmsToast" role="status" hidden></div>

  <div class="section-list" id="sectionList"></div>
</main>

<dialog class="cms-dialog" id="cmsDialog" aria-labelledby="dlgTitle">
  <form id="cmsForm">
    <div class="dlg-head">
      <h2 id="dlgTitle">Editar sección</h2>
      <button type="button" class="dlg-close" id="dlgClose" aria-label="Cerrar">×</button>
    </div>
    <div class="dlg-body" id="dlgBody"></div>
    <div class="dlg-foot">
      <button type="button" class="btn sm" id="dlgCancel">Cancelar</button>
      <button type="submit" class="btn sm primary" id="dlgSave">Guardar cambios</button>
    </div>
  </form>
</dialog>

<footer>Promptiful · beautiful prompt</footer>

<script>
  (function () {
    let sections = <?= json_encode($sections, $jsonFlags) ?>;
    let categoryExamples = <?= json_encode($categoryExamples ?? [], $jsonFlags) ?>;
    let mediaFiles = <?= json_encode($mediaFiles ?? ['videos' => [], 'images' => []], $jsonFlags) ?>;
    const maxUploadLabel = <?= json_encode($maxUploadLabel ?? '2M', $jsonFlags) ?>;
    const validColors = <?= json_encode($validColors, $jsonFlags) ?>;
    const validIcons = <?= json_encode($validIcons, $jsonFlags) ?>;
    const validModes = <?= json_encode($validModes ?? ['auto', 'video', 'image', 'placeholder'], $jsonFlags) ?>;
    const validPreloads = <?= json_encode($validPreloads ?? ['metadata', 'auto', 'none'], $jsonFlags) ?>;
    const iconLabels = { chat: 'Diálogo', list: 'Lista', edit: 'Lápiz', external: 'Enlace', info: 'Info', history: 'Historial' };
    const colorLabels = { blue: 'Azul', red: 'Rojo', yellow: 'Amarillo', green: 'Verde' };
    const modeLabels = { auto: 'Automático (archivos en public/media/)', video: 'Vídeo HTML personalizado (<video>)', image: 'Imagen / GIF (<img>)', placeholder: 'Hueco «Próximamente»' };
    const preloadLabels = { metadata: 'metadata (recomendado)', auto: 'auto', none: 'none' };

    let csrfToken = <?= json_encode($csrf, $jsonFlags) ?>;
    const csrfHeader = <?= json_encode($csrfHeader, $jsonFlags) ?>;
    const urls = {
      save: <?= json_encode($saveUrl, $jsonFlags) ?>,
      toggle: <?= json_encode($toggleUrl, $jsonFlags) ?>,
      reorder: <?= json_encode($reorderUrl, $jsonFlags) ?>,
      upload: <?= json_encode($uploadUrl ?? '', $jsonFlags) ?>,
    };

    const listEl = document.getElementById('sectionList');
    const toastEl = document.getElementById('cmsToast');
    const dialog = document.getElementById('cmsDialog');
    const dlgTitle = document.getElementById('dlgTitle');
    const dlgBody = document.getElementById('dlgBody');
    const form = document.getElementById('cmsForm');

    let editingKey = null;
    let editingDraft = null;

    function showToast(msg, ok = true) {
      toastEl.textContent = msg;
      toastEl.className = 'toast ' + (ok ? 'ok' : 'err');
      toastEl.hidden = false;
      clearTimeout(showToast._t);
      showToast._t = setTimeout(() => { toastEl.hidden = true; }, 3500);
    }

    async function postJson(url, body) {
      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', [csrfHeader]: csrfToken },
        body: JSON.stringify(body),
      });
      const data = await res.json().catch(() => ({}));
      if (data.csrf) csrfToken = data.csrf;
      if (!res.ok) throw new Error(data.error || 'Error al guardar');
      return data;
    }

    function previewText(sec) {
      const c = sec.content || {};
      if (sec.section_key === 'hero') return (c.title_prefix || '') + (c.title_highlight || '');
      if (sec.section_key === 'incluye') return `${c.title || ''} (${(c.items || []).length} tarjetas)`;
      if (sec.section_key === 'como') return `${c.title || ''} (${(c.steps || []).length} pasos)`;
      if (sec.section_key === 'faq') return `${c.title || ''} (${(c.items || []).length} preguntas)`;
      if (sec.section_key === 'footer') return c.description || '';
      return c.title || '';
    }

    function renderList() {
      listEl.innerHTML = '';
      const reorderable = sections.filter(s => s.section_key !== 'footer');
      const fixedFooter = sections.find(s => s.section_key === 'footer');
      const orderedList = fixedFooter ? [...reorderable, fixedFooter] : reorderable;

      orderedList.forEach((sec, idx) => {
        const isFooter = sec.section_key === 'footer';
        const active = Number(sec.is_active) === 1;
        const card = document.createElement('article');
        card.className = 'sec-card' + (active ? '' : ' inactive');

        const left = document.createElement('div');
        left.className = 'sec-left';
        left.innerHTML = `
          <span class="sec-order">${isFooter ? '—' : (idx + 1)}</span>
          <div class="sec-info">
            <div class="sec-title-row">
              <strong></strong>
              <span class="sec-key">#${sec.section_key}</span>
              <span class="pill ${active ? 'on' : ''}">${isFooter ? 'Fija' : (active ? 'Visible' : 'Oculta')}</span>
            </div>
            <p class="sec-preview"></p>
          </div>
        `;
        left.querySelector('strong').textContent = sec.label;
        left.querySelector('.sec-preview').textContent = previewText(sec);

        const actions = document.createElement('div');
        actions.className = 'sec-actions';

        if (!isFooter) {
          const upBtn = document.createElement('button');
          upBtn.type = 'button';
          upBtn.className = 'btn sm';
          upBtn.textContent = '↑';
          upBtn.title = 'Subir';
          upBtn.disabled = idx === 0;
          upBtn.addEventListener('click', () => moveSection(idx, -1));

          const downBtn = document.createElement('button');
          downBtn.type = 'button';
          downBtn.className = 'btn sm';
          downBtn.textContent = '↓';
          downBtn.title = 'Bajar';
          downBtn.disabled = idx === reorderable.length - 1;
          downBtn.addEventListener('click', () => moveSection(idx, 1));

          const toggleBtn = document.createElement('button');
          toggleBtn.type = 'button';
          toggleBtn.className = 'btn sm';
          toggleBtn.textContent = active ? 'Ocultar' : 'Activar';
          toggleBtn.addEventListener('click', () => toggleSection(sec));

          actions.append(upBtn, downBtn, toggleBtn);
        }

        const editBtn = document.createElement('button');
        editBtn.type = 'button';
        editBtn.className = 'btn sm primary';
        editBtn.textContent = 'Editar';
        editBtn.addEventListener('click', () => openEditor(sec));

        actions.append(editBtn);
        card.append(left, actions);
        listEl.appendChild(card);
      });
    }

    async function moveSection(idx, dir) {
      const reorderable = sections.filter(s => s.section_key !== 'footer');
      const fixedFooter = sections.find(s => s.section_key === 'footer');
      const target = idx + dir;
      if (target < 0 || target >= reorderable.length) return;
      [reorderable[idx], reorderable[target]] = [reorderable[target], reorderable[idx]];
      sections = fixedFooter ? [...reorderable, fixedFooter] : reorderable;
      renderList();
      try {
        await postJson(urls.reorder, { keys: reorderable.map(s => s.section_key) });
        showToast('Orden actualizado.');
      } catch (e) {
        showToast(e.message, false);
      }
    }

    async function toggleSection(sec) {
      try {
        const res = await postJson(urls.toggle, { section_key: sec.section_key });
        sec.is_active = Number(res.is_active);
        renderList();
        showToast(sec.is_active === 1 ? 'Sección activada.' : 'Sección ocultada.');
      } catch (e) {
        showToast(e.message, false);
      }
    }

    function fieldInput(label, value, onInput, type = 'text') {
      const wrap = document.createElement('div');
      wrap.className = 'field';
      const lbl = document.createElement('label');
      lbl.textContent = label;
      const inp = document.createElement(type === 'textarea' ? 'textarea' : 'input');
      if (type !== 'textarea') inp.type = type;
      inp.value = value ?? '';
      inp.addEventListener('input', () => onInput(inp.value));
      wrap.append(lbl, inp);
      return wrap;
    }

    function fieldSelect(label, value, options, labelsMap, onChange) {
      const wrap = document.createElement('div');
      wrap.className = 'field';
      const lbl = document.createElement('label');
      lbl.textContent = label;
      const sel = document.createElement('select');
      options.forEach(opt => {
        const o = document.createElement('option');
        o.value = opt;
        o.textContent = labelsMap[opt] || opt;
        if (opt === value) o.selected = true;
        sel.appendChild(o);
      });
      sel.addEventListener('change', () => onChange(sel.value));
      wrap.append(lbl, sel);
      return wrap;
    }

    function openEditor(sec) {
      editingKey = sec.section_key;
      editingDraft = {
        nav_label: sec.nav_label || '',
        content: JSON.parse(JSON.stringify(sec.content || {})),
        examples: sec.section_key === 'ejemplos' ? JSON.parse(JSON.stringify(categoryExamples)) : null,
      };
      dlgTitle.textContent = `Editar: ${sec.label}`;
      renderEditorBody();
      dialog.showModal();
    }

    function fieldCheck(label, checked, onChange) {
      const lbl = document.createElement('label');
      lbl.className = 'check-item';
      const inp = document.createElement('input');
      inp.type = 'checkbox';
      inp.checked = Boolean(checked);
      inp.addEventListener('change', () => onChange(inp.checked));
      lbl.append(inp, document.createTextNode(label));
      return lbl;
    }

    function renderEditorBody() {
      dlgBody.innerHTML = '';
      const c = editingDraft.content;
      const k = editingKey;

      if (['incluye', 'como', 'anatomia', 'ejemplos', 'faq'].includes(k)) {
        dlgBody.appendChild(fieldInput('Etiqueta en el menú superior (dejar vacío para ocultar del menú)', editingDraft.nav_label, v => editingDraft.nav_label = v));
      }

      if (k === 'hero') {
        dlgBody.appendChild(fieldInput('Eyebrow (etiqueta superior)', c.eyebrow, v => c.eyebrow = v));
        const r = document.createElement('div'); r.className = 'row-2';
        r.append(
          fieldInput('Título (parte inicial)', c.title_prefix, v => c.title_prefix = v),
          fieldInput('Título (palabra resaltada)', c.title_highlight, v => c.title_highlight = v)
        );
        dlgBody.appendChild(r);
        dlgBody.appendChild(fieldInput('Texto principal (lead)', c.lead, v => c.lead = v, 'textarea'));

        const rMode = document.createElement('div'); rMode.className = 'row-2';
        rMode.append(
          fieldSelect('Modo multimedia del Hero', c.media_mode || 'auto', validModes, modeLabels, v => c.media_mode = v),
          fieldSelect('Atributo preload (<video>)', c.preload || 'metadata', validPreloads, preloadLabels, v => c.preload = v)
        );
        dlgBody.appendChild(rMode);

        const rVideo = document.createElement('div'); rVideo.className = 'row-2';
        rVideo.append(
          fieldInput('URL o ruta del vídeo (ej. media/demo.mp4 o https://...)', c.video_url, v => c.video_url = v),
          fieldInput('URL o ruta del poster opcional (ej. media/poster.jpg)', c.poster_url, v => c.poster_url = v)
        );
        dlgBody.appendChild(rVideo);

        const rImg = document.createElement('div'); rImg.className = 'row-2';
        rImg.append(
          fieldInput('URL o ruta de la imagen (si no hay vídeo)', c.image_url, v => c.image_url = v),
          fieldInput('Texto alternativo (alt) de la imagen', c.image_alt, v => c.image_alt = v)
        );
        dlgBody.appendChild(rImg);

        const mediaBox = document.createElement('div');
        mediaBox.className = 'media-box';
        const statusMsg = document.createElement('div');
        statusMsg.className = 'media-status';
        statusMsg.hidden = true;

        function buildMediaPicker(kind, title, filesList, accept, onSelectPath) {
          const wrap = document.createElement('div');
          wrap.className = 'field';
          const lbl = document.createElement('label');
          lbl.textContent = title;
          const row = document.createElement('div');
          row.className = 'media-row';

          const sel = document.createElement('select');
          const defOpt = document.createElement('option');
          defOpt.value = '';
          defOpt.textContent = filesList.length ? '— Elegir archivo en public/media/ —' : '— No hay archivos en public/media/ —';
          sel.appendChild(defOpt);
          const currentVal = kind === 'video' ? (c.video_url || '') : (c.media_mode === 'image' ? (c.image_url || c.poster_url || '') : (c.poster_url || ''));
          filesList.forEach(p => {
            const o = document.createElement('option');
            o.value = p;
            o.textContent = p.replace(/^media\//, '');
            if (p === currentVal) o.selected = true;
            sel.appendChild(o);
          });
          sel.addEventListener('change', () => {
            if (sel.value) onSelectPath(sel.value);
          });

          const fileInp = document.createElement('input');
          fileInp.type = 'file';
          fileInp.accept = accept;
          fileInp.hidden = true;

          const upBtn = document.createElement('button');
          upBtn.type = 'button';
          upBtn.className = 'btn sm';
          upBtn.textContent = 'Subir archivo…';
          upBtn.addEventListener('click', () => fileInp.click());

          fileInp.addEventListener('change', async () => {
            const f = fileInp.files && fileInp.files[0];
            if (!f) return;
            upBtn.disabled = true;
            upBtn.textContent = 'Subiendo…';
            statusMsg.hidden = true;
            try {
              const fd = new FormData();
              fd.append('kind', kind);
              fd.append('file', f);
              const res = await fetch(urls.upload, {
                method: 'POST',
                headers: { [csrfHeader]: csrfToken },
                body: fd,
              });
              const data = await res.json().catch(() => ({}));
              if (data.csrf) csrfToken = data.csrf;
              if (!res.ok) throw new Error(data.error || 'No se pudo subir el archivo.');
              if (data.mediaFiles) mediaFiles = data.mediaFiles;
              onSelectPath(data.path);
              statusMsg.className = 'media-status';
              statusMsg.textContent = `Archivo subido: ${data.path}`;
              statusMsg.hidden = false;
            } catch (err) {
              statusMsg.className = 'media-status err';
              statusMsg.textContent = err.message || 'Error al subir el archivo.';
              statusMsg.hidden = false;
            } finally {
              upBtn.disabled = false;
              upBtn.textContent = 'Subir archivo…';
              fileInp.value = '';
            }
          });

          row.append(sel, upBtn, fileInp);
          wrap.append(lbl, row);
          return wrap;
        }

        mediaBox.append(
          buildMediaPicker('video', 'Seleccionar o subir vídeo (.mp4, .webm) en public/media/', mediaFiles.videos || [], 'video/mp4,video/webm', path => {
            c.video_url = path;
            if (!c.media_mode || c.media_mode === 'auto' || c.media_mode === 'placeholder') {
              c.media_mode = 'video';
            }
            renderEditorBody();
          }),
          buildMediaPicker('poster', 'Seleccionar o subir imagen / poster (.jpg, .png, .webp, .gif) en public/media/', mediaFiles.images || [], 'image/jpeg,image/png,image/webp,image/gif', path => {
            if (c.media_mode === 'image') {
              c.image_url = path;
            } else {
              c.poster_url = path;
              if (!c.video_url) {
                c.image_url = path;
                if (!c.media_mode || c.media_mode === 'auto' || c.media_mode === 'placeholder') {
                  c.media_mode = 'image';
                }
              }
            }
            renderEditorBody();
          })
        );

        const hint = document.createElement('div');
        hint.className = 'media-hint';
        hint.textContent = `Límite actual de subida desde el navegador: ${maxUploadLabel} (upload_max_filesize). Para vídeos más pesados, cópialos en public/media/ y elígelos en el desplegable.`;
        mediaBox.append(hint, statusMsg);
        dlgBody.appendChild(mediaBox);

        const checksWrap = document.createElement('div');
        checksWrap.className = 'field';
        const checksLbl = document.createElement('label');
        checksLbl.textContent = 'Atributos de la etiqueta <video>';
        const checksRow = document.createElement('div');
        checksRow.className = 'checks-row';
        checksRow.append(
          fieldCheck('controls', c.controls !== false, v => c.controls = v),
          fieldCheck('playsinline', c.playsinline !== false, v => c.playsinline = v),
          fieldCheck('autoplay', c.autoplay, v => c.autoplay = v),
          fieldCheck('loop', c.loop, v => c.loop = v),
          fieldCheck('muted', c.muted, v => c.muted = v)
        );
        checksWrap.append(checksLbl, checksRow);
        dlgBody.appendChild(checksWrap);

        const r2 = document.createElement('div'); r2.className = 'row-2';
        r2.append(
          fieldInput('Título hueco «Próximamente» (si no hay vídeo)', c.media_title, v => c.media_title = v),
          fieldInput('Subtítulo hueco «Próximamente»', c.media_subtitle, v => c.media_subtitle = v)
        );
        dlgBody.appendChild(r2);
        return;
      }

      if (k === 'cta') {
        dlgBody.appendChild(fieldInput('Título', c.title, v => c.title = v));
        dlgBody.appendChild(fieldInput('Subtítulo', c.subtitle, v => c.subtitle = v, 'textarea'));
        const r = document.createElement('div'); r.className = 'row-2';
        r.append(
          fieldInput('Botón principal', c.primary_label, v => c.primary_label = v),
          fieldInput('Botón registro (visitantes)', c.register_label, v => c.register_label = v)
        );
        dlgBody.appendChild(r);
        dlgBody.appendChild(fieldInput('Botón panel (usuarios autenticados)', c.panel_label, v => c.panel_label = v));
        return;
      }

      if (k === 'footer') {
        dlgBody.appendChild(fieldInput('Descripción bajo el logo', c.description, v => c.description = v, 'textarea'));
        const r = document.createElement('div'); r.className = 'row-2';
        r.append(
          fieldInput('Nombre de copyright (junto a © año)', c.copyright_name, v => c.copyright_name = v),
          fieldInput('Nota técnica derecha', c.tech_note, v => c.tech_note = v)
        );
        dlgBody.appendChild(r);
        return;
      }

      // Common section header fields
      const headRow = document.createElement('div'); headRow.className = 'row-2';
      headRow.append(
        fieldInput('Kicker (etiqueta superior)', c.kicker, v => c.kicker = v),
        fieldSelect('Color de acento', c.color || 'blue', validColors, colorLabels, v => c.color = v)
      );
      dlgBody.appendChild(headRow);
      dlgBody.appendChild(fieldInput('Título de la sección', c.title, v => c.title = v));
      if (k !== 'faq') {
        dlgBody.appendChild(fieldInput('Subtítulo', c.subtitle, v => c.subtitle = v, 'textarea'));
      }

      if (k === 'probar') {
        dlgBody.appendChild(fieldInput('Placeholder del campo de idea', c.input_placeholder, v => c.input_placeholder = v));
        const rBtns = document.createElement('div'); rBtns.className = 'row-2';
        rBtns.append(
          fieldInput('Texto botón principal', c.improve_label, v => c.improve_label = v),
          fieldInput('Texto botón reiniciar', c.reset_label, v => c.reset_label = v)
        );
        dlgBody.appendChild(rBtns);
        dlgBody.appendChild(fieldInput('Texto de ayuda inferior (debajo de los botones)', c.hint_text, v => c.hint_text = v, 'textarea'));
      } else if (k === 'ejemplos') {
        dlgBody.appendChild(fieldInput('Nota aclaratoria al pie de los ejemplos', c.note, v => c.note = v, 'textarea'));
        const lbl = document.createElement('label');
        lbl.textContent = 'Ejemplos por categoría activa (sincronizados con Metodología)';
        lbl.style.cssText = 'font-size:13px;font-weight:500;color:var(--muted);margin-top:6px;';
        dlgBody.appendChild(lbl);

        const box = document.createElement('div');
        box.className = 'items-box';
        (editingDraft.examples || []).forEach(ex => {
          const card = document.createElement('div');
          card.className = 'item-card';
          const head = document.createElement('div');
          head.className = 'item-card-head';
          const strong = document.createElement('strong');
          strong.textContent = `${ex.name} (${ex.code})`;
          head.appendChild(strong);
          card.appendChild(head);
          card.appendChild(fieldInput('Idea inicial (quote)', ex.example_quote, v => ex.example_quote = v, 'textarea'));
          card.appendChild(fieldInput('Extracto generado (usa **negrita**)', ex.example_excerpt, v => ex.example_excerpt = v, 'textarea'));
          box.appendChild(card);
        });
        dlgBody.appendChild(box);
      } else if (k === 'incluye') {
        renderCollection('Tarjetas de características', c.items || (c.items = []), () => ({ icon: 'chat', color: 'blue', title: '', description: '' }), (item, box) => {
          const r = document.createElement('div'); r.className = 'row-2';
          r.append(
            fieldSelect('Icono', item.icon || 'chat', validIcons, iconLabels, v => item.icon = v),
            fieldSelect('Color', item.color || 'blue', validColors, colorLabels, v => item.color = v)
          );
          box.appendChild(r);
          box.appendChild(fieldInput('Título', item.title, v => item.title = v));
          box.appendChild(fieldInput('Descripción', item.description, v => item.description = v, 'textarea'));
        }, '+ Añadir tarjeta');
      } else if (k === 'como') {
        renderCollection('Pasos', c.steps || (c.steps = []), () => ({ color: 'blue', title: '', description: '' }), (step, box) => {
          box.appendChild(fieldSelect('Color del número', step.color || 'blue', validColors, colorLabels, v => step.color = v));
          box.appendChild(fieldInput('Título del paso', step.title, v => step.title = v));
          box.appendChild(fieldInput('Descripción', step.description, v => step.description = v, 'textarea'));
        }, '+ Añadir paso');
      } else if (k === 'faq') {
        renderCollection('Preguntas frecuentes', c.items || (c.items = []), () => ({ color: 'blue', question: '', answer: '' }), (item, box) => {
          box.appendChild(fieldSelect('Color', item.color || 'blue', validColors, colorLabels, v => item.color = v));
          box.appendChild(fieldInput('Pregunta', item.question, v => item.question = v));
          box.appendChild(fieldInput('Respuesta', item.answer, v => item.answer = v, 'textarea'));
        }, '+ Añadir pregunta');
      }
    }

    function renderCollection(title, arr, factory, renderItem, addLabel) {
      const lbl = document.createElement('label');
      lbl.textContent = title;
      lbl.style.cssText = 'font-size:13px;font-weight:500;color:var(--muted);margin-top:6px;';
      dlgBody.appendChild(lbl);

      const box = document.createElement('div');
      box.className = 'items-box';
      arr.forEach((item, i) => {
        const card = document.createElement('div');
        card.className = 'item-card';
        const head = document.createElement('div');
        head.className = 'item-card-head';
        head.innerHTML = `<strong>Elemento ${i + 1}</strong>`;
        const btns = document.createElement('div');
        btns.style.cssText = 'display:flex;gap:6px;';

        const up = document.createElement('button'); up.type = 'button'; up.className = 'btn sm'; up.textContent = '↑';
        up.disabled = i === 0;
        up.addEventListener('click', () => { [arr[i], arr[i - 1]] = [arr[i - 1], arr[i]]; renderEditorBody(); });

        const dn = document.createElement('button'); dn.type = 'button'; dn.className = 'btn sm'; dn.textContent = '↓';
        dn.disabled = i === arr.length - 1;
        dn.addEventListener('click', () => { [arr[i], arr[i + 1]] = [arr[i + 1], arr[i]]; renderEditorBody(); });

        const del = document.createElement('button'); del.type = 'button'; del.className = 'btn sm'; del.textContent = 'Eliminar';
        del.style.color = 'var(--red)';
        del.addEventListener('click', () => { arr.splice(i, 1); renderEditorBody(); });

        btns.append(up, dn, del);
        head.appendChild(btns);
        card.appendChild(head);
        renderItem(item, card);
        box.appendChild(card);
      });
      dlgBody.appendChild(box);

      const addBtn = document.createElement('button');
      addBtn.type = 'button';
      addBtn.className = 'btn sm';
      addBtn.textContent = addLabel;
      addBtn.style.alignSelf = 'flex-start';
      addBtn.addEventListener('click', () => { arr.push(factory()); renderEditorBody(); });
      dlgBody.appendChild(addBtn);
    }

    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (!editingKey) return;
      try {
        await postJson(urls.save, {
          section_key: editingKey,
          nav_label: editingDraft.nav_label,
          content: editingDraft.content,
          examples: editingDraft.examples,
        });
        const sec = sections.find(s => s.section_key === editingKey);
        if (sec) {
          sec.nav_label = editingDraft.nav_label;
          sec.content = editingDraft.content;
        }
        if (editingKey === 'ejemplos' && editingDraft.examples) {
          categoryExamples = JSON.parse(JSON.stringify(editingDraft.examples));
        }
        renderList();
        dialog.close();
        showToast('Sección guardada correctamente.');
      } catch (err) {
        showToast(err.message, false);
      }
    });

    document.getElementById('dlgClose').addEventListener('click', () => dialog.close());
    document.getElementById('dlgCancel').addEventListener('click', () => dialog.close());
    renderList();
  })();
</script>
</body>
</html>
