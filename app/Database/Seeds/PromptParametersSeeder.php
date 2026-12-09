<?php

namespace App\Database\Seeds;

use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use App\Models\PromptParameterModel;
use CodeIgniter\Database\Seeder;

class PromptParametersSeeder extends Seeder
{
    public function run(): void
    {
        $catModel = new PromptCategoryModel();
        $modModel = new PromptCategoryModalityModel();
        $paramModel = new PromptParameterModel();

        $categories = [];
        foreach ($catModel->findAll() as $c) {
            $categories[$c['code']] = (int) $c['id'];
        }

        $modalities = [];
        foreach ($modModel->findAll() as $m) {
            $modalities[(int) $m['category_id'] . ':' . $m['code']] = (int) $m['id'];
        }

        $upsert = static function (array $row) use ($paramModel): void {
            $q = $paramModel
                ->where('category_id', $row['category_id'])
                ->where('code', $row['code']);

            if ($row['modality_id'] === null) {
                $q->where('modality_id IS NULL', null, false);
            } else {
                $q->where('modality_id', $row['modality_id']);
            }

            $existing = $q->first();
            if ($existing) {
                $paramModel->update($existing['id'], $row);
            } else {
                $paramModel->insert($row);
            }
        };

        $make = static function (
            int $catId,
            ?int $modId,
            int $order,
            string $code,
            string $name,
            string $priority,
            string $description,
            string $captureMode = 'user',
            string $inputType = 'text',
            ?string $legacyKey = null,
            ?array $conditionConfig = null
        ): array {
            return [
                'category_id'        => $catId,
                'modality_id'        => $modId,
                'code'               => $code,
                'name'               => $name,
                'description'        => $description,
                'priority'           => $priority,
                'capture_mode'       => $captureMode,
                'input_type'         => $inputType,
                'prompt_section_key' => $code,
                'legacy_key'         => $legacyKey,
                'display_order'      => $order,
                'ui_config'          => null,
                'condition_config'   => $conditionConfig,
                'is_active'          => 1,
            ];
        };

        // 1. TEXTO (8 parámetros oficiales)
        if (isset($categories['text'])) {
            $cid = $categories['text'];
            $rows = [
                $make($cid, null, 1, 'role', 'Rol', 'required', 'El papel o especialidad que debe adoptar la IA. Orienta el vocabulario, el conocimiento y el punto de vista de la respuesta.', 'mixed', 'text', 'rol'),
                $make($cid, null, 2, 'context', 'Contexto', 'required', 'La situación del encargo, quién lo solicita, para qué se necesita y quién va a leer o utilizar el resultado.', 'user', 'textarea', 'contexto'),
                $make($cid, null, 3, 'topic', 'Tema', 'required', 'La tarea concreta que debe realizar la IA, expresada mediante un verbo de acción y un objeto definido.', 'user', 'textarea', 'objetivo_principal'),
                $make($cid, null, 4, 'format', 'Formato', 'optional', 'La forma de la respuesta: extensión, estructura, secciones y presentación.', 'mixed', 'text', 'estructura_formato'),
                $make($cid, null, 5, 'tone', 'Tono', 'optional', 'La voz y actitud con las que debe expresarse la IA.', 'mixed', 'text', 'tono_estilo'),
                $make($cid, null, 6, 'example', 'Ejemplo', 'optional', 'Muestra o referencia del resultado esperado para orientar el estilo, la estructura o el contenido.', 'user', 'textarea', 'ejemplos'),
                $make($cid, null, 7, 'restrictions', 'Restricciones', 'optional', 'Límites y condiciones que la IA debe respetar o elementos que debe evitar.', 'mixed', 'textarea', 'restricciones'),
                $make($cid, null, 8, 'success_indicators', 'Indicadores de éxito', 'optional', 'Criterios comprobables que permiten determinar si la respuesta cumple el objetivo.', 'mixed', 'textarea', 'indicadores_exito'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 2. IMAGEN (8 parámetros oficiales)
        if (isset($categories['image'])) {
            $cid = $categories['image'];
            $rows = [
                $make($cid, null, 1, 'subject', 'Sujeto', 'required', 'Qué o quién protagoniza la imagen, con las características y detalles necesarios para identificarlo.', 'user', 'textarea', 'sujeto_principal'),
                $make($cid, null, 2, 'action', 'Acción', 'optional', 'Qué está haciendo el sujeto o qué ocurre en la escena.', 'user', 'text', null),
                $make($cid, null, 3, 'environment', 'Entorno', 'required', 'Dónde y cuándo sucede la escena, incluyendo el espacio y las condiciones ambientales.', 'user', 'textarea', null),
                $make($cid, null, 4, 'style', 'Estilo', 'required', 'El lenguaje visual de la imagen: fotografía realista, documental, ilustración, acuarela, 3D, cómic, etc.', 'mixed', 'text', 'estilo_artistico'),
                $make($cid, null, 5, 'composition', 'Composición', 'optional', 'Encuadre, planos, ángulos, perspectiva, posición de los elementos y distribución del espacio.', 'mixed', 'text', 'composicion_encuadre'),
                $make($cid, null, 6, 'lighting', 'Iluminación', 'optional', 'Tipo de luz, procedencia, dirección, intensidad y sombras.', 'mixed', 'text', 'iluminacion'),
                $make($cid, null, 7, 'color_atmosphere', 'Color y atmósfera', 'optional', 'Paleta cromática y emoción que transmite la imagen.', 'mixed', 'text', 'paleta_color'),
                $make($cid, null, 8, 'format_restrictions', 'Formato y restricciones', 'optional', 'Relación de aspecto, formato, resolución y elementos que no deben aparecer.', 'mixed', 'textarea', 'aspect_ratio'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 3. VÍDEO (5 parámetros oficiales)
        if (isset($categories['video'])) {
            $cid = $categories['video'];
            $rows = [
                $make($cid, null, 1, 'base_image', 'Imagen base', 'required', 'Describe lo que se ve en el plano: sujeto, acción principal, entorno, estilo visual, composición, iluminación y color.', 'user', 'textarea', 'escena_inicial'),
                $make($cid, null, 2, 'camera_movement', 'Movimiento de cámara', 'optional', 'Describe cómo se mueve la cámara durante la escena: fija, travelling, panorámica, zoom, cámara en mano o giro.', 'mixed', 'text', 'movimiento_camara'),
                $make($cid, null, 3, 'action_over_time', 'Acción en el tiempo', 'required', 'Describe qué ocurre al principio, durante y al final del plano, estableciendo una secuencia temporal coherente.', 'user', 'textarea', 'accion_movimiento'),
                $make($cid, null, 4, 'rhythm_duration', 'Ritmo y duración', 'optional', 'Define la duración del vídeo, velocidad de los acontecimientos y ritmo visual.', 'mixed', 'text', 'duracion_ritmo'),
                $make($cid, null, 5, 'sound', 'Sonido', 'optional', 'Define sonidos ambientales, efectos, música, diálogos, voz en off o ausencia de sonido.', 'mixed', 'textarea', null),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 4. AUDIO/MÚSICA (3 modalidades)
        if (isset($categories['audio_music'])) {
            $cid = $categories['audio_music'];

            // Modalidad A: Música (12 parámetros)
            if (isset($modalities[$cid . ':music'])) {
                $mid = $modalities[$cid . ':music'];
                $rows = [
                    $make($cid, $mid, 1, 'musical_objective', 'Objetivo y concepto musical', 'required', 'Para qué se necesita la composición y qué idea o mensaje debe transmitir.', 'user', 'textarea', null),
                    $make($cid, $mid, 2, 'genre_style', 'Género y estilo', 'required', 'Género, subgénero y características musicales deseadas.', 'user', 'text', 'genero_emocion'),
                    $make($cid, $mid, 3, 'composition_type', 'Tipo de composición', 'required', 'Canción con voz, instrumental o composición híbrida.', 'user', 'select', 'tipo_audio'),
                    $make($cid, $mid, 4, 'lyrics_theme', 'Letra y temática', 'conditional', 'Letra, mensaje, historia o temática cuando la composición incluya voz o contenido lírico.', 'user', 'textarea', null, ['field' => 'composition_type', 'in' => ['vocal', 'hybrid']]),
                    $make($cid, $mid, 5, 'language', 'Idioma', 'conditional', 'Idioma de la letra o interpretación vocal cuando proceda.', 'user', 'text', null, ['field' => 'composition_type', 'in' => ['vocal', 'hybrid']]),
                    $make($cid, $mid, 6, 'emotion_atmosphere', 'Emoción y ambiente', 'optional', 'Sensación o estado emocional que debe transmitir la música.', 'mixed', 'text', 'genero_emocion'),
                    $make($cid, $mid, 7, 'instrumentation', 'Instrumentación', 'optional', 'Instrumentos principales, secundarios y elementos electrónicos.', 'mixed', 'text', 'instrumentacion_timbre'),
                    $make($cid, $mid, 8, 'tempo_structure', 'Tempo y estructura', 'optional', 'BPM, ritmo y estructura musical: introducción, versos, estribillo, puente y cierre.', 'mixed', 'text', 'tempo_velocidad'),
                    $make($cid, $mid, 9, 'voice_performance', 'Voz e interpretación', 'conditional', 'Tipo de voz, registro y forma de interpretar cuando exista componente vocal.', 'user', 'text', 'instrumentacion_timbre', ['field' => 'composition_type', 'in' => ['vocal', 'hybrid']]),
                    $make($cid, $mid, 10, 'sound_production', 'Producción sonora', 'optional', 'Mezcla, efectos, ambiente y acabado musical.', 'mixed', 'text', null),
                    $make($cid, $mid, 11, 'duration', 'Duración', 'optional', 'Duración aproximada de la composición.', 'user', 'text', null),
                    $make($cid, $mid, 12, 'restrictions', 'Restricciones', 'optional', 'Elementos musicales, letras o características que deben evitarse.', 'mixed', 'textarea', null),
                ];
                foreach ($rows as $r) {
                    $upsert($r);
                }
            }

            // Modalidad B: Voz (10 parámetros)
            if (isset($modalities[$cid . ':voice'])) {
                $mid = $modalities[$cid . ':voice'];
                $rows = [
                    $make($cid, $mid, 1, 'voice_objective_type', 'Objetivo y tipo de voz', 'required', 'Finalidad de la locución y tipo de contenido: narración, publicidad, diálogo, audiolibro o doblaje.', 'user', 'select', 'tipo_audio'),
                    $make($cid, $mid, 2, 'script', 'Texto o guion', 'required', 'Texto que debe pronunciarse o contenido que debe convertirse en guion.', 'user', 'textarea', null),
                    $make($cid, $mid, 3, 'language', 'Idioma', 'required', 'Idioma de la interpretación.', 'user', 'text', null),
                    $make($cid, $mid, 4, 'vocal_profile', 'Perfil vocal', 'required', 'Características de voz, registro, edad aparente y personalidad vocal.', 'user', 'text', 'instrumentacion_timbre'),
                    $make($cid, $mid, 5, 'interpretation_emotion', 'Interpretación y emoción', 'optional', 'Actitud, intención y emoción de la interpretación.', 'mixed', 'text', 'genero_emocion'),
                    $make($cid, $mid, 6, 'accent_pronunciation', 'Acento y pronunciación', 'optional', 'Acento, pronunciaciones específicas y nombres propios.', 'user', 'text', null),
                    $make($cid, $mid, 7, 'speed_pauses', 'Velocidad, pausas y entonación', 'optional', 'Ritmo, silencios, énfasis y variaciones expresivas.', 'mixed', 'text', 'tempo_velocidad'),
                    $make($cid, $mid, 8, 'speakers', 'Número de interlocutores', 'conditional', 'Número de voces necesarias para diálogos o conversaciones.', 'user', 'number', null, ['field' => 'voice_objective_type', 'in' => ['dialogue', 'conversation']]),
                    $make($cid, $mid, 9, 'acoustic_effects', 'Efectos y ambiente acústico', 'optional', 'Reverberación, filtros, entorno y distancia del sonido.', 'mixed', 'text', null),
                    $make($cid, $mid, 10, 'output_format', 'Formato de entrega', 'optional', 'Formato de audio deseado, como MP3 o WAV, cuando sea configurable.', 'mixed', 'select', null),
                ];
                foreach ($rows as $r) {
                    $upsert($r);
                }
            }

            // Modalidad C: Efectos de sonido (8 parámetros)
            if (isset($modalities[$cid . ':sound_effects'])) {
                $mid = $modalities[$cid . ':sound_effects'];
                $rows = [
                    $make($cid, $mid, 1, 'sound_description', 'Sonido que se desea generar', 'required', 'Descripción del efecto sonoro solicitado.', 'user', 'textarea', null),
                    $make($cid, $mid, 2, 'context_purpose', 'Contexto y finalidad', 'required', 'Situación en la que se utilizará el sonido y finalidad que tendrá.', 'user', 'textarea', null),
                    $make($cid, $mid, 3, 'sound_type', 'Tipo de sonido', 'required', 'Efecto único, transición, sonido ambiental o bucle.', 'user', 'select', 'tipo_audio'),
                    $make($cid, $mid, 4, 'sound_characteristics', 'Características sonoras', 'optional', 'Textura, frecuencia, intensidad y personalidad del sonido.', 'mixed', 'text', null),
                    $make($cid, $mid, 5, 'duration', 'Duración', 'optional', 'Duración aproximada del efecto.', 'user', 'text', null),
                    $make($cid, $mid, 6, 'rhythm_intensity', 'Ritmo e intensidad', 'optional', 'Evolución, repetición y cambios de intensidad.', 'mixed', 'text', 'tempo_velocidad'),
                    $make($cid, $mid, 7, 'acoustic_perspective', 'Perspectiva y ambiente acústico', 'optional', 'Distancia, perspectiva, reverberación y entorno.', 'mixed', 'text', null),
                    $make($cid, $mid, 8, 'restrictions', 'Restricciones', 'optional', 'Sonidos o características que deben evitarse.', 'mixed', 'textarea', null),
                ];
                foreach ($rows as $r) {
                    $upsert($r);
                }
            }
        }

        // 5. DATOS/SQL (11 parámetros oficiales)
        if (isset($categories['data_sql'])) {
            $cid = $categories['data_sql'];
            $rows = [
                $make($cid, null, 1, 'task_type', 'Tipo de tarea', 'required', 'Tipo de operación: análisis de datos, generación SQL, optimización SQL o limpieza y transformación.', 'user', 'select', null),
                $make($cid, null, 2, 'analysis_objective', 'Objetivo del análisis o consulta', 'required', 'Resultado o problema que se pretende resolver.', 'user', 'textarea', 'objetivo_analisis'),
                $make($cid, null, 3, 'data_source', 'Fuente de datos', 'conditional', 'Archivo, tabla, base de datos, API o conjunto de datos que se utilizará.', 'user', 'text', 'contexto_dataset'),
                $make($cid, null, 4, 'data_context_schema', 'Contexto y esquema de datos', 'conditional', 'Estructura, tablas, columnas, tipos de datos y relaciones.', 'user', 'textarea', 'esquema_columnas'),
                $make($cid, null, 5, 'database_engine', 'Motor y dialecto', 'conditional', 'Motor de base de datos y variante SQL utilizada.', 'user', 'select', null, ['field' => 'task_type', 'in' => ['sql_generation', 'sql_optimization']]),
                $make($cid, null, 6, 'operations_transformations', 'Operaciones y transformaciones', 'conditional', 'Limpiezas, conversiones, normalización, agregaciones y transformaciones.', 'user', 'textarea', null),
                $make($cid, null, 7, 'filters_calculations', 'Filtros, cálculos y agrupaciones', 'conditional', 'Condiciones, métricas, fórmulas, fechas y agrupaciones.', 'user', 'textarea', null),
                $make($cid, null, 8, 'output_format', 'Formato de salida', 'required', 'Formato esperado: SQL, Python, CSV, JSON, tabla, gráficos o informe.', 'mixed', 'select', 'formato_salida'),
                $make($cid, null, 9, 'restrictions_permissions', 'Restricciones y permisos', 'required', 'Operaciones permitidas y prohibidas sobre los datos.', 'mixed', 'textarea', null),
                $make($cid, null, 10, 'validation_rules', 'Reglas de validación', 'optional', 'Comprobaciones de integridad, valores nulos, duplicados y coherencia.', 'mixed', 'textarea', 'reglas_validacion'),
                $make($cid, null, 11, 'performance_optimization', 'Rendimiento y optimización', 'optional', 'Volumen, eficiencia, índices y restricciones de rendimiento.', 'mixed', 'textarea', null),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 6. CÓDIGO (11 parámetros oficiales)
        if (isset($categories['code'])) {
            $cid = $categories['code'];
            $rows = [
                $make($cid, null, 1, 'task_type', 'Tipo de tarea', 'required', 'Crear código, corregir errores, refactorizar, optimizar, revisar, documentar, probar o migrar.', 'user', 'select', null),
                $make($cid, null, 2, 'objective_expected_result', 'Objetivo y resultado esperado', 'required', 'Qué debe conseguirse y cuál debe ser el comportamiento final del código.', 'user', 'textarea', null),
                $make($cid, null, 3, 'project_context', 'Contexto del proyecto', 'conditional', 'Estructura del proyecto, entorno, arquitectura y dependencias existentes.', 'user', 'textarea', 'contexto_entorno'),
                $make($cid, null, 4, 'language_technologies', 'Lenguaje y tecnologías', 'conditional', 'Lenguaje, versión, framework y herramientas utilizadas.', 'mixed', 'text', 'lenguaje_version'),
                $make($cid, null, 5, 'existing_code_inputs', 'Código existente y entradas', 'conditional', 'Fragmentos de código, archivos, datos de entrada o mensajes de error.', 'user', 'textarea', 'entrada_esperada'),
                $make($cid, null, 6, 'functional_requirements', 'Lógica y requisitos funcionales', 'required', 'Reglas de negocio, lógica, entradas, salidas y comportamiento esperado.', 'user', 'textarea', 'logica_requisitos'),
                $make($cid, null, 7, 'change_scope', 'Alcance de los cambios', 'required', 'Archivos, funciones o módulos que pueden modificarse y profundidad de la intervención.', 'mixed', 'textarea', null),
                $make($cid, null, 8, 'technical_security_restrictions', 'Restricciones técnicas y de seguridad', 'optional', 'Dependencias permitidas, compatibilidad, seguridad y rendimiento.', 'mixed', 'textarea', 'restricciones_rendimiento'),
                $make($cid, null, 9, 'error_handling_edge_cases', 'Manejo de errores y casos límite', 'optional', 'Validaciones, excepciones y situaciones especiales.', 'mixed', 'textarea', 'manejo_errores'),
                $make($cid, null, 10, 'tests_acceptance', 'Pruebas y criterios de aceptación', 'required', 'Pruebas necesarias y condiciones para considerar terminada la tarea.', 'mixed', 'textarea', 'casos_prueba'),
                $make($cid, null, 11, 'delivery_format', 'Formato de entrega', 'required', 'Fragmento de código, archivos completos, diff, explicación o implementación.', 'mixed', 'select', null),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 7. PROYECTO/APP (16 parámetros oficiales)
        if (isset($categories['project_app'])) {
            $cid = $categories['project_app'];
            $rows = [
                $make($cid, null, 1, 'project_type', 'Tipo de proyecto', 'required', 'Tipo de producto: landing, página web, SaaS, aplicación web, dashboard, prototipo, aplicación móvil o mejora existente.', 'user', 'select', null),
                $make($cid, null, 2, 'product_vision', 'Visión y objetivo del producto', 'required', 'Qué se quiere construir, para qué sirve y qué resultado pretende conseguir.', 'user', 'textarea', 'vision_producto'),
                $make($cid, null, 3, 'problem_audience', 'Problema y público objetivo', 'required', 'Necesidad que resuelve el producto y usuarios a los que se dirige.', 'user', 'textarea', null),
                $make($cid, null, 4, 'target_platform', 'Plataforma de destino', 'required', 'Web, móvil, escritorio o multiplataforma.', 'user', 'select', null),
                $make($cid, null, 5, 'main_features', 'Funcionalidades principales', 'required', 'Operaciones y capacidades que debe ofrecer el proyecto.', 'user', 'textarea', 'funcionalidades_clave'),
                $make($cid, null, 6, 'user_flow', 'Flujo de usuario', 'required', 'Cómo se relacionan los usuarios con la aplicación y completan sus tareas.', 'user', 'textarea', 'flujo_usuario'),
                $make($cid, null, 7, 'pages_navigation', 'Páginas y estructura de navegación', 'conditional', 'Pantallas, secciones, menús y relaciones entre páginas.', 'mixed', 'textarea', 'arquitectura_ui'),
                $make($cid, null, 8, 'visual_style', 'Estilo visual y referencias', 'optional', 'Apariencia, colores, tipografía, referencias y lenguaje visual.', 'mixed', 'textarea', 'design_system'),
                $make($cid, null, 9, 'technology_stack', 'Stack tecnológico', 'optional', 'Lenguajes, frameworks y tecnologías. Puede ser propuesto por el backend.', 'mixed', 'text', null),
                $make($cid, null, 10, 'architecture_components', 'Arquitectura y componentes', 'required', 'Organización técnica, módulos, componentes y estructura visual del proyecto.', 'mixed', 'textarea', 'arquitectura_ui'),
                $make($cid, null, 11, 'data_apis_integrations', 'Datos, APIs e integraciones', 'conditional', 'Bases de datos, servicios externos, APIs y comunicación con otros sistemas.', 'mixed', 'textarea', 'preparacion_backend'),
                $make($cid, null, 12, 'authentication_permissions', 'Autenticación y permisos', 'conditional', 'Registro, acceso, roles y niveles de autorización.', 'mixed', 'textarea', null),
                $make($cid, null, 13, 'states_interactions', 'Estados e interacciones', 'required', 'Cargas, errores, confirmaciones, formularios, navegación y acciones de usuario.', 'mixed', 'textarea', null),
                $make($cid, null, 14, 'technical_security_restrictions', 'Restricciones técnicas y seguridad', 'optional', 'Compatibilidad, rendimiento, seguridad y límites técnicos.', 'mixed', 'textarea', null),
                $make($cid, null, 15, 'acceptance_criteria', 'Criterios de aceptación', 'required', 'Condiciones funcionales y visuales para considerar terminada la aplicación.', 'mixed', 'textarea', null),
                $make($cid, null, 16, 'deployment_environment', 'Despliegue y entorno', 'optional', 'Hosting, infraestructura, dominio y entorno de publicación.', 'mixed', 'text', null),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }
    }
}
