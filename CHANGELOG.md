# Historial de cambios

El proyecto se subió en **un único commit** con su estado de entonces, precedido solo por el commit de GitHub con la licencia. Los hitos 1 a 9 resumen cómo se llegó hasta ahí; es una crónica escrita a posteriori, por hitos y sin fechas, no un registro de versiones publicadas. A partir del hito 10, cada cambio llega en su propia rama y commit.

## Hito 1 · Prototipo inicial (entonces «Promptfull»)

- Portada inspirada en el buscador de Google: logo con letras de colores y una barra de búsqueda centrada.
- Proxy `api.php` para DeepSeek, con la API key en un archivo `config.php` aparte.
- La API no tiene memoria entre llamadas: el cliente guarda la conversación y la reenvía completa.
- Contrato JSON entre el modelo y la interfaz: o bien preguntas, o bien el prompt final. El servidor valida la respuesta.
- Prompt final con 8 apartados (Rol, Contexto, Tema, Formato, Tono, Ejemplo, Restricciones, Indicadores de éxito) en un cuadro de texto editable.
- Enlaces a IAs: el prompt se copia al portapapeles y, donde se puede, se abre ya escrito.
- Límite de peticiones por sesión y máximo de dos rondas de preguntas.

## Hito 2 · Corrección de compatibilidad con PHP 8.5

- `curl_close()` está obsoleta desde PHP 8.5 y su aviso se imprimía antes del JSON, rompiendo la respuesta. Se eliminó la llamada.
- `display_errors` se desactiva y los errores van al log.

## Hito 3 · Tipo de salida e instrucción de ejecución

- Fallo detectado: para «Hazme un cartel para un concierto», el prompt generado devolvía una descripción del diseño y no la imagen.
- El modelo clasifica la petición (`imagen`, `texto`, `codigo`, `datos`, `otro`) y el prompt incorpora un noveno apartado, la **Instrucción de ejecución**, que ordena entregar el producto final.
- Reglas específicas para imágenes (generar, formatos, textos literales, logotipos como espacio reservado).
- La interfaz marca qué IAs suelen generar imágenes y las prioriza para ese tipo de prompt.

## Hito 4 · Marca y modales informativos

- Cambio de nombre a **Promptiful** y eslogan «beautiful prompt».
- Modal «Sobre Promptiful».
- Modal «Prompt engineering», con cada apartado explicado, un ejemplo y la etiqueta Obligatorio/Opcional.

## Hito 5 · Pulido de la interfaz

- Se quita el recuadro azul de foco de la barra de entrada.
- El logo pasa a ser un enlace al inicio.
- Se probó un botón de enviar dentro de la barra y se descartó: la lupa se sustituyó por un icono decorativo de chispas, y la acción queda en el botón «Mejorar prompt».

## Hito 6 · Historial sin cuentas

- `history.php`: un JSON por navegador, identificado con una cookie aleatoria.
- Guardado automático al generar y al editar; favoritos, búsqueda, renombrar, copiar y borrar.
- Lista de recientes bajo la barra de entrada y barra lateral plegable (columna de solo icono al cerrarla; en móvil, un panel superpuesto).
- Se amplían los límites de conversación en `config.php` para que el JSON del prompt final no se recorte al regenerar.

## Hito 7 · Landing y reestructuración

- La landing pasa a ser el `index.html` de la raíz (header, hero, qué incluye, cómo funciona, anatomía del prompt, ejemplos, preguntas frecuentes, llamada a la acción y footer).
- La herramienta se mueve a `admin/` sin cambios de código.

## Hito 8 · Badges por apartado en las preguntas

- Cada pregunta indica a qué apartado del prompt alimenta (`apartado`) y se muestra con un badge de color al inicio de la misma línea.
- Las respuestas que se envían al modelo incluyen el apartado entre corchetes.

## Hito 9 · Preparación del repositorio

- `config.php` pasa a ser `config.example.php`; la configuración real queda fuera del control de versiones.
- `.gitignore`, README y una prueba de humo del frontend con jsdom.

## Hito 10 · Recomendador de IA

- La API devuelve `necesita_fuentes` junto al tipo de salida, sin llamadas adicionales.
- Podio de tres IAs con su motivo y el resto plegado con motivos agrupados. El orden sale de reglas sobre un catálogo (`AI_CATALOG`), no del modelo.
- Las capacidades verificables (generación de imágenes, búsqueda) se comprobaron con fuentes públicas; las afinidades por tipo de prompt son criterio editorial orientativo.
- El historial guarda si el prompt necesitaba fuentes, para mantener la recomendación al reabrirlo.
- La prueba de humo del frontend cubre el recomendador.

## Hito 11 · Migración a CodeIgniter 4 (fase 1)

- El backend en PHP simple se reescribe en CodeIgniter 4.7: controladores (`Home`, `Api\Generate`, `Api\History`), librerías (`PromptRules`, `DeepSeekClient`, `Visitor`, `TrialQuota`), modelos y una migración con tres tablas (`trial_usage`, `api_calls`, `history_entries`).
- Nuevas rutas: `/` (landing), `/app` (herramienta), `/api/generate` y `/api/history`. La carpeta `admin/` desaparece.
- Protección CSRF de CodeIgniter en los POST; el frontend envía el token en una cabecera.
- **Prueba gratuita sin registro:** 3 consultas en total por navegador (cookie), con un tope de 10 por IP y caducidad a los 30 días. La interfaz muestra las consultas restantes y el servidor devuelve un error claro al agotarlas.
- **Historial anónimo en base de datos** en lugar de ficheros JSON, con un máximo de 5 prompts por navegador (antes 50). Los favoritos no se descartan.
- El máximo de rondas de preguntas se aplica también en el servidor.
- Control de coste: se registran los tokens de cada llamada y hay un tope global diario opcional.
- La IP del visitante se guarda solo como hash con sal.
- Prueba de extremo a extremo (`npm run test:e2e`): DeepSeek simulado, aplicación real con SQLite y la interfaz manejada con jsdom. Sustituye a la prueba de humo con respuestas simuladas.
- Se excluyen del esqueleto oficial el workflow de GitHub que cierra pull requests y los tests de ejemplo.
- Corrección menor: el texto de ayuda de la herramienta todavía decía «Promptfull».

