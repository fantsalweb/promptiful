<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promptiful - beautiful prompt</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ctext x='32' y='50' font-family='Arial' font-size='56' font-weight='700' text-anchor='middle' fill='%234285f4'%3EP%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
  html, body { height: 100%; margin: 0; }
  * { box-sizing: border-box; }
  footer { width: 100%; padding: 14px 20px; font-size: 13px; color: var(--muted); text-align: center; background: var(--chip); border-top: 1px solid var(--line); margin-top: auto; }
</style>
</head>
<body class="tool-standalone">

<main style="width:100%; display:flex; flex-direction:column; align-items:center;">
  <?= view('partials/tool_component', [
      'appUrl'      => $appUrl,
      'pf'          => $pf,
      'showLogo'    => true,
      'showHistory' => true,
      'showTopbar'  => true,
      'limit'       => null,
  ]) ?>
</main>

<footer>Promptiful · beautiful prompt</footer>
<?= view('partials/cookie_banner', ['gaMeasurementId' => $gaMeasurementId ?? '']) ?>
</body>
</html>
