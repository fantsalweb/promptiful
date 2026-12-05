<?php

namespace App\Libraries;

/**
 * Reglas del prompt de sistema y validación de lo que devuelve el modelo.
 * El contrato JSON (questions / final) es el que consume la interfaz.
 */
final class PromptRules
{
    public const CATEGORIES = [
        'texto' => [
            'label' => 'Texto',
            'icon'  => '📝',
            'tools' => 'ChatGPT, Claude, Gemini',
            'fields' => [
                'rol'                 => 'Rol/Persona',
                'objetivo_principal'  => 'Objetivo principal',
                'contexto'            => 'Contexto',
                'tono_estilo'         => 'Tono y estilo',
                'estructura_formato'  => 'Estructura/Formato',
                'publico_lector'      => 'Público lector',
                'restricciones'       => 'Restricciones',
                'ejemplos'            => 'Ejemplos (Few-shot)',
                'instruccion_directa' => 'Instrucción directa',
            ],
            'badges' => [
                'rol'                 => 'Rol',
                'objetivo_principal'  => 'Objetivo',
                'contexto'            => 'Contexto',
                'tono_estilo'         => 'Tono y estilo',
                'estructura_formato'  => 'Estructura y formato',
                'publico_lector'      => 'Público lector',
                'restricciones'       => 'Restricciones',
                'ejemplos'            => 'Ejemplos',
                'instruccion_directa' => 'Instrucción final',
            ],
        ],
        'imagen' => [
            'label' => 'Imagen',
            'icon'  => '🎨',
            'tools' => 'Midjourney, Flux, Nano Banana, Whisk',
            'fields' => [
                'sujeto_principal'     => 'Sujeto principal',
                'estilo_artistico'     => 'Estilo artístico/fotográfico',
                'composicion_encuadre' => 'Composición/Encuadre',
                'iluminacion'          => 'Iluminación',
                'paleta_color'         => 'Paleta de color',
                'aspect_ratio'         => 'Relación de aspecto (Aspect ratio)',
                'negative_prompt'      => 'Negative prompt',
                'prompt_continuo'      => 'Prompt continuo listo para pegar',
            ],
            'badges' => [
                'sujeto_principal'     => 'Sujeto principal',
                'estilo_artistico'     => 'Estilo visual',
                'composicion_encuadre' => 'Composición',
                'iluminacion'          => 'Iluminación',
                'paleta_color'         => 'Paleta de color',
                'aspect_ratio'         => 'Relación de aspecto',
                'negative_prompt'      => 'Qué evitar',
                'prompt_continuo'      => 'Prompt listo',
            ],
        ],
        'video' => [
            'label' => 'Vídeo',
            'icon'  => '🎬',
            'tools' => 'Google Flow, Veo, Sora, Runway',
            'fields' => [
                'escena_inicial'         => 'Escena inicial',
                'accion_movimiento'      => 'Acción/Movimiento',
                'movimiento_camara'      => 'Movimiento de cámara',
                'duracion_ritmo'         => 'Duración/Ritmo',
                'estilo_visual'          => 'Estilo visual',
                'iluminacion'            => 'Iluminación',
                'consistencia_personaje' => 'Consistencia de personaje',
                'prompt_continuo'        => 'Prompt continuo listo para pegar',
            ],
            'badges' => [
                'escena_inicial'         => 'Escena inicial',
                'accion_movimiento'      => 'Acción y movimiento',
                'movimiento_camara'      => 'Cámara',
                'duracion_ritmo'         => 'Duración y ritmo',
                'estilo_visual'          => 'Estilo visual',
                'iluminacion'            => 'Iluminación',
                'consistencia_personaje' => 'Personaje',
                'prompt_continuo'        => 'Prompt listo',
            ],
        ],
        'audio' => [
            'label' => 'Audio',
            'icon'  => '🎵',
            'tools' => 'ElevenLabs, Suno, Flow Music',
            'fields' => [
                'tipo_audio'             => 'Tipo (Voz/Música/SFX)',
                'genero_emocion'         => 'Género o emoción',
                'tempo_velocidad'        => 'Tempo (BPM) o velocidad',
                'instrumentacion_timbre' => 'Instrumentación/Timbre vocal',
                'estructura_temporal'    => 'Estructura temporal',
            ],
            'badges' => [
                'tipo_audio'             => 'Tipo de audio',
                'genero_emocion'         => 'Género o emoción',
                'tempo_velocidad'        => 'Ritmo o velocidad',
                'instrumentacion_timbre' => 'Instrumentos y voz',
                'estructura_temporal'    => 'Estructura',
            ],
        ],
        'datos' => [
            'label' => 'Datos',
            'icon'  => '📊',
            'tools' => 'Gemini, ChatGPT, Claude, SQL/BI',
            'fields' => [
                'contexto_dataset'   => 'Contexto del dataset',
                'esquema_columnas'   => 'Esquema/Columnas de entrada',
                'objetivo_analisis'  => 'Objetivo del análisis/limpieza',
                'formato_salida'     => 'Formato de salida (CSV, JSON, SQL, tabla)',
                'reglas_validacion'  => 'Reglas de validación',
            ],
            'badges' => [
                'contexto_dataset'   => 'Contexto de datos',
                'esquema_columnas'   => 'Columnas y datos',
                'objetivo_analisis'  => 'Objetivo del análisis',
                'formato_salida'     => 'Formato de salida',
                'reglas_validacion'  => 'Reglas de validación',
            ],
        ],
        'codigo' => [
            'label' => 'Código',
            'icon'  => '💻',
            'tools' => 'Cursor, Gemini CLI, Antigravity, GitHub Copilot',
            'fields' => [
                'lenguaje_version'           => 'Lenguaje y versión',
                'contexto_entorno'           => 'Contexto/Entorno',
                'entrada_esperada'           => 'Entrada esperada',
                'logica_requisitos'          => 'Lógica/Requisitos',
                'manejo_errores'             => 'Manejo de errores',
                'restricciones_rendimiento'  => 'Restricciones de rendimiento',
                'casos_prueba'               => 'Casos de prueba',
            ],
            'badges' => [
                'lenguaje_version'           => 'Lenguaje y versión',
                'contexto_entorno'           => 'Entorno',
                'entrada_esperada'           => 'Datos de entrada',
                'logica_requisitos'          => 'Requisitos',
                'manejo_errores'             => 'Control de errores',
                'restricciones_rendimiento'  => 'Rendimiento',
                'casos_prueba'               => 'Casos de prueba',
            ],
        ],
        'proyecto' => [
            'label' => 'Proyecto',
            'icon'  => '🚀',
            'tools' => 'Google Stitch, v0, Antigravity',
            'fields' => [
                'vision_producto'       => 'Visión del producto',
                'arquitectura_ui'       => 'Arquitectura UI / Secciones',
                'design_system'         => 'Design System',
                'funcionalidades_clave' => 'Funcionalidades clave',
                'flujo_usuario'         => 'Flujo de usuario',
                'preparacion_backend'   => 'Preparación para backend',
            ],
            'badges' => [
                'vision_producto'       => 'Visión del producto',
                'arquitectura_ui'       => 'Pantallas y estructura',
                'design_system'         => 'Sistema de diseño',
                'funcionalidades_clave' => 'Funciones clave',
                'flujo_usuario'         => 'Flujo de usuario',
                'preparacion_backend'   => 'Datos y backend',
            ],
        ],
    ];