## Hito 12 · Prueba en la landing y 5 pruebas gratuitas

- La portada tiene una barra de prueba: al escribir una idea y enviarla, la herramienta se abre en `/app` y la lanza sola. La idea pasa por `sessionStorage`, no por la URL.
- Bajo la barra se muestran las pruebas restantes, calculadas en el servidor. Con la prueba agotada, la barra se desactiva y lo explica.
- La prueba gratuita sube de 3 a **5 consultas** por navegador en una ventana de 30 días, y el tope por IP de 10 a 15.
- La prueba de extremo a extremo cubre la barra de la landing y el paso de la idea (32 comprobaciones).

## Hito 13 · Hueco para el vídeo de demostración

- La maqueta estática del hero se sustituye por un hueco multimedia con la franja de los cuatro colores.
- Si existe `public/media/demo.mp4` (o `.webm`) se muestra el vídeo con controles y, si hay `poster.jpg`, su imagen previa; si no, `demo.gif`; y si no hay nada, un hueco «Próximamente». No hace falta tocar código.
- La prueba de extremo a extremo cubre los tres estados (36 comprobaciones).

## Hito 14 · Prueba de extremo a extremo más robusta (Windows)

- El ejecutor arranca el servidor integrado de PHP directamente en lugar de `php spark serve`: en Windows, parar `spark serve` dejaba vivo el proceso hijo, que seguía bloqueando la base de datos de la prueba y ocupando el puerto.
- La limpieza devuelve primero tu `.env`, mata el árbol de procesos y reintenta el borrado de la base de datos sin fallar.
- Salvaguardas al empezar: si existe `.env.e2e-backup` o los puertos están ocupados, se niega a arrancar con un mensaje claro en lugar de pisar tu configuración.
- Se silencia el aviso esperado de jsdom «navegación no implementada» al enviar la barra de la landing.

## Hito 15 · Especialización por 7 categorías, preguntas interactivas y selector manual

- **7 categorías de prompts especializadas:** el sistema amplía su alcance a `texto`, `imagen`, `video`, `audio`, `datos`, `codigo` y `proyecto` (para constructores de software e interfaces como v0, Google Stitch o Antigravity). Cada categoría cuenta con su propia plantilla de apartados específicos y reglas de prompt engineering dedicadas en `PromptRules.php`.
- **Preguntas interactivas con opciones (radio / checkbox):** el modelo puede formular preguntas con opciones predeterminadas de selección única (`unica`) o múltiple (`multiple`), incluyendo un campo de respuesta personalizada («+ Otra respuesta...»). Si la pregunta lo requiere, mantiene el formato de campo de texto libre tradicional.
- **Selector manual de categoría:** la cabecera del panel de preguntas incluye un selector desplegable con icono y etiqueta que muestra la categoría activa detectada. El usuario puede modificarla si no coincide con su intención; al cambiarla, el sistema solicita de nuevo las preguntas adaptadas específicamente a la nueva categoría elegida.
- **Detección automática robusta:** directivas prioritarias en el prompt de sistema para clasificar adecuadamente las peticiones iniciales por palabras clave (imágenes, audios, código, etc.), y corrección en el cliente (`tool.php`) para no forzar la categoría `'texto'` por omisión en la primera petición.
- **Normalización tolerante y ensamblado no destructivo:** mapeo automático de sinónimos para claves abreviadas que el modelo pueda devolver (`tono` por `tono_estilo`, `instrucciones` por `instrucciones_tecnicas`, etc.) y ensamblado garantizado en el cliente que preserva cualquier sección adicional devuelta por la IA sin descartar contenido.
- **Extracción limpia de JSON:** soporte para decodificar respuestas que vengan envueltas en bloques de código markdown o con texto introductorio antes del bloque JSON.

## Hito 16 · Web Component reutilizable <promptiful-tool> y herramienta en la landing

- **Web Component nativo `<promptiful-tool>`:** la herramienta se transforma en un Custom Element reutilizable en Light DOM (`app/Views/partials/tool_component.php`), permitiendo insertar el generador de prompts tanto en la landing como en la aplicación independiente (`/app`).
- **Propiedades configurables (props):** admite `show-logo="true|false"` (oculta o muestra el logotipo superior), `show-history="true|false"` (oculta o muestra el panel lateral de historial), `show-topbar="true|false"` (oculta o muestra la barra superior con modales explicativos) y `limit="N"` (tope de consultas para la vista activa).
- **Herramienta en vivo en la landing:** nueva sección debajo del Hero (*«Pruébalo tú mismo»*) que integra `<promptiful-tool show-logo="false" show-history="false" show-topbar="false" limit="5"></promptiful-tool>`, permitiendo al usuario probar la generación completa directamente en la propia portada.
- **Límite de 5 consultas en la landing con cuota compartida:** el componente en la landing restringe el uso a 5 consultas locales. Al agotarlas, muestra un aviso invitando a acceder a `/app` para seguir consumiendo el resto de las consultas gratuitas globales.
- **Guardado transparente de historial:** los prompts generados desde la landing se almacenan en la base de datos asociados al visitante, de modo que quedan disponibles en el historial si el usuario accede a `/app`.
- **Transición y feedback visual mejorados:** las preguntas se mantienen visibles pero inhabilitadas (`.panel-busy`) mientras se genera el prompt para evitar saltos bruscos en el diseño, seguido de un desplazamiento suave (*smooth scroll*) al panel de resultado cuando el prompt está listo.
- **Corrección de ámbito léxico:** uso de una referencia fija `host` dentro del Custom Element para asegurar el acceso a propiedades y métodos desde cualquier callback asíncrono sin depender de `this`.

