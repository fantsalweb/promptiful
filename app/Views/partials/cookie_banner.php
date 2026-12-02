<?php
/**
 * Aviso de cookies (técnicas vs analítica) y carga condicional de analítica / Google Analytics 4.
 *
 * @var string|null $gaMeasurementId
 */
$gaId = trim((string) ($gaMeasurementId ?? ''));
?>
<style>
  .cookie-banner {
    position: fixed; left: 16px; right: 16px; bottom: 16px; z-index: 60;
    max-width: 780px; margin: 0 auto; padding: 16px 20px;
    background: var(--surface, #fff); color: var(--text, #202124);
    border: 1px solid var(--line, #dfe1e5); border-radius: 16px;
    box-shadow: 0 12px 36px rgba(0,0,0,.22);
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    font: 14px/1.5 Roboto, Arial, sans-serif;
  }
  .cookie-banner[hidden] { display: none; }
  .cookie-text { flex: 1; min-width: 240px; }
  .cookie-text strong { display: block; font-size: 14.5px; margin-bottom: 2px; }
  .cookie-text span { color: var(--muted, #5f6368); font-size: 13px; }
  .cookie-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .cookie-btn {
    padding: 8px 14px; border-radius: 999px; font: 500 13px Roboto, Arial, sans-serif;
    cursor: pointer; border: 1px solid var(--line, #dfe1e5); background: var(--chip, #f8f9fa);
    color: var(--text, #202124); transition: opacity .15s;
  }
  .cookie-btn:hover { opacity: .88; }
  .cookie-btn.accept {
    background: var(--blue, #4285f4); border-color: var(--blue, #4285f4); color: #fff;
  }
</style>

<aside class="cookie-banner" id="cookieBanner" role="region" aria-label="Aviso de cookies" hidden>
  <div class="cookie-text">
    <strong>Uso de cookies y analítica</strong>
    <span>Usamos cookies técnicas necesarias para tu sesión, cuota e historial. Si aceptas la analítica, medimos las visitas y el uso del generador para mejorar Promptiful.</span>
  </div>
  <div class="cookie-actions">
    <button type="button" class="cookie-btn" id="cookieNecessary">Solo necesarias</button>
    <button type="button" class="cookie-btn accept" id="cookieAccept">Aceptar analítica</button>
  </div>
</aside>

<script>
  (function () {
    const GA_ID = <?= json_encode($gaId) ?>;
    const banner = document.getElementById('cookieBanner');
    const btnNecessary = document.getElementById('cookieNecessary');
    const btnAccept = document.getElementById('cookieAccept');
    if (!banner) return;

    let trackedThisPage = false;

    function getConsent() {
      const m = document.cookie.match(/(?:^|;\s*)pf_consent=(necessary|analytics)/);
      return m ? m[1] : null;
    }

    function setConsent(val) {
      document.cookie = `pf_consent=${val}; path=/; max-age=15552000; SameSite=Lax`;
    }

    function loadGoogleAnalytics() {
      if (!GA_ID || window.__pfGaLoaded) return;
      window.__pfGaLoaded = true;
      const s = document.createElement('script');
      s.async = true;
      s.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(GA_ID)}`;
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      function gtag(){ window.dataLayer.push(arguments); }
      window.gtag = gtag;
      gtag('js', new Date());
      gtag('config', GA_ID);
    }

    function trackPageview() {
      if (trackedThisPage) return;
      const PF = window.PF || {};
      if (!PF.analyticsTrack) return;
      trackedThisPage = true;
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
        }),
      }).catch(() => {});
    }

    function applyAnalyticsIfConsented() {
      if (getConsent() === 'analytics') {
        loadGoogleAnalytics();
        trackPageview();
      }
    }

    window.openCookieBanner = function () {
      banner.hidden = false;
    };

    btnNecessary?.addEventListener('click', () => {
      setConsent('necessary');
      banner.hidden = true;
    });

    btnAccept?.addEventListener('click', () => {
      setConsent('analytics');
      banner.hidden = true;
      applyAnalyticsIfConsented();
    });

    const current = getConsent();
    if (!current) {
      banner.hidden = false;
    } else if (current === 'analytics') {
      applyAnalyticsIfConsented();
    }
  })();
</script>
