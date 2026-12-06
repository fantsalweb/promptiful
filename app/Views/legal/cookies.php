<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Política de cookies · Promptiful</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ctext x='32' y='50' font-family='Arial' font-size='56' font-weight='700' text-anchor='middle' fill='%234285f4'%3EP%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root { --blue:#4285f4; --text:#202124; --muted:#5f6368; --line:#dfe1e5; --bg:#fff; --surface:#fff; --chip:#f8f9fa; }
  @media (prefers-color-scheme: dark) {
    :root { --text:#e8eaed; --muted:#9aa0a6; --line:#5f6368; --bg:#202124; --surface:#303134; --chip:#303134; }
  }
  * { box-sizing:border-box; }
  body { margin:0; background:var(--bg); color:var(--text); font:15px/1.65 Roboto, Arial, sans-serif; }
  header { padding:16px 24px; border-bottom:1px solid var(--line); background:var(--surface); display:flex; justify-content:space-between; align-items:center; }
  header a { color:var(--blue); text-decoration:none; font-weight:500; }
  main { max-width:860px; margin:36px auto 64px; padding:0 20px; }
  h1 { font:600 28px/1.2 Outfit, sans-serif; margin:0 0 8px; }
  h2 { font:500 20px/1.3 Outfit, sans-serif; margin:28px 0 10px; }
  p, li { color:var(--text); }
  .muted { color:var(--muted); font-size:14px; }
  .table-wrap { width:100%; overflow-x:auto; margin:16px 0; background:var(--surface); border:1px solid var(--line); border-radius:10px; }
  table { width:100%; min-width:520px; border-collapse:collapse; margin:0; font-size:14px; }
  th, td { padding:10px 14px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top; }
  th { background:var(--chip); color:var(--muted); font-size:12.5px; text-transform:uppercase; }
  tr:last-child td { border-bottom:0; }
  .notice-box { padding:14px 16px; border-left:3px solid var(--blue); background:var(--chip); border-radius:0 10px 10px 0; font-size:14px; color:var(--muted); }
</style>
</head>
<body>
<header>
  <a href="<?= esc(site_url('/'), 'attr') ?>">← Volver a Promptiful</a>
  <a href="<?= esc(site_url('politica-privacidad'), 'attr') ?>">Política de privacidad</a>
</header>
<main>
  <h1>Política de cookies</h1>
  <p class="muted">Última actualización: diciembre de 2026 · Versión del consentimiento: 1.0</p>

  <p>En Promptiful utilizamos cookies y tecnologías de almacenamiento local propias. No utilizamos cookies publicitarias ni herramientas de seguimiento de terceros como Google Analytics.</p>

  <h2>1. Cookies y almacenamiento técnico necesario (sin consentimiento opcional)</h2>
  <p>Son imprescindibles para prestar el servicio solicitado, mantener la seguridad, conservar la preferencia de consentimiento y evitar abusos en las pruebas gratuitas:</p>
  <div class="table-wrap">
  <table>
    <thead><tr><th>Nombre</th><th>Tipo</th><th>Finalidad</th><th>Duración</th></tr></thead>
    <tbody>
      <tr><td><code>ci_session</code></td><td>Cookie HTTP (propia)</td><td>Gestión de la sesión de usuario autenticado.</td><td>2 horas (sesión)</td></tr>
      <tr><td><code>csrf_cookie_name</code></td><td>Cookie HTTP (propia)</td><td>Protección de seguridad frente a falsificación de peticiones (CSRF).</td><td>Sesión / 2 horas</td></tr>
      <tr><td><code>pf_vid</code></td><td>Cookie HTTP (<code>HttpOnly</code>, propia)</td><td>Identificador funcional para controlar la cuota de prueba gratuita (5 consultas en portada / 15 en herramienta pública) y asociar el historial anónimo de prompts si el usuario lo utiliza.</td><td>1 año</td></tr>
      <tr><td><code>pf_consent</code></td><td>Cookie HTTP (propia)</td><td>Conserva las preferencias de cookies elegidas y el código de recibo de consentimiento.</td><td>180 días</td></tr>
      <tr><td><code>pf_side</code></td><td><code>localStorage</code></td><td>Recuerda si el panel lateral del historial está abierto o cerrado.</td><td>Persistente en navegador</td></tr>
      <tr><td><code>pf_view_used</code>, <code>pf_idea</code></td><td><code>sessionStorage</code></td><td>Control visual de pruebas en portada y traslado temporal de la idea al abrir la herramienta.</td><td>Pestaña actual</td></tr>
    </tbody>
  </table>
  </div>

  <h2>2. Cookies analíticas (solo tras consentimiento expreso)</h2>
  <p>Permanecen desactivadas por defecto y solo se crean si pulsas «Aceptar todas» o activas las cookies analíticas en el centro de preferencias:</p>
  <div class="table-wrap">
  <table>
    <thead><tr><th>Nombre</th><th>Tipo</th><th>Finalidad</th><th>Duración</th></tr></thead>
    <tbody>
      <tr><td><code>pf_aid</code></td><td>Cookie HTTP (<code>HttpOnly</code>, propia)</td><td>Identificador analítico independiente para medir visitantes recurrentes, tiempo entre visitas, recorrido entre páginas, uso del generador y conversión a registro. Nunca se usa para leer el contenido de tus prompts ni se vincula con <code>pf_vid</code> cuando rechazas las analíticas.</td><td>180 días</td></tr>
    </tbody>
  </table>
  </div>

  <h2>3. Medición agregada sin cookies</h2>
  <p>Con independencia de las cookies analíticas, el servidor contabiliza totales diarios puramente agregados (páginas vistas por ruta, clasificación general de dispositivo, origen/campaña UTM sanitizada y total de generaciones por categoría) sin instalar cookies analíticas ni almacenar identificadores individuales o direcciones IP.</p>

  <h2>4. Cómo gestionar o retirar tu consentimiento</h2>
  <p>Puedes modificar o retirar tu consentimiento en cualquier momento desde el enlace permanente <strong>«Preferencias de cookies»</strong> situado en el pie de página de Promptiful. Al retirar el consentimiento analítico, se detiene el seguimiento individual y se elimina la cookie <code>pf_aid</code> de tu dispositivo.</p>

  <div class="notice-box">
    Nota: Para la puesta en producción pública de esta política, el titular deberá revisar y completar los datos identificativos y de contacto en el <a href="<?= esc(site_url('aviso-legal'), 'attr') ?>">Aviso legal</a>.
  </div>
</main>
</body>
</html>