## Hito 17 · Actualización de la landing, indicadores de selección y cuentas de usuario (`/admin`)

- **Contenido de la landing adaptado a las 7 categorías:** actualización de *«Qué incluye»*, *«Cómo funciona»*, *«Ejemplos»* (ampliados a 6 categorías) y *«Preguntas frecuentes»*, además de **7 pestañas interactivas** en *«Anatomía de un prompt»* para consultar la estructura específica de cada categoría.
- **Indicador de selección en preguntas:** aviso discreto (`<small class="q-type-hint">`) sobre los chips indicando *«Elige una opción»* (radio) o *«Puedes elegir varias opciones»* (checkbox).
- **Cuentas de usuario en CodeIgniter 4:** nueva migración (`users`), `UserModel` con `password_hash`/`password_verify`, controlador `Api\Auth` (`/api/auth/login`, `/api/auth/register`, `/api/auth/logout`) y filtro `AuthFilter`.
- **Modal de Acceso / Registro en la portada:** botón **Acceder** junto a *«Probar ahora»* y *«Probar Promptiful»* en `landing.php`, con vista inicial de *Iniciar sesión* y cambio al formulario de *Crear una cuenta* desde el pie (*«¿Eres nuevo en Promptiful?»*).
- **Área privada `/admin`:** nueva vista protegida `app/Views/admin/tool.php` a la que se redirige tras iniciar sesión o registrarse, mostrando el email del usuario y el enlace **Cerrar sesión** en la barra superior, manteniendo `/app` pública para visitantes anónimos.

## Hito 18 · Centro de Ayuda unificado y ayuda contextual en preguntas

- **Navegación superior simplificada:** se sustituyen los dos accesos anteriores (*Sobre Promptiful* y *Prompt engineering*) por un único enlace **Ayuda** en `tool_component.php`.
- **Modal único con 3 pestañas (`app/Views/partials/help_modal.php`):**
  - *Sobre Promptiful:* explicación clara de funcionamiento en 3 pasos, lista de los 7 tipos de contenido, cierre y nota de privacidad sobre DeepSeek.
  - *Prompt engineering:* selector interactivo para las 7 categorías reales de `PromptRules.php` con acordeones desplegables (`Qué es`, `Para qué sirve`, `Ejemplo`) adaptados a los parámetros reales de cada categoría.
  - *Privacidad y uso de datos:* resumen verificado sobre el envío a DeepSeek, cookie de historial, hash de IP y cifrado de contraseñas.
- **Ayuda contextual en preguntas dinámicas:** botón discreto `(i)` junto al enunciado de cada pregunta (solo cuando existe una explicación segura asociada a su `apartado`), que despliega en línea para qué sirve esa información sin interferir con la selección de respuestas ni con DeepSeek.
- **Refinamiento de CTAs en la landing (`landing.php`):** unificación del botón principal a **«Probar ahora»**, incorporación de **«Acceder»** en el pie de página y botón **«Crear cuenta gratis»** en el CTA final (abriendo el modal directamente en modo registro).

## Hito 19 · Roles de usuario (`superadmin` y `user`) y listado en `/admin/users`

- **Columna `role` en `users`:** nueva migración `AddRoleToUsersTable` (`superadmin` asignado automáticamente al primer usuario registrado; `user` para los siguientes).
- **Control de acceso por rol:** `AuthFilter` admite validación de rol (`auth:superadmin`), guardando `user_role` en sesión desde `Api\Auth` y redirigiendo al `superadmin` hacia `/admin/users` al iniciar sesión.
- **Listado de usuarios (`/admin/users`):** nueva vista `app/Views/admin/users.php` con estadísticas (total, superadmins, usuarios estándar), buscador instantáneo, tabla de cuentas registradas y acceso al generador `/admin`.
- **Navegación contextual:** en `/admin`, el `superadmin` dispone del enlace **«Usuarios»** en la barra superior para volver a `/admin/users`.

## Hito 20 · Aviso de cookies, analítica de visitantes y panel `/admin/analytics`

- **Header unificado y restauración del historial:** unificado el diseño del header del generador (`tool_component.php`) con el de superadmin y restaurados en el historial lateral los 4 iconos de acción (favorito, copiar, renombrar, borrar), agrupación por fechas, buscador y autoguardado.
- **Aviso de cookies (`app/Views/partials/cookie_banner.php`):** banner discreto con opciones *«Solo necesarias»* y *«Aceptar analítica»* (más enlace *«Cookies»* en el footer). Prepara la carga condicional de Google Analytics 4 mediante `promptiful.gaMeasurementId` en `.env`.
- **Analítica anónima de visitantes (`visitor_profiles` y `visitor_visits`):** registra visitas (`/` y `/app`), tiempo de retorno entre sesiones, uso del generador de prueba (preguntas, prompts finales y categorías), dispositivo, origen y conversión a usuario registrado (distinguiendo si se registró en su 1.ª visita o en visitas sucesivas, y si probó antes el generador).
- **Panel de analítica (`/admin/analytics`):** nueva pantalla para `superadmin` con filtros por periodo, KPIs, embudo de registros, desgloses y aviso/insignia en el header cuando hay registros nuevos en las últimas 24 horas.

## Hito 21 · Auditoría RGPD/LSSI-CE: Separación Nivel 1 / Nivel 2, `pf_aid`, `consent_logs` y páginas legales

