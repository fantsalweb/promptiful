# Arquitectura Backend de la Metodología de Promptiful

Este documento describe el sistema centralizado de configuración metodológica de **Promptiful** en CodeIgniter 4, diseñado para funcionar de forma portable tanto sobre **MySQL/MariaDB** (producción) como sobre **SQLite3** (desarrollo local).

---

## 1. Esquema de Relaciones

```mermaid
erDiagram
    prompt_categories ||--o{ prompt_category_modalities : "tiene"
    prompt_categories ||--o{ prompt_parameters : "define"
    prompt_categories ||--o{ prompt_category_rules : "aplica"
    prompt_categories ||--o{ prompt_category_ai_tools : "recomienda"
    prompt_category_modalities ||--o{ prompt_parameters : "filtra"
    prompt_category_modalities ||--o{ prompt_category_rules : "filtra"
    prompt_category_modalities ||--o{ prompt_category_ai_tools : "filtra"
    ai_tools ||--o{ prompt_category_ai_tools : "referenciada en"
```

---

## 2. Arquitectura y Función de las Tablas

| Tabla | Función | Relación clave |
|---|---|---|
| `prompt_categories` | Almacena las 7 categorías oficiales (`text`, `image`, `video`, `audio_music`, `data_sql`, `code`, `project_app`). | `code` único. |
| `prompt_category_modalities` | Define modalidades internas dentro de una categoría (p. ej. `music`, `voice`, `sound_effects` en `audio_music`). | `category_id` → `prompt_categories.id`, único `(category_id, code)`. |
| `prompt_parameters` | Parámetros oficiales de cada categoría y modalidad, con prioridad, modo de captura y configuración futura de UI. | `category_id`, `modality_id` (`NULL` si es general). |
| `prompt_category_rules` | Reglas particulares de generación, validación, condicionales, técnicas y de seguridad. | `category_id`, `modality_id` (`NULL` si es general). |
| `ai_tools` | Catálogo centralizado de herramientas de IA sin duplicados. | `code` único. |
| `prompt_category_ai_tools` | Relación muchos-a-muchos entre categorías/modalidades y herramientas recomendadas, con motivo específico por contexto. | `category_id`, `modality_id`, `ai_tool_id`. |

---

## 3. Campos Principales y Conceptos Clave

### `priority` (`prompt_parameters.priority`)
- `required`: parámetro obligatorio; debe capturarse siempre para construir el prompt oficial.
- `optional`: parámetro opcional; si el usuario no lo aporta, el backend **no debe inventar datos**.
- `conditional`: parámetro condicional; se activa únicamente cuando se cumple una condición (p. ej. `lyrics_theme` solo si `composition_type` incluye voz). Las reglas de activación se almacenan en `condition_config` (JSON).

### `capture_mode` (`prompt_parameters.capture_mode`)
- `user`: información que introduce directamente el usuario en el formulario o ronda de preguntas.
- `backend`: información que deduce o genera automáticamente el servidor sin preguntar al usuario.
- `mixed`: información que puede aportar el usuario o completar/proponer el backend (p. ej. `technology_stack` en `project_app`).

### `display_order` (Orden Oficial)
El campo `display_order` determina el orden oficial de aparición de categorías, modalidades, parámetros, reglas y recomendaciones de IA.
- **Regla estricta:** todas las consultas ordenan por `display_order ASC` y **nunca** por `id`, fecha ni orden alfabético.
- **Soft-deactivation (`is_active`):** todos los registros se desactivan con `is_active = 0` en lugar de borrarse cuando tienen historial o relaciones, y las consultas activas filtran siempre `is_active = 1`.

### Modalidades de `audio_music`
`audio_music` dispone de 3 modalidades oficiales en `prompt_category_modalities`:
1. `music` (**Música** — 12 parámetros, 4 reglas, IAs: `suno`, `eleven_music`, `udio`)
2. `voice` (**Voz** — 10 parámetros, 4 reglas, IA: `elevenlabs`)
3. `sound_effects` (**Efectos de sonido** — 8 parámetros, 4 reglas, IAs: `suno`, `elevenlabs`)

