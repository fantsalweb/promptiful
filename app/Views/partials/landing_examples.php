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
$formatInline = static function (string $line): string {
    $s = esc($line);
    $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s) ?? $s;
    $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s) ?? $s;
    $s = preg_replace('/(?<!\*)\*([^*]+)\*(?!\*)/', '<em>$1</em>', $s) ?? $s;

    return $s;
};
$formatExcerpt = static function (string $text) use ($formatInline): string {
    $lines  = preg_split("/\r\n|\r|\n/", trim($text)) ?: [];
    $html   = [];
    $list   = null; // 'ul' | 'ol'
    $inCode = false;
    $code   = [];

    $closeList = static function () use (&$list, &$html): void {
        if ($list !== null) {
            $html[] = "</{$list}>";
            $list   = null;
        }
    };

    foreach ($lines as $line) {
        if (preg_match('/^\s*```/', $line)) {
            $closeList();
            if ($inCode) {
                $html[] = '<pre><code>' . esc(implode("\n", $code)) . '</code></pre>';
                $code   = [];
                $inCode = false;
            } else {
                $inCode = true;
            }
            continue;
        }
        if ($inCode) {
            $code[] = $line;
            continue;
        }

        $trimmed = trim($line);
        if ($trimmed === '') {
            $closeList();
            continue;
        }
        if (preg_match('/^#{1,6}\s+(.+)$/', $trimmed, $m)) {
            $closeList();
            $html[] = '<h4>' . $formatInline($m[1]) . '</h4>';
            continue;
        }
        if (preg_match('/^[-*+]\s+(.+)$/', $trimmed, $m)) {
            if ($list !== 'ul') {
                $closeList();
                $list   = 'ul';
                $html[] = '<ul>';
            }
            $html[] = '<li>' . $formatInline($m[1]) . '</li>';
            continue;
        }
        if (preg_match('/^\d+\.\s+(.+)$/', $trimmed, $m)) {
            if ($list !== 'ol') {
                $closeList();
                $list   = 'ol';
                $html[] = '<ol>';
            }
            $html[] = '<li>' . $formatInline($m[1]) . '</li>';
            continue;
        }

        $closeList();
        $html[] = '<p>' . $formatInline($trimmed) . '</p>';
    }

    if ($inCode && $code !== []) {
        $html[] = '<pre><code>' . esc(implode("\n", $code)) . '</code></pre>';
    }
    $closeList();

    return implode("\n", $html);
};
$exSectionAlt = $sectionAlt ?? ' alt';
$exCms        = $cmsSection ?? [];
$exColor      = in_array((string) ($exCms['color'] ?? 'green'), ['blue', 'red', 'yellow', 'green'], true) ? (string) ($exCms['color'] ?? 'green') : 'green';
$exKicker     = (string) ($exCms['kicker'] ?? 'Ejemplos');
$exTitle      = (string) ($exCms['title'] ?? 'Del «hazme algo» al prompt que da resultados');
$exSubtitle   = (string) ($exCms['subtitle'] ?? 'Ideas sencillas convertidas en prompts especializados para distintas categorías.');
$exNote       = trim((string) ($exCms['note'] ?? 'Nota: Estos ejemplos son orientativos. El prompt que genere la app puede variar según cómo respondas a las preguntas guiadas y el enfoque que elijas.'));
?>
<?php if ($exampleCount > 0): ?>
<section class="section<?= $exSectionAlt ?>" id="ejemplos">
  <div class="container">
    <div class="section-head c-<?= esc($exColor, 'attr') ?>">
      <span class="kicker"><?= esc($exKicker) ?></span>
      <h2><?= esc($exTitle) ?></h2>
      <?php if ($exSubtitle !== ''): ?><p><?= esc($exSubtitle) ?></p><?php endif; ?>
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
          <div class="excerpt"><?= $formatExcerpt((string) $ex['example_excerpt']) ?></div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if ($exNote !== ''): ?>
      <p class="note"><?= esc($exNote) ?></p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