- **Separación estricta de identificadores:** `pf_vid` (1 año) queda reservado en exclusiva para cuota antifraude e historial anónimo; `pf_aid` (180 días, `AnalyticsAid`) se crea únicamente tras consentimiento expreso para analítica avanzada (Nivel 2), y se elimina y desvincula (`revokeAnalyticsId`) al retirar el consentimiento. Eliminada toda referencia a Google Analytics.
- **Medición agregada Nivel 1 (`DailyAnalyticsModel`):** tablas `analytics_daily_stats` y `analytics_daily_sources` con contadores diarios puramente agregados (páginas vistas, clasificación gruesa de dispositivos, procedencia y UTMs sanitizados sin datos personales, generaciones por modalidad y conteo diario de registros) sin cookies analíticas ni identificadores individuales.
- **Sistema de consentimiento y recibos (`consent_logs` + `pf_consent`):** banner de primera capa con 3 botones equivalentes (*Solo necesarias*, *Configurar*, *Aceptar todas*), Centro de Preferencias modal accesible permanentemente desde **«Preferencias de cookies»** en el footer y registro auditable (`receipt_id` UUID v4, fecha, versión, acción y categorías, sin IP ni datos de cuenta).
- **Páginas legales y panel `/admin/analytics` en 3 bloques:** nuevas rutas públicas `/politica-cookies`, `/politica-privacidad` y `/aviso-legal`, y reorganización de `/admin/analytics` en *Bloque 1 (Actividad general)*, *Bloque 2 (Conversión)* y *Bloque 3 (Retorno y fidelización con cobertura)*.
- **Ayuda contextual en analítica:** iconos `(i)` desplegables en cada tarjeta y bloque de `/admin/analytics`, más el botón **Ayuda** alineado a la derecha del título con un modal explicativo de los 3 bloques.
- **Suite de auditoría de cookies en desarrollo:** función `auditCookieConsent()` en `cookie_banner.php` (solo activa fuera de `production`) para verificar en consola el estado de `pf_consent`, `pf_vid` y `pf_aid` en carga y tras cambios de preferencias.

## Hito 22 · Badges legibles en preguntas y fuente única de categorías en `PromptRules`

- **Etiquetas cortas y legibles en los badges:** cada parámetro de `PromptRules::CATEGORIES` define su etiqueta para badge (`badges`) en español claro y cercano (`Público lector`, `Tono y estilo`, `Relación de aspecto`, `Qué evitar`, `Sistema de diseño`, etc.), evitando que aparezcan claves técnicas en `snake_case` como `publico_lector` o `tono_estilo`.
- **Fuente única de verdad entre PHP y JS (`PromptRules::frontendConfig()`):** `app/Views/partials/tool_component.php` deja de mantener una lista manual desincronizada de categorías y consume la configuración inyectada desde `PromptRules.php` (`CATEGORIES`, `SECTION_TITLE` y `BADGE_LABEL`), alineando también los encabezados y el orden del prompt final en `assemble()`.
- **Retrocompatibilidad y respaldo legible:** se mantienen alias para claves heredadas (`tema`, `formato`, `tono`, `ejemplo`, `indicadores_exito`, `orden_final`) y un formateador de respaldo (`formatFallbackLabel()`) que convierte cualquier clave no mapeada a texto legible.
- **Normalización de sinónimos en preguntas:** `PromptRules::normalize()` reutiliza `FIELD_SYNONYMS` también sobre el `apartado` de las preguntas (`audiencia` → `publico_lector`, `tono` → `tono_estilo`, etc.) para no perder ni el badge ni el botón de ayuda contextual `(i)`.

## Hito 23 · Menú hamburguesa lateral, corrección responsive y jerarquía de capas

- **Menú hamburguesa lateral en la landing (`app/Views/landing.php`):** en pantallas `<= 960px` (tablet y móvil), el botón `#navToggle` se sitúa a la izquierda junto al logo y abre un drawer lateral izquierdo (`#mobileNav` + `.nav-scrim`) con los 5 enlaces de sección, botón de cierre, bloqueo de scroll y cierre al pulsar un enlace, el fondo oscurecido o `Escape`.
- **Corrección responsive en tablet y móvil (`landing.php`):** ampliado el breakpoint de colapso de `760px` a `960px`, `white-space: nowrap` en `.btn` y espaciado compacto en `<= 600px`, eliminando el desbordamiento horizontal a `768px` y el salto a dos líneas de *«Probar ahora»* en móvil.
- **Jerarquía `z-index` con el banner de cookies (`app/Views/partials/cookie_banner.php`):** rebajado `.cookie-banner` a `z-index: 28` para que el drawer lateral de historial (`#sidebar`, `z-index: 40`) y su fondo (`.scrim`, `z-index: 30`) queden siempre por encima al abrirse en `/app`.
- **Enlace de retorno en `/app` (`app/Views/partials/tool_component.php`):** añadido el enlace **Inicio** en `.top-actions` junto a **Ayuda** para usuarios sin sesión iniciada.
- **Tablas adaptables en Política de cookies (`app/Views/legal/cookies.php`):** envueltas las tablas en `.table-wrap` (`overflow-x: auto`) para evitar desbordamientos horizontales en móvil.

## Hito 24 · Ejemplo Datos/SQL en la landing y menú hamburguesa en administración