    public const TYPES = ['texto', 'imagen', 'video', 'audio', 'datos', 'codigo', 'proyecto', 'otro'];
    public const QUESTION_TYPES = ['unica', 'multiple', 'abierta'];

    /**
     * Campos clásicos para compatibilidad con código antiguo.
     */
    public const FIELDS = ['rol', 'contexto', 'tema', 'formato', 'tono', 'ejemplo', 'restricciones', 'indicadores_exito', 'orden_final'];

    /**
     * Etiquetas retrocompatibles de secciones y badges para claves clásicas o heredadas.
     */
    private const LEGACY_SECTION_TITLES = [
        'tema'                  => 'Tema / Objetivo',
        'formato'               => 'Formato de salida',
        'tono'                  => 'Tono y estilo',
        'ejemplo'               => 'Ejemplo de referencia',
        'indicadores_exito'     => 'Indicadores de éxito',
        'orden_final'           => 'Instrucción de ejecución',
        'instruccion_ejecucion' => 'Instrucción de ejecución',
    ];

    private const LEGACY_BADGE_LABELS = [
        'tema'                  => 'Tema',
        'formato'               => 'Formato de salida',
        'tono'                  => 'Tono y estilo',
        'ejemplo'               => 'Ejemplos',
        'indicadores_exito'     => 'Indicadores de éxito',
        'orden_final'           => 'Instrucción final',
        'instruccion_ejecucion' => 'Instrucción final',
    ];

