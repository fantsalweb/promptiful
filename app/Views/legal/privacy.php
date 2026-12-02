<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Política de privacidad · Promptiful</title>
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
  <a href="<?= esc(site_url('politica-cookies'), 'attr') ?>">Política de cookies</a>
</header>
<main>
  <h1>Política de privacidad</h1>
  <p class="muted">Última actualización: diciembre de 2026</p>

  <div class="notice-box">
    <strong>Responsable del tratamiento (pendiente de completar por el titular antes de publicar):</strong> Nombre o razón social, NIF/CIF, domicilio y correo electrónico de contacto para el ejercicio de derechos.
  </div>

  <h2>1. Qué datos tratamos y con qué finalidad</h2>
  <ul>
    <li><strong>Generación de prompts mediante DeepSeek:</strong> Las peticiones y respuestas que escribes en el generador se envían a la API de DeepSeek para formular preguntas y elaborar el prompt final. No debes introducir contraseñas, datos personales ni información confidencial.</li>
    <li><strong>Historial de generaciones:</strong> Los prompts generados se almacenan en la base de datos vinculados al identificador técnico de navegador (<code>pf_vid</code>) para que puedas consultarlos, editarlos o borrarlos cuando quieras.</li>
    <li><strong>Registro e inicio de sesión:</strong> Si creas una cuenta, tratamos tu correo electrónico y una contraseña almacenada mediante hash criptográfico seguro (<code>PASSWORD_DEFAULT</code>) para darte acceso al área privada.</li>
    <li><strong>Seguridad y control antifraude:</strong> Para evitar abusos y aplicar el límite de pruebas gratuitas, registramos un resumen criptográfico con sal de la dirección IP (<code>ip_hash</code>, nunca la IP en claro en la aplicación) y el identificador técnico <code>pf_vid</code> durante la ventana de control. Además, la infraestructura del servidor web o proveedor de alojamiento puede registrar direcciones IP en sus logs técnicos de acceso HTTP.</li>
    <li><strong>Analítica avanzada (solo con consentimiento):</strong> Únicamente si aceptas las cookies analíticas tratamos un identificador analítico separado (<code>pf_aid</code>) para medir retorno, sesiones y conversión a registro. Nunca utilizamos el contenido de tus prompts para fines estadísticos.</li>
    <li><strong>Registro de consentimiento:</strong> Conservamos un recibo técnico (<code>receipt_id</code> aleatorio, fecha, versión y categorías elegidas) para acreditar tu decisión sin almacenar IP, correo ni identificadores de cuenta.</li>
  </ul>

  <h2>2. Derechos de las personas usuarias</h2>
  <p>De conformidad con el Reglamento (UE) 2016/679 (RGPD), puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad, así como retirar el consentimiento prestado en cualquier momento, escribiendo al correo de contacto del responsable indicado en el Aviso legal o borrando tu historial directamente desde la herramienta.</p>
</main>
</body>
</html>
