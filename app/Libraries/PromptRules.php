<?php

namespace App\Libraries;

use Config\Database;

/**
 * Reglas del prompt de sistema, normalización de respuestas JSON y configuración frontend,
 * alimentadas desde la base de datos mediante MethodologyService.
 */
final class PromptRules
{
    public const QUESTION_TYPES = ['unica', 'multiple', 'abierta'];

    /**
     * Campos clásicos para compatibilidad con historiales o pruebas antiguas.
     */
    public const FIELDS = ['rol', 'contexto', 'tema', 'formato', 'tono', 'ejemplo', 'restricciones', 'indicadores_exito', 'orden_final'];

    private const CATEGORY_ICONS = [
        'text'        => '📝',
        'image'       => '🎨',
        'video'       => '🎬',
        'audio_music' => '🎵',
        'data_sql'    => '📊',
        'code'        => '💻',
        'project_app' => '🚀',
    ];

    private const CATEGORY_ALIASES = [
        'texto'    => 'text',
        'imagen'   => 'image',
        'video'    => 'video',
        'audio'    => 'audio_music',
        'datos'    => 'data_sql',
        'codigo'   => 'code',
        'proyecto' => 'project_app',
    ];

    private const LEGACY_CATEGORY_MAP = [
        'text'        => 'texto',
        'image'       => 'imagen',
        'video'       => 'video',
        'audio_music' => 'audio',
        'data_sql'    => 'datos',
        'code'        => 'codigo',
        'project_app' => 'proyecto',
    ];

    private const BADGE_OVERRIDES = [
        'success_indicators'             => 'Indicadores de éxito',
        'color_atmosphere'               => 'Color y atmósfera',
        'format_restrictions'            => 'Formato y restricciones',
        'camera_movement'                => 'Cámara',
        'action_over_time'               => 'Acción en el tiempo',
        'rhythm_duration'                => 'Ritmo y duración',
        'musical_objective'              => 'Objetivo musical',
        'composition_type'               => 'Tipo de composición',
        'emotion_atmosphere'             => 'Emoción y ambiente',
        'voice_performance'              => 'Voz e interpretación',
        'sound_production'               => 'Producción sonora',
        'voice_objective_type'           => 'Objetivo vocal',
        'interpretation_emotion'         => 'Interpretación',
        'accent_pronunciation'           => 'Acento y dicción',
        'speed_pauses'                   => 'Velocidad y pausas',
        'speakers'                       => 'Interlocutores',
        'acoustic_effects'               => 'Ambiente acústico',
        'sound_description'              => 'Sonido deseado',
        'context_purpose'                => 'Contexto y uso',
        'sound_characteristics'          => 'Características',
        'rhythm_intensity'               => 'Ritmo e intensidad',
        'acoustic_perspective'           => 'Perspectiva acústica',
        'analysis_objective'             => 'Objetivo',
        'data_context_schema'            => 'Esquema de datos',
        'operations_transformations'     => 'Transformaciones',
        'filters_calculations'           => 'Filtros y cálculos',
        'restrictions_permissions'       => 'Permisos y límites',
        'performance_optimization'       => 'Rendimiento',
        'objective_expected_result'      => 'Objetivo y resultado',
        'language_technologies'          => 'Lenguaje y stack',
        'existing_code_inputs'           => 'Código y entradas',
        'functional_requirements'        => 'Requisitos',
        'technical_security_restrictions' => 'Límites técnicos',
        'error_handling_edge_cases'      => 'Errores y casos límite',
        'tests_acceptance'               => 'Pruebas y aceptación',
        'product_vision'                 => 'Visión del producto',
        'problem_audience'               => 'Problema y público',
        'main_features'                  => 'Funciones clave',
        'pages_navigation'               => 'Páginas y navegación',
        'visual_style'                   => 'Estilo visual',
        'architecture_components'        => 'Arquitectura',
        'data_apis_integrations'         => 'Datos e integraciones',
        'authentication_permissions'     => 'Auth y permisos',
        'states_interactions'            => 'Estados e interacción',
        'acceptance_criteria'            => 'Criterios de aceptación',
        'deployment_environment'         => 'Despliegue',
    ];