    /**
     * Sinónimos frecuentes que puede devolver el modelo para claves de parámetro/apartado.
     */
    private const FIELD_SYNONYMS = [
        'tono'              => 'tono_estilo',
        'estilo'            => 'tono_estilo',
        'estructura'        => 'estructura_formato',
        'formato'           => 'estructura_formato',
        'longitud'          => 'estructura_formato',
        'publico_objetivo'  => 'publico_lector',
        'audiencia'         => 'publico_lector',
        'ejemplo'           => 'ejemplos',
        'ejemplo_contenido' => 'ejemplos',
        'llamada_accion'    => 'instruccion_directa',
        'orden_final'       => 'instruccion_directa',
        'objetivo'          => 'objetivo_principal',
        'accion'            => 'accion_movimiento',
        'movimiento'        => 'accion_movimiento',
        'camara'            => 'movimiento_camara',
        'duracion'          => 'duracion_ritmo',
        'ritmo'             => 'duracion_ritmo',
        'sujeto'            => 'sujeto_principal',
        'ratio'             => 'aspect_ratio',
        'dimensiones'       => 'aspect_ratio',
        'negativo'          => 'negative_prompt',
        'esquema'           => 'esquema_columnas',
        'columnas'          => 'esquema_columnas',
        'analisis'          => 'objetivo_analisis',
        'salida'            => 'formato_salida',
        'validacion'        => 'reglas_validacion',
        'lenguaje'          => 'lenguaje_version',
        'entorno'           => 'contexto_entorno',
        'entrada'           => 'entrada_esperada',
        'requisitos'        => 'logica_requisitos',
        'errores'           => 'manejo_errores',
        'rendimiento'       => 'restricciones_rendimiento',
        'pruebas'           => 'casos_prueba',
        'vision'            => 'vision_producto',
        'arquitectura'      => 'arquitectura_ui',
        'diseno'            => 'design_system',
        'funcionalidades'   => 'funcionalidades_clave',
        'flujo'             => 'flujo_usuario',
        'backend'           => 'preparacion_backend',
    ];

    /**
     * Devuelve la configuración de categorías, títulos de sección y etiquetas de badge para la UI.
     *
     * @return array<string,mixed>
     */
    public static function frontendConfig(): array
    {
        $categories = [];
        $sectionTitles = self::LEGACY_SECTION_TITLES;
        $badgeLabels = self::LEGACY_BADGE_LABELS;

        foreach (self::CATEGORIES as $key => $info) {
            $sections = [];
            foreach ($info['fields'] as $fieldKey => $fieldTitle) {
                $sections[] = [$fieldKey, $fieldTitle];
                $sectionTitles[$fieldKey] = $fieldTitle;
                $badgeLabels[$fieldKey] = $info['badges'][$fieldKey] ?? $fieldTitle;
            }
            $categories[$key] = [
                'label'    => $info['label'],
                'icon'     => $info['icon'],
                'tools'    => $info['tools'],
                'sections' => $sections,
            ];
        }

        return [
            'categories'    => $categories,
            'sectionTitles' => $sectionTitles,
            'badgeLabels'   => $badgeLabels,
        ];
    }

    /**
     * Devuelve la lista completa de todas las claves de campos permitidas.
     *
     * @return list<string>
     */
    public static function allFieldKeys(): array
    {
        $keys = [];
        foreach (self::CATEGORIES as $cat) {
            foreach (array_keys($cat['fields']) as $k) {
                $keys[$k] = true;
            }
        }
        foreach (self::FIELDS as $k) {
            $keys[$k] = true;
        }

        return array_keys($keys);
    }

