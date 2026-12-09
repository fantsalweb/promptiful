# Informe de Correspondencia de Parámetros (Legacy vs. Metodología Oficial)

Este informe documenta la relación entre los identificadores actuales en `app/Libraries/PromptRules.php`, `app/Views/partials/tool_component.php` y `app/Views/landing.php` (`ANAT_DATA`) y los `code` oficiales almacenados en `prompt_parameters`.

> **Nota:** En esta Fase 1 no se ha modificado el comportamiento actual de `PromptRules.php` ni de la landing. Las columnas `legacy_key` y `prompt_section_key` dejan preparado el mapeo para la Fase 2.

---

## 1. Texto (`text` ← antes `texto`)

| Orden | `code` oficial | Nombre oficial | Prioridad | `legacy_key` (`PromptRules`) | Clave clásica (`FIELDS`) | Observaciones |
|---:|---|---|---|---|---|---|
| 1 | `role` | Rol | `required` | `rol` | `rol` | Equivalencia directa. |
| 2 | `context` | Contexto | `required` | `contexto` | `contexto` | Equivalencia directa. |
| 3 | `topic` | Tema | `required` | `objetivo_principal` | `tema` | En `PromptRules` se llamaba *Objetivo principal*; la metodología oficial recupera *Tema* con verbo de acción. |
| 4 | `format` | Formato | `optional` | `estructura_formato` | `formato` | En `PromptRules` aparecía como *Estructura/Formato*. |
| 5 | `tone` | Tono | `optional` | `tono_estilo` | `tono` | Equivalencia directa. |
| 6 | `example` | Ejemplo | `optional` | `ejemplos` | `ejemplo` | En `PromptRules` figuraba como *Ejemplos (Few-shot)*. |
| 7 | `restrictions` | Restricciones | `optional` | `restricciones` | `restricciones` | Equivalencia directa. |
| 8 | `success_indicators` | Indicadores de éxito | `optional` | `indicadores_exito` | `indicadores_exito` | Existía en `landing.php` y `FIELDS`, pero faltaba en `PromptRules::CATEGORIES['texto']`. |
| — | *(Reglas / backend)* | — | — | `publico_lector`, `instruccion_directa` | `orden_final` | En la metodología oficial, el público lector forma parte de `context` y la orden final es responsabilidad de ejecución del backend, no parámetro de usuario. |

---

## 2. Imagen (`image` ← antes `imagen`)

| Orden | `code` oficial | Nombre oficial | Prioridad | `legacy_key` (`PromptRules`) | Observaciones |
|---:|---|---|---|---|---|
| 1 | `subject` | Sujeto | `required` | `sujeto_principal` | Equivalencia directa. |
| 2 | `action` | Acción | `optional` | `NULL` | Nuevo parámetro oficial separado del sujeto. |
| 3 | `environment` | Entorno | `required` | `NULL` | Nuevo parámetro oficial obligatorio (lugar y momento). |
| 4 | `style` | Estilo | `required` | `estilo_artistico` | Equivalencia directa. |
| 5 | `composition` | Composición | `optional` | `composicion_encuadre` | Equivalencia directa. |
| 6 | `lighting` | Iluminación | `optional` | `iluminacion` | Equivalencia directa. |
| 7 | `color_atmosphere` | Color y atmósfera | `optional` | `paleta_color` | Amplía *Paleta de color* con atmósfera emocional. |
| 8 | `format_restrictions` | Formato y restricciones | `optional` | `aspect_ratio` | Unifica `aspect_ratio` y `negative_prompt` actuales. |

---

## 3. Vídeo (`video` ← antes `video`)