Las recomendaciones y parámetros ligados a una modalidad **no se mezclan** con los generales de categoría (`modality_id IS NULL`).

---

## 4. Migraciones y Seeders

### Archivos de migración (`app/Database/Migrations/`)
1. `2026-12-08-100000_CreatePromptCategoriesTable.php`
2. `2026-12-08-100100_CreatePromptCategoryModalitiesTable.php`
3. `2026-12-08-100200_CreatePromptParametersTable.php`
4. `2026-12-08-100300_CreatePromptCategoryRulesTable.php`
5. `2026-12-08-100400_CreateAiToolsTable.php`
6. `2026-12-08-100500_CreatePromptCategoryAiToolsTable.php`

### Ejecución en local
```bash
php spark migrate
php spark db:seed MethodologySeeder
```
Los seeders son **idempotentes** (hacen *upsert* por clave natural): ejecutar `php spark db:seed MethodologySeeder` varias veces actualiza sin duplicar filas.

---

## 5. Cómo Consultar los Datos desde el Backend

Utiliza el servicio centralizado `App\Libraries\MethodologyService` en lugar de escribir consultas SQL dispersas:

```php
use App\Libraries\MethodologyService;

$methodology = new MethodologyService();

// 1. Categorías activas ordenadas por display_order ASC
$categories = $methodology->getCategories();

// 2. Categoría concreta por código
$audio = $methodology->getCategoryByCode('audio_music');

// 3. Modalidades de una categoría
$modalities = $methodology->getModalities('audio_music');

// 4. Parámetros de una categoría (o modalidad) en orden oficial
$textParams  = $methodology->getParameters('text');
$voiceParams = $methodology->getParameters('audio_music', 'voice');

// 5. Filtrar por prioridad o capture_mode
$requiredParams = $methodology->getParameters('project_app', null, 'required');
$userParams     = $methodology->getParameters('code', null, null, 'user');

// 6. Reglas particulares (por categoría, modalidad o tipo de regla)
$dataSafetyRules = $methodology->getRules('data_sql', null, 'safety');
$musicRules      = $methodology->getRules('audio_music', 'music');

// 7. IAs recomendadas (sin mezclar modalidades)
$voiceTools = $methodology->getRecommendedAiTools('audio_music', 'voice');

// 8. Paquete completo para una categoría/modalidad
$bundle = $methodology->getCategoryBundle('image');
```

---

## 6. Administración en el Panel Superadmin (`/admin/methodology`)

El rol `superadmin` dispone de la ruta `/admin/methodology` (accesible desde **Metodología** en el menú superior y en el menú hamburguesa de `/admin`, `/admin/users` y `/admin/analytics`) gestionada por `App\Controllers\AdminMethodology` y la vista `app/Views/admin/methodology.php`.

Desde este panel es posible sin tocar código PHP:
- **Añadir o editar** categorías, modalidades, parámetros, reglas particulares, herramientas de IA y recomendaciones.
- **Reordenar** cambiando `display_order` (botones ▲ / ▼ o edición directa).
- **Activar / desactivar** cualquier registro mediante `is_active`.

---

## 7. Plan de Integración Futura (Fase 2)

En la siguiente fase de integración:
1. La **landing** (`landing.php`) leerá `ANAT_DATA` (nombres, descripciones y badges Obligatorio/Opcional/Condicional) desde `MethodologyService::getCategoryBundle()`.
2. `PromptRules.php` y `tool_component.php` sustituirán sus arrays hardcodeados por `MethodologyService`, diferenciando parámetros de captura `user`/`mixed` de las reglas de ejecución `backend` (`prompt_category_rules`), respetando `condition_config` para parámetros condicionales.
3. El **recomendador de IA** de `tool_component.php` consumirá `ai_tools` y `prompt_category_ai_tools` filtrados por categoría y modalidad.
4. La columna `legacy_key` y `prompt_section_key` servirán de puente para mantener compatibilidad con historiales antiguos almacenados en `history_entries`.
