<?php
/**
 * Sección #ejemplos de la landing renderizada dinámicamente a partir de las categorías activas.
 *
 * @var list<array<string,mixed>> $anatomy
 */
$landingExamples = array_values(array_filter(
    $anatomy,
    static fn (array $c): bool => trim((string) ($c['example_quote'] ?? '')) !== ''
        && trim((string) ($c['example_excerpt'] ?? '')) !== ''
));
$exampleColors = ['c-blue', 'c-red', 'c-yellow', 'c-green'];
$exampleCount  = count($landingExamples);
$formatExcerpt = static function (string $text): string {
    $escaped = esc($text);

    return preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $escaped) ?? $escaped;
};
?>
<?php if ($exampleCount > 0): ?>
<section class="section alt" id="ejemplos">
  <div class="container">
    <div class="section-head c-green">
      <span class="kicker">Ejemplos</span>
      <h2>Del «hazme algo» al prompt que da resultados</h2>
      <p>Ideas sencillas convertidas en prompts especializados para distintas categorías.</p>
    </div>
    <div class="grid grid-2">
      <?php foreach ($landingExamples as $idx => $ex): ?>
        <?php
          $colorClass = $exampleColors[$idx % count($exampleColors)];
          $wideClass  = ($exampleCount % 2 === 1 && $idx === $exampleCount - 1) ? ' ex-wide' : '';
          $quote      = trim((string) $ex['example_quote']);
          if ($quote !== '' && ! str_starts_with($quote, '«')) {
              $quote = '«' . $quote . '»';
          }
        ?>
        <article class="card <?= $colorClass . $wideClass ?>">
          <div class="ex-head"><span class="tag"><?= esc((string) ($ex['icon'] ?? '📌')) ?> <?= esc((string) $ex['name']) ?></span></div>
          <p class="quote"><?= esc($quote) ?></p>
          <p class="excerpt-label">Prompt generado (extracto)</p>
          <p class="excerpt"><?= $formatExcerpt((string) $ex['example_excerpt']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="note">Ejemplos ilustrativos y abreviados: el prompt real incluye todos los apartados específicos de la categoría elegida y se adapta a tus respuestas.</p>
  </div>
</section>
<?php endif; ?>