    private const LEGACY_SECTION_TITLES = [
        'rol'                   => 'Rol / Persona',
        'contexto'              => 'Contexto',
        'tema'                  => 'Tema / Objetivo',
        'formato'               => 'Formato de salida',
        'tono'                  => 'Tono y estilo',
        'ejemplo'               => 'Ejemplo de referencia',
        'restricciones'         => 'Restricciones',
        'indicadores_exito'     => 'Indicadores de éxito',
        'orden_final'           => 'Instrucción de ejecución',
        'instruccion_ejecucion' => 'Instrucción de ejecución',
        'objetivo_principal'    => 'Objetivo principal',
        'estructura_formato'    => 'Estructura y formato',
        'tono_estilo'           => 'Tono y estilo',
        'publico_lector'        => 'Público lector',
        'ejemplos'              => 'Ejemplos',
        'instruccion_directa'   => 'Instrucción directa',
    ];

    private const LEGACY_BADGE_LABELS = [
        'rol'                   => 'Rol',
        'contexto'              => 'Contexto',
        'tema'                  => 'Tema',
        'formato'               => 'Formato de salida',
        'tono'                  => 'Tono y estilo',
        'ejemplo'               => 'Ejemplos',
        'restricciones'         => 'Restricciones',
        'indicadores_exito'     => 'Indicadores de éxito',
        'orden_final'           => 'Instrucción final',
        'instruccion_ejecucion' => 'Instrucción final',
        'objetivo_principal'    => 'Objetivo',
        'estructura_formato'    => 'Estructura y formato',
        'tono_estilo'           => 'Tono y estilo',
        'publico_lector'        => 'Público lector',
        'ejemplos'              => 'Ejemplos',
        'instruccion_directa'   => 'Instrucción final',
    ];

    /**
     * Sinónimos frecuentes (y claves legacy) hacia códigos oficiales de la BBDD.
     */
    private const FIELD_SYNONYMS = [
        'rol'                       => 'role',
        'contexto'                  => 'context',
        'tema'                      => 'topic',
        'objetivo'                  => 'topic',
        'objetivo_principal'        => 'topic',
        'formato'                   => 'format',
        'estructura'                => 'format',
        'estructura_formato'        => 'format',
        'longitud'                  => 'format',
        'tono'                      => 'tone',
        'estilo'                    => 'tone',
        'tono_estilo'               => 'tone',
        'ejemplo'                   => 'example',
        'ejemplos'                  => 'example',
        'ejemplo_contenido'         => 'example',
        'restricciones'             => 'restrictions',
        'indicadores_exito'         => 'success_indicators',
        'sujeto'                    => 'subject',
        'sujeto_principal'          => 'subject',
        'accion'                    => 'action',
        'entorno'                   => 'environment',
        'estilo_artistico'          => 'style',
        'composicion'               => 'composition',
        'composicion_encuadre'      => 'composition',
        'iluminacion'               => 'lighting',
        'paleta_color'              => 'color_atmosphere',
        'aspect_ratio'              => 'format_restrictions',
        'negative_prompt'           => 'format_restrictions',
        'escena_inicial'            => 'base_image',
        'movimiento_camara'         => 'camera_movement',
        'camara'                    => 'camera_movement',
        'accion_movimiento'         => 'action_over_time',
        'duracion_ritmo'            => 'rhythm_duration',
        'sonido'                    => 'sound',
        'objetivo_analisis'         => 'analysis_objective',
        'contexto_dataset'          => 'data_source',
        'esquema_columnas'          => 'data_context_schema',
        'esquema'                   => 'data_context_schema',
        'columnas'                  => 'data_context_schema',
        'formato_salida'            => 'output_format',
        'reglas_validacion'         => 'validation_rules',
        'contexto_entorno'          => 'project_context',
        'lenguaje_version'          => 'language_technologies',
        'entrada_esperada'          => 'existing_code_inputs',
        'logica_requisitos'         => 'functional_requirements',
        'restricciones_rendimiento' => 'technical_security_restrictions',
        'manejo_errores'            => 'error_handling_edge_cases',
        'casos_prueba'              => 'tests_acceptance',
        'vision_producto'           => 'product_vision',
        'funcionalidades_clave'     => 'main_features',
        'flujo_usuario'             => 'user_flow',
        'design_system'             => 'visual_style',
        'arquitectura_ui'           => 'architecture_components',
        'preparacion_backend'       => 'data_apis_integrations',
    ];

