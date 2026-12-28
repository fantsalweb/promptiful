<?php

namespace App\Libraries;

use App\Models\LandingSectionModel;
use App\Models\PromptCategoryModel;
use Config\Database;

/**
 * Servicio centralizado para leer, inicializar, editar y reordenar las secciones de la landing.
 */
class LandingCmsService
{
    public const VALID_COLORS   = ['blue', 'red', 'yellow', 'green'];
    public const VALID_ICONS    = ['chat', 'list', 'edit', 'external', 'info', 'history'];
    public const VALID_MODES    = ['auto', 'video', 'image', 'placeholder'];
    public const VALID_PRELOADS = ['metadata', 'auto', 'none'];

    /**
     * Definición por defecto de las 8 secciones de la landing en su orden inicial.
     *
     * @return list<array<string,mixed>>
     */
    public static function defaults(): array
    {
        return [
            [
                'section_key'   => 'hero',
                'label'         => 'Hero (Portada)',
                'nav_label'     => '',
                'is_active'     => 1,
                'display_order' => 1,
                'content'       => [
                    'eyebrow'           => 'beautiful prompt',
                    'title_prefix'      => 'Convierte una idea sencilla en un prompt ',
                    'title_highlight'   => 'profesional',
                    'lead'              => 'Escribe lo que quieres con tus palabras. Promptiful te hace las preguntas justas y te entrega un prompt completo, listo para ChatGPT, Claude, Gemini y cualquier otra IA.',
                    'media_mode'        => 'auto',
                    'video_url'         => '',
                    'poster_url'        => '',
                    'image_url'         => '',
                    'image_alt'         => 'Demostración de Promptiful: escribe una idea, responde unas preguntas y obtén el prompt profesional.',
                    'preload'           => 'metadata',
                    'controls'          => true,
                    'autoplay'          => false,
                    'loop'              => false,
                    'muted'             => false,
                    'playsinline'       => true,
                    'media_title'       => 'Vídeo de demostración',
                    'media_subtitle'    => 'Próximamente: Promptiful en menos de un minuto',
                ],
            ],
            [
                'section_key'   => 'probar',
                'label'         => 'Herramienta en vivo',
                'nav_label'     => '',
                'is_active'     => 1,
                'display_order' => 2,
                'content'       => [
                    'kicker'            => 'Pruébalo tú mismo',
                    'title'             => 'Escribe tu idea y mira el resultado',
                    'subtitle'          => 'Prueba el generador directamente aquí sin salir de la página.',
                    'color'             => 'blue',
                    'input_placeholder' => 'Escribe tu idea, p. ej.: créame un post para mi blog sobre viajes por América',
                    'improve_label'     => 'Mejorar prompt',
                    'reset_label'       => 'Empezar de nuevo',
                    'hint_text'         => "Escribe lo que quieres pedirle a una IA, tal como se te ocurra.\nPromptiful te hará unas preguntas y lo convertirá en un prompt profesional.",
                ],
            ],
            [
                'section_key'   => 'incluye',
                'label'         => 'Qué incluye',
                'nav_label'     => 'Qué incluye',
                'is_active'     => 1,
                'display_order' => 3,
                'content'       => [
                    'kicker'   => 'Qué incluye',
                    'title'    => 'Todo lo que necesitas para pedirle bien las cosas a una IA',
                    'subtitle' => 'Promptiful detecta qué quieres crear, adapta su estructura y se ocupa de la parte técnica.',
                    'color'    => 'blue',
                    'items'    => [
                        [
                            'icon'        => 'chat',
                            'color'       => 'blue',
                            'title'       => 'Preguntas interactivas con chips',
                            'description' => 'Detecta lo que falta en tu idea y te presenta opciones rápidas en un clic (selección única o múltiple) o texto libre. Puedes omitirlas cuando quieras.',
                        ],
                        [
                            'icon'        => 'list',
                            'color'       => 'red',
                            'title'       => '7 categorías especializadas',
                            'description' => 'No solo redacta texto: adapta los apartados del prompt automáticamente para Texto, Imagen, Vídeo, Audio, Datos/SQL, Código o Proyecto/App.',
                        ],
                        [
                            'icon'        => 'edit',
                            'color'       => 'yellow',
                            'title'       => 'Editable a tu medida',
                            'description' => 'El resultado aparece en un cuadro de texto estructurado: cámbialo, añade lo que quieras y cópialo al portapapeles con un clic.',
                        ],
                        [
                            'icon'        => 'external',
                            'color'       => 'green',
                            'title'       => 'Recomendador de IA experto',
                            'description' => 'Prioriza las mejores IAs para tu categoría (ChatGPT, Claude, Gemini, Midjourney, FLUX, Runway, Suno, Cursor, v0...) y abre la consulta lista.',
                        ],
                        [
                            'icon'        => 'info',
                            'color'       => 'blue',
                            'title'       => 'Selector manual de categoría',
                            'description' => '¿Prefieres otro enfoque? Cambia la categoría desde el desplegable superior en cualquier momento y las preguntas se recargarán al instante.',
                        ],
                        [
                            'icon'        => 'history',
                            'color'       => 'red',
                            'title'       => 'Historial sincronizado',
                            'description' => 'Los prompts que creas aquí se guardan en tu sesión para volver a abrirlos, buscarlos o marcarlos como favoritos en la herramienta completa.',
                        ],
                    ],
                ],
            ],
            [
                'section_key'   => 'como',
                'label'         => 'Cómo funciona',
                'nav_label'     => 'Cómo funciona',
                'is_active'     => 1,
                'display_order' => 4,
                'content'       => [
                    'kicker'   => 'Cómo funciona',
                    'title'    => 'De una frase a un prompt profesional en cuatro pasos',
                    'subtitle' => 'Sin plantillas que rellenar y sin tecnicismos.',
                    'color'    => 'red',
                    'steps'    => [
                        [
                            'color'       => 'blue',
                            'title'       => 'Escribe tu idea',
                            'description' => 'Cuéntalo como se te ocurra: «quiero una imagen para Black Friday» o «una función para validar un email».',
                        ],
                        [
                            'color'       => 'red',
                            'title'       => 'Elige y responde',
                            'description' => 'Promptiful detecta la categoría (puedes cambiarla si quieres) y te hace preguntas rápidas con chips en un clic.',
                        ],
                        [
                            'color'       => 'yellow',
                            'title'       => 'Revisa y edita',
                            'description' => 'Recibes el prompt completo adaptado a los parámetros técnicos de tu categoría, listo para ajustar a tu gusto.',
                        ],
                        [
                            'color'       => 'green',
                            'title'       => 'Úsalo en tu IA',
                            'description' => 'Cópialo y ábrelo en la IA más recomendada para esa tarea con un solo clic.',
                        ],
                    ],
                ],
            ],
            [
                'section_key'   => 'anatomia',
                'label'         => 'Anatomía de un prompt',
                'nav_label'     => 'Anatomía',
                'is_active'     => 1,
                'display_order' => 5,
                'content'       => [
                    'kicker'   => 'Anatomía de un prompt',
                    'title'    => 'Cada categoría tiene su propia estructura profesional',
                    'subtitle' => 'Elige una categoría para explorar los apartados técnicos que Promptiful construye en cada caso.',
                    'color'    => 'yellow',
                ],
            ],
            [
                'section_key'   => 'ejemplos',
                'label'         => 'Ejemplos',
                'nav_label'     => 'Ejemplos',
                'is_active'     => 1,
                'display_order' => 6,
                'content'       => [
                    'kicker'   => 'Ejemplos',
                    'title'    => 'Una idea sencilla, un prompt listo para usar',
                    'subtitle' => 'Explora un ejemplo real para cada categoría activa de Promptiful.',
                    'note'     => 'Nota: Estos ejemplos son orientativos. El prompt que genere la app puede variar según cómo respondas a las preguntas guiadas y el enfoque que elijas.',
                    'color'    => 'green',
                ],
            ],
            [
                'section_key'   => 'faq',
                'label'         => 'Preguntas frecuentes',
                'nav_label'     => 'Preguntas',
                'is_active'     => 1,
                'display_order' => 7,
                'content'       => [
                    'kicker'   => 'Preguntas frecuentes',
                    'title'    => 'Lo que suele preguntarse',
                    'color'    => 'blue',
                    'items'    => [
                        [
                            'color'    => 'blue',
                            'question' => '¿Necesito saber de prompt engineering?',
                            'answer'   => 'No. Escribes tu idea con tus palabras, respondes a las opciones que te propone Promptiful y recibes la estructura técnica lista para usar.',
                        ],
                        [
                            'color'    => 'red',
                            'question' => '¿Con qué IAs puedo usar el prompt?',
                            'answer'   => 'Con cualquiera. Además, Promptiful detecta qué quieres crear y te recomienda las mejores herramientas según la categoría: ChatGPT, Claude o Gemini para texto y datos; Midjourney o FLUX para imagen; Runway para vídeo; Suno para audio; y Cursor o v0 para código y proyectos.',
                        ],
                        [
                            'color'    => 'yellow',
                            'question' => '¿Puedo cambiar la categoría si la IA elige otra?',
                            'answer'   => 'Sí. En la cabecera del panel de preguntas tienes un selector desplegable para cambiar entre las 7 categorías en cualquier momento y recargar las preguntas adaptadas.',
                        ],
                        [
                            'color'    => 'green',
                            'question' => '¿Cuántas pruebas gratuitas tengo?',
                            'answer'   => 'Puedes generar hasta 5 prompts directamente desde esta portada sin registro. Si quieres seguir generando y guardar tu historial, puedes crear una cuenta gratis o iniciar sesión.',
                        ],
                        [
                            'color'    => 'blue',
                            'question' => '¿Se guardan mis prompts?',
                            'answer'   => 'Sí: los prompts que generas se guardan en el servidor y, al iniciar sesión, puedes consultar tu historial completo, buscarlos, renombrarlos o marcarlos como favoritos desde el panel.',
                        ],
                        [
                            'color'    => 'red',
                            'question' => '¿Quién genera las preguntas y el prompt?',
                            'answer'   => 'Un modelo de IA a través de la API de DeepSeek. Por eso tu texto se envía a ese servicio: evita incluir datos personales o confidenciales en tus ideas.',
                        ],
                    ],
                ],
            ],
            [
                'section_key'   => 'cta',
                'label'         => 'Llamada a la acción final',
                'nav_label'     => '',
                'is_active'     => 1,
                'display_order' => 8,
                'content'       => [
                    'title'          => 'Prueba Promptiful ahora',
                    'subtitle'       => 'Escribe una idea y mira cómo se convierte en un prompt profesional en menos de un minuto.',
                    'primary_label'  => 'Probar ahora',
                    'register_label' => 'Crear cuenta gratis',
                    'panel_label'    => 'Mi panel',
                ],
            ],
            [
                'section_key'   => 'footer',
                'label'         => 'Footer (Pie de página)',
                'nav_label'     => '',
                'is_active'     => 1,
                'display_order' => 99,
                'content'       => [
                    'description'    => 'beautiful prompt. Convierte una idea sencilla en un prompt profesional para cualquier IA.',
                    'copyright_name' => 'Promptiful',
                    'tech_note'      => 'Hecho con HTML, CSS, JavaScript y PHP. Los prompts se generan con la API de DeepSeek.',
                ],
            ],
        ];
    }

