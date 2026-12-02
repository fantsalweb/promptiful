<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aviso legal · Promptiful</title>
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
  .muted { color:var(--muted); font-size:14px; }
  .notice-box { padding:14px 16px; border-left:3px solid var(--blue); background:var(--chip); border-radius:0 10px 10px 0; font-size:14px; color:var(--muted); margin:16px 0; }
</style>
</head>
<body>
<header>
  <a href="<?= esc(site_url('/'), 'attr') ?>">← Volver a Promptiful</a>
  <a href="<?= esc(site_url('politica-privacidad'), 'attr') ?>">Política de privacidad</a>
</header>
<main>
  <h1>Aviso legal</h1>
  <p class="muted">Información general en cumplimiento del artículo 10 de la Ley 34/2002 (LSSI-CE)</p>

  <div class="notice-box">
    <strong>Datos identificativos del titular (pendientes de completar antes de publicar en producción):</strong>
    <ul>
      <li>Titular / Razón social: <em>[A completar por el titular]</em></li>
      <li>NIF / CIF: <em>[A completar por el titular]</em></li>
      <li>Domicilio: <em>[A completar por el titular]</em></li>
      <li>Correo electrónico de contacto: <em>[A completar por el titular]</em></li>
    </ul>
  </div>

  <h2>1. Objeto</h2>
  <p>Promptiful es una herramienta web diseñada para ayudar a las personas usuarias a estructurar instrucciones (prompts) destinadas a modelos de inteligencia artificial.</p>

  <h2>2. Condiciones de uso</h2>
  <p>El usuario se compromete a utilizar la plataforma de forma lícita y a no introducir datos personales, contraseñas ni información confidencial de terceros en las peticiones enviadas al generador.</p>

  <h2>3. Propiedad intelectual y enlaces externos</h2>
  <p>Los contenidos, código e interfaz de Promptiful pertenecen a su titular. Los enlaces hacia herramientas externas de inteligencia artificial dirigen a servicios independientes ajenos a Promptiful.</p>
</main>
</body>
</html>