- **Ejemplo de `📊 Datos / SQL` en la landing (`app/Views/landing.php`):** añadida la séptima tarjeta de ejemplo en `#ejemplos` (entre *Audio / Música* y *Código*) y la clase `.ex-wide` en *🚀 Proyecto / App* para cerrar la rejilla `.grid-2` a ancho completo en escritorio y tablet sin huecos vacíos.
- **Menú hamburguesa lateral derecho en administración (`<= 900px`):**
  - Nuevo partial compartido `app/Views/partials/admin_topbar.php` integrado en `/admin/users` (`app/Views/admin/users.php`) y `/admin/analytics` (`app/Views/admin/analytics.php`).
  - Añadido el mismo botón hamburguesa a la derecha de `.topbar` y drawer lateral derecho (`#adminDrawer` + `#adminNavScrim`) en `/admin` (`app/Views/partials/tool_component.php` con `has-admin-nav`), dejando libre la esquina izquierda para el panel de **Historial** (`#sideToggle`) y manteniendo intacta la vista pública `/app`.
  - Incluye indicador verde en el botón cuando hay registros recientes, email del usuario, accesos de navegación/ayuda, bloqueo de scroll y cierre por botón `×`, clic en el scrim, enlace, `Escape` o cambio de ancho `> 900px`.
  - Consistencia completa en las 3 rutas de administración (`/admin`, `/admin/users` y `/admin/analytics`): se mantienen siempre visibles en el mismo orden **Abrir generador**, **Usuarios**, **Analítica** y **Cerrar sesión** tanto en escritorio como en el drawer móvil, resaltando la pantalla activa (`aria-current="page"`).

## Hito 25 · Sistema de configuración metodológica en BBDD, CRUD superadmin e integración completa

- **Esquema relacional y migraciones portables (`app/Database/Migrations/`):** 6 migraciones ordenadas compatibles con MySQLi y SQLite3 (`prompt_categories`, `prompt_category_modalities`, `prompt_parameters`, `prompt_category_rules`, `ai_tools` y `prompt_category_ai_tools`), sin alterar las tablas existentes.
- **Seeders idempotentes (`app/Database/Seeds/`):** `MethodologySeeder` y sus 6 seeders hijos con las 7 categorías oficiales (`text`, `image`, `video`, `audio_music`, `data_sql`, `code`, `project_app`), las 3 modalidades de `audio_music` (`music`, `voice`, `sound_effects`), 89 parámetros oficiales ordenados por `display_order`, 66 reglas particulares completas, 24 herramientas IA únicas y sus recomendaciones por categoría/modalidad.
- **Modelos y servicio centralizado (`app/Models/` y `app/Libraries/MethodologyService.php`):** 6 modelos CI4 y servicio centralizado con filtrado por `is_active = 1` y ordenación estricta por `display_order ASC`.
- **Panel CRUD de superadmin (`/admin/methodology`):** controlador `AdminMethodology`, vista `app/Views/admin/methodology.php` y enlace **Metodología** integrado en `admin_topbar.php` y `tool_component.php` (escritorio y drawer móvil), con alta, edición, reordenación y activación/desactivación (`is_active`).
- **Alineación de la landing (`app/Controllers/Home.php` y `app/Views/landing.php`):** la sección **Anatomía de un prompt** (`#anatomia`) carga dinámicamente desde la BBDD las categorías, el sub-selector de modalidades de `Audio/Música`, los parámetros con los 3 estados oficiales (`Obligatorio`, `Condicional`, `Opcional`) y las IAs recomendadas.
- **Integración en el generador (`PromptRules.php`, `Api/Generate.php`, `DailyAnalyticsModel.php`, `tool_component.php`):** el prompt de sistema enviado a DeepSeek, la normalización, el selector de modalidad (`#modalityPickerWrap`), el ensamblado del prompt final, las ayudas `(i)` y el recomendador de IAs consumen la configuración de la BBDD, manteniendo compatibilidad con historiales y analítica (`cat_texto`..`cat_proyecto`).
- **Documentación y pruebas:** añadidos `docs/promptiful-metodologia-backend.md`, `docs/correspondencia-parametros.md`, `tests/bootstrap.php` y `tests/unit/MethodologyTest.php` (10 pruebas).

## Hito 26 · Persistencia de pestaña/filtros y reordenación en `/admin/methodology`

- **Persistencia de estado en la URL (`app/Views/admin/methodology.php`):** al cambiar de pestaña o aplicar filtros (`cat`, `mod`, `priority`, `q`), el estado se sincroniza en los parámetros de consulta mediante `history.replaceState`, manteniéndose tras recargar la página al guardar, activar/desactivar, reordenar o eliminar registros.
- **Reordenación por intercambio de vecinos (`app/Controllers/AdminMethodology.php` y `app/Views/admin/methodology.php`):** `AdminMethodology::reorder()` admite `direction` (`up` / `down`), intercambia el registro con su vecino inmediato dentro del mismo grupo (`category_id` / `modality_id`) y renumera `display_order` secuencialmente dentro de una transacción para resolver empates o huecos. Las flechas `▲` / `▼` se deshabilitan en los extremos de cada grupo.
- **Pruebas unitarias (`tests/unit/AdminMethodologyReorderTest.php`):** validación del intercambio con empates/huecos y aislamiento por categoría/modalidad.

## Hito 27 · Ejemplos dinámicos en la landing, retirada de `/app`, gestión de usuarios y perfil

- **Ejemplos dinámicos por categoría activa en la landing:**
  - Nueva migración `2026-12-09-100000_AddExampleFieldsToPromptCategories.php` (`example_quote` y `example_excerpt` en `prompt_categories`), actualizada en `PromptCategoryModel` y `PromptCategoriesSeeder`.
  - Edición de ambos campos desde el modal de **Categorías** en `/admin/methodology` (`AdminMethodology::saveCategory()`).
  - Parcial `app/Views/partials/landing_examples.php` conectado a `Home::landingAnatomy()`: solo muestra ejemplos de categorías activas con ambos campos rellenos, escapa HTML con soporte seguro de `**negrita**` y ajusta `.ex-wide` automáticamente si el total es impar.
- **Retirada de la ruta pública `/app`:**
  - Eliminada la ruta `GET /app`, `Home::tool()` y `app/Views/tool.php`.
  - La portada mantiene el límite de 5 consultas en `#probar` y enlaza a registro/inicio de sesión en FAQ y mensajes de cuota (`tool_component.php` y `landing.php`).
