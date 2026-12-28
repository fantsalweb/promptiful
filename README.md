# Promptiful · beautiful prompt

Promptiful convierte una idea sencilla («créame un post para mi blog sobre viajes por América») en un **prompt profesional** listo para pegar en ChatGPT, Claude, Gemini o cualquier otra IA. Está pensado para personas que no saben de *prompt engineering*: escriben lo que quieren, responden unas pocas preguntas y reciben un prompt bien estructurado que pueden editar y copiar.

La interfaz imita la portada de un buscador (logo con letras de colores y una barra centrada). Los prompts se generan con la API de DeepSeek a través de un backend en **CodeIgniter 4** que oculta la API key y controla el uso.

> **Estado:** prototipo funcional en evolución. Cuenta con backend en CodeIgniter 4, prueba gratuita limitada, historial en base de datos, registro/acceso de usuarios, área privada `/admin` y panel de administración global para `superadmin` (`/admin/dashboard`, `/admin/users`, `/admin/analytics`, `/admin/methodology`, `/admin/cms`, `/admin/settings`). Todavía **no hay sistema de cobros**. Lee [Seguridad y privacidad](#seguridad-y-privacidad) antes de exponerlo públicamente.

## Características

- **Detección inteligente de 7 categorías especializadas:**
  - 📝 **Texto** *(ChatGPT, Claude, Gemini)*: Rol/Persona, Objetivo principal, Contexto, Tono y estilo, Estructura/Formato, Público lector, Restricciones, Ejemplos e Instrucción directa.
  - 🎨 **Imagen** *(Midjourney, Flux, Nano Banana, Whisk)*: Sujeto principal, Estilo artístico/fotográfico, Composición/Encuadre, Iluminación, Paleta de color, Relación de aspecto (*Aspect ratio*), *Negative prompt* y bloque de *Prompt continuo listo para pegar*.
  - 🎬 **Vídeo** *(Google Flow, Veo, Sora, Runway)*: Escena inicial, Acción/Movimiento, Movimiento de cámara, Duración/Ritmo, Estilo visual, Iluminación, Consistencia de personaje y *Prompt continuo*.
  - 🎵 **Audio** *(ElevenLabs, Suno, Flow Music)*: Tipo (Voz/Música/SFX), Género o emoción, Tempo (BPM) o velocidad, Instrumentación/Timbre vocal y Estructura temporal.
  - 📊 **Datos** *(Gemini, ChatGPT, Claude, SQL/BI)*: Contexto del dataset, Esquema/Columnas de entrada, Objetivo del análisis/limpieza, Formato de salida (CSV, JSON, SQL, tabla) y Reglas de validación.
  - 💻 **Código** *(Cursor, Gemini CLI, Antigravity, GitHub Copilot)*: Lenguaje y versión, Contexto/Entorno, Entrada esperada, Lógica/Requisitos, Manejo de errores, Restricciones de rendimiento y Casos de prueba.
  - 🚀 **Proyecto** *(Google Stitch, v0, Antigravity)*: Visión del producto, Arquitectura UI / Secciones, Design System, Funcionalidades clave, Flujo de usuario y Preparación para backend.
- **Selector interactivo de categoría:** Si la IA detecta una categoría pero el usuario prefiere otro enfoque, un selector desplegable en la cabecera permite cambiarla en vivo, recargando las preguntas adaptadas a la nueva categoría.
- **Preguntas dinámicas e interactivas:** Badges de color con etiquetas cortas y legibles en español (`Público lector`, `Tono y estilo`, `Qué evitar`, etc.) sincronizadas desde `PromptRules.php`, botones tipo chip (*píldoras*) para responder en un clic mediante selección única (*radio buttons*) o selección múltiple (*checkboxes*), indicador visual («Elige una opción» / «Puedes elegir varias opciones») y opción «+ Otra respuesta...».
- **Prompt final estructurado:** Montado en un cuadro editable con encabezados `##` para cada parámetro y bloque de prompt continuo en herramientas visuales.
- **Recomendador de IA especializado:** Prioriza las mejores herramientas según la categoría detectada (Midjourney, Flux, Veo, Sora, Runway, ElevenLabs, Suno, Cursor, v0, Stitch, ChatGPT, Claude, Gemini, etc.), copiando el prompt al portapapeles y abriendo la consulta donde esté soportado.
- **Parser JSON tolerante:** Limpieza automática de bloques markdown (` ```json `), comentarios y caracteres de control para garantizar respuestas estables de la IA.
- **Web Component nativo `<promptiful-tool>`:** Componente modular reutilizable que permite embeber el generador en cualquier página con props configurables (`show-logo`, `show-history`, `show-topbar`, `limit`).
- **Landing dinámica e interactiva (`/`):** La portada integra `<promptiful-tool>` conectado a la cuota dinámica de visitantes configurada desde administración, modal de **Acceder / Crear cuenta**, y las secciones **Anatomía de un prompt** y **Ejemplos** (con renderizado limpio de Markdown sin almohadillas, altura uniforme con scroll interno y nota aclaratoria editable), ambas alimentadas dinámicamente desde la BBDD mostrando únicamente las categorías activas (`is_active = 1`) ordenadas por `display_order`.
- **Roles, perfil y administración:**
  - **Usuario registrado (`user`):** accede al generador en `/admin` (sujeto a la cuota periódica configurable por `user_id`, compartida entre navegadores y dispositivos), con recorrido guiado interactivo de 5 pasos en su primera visita (*Ver guía rápida* en el menú de usuario para repetirlo), al historial y a **Mi perfil** (`/admin/profile`) para actualizar correo electrónico/contraseña o eliminar su propia cuenta.
  - **Superadmin (`superadmin`):** además de lo anterior (sin bloqueo por cuota), accede directamente al **Dashboard** resumen con KPIs y gráficos SVG en `/admin/dashboard` al iniciar sesión, gestiona usuarios en `/admin/users` (crear cuentas `user` o `superadmin`, editar correo/rol/contraseña y bloquear/desbloquear accesos), consulta métricas en `/admin/analytics`, administra toda la metodología en `/admin/methodology` (con desactivación/reactivación en cascada y confirmación previa sobre modalidades, parámetros, reglas, recomendaciones e IAs exclusivas), edita, activa/oculta y reordena las secciones, vídeo del hero (con selector y subida de archivos locales en `public/media/`), textos del generador en portada, ejemplos y textos del footer desde el **CMS** en `/admin/cms`, y configura los límites de uso en `/admin/settings` («Límites de uso y generaciones» en `app_settings`). La cabecera de usuarios registrados comparte el diseño centrado (`1080px`) de la landing, con menú desplegable de usuario y menú lateral izquierdo en tablet/móvil.
- **Transición y scroll inteligente:** Las preguntas se inhabilitan suavemente mientras se procesa la solicitud para evitar saltos de pantalla, y la vista se desplaza con animación fluida (*smooth scroll*) al resultado una vez generado.
- **Historial por cuenta y configurable:** Los usuarios autenticados guardan su historial asociado a `user_id` (compartido entre navegadores y dispositivos, importando los prompts previos del navegador al iniciar sesión o registrarse). Tanto el máximo de historial para visitantes (`visitor_history_max`, inicial `5`) como para usuarios registrados (`user_history_max`, inicial `50`) son configurables desde `/admin/settings` (`0` = historial desactivado; los favoritos no se descartan al podar), y el panel lateral muestra en vivo los espacios restantes o el aviso de historial lleno según el límite vigente en BBDD.
- **Cuotas configurables y control de concurrencia:** Límites persistentes en `app_settings` (visitante `pf_vid`, ventana en días, IP, usuario registrado y período `monthly`/`weekly`/`daily`, donde `0` significa bloqueado), consumo por período en `user_quota_usage` con renovación automática y reservas transaccionales idempotentes (`quota_reservations` + `request_id`) compatibles con SQLite3 y MySQL/MariaDB.
- **Control de abuso y de coste:** límite de peticiones por visitante, tope global diario de gasto (opcional), registro de los tokens de cada llamada, límite de salida configurable desde `/admin/settings` (`deepseek_max_tokens`, por defecto `4096`) y reintento automático con `8192` tokens si una respuesta larga se corta por longitud.
- **Vídeo o imagen de demostración en el hero:** la landing presenta el título centrado sobre el bloque multimedia a todo el ancho útil (`1032px`) y soporta modo automático (vídeo o GIF en `public/media/`), etiqueta `<video>` HTML configurable desde `/admin/cms` (URL o selector/subida directa en `public/media/`, poster opcional, `preload`, `controls`, `autoplay`, `loop`, `muted`, `playsinline`), modo **Imagen / GIF (`<img>`)** con texto `alt` (y *fallback* automático a imagen si no hay vídeo) o hueco «Próximamente».
- **Centro de ayuda unificado y ayuda contextual:** Acceso único **Ayuda** en la barra superior con modal de 3 pestañas (*Sobre Promptiful*, *Prompt engineering* por 7 categorías y *Privacidad y uso de datos*), además de iconos `(i)` con tooltips flotantes en las preguntas dinámicas y en los paneles de administración (Analítica, Usuarios y Metodología).
- Landing page con CTAs unificados (*«Probar ahora»*, *«Acceder»* en cabecera/footer y *«Crear cuenta gratis»*), menú hamburguesa lateral en tablet/móvil, modo oscuro y diseño adaptable sin desbordamientos.

## Cómo funciona

| Ruta | Qué hace |
|---|---|
| `GET /` | Landing page con herramienta embebida (cuota dinámica de visitantes) y modal de acceso/registro |
| `GET /admin` | Área privada de la herramienta para usuarios registrados (protegida por `AuthFilter`) |
| `POST /admin/tour/complete` | Marca el recorrido guiado inicial como completado para el usuario autenticado |
| `GET /admin/profile` | Perfil del usuario autenticado: editar correo/contraseña y eliminar cuenta |
| `GET /admin/dashboard` | Dashboard resumen con KPIs y gráficos SVG de usuarios, analítica y metodología (`superadmin`) |
| `GET /admin/users` | Gestión de usuarios: crear (`user` / `superadmin`), editar y bloquear/desbloquear (`superadmin`) |
| `GET /admin/analytics` | Analítica de visitantes, tiempos de retorno y conversiones (`superadmin`) |
| `GET /admin/methodology` | Panel CRUD de categorías, modalidades, parámetros, reglas e IAs (`superadmin`) |
| `GET /admin/cms` | CMS de la landing: editar textos/ítems, activar/ocultar y reordenar secciones (`superadmin`) |
| `GET /admin/settings` | Panel de configuración persistente («Límites de uso y generaciones», `superadmin`) |
| `GET /logout` | Cierra la sesión del usuario y redirige a `/` |
| `GET /politica-cookies`, `politica-privacidad`, `aviso-legal` | Páginas legales públicas |
| `POST /api/generate` | Conversación con DeepSeek: devuelve preguntas o el prompt final |
| `GET /api/history`, `POST /api/history` | Historial del navegador (`add`, `get`, `update`, `delete`, `clear`) |
| `POST /api/analytics/track` | Registra Nivel 1 agregado (sin IDs) y Nivel 2 (`pf_aid`) solo con consentimiento |
| `POST /api/consent` | Registra decisión de cookies (`consent_logs`), actualiza `pf_consent` y gestiona `pf_aid` |
| `POST /api/auth/login`, `register`, `logout` | Endpoints JSON de autenticación protegidos por CSRF |

```
Api\Generate:  CSRF → límite de peticiones → cuota de prueba → tope de gasto
               → llamada a DeepSeek → validación del JSON → registro de tokens
```

- **La API de DeepSeek no tiene memoria**, así que el navegador guarda la conversación y la reenvía completa. El servidor la valida y le antepone el prompt de sistema.
- **Contrato JSON y metodología en base de datos:** `MethodologyService` y `PromptRules` leen de la BBDD (`prompt_categories`, `prompt_category_modalities`, `prompt_parameters`, `prompt_category_rules`, `ai_tools`, `prompt_category_ai_tools`) las categorías, modalidades, parámetros ordenados por `display_order`, reglas particulares y recomendaciones de IA. Entre el modelo y la interfaz se intercambian `questions` (con `apartado`, `pregunta`, `tipo` y `opciones`) o `final` (con los apartados de la categoría/modalidad detectada). Lo que no cumple el contrato se descarta.

## Estructura

```
app/
├── Config/Promptiful.php         Ajustes de Promptiful (se sobrescriben desde .env)
├── Controllers/
│   ├── Home.php                  Landing pública y páginas legales
│   ├── Admin.php                 Área privada /admin, perfil /admin/profile, dashboard, usuarios y analítica
│   ├── AdminMethodology.php      CRUD superadmin /admin/methodology
│   ├── AdminCms.php              CMS de secciones de la landing /admin/cms
│   ├── AdminSettings.php         Configuración persistente /admin/settings
│   └── Api/{Analytics,Auth,Consent,Generate,History}.php
├── Filters/AuthFilter.php        Protección de rutas privadas
├── Libraries/                    LandingCmsService, MethodologyService (acceso centralizado a metodología en BBDD), PromptRules, DeepSeekClient,
│                                 SettingsService, QuotaService, Visitor (pf_vid funcional), AnalyticsAid (pf_aid consentido), TrialQuota
├── Models/                       UserModel, LandingSectionModel, AppSettingModel, UserQuotaUsageModel, QuotaReservationModel, ConsentLogModel,
│                                 DailyAnalyticsModel, VisitorAnalyticsModel, HistoryModel, TrialUsageModel, ApiCallModel,
│                                 PromptCategoryModel, PromptCategoryModalityModel, PromptParameterModel,
│                                 PromptCategoryRuleModel, AiToolModel, PromptCategoryAiToolModel
├── Database/
│   ├── Migrations/               Tablas de uso, cuotas, reservas, analítica, usuarios, historial, CMS de landing y metodología oficial
│   └── Seeds/                    MethodologySeeder, LandingCmsSeeder (secciones iniciales de la portada)
└── Views/                        landing.php, admin/{dashboard,tool,profile,users,analytics,methodology,cms,settings}.php, legal/{cookies,privacy,notice}.php, partials/{tool_component,admin_topbar,help_modal,cookie_banner,landing_examples}.php
docs/                             Documentación técnica de metodología y correspondencia de parámetros
tests/unit/                       Pruebas unitarias PHPUnit (MethodologyTest, AdminMethodologyReorderTest, LandingExamplesTest, UserManagementAndProfileTest, QuotaSystemTest, HistoryLimitTest)
tests/e2e/                        Prueba de extremo a extremo (DeepSeek simulado + jsdom)
env                               Plantilla de configuración → copiar a .env
```

## Requisitos

- PHP 8.2 o superior con `intl`, `mbstring` y `curl`; y `mysqli` (producción) o `sqlite3` (pruebas).
- [Composer](https://getcomposer.org/).
- MySQL o MariaDB en producción.
- Una API key de DeepSeek.
- Node 20+ solo para las pruebas.

## Instalación

```bash
git clone <url-del-repositorio> promptiful
cd promptiful
composer install
cp env .env          # en Windows: copy env .env
# edita .env: app.baseURL, la base de datos y promptiful.deepseekApiKey
php spark migrate
php spark db:seed MethodologySeeder
php spark serve
```

Abre `http://localhost:8080/` (landing y prueba pública; tras acceder o registrarte entrarás en `/admin`). Para probar sin MySQL, en `.env` usa `database.default.DBDriver = SQLite3` y `database.default.database = promptiful.sqlite`.

## Vídeo de demostración

Copia los archivos a `public/media/` y la landing los usa sola:

| Archivo | Qué hace |
|---|---|
| `demo.mp4` | Vídeo principal (H.264), con controles. |
| `demo.webm` | Opcional: versión WebM. |
| `poster.jpg` | Opcional: imagen previa a la reproducción. |
| `demo.gif` | Alternativa: solo si no hay vídeo. |

Recomendado: 16:9 (por ejemplo, 1280×720), de 30 a 60 s, por debajo de 10 MB y sin depender del sonido (o con subtítulos). Un vídeo pesa menos y es más accesible que un GIF. Si es grande, mejor no subirlo al repositorio: ponlo directamente en el servidor o usa una plataforma de vídeo.

## Configuración

Todo se ajusta en `.env` con el prefijo `promptiful.` (los valores por defecto están en `app/Config/Promptiful.php`).

| Clave | Por defecto | Descripción |
|---|---|---|
| `deepseekApiKey` | — | API key de DeepSeek. Nunca la subas al repositorio. |
| `deepseekApiUrl` / `deepseekModel` | `https://api.deepseek.com/chat/completions` / `deepseek-chat` | Endpoint compatible con chat completions y modelo. |
| `temperature` / `maxTokens` | `0.7` / `4096` | Más baja = preguntas y prompts más estables. |
| `maxMessages` / `maxCharsMessage` | `20` / `12000` | Límites de la conversación que acepta el servidor. |
| `maxQuestionRounds` | `2` | Rondas de preguntas antes de forzar el prompt final. |
| `rateLimitRequests` / `rateLimitWindow` | `20` / `600` | Peticiones permitidas por visitante en esa ventana (segundos). |
| `trialPerVisitor` / `trialPerIp` | `5` / `15` | Consultas de prueba por navegador y por IP. |
| `trialWindowDays` | `30` | A los cuántos días caduca el contador de la prueba. |
| `anonHistoryMax` | `5` | Prompts guardados por navegador anónimo. |
| `dailyBudgetEur` | `0` | Tope global diario en euros (0 = desactivado). |
| `priceInputPer1M` / `priceOutputPer1M` | `0` / `0` | Precio por millón de tokens de entrada y salida: **ponlos tú** con el precio vigente; sin ellos el coste estimado es 0 y el tope no se activa. |
| `ipSalt` | derivada | Sal para guardar la IP solo como hash. Pon una aleatoria. |

## Despliegue

- Apunta el servidor web a la carpeta `public/` (por ejemplo, un subdominio). Es lo que recomienda CodeIgniter: así `app/`, `vendor/` y `.env` quedan fuera de la web.
- En `.env`: `CI_ENVIRONMENT = production`, `app.baseURL` con la URL pública y barra final, `cookie.secure = true` si usas HTTPS y los datos de MySQL.
- `php spark migrate` crea las tablas y `php spark db:seed LandingCmsSeeder` inicializa las secciones editables de la portada. `writable/` (y `public/media/` si subes archivos desde `/admin/cms`) deben ser escribibles por el servidor.
- **Hostings compartidos donde `php` apunta a `php-cgi` (error `The cli tool is not supported when running php-cgi`):** localiza y usa el binario `php-cli` del proveedor para ejecutar `spark`. Por ejemplo, **en hosting STRATO** *(ruta específica de Strato, puede variar en otros proveedores)*:
  ```bash
  ls -d /opt/RZphp*/bin/php-cli
  /opt/RZphp84/bin/php-cli spark migrate
  /opt/RZphp84/bin/php-cli spark db:seed LandingCmsSeeder
  ```
- Detrás de un proxy o CDN, configura `app.proxyIPs` para que la IP del visitante sea la real; si no, el límite por IP agrupará a todos los visitantes.
- Si no puedes cambiar el *document root*, se puede publicar el contenido de `public/` en la carpeta web y mover el resto fuera de ella, ajustando la ruta a `Paths.php` en `public/index.php`. Esa variante no está probada aquí.

## Seguridad y privacidad

**Implementado**

- La API key solo existe en el servidor. `.env` está en el `.gitignore`.
- Protección CSRF de CodeIgniter en todas las peticiones POST (el token llega en una cabecera y dura 24 h; pasado ese tiempo hay que recargar la página).
- El cliente no puede inyectar mensajes `system`; el servidor valida roles, longitudes, número de mensajes y la estructura del JSON del modelo.
- Límite de peticiones por visitante (throttler de CodeIgniter), tope de rondas de preguntas también en el servidor y tope global de gasto diario opcional.
- Identificación anónima con una cookie `HttpOnly` y `SameSite=Lax` de 128 bits aleatorios. **La IP se guarda solo como hash** (HMAC con sal), nunca en claro.
- El historial de un navegador solo es accesible con su cookie; las consultas a base de datos usan el constructor de consultas de CodeIgniter.
- La interfaz inserta el contenido del usuario o de la IA con `textContent`; `innerHTML` solo se usa con iconos SVG constantes.
- Contraseñas almacenadas con `password_hash(..., PASSWORD_DEFAULT)`, verificación con `password_verify()`, regeneración de sesión al autenticar y filtro `AuthFilter` en `/admin`.

**No implementado todavía**

- CAPTCHA y sistema de cobros / planes de pago.
- Cifrado de los historiales: se guardan en texto plano en la base de datos.
- Una prueba gratuita por IP puede esquivarse con una VPN; el tope global de gasto limita el daño, no lo impide.

**Privacidad:** los textos del usuario se envían a la API de DeepSeek. Hay que avisarlo en la política de privacidad y recomendar no introducir datos personales o confidenciales.

## Decisiones técnicas

- **CodeIgniter 4 en lugar de PHP simple.** Con cuentas, cuotas y un panel de administración en el horizonte, conviene apoyarse en un framework para lo delicado (CSRF, validación, migraciones, sesiones, límites de peticiones).
- **Una «consulta» es un prompt final generado.** Las rondas de preguntas no cuentan; regenerar sí, porque cuesta una llamada de salida larga.
- **El recomendador de IA lo deciden reglas, no el modelo.** DeepSeek solo indica el tipo de salida y si el prompt necesita fuentes; el orden sale de un catálogo propio con fecha de revisión visible.
- **Tipo de salida + instrucción de ejecución.** Surgió de un fallo real: con «Hazme un cartel para un concierto» el prompt producía una descripción del diseño en vez de la imagen.
- **Registro de cada llamada** (tokens y coste estimado): es la base del control de coste y de las futuras métricas.

## Pruebas

```bash
npm install
npm run test:e2e      # necesita PHP en el PATH (o PHP_BIN=ruta/a/php) y `composer install` hecho
```

La prueba arranca un DeepSeek simulado y la aplicación real con SQLite, abre la herramienta en jsdom y la maneja como una persona. Comprueba, entre otras cosas: el flujo de preguntas y prompt final, los badges, el recomendador, el consumo de la prueba (5 consultas y bloqueo a la sexta), la barra de prueba de la landing y el paso de la idea a la herramienta, el historial persistente y aislado por navegador, el rechazo sin token CSRF y el manejo de respuestas inválidas de la IA. Para no tocar tu configuración, usa un `.env` temporal y restaura el tuyo al terminar (si una ejecución se interrumpe, tu configuración queda en `.env.e2e-backup`: la prueba se niega a arrancar hasta que la restaures). Necesita libres los puertos 8765 y 8099.

## Estado y limitaciones

- La prueba de extremo a extremo y las pruebas manuales se han hecho con **SQLite**. Las migraciones y las consultas no se han ejecutado contra MySQL en este entorno.
- Existen pruebas unitarias con PHPUnit (`tests/unit/`), aunque no hay pruebas visuales automatizadas ni en varios navegadores.
- La llamada real a la API de DeepSeek no está cubierta por las pruebas (se simula); su comportamiento depende del modelo y puede variar entre ejecuciones.
- El catálogo de IAs (capacidades verificables y *afinidades* editoriales) es orientativo, y los parámetros `?q=` de cada web no son oficiales: conviene revisarlos periódicamente.
- Los historiales guardados con la versión anterior (ficheros JSON) no se migran.

## Hoja de ruta

1. **Fase 1 (esta):** migración a CodeIgniter 4, prueba gratuita de 5 consultas e historial anónimo.
2. **Fase 2:** registro con verificación de email, 20 consultas al mes, historial de 10 en base de datos e importación del historial anónimo.
3. **Fase 3:** panel de superadministrador con usuarios y métricas (embudo, uso, coste, abuso).
4. **Más adelante, solo si hay demanda:** plan de pago.

## Sobre el desarrollo

Proyecto desarrollado de forma iterativa con ayuda de un asistente de IA (Claude, de Anthropic). La evolución está resumida en [CHANGELOG.md](CHANGELOG.md).

## Licencia

Consulta el archivo [LICENSE](LICENSE).