| Orden | `code` oficial | Nombre oficial | Prioridad | `legacy_key` (`PromptRules`) | Observaciones |
|---:|---|---|---|---|---|
| 1 | `base_image` | Imagen base | `required` | `escena_inicial` | Reúne escena, sujeto, estilo, iluminación y color iniciales. |
| 2 | `camera_movement` | Movimiento de cámara | `optional` | `movimiento_camara` | Equivalencia directa. |
| 3 | `action_over_time` | Acción en el tiempo | `required` | `accion_movimiento` | Enfatiza secuencia temporal (inicio, desarrollo, final). |
| 4 | `rhythm_duration` | Ritmo y duración | `optional` | `duracion_ritmo` | Equivalencia directa. |
| 5 | `sound` | Sonido | `optional` | `NULL` | No existía en `PromptRules::CATEGORIES['video']` (solo en `ANAT_DATA` de la landing como *Audio ambiental*). |

---

## 4. Audio/Música (`audio_music` ← antes `audio`)

En `PromptRules.php` existían 5 parámetros planos (`tipo_audio`, `genero_emocion`, `tempo_velocidad`, `instrumentacion_timbre`, `estructura_temporal`) sin separar modalidades. La metodología oficial divide `audio_music` en **3 modalidades**:

- **Música (`music`, 12 parámetros):** `musical_objective`, `genre_style` (`legacy_key: genero_emocion`), `composition_type` (`tipo_audio`), `lyrics_theme`, `language`, `emotion_atmosphere` (`genero_emocion`), `instrumentation` (`instrumentacion_timbre`), `tempo_structure` (`tempo_velocidad`), `voice_performance` (`instrumentacion_timbre`), `sound_production`, `duration`, `restrictions`.
- **Voz (`voice`, 10 parámetros):** `voice_objective_type` (`tipo_audio`), `script`, `language`, `vocal_profile` (`instrumentacion_timbre`), `interpretation_emotion` (`genero_emocion`), `accent_pronunciation`, `speed_pauses` (`tempo_velocidad`), `speakers`, `acoustic_effects`, `output_format`.
- **Efectos de sonido (`sound_effects`, 8 parámetros):** `sound_description`, `context_purpose`, `sound_type` (`tipo_audio`), `sound_characteristics`, `duration`, `rhythm_intensity` (`tempo_velocidad`), `acoustic_perspective`, `restrictions`.

---

## 5. Datos/SQL (`data_sql` ← antes `datos`)

| Orden | `code` oficial | Nombre oficial | Prioridad | `legacy_key` (`PromptRules`) | Observaciones |
|---:|---|---|---|---|---|
| 1 | `task_type` | Tipo de tarea | `required` | `NULL` | Nuevo parámetro para distinguir análisis, SQL, optimización o limpieza. |
| 2 | `analysis_objective` | Objetivo del análisis o consulta | `required` | `objetivo_analisis` | Equivalencia directa. |
| 3 | `data_source` | Fuente de datos | `conditional` | `contexto_dataset` | Equivalencia funcional. |
| 4 | `data_context_schema` | Contexto y esquema de datos | `conditional` | `esquema_columnas` | Equivalencia directa. |
| 5 | `database_engine` | Motor y dialecto | `conditional` | `NULL` | Nuevo parámetro clave para respetar el dialecto SQL. |
| 6 | `operations_transformations` | Operaciones y transformaciones | `conditional` | `NULL` | Existía en `landing.php` (*Transformaciones*), no en `PromptRules`. |
| 7 | `filters_calculations` | Filtros, cálculos y agrupaciones | `conditional` | `NULL` | Nuevo parámetro oficial. |
| 8 | `output_format` | Formato de salida | `required` | `formato_salida` | Equivalencia directa. |
| 9 | `restrictions_permissions` | Restricciones y permisos | `required` | `NULL` | Nuevo parámetro obligatorio de seguridad (solo lectura por defecto). |
| 10 | `validation_rules` | Reglas de validación | `optional` | `reglas_validacion` | Equivalencia directa. |
| 11 | `performance_optimization` | Rendimiento y optimización | `optional` | `NULL` | Nuevo parámetro oficial. |

---

## 6. Código (`code` ← antes `codigo`)