    /**
     * Inserta las secciones por defecto que aún no existan en la tabla.
     */
    public function ensureSeeded(): void
    {
        if (! Database::connect()->tableExists('landing_sections')) {
            return;
        }

        $model    = new LandingSectionModel();
        $existing = array_column($model->select('section_key')->findAll(), 'section_key');
        $flags    = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

        foreach (self::defaults() as $def) {
            if (in_array($def['section_key'], $existing, true)) {
                continue;
            }
            $model->insert([
                'section_key'   => $def['section_key'],
                'label'         => $def['label'],
                'nav_label'     => $def['nav_label'],
                'is_active'     => $def['is_active'],
                'display_order' => $def['display_order'],
                'content_json'  => json_encode($def['content'], $flags),
            ]);
        }
    }

    /**
     * Devuelve todas las secciones ordenadas por display_order (con fallback seguro si no hay tabla).
     *
     * @return list<array<string,mixed>>
     */
    public function listAll(): array
    {
        $defaultsByKey = [];
        foreach (self::defaults() as $d) {
            $defaultsByKey[$d['section_key']] = $d;
        }

        if (! Database::connect()->tableExists('landing_sections')) {
            return self::defaults();
        }

        $this->ensureSeeded();
        $rows = (new LandingSectionModel())
            ->orderBy('display_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $out = [];
        foreach ($rows as $r) {
            $key     = (string) $r['section_key'];
            $def     = $defaultsByKey[$key] ?? null;
            $decoded = json_decode((string) $r['content_json'], true);
            $content = is_array($decoded) ? $decoded : ($def['content'] ?? []);
            if ($def !== null) {
                $content = array_merge($def['content'], $content);
            }
            $out[] = [
                'id'            => (int) $r['id'],
                'section_key'   => $key,
                'label'         => (string) $r['label'],
                'nav_label'     => (string) ($r['nav_label'] ?? ''),
                'is_active'     => (int) $r['is_active'],
                'display_order' => (int) $r['display_order'],
                'content'       => $content,
                'updated_at'    => $r['updated_at'] ?? null,
            ];
        }

        return $out;
    }

    /**
     * Devuelve únicamente las secciones activas principales (sin footer) en el orden configurado.
     *
     * @return list<array<string,mixed>>
     */
    public function getActiveSections(): array
    {
        return array_values(array_filter(
            $this->listAll(),
            static fn (array $s): bool => (int) $s['is_active'] === 1 && $s['section_key'] !== 'footer'
        ));
    }

    /**
     * Devuelve la configuración del footer.
     *
     * @return array<string,mixed>
     */
    public function getFooterSection(): array
    {
        foreach ($this->listAll() as $sec) {
            if ($sec['section_key'] === 'footer') {
                return $sec;
            }
        }

        $all = self::defaults();

        return end($all);
    }

    /**
     * Devuelve las categorías activas con sus ejemplos actuales para editarlos en /admin/cms.
     *
     * @return list<array{id:int,code:string,name:string,example_quote:string,example_excerpt:string}>
     */
    public function getCategoryExamples(): array
    {
        if (! Database::connect()->tableExists('prompt_categories')) {
            return [];
        }

        $rows = (new PromptCategoryModel())
            ->where('is_active', 1)
            ->orderBy('display_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return array_map(static fn (array $r): array => [
            'id'              => (int) $r['id'],
            'code'            => (string) $r['code'],
            'name'            => (string) $r['name'],
            'example_quote'   => (string) ($r['example_quote'] ?? ''),
            'example_excerpt' => (string) ($r['example_excerpt'] ?? ''),
        ], $rows);
    }

