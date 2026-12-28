<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<title>Promptiful - beautiful prompt</title>
<meta name="description" content="Promptiful convierte una idea sencilla en un prompt profesional para ChatGPT, Claude, Gemini y cualquier otra IA. Sin saber de prompt engineering.">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ctext x='32' y='50' font-family='Arial' font-size='56' font-weight='700' text-anchor='middle' fill='%234285f4'%3EP%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --blue: #4285f4;
    --red: #ea4335;
    --yellow: #fbbc05;
    --green: #34a853;
    --btn: #1a73e8;          /* azul más oscuro para botones: el texto blanco cumple el contraste */
    --btn-hover: #1765cc;
    --text: #202124;
    --muted: #5f6368;
    --line: #dfe1e5;
    --bg: #fff;
    --surface: #fff;
    --chip: #f8f9fa;
    --shadow: 0 1px 6px rgba(32,33,36,.18);
    --shadow-lg: 0 8px 30px rgba(32,33,36,.12);
  }
  @media (prefers-color-scheme: dark) {
    :root {
      --text: #e8eaed;
      --muted: #9aa0a6;
      --line: #3c4043;
      --bg: #202124;
      --surface: #292a2d;
      --chip: #2b2c2f;
      --shadow: 0 1px 6px rgba(0,0,0,.5);
      --shadow-lg: 0 8px 30px rgba(0,0,0,.45);
    }
  }
  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; scroll-padding-top: 76px; }
  @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
  body {
    margin: 0; background: var(--bg); color: var(--text);
    font: 16px/1.6 Roboto, Arial, sans-serif; -webkit-font-smoothing: antialiased;
  }
  h1, h2, h3 { font-family: "Product Sans", "Google Sans", Outfit, sans-serif; font-weight: 500; line-height: 1.15; margin: 0; }
  a { color: inherit; }
  ol, ul { list-style: none; padding: 0; margin: 0; }
  :focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; border-radius: 4px; }
  .container { max-width: 1080px; margin: 0 auto; padding: 0 24px; }

  /* Colores del logo como variable reutilizable */
  .c-blue { --c: var(--blue); } .c-red { --c: var(--red); } .c-yellow { --c: var(--yellow); } .c-green { --c: var(--green); }

  .skip { position: absolute; left: -9999px; top: 8px; background: var(--btn); color: #fff; padding: 8px 14px; border-radius: 8px; z-index: 100; }
  .skip:focus { left: 12px; }

  /* Marca: mismas letras de colores que la herramienta */
  .wordmark { font-family: "Product Sans", "Google Sans", Outfit, sans-serif; font-weight: 500; letter-spacing: -1px; line-height: 1; text-decoration: none; }
  .wordmark span:nth-child(5n+1) { color: var(--blue); }
  .wordmark span:nth-child(5n+2) { color: var(--red); }
  .wordmark span:nth-child(5n+3) { color: var(--yellow); }
  .wordmark span:nth-child(5n+4) { color: var(--green); }
  .wordmark span:nth-child(5n+5) { color: var(--red); }

  .strip { height: 4px; background: linear-gradient(90deg, var(--blue) 0 25%, var(--red) 25% 50%, var(--yellow) 50% 75%, var(--green) 75% 100%); }

  /* Botones */
  .btn {
    display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 999px;
    font: 500 15px Roboto, Arial, sans-serif; text-decoration: none; border: 1px solid transparent; cursor: pointer;
    white-space: nowrap; transition: background .15s, box-shadow .15s;
  }
  .btn-primary { background: var(--btn); color: #fff; }
  .btn-primary:hover { background: var(--btn-hover); box-shadow: var(--shadow); }
  .btn-ghost { border-color: var(--line); color: var(--text); background: transparent; }
  .btn-ghost:hover { background: var(--chip); }
  .btn-lg { padding: 13px 26px; font-size: 16px; }

  /* Header */
  .site-header {
    position: sticky; top: 0; z-index: 50; border-bottom: 1px solid var(--line);
    background: color-mix(in srgb, var(--bg) 88%, transparent); backdrop-filter: blur(8px);
  }
  .bar { display: flex; align-items: center; gap: 20px; height: 64px; }
  .bar .wordmark { font-size: 28px; flex: none; }
  .nav { display: flex; gap: 4px; margin-left: auto; }
  .nav a { padding: 8px 12px; border-radius: 8px; text-decoration: none; font-size: 15px; color: var(--muted); white-space: nowrap; }
  .nav a:hover { background: var(--chip); color: var(--text); }
  .nav-toggle {
    display: none; align-items: center; justify-content: center; width: 40px; height: 40px; padding: 0;
    border-radius: 10px; border: 1px solid var(--line); background: var(--surface); color: var(--text);
    cursor: pointer; flex: none;
  }
  .nav-toggle:hover { background: var(--chip); }
  .nav-toggle svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
  .nav-scrim {
    position: fixed; inset: 0; z-index: 60; background: rgba(32,33,36,.5);
    opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .22s ease, visibility .22s ease;
  }
  .nav-scrim.open { opacity: 1; visibility: visible; pointer-events: auto; }
  .mobile-nav {
    position: fixed; top: 0; left: 0; bottom: 0; z-index: 70; width: min(300px, 85vw);
    background: var(--bg); border-right: 1px solid var(--line); box-shadow: 0 0 24px rgba(0,0,0,.35);
    display: flex; flex-direction: column; padding: 12px 16px 20px;
    transform: translateX(-100%); visibility: hidden; pointer-events: none;
    transition: transform .22s ease, visibility .22s ease;
  }
  .mobile-nav.open { transform: translateX(0); visibility: visible; pointer-events: auto; }
  .mobile-nav-head {
    display: flex; align-items: center; gap: 12px; padding-bottom: 12px; margin-bottom: 8px;
    border-bottom: 1px solid var(--line);
  }
  .mobile-nav-head .wordmark { font-size: 24px; }
  .nav-close {
    width: 36px; height: 36px; padding: 0; border-radius: 10px; border: 1px solid var(--line);
    background: var(--surface); color: var(--text); font-size: 20px; line-height: 1;
    cursor: pointer; display: grid; place-items: center; flex: none;
  }
  .nav-close:hover { background: var(--chip); }
  .mobile-nav-links { display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
  .mobile-nav-links a {
    padding: 11px 12px; border-radius: 10px; text-decoration: none; font-size: 15px; color: var(--text);
  }
  .mobile-nav-links a:hover { background: var(--chip); }
  body.nav-open { overflow: hidden; }

  /* Hero */
  .hero { padding: 48px 0 56px; }
  .hero-grid { display: flex; flex-direction: column; align-items: center; gap: 32px; }
  .hero-copy { max-width: 780px; margin: 0 auto; text-align: center; }
  .eyebrow {
    display: inline-flex; align-items: center; gap: 10px; margin: 0 0 18px; padding: 6px 14px;
    border: 1px solid var(--line); border-radius: 999px; background: var(--surface); font-size: 14px; color: var(--muted);
  }
  .dots { display: inline-flex; gap: 4px; }
  .dots i { width: 8px; height: 8px; border-radius: 50%; }
  .dots i:nth-child(1) { background: var(--blue); } .dots i:nth-child(2) { background: var(--red); }
  .dots i:nth-child(3) { background: var(--yellow); } .dots i:nth-child(4) { background: var(--green); }
  .hero h1 { font-size: clamp(34px, 5vw, 56px); letter-spacing: -1px; }
  .hl { background: linear-gradient(90deg, var(--blue), var(--red), var(--yellow), var(--green)) no-repeat 0 94% / 100% .14em; padding-bottom: .05em; }
  .lead { font-size: 18px; color: var(--muted); max-width: 40em; margin: 16px auto 0; }


  /* Vídeo o GIF de demostración (o su hueco) */
  .hero-media {
    width: 100%; overflow: hidden; background: var(--chip);
    border: 1px solid var(--line); border-radius: 20px; box-shadow: var(--shadow-lg);
    display: flex; flex-direction: column;
  }
  .hero-media::before { content: ""; display: block; height: 6px; flex: none; background: linear-gradient(90deg, var(--blue) 0 25%, var(--red) 25% 50%, var(--yellow) 50% 75%, var(--green) 75% 100%); }
  .hero-media video, .hero-media img { display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: contain; background: #000; }
  .hero-media img { background: var(--chip); }
  .media-placeholder { aspect-ratio: 16 / 9; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 24px; text-align: center; }
  .media-placeholder strong { font-family: "Product Sans", "Google Sans", Outfit, sans-serif; font-size: 20px; font-weight: 500; }
  .media-placeholder span:last-child { font-size: 14px; color: var(--muted); }
  .play { display: grid; place-items: center; width: 64px; height: 64px; margin-bottom: 6px; border-radius: 50%; background: var(--btn); }
  .play svg { width: 32px; height: 32px; fill: #fff; }

  /* Etiquetas con el color del logo (fondo suave: el texto siempre es legible) */
  .tag {
    display: inline-flex; align-items: center; gap: 6px; margin-right: 6px; padding: 1px 10px 1px 8px; border-radius: 999px;
    font-size: 12px; font-weight: 500; color: var(--text);
    background: color-mix(in srgb, var(--c) 14%, transparent); border: 1px solid color-mix(in srgb, var(--c) 40%, transparent);
  }
  .tag::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: var(--c); }

  /* Secciones */
  .section { padding: 76px 0; }
  .section.alt { background: var(--chip); }
  .section-head { max-width: 640px; margin: 0 auto 44px; text-align: center; }
  .section-head h2 { font-size: clamp(28px, 3.6vw, 40px); letter-spacing: -.5px; }
  .section-head p { margin: 14px 0 0; font-size: 18px; color: var(--muted); }
  .kicker { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 14px; color: var(--muted); }
  .kicker::before { content: ""; width: 10px; height: 10px; border-radius: 50%; background: var(--c, var(--blue)); }

  .grid { display: grid; gap: 20px; }
  .grid-2 { grid-template-columns: repeat(2, 1fr); }
  .grid-3 { grid-template-columns: repeat(3, 1fr); }
  .grid-4 { grid-template-columns: repeat(4, 1fr); }
  .ex-wide { grid-column: 1 / -1; }

  .card { position: relative; overflow: hidden; background: var(--surface); border: 1px solid var(--line); border-radius: 16px; padding: 24px; }
  .card.accent::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 4px; background: var(--c); }
  .card h3 { font-size: 20px; margin-bottom: 8px; }
  .card p { margin: 0; font-size: 15px; color: var(--muted); }
  .icon { display: grid; place-items: center; width: 44px; height: 44px; margin-bottom: 16px; border-radius: 50%; background: var(--c); }
  .icon svg { width: 22px; height: 22px; fill: #fff; }
  .c-yellow .icon svg { fill: #202124; }

  /* Números: cada uno con un color del logo (el amarillo lleva texto oscuro para el contraste) */
  .num {
    display: grid; place-items: center; flex: none; width: 48px; height: 48px; margin-bottom: 16px; border-radius: 50%;
    background: var(--c); color: #fff; font: 600 24px Outfit, sans-serif;
  }
  .c-yellow .num { color: #202124; }

  .anat { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
  .anat li { display: flex; gap: 14px; padding: 18px; background: var(--surface); border: 1px solid var(--line); border-radius: 14px; }
  .anat .num { width: 40px; height: 40px; margin: 0; font-size: 20px; }
  .anat h3 { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px; font-size: 17px; }
  .anat p { margin: 0; font-size: 14px; color: var(--muted); }
  .anat-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
  .anat-tab {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px;
    border-radius: 999px; border: 1px solid var(--line); background: var(--surface);
    color: var(--text); font: 500 14px Roboto, Arial, sans-serif; cursor: pointer;
    transition: all .15s ease;
  }
  .anat-tab:hover { border-color: var(--blue); background: var(--chip); }
  .anat-tab.active {
    background: var(--blue); border-color: var(--blue); color: #fff;
    box-shadow: 0 2px 6px rgba(66,133,244,.25);
  }
  .anat-subtabs { display: flex; flex-wrap: wrap; gap: 6px; margin: -4px 0 14px; }
  .anat-subtabs[hidden] { display: none; }
  .anat-subtab {
    display: inline-flex; align-items: center; padding: 5px 13px;
    border-radius: 999px; border: 1px solid var(--line); background: var(--chip);
    color: var(--muted); font: 500 13px Roboto, Arial, sans-serif; cursor: pointer;
    transition: all .15s ease;
  }
  .anat-subtab:hover { border-color: var(--blue); color: var(--text); }
  .anat-subtab.active {
    background: color-mix(in srgb, var(--blue) 14%, transparent);
    border-color: var(--blue); color: var(--text);
  }
  .anat-sub { margin: 0 0 20px; font-size: 14px; color: var(--muted); }
  .badge { padding: 2px 9px; border: 1px solid var(--line); border-radius: 999px; font: 500 12px Roboto, Arial, sans-serif; color: var(--muted); }
  .badge.req { color: var(--text); background: color-mix(in srgb, var(--blue) 14%, transparent); border-color: color-mix(in srgb, var(--blue) 40%, transparent); }
  .badge.cond { color: var(--text); background: color-mix(in srgb, var(--yellow) 20%, transparent); border-color: color-mix(in srgb, var(--yellow) 55%, transparent); }

  .ex-head { display: flex; align-items: center; margin-bottom: 14px; }
  .quote { margin: 0 0 14px; padding: 12px 14px; background: var(--chip); border-radius: 10px; font-style: italic; }
  .excerpt-label { margin: 0 0 6px; font-size: 13px; color: var(--muted); }
  .excerpt {
    margin: 0; padding: 12px 14px; border-left: 4px solid var(--c); border-radius: 0 10px 10px 0;
    background: color-mix(in srgb, var(--c) 8%, transparent); font-size: 14px; line-height: 1.6;
    max-height: 240px; overflow-y: auto; scrollbar-gutter: stable;
  }
  .excerpt > :first-child { margin-top: 0; }
  .excerpt > :last-child { margin-bottom: 0; }
  .excerpt h4 {
    margin: 12px 0 4px; font-family: "Product Sans", "Google Sans", Outfit, sans-serif;
    font-size: 14px; font-weight: 600; color: var(--text); letter-spacing: .1px;
  }
  .excerpt p { margin: 0 0 8px; }
  .excerpt ul, .excerpt ol { margin: 0 0 8px; padding-left: 20px; }
  .excerpt ul { list-style: disc; }
  .excerpt ol { list-style: decimal; }
  .excerpt li { margin-bottom: 3px; }
  .excerpt code {
    padding: 1px 5px; border-radius: 4px; background: color-mix(in srgb, var(--text) 8%, transparent);
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12.5px;
  }
  .excerpt pre {
    margin: 8px 0; padding: 10px 12px; border-radius: 8px; overflow-x: auto;
    background: color-mix(in srgb, var(--text) 7%, transparent);
  }
  .excerpt pre code { padding: 0; background: transparent; }
  .note { margin: 28px 0 0; text-align: center; font-size: 14px; color: var(--muted); }

  .faq { display: grid; gap: 12px; max-width: 760px; margin: 0 auto; }
  details { padding: 0 20px; background: var(--surface); border: 1px solid var(--line); border-left: 4px solid var(--c); border-radius: 14px; }
  summary { display: flex; justify-content: space-between; gap: 16px; padding: 18px 0; font-size: 17px; font-weight: 500; cursor: pointer; list-style: none; }
  summary::-webkit-details-marker { display: none; }
  summary::after { content: "+"; font-size: 24px; line-height: 1; color: var(--muted); }
  details[open] summary::after { content: "−"; }
  details p { margin: 0 0 18px; color: var(--muted); }

  .cta { position: relative; overflow: hidden; max-width: 880px; margin: 0 auto; padding: 56px 24px 48px; text-align: center; background: var(--surface); border: 1px solid var(--line); border-radius: 24px; }
  .cta .strip { position: absolute; inset: 0 0 auto 0; height: 6px; }
  .cta h2 { font-size: clamp(28px, 3.6vw, 40px); }
  .cta p { margin: 14px auto 28px; max-width: 32em; font-size: 18px; color: var(--muted); }
  .bar-actions { display: flex; align-items: center; gap: 10px; }
  .cta-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }

  /* Modal de Acceso / Registro */
  .auth-dialog {
    border: 0; padding: 0; border-radius: 20px; width: min(440px, calc(100% - 32px));
    background: var(--surface); color: var(--text); box-shadow: 0 16px 48px rgba(0,0,0,.35);
    max-height: calc(100dvh - 32px); overflow-y: auto;
  }
  .auth-dialog::backdrop { background: rgba(32,33,36,.6); backdrop-filter: blur(2px); }
  .auth-box { padding: 28px 28px 24px; }
  .auth-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
  .auth-head h2 { margin: 0; font-size: 24px; font-weight: 600; }
  .auth-sub { margin: 4px 0 0; font-size: 14px; color: var(--muted); }
  .auth-close {
    width: 34px; height: 34px; border-radius: 50%; border: 1px solid var(--line);
    background: var(--chip); color: var(--muted); font-size: 20px; line-height: 1;
    cursor: pointer; display: grid; place-items: center; flex: none;
  }
  .auth-close:hover { color: var(--text); border-color: var(--muted); }
  .auth-field { margin-bottom: 16px; text-align: left; }
  .auth-field label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text); }
  .auth-field input {
    width: 100%; padding: 11px 14px; border-radius: 10px; border: 1px solid var(--line);
    background: var(--bg); color: var(--text); font: 15px Roboto, Arial, sans-serif; box-sizing: border-box;
  }
  .auth-field input:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px color-mix(in srgb, var(--blue) 22%, transparent); }
  .auth-pass-wrap { position: relative; }
  .auth-pass-wrap input { padding-right: 76px; }
  .auth-toggle-pass {
    position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
    background: none; border: 0; color: var(--btn); font-size: 13px; font-weight: 500; cursor: pointer; padding: 4px 8px;
  }
  .auth-error {
    margin: 0 0 14px; padding: 10px 12px; border-radius: 10px; font-size: 13px;
    background: color-mix(in srgb, var(--red) 12%, transparent); color: var(--red); border: 1px solid color-mix(in srgb, var(--red) 35%, transparent);
  }
  .auth-error[hidden] { display: none; }
  .auth-submit { width: 100%; justify-content: center; height: 44px; font-size: 15px; margin-top: 4px; }
  .auth-submit:disabled { opacity: .6; cursor: not-allowed; }
  .auth-footer {
    margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--line);
    text-align: center; font-size: 14px; color: var(--muted);
  }
  .auth-switch-btn {
    background: none; border: 0; color: var(--btn); font: 600 14px Roboto, Arial, sans-serif;
    cursor: pointer; padding: 2px 4px; text-decoration: underline;
  }

  /* Footer */
  .site-footer { margin-top: 76px; background: var(--chip); }
  .foot { display: grid; grid-template-columns: 1.4fr 1fr; gap: 32px; padding: 40px 24px 28px; }
  .foot .wordmark { font-size: 30px; }
  .foot p { margin: 10px 0 0; max-width: 28em; font-size: 14px; color: var(--muted); }
  .foot nav { display: flex; flex-wrap: wrap; gap: 4px 20px; align-content: flex-start; justify-content: flex-end; }
  .foot nav a, .foot nav button { padding: 4px 0; font: 400 15px Roboto, Arial, sans-serif; color: var(--muted); text-decoration: none; background: none; border: 0; cursor: pointer; }
  .foot nav a:hover, .foot nav button:hover { color: var(--text); text-decoration: underline; }
  .legal { padding: 16px 24px 28px; border-top: 1px solid var(--line); font-size: 13px; color: var(--muted); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; }

  @media (max-width: 960px) {
    .nav { display: none; }
    .bar-actions { margin-left: auto; }
    .nav-toggle { display: inline-flex; }
  }
  @media (max-width: 900px) {
    .grid-3, .grid-4, .anat { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 760px) {
    .hero { padding: 36px 0 44px; }
    .section { padding: 56px 0; }
    .foot { grid-template-columns: 1fr; }
    .foot nav { justify-content: flex-start; }
  }
  @media (max-width: 600px) {
    .container { padding: 0 16px; }
    .bar { gap: 10px; }
    .bar .wordmark { font-size: 23px; }
    .bar-actions { gap: 8px; }
    .bar-actions .btn { padding: 8px 12px; font-size: 13.5px; }
    .nav-toggle { width: 36px; height: 36px; }
    .grid-2, .grid-3, .grid-4, .anat { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>
<a class="skip" href="#contenido">Saltar al contenido</a>

<?php
$activeSections = $cmsSections ?? array_values(array_filter(
    \App\Libraries\LandingCmsService::defaults(),
    static fn (array $s): bool => $s['section_key'] !== 'footer'
));
$footerContent = is_array($cmsFooter['content'] ?? null) ? $cmsFooter['content'] : [
    'description'    => 'beautiful prompt. Convierte una idea sencilla en un prompt profesional para cualquier IA.',
    'copyright_name' => 'Promptiful',
    'tech_note'      => 'Hecho con HTML, CSS, JavaScript y PHP. Los prompts se generan con la API de DeepSeek.',
];
$anchorMap = ['hero' => '#top'];
$navLinks = [];
foreach ($activeSections as $_sec) {
    $_k = (string) ($_sec['section_key'] ?? '');
    $_nl = trim((string) ($_sec['nav_label'] ?? ''));
    if ($_nl !== '' && $_k !== '') {
        $navLinks[] = [
            'href'  => $anchorMap[$_k] ?? ('#' . $_k),
            'label' => $_nl,
        ];
    }
}
$iconSvgs = [
    'chat'     => '<path d="M21 6h-2v9H6v2c0 .55.45 1 1 1h11l4 4V7c0-.55-.45-1-1-1zm-4 6V3c0-.55-.45-1-1-1H3c-.55 0-1 .45-1 1v14l4-4h10c.55 0 1-.45 1-1z"/>',
    'list'     => '<path d="M3 14h4v-4H3v4zm0 5h4v-4H3v4zM3 9h4V5H3v4zm5 5h13v-4H8v4zm0 5h13v-4H8v4zM8 5v4h13V5H8z"/>',
    'edit'     => '<path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a.996.996 0 0 0 0-1.41l-2.34-2.34a.996.996 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>',
    'external' => '<path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/>',
    'info'     => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>',
    'history'  => '<path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/>',
];
?>
<header class="site-header">
  <div class="container bar">
    <button type="button" class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mobileNav" aria-label="Abrir menú">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <a class="wordmark" href="#top" aria-label="Promptiful, ir al inicio de la página"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></a>
    <nav class="nav" aria-label="Principal">
      <?php foreach ($navLinks as $_nl): ?>
        <a href="<?= esc($_nl['href'], 'attr') ?>"><?= esc($_nl['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="bar-actions">
      <a class="btn btn-primary" href="#probar">Probar ahora</a>
      <?php if (! empty($userEmail)): ?>
        <a class="btn btn-ghost" href="<?= esc($adminUrl, 'attr') ?>">Mi panel</a>
      <?php else: ?>
        <button type="button" class="btn btn-ghost" data-open-auth>Acceder</button>
      <?php endif; ?>
    </div>
  </div>
</header>
<div class="nav-scrim" id="navScrim" aria-hidden="true"></div>
<nav class="mobile-nav" id="mobileNav" aria-label="Menú móvil" aria-hidden="true">
  <div class="mobile-nav-head">
    <button type="button" class="nav-close" id="navClose" aria-label="Cerrar menú">×</button>
    <span class="wordmark" aria-hidden="true"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></span>
  </div>
  <div class="mobile-nav-links">
    <?php foreach ($navLinks as $_nl): ?>
      <a href="<?= esc($_nl['href'], 'attr') ?>"><?= esc($_nl['label']) ?></a>
    <?php endforeach; ?>
  </div>
</nav>

<main id="contenido">
<?php
$nonHeroIdx = 0;
foreach ($activeSections as $_sec):
    $_key = (string) ($_sec['section_key'] ?? '');
    $_c   = is_array($_sec['content'] ?? null) ? $_sec['content'] : [];
    $_alt = $_key === 'hero' ? '' : (($nonHeroIdx++ % 2 === 0) ? ' alt' : '');
    $_col = in_array((string) ($_c['color'] ?? 'blue'), ['blue', 'red', 'yellow', 'green'], true) ? (string) ($_c['color'] ?? 'blue') : 'blue';

    if ($_key === 'hero'):
?>
  <!-- HERO -->
  <section class="hero" id="top">
    <div class="container hero-grid">
      <div class="hero-copy">
        <p class="eyebrow"><span class="dots" aria-hidden="true"><i></i><i></i><i></i><i></i></span><?= esc((string) ($_c['eyebrow'] ?? 'beautiful prompt')) ?></p>
        <h1><?= esc(trim((string) ($_c['title_prefix'] ?? ''))) ?><?php if (($_c['title_highlight'] ?? '') !== ''): ?> <span class="hl"><?= esc((string) $_c['title_highlight']) ?></span><?php endif; ?></h1>
        <p class="lead"><?= esc((string) ($_c['lead'] ?? '')) ?></p>
      </div>

      <div class="hero-media" id="heroMedia" data-state="<?= esc($media['state'], 'attr') ?>">
        <?php
        $_mediaMode   = (string) ($_c['media_mode'] ?? 'auto');
        $_videoUrl    = trim((string) ($_c['video_url'] ?? ''));
        $_posterUrl   = trim((string) ($_c['poster_url'] ?? ''));
        $_imageUrl    = trim((string) ($_c['image_url'] ?? ''));
        $_imageAlt    = trim((string) ($_c['image_alt'] ?? '')) !== ''
            ? (string) $_c['image_alt']
            : 'Demostración de Promptiful: escribe una idea, responde unas preguntas y obtén el prompt profesional.';
        $_fallbackImg = $_imageUrl !== '' ? $_imageUrl : $_posterUrl;
        $_preload     = in_array((string) ($_c['preload'] ?? 'metadata'), ['metadata', 'auto', 'none'], true) ? (string) $_c['preload'] : 'metadata';
        $_videoAttrs  = 'preload="' . esc($_preload, 'attr') . '"';
        if ($_c['controls'] ?? true) { $_videoAttrs .= ' controls'; }
        if (! empty($_c['playsinline'])) { $_videoAttrs .= ' playsinline'; }
        if (! empty($_c['autoplay'])) { $_videoAttrs .= ' autoplay'; }
        if (! empty($_c['loop'])) { $_videoAttrs .= ' loop'; }
        if (! empty($_c['muted'])) { $_videoAttrs .= ' muted'; }
        $_resolveMediaUrl = static function (string $u): string {
            if ($u === '') return '';
            return preg_match('#^https?://#i', $u) ? $u : base_url(ltrim($u, '/'));
        };
        ?>
        <?php if ($_mediaMode === 'image' && $_fallbackImg !== ''): ?>
          <img src="<?= esc($_resolveMediaUrl($_fallbackImg), 'attr') ?>" alt="<?= esc($_imageAlt, 'attr') ?>">
        <?php elseif ($_mediaMode === 'video' && $_videoUrl !== ''): ?>
          <video <?= $_videoAttrs ?> aria-label="Vídeo de demostración de Promptiful"<?= $_posterUrl !== '' ? ' poster="' . esc($_resolveMediaUrl($_posterUrl), 'attr') . '"' : '' ?>>
            <source src="<?= esc($_resolveMediaUrl($_videoUrl), 'attr') ?>">
            Tu navegador no puede reproducir este vídeo.
          </video>
        <?php elseif ($_mediaMode === 'auto' && $media['state'] === 'video'): ?>
          <?php $_autoPoster = $_posterUrl !== '' ? $_resolveMediaUrl($_posterUrl) : ($media['poster'] ? base_url('media/poster.jpg') : ''); ?>
          <video <?= $_videoAttrs ?> aria-label="Vídeo de demostración de Promptiful"<?= $_autoPoster !== '' ? ' poster="' . esc($_autoPoster, 'attr') . '"' : '' ?>>
            <?php if ($media['webm']): ?><source src="<?= esc(base_url('media/demo.webm'), 'attr') ?>" type="video/webm"><?php endif; ?>
            <?php if ($media['mp4']): ?><source src="<?= esc(base_url('media/demo.mp4'), 'attr') ?>" type="video/mp4"><?php endif; ?>
            Tu navegador no puede reproducir este vídeo.
          </video>
        <?php elseif ($_mediaMode === 'auto' && $media['state'] === 'gif'): ?>
          <img src="<?= esc(base_url('media/demo.gif'), 'attr') ?>" alt="<?= esc($_imageAlt, 'attr') ?>">
        <?php elseif ($_mediaMode !== 'placeholder' && $_fallbackImg !== ''): ?>
          <img src="<?= esc($_resolveMediaUrl($_fallbackImg), 'attr') ?>" alt="<?= esc($_imageAlt, 'attr') ?>">
        <?php else: ?>
          <div class="media-placeholder" role="img" aria-label="Aquí irá el vídeo de demostración de Promptiful, próximamente">
            <span class="play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
            <strong><?= esc((string) ($_c['media_title'] ?? 'Vídeo de demostración')) ?></strong>
            <span><?= esc((string) ($_c['media_subtitle'] ?? 'Próximamente: Promptiful en menos de un minuto')) ?></span>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

<?php elseif ($_key === 'probar'): ?>
  <!-- HERRAMIENTA EN VIVO -->
  <section class="section<?= $_alt ?>" id="probar">
    <div class="container">
      <div class="section-head c-<?= esc($_col, 'attr') ?>">
        <span class="kicker"><?= esc((string) ($_c['kicker'] ?? '')) ?></span>
        <h2><?= esc((string) ($_c['title'] ?? '')) ?></h2>
        <?php if (($_c['subtitle'] ?? '') !== ''): ?><p><?= esc((string) $_c['subtitle']) ?></p><?php endif; ?>
      </div>

      <?= view('partials/tool_component', [
          'appUrl'      => $appUrl,
          'pf'          => $pf,
          'showLogo'    => false,
          'showHistory' => false,
          'showTopbar'  => false,
          'toolTexts'   => $_c,
      ]) ?>
    </div>
  </section>

<?php elseif ($_key === 'incluye'): ?>
  <!-- QUÉ INCLUYE -->
  <section class="section<?= $_alt ?>" id="incluye">
    <div class="container">
      <div class="section-head c-<?= esc($_col, 'attr') ?>">
        <span class="kicker"><?= esc((string) ($_c['kicker'] ?? '')) ?></span>
        <h2><?= esc((string) ($_c['title'] ?? '')) ?></h2>
        <?php if (($_c['subtitle'] ?? '') !== ''): ?><p><?= esc((string) $_c['subtitle']) ?></p><?php endif; ?>
      </div>
      <div class="grid grid-3">
        <?php foreach ((array) ($_c['items'] ?? []) as $_item): ?>
          <?php
            $_icColor = in_array((string) ($_item['color'] ?? 'blue'), ['blue', 'red', 'yellow', 'green'], true) ? (string) $_item['color'] : 'blue';
            $_icSvg   = $iconSvgs[(string) ($_item['icon'] ?? 'chat')] ?? $iconSvgs['chat'];
          ?>
          <article class="card accent c-<?= esc($_icColor, 'attr') ?>">
            <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $_icSvg ?></svg></div>
            <h3><?= esc((string) ($_item['title'] ?? '')) ?></h3>
            <p><?= esc((string) ($_item['description'] ?? '')) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($_key === 'como'): ?>
  <!-- CÓMO FUNCIONA -->
  <section class="section<?= $_alt ?>" id="como">
    <div class="container">
      <div class="section-head c-<?= esc($_col, 'attr') ?>">
        <span class="kicker"><?= esc((string) ($_c['kicker'] ?? '')) ?></span>
        <h2><?= esc((string) ($_c['title'] ?? '')) ?></h2>
        <?php if (($_c['subtitle'] ?? '') !== ''): ?><p><?= esc((string) $_c['subtitle']) ?></p><?php endif; ?>
      </div>
      <ol class="grid grid-4">
        <?php foreach (array_values((array) ($_c['steps'] ?? [])) as $_sIdx => $_step): ?>
          <?php $_sColor = in_array((string) ($_step['color'] ?? 'blue'), ['blue', 'red', 'yellow', 'green'], true) ? (string) $_step['color'] : 'blue'; ?>
          <li class="card c-<?= esc($_sColor, 'attr') ?>">
            <span class="num"><?= $_sIdx + 1 ?></span>
            <h3><?= esc((string) ($_step['title'] ?? '')) ?></h3>
            <p><?= esc((string) ($_step['description'] ?? '')) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

<?php elseif ($_key === 'anatomia'): ?>
  <!-- ANATOMÍA -->
  <section class="section<?= $_alt ?>" id="anatomia">
    <div class="container">
      <div class="section-head c-<?= esc($_col, 'attr') ?>">
        <span class="kicker"><?= esc((string) ($_c['kicker'] ?? '')) ?></span>
        <h2><?= esc((string) ($_c['title'] ?? '')) ?></h2>
        <?php if (($_c['subtitle'] ?? '') !== ''): ?><p><?= esc((string) $_c['subtitle']) ?></p><?php endif; ?>
      </div>
      <?php
      $anatomyList = $anatomy ?? [];
      $firstCat    = $anatomyList[0] ?? null;
      $firstMods   = $firstCat['modalities'] ?? [];
      $firstSource = $firstMods !== [] ? $firstMods[0] : $firstCat;
      $firstTools  = $firstSource['tools'] ?? '';
      $firstItems  = $firstSource['items'] ?? [];
      $anatColors  = ['c-blue', 'c-red', 'c-yellow', 'c-green'];
      $prioMeta    = [
          'required'    => ['Obligatorio', 'badge req'],
          'conditional' => ['Condicional', 'badge cond'],
          'optional'    => ['Opcional', 'badge'],
      ];
      ?>
      <div class="anat-tabs" id="anatTabs" role="tablist" aria-label="Categorías de prompts">
        <?php foreach ($anatomyList as $idx => $cat): ?>
          <button type="button" class="anat-tab<?= $idx === 0 ? ' active' : '' ?>" data-cat="<?= esc($cat['code'], 'attr') ?>" role="tab" aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"><?= esc($cat['icon'] . ' ' . $cat['name']) ?></button>
        <?php endforeach; ?>
      </div>
      <div class="anat-subtabs" id="anatModTabs" role="tablist" aria-label="Modalidades de la categoría"<?= $firstMods === [] ? ' hidden' : '' ?>>
        <?php foreach ($firstMods as $mIdx => $mod): ?>
          <button type="button" class="anat-subtab<?= $mIdx === 0 ? ' active' : '' ?>" data-mod="<?= esc($mod['code'], 'attr') ?>" role="tab" aria-selected="<?= $mIdx === 0 ? 'true' : 'false' ?>"><?= esc($mod['name']) ?></button>
        <?php endforeach; ?>
      </div>
      <p class="anat-sub" id="anatSub"><?= $firstTools !== '' ? 'IAs recomendadas: ' . esc($firstTools) : '' ?></p>
      <ol class="anat" id="anatList">
        <?php foreach ($firstItems as $idx => $item): ?>
          <?php [$pLabel, $pClass] = $prioMeta[$item['priority'] ?? 'optional'] ?? ['Opcional', 'badge']; ?>
          <li class="<?= $anatColors[$idx % 4] ?>"><span class="num"><?= $idx + 1 ?></span><div><h3><?= esc($item['name']) ?> <span class="<?= $pClass ?>"><?= $pLabel ?></span></h3><p><?= esc($item['description']) ?></p></div></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

<?php elseif ($_key === 'ejemplos'): ?>
  <!-- EJEMPLOS -->
  <?= view('partials/landing_examples', ['anatomy' => $anatomy, 'sectionAlt' => $_alt, 'cmsSection' => $_c]) ?>

<?php elseif ($_key === 'faq'): ?>
  <!-- FAQ -->
  <section class="section<?= $_alt ?>" id="faq">
    <div class="container">
      <div class="section-head c-<?= esc($_col, 'attr') ?>">
        <span class="kicker"><?= esc((string) ($_c['kicker'] ?? '')) ?></span>
        <h2><?= esc((string) ($_c['title'] ?? '')) ?></h2>
      </div>
      <div class="faq">
        <?php foreach ((array) ($_c['items'] ?? []) as $_faq): ?>
          <?php $_fColor = in_array((string) ($_faq['color'] ?? 'blue'), ['blue', 'red', 'yellow', 'green'], true) ? (string) $_faq['color'] : 'blue'; ?>
          <details class="c-<?= esc($_fColor, 'attr') ?>">
            <summary><?= esc((string) ($_faq['question'] ?? '')) ?></summary>
            <p><?= nl2br(esc((string) ($_faq['answer'] ?? ''))) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php elseif ($_key === 'cta'): ?>
  <!-- CTA FINAL -->
  <section class="section<?= $_alt ?>">
    <div class="container">
      <div class="cta">
        <div class="strip" aria-hidden="true"></div>
        <h2><?= esc((string) ($_c['title'] ?? 'Prueba Promptiful ahora')) ?></h2>
        <p><?= esc((string) ($_c['subtitle'] ?? '')) ?></p>
        <div class="cta-actions">
          <a class="btn btn-primary btn-lg" href="#probar"><?= esc((string) ($_c['primary_label'] ?? 'Probar ahora')) ?></a>
          <?php if (! empty($userEmail)): ?>
            <a class="btn btn-ghost btn-lg" href="<?= esc($adminUrl, 'attr') ?>"><?= esc((string) ($_c['panel_label'] ?? 'Mi panel')) ?></a>
          <?php else: ?>
            <button type="button" class="btn btn-ghost btn-lg" data-open-auth="register"><?= esc((string) ($_c['register_label'] ?? 'Crear cuenta gratis')) ?></button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

<?php endif; endforeach; ?>
</main>

<footer class="site-footer">
  <div class="strip" aria-hidden="true"></div>
  <div class="container">
    <div class="foot">
      <div>
        <a class="wordmark" href="#top" aria-label="Promptiful, volver arriba"><span>P</span><span>r</span><span>o</span><span>m</span><span>p</span><span>t</span><span>i</span><span>f</span><span>u</span><span>l</span></a>
        <p><?= esc((string) ($footerContent['description'] ?? 'beautiful prompt. Convierte una idea sencilla en un prompt profesional para cualquier IA.')) ?></p>
      </div>
      <nav aria-label="Pie de página">
        <?php foreach ($navLinks as $_nl): ?>
          <a href="<?= esc($_nl['href'], 'attr') ?>"><?= esc($_nl['label']) ?></a>
        <?php endforeach; ?>
        <a href="#probar">Probar ahora</a>
        <?php if (! empty($userEmail)): ?>
          <a href="<?= esc($adminUrl, 'attr') ?>">Mi panel</a>
        <?php else: ?>
          <button type="button" data-open-auth="login">Acceder</button>
        <?php endif; ?>
        <button type="button" onclick="window.openCookiePreferences && window.openCookiePreferences()">Preferencias de cookies</button>
        <a href="<?= esc(site_url('politica-cookies'), 'attr') ?>">Política de cookies</a>
        <a href="<?= esc(site_url('politica-privacidad'), 'attr') ?>">Política de privacidad</a>
        <a href="<?= esc(site_url('aviso-legal'), 'attr') ?>">Aviso legal</a>
      </nav>
    </div>
    <div class="legal">
      <span>© <span id="year">2026</span> <?= esc((string) ($footerContent['copyright_name'] ?? 'Promptiful')) ?></span>
      <span><?= esc((string) ($footerContent['tech_note'] ?? 'Hecho con HTML, CSS, JavaScript y PHP. Los prompts se generan con la API de DeepSeek.')) ?></span>
    </div>
  </div>
</footer>

<script>
  document.getElementById('year').textContent = new Date().getFullYear();

  (function () {
    const ANAT_LIST = <?= json_encode($anatomy ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const ANAT_DATA = Object.fromEntries(ANAT_LIST.map(c => [c.code, c]));

    const tabs = document.querySelectorAll('#anatTabs .anat-tab');
    const modTabsWrap = document.getElementById('anatModTabs');
    const list = document.getElementById('anatList');
    const sub = document.getElementById('anatSub');
    if (!tabs.length || !list || !sub) return;

    const colors = ['c-blue', 'c-red', 'c-yellow', 'c-green'];
    const priorityMap = {
      required: ['Obligatorio', 'badge req'],
      conditional: ['Condicional', 'badge cond'],
      optional: ['Opcional', 'badge'],
    };

    function renderParams(items, tools) {
      sub.textContent = tools ? `IAs recomendadas: ${tools}` : '';
      list.replaceChildren();
      items.forEach((item, idx) => {
        const li = document.createElement('li');
        li.className = colors[idx % colors.length];
        const num = document.createElement('span');
        num.className = 'num';
        num.textContent = String(idx + 1);
        const box = document.createElement('div');
        const h3 = document.createElement('h3');
        h3.textContent = item.name + ' ';
        const [pLabel, pClass] = priorityMap[item.priority] || priorityMap.optional;
        const badge = document.createElement('span');
        badge.className = pClass;
        badge.textContent = pLabel;
        h3.append(badge);
        const p = document.createElement('p');
        p.textContent = item.description;
        box.append(h3, p);
        li.append(num, box);
        list.append(li);
      });
    }

    function renderAnat(catKey, modKey = null) {
      const cat = ANAT_DATA[catKey];
      if (!cat) return;
      const mods = Array.isArray(cat.modalities) ? cat.modalities : [];

      if (modTabsWrap) {
        modTabsWrap.replaceChildren();
        if (mods.length) {
          modTabsWrap.hidden = false;
          const activeMod = mods.find(m => m.code === modKey) || mods[0];
          mods.forEach(m => {
            const btn = document.createElement('button');
            btn.type = 'button';
            const isSel = m.code === activeMod.code;
            btn.className = 'anat-subtab' + (isSel ? ' active' : '');
            btn.dataset.mod = m.code;
            btn.setAttribute('role', 'tab');
            btn.setAttribute('aria-selected', isSel ? 'true' : 'false');
            btn.textContent = m.name;
            btn.addEventListener('click', () => renderAnat(catKey, m.code));
            modTabsWrap.append(btn);
          });
          renderParams(activeMod.items || [], activeMod.tools || '');
          return;
        }
        modTabsWrap.hidden = true;
      }

      renderParams(cat.items || [], cat.tools || '');
    }

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => {
          t.classList.remove('active');
          t.setAttribute('aria-selected', 'false');
        });
        tab.classList.add('active');
        tab.setAttribute('aria-selected', 'true');
        renderAnat(tab.dataset.cat);
      });
    });
  })();
</script>

<dialog class="auth-dialog" id="authDialog" aria-labelledby="authTitle">
  <div class="auth-box">
    <div class="auth-head">
      <div>
        <h2 id="authTitle">Iniciar sesión</h2>
        <p class="auth-sub" id="authSub">Accede a tu espacio personal de Promptiful</p>
      </div>
      <button type="button" class="auth-close" id="authClose" aria-label="Cerrar">&times;</button>
    </div>

    <p class="auth-error" id="authError" role="alert" hidden></p>

    <form id="authForm" novalidate>
      <div class="auth-field">
        <label for="authEmail">Correo electrónico</label>
        <input type="email" id="authEmail" name="email" autocomplete="email" placeholder="tu@correo.com" required>
      </div>

      <div class="auth-field">
        <label for="authPassword">Contraseña</label>
        <div class="auth-pass-wrap">
          <input type="password" id="authPassword" name="password" autocomplete="current-password" placeholder="••••••••" required>
          <button type="button" class="auth-toggle-pass" id="authTogglePass">Mostrar</button>
        </div>
      </div>

      <div class="auth-field" id="authConfirmWrap" hidden>
        <label for="authConfirm">Confirmar contraseña</label>
        <input type="password" id="authConfirm" name="password_confirm" autocomplete="new-password" placeholder="Repite la contraseña">
      </div>

      <button type="submit" class="btn btn-primary auth-submit" id="authSubmit">Iniciar sesión</button>
    </form>

    <div class="auth-footer">
      <span id="authFooterPrompt">¿Eres nuevo en Promptiful?</span>
      <button type="button" class="auth-switch-btn" id="authSwitchMode">Crear una cuenta</button>
    </div>
  </div>
</dialog>

<script>
  (function () {
    const dlg = document.getElementById('authDialog');
    if (!dlg) return;

    const form = document.getElementById('authForm');
    const title = document.getElementById('authTitle');
    const sub = document.getElementById('authSub');
    const emailInp = document.getElementById('authEmail');
    const passInp = document.getElementById('authPassword');
    const confirmWrap = document.getElementById('authConfirmWrap');
    const confirmInp = document.getElementById('authConfirm');
    const submitBtn = document.getElementById('authSubmit');
    const errBox = document.getElementById('authError');
    const footerPrompt = document.getElementById('authFooterPrompt');
    const switchBtn = document.getElementById('authSwitchMode');
    const closeBtn = document.getElementById('authClose');
    const togglePassBtn = document.getElementById('authTogglePass');

    let mode = 'login';

    function showErr(msg) {
      errBox.textContent = msg || '';
      errBox.hidden = !msg;
    }

    function setMode(nextMode) {
      mode = nextMode;
      showErr('');
      const isReg = mode === 'register';
      title.textContent = isReg ? 'Crear una cuenta' : 'Iniciar sesión';
      sub.textContent = isReg
        ? 'Crea tu cuenta gratuita para guardar y gestionar tus prompts'
        : 'Accede a tu espacio personal de Promptiful';
      confirmWrap.hidden = !isReg;
      confirmInp.required = isReg;
      passInp.autocomplete = isReg ? 'new-password' : 'current-password';
      passInp.placeholder = isReg ? 'Mínimo 8 caracteres' : '••••••••';
      submitBtn.textContent = isReg ? 'Crear una cuenta' : 'Iniciar sesión';
      footerPrompt.textContent = isReg ? '¿Ya tienes cuenta?' : '¿Eres nuevo en Promptiful?';
      switchBtn.textContent = isReg ? 'Iniciar sesión' : 'Crear una cuenta';
    }

    document.addEventListener('click', e => {
      const btn = e.target.closest('[data-open-auth]');
      if (!btn) return;
      e.preventDefault();
      setMode(btn.dataset.openAuth === 'register' ? 'register' : 'login');
      form.reset();
      dlg.showModal();
      emailInp.focus();
    });

    closeBtn.addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });

    switchBtn.addEventListener('click', () => {
      setMode(mode === 'login' ? 'register' : 'login');
      emailInp.focus();
    });

    togglePassBtn.addEventListener('click', () => {
      const show = passInp.type === 'password';
      passInp.type = show ? 'text' : 'password';
      togglePassBtn.textContent = show ? 'Ocultar' : 'Mostrar';
    });

    form.addEventListener('submit', async e => {
      e.preventDefault();
      showErr('');

      const email = emailInp.value.trim();
      const password = passInp.value;
      const password_confirm = confirmInp.value;

      if (!email) { showErr('Introduce tu correo electrónico.'); emailInp.focus(); return; }
      if (!password) { showErr('Introduce tu contraseña.'); passInp.focus(); return; }
      if (mode === 'register') {
        if (password.length < 8) { showErr('La contraseña debe tener al menos 8 caracteres.'); passInp.focus(); return; }
        if (password !== password_confirm) { showErr('Las contraseñas no coinciden.'); confirmInp.focus(); return; }
      }

      const PF = window.PF || {};
      const url = mode === 'register' ? PF.authRegister : PF.authLogin;

      submitBtn.disabled = true;
      const originalText = submitBtn.textContent;
      submitBtn.textContent = mode === 'register' ? 'Creando cuenta...' : 'Accediendo...';

      try {
        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            [PF.csrfHeader]: PF.csrf,
          },
          body: JSON.stringify(mode === 'register' ? { email, password, password_confirm } : { email, password }),
        });

        let json = {};
        try { json = await res.json(); } catch (_) {}

        if (!res.ok || !json.ok) {
          throw new Error(json.error || 'No se pudo completar la operación.');
        }

        window.location.href = json.redirect || '/admin';
      } catch (err) {
        showErr(err.message || 'Ha ocurrido un error inesperado.');
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
    });
  })();
  // Menú hamburguesa móvil/tablet (drawer lateral izquierdo)
  (function () {
    const toggle = document.getElementById('navToggle');
    const closeBtn = document.getElementById('navClose');
    const mobileNav = document.getElementById('mobileNav');
    const scrim = document.getElementById('navScrim');
    if (!toggle || !mobileNav || !scrim) return;

    function setMenuOpen(open) {
      mobileNav.classList.toggle('open', open);
      scrim.classList.toggle('open', open);
      document.body.classList.toggle('nav-open', open);
      mobileNav.setAttribute('aria-hidden', open ? 'false' : 'true');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
      if (open && closeBtn) closeBtn.focus();
    }

    toggle.addEventListener('click', () => setMenuOpen(!mobileNav.classList.contains('open')));
    if (closeBtn) {
      closeBtn.addEventListener('click', () => {
        setMenuOpen(false);
        toggle.focus();
      });
    }
    scrim.addEventListener('click', () => setMenuOpen(false));
    mobileNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => setMenuOpen(false));
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && mobileNav.classList.contains('open')) {
        setMenuOpen(false);
        toggle.focus();
      }
    });
    window.matchMedia('(min-width: 961px)').addEventListener('change', e => {
      if (e.matches) setMenuOpen(false);
    });
  })();
</script>
<?= view('partials/cookie_banner') ?>
</body>
</html>
