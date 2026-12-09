<?php

namespace App\Database\Seeds;

use App\Models\PromptCategoryModalityModel;
use App\Models\PromptCategoryModel;
use App\Models\PromptCategoryRuleModel;
use CodeIgniter\Database\Seeder;

class PromptCategoryRulesSeeder extends Seeder
{
    public function run(): void
    {
        $catModel  = new PromptCategoryModel();
        $modModel  = new PromptCategoryModalityModel();
        $ruleModel = new PromptCategoryRuleModel();

        $categories = [];
        foreach ($catModel->findAll() as $c) {
            $categories[$c['code']] = (int) $c['id'];
        }

        $modalities = [];
        foreach ($modModel->findAll() as $m) {
            $modalities[(int) $m['category_id'] . ':' . $m['code']] = (int) $m['id'];
        }

        $upsert = static function (array $row) use ($ruleModel): void {
            $q = $ruleModel
                ->where('category_id', $row['category_id'])
                ->where('code', $row['code']);

            if ($row['modality_id'] === null) {
                $q->where('modality_id IS NULL', null, false);
            } else {
                $q->where('modality_id', $row['modality_id']);
            }

            $existing = $q->first();
            if ($existing) {
                $ruleModel->update($existing['id'], $row);
            } else {
                $ruleModel->insert($row);
            }
        };

        $make = static function (
            int $catId,
            ?int $modId,
            int $order,
            string $code,
            string $title,
            string $description,
            string $ruleType = 'generation'
        ): array {
            return [
                'category_id'   => $catId,
                'modality_id'   => $modId,
                'code'          => $code,
                'title'         => $title,
                'description'   => $description,
                'rule_type'     => $ruleType,
                'display_order' => $order,
                'is_active'     => 1,
            ];
        };

        // 1. TEXTO (9 reglas)
        if (isset($categories['text'])) {
            $cid = $categories['text'];
            $rows = [
                $make($cid, null, 1, 'text_required_three', 'Tres parámetros obligatorios', 'Rol, Contexto y Tema son los tres parámetros obligatorios.', 'validation'),
                $make($cid, null, 2, 'text_single_main_task', 'Una tarea principal por prompt', 'Una tarea principal por prompt. Si el usuario necesita varias tareas, deben organizarse en pasos.', 'generation'),
                $make($cid, null, 3, 'text_action_verb_topic', 'Verbo de acción en el Tema', 'El Tema debe utilizar un verbo de acción concreto.', 'validation'),
                $make($cid, null, 4, 'text_context_non_obvious', 'Contexto con información nueva', 'El Contexto debe aportar información que la IA no conoce.', 'generation'),
                $make($cid, null, 5, 'text_examples_guidance', 'Ejemplos como guía', 'Los ejemplos deben orientar, no provocar una copia literal del contenido.', 'generation'),
                $make($cid, null, 6, 'text_concrete_restrictions', 'Restricciones concretas', 'Las restricciones deben expresar límites concretos.', 'validation'),
                $make($cid, null, 7, 'text_verifiable_indicators', 'Indicadores verificables', 'Los indicadores de éxito deben ser verificables.', 'validation'),
                $make($cid, null, 8, 'text_factual_sources', 'Fuentes en información factual', 'El backend debe solicitar fuentes o establecer condiciones de verificación cuando la tarea requiera información factual.', 'technical'),
                $make($cid, null, 9, 'text_no_invented_optional', 'Sin relleno inventado en opcionales', 'Los apartados opcionales que no se hayan cumplimentado no deben rellenarse con datos inventados.', 'validation'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 2. IMAGEN (9 reglas)
        if (isset($categories['image'])) {
            $cid = $categories['image'];
            $rows = [
                $make($cid, null, 1, 'image_concrete_subject', 'Sujeto con rasgos concretos', 'El sujeto debe describirse con rasgos concretos.', 'generation'),
                $make($cid, null, 2, 'image_action_when_helpful', 'Acción definitoria de escena', 'La acción debe incorporarse cuando ayude a definir la escena.', 'generation'),
                $make($cid, null, 3, 'image_environment_place_time', 'Ubicación y momento en el entorno', 'El entorno debe especificar ubicación y momento cuando sean relevantes.', 'generation'),
                $make($cid, null, 4, 'image_composition_camera', 'Detalles de composición', 'La composición puede incluir planos, ángulos, objetivos y profundidad de campo.', 'generation'),
                $make($cid, null, 5, 'image_lighting_source', 'Fuente y dirección de luz', 'La iluminación debe describir la fuente y dirección de la luz cuando resulte necesario.', 'generation'),
                $make($cid, null, 6, 'image_color_style_coherence', 'Coherencia entre color y estilo', 'Color y atmósfera deben ser coherentes con el estilo visual.', 'validation'),
                $make($cid, null, 7, 'image_negative_tool_adaptation', 'Adaptación de restricciones negativas', 'Las restricciones negativas deben adaptarse a la herramienta de destino. No todas las IAs interpretan los prompts negativos de la misma manera.', 'technical'),
                $make($cid, null, 8, 'image_edit_diff_elements', 'Distinción en edición de imagen', 'Cuando se trate de editar una imagen, deben distinguirse los elementos que se quieren modificar de los que deben conservarse.', 'conditional'),
                $make($cid, null, 9, 'image_technical_model_fit', 'Parámetros técnicos según modelo', 'Los parámetros técnicos específicos deben adaptarse al modelo seleccionado.', 'technical'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 3. VÍDEO (9 reglas)
        if (isset($categories['video'])) {
            $cid = $categories['video'];
            $rows = [
                $make($cid, null, 1, 'video_space_and_time', 'Contenido visual y evolución temporal', 'El prompt de vídeo debe describir tanto lo que aparece como lo que sucede durante el tiempo.', 'generation'),
                $make($cid, null, 2, 'video_base_image_anchor', 'Imagen base como punto de partida', 'La Imagen base establece el contenido visual de partida.', 'generation'),
                $make($cid, null, 3, 'video_sequential_action', 'Acción en el tiempo secuencial', 'La Acción en el tiempo debe describirse de forma secuencial: inicio, desarrollo y final.', 'generation'),
                $make($cid, null, 4, 'video_camera_action_coherence', 'Coherencia cámara-acción', 'El movimiento de cámara debe ser coherente con la acción.', 'validation'),
                $make($cid, null, 5, 'video_duration_tool_limits', 'Duración adaptada a la herramienta', 'La duración debe adaptarse a las posibilidades de la herramienta seleccionada.', 'technical'),
                $make($cid, null, 6, 'video_sound_pertinence', 'Sonido pertinente y compatible', 'El sonido solo se debe incluir cuando sea pertinente y compatible con el modelo.', 'conditional'),
                $make($cid, null, 7, 'video_image_to_video_motion', 'Prioridad al movimiento en imagen de entrada', 'Si se utiliza una imagen de entrada, se debe describir principalmente el movimiento que se desea aplicar.', 'conditional'),
                $make($cid, null, 8, 'video_multi_shot_continuity', 'Continuidad entre planos', 'La continuidad del personaje, vestuario y escenario debe preservarse cuando el proyecto requiera varios planos.', 'generation'),
                $make($cid, null, 9, 'video_no_contradictory_motion', 'Sin instrucciones contradictorias', 'No incluir instrucciones contradictorias de cámara o movimiento.', 'validation'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 4. AUDIO/MÚSICA (por modalidad)
        if (isset($categories['audio_music'])) {
            $cid = $categories['audio_music'];

            // Música (4 reglas)
            if (isset($modalities[$cid . ':music'])) {
                $mid = $modalities[$cid . ':music'];
                $rows = [
                    $make($cid, $mid, 1, 'music_instrumental_vs_vocal', 'Diferenciar instrumental y vocal', 'Diferenciar composiciones instrumentales y vocales.', 'conditional'),
                    $make($cid, $mid, 2, 'music_omit_lyrics_if_instrumental', 'Omitir letra e idioma sin voz', 'Si no hay letra, omitir los parámetros específicos de letra e idioma.', 'conditional'),
                    $make($cid, $mid, 3, 'music_tool_technical_fit', 'Adaptar parámetros técnicos', 'Adaptar los parámetros técnicos a la herramienta seleccionada.', 'technical'),
                    $make($cid, $mid, 4, 'music_no_assumed_structure_controls', 'No asumir controles universales', 'No asumir que todas las herramientas aceptan los mismos controles de estructura musical.', 'technical'),
                ];
                foreach ($rows as $r) {
                    $upsert($r);
                }
            }

            // Voz (4 reglas)
            if (isset($modalities[$cid . ':voice'])) {
                $mid = $modalities[$cid . ':voice'];
                $rows = [
                    $make($cid, $mid, 1, 'voice_script_required', 'Guion disponible antes de generar', 'El texto o guion debe estar disponible antes de generar la locución.', 'validation'),
                    $make($cid, $mid, 2, 'voice_tool_options_fit', 'Adaptación a opciones vocales', 'Los parámetros vocales deben adaptarse a las opciones de la herramienta.', 'technical'),
                    $make($cid, $mid, 3, 'voice_dialogue_speakers', 'Interlocutores definidos en diálogos', 'En diálogos deben definirse claramente los interlocutores.', 'conditional'),
                    $make($cid, $mid, 4, 'voice_cloning_authorization', 'Autorización en clonación de voces', 'No utilizar clonación de voces sin autorización y derechos suficientes.', 'safety'),
                ];
                foreach ($rows as $r) {
                    $upsert($r);
                }
            }

            // Efectos de sonido (4 reglas)
            if (isset($modalities[$cid . ':sound_effects'])) {
                $mid = $modalities[$cid . ':sound_effects'];
                $rows = [
                    $make($cid, $mid, 1, 'sfx_concrete_description', 'Descripción concreta del sonido', 'Describir el sonido de forma concreta.', 'generation'),
                    $make($cid, $mid, 2, 'sfx_point_ambient_loop', 'Diferenciar tipo de efecto', 'Diferenciar efectos puntuales de sonidos ambientales y bucles.', 'generation'),
                    $make($cid, $mid, 3, 'sfx_duration_evolution', 'Duración y evolución', 'Establecer duración y evolución cuando sean necesarias.', 'conditional'),
                    $make($cid, $mid, 4, 'sfx_tool_capabilities', 'Adaptación a capacidades del generador', 'Adaptar el resultado a las capacidades de generación de la herramienta.', 'technical'),
                ];
                foreach ($rows as $r) {
                    $upsert($r);
                }
            }
        }

        // 5. DATOS/SQL (9 reglas)
        if (isset($categories['data_sql'])) {
            $cid = $categories['data_sql'];
            $rows = [
                $make($cid, null, 1, 'data_differentiate_operations', 'Diferenciar tipos de operación', 'Diferenciar análisis, generación SQL, optimización SQL y transformación de datos.', 'generation'),
                $make($cid, null, 2, 'data_no_invented_schema', 'Prohibido inventar esquema', 'No inventar columnas, tablas ni relaciones que no hayan sido proporcionadas.', 'validation'),
                $make($cid, null, 3, 'data_unknown_schema_assumptions', 'Solicitar o explicitar supuestos de esquema', 'Cuando la estructura de datos sea desconocida, solicitarla o indicar claramente los supuestos.', 'conditional'),
                $make($cid, null, 4, 'data_respect_sql_dialect', 'Respetar dialecto SQL', 'Cuando se genere SQL, respetar el dialecto del motor seleccionado.', 'technical'),
                $make($cid, null, 5, 'data_default_read_only', 'Solo lectura por defecto', 'Utilizar solo lectura como criterio predeterminado si no se han autorizado modificaciones.', 'safety'),
                $make($cid, null, 6, 'data_no_destructive_ops', 'Sin operaciones destructivas sin autorización', 'No proponer operaciones destructivas sin autorización expresa.', 'safety'),
                $make($cid, null, 7, 'data_generate_vs_execute', 'Diferenciar generar de ejecutar', 'Diferenciar generar una consulta de ejecutarla.', 'technical'),
                $make($cid, null, 8, 'data_define_output_first', 'Definir formato de salida antes', 'Definir el formato de salida antes de construir el prompt.', 'validation'),
                $make($cid, null, 9, 'data_validation_controls', 'Controles ante datos inconsistentes', 'Incorporar controles de validación cuando los resultados puedan verse afectados por datos inconsistentes.', 'validation'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 6. CÓDIGO (9 reglas)
        if (isset($categories['code'])) {
            $cid = $categories['code'];
            $rows = [
                $make($cid, null, 1, 'code_new_vs_modify', 'Nuevo frente a modificación', 'Distinguir entre generar código nuevo y modificar código existente.', 'generation'),
                $make($cid, null, 2, 'code_inspect_real_repo', 'Inspeccionar repositorio real', 'Inspeccionar primero el proyecto real cuando exista un repositorio.', 'technical'),
                $make($cid, null, 3, 'code_no_unjustified_stack_change', 'Conservar tecnologías y dependencias', 'No cambiar tecnologías o dependencias sin justificación.', 'technical'),
                $make($cid, null, 4, 'code_respect_architecture', 'Respetar arquitectura existente', 'Respetar la arquitectura existente.', 'technical'),
                $make($cid, null, 5, 'code_define_change_scope', 'Definir alcance de cambios', 'Definir claramente el alcance de los cambios.', 'validation'),
                $make($cid, null, 6, 'code_error_handling', 'Manejo de errores apropiado', 'Incorporar manejo de errores apropiado.', 'generation'),
                $make($cid, null, 7, 'code_tests_and_acceptance', 'Pruebas y criterios de aceptación', 'Establecer pruebas y criterios de aceptación.', 'validation'),
                $make($cid, null, 8, 'code_no_false_test_claims', 'Veracidad en ejecución de pruebas', 'No afirmar que las pruebas se han ejecutado correctamente si no se han ejecutado.', 'safety'),
                $make($cid, null, 9, 'code_report_files_limitations', 'Informar archivos y limitaciones', 'Informar de los archivos modificados y de cualquier limitación.', 'validation'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }

        // 7. PROYECTO/APP (9 reglas)
        if (isset($categories['project_app'])) {
            $cid = $categories['project_app'];
            $rows = [
                $make($cid, null, 1, 'project_design_prototype_app', 'Distinguir diseño, prototipo y app', 'Distinguir entre diseño, prototipo y aplicación funcional.', 'generation'),
                $make($cid, null, 2, 'project_no_forced_stack_beginners', 'No forzar stack técnico a principiantes', 'No obligar a usuarios principiantes a elegir un stack que desconocen.', 'generation'),
                $make($cid, null, 3, 'project_backend_proposes_stack', 'Propuesta de stack por el backend', 'El backend puede proponer tecnologías en función de los requisitos.', 'technical'),
                $make($cid, null, 4, 'project_conditional_infra_sections', 'Activación condicional de BD/APIs/Auth', 'Los apartados de base de datos, APIs y autenticación se activarán según las funcionalidades solicitadas.', 'conditional'),
                $make($cid, null, 5, 'project_phased_delivery', 'División en fases', 'Los proyectos complejos deben poder dividirse en fases.', 'generation'),
                $make($cid, null, 6, 'project_ui_states', 'Estados de interfaz', 'Incorporar estados de carga, error, vacío y éxito cuando proceda.', 'generation'),
                $make($cid, null, 7, 'project_responsive_a11y', 'Responsive y accesibilidad', 'Considerar responsive y accesibilidad como requisitos de calidad.', 'validation'),
                $make($cid, null, 8, 'project_visual_not_backend', 'UI visual no implica backend', 'No asumir que una interfaz visual implica que exista un backend funcional.', 'safety'),
                $make($cid, null, 9, 'project_verifiable_phase_criteria', 'Criterios verificables por fase', 'Definir criterios verificables para validar cada fase.', 'validation'),
            ];
            foreach ($rows as $r) {
                $upsert($r);
            }
        }
    }
}