    public static function canonicalCategory(?string $category): string
    {
        $cat = strtolower(trim((string) $category));
        if ($cat === '') {
            return 'text';
        }

        return self::CATEGORY_ALIASES[$cat] ?? $cat;
    }

    public static function legacyCategory(?string $category): string
    {
        $cat = self::canonicalCategory($category);

        return self::LEGACY_CATEGORY_MAP[$cat] ?? 'texto';
    }

    public static function isValidCategory(?string $category): bool
    {
        if ($category === null || trim($category) === '') {
            return false;
        }
        $cat = self::canonicalCategory($category);
        if (! self::hasMethodologyTables()) {
            return isset(self::LEGACY_CATEGORY_MAP[$cat]);
        }

        return (new MethodologyService())->getCategoryByCode($cat, true) !== null;
    }

    /**
     * Construye el prompt de sistema desde la metodología oficial almacenada en BBDD.
     */
    public static function systemPrompt(bool $forceFinal, ?string $forcedCategory = null, ?string $forcedModality = null): string
    {
        $service = self::hasMethodologyTables() ? new MethodologyService() : null;
        $forced  = ($forcedCategory !== null && self::isValidCategory($forcedCategory))
            ? self::canonicalCategory($forcedCategory)
            : null;
        $forcedMod = ($forced === 'audio_music' && $forcedModality !== null && trim($forcedModality) !== '')
            ? strtolower(trim($forcedModality))
            : null;

        if ($service !== null && $forced !== null) {
            $catSection = self::buildFocusedCategoryPrompt($service, $forced, $forcedMod);
        } elseif ($service !== null) {
            $catSection = self::buildDiscoveryCategoriesPrompt($service);
        } else {
            $catSection = "Categorías disponibles: text, image, video, audio_music, data_sql, code, project_app.";
        }

        $system = <<<SYS
Eres Promptiful, un experto en prompt engineering. Tu trabajo es convertir la petición básica de un usuario SIN conocimientos técnicos en un prompt profesional, listo para pegar en cualquier IA, siguiendo estrictamente la metodología oficial de Promptiful almacenada en base de datos.

{$catSection}

PROCESO:
1. Identifica la categoría correspondiente ("text", "image", "video", "audio_music", "data_sql", "code" o "project_app"). Si es "audio_music", identifica también su modalidad ("music", "voice" o "sound_effects").
2. Si faltan datos clave de parámetros obligatorios ("required") o condicionales aplicables ("conditional"), formula entre 2 y 5 preguntas cortas y claras en lenguaje cotidiano.
   - SOLO formula preguntas sobre parámetros con capture_mode "user" o "mixed". NUNCA preguntes sobre parámetros internos con capture_mode "backend".
   - Si el usuario aún no ha respondido preguntas, haz preguntas (salvo que la petición inicial ya contenga toda la información obligatoria). Si ya respondió o no faltan datos clave, entrega el prompt final.
3. Cada pregunta debe ir asociada al "code" exacto del parámetro de esa categoría/modalidad ("apartado"). No inventes apartados fuera de los listados.

FORMATO DE RESPUESTA:
Responde SIEMPRE con un único objeto JSON válido, sin texto adicional:

A) Si necesitas más información:
{
  "type": "questions",
  "categoria": "text | image | video | audio_music | data_sql | code | project_app",
  "modalidad": "music | voice | sound_effects | null",
  "intro": "frase breve y amable explicando qué necesitamos afinar",
  "questions": [
    {
      "apartado": "code_exacto_del_parametro",
      "pregunta": "¿Pregunta clara y directa?",
      "tipo": "unica | multiple | abierta",
      "opciones": ["Opción A", "Opción B", "Opción C"]
    }
  ]
}

Reglas para las preguntas:
- "categoria": el código oficial de la categoría elegida.
- "modalidad": obligatorio ("music", "voice" o "sound_effects") cuando "categoria" sea "audio_music"; null en el resto.
- "apartado": debe coincidir exactamente con el "code" de uno de los parámetros de la categoría/modalidad con capture_mode "user" o "mixed".
- "pregunta": texto directo y amable. ¡NO pongas las opciones entre paréntesis en la pregunta!
- "tipo": "unica" (selección de una sola opción), "multiple" (selección múltiple), o "abierta" (texto libre sin opciones).
- "opciones": array de 2 a 5 opciones breves y útiles para "unica" o "multiple"; array vacío [] si es "abierta".

B) Prompt final:
Usa como claves del objeto "prompt" los códigos exactos ("code") de los parámetros oficiales de la categoría/modalidad en el orden establecido.
{
  "type": "final",
  "categoria": "text | image | video | audio_music | data_sql | code | project_app",
  "modalidad": "music | voice | sound_effects | null",
  "necesita_fuentes": false,
  "prompt": {
    "code_parametro_1": "contenido redactado con detalle...",
    "code_parametro_2": "contenido redactado con detalle..."
  }
}