| Orden | `code` oficial | Nombre oficial | Prioridad | `legacy_key` (`PromptRules`) | Observaciones |
|---:|---|---|---|---|---|
| 1 | `task_type` | Tipo de tarea | `required` | `NULL` | Distingue código nuevo, bugfix, refactor, tests, etc. |
| 2 | `objective_expected_result` | Objetivo y resultado esperado | `required` | `NULL` | Existía en `landing.php` (*Objetivo de la tarea*). |
| 3 | `project_context` | Contexto del proyecto | `conditional` | `contexto_entorno` | Equivalencia directa. |
| 4 | `language_technologies` | Lenguaje y tecnologías | `conditional` | `lenguaje_version` | Equivalencia directa. |
| 5 | `existing_code_inputs` | Código existente y entradas | `conditional` | `entrada_esperada` | Amplía entradas con fragmentos y errores existentes. |
| 6 | `functional_requirements` | Lógica y requisitos funcionales | `required` | `logica_requisitos` | Equivalencia directa. |
| 7 | `change_scope` | Alcance de los cambios | `required` | `NULL` | Nuevo parámetro obligatorio de control de alcance. |
| 8 | `technical_security_restrictions` | Restricciones técnicas y de seguridad | `optional` | `restricciones_rendimiento` | Amplía rendimiento con seguridad y compatibilidad. |
| 9 | `error_handling_edge_cases` | Manejo de errores y casos límite | `optional` | `manejo_errores` | Equivalencia directa. |
| 10 | `tests_acceptance` | Pruebas y criterios de aceptación | `required` | `casos_prueba` | Equivalencia directa. |
| 11 | `delivery_format` | Formato de entrega | `required` | `NULL` | Nuevo parámetro obligatorio. |

---

## 7. Proyecto/App (`project_app` ← antes `proyecto`)

| Orden | `code` oficial | Nombre oficial | Prioridad | `legacy_key` (`PromptRules`) | Observaciones |
|---:|---|---|---|---|---|
| 1 | `project_type` | Tipo de proyecto | `required` | `NULL` | Nuevo parámetro obligatorio. |
| 2 | `product_vision` | Visión y objetivo del producto | `required` | `vision_producto` | Equivalencia directa. |
| 3 | `problem_audience` | Problema y público objetivo | `required` | `NULL` | Desglosado desde `vision_producto`. |
| 4 | `target_platform` | Plataforma de destino | `required` | `NULL` | Nuevo parámetro obligatorio. |
| 5 | `main_features` | Funcionalidades principales | `required` | `funcionalidades_clave` | Equivalencia directa. |
| 6 | `user_flow` | Flujo de usuario | `required` | `flujo_usuario` | Equivalencia directa. |
| 7 | `pages_navigation` | Páginas y estructura de navegación | `conditional` | `arquitectura_ui` | Separado de la arquitectura técnica. |
| 8 | `visual_style` | Estilo visual y referencias | `optional` | `design_system` | Equivalencia funcional. |
| 9 | `technology_stack` | Stack tecnológico | `optional` | `NULL` | `capture_mode = mixed` (puede proponerlo el backend). |
| 10 | `architecture_components` | Arquitectura y componentes | `required` | `arquitectura_ui` | Equivalencia funcional. |
| 11 | `data_apis_integrations` | Datos, APIs e integraciones | `conditional` | `preparacion_backend` | Equivalencia funcional. |
| 12 | `authentication_permissions` | Autenticación y permisos | `conditional` | `NULL` | Nuevo parámetro condicional. |
| 13 | `states_interactions` | Estados e interacciones | `required` | `NULL` | Nuevo parámetro obligatorio. |
| 14 | `technical_security_restrictions` | Restricciones técnicas y seguridad | `optional` | `NULL` | Nuevo parámetro opcional. |
| 15 | `acceptance_criteria` | Criterios de aceptación | `required` | `NULL` | Nuevo parámetro obligatorio. |
| 16 | `deployment_environment` | Despliegue y entorno | `optional` | `NULL` | Nuevo parámetro opcional. |