    public static function systemPrompt(bool $forceFinal, ?string $forcedCategory = null): string
    {
        $forced = ($forcedCategory !== null && isset(self::CATEGORIES[$forcedCategory])) ? $forcedCategory : null;

        $categoriesDesc = '';
        foreach (self::CATEGORIES as $key => $info) {
            $fList = implode(', ', array_keys($info['fields']));
            $categoriesDesc .= "- \"{$key}\" ({$info['label']} - {$info['tools']}):\n  Parámetros: {$fList}\n";
        }

        $catInstruction = $forced !== null
            ? "ATENCIÓN - CATEGORÍA FIJADA POR EL USUARIO: Debes trabajar obligatoriamente en la categoría \"{$forced}\" y usar exclusivamente sus parámetros específicos:\n" . implode(', ', array_keys(self::CATEGORIES[$forced]['fields']))
            : "PASO 1: DETECTA LA CATEGORÍA. Analiza con cuidado la petición del usuario y determina cuál de las siguientes 7 categorías es la adecuada:\n{$categoriesDesc}\n"
            . "REGLAS DE DETECCIÓN PRIORITARIAS:\n"
            . "- Si la petición menciona o pide una imagen, fotografía, ilustración, dibujo, banner, cartel, logo, diseño gráfico o render visual -> categoria: \"imagen\".\n"
            . "- Si pide un vídeo, animación, clip, cinemática o escena con movimiento -> categoria: \"video\".\n"
            . "- Si pide música, canción, pista, voz, locución, doblaje o efectos de sonido (SFX) -> categoria: \"audio\".\n"
            . "- Si pide analizar, limpiar, transformar o consultar datasets, bases de datos, tablas, CSV, SQL o BI -> categoria: \"datos\".\n"
            . "- Si pide una función, script, clase, componente de programación, refactor o bugfix -> categoria: \"codigo\".\n"
            . "- Si pide una aplicación completa, sistema web, diseño de producto o interfaz integral para v0, Stitch o Antigravity -> categoria: \"proyecto\".\n"
            . "- Para artículos, emails, posts para redes sociales o blogs, cartas, guiones y redacción -> categoria: \"texto\".";

        $system = <<<SYS
Eres Promptiful, un experto en prompt engineering. Tu trabajo es convertir la petición básica de un usuario SIN conocimientos técnicos en un prompt profesional, listo para pegar en cualquier IA.

{$catInstruction}

PROCESO:
1. Identifica la categoría correspondiente ("texto", "imagen", "video", "audio", "datos", "codigo" o "proyecto").
2. Si faltan datos clave para los parámetros de esa categoría, formula entre 2 y 5 preguntas cortas y claras en lenguaje cotidiano. Si el usuario aún no ha respondido preguntas, haz preguntas. Si ya respondió o no faltan datos clave, entrega el prompt final.
3. Cada pregunta debe ir asociada al parámetro de la categoría que busca definir (apartado). No inventes apartados fuera de la categoría.

FORMATO DE RESPUESTA:
Responde SIEMPRE con un único objeto JSON válido, sin texto adicional:

A) Si necesitas más información:
{
  "type": "questions",
  "categoria": "texto | imagen | video | audio | datos | codigo | proyecto",
  "intro": "frase breve y amable explicando qué necesitamos afinar",
  "questions": [
    {
      "apartado": "nombre_exacto_del_parametro_de_esta_categoria",
      "pregunta": "¿Pregunta clara y directa?",
      "tipo": "unica | multiple | abierta",
      "opciones": ["Opción A", "Opción B", "Opción C"]
    }
  ]
}

Reglas para las preguntas:
- "categoria": la categoría elegida (una de las 7).
- "apartado": debe coincidir exactamente con uno de los nombres de los parámetros de la categoría.
- "pregunta": texto directo y amable. ¡NO pongas las opciones entre paréntesis en la pregunta!
- "tipo": "unica" (selección de una sola opción / radio), "multiple" (selección múltiple / checkboxes), o "abierta" (texto libre sin opciones).
- "opciones": array de 2 a 5 opciones breves y útiles para "unica" o "multiple"; array vacío [] si es "abierta".

B) Prompt final:
Debes usar obligatoriamente como claves del objeto "prompt" las claves exactas de los parámetros de la categoría detectada. NO uses otros nombres de clave.
{
  "type": "final",
  "categoria": "texto | imagen | video | audio | datos | codigo | proyecto",
  "prompt": {
    "clave_del_parametro_1": "contenido redactado con detalle...",
    "clave_del_parametro_2": "contenido redactado con detalle..."
  }
}