REGLAS PARA EL PROMPT FINAL:
- Incluye todos los parámetros obligatorios ("required") y los condicionales aplicables ("conditional").
- Para los parámetros opcionales ("optional") que el usuario NO haya proporcionado, NO inventes información; omítelos o déjalos fuera.
- Cumple estrictamente las reglas particulares de la categoría/modalidad.
- "necesita_fuentes": true solo si la tarea requiere información factual actualizada o verificación externa; false en caso contrario.
- Responde siempre en el mismo idioma del usuario.
SYS;

        if ($forceFinal) {
            $system .= "\n\nINSTRUCCIÓN ACTUAL: Ya no hagas más preguntas. Responde únicamente con el JSON de tipo \"final\", completando los obligatorios con lo disponible y sin inventar datos para opcionales no aportados.";
        }

        return $system;
    }

    /**
     * Decodifica de forma robusta la respuesta en texto del LLM.
     *
     * @return array<string,mixed>|null
     */
    public static function decodeJson(string $content): ?array
    {
        $raw = trim($content);

        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/is', $raw, $m)) {
            $raw = trim($m[1]);
        }

        if (! str_starts_with($raw, '{') && preg_match('/\{.*\}/s', $raw, $m)) {
            $raw = $m[0];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $cleaned = preg_replace('/[\x00-\x1F\x7F]/u', '', $raw);
        $decoded = json_decode($cleaned ?? '', true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Valida y normaliza la respuesta del modelo contra la metodología oficial en BBDD.
     *
     * @param array<string,mixed>|null $out
     * @return array<string,mixed>|null
     */
    public static function normalize(
        ?array $out,
        bool $forceFinal,
        ?string $forcedCategory = null,
        ?string $forcedModality = null
    ): ?array {
        if (! is_array($out)) {
            return null;
        }
        $type = $out['type'] ?? '';

        $rawCat = (string) ($out['categoria'] ?? $forcedCategory ?? ($out['prompt']['tipo_salida'] ?? $out['tipo_salida'] ?? ''));
        $cat    = self::isValidCategory($rawCat) ? self::canonicalCategory($rawCat) : 'text';
        if ($forcedCategory !== null && self::isValidCategory($forcedCategory)) {
            $cat = self::canonicalCategory($forcedCategory);
        }

        $mod = null;
        if ($cat === 'audio_music') {
            $rawMod = strtolower(trim((string) ($out['modalidad'] ?? $out['prompt']['modalidad'] ?? $forcedModality ?? 'music')));
            if ($forcedModality !== null && trim($forcedModality) !== '') {
                $rawMod = strtolower(trim($forcedModality));
            }
            $mod = in_array($rawMod, ['music', 'voice', 'sound_effects'], true) ? $rawMod : 'music';
        }

        $service        = self::hasMethodologyTables() ? new MethodologyService() : null;
        $catParams      = $service ? $service->getParameters($cat, $mod, null, null, true) : [];
        $paramCodes     = array_column($catParams, 'code');
        $allowedKeyPool = self::allAllowedQuestionKeys($service, $paramCodes);

        if ($type === 'questions' && ! $forceFinal && ! empty($out['questions']) && is_array($out['questions'])) {
            $qs = [];
            foreach ($out['questions'] as $q) {
                if (is_array($q)) {
                    $text   = trim((string) ($q['pregunta'] ?? $q['question'] ?? ''));
                    $ap     = strtolower(trim((string) ($q['apartado'] ?? '')));
                    $ap     = self::mapSynonymIfNotCanonical($ap, $paramCodes);
                    $tipo   = strtolower(trim((string) ($q['tipo'] ?? '')));
                    $rawOps = $q['opciones'] ?? $q['options'] ?? [];
                } else {
                    $text   = is_scalar($q) ? trim((string) $q) : '';
                    $ap     = '';
                    $tipo   = '';
                    $rawOps = [];
                }
                if ($text === '') {
                    continue;
                }

                $opciones = [];
                if (is_array($rawOps)) {
                    foreach ($rawOps as $op) {
                        if (is_scalar($op)) {
                            $opText = trim((string) $op);
                            if ($opText !== '') {
                                $opciones[] = $opText;
                            }
                        }
                    }
                }

                if (! in_array($tipo, self::QUESTION_TYPES, true)) {
                    $tipo = ! empty($opciones) ? 'unica' : 'abierta';
                }

                $qs[] = [
                    'apartado' => in_array($ap, $allowedKeyPool, true) ? $ap : null,
                    'pregunta' => $text,
                    'tipo'     => $tipo,
                    'opciones' => $opciones,
                ];
            }

            return $qs === [] ? null : [
                'type'      => 'questions',
                'categoria' => $cat,
                'modalidad' => $mod,
                'intro'     => (string) ($out['intro'] ?? ''),
                'questions' => $qs,
            ];
        }

        if ($type === 'final' && isset($out['prompt']) && is_array($out['prompt'])) {
            $p   = $out['prompt'];
            $res = [];

            foreach (self::FIELD_SYNONYMS as $syn => $target) {
                if (isset($p[$syn]) && ! isset($p[$target])) {
                    $p[$target] = $p[$syn];
                }
            }

            // Extraer parámetros oficiales en orden display_order ASC
            foreach ($paramCodes as $f) {
                if (isset($p[$f])) {
                    $v       = $p[$f];
                    $res[$f] = is_array($v)
                        ? '- ' . implode("\n- ", array_map(static fn ($x) => is_scalar($x) ? (string) $x : '', $v))
                        : (string) $v;
                }
            }

            // Preservar campos legacy o adicionales sin descartar contenido
            foreach (self::FIELDS as $f) {
                if (isset($p[$f]) && ! isset($res[$f]) && ! isset(self::FIELD_SYNONYMS[$f])) {
                    $v       = $p[$f];
                    $res[$f] = is_array($v)
                        ? '- ' . implode("\n- ", array_map(static fn ($x) => is_scalar($x) ? (string) $x : '', $v))
                        : (string) $v;
                }
            }
            foreach ($p as $k => $v) {
                if (! isset($res[$k]) && ! isset(self::FIELD_SYNONYMS[$k]) && is_string($k) && (is_string($v) || is_numeric($v) || is_array($v))) {
                    $res[$k] = is_array($v)
                        ? '- ' . implode("\n- ", array_map(static fn ($x) => is_scalar($x) ? (string) $x : '', $v))
                        : (string) $v;
                }
            }

            $res['tipo_salida']      = $cat;
            $res['modalidad']        = $mod;
            $res['necesita_fuentes'] = filter_var($out['necesita_fuentes'] ?? $p['necesita_fuentes'] ?? false, FILTER_VALIDATE_BOOLEAN);

            return [
                'type'      => 'final',
                'categoria' => $cat,
                'modalidad' => $mod,
                'prompt'    => $res,
            ];
        }

        return null;
    }

    /**
     * Configuración completa de categorías, modalidades, secciones, badges, ayudas e IAs recomendadas para el frontend.
     *
     * @return array<string,mixed>
     */
    public static function frontendConfig(): array
    {
        $categories    = [];
        $sectionTitles = self::LEGACY_SECTION_TITLES;
        $badgeLabels   = self::LEGACY_BADGE_LABELS;
        $paramHelp     = [];

        if (! self::hasMethodologyTables()) {
            return [
                'categories'      => $categories,
                'sectionTitles'   => $sectionTitles,
                'badgeLabels'     => $badgeLabels,
                'paramHelp'       => $paramHelp,
                'categoryAliases' => self::CATEGORY_ALIASES,
            ];
        }

        $service = new MethodologyService();
        $mapTool = static fn (array $t): array => [
            'code'        => (string) $t['tool_code'],
            'name'        => (string) $t['tool_name'],
            'description' => (string) $t['tool_description'],
            'url'         => (string) ($t['website_url'] ?? ''),
            'tool_type'   => (string) ($t['tool_type'] ?? 'llm'),
            'note'        => (string) ($t['recommendation_note'] ?? ''),
        ];

        foreach ($service->getCategories(true) as $cat) {
            $catCode = (string) $cat['code'];
            $mods    = $service->getModalities($catCode, true);
            $modOut  = [];

            foreach ($mods as $m) {
                $mCode   = (string) $m['code'];
                $mParams = $service->getParameters($catCode, $mCode, null, null, true);
                $mTools  = array_map($mapTool, $service->getRecommendedAiTools($catCode, $mCode, true));
                $mSecs   = [];
                foreach ($mParams as $p) {
                    $pCode                 = (string) $p['code'];
                    $pName                 = (string) $p['name'];
                    $mSecs[]               = [$pCode, $pName];
                    $sectionTitles[$pCode] = $pName;
                    $badgeLabels[$pCode]   = self::BADGE_OVERRIDES[$pCode] ?? $pName;
                    $paramHelp[$pCode]     = (string) $p['description'];
                }
                $modOut[] = [
                    'code'        => $mCode,
                    'name'        => (string) $m['name'],
                    'description' => (string) $m['description'],
                    'tools'       => implode(', ', array_column($mTools, 'name')),
                    'sections'    => $mSecs,
                    'aiTools'     => $mTools,
                ];
            }

            $params   = $mods === [] ? $service->getParameters($catCode, null, null, null, true) : [];
            $aiTools  = $mods === [] ? array_map($mapTool, $service->getRecommendedAiTools($catCode, null, true)) : [];
            $sections = [];

            foreach ($params as $p) {
                $pCode                 = (string) $p['code'];
                $pName                 = (string) $p['name'];
                $sections[]            = [$pCode, $pName];
                $sectionTitles[$pCode] = $pName;
                $badgeLabels[$pCode]   = self::BADGE_OVERRIDES[$pCode] ?? $pName;
                $paramHelp[$pCode]     = (string) $p['description'];
            }

            $toolSummary = $mods === []
                ? implode(', ', array_column($aiTools, 'name'))
                : implode(' · ', array_map(static fn (array $m): string => $m['name'] . ': ' . $m['tools'], $modOut));

            $categories[$catCode] = [
                'label'       => (string) $cat['name'],
                'icon'        => self::CATEGORY_ICONS[$catCode] ?? '📌',
                'tools'       => $toolSummary,
                'sections'    => $sections,
                'aiTools'     => $aiTools,
                'modalities'  => $modOut,
            ];
        }

        return [
            'categories'      => $categories,
            'sectionTitles'   => $sectionTitles,
            'badgeLabels'     => $badgeLabels,
            'paramHelp'       => $paramHelp,
            'categoryAliases' => self::CATEGORY_ALIASES,
        ];
    }

    private static function buildFocusedCategoryPrompt(MethodologyService $service, string $catCode, ?string $modCode): string
    {
        $cat = $service->getCategoryByCode($catCode, true);
        if (! $cat) {
            return '';
        }

        $out  = "ATENCIÓN - CATEGORÍA FIJADA: \"{$catCode}\" ({$cat['name']})\n";
        $out .= "Descripción: {$cat['description']}\n";

        $mods = $service->getModalities($catCode, true);
        if ($mods !== []) {
            $selectedMods = $modCode !== null
                ? array_values(array_filter($mods, static fn (array $m): bool => $m['code'] === $modCode))
                : $mods;
            if ($selectedMods === []) {
                $selectedMods = $mods;
            }
            foreach ($selectedMods as $m) {
                $out .= "\n### Modalidad \"{$m['code']}\" ({$m['name']}): {$m['description']}\n";
                $out .= self::formatParamsList($service->getParameters($catCode, (string) $m['code'], null, null, true), true);
                $out .= self::formatRulesList($service->getRules($catCode, (string) $m['code'], null, true));
            }
        } else {
            $out .= "\nParámetros oficiales (en display_order ASC):\n";
            $out .= self::formatParamsList($service->getParameters($catCode, null, null, null, true), true);
            $out .= self::formatRulesList($service->getRules($catCode, null, null, true));
        }

        return $out;
    }

    private static function buildDiscoveryCategoriesPrompt(MethodologyService $service): string
    {
        $out = "PASO 1: DETECTA LA CATEGORÍA Y SUS PARÁMETROS OFICIALES DESDE LA METODOLOGÍA.\n";

        foreach ($service->getCategories(true) as $cat) {
            $catCode = (string) $cat['code'];
            $out .= "\n- Categoría \"{$catCode}\" ({$cat['name']}): {$cat['description']}\n";
            $mods = $service->getModalities($catCode, true);
            if ($mods !== []) {
                foreach ($mods as $m) {
                    $out .= "  * Modalidad \"{$m['code']}\" ({$m['name']}):\n";
                    $out .= self::formatParamsList($service->getParameters($catCode, (string) $m['code'], null, null, true), false, '    ');
                }
            } else {
                $out .= self::formatParamsList($service->getParameters($catCode, null, null, null, true), false, '  ');
            }
        }

        $out .= "\nREGLAS DE DETECCIÓN PRIORITARIAS:\n"
            . "- Imagen, foto, ilustración, cartel, logo, diseño gráfico -> \"image\".\n"
            . "- Vídeo, animación, clip, cinemática -> \"video\".\n"
            . "- Música, canción, voz, locución, doblaje o efectos de sonido -> \"audio_music\" (indicando modalidad \"music\", \"voice\" o \"sound_effects\").\n"
            . "- Datos, CSV, Excel, SQL, BI -> \"data_sql\".\n"
            . "- Función, script, clase, bugfix, refactor -> \"code\".\n"
            . "- Aplicación completa, web, SaaS, dashboard o prototipo -> \"project_app\".\n"
            . "- Artículos, emails, posts, guiones y redacción -> \"text\".\n";

        return $out;
    }

    /**
     * @param list<array<string,mixed>> $params
     */
    private static function formatParamsList(array $params, bool $full, string $indent = '  '): string
    {
        $out = '';
        foreach ($params as $p) {
            $desc = $full ? (string) $p['description'] : self::shortText((string) $p['description'], 110);
            $out .= "{$indent}- {$p['code']} ({$p['name']}) [{$p['priority']} | capture:{$p['capture_mode']}]: {$desc}\n";
        }

        return $out;
    }

    /**
     * @param list<array<string,mixed>> $rules
     */
    private static function formatRulesList(array $rules): string
    {
        if ($rules === []) {
            return '';
        }
        $out = "\nReglas particulares obligatorias:\n";
        foreach ($rules as $r) {
            $out .= "  * [{$r['rule_type']}] {$r['title']}: {$r['description']}\n";
        }

        return $out;
    }

    private static function shortText(string $text, int $max): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);

        return mb_strlen($clean) <= $max ? $clean : mb_substr($clean, 0, $max - 1) . '…';
    }

    /**
     * @param list<string> $catParamCodes
     * @return list<string>
     */
    private static function allAllowedQuestionKeys(?MethodologyService $service, array $catParamCodes): array
    {
        $keys = array_fill_keys(array_merge($catParamCodes, self::FIELDS), true);
        if ($service !== null) {
            foreach ($service->getCategories(true) as $c) {
                $cCode = (string) $c['code'];
                $mods  = $service->getModalities($cCode, true);
                if ($mods !== []) {
                    foreach ($mods as $m) {
                        foreach ($service->getParameters($cCode, (string) $m['code'], null, null, true) as $p) {
                            $keys[(string) $p['code']] = true;
                        }
                    }
                } else {
                    foreach ($service->getParameters($cCode, null, null, null, true) as $p) {
                        $keys[(string) $p['code']] = true;
                    }
                }
            }
        }

        return array_keys($keys);
    }

    /**
     * @param list<string> $canonicalCodes
     */
    private static function mapSynonymIfNotCanonical(string $ap, array $canonicalCodes): string
    {
        if ($ap === '' || in_array($ap, $canonicalCodes, true)) {
            return $ap;
        }

        return self::FIELD_SYNONYMS[$ap] ?? $ap;
    }

    private static function hasMethodologyTables(): bool
    {
        try {
            return Database::connect()->tableExists('prompt_categories');
        } catch (\Throwable) {
            return false;
        }
    }
}