- **Gestión de usuarios (`superadmin`) y perfil de usuario (`/admin/profile`):**
  - Nueva migración `2026-12-09-110000_AddIsActiveToUsersTable.php` (`is_active` en `users`), bloqueo de login (`403`) y expulsión de sesión en `AuthFilter` para cuentas bloqueadas.
  - En `/admin/users` (`Admin::saveUser()` y `Admin::toggleUserBlock()`), el superadmin puede crear usuarios (`user` o `superadmin`), editarlos y bloquear/desbloquear cuentas (sin eliminar usuarios ni bloquearse/quitarse rol a sí mismo).
  - Nueva vista `/admin/profile` (`Admin::profile()`, `saveProfile()`, `deleteAccount()`) accesible desde **Mi perfil** en `admin_topbar.php` y `tool_component.php` para que cualquier usuario autenticado edite correo/contraseña o elimine su cuenta verificando su contraseña actual.
- **Pruebas unitarias:** añadidos `tests/unit/LandingExamplesTest.php` y `tests/unit/UserManagementAndProfileTest.php`.

## Hito 28 · Sistema de cuotas configurables, concurrencia y panel `/admin/settings`

- **Configuración persistente en BBDD (`app_settings`):**
  - Nueva migración `2026-12-09-120000_CreateQuotaSettingsAndUsageTables.php` (`app_settings`, `user_quota_usage` con restricción única `(user_id, period_start)` y `quota_reservations` con índice único `request_id`).
  - Nuevos modelos `AppSettingModel`, `UserQuotaUsageModel` y `QuotaReservationModel`.
  - `SettingsService` inicializa las claves desde `.env` / `Config\Promptiful` (`visitor_max_generations=5`, `visitor_window_days=30`, `ip_max_generations=15`, `user_max_generations=20`, `user_quota_period=monthly`), valida en backend (sin negativos, ventana `>= 1`, `0` = bloqueado) y registra `updated_by` + `updated_at`.
- **Panel de configuración (`/admin/settings`):**
  - Controlador `AdminSettings` y vista `app/Views/admin/settings.php` con la sección **«Límites de uso y generaciones»**, protegidos por `auth:superadmin` y CSRF, y enlace **Configuración** en `admin_topbar.php` y `tool_component.php`.
- **Control de cuotas, renovación automática e idempotencia (`QuotaService`):**
  - Diferencia visitantes (`pf_vid` + `ip_hash`), usuarios registrados (`user_id` + período `monthly`/`weekly`/`daily` compartido entre dispositivos) y `superadmin` (sin bloqueo por cuota, con registro de consumo).
  - Renovación automática perezosa por cambio de período sin procesos cron y aplicación inmediata de cambios de límite conservando `generations_used`.
  - Reservas transaccionales compatibles con SQLite3 (`BEGIN IMMEDIATE`) y MySQL/MariaDB (`SELECT ... FOR UPDATE`), con liberación automática si DeepSeek falla o devuelve `questions`, e idempotencia por `request_id` para evitar dobles descuentos en reintentos.
- **Integración con el generador y frontend:**
  - `Api\Generate`, `Home`, `Admin`, `landing.php` y `tool_component.php` consumen `QuotaService` dinámicamente (eliminado el `limit => 5` fijo de portada y `pf_view_used`, y corregida la actualización inmediata de `PF.quota` en `callApi()`).
- **Pruebas unitarias (`tests/unit/QuotaSystemTest.php`):** validación de configuración, `0` = bloqueado, límites dinámicos visitante/IP/usuario, renovación de período, exención `superadmin` e idempotencia/reservas.

## Hito 29 · Historial por cuenta y límites configurables en `/admin/settings`

- **Historial vinculado a `user_id` (`history_entries`):**
  - Nueva migración `2026-12-09-130000_AddUserIdToHistoryEntriesTable.php` añadiendo `user_id` indexado a `history_entries`.
  - `HistoryModel` y `Api\History` separan el alcance por `user_id` (compartido entre dispositivos) o `visitor_id` anónimo (`user_id IS NULL`), preservando los favoritos al podar y limpiando el historial del usuario al eliminar su cuenta en `Admin::deleteAccount()`.
  - `Api\Auth` (`login` y `register`) reclama automáticamente los prompts anónimos previos del navegador (`pf_vid`) para la cuenta del usuario y aplica la poda al límite vigente.
- **Límites de historial administrables (`SettingsService` y `/admin/settings`):**
  - Añadidas `visitor_history_max` (inicial `5`, desde `Promptiful::$anonHistoryMax`) y `user_history_max` (inicial `50`) a `app_settings` y al panel `/admin/settings` (`0` desactiva el guardado en historial).
  - `Admin`, `Home` y `tool_component.php` reflejan el máximo dinámico y evitan enviar `add` si el límite es `0`.
- **Pruebas unitarias (`tests/unit/HistoryLimitTest.php`):** validación de límites de historial por usuario/visitante, preservación de favoritos, desactivación con `0` e importación al autenticar.

## Hito 30 · Indicador dinámico de capacidad del historial

- **Límite en vivo desde `/api/history` (`app/Controllers/Api/History.php`):** todas las respuestas (`GET` y `POST`) devuelven `history_max` según la configuración vigente en `app_settings` (`user_history_max` o `visitor_history_max`).
- **Indicador en el panel lateral (`app/Views/partials/tool_component.php`):** añadida la línea `.history-quota` (`#historyQuota`) que muestra los espacios disponibles en el historial, avisa cuando queda 1 o está lleno (sustitución del más antiguo no favorito) o indica si el guardado está desactivado (`0`).
- **Pruebas unitarias (`tests/unit/HistoryLimitTest.php`):** verificación del campo `history_max` en las respuestas de `/api/history`.