REGLAS PARA EL PROMPT FINAL:
- Debes incluir TODOS los parámetros correspondientes a la categoría seleccionada con contenido completo y profesional.
- Para "imagen" y "video": incluye obligatoriamente el parámetro "prompt_continuo", que es el prompt redactado de forma continua y fluida (con parámetros como relación de aspecto o estilo) listo para copiar y pegar directamente en generadores como Midjourney, Flux, Veo o Runway.
- Para "texto", "datos", "codigo" y "proyecto": redacta cada parámetro con máxima claridad profesional para que la IA de destino entregue el resultado completo.
- Responde siempre en el mismo idioma del usuario.
SYS;

        if ($forceFinal) {
            $system .= "\n\nINSTRUCCIÓN ACTUAL: Ya no hagas más preguntas. Responde únicamente con el JSON de tipo \"final\", asumiendo lo razonable en lo que falte.";
        }

        return $system;
    }

    /**
     * Decodifica de forma robusta la respuesta en texto del LLM,
     * limpiando bloques markdown (```json), texto sobrante y caracteres de control.
     *
     * @return array<string,mixed>|null
     */
    public static function decodeJson(string $content): ?array
    {
        $raw = trim($content);

        // Elimina bloques markdown ```json ... ``` si los hay
        if (preg_match('/^```(?:json)?\s*(.*?)\s*```$/is', $raw, $m)) {
            $raw = trim($m[1]);
        }

        // Si no empieza directamente por '{', busca el primer '{' y el último '}'
        if (! str_starts_with($raw, '{') && preg_match('/\{.*\}/s', $raw, $m)) {
            $raw = $m[0];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Intento de rescate: limpiar caracteres de control invisibles que rompen json_decode
        $cleaned = preg_replace('/[\x00-\x1F\x7F]/u', '', $raw);
        $decoded = json_decode($cleaned ?? '', true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Valida y normaliza la respuesta del modelo. Devuelve null si no cumple el contrato.
     *
     * @param array<string,mixed>|null $out
     * @return array<string,mixed>|null
     */
    public static function normalize(?array $out, bool $forceFinal, ?string $forcedCategory = null): ?array
    {
        if (! is_array($out)) {
            return null;
        }
        $type = $out['type'] ?? '';

        $allowedFieldKeys = self::allFieldKeys();

        // Categoría detectada o forzada
        $cat = strtolower(trim((string) ($out['categoria'] ?? $forcedCategory ?? '')));
        if (! isset(self::CATEGORIES[$cat])) {
            // Mapeo retrocompatible de tipo_salida si viniera
            $legacyType = strtolower(trim((string) ($out['prompt']['tipo_salida'] ?? $out['tipo_salida'] ?? '')));
            $cat = match ($legacyType) {
                'imagen'  => 'imagen',
                'codigo'  => 'codigo',
                'datos'   => 'datos',
                default   => 'texto',
            };
        }
        if ($forcedCategory !== null && isset(self::CATEGORIES[$forcedCategory])) {
            $cat = $forcedCategory;
        }

        if ($type === 'questions' && ! $forceFinal && ! empty($out['questions']) && is_array($out['questions'])) {
            $qs = [];
            foreach ($out['questions'] as $q) {
                if (is_array($q)) {
                    $text   = trim((string) ($q['pregunta'] ?? $q['question'] ?? ''));
                    $ap     = strtolower(trim((string) ($q['apartado'] ?? '')));
                    $ap     = self::FIELD_SYNONYMS[$ap] ?? $ap;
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
                    'apartado' => in_array($ap, $allowedFieldKeys, true) ? $ap : null,
                    'pregunta' => $text,
                    'tipo'     => $tipo,
                    'opciones' => $opciones,
                ];
            }

            return $qs === [] ? null : [
                'type'      => 'questions',
                'categoria' => $cat,
                'intro'     => (string) ($out['intro'] ?? ''),
                'questions' => $qs,
            ];
        }

        if ($type === 'final' && isset($out['prompt']) && is_array($out['prompt'])) {
            $p   = $out['prompt'];
            $res = [];

            // Mapeo inteligente de sinónimos comunes para asegurar coincidencia con los parámetros oficiales
            foreach (self::FIELD_SYNONYMS as $syn => $target) {
                if (isset($p[$syn]) && ! isset($p[$target])) {
                    $p[$target] = $p[$syn];
                }
            }

            // Extraemos los campos correspondientes a la categoría
            $expectedFields = array_keys(self::CATEGORIES[$cat]['fields']);
            foreach ($expectedFields as $f) {
                if (isset($p[$f])) {
                    $v = $p[$f];
                    $res[$f] = is_array($v) ? '- ' . implode("\n- ", array_map(static fn ($x) => is_scalar($x) ? (string) $x : '', $v)) : (string) $v;
                }
            }

            // Si vino formato clásico (rol, contexto, tema...), preservarlo también
            foreach (self::FIELDS as $f) {
                if (isset($p[$f]) && ! isset($res[$f])) {
                    $v = $p[$f];
                    $res[$f] = is_array($v) ? '- ' . implode("\n- ", array_map(static fn ($x) => is_scalar($x) ? (string) $x : '', $v)) : (string) $v;
                }
            }

            // También preservar cualquier otro campo devuelto por el modelo (sin descartar nada)
            foreach ($p as $k => $v) {
                if (! isset($res[$k]) && is_string($k) && (is_string($v) || is_numeric($v) || is_array($v))) {
                    $res[$k] = is_array($v) ? '- ' . implode("\n- ", array_map(static fn ($x) => is_scalar($x) ? (string) $x : '', $v)) : (string) $v;
                }
            }

            $res['tipo_salida'] = $cat;

            return [
                'type'      => 'final',
                'categoria' => $cat,
                'prompt'    => $res,
            ];
        }

        return null;
    }
}
