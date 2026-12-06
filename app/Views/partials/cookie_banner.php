<?php
/**
 * Banner de cookies (1.ª capa) + Centro de Preferencias (2.ª capa) + envío de medición Nivel 1 / Nivel 2.
 * Sin Google Analytics ni servicios de terceros.
 */
?>
<style>
  .cookie-banner {
    position: fixed; left: 16px; right: 16px; bottom: 16px; z-index: 28;
    max-width: 820px; margin: 0 auto; padding: 18px 22px;
    background: var(--surface, #303134); color: var(--text, #e8eaed);
    border: 1px solid var(--line, #5f6368); border-radius: 16px;
    box-shadow: 0 12px 36px rgba(0,0,0,.32);
    display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;
    font: 14px/1.5 Roboto, Arial, sans-serif;
  }
  .cookie-banner[hidden] { display: none; }
  .cookie-text { flex: 1; min-width: 260px; }
  .cookie-text strong { display: block; font-size: 15px; margin-bottom: 4px; color: var(--text, #e8eaed); }
  .cookie-text span { color: var(--muted, #9aa0a6); font-size: 13.5px; display: block; }
  .cookie-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .cookie-btn {
    padding: 9px 15px; border-radius: 999px; font: 500 13px Roboto, Arial, sans-serif;
    cursor: pointer; border: 1px solid var(--line, #5f6368); background: var(--chip, #202124);
    color: var(--text, #e8eaed); transition: border-color .15s, opacity .15s;
  }
  .cookie-btn:hover { border-color: var(--blue, #4285f4); }
  .cookie-btn.primary {
    background: var(--blue, #4285f4); border-color: var(--blue, #4285f4); color: #fff;
  }
  .cookie-btn.primary:hover { opacity: .92; }

  dialog.cookie-prefs-dlg {
    border: 0; padding: 0; border-radius: 18px; width: min(560px, calc(100% - 24px));
    max-height: min(88dvh, 720px); overflow-y: auto;
    background: var(--surface, #303134); color: var(--text, #e8eaed);
    box-shadow: 0 16px 48px rgba(0,0,0,.45);
    font: 14px/1.55 Roboto, Arial, sans-serif;
  }
  dialog.cookie-prefs-dlg:not([open]) { display: none; }
  dialog.cookie-prefs-dlg::backdrop { background: rgba(32,33,36,.65); backdrop-filter: blur(2px); }
  .cp-box { padding: 24px; }
  .cp-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
  .cp-head h2 { margin: 0; font-size: 20px; font-weight: 500; }
  .cp-close {
    width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--line, #5f6368);
    background: var(--chip, #202124); color: var(--muted, #9aa0a6); font-size: 18px; cursor: pointer;
    display: grid; place-items: center; flex: none;
  }
  .cp-intro { margin: 0 0 16px; color: var(--muted, #9aa0a6); font-size: 13.5px; }
  .cp-cat {
    background: var(--chip, #202124); border: 1px solid var(--line, #5f6368);
    border-radius: 12px; padding: 14px 16px; margin-bottom: 12px;
  }
  .cp-cat-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 6px; }
  .cp-cat-title { font-weight: 500; font-size: 15px; }
  .cp-badge {
    font-size: 11.5px; font-weight: 500; padding: 2px 9px; border-radius: 999px;
    background: color-mix(in srgb, var(--blue, #4285f4) 15%, transparent); color: var(--blue, #4285f4);
  }
  .cp-cat p { margin: 0; font-size: 13px; color: var(--muted, #9aa0a6); }
  .cp-switch { position: relative; display: inline-flex; align-items: center; cursor: pointer; }
  .cp-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
  .cp-slider {
    width: 42px; height: 24px; border-radius: 999px; background: var(--line, #5f6368);
    position: relative; transition: background .15s;
  }
  .cp-slider::after {
    content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px;
    border-radius: 50%; background: #fff; transition: transform .15s;
  }
  .cp-switch input:checked + .cp-slider { background: var(--blue, #4285f4); }
  .cp-switch input:checked + .cp-slider::after { transform: translateX(18px); }
  .cp-links { display: flex; flex-wrap: wrap; gap: 12px; margin: 14px 0 18px; font-size: 13px; }
  .cp-links a { color: var(--blue, #4285f4); text-decoration: none; }
  .cp-links a:hover { text-decoration: underline; }
  .cp-receipt { font-size: 12px; color: var(--muted, #9aa0a6); margin: 0 0 14px; }
  .cp-receipt[hidden] { display: none; }
  .cp-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
</style>

<aside class="cookie-banner" id="cookieBanner" role="region" aria-label="Uso de cookies y privacidad" hidden>
  <div class="cookie-text">
    <strong>Uso de cookies y privacidad</strong>
    <span>Utilizamos cookies técnicas necesarias para el funcionamiento de Promptiful. Si nos autorizas, también utilizaremos cookies analíticas para conocer cómo se utiliza la plataforma y mejorarla. Puedes consultar y modificar tus preferencias en cualquier momento.</span>
  </div>
  <div class="cookie-actions">
    <button type="button" class="cookie-btn" id="cookieRejectAll">Solo necesarias</button>
    <button type="button" class="cookie-btn" id="cookieConfigure">Configurar</button>
    <button type="button" class="cookie-btn primary" id="cookieAcceptAll">Aceptar todas</button>
  </div>
</aside>

<dialog class="cookie-prefs-dlg" id="cookiePrefsDialog" aria-labelledby="cpTitle">
  <div class="cp-box">
    <div class="cp-head">
      <h2 id="cpTitle">Preferencias de cookies</h2>
      <button type="button" class="cp-close" id="cpClose" aria-label="Cerrar">&times;</button>
    </div>
    <p class="cp-intro">Gestiona tus preferencias de privacidad para Promptiful. Puedes cambiar o retirar tu consentimiento en cualquier momento.</p>

    <div class="cp-cat">
      <div class="cp-cat-head">
        <span class="cp-cat-title">1. Cookies técnicas necesarias</span>
        <span class="cp-badge">Siempre activas</span>
      </div>
      <p>Imprescindibles para la sesión de usuario, protección CSRF contra ataques, mantenimiento de tu historial anónimo, control antifraude de las cinco pruebas gratuitas y conservación de tu elección de cookies. No pueden desactivarse.</p>
    </div>

    <div class="cp-cat">
      <div class="cp-cat-head">
        <span class="cp-cat-title">2. Cookies analíticas</span>
        <label class="cp-switch" aria-label="Activar cookies analíticas">
          <input type="checkbox" id="cpAnalyticsToggle">
          <span class="cp-slider"></span>
        </label>
      </div>
      <p>Desactivadas por defecto. Si las activas, creamos un identificador analítico propio e independiente (<code>pf_aid</code>, 180 días) para medir visitantes recurrentes, tiempo entre visitas, recorrido entre páginas, uso del generador y conversión a registro. Nunca recogemos el contenido de tus prompts para estadísticas ni compartimos datos con terceros.</p>
    </div>

    <div class="cp-links">
      <a href="<?= esc(site_url('politica-cookies'), 'attr') ?>">Política de cookies</a>
      <a href="<?= esc(site_url('politica-privacidad'), 'attr') ?>">Política de privacidad</a>
      <a href="<?= esc(site_url('aviso-legal'), 'attr') ?>">Aviso legal</a>
    </div>

    <p class="cp-receipt" id="cpReceipt" hidden></p>

    <div class="cp-actions">
      <button type="button" class="cookie-btn" id="cpRejectAll">Rechazar todas las opcionales</button>
      <button type="button" class="cookie-btn" id="cpSaveCustom">Guardar mis preferencias</button>
      <button type="button" class="cookie-btn primary" id="cpAcceptAll">Aceptar todas</button>
    </div>
  </div>
</dialog>

<script>
  (function () {
    const banner = document.getElementById('cookieBanner');
    const dlg = document.getElementById('cookiePrefsDialog');
    const toggle = document.getElementById('cpAnalyticsToggle');
    const receiptEl = document.getElementById('cpReceipt');
    if (!banner || !dlg) return;

    function getConsentState() {
      const m = document.cookie.match(/(?:^|;\s*)pf_consent=([^;]+)/);
      if (!m) return null;
      try {
        const parsed = JSON.parse(decodeURIComponent(m[1]));
        if (parsed && typeof parsed === 'object') return parsed;
      } catch (_) {}
      if (m[1] === 'analytics') return { analytics: true, receipt_id: null };
      if (m[1] === 'necessary') return { analytics: false, receipt_id: null };
      return null;
    }

    function updateReceiptUI(state) {
      if (!receiptEl) return;
      if (state && state.receipt_id) {
        receiptEl.textContent = `Recibo de consentimiento vigente: ${state.receipt_id} (versión ${state.v || '1.0'})`;
        receiptEl.hidden = false;
      } else {
        receiptEl.hidden = true;
      }
    }

    async function saveConsent(action, analytics) {
      const PF = window.PF || {};
      if (!PF.consentUrl) return;
      try {
        const res = await fetch(PF.consentUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            [PF.csrfHeader]: PF.csrf,
          },
          body: JSON.stringify({ action, analytics }),
        });
        const json = await res.json();
        if (json && json.ok) {
          updateReceiptUI({ receipt_id: json.receipt_id, v: json.version });
          document.dispatchEvent(new CustomEvent('pf:consent-updated', {
            detail: { action, analytics, receipt_id: json.receipt_id, version: json.version }
          }));
          if (analytics) {
            trackVisit();
          }
        }
      } catch (_) {}
    }

    function trackVisit() {
      const PF = window.PF || {};
      if (!PF.analyticsTrack) return;
      const params = new URLSearchParams(window.location.search);
      fetch(PF.analyticsTrack, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          [PF.csrfHeader]: PF.csrf,
        },
        body: JSON.stringify({
          path: window.location.pathname || '/',
          referrer: document.referrer || '',
          utm_source: params.get('utm_source') || '',
          utm_medium: params.get('utm_medium') || '',
          utm_campaign: params.get('utm_campaign') || '',
        }),
      }).catch(() => {});
    }

    window.openCookiePreferences = function () {
      const state = getConsentState();
      if (toggle) toggle.checked = Boolean(state && state.analytics);
      updateReceiptUI(state);
      dlg.showModal();
    };

    document.getElementById('cookieRejectAll')?.addEventListener('click', () => {
      banner.hidden = true;
      saveConsent('reject_optional', false);
    });
    document.getElementById('cookieAcceptAll')?.addEventListener('click', () => {
      banner.hidden = true;
      saveConsent('accept_all', true);
    });
    document.getElementById('cookieConfigure')?.addEventListener('click', () => {
      window.openCookiePreferences();
    });

    document.getElementById('cpClose')?.addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });

    document.getElementById('cpRejectAll')?.addEventListener('click', () => {
      const prev = getConsentState();
      const action = prev && prev.analytics ? 'withdraw' : 'reject_optional';
      if (toggle) toggle.checked = false;
      banner.hidden = true;
      dlg.close();
      saveConsent(action, false);
    });
    document.getElementById('cpAcceptAll')?.addEventListener('click', () => {
      if (toggle) toggle.checked = true;
      banner.hidden = true;
      dlg.close();
      saveConsent('accept_all', true);
    });
    document.getElementById('cpSaveCustom')?.addEventListener('click', () => {
      const prev = getConsentState();
      const accepted = Boolean(toggle && toggle.checked);
      const action = (!accepted && prev && prev.analytics) ? 'withdraw' : 'custom';
      banner.hidden = true;
      dlg.close();
      saveConsent(action, accepted);
    });

    const current = getConsentState();
    if (!current) {
      banner.hidden = false;
    }
    // Nivel 1 siempre registra agregados diarios en servidor; Nivel 2 solo si pf_consent incluye analytics=true
    trackVisit();
  })();
</script>

<?php if (ENVIRONMENT !== 'production'): ?>
<?php
  $req    = service('request');
  $hasAid = is_string($req->getCookie('pf_aid')) && $req->getCookie('pf_aid') !== '';
  $hasVid = is_string($req->getCookie('pf_vid')) && $req->getCookie('pf_vid') !== '';
?>
<script>
  /**
   * Suite de Auditoría de Consentimiento de Cookies - Promptiful (solo entorno de desarrollo).
   * Nota: `pf_aid` y `pf_vid` son HttpOnly (invisibles a document.cookie), por lo que su presencia real
   * se verifica desde el servidor en cada carga y tras cada cambio de consentimiento.
   */
  (function () {
    const serverState = {
      pf_aid_exists: <?= $hasAid ? 'true' : 'false' ?>,
      pf_vid_exists: <?= $hasVid ? 'true' : 'false' ?>
    };

    function getClientCookie(name) {
      const value = `; ${document.cookie}`;
      const parts = value.split(`; ${name}=`);
      if (parts.length === 2) return parts.pop().split(';').shift();
      return null;
    }

    window.auditCookieConsent = function (latestUpdate = null) {
      console.log('%c=== AUDITORÍA DE COOKIES PROMPTIFUL (DEV) ===', 'color: #1A73E8; font-weight: bold; font-size: 13px;');
      const rawConsent = getClientCookie('pf_consent');
      let parsedConsent = null;
      if (rawConsent) {
        try { parsedConsent = JSON.parse(decodeURIComponent(rawConsent)); } catch (_) {}
      }

      const analyticsAccepted = latestUpdate ? Boolean(latestUpdate.analytics) : Boolean(parsedConsent && parsedConsent.analytics);
      const aidActive = latestUpdate ? Boolean(latestUpdate.analytics) : serverState.pf_aid_exists;

      console.log('1. Cookie de Preferencias (pf_consent):', parsedConsent ? parsedConsent : (rawConsent || 'No establecida (normal antes de interactuar)'));
      console.log('2. Cookie funcional (pf_vid, HttpOnly):', serverState.pf_vid_exists ? 'Activa (cuota/historial)' : 'No creada aún');
      console.log('3. Cookie analítica Nivel 2 (pf_aid, HttpOnly):', aidActive ? 'ACTIVA (180 días)' : 'NO existe');

      if (aidActive && !analyticsAccepted) {
        console.error(' ❌ ERROR CRÍTICO AEPD: La cookie analítica pf_aid existe SIN consentimiento analítico activo.');
      } else if (!aidActive && !analyticsAccepted) {
        console.log(' ✅ CORRECTO: pf_aid NO existe sin consentimiento analítico.');
      } else if (aidActive && analyticsAccepted) {
        console.log(' ✅ CORRECTO: pf_aid activa tras consentimiento expreso.');
      }
      console.log('💡 Puedes verificar las cookies HttpOnly en DevTools → Application → Cookies.');
    };

    document.addEventListener('pf:consent-updated', e => {
      window.auditCookieConsent(e.detail);
    });

    if (new URLSearchParams(window.location.search).get('audit_cookies') === '1' || <?= ENVIRONMENT === 'development' ? 'true' : 'false' ?>) {
      window.auditCookieConsent();
    }
  })();
</script>
<?php endif; ?>