## Hito 31 · Tooltips flotantes de información y visibilidad de modalidad

- **Botones `(i)` en Usuarios y Metodología (`app/Views/admin/users.php` y `app/Views/admin/methodology.php`):** añadidos iconos `(i)` en todas las tarjetas estadísticas y cabeceras de tabla (con descripción dinámica por pestaña en Metodología).
- **Tooltips flotantes unificados (`app/Views/partials/admin_topbar.php` y `app/Views/partials/tool_component.php`):** todos los iconos `(i)` de Analítica, Usuarios, Metodología (`.pf-tooltip`) y preguntas dinámicas del generador (`.q-help-tooltip`) se muestran en tooltips flotantes (`position: fixed`, ajustados al viewport) al pasar el ratón, enfocar o hacer clic/tap, cerrándose al salir o pulsar `Escape`.
- **Visibilidad del selector de modalidad (`app/Views/partials/tool_component.php`):** añadida la regla `.q-category-picker[hidden] { display: none; }` para ocultar `#modalityPickerWrap` cuando la categoría activa no tiene modalidades y ocultar `#categoryPickerWrap` si no hay categorías activas.

## Hito 32 · Cabecera unificada con la landing, menú de usuario y Dashboard `/admin/dashboard`

- **Cabecera y menú de usuarios registrados (`app/Views/partials/admin_topbar.php`, `app/Views/partials/tool_component.php`):**
  - Diseño alineado con `landing.php`: barra translúcida de `64px` (`backdrop-filter: blur(8px)`), contenedor interior centrado (`max-width: 1080px`, `padding: 0 24px`, `16px` en `<=600px`), logo `.wordmark` a `28px` (`23px` en móvil) y enlaces de navegación limpios con estado activo.
  - Nuevo botón circular de usuario (`#userMenuBtn`) con submenú desplegable (`#userMenuDropdown`) que agrupa el correo, **Mi perfil** y **Cerrar sesión**.
  - En tablet/móvil (`<=960px`), botón hamburguesa a la izquierda del logo y drawer lateral deslizante desde la izquierda.
- **Ancho y reglas responsivas unificadas (`app/Views/admin/{users,analytics,methodology,settings,profile}.php`):** `<main>` pasa a `max-width: 1080px` con `padding: 0 24px` (`16px` en `<=600px`) en todas las vistas de administración para alinear el contenido con la cabecera y la landing.
- **Nuevo Dashboard principal para superadmin (`/admin/dashboard`):**
  - Nueva ruta en `app/Config/Routes.php` (`auth:superadmin`), `Admin::dashboard()`, `DailyAnalyticsModel::dailySeries()` y vista `app/Views/admin/dashboard.php`, con enlace **Dashboard** en la barra superior y drawer móvil.
  - Selector de periodo (`Hoy`, `7 días`, `30 días`, `Todo`), tarjetas KPI y enlaces directos a `/admin/users`, `/admin/analytics` y `/admin/methodology`.
  - Gráficos SVG propios sin dependencias externas (con tooltips interactivos y soporte claro/oscuro): evolución diaria (vistas y prompts), prompts por categoría, donut de dispositivos/canales y cobertura de metodología (activas vs inactivas).

## Hito 33 · CMS de la landing page (`/admin/cms`)

- **Base de datos y servicio (`landing_sections`):**
  - Nueva migración `2026-12-16-100000_CreateLandingSectionsTable.php`, modelo `LandingSectionModel`, seeder `LandingCmsSeeder` (con los contenidos iniciales de la portada) y servicio `LandingCmsService` con lectura ordenada, sanitización por tipo de sección y *fallback* seguro.
- **Panel CMS para superadmin (`/admin/cms`):**
  - Controlador `AdminCms` (`index`, `save`, `toggle`, `reorder`), rutas protegidas por `auth:superadmin` y CSRF en `app/Config/Routes.php`, y enlace **CMS** en `admin_topbar.php` y `tool_component.php`.
  - Vista `app/Views/admin/cms.php` con lista reordenable (`↑` / `↓`), toggle de visibilidad (`Ocultar` / `Activar`), botón **Ver landing ↗** y modal de edición estructurada para las 8 secciones (`hero`, `probar`, `incluye`, `como`, `anatomia`, `ejemplos`, `faq`, `cta`).
- **Portada dinámica (`Home.php`, `landing.php` y `landing_examples.php`):**
  - Renderiza únicamente las secciones activas en el orden configurado en BBDD, alterna automáticamente la clase `.alt` entre bloques visibles y sincroniza los enlaces del menú superior y móvil según `nav_label` y el orden activo.

## Hito 34 · Ampliación del CMS (vídeo Hero, textos del generador, ejemplos y footer) y cascada en Metodología

- **CMS ampliado (`/admin/cms`, `LandingCmsService`, `AdminCms`, `cms.php`, `landing.php`, `tool_component.php`):**
  - **Hero (`<video>` configurable):** selector de modo (`auto`, `video`, `placeholder`), URL del vídeo, poster opcional, `preload` (`metadata`/`auto`/`none`) y checkboxes para `controls`, `playsinline`, `autoplay`, `loop` y `muted`.
  - **Herramienta en vivo (`probar`):** edición desde el CMS del *placeholder* del campo de idea, textos de botones (**Mejorar prompt**, **Empezar de nuevo**) y texto de ayuda inferior aplicados al `<promptiful-tool>` de la landing (`$toolTexts`).
  - **Ejemplos (`ejemplos`):** edición directa desde el modal del CMS de `example_quote` y `example_excerpt` por cada categoría activa, sincronizados con `prompt_categories`.
  - **Footer (`footer`):** nueva sección fija al final del CMS para editar la descripción bajo el logo, el nombre de copyright y la nota técnica manteniendo los enlaces y anclas sincronizados.