    /**
     * Actualiza el contenido y etiqueta de menú de una sección (y ejemplos por categoría si aplica).
     */
    public function saveSection(string $key, string $navLabel, array $content, ?int $userId, ?array $examples = null): bool
    {
        $this->ensureSeeded();
        $model = new LandingSectionModel();
        $row   = $model->where('section_key', $key)->first();
        if (! is_array($row)) {
            return false;
        }

        $sanitized = $this->sanitizeContent($key, $content);
        $flags     = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

        $ok = (bool) $model->update($row['id'], [
            'nav_label'    => $key === 'footer' ? '' : mb_substr(trim($navLabel), 0, 60),
            'content_json' => json_encode($sanitized, $flags),
            'updated_by'   => $userId,
        ]);

        if ($ok && $key === 'ejemplos' && is_array($examples) && Database::connect()->tableExists('prompt_categories')) {
            $catModel = new PromptCategoryModel();
            foreach ($examples as $ex) {
                if (! is_array($ex) || empty($ex['id'])) {
                    continue;
                }
                $catModel->update((int) $ex['id'], [
                    'example_quote'   => mb_substr(trim((string) ($ex['example_quote'] ?? '')), 0, 300),
                    'example_excerpt' => mb_substr(trim((string) ($ex['example_excerpt'] ?? '')), 0, 2000),
                ]);
            }
        }

        return $ok;
    }