- **Cascada con confirmación en Metodología (`AdminMethodology::toggleActive()`, `methodology.php`):**
  - Al desactivar o reactivar una **categoría**, se actualizan en transacción sus modalidades, parámetros, reglas y recomendaciones (`category_id`), y al hacer lo propio con una **modalidad**, sus parámetros, reglas y recomendaciones (`modality_id`).
  - Sincroniza también `ai_tools` (`is_active`): desactiva una IA del catálogo cuando ninguna recomendación activa de categoría activa la referencia, y la reactiva al volver a activar una categoría o modalidad asociada.
  - Diálogo de confirmación previo (`preview: true`) indicando el número exacto de elementos dependientes e IAs afectadas antes de aplicar el cambio.

## Hito 35 · Recorrido guiado inicial para usuarios registrados (`/admin`)

- **Persistencia en BBDD (`users.tour_completed_at`):**
  - Nueva migración `2026-12-20-100000_AddTourCompletedAtToUsersTable.php` y campo añadido en `UserModel`.
  - Nuevo endpoint `POST /admin/tour/complete` (`Admin::completeTour()`, protegido por `auth` y CSRF) que registra la finalización o salto de la guía.
  - `Admin::index()` activa `showTour` únicamente para usuarios con rol `user` que aún no han completado el recorrido (excluido `superadmin`).
- **Tour interactivo con *spotlight* (`app/Views/partials/tool_component.php`):**
  - Guía paso a paso sin dependencias externas que ilumina en 5 pasos el cuadro de entrada (`#searchWrap`), los botones de mejora (`#mainActions`), la cuota disponible (`#quotaLine`), el panel lateral de historial (`#sideToggle`) y el menú de perfil (`#userMenuBtn` / `#adminNavToggle`).
  - Incluye botón **Ver guía rápida** en el menú de usuario y drawer móvil (solo para rol `user`) para repetir el recorrido cuando se quiera.

## Hito 36 · Límite configurable de tokens de salida y reintento ante respuestas cortadas

- **Configuración de `max_tokens` (`Promptiful.php`, `SettingsService.php`, `/admin/settings`):**
  - Subido `Promptiful::$maxTokens` por defecto de `2000` a `4096` para evitar cortes JSON en categorías extensas como `project_app`.
  - Añadida la clave `deepseek_max_tokens` en `app_settings` (rango `1000–8192`) editable desde `/admin/settings`.
- **Detección de `finish_reason === 'length'` y reintento automático (`DeepSeekClient.php`, `Api\Generate`):**
  - `DeepSeekClient::chat()` admite `$maxTokensOverride` y expone `finishReason`.
  - Si una respuesta se corta por longitud (`length`) o queda incompleta siendo `maxTokens < 8192`, `Api\Generate` reintenta una vez automáticamente con `8192` tokens (registrando la llamada adicional en `api_calls`); si aun así excede el límite, libera la cuota reservada y devuelve un error claro (`length_exceeded`).

## Hito 37 · Mejoras en Hero, Ejemplos, subida de medios en CMS, acceso superadmin y acceso a la guía rápida

- **Redirección inicial de `superadmin` (`Api\Auth::redirectForRole()`):** al iniciar sesión como `superadmin`, redirige a `/admin/dashboard` en lugar de `/admin/users`.
- **Selector y subida de medios locales en `/admin/cms` (`AdminCms::upload()`, `POST admin/cms/upload`, `cms.php`, `.gitignore`):**
  - El modal del Hero permite seleccionar vídeos (`.mp4`, `.webm`) e imágenes poster (`.jpg`, `.png`, `.webp`, `.gif`) existentes en `public/media/` o subir nuevos archivos desde el navegador (con validación de extensión/MIME y aviso si supera `upload_max_filesize`/`post_max_size`).
  - Excluidos los archivos pesados de `public/media/*` en `.gitignore` (manteniendo `.gitkeep`).
- **Nuevo diseño vertical del Hero (`landing.php`):** texto centrado arriba (`max-width: 780px`) y reproductor `.hero-media` debajo ocupando el `100%` del ancho útil (`1032px`) en `16:9` con la franja de 4 colores fuera del área del vídeo.
- **Ejemplos en portada (`landing_examples.php`, `landing.php`, `LandingCmsService`, `cms.php`):**
  - Formateo seguro de Markdown a HTML (encabezados sin `#`, listas, bloques de código, negritas, cursivas y código en línea) dentro de una caja con altura uniforme (`max-height: 240px; overflow-y: auto`).
  - Nota aclaratoria al pie de los ejemplos editable desde `/admin/cms` indicando que el prompt real puede variar según las respuestas del usuario.
- **Acceso a la guía rápida desde `/admin/profile` (`admin_topbar.php`, `tool_component.php`):** añadido el enlace **Ver guía rápida** (`?tour=1`) en el menú de usuario y drawer móvil compartido para usuarios con rol `user`.

## Hito 38 · Soporte de imagen (`<img>`) y *fallback* automático en el Hero

- **Nuevo modo multimedia `image` (`LandingCmsService.php`, `AdminCms.php`, `cms.php`):**
  - Añadida la opción **Imagen / GIF (`<img>`)** en `VALID_MODES` y en el modal del Hero en `/admin/cms`, con campos para `image_url`, `image_alt` y subida de archivos `.gif` además de `.jpg`/`.png`/`.webp`.
- **Renderizado y *fallback* en portada (`landing.php`):**
  - Muestra la etiqueta `<img>` cuando se selecciona el modo `image` y, en modos `video` o `auto`, usa automáticamente la imagen configurada (`image_url` o `poster_url`) si no hay ningún vídeo disponible.