    /**
     * Activa o desactiva una sección (el footer es fijo y no se puede ocultar).
     */
    public function toggleActive(string $key): ?int
    {
        if ($key === 'footer') {
            return null;
        }
        $this->ensureSeeded();
        $model = new LandingSectionModel();
        $row   = $model->where('section_key', $key)->first();
        if (! is_array($row)) {
            return null;
        }

        $next = (int) $row['is_active'] === 1 ? 0 : 1;
        $model->update($row['id'], ['is_active' => $next]);

        return $next;
    }

    /**
     * Reordena las secciones principales según la lista de claves recibida.
     *
     * @param list<string> $orderedKeys
     */
    public function reorder(array $orderedKeys): void
    {
        $this->ensureSeeded();
        $model = new LandingSectionModel();
        $order = 1;
        foreach ($orderedKeys as $k) {
            if ((string) $k === 'footer') {
                continue;
            }
            $row = $model->where('section_key', (string) $k)->first();
            if (is_array($row)) {
                $model->update($row['id'], ['display_order' => $order++]);
            }
        }
    }

    /**
     * Normaliza y valida los campos de contenido según el tipo de sección.
     *
     * @param array<string,mixed> $raw
     * @return array<string,mixed>
     */
    private function sanitizeContent(string $key, array $raw): array
    {
        $str  = static fn (string $k, int $max = 500): string => mb_substr(trim((string) ($raw[$k] ?? '')), 0, $max);
        $col  = static fn ($v): string => in_array((string) $v, self::VALID_COLORS, true) ? (string) $v : 'blue';
        $ico  = static fn ($v): string => in_array((string) $v, self::VALID_ICONS, true) ? (string) $v : 'chat';
        $mode = static fn ($v): string => in_array((string) $v, self::VALID_MODES, true) ? (string) $v : 'auto';
        $pre  = static fn ($v): string => in_array((string) $v, self::VALID_PRELOADS, true) ? (string) $v : 'metadata';

        return match ($key) {
            'hero' => [
                'eyebrow'         => $str('eyebrow', 80),
                'title_prefix'    => $str('title_prefix', 180),
                'title_highlight' => $str('title_highlight', 80),
                'lead'            => $str('lead', 500),
                'media_mode'      => $mode($raw['media_mode'] ?? 'auto'),
                'video_url'       => $str('video_url', 300),
                'poster_url'      => $str('poster_url', 300),
                'image_url'       => $str('image_url', 300),
                'image_alt'       => $str('image_alt', 220),
                'preload'         => $pre($raw['preload'] ?? 'metadata'),
                'controls'        => ! empty($raw['controls']),
                'autoplay'        => ! empty($raw['autoplay']),
                'loop'            => ! empty($raw['loop']),
                'muted'           => ! empty($raw['muted']),
                'playsinline'     => ! empty($raw['playsinline']),
                'media_title'     => $str('media_title', 100),
                'media_subtitle'  => $str('media_subtitle', 160),
            ],
            'probar' => [
                'kicker'            => $str('kicker', 80),
                'title'             => $str('title', 180),
                'subtitle'          => $str('subtitle', 320),
                'color'             => $col($raw['color'] ?? 'blue'),
                'input_placeholder' => $str('input_placeholder', 220),
                'improve_label'     => $str('improve_label', 60),
                'reset_label'       => $str('reset_label', 60),
                'hint_text'         => $str('hint_text', 400),
            ],
            'anatomia' => [
                'kicker'   => $str('kicker', 80),
                'title'    => $str('title', 180),
                'subtitle' => $str('subtitle', 320),
                'color'    => $col($raw['color'] ?? 'blue'),
            ],
            'ejemplos' => [
                'kicker'   => $str('kicker', 80),
                'title'    => $str('title', 180),
                'subtitle' => $str('subtitle', 320),
                'note'     => $str('note', 400),
                'color'    => $col($raw['color'] ?? 'green'),
            ],
            'incluye' => [
                'kicker'   => $str('kicker', 80),
                'title'    => $str('title', 180),
                'subtitle' => $str('subtitle', 320),
                'color'    => $col($raw['color'] ?? 'blue'),
                'items'    => array_values(array_filter(array_map(
                    static fn ($item): ?array => is_array($item) && trim((string) ($item['title'] ?? '')) !== '' ? [
                        'icon'        => $ico($item['icon'] ?? 'chat'),
                        'color'       => $col($item['color'] ?? 'blue'),
                        'title'       => mb_substr(trim((string) $item['title']), 0, 120),
                        'description' => mb_substr(trim((string) ($item['description'] ?? '')), 0, 400),
                    ] : null,
                    is_array($raw['items'] ?? null) ? $raw['items'] : []
                ))),
            ],
            'como' => [
                'kicker'   => $str('kicker', 80),
                'title'    => $str('title', 180),
                'subtitle' => $str('subtitle', 320),
                'color'    => $col($raw['color'] ?? 'red'),
                'steps'    => array_values(array_filter(array_map(
                    static fn ($step): ?array => is_array($step) && trim((string) ($step['title'] ?? '')) !== '' ? [
                        'color'       => $col($step['color'] ?? 'blue'),
                        'title'       => mb_substr(trim((string) $step['title']), 0, 120),
                        'description' => mb_substr(trim((string) ($step['description'] ?? '')), 0, 400),
                    ] : null,
                    is_array($raw['steps'] ?? null) ? $raw['steps'] : []
                ))),
            ],
            'faq' => [
                'kicker' => $str('kicker', 80),
                'title'  => $str('title', 180),
                'color'  => $col($raw['color'] ?? 'blue'),
                'items'  => array_values(array_filter(array_map(
                    static fn ($item): ?array => is_array($item) && trim((string) ($item['question'] ?? '')) !== '' ? [
                        'color'    => $col($item['color'] ?? 'blue'),
                        'question' => mb_substr(trim((string) $item['question']), 0, 220),
                        'answer'   => mb_substr(trim((string) ($item['answer'] ?? '')), 0, 1000),
                    ] : null,
                    is_array($raw['items'] ?? null) ? $raw['items'] : []
                ))),
            ],
            'cta' => [
                'title'          => $str('title', 180),
                'subtitle'       => $str('subtitle', 320),
                'primary_label'  => $str('primary_label', 60),
                'register_label' => $str('register_label', 60),
                'panel_label'    => $str('panel_label', 60),
            ],
            'footer' => [
                'description'    => $str('description', 260),
                'copyright_name' => $str('copyright_name', 80),
                'tech_note'      => $str('tech_note', 240),
            ],
            default => [],
        };
    }
}
