<style>
  dialog.help-dialog {
    border: 0; padding: 0; border-radius: 18px;
    width: min(760px, calc(100% - 24px));
    max-height: min(88dvh, 780px);
    background: var(--surface); color: var(--text);
    box-shadow: 0 12px 48px rgba(0,0,0,.42);
    display: flex; flex-direction: column; overflow: hidden;
  }
  dialog.help-dialog:not([open]) { display: none; }
  dialog.help-dialog::backdrop { background: rgba(32,33,36,.65); backdrop-filter: blur(2px); }

  .help-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 18px 24px 0; flex: none;
  }
  .help-head-title { margin: 0; font-size: 18px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
  .help-close {
    width: 34px; height: 34px; padding: 0; border-radius: 50%;
    border: 1px solid var(--line); background: var(--chip); color: var(--muted);
    font-size: 20px; line-height: 1; cursor: pointer; display: grid; place-items: center; flex: none;
  }
  .help-close:hover { color: var(--text); border-color: var(--muted); }

  .help-tabs {
    display: flex; gap: 6px; padding: 14px 24px 0; border-bottom: 1px solid var(--line);
    flex: none; overflow-x: auto; scrollbar-width: none;
  }
  .help-tabs::-webkit-scrollbar { display: none; }
  .help-tab {
    background: none; border: 0; border-bottom: 2px solid transparent; border-radius: 0;
    padding: 10px 14px; height: auto; font-size: 14px; font-weight: 500; color: var(--muted);
    cursor: pointer; white-space: nowrap; transition: color .15s, border-color .15s;
  }
  .help-tab:hover { color: var(--text); background: none; box-shadow: none; border-color: transparent; }
  .help-tab.active { color: var(--blue); border-bottom-color: var(--blue); }

  .help-body {
    padding: 24px; overflow-y: auto; text-align: left; font-size: 14.5px; line-height: 1.6;
  }
  .help-panel[hidden] { display: none; }
  .help-body h3.help-main-title { margin: 0 0 12px; font-size: 20px; font-weight: 500; line-height: 1.3; }
  .help-body h4 { margin: 20px 0 10px; font-size: 15px; font-weight: 500; color: var(--text); }
  .help-body p { margin: 0 0 12px; color: var(--text); }
  .help-body p.muted { color: var(--muted); }
  .help-body ul, .help-body ol { margin: 0 0 14px; padding-left: 20px; }
  .help-body li { margin-bottom: 8px; }

  .help-steps {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 12px 0 18px;
    list-style: none; padding: 0 !important;
  }
  .help-step {
    background: var(--chip); border: 1px solid var(--line); border-radius: 12px; padding: 14px;
  }
  .help-step strong { display: block; margin-bottom: 4px; font-size: 14px; color: var(--text); }
  .help-step span { font-size: 13px; color: var(--muted); line-height: 1.45; display: block; }

  .help-note {
    background: var(--chip); border-left: 3px solid var(--blue); border-radius: 0 10px 10px 0;
    padding: 12px 14px; font-size: 13.5px; color: var(--muted); margin: 14px 0 0;
  }

  /* Selector de categorías en Pestaña 2 */
  .help-cat-bar {
    display: flex; flex-wrap: wrap; gap: 6px; margin: 16px 0 14px;
  }
  .help-cat-btn {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; height: auto;
    border-radius: 999px; border: 1px solid var(--line); background: var(--chip);
    color: var(--text); font-size: 13px; font-weight: 500; cursor: pointer; transition: all .15s;
  }
  .help-cat-btn:hover { border-color: var(--blue); }
  .help-cat-btn.active {
    background: var(--blue); border-color: var(--blue); color: #fff;
  }
  .help-cat-tools { font-size: 13px; color: var(--muted); margin: 0 0 12px; }

  /* Acordeones de parámetros */
  .help-params { display: grid; gap: 8px; }
  .help-param {
    background: var(--chip); border: 1px solid var(--line); border-radius: 12px; padding: 0 14px;
  }
  .help-param summary {
    padding: 12px 0; font-size: 14.5px; font-weight: 500; cursor: pointer; list-style: none;
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
  }
  .help-param summary::-webkit-details-marker { display: none; }
  .help-param summary::after { content: "+"; font-size: 18px; color: var(--muted); line-height: 1; }
  .help-param[open] summary::after { content: "−"; }
  .help-param-body { padding: 0 0 14px; border-top: 1px solid var(--line); margin-top: 2px; padding-top: 10px; }
  .help-param-body p { margin: 0 0 8px; font-size: 13.5px; }
  .help-param-body p:last-child { margin-bottom: 0; }
  .help-param-ex {
    background: var(--surface); border-left: 3px solid var(--blue); border-radius: 6px;
    padding: 8px 12px; font-size: 13px; color: var(--text); margin-top: 8px;
  }

  .help-foot {
    padding: 12px 24px 18px; border-top: 1px solid var(--line); display: flex; justify-content: flex-end; flex: none;
  }

  @media (max-width: 640px) {
    .help-head { padding: 14px 16px 0; }
    .help-tabs { padding: 10px 16px 0; }
    .help-body { padding: 18px 16px; }
    .help-steps { grid-template-columns: 1fr; }
    .help-foot { padding: 12px 16px 14px; }
  }
</style>

<dialog class="pf-dialog help-dialog" id="helpDialog" aria-labelledby="helpTitle">
  <div class="help-head">
    <h2 class="help-head-title" id="helpTitle">Centro de ayuda</h2>
    <button type="button" class="help-close" id="helpCloseX" aria-label="Cerrar">&times;</button>
  </div>

  <div class="help-tabs" role="tablist" aria-label="Secciones de ayuda">
    <button type="button" class="help-tab active" role="tab" aria-selected="true" data-help-tab="about">Sobre Promptiful</button>
    <button type="button" class="help-tab" role="tab" aria-selected="false" data-help-tab="pe">Prompt engineering</button>
    <button type="button" class="help-tab" role="tab" aria-selected="false" data-help-tab="privacy">Privacidad y uso de datos</button>
  </div>

  <div class="help-body">
    <!-- Pestaña 1: Sobre Promptiful -->
    <section class="help-panel" data-help-panel="about">
      <h3 class="help-main-title">Tus ideas, convertidas en prompts profesionales</h3>
      <p>Promptiful transforma tus ideas en instrucciones claras, completas y bien estructuradas para trabajar con inteligencia artificial.</p>
      <p>No necesitas conocer técnicas de prompt engineering ni saber cómo hablarle a una IA. Explica lo que quieres conseguir con tus propias palabras y Promptiful te ayudará a convertirlo en un prompt preparado para utilizarlo en la herramienta que prefieras.</p>

      <h4>¿Cómo funciona?</h4>
      <ol class="help-steps">
        <li class="help-step">
          <strong>1. Cuéntale tu idea.</strong>
          <span>Escribe lo que necesitas, aunque sea una petición sencilla o poco definida.</span>
        </li>
        <li class="help-step">
          <strong>2. Responde algunas preguntas.</strong>
          <span>Promptiful analizará tu petición y, si necesita más información, te hará preguntas breves para concretar el resultado. Puedes responderlas u omitirlas.</span>
        </li>
        <li class="help-step">
          <strong>3. Revisa tu prompt.</strong>
          <span>Recibirás una instrucción estructurada y adaptada al tipo de contenido que quieres crear. Podrás editarla, copiarla o utilizarla en la herramienta de IA que prefieras.</span>
        </li>
      </ol>

      <h4>¿Qué puedes crear?</h4>
      <ul>
        <li><strong>Texto:</strong> artículos, publicaciones, informes, correos y análisis.</li>
        <li><strong>Imágenes:</strong> composiciones, estilos visuales, escenas y descripciones.</li>
        <li><strong>Vídeos:</strong> escenas, secuencias, movimientos de cámara y propuestas audiovisuales.</li>
        <li><strong>Audio y música:</strong> canciones, locuciones, efectos de sonido y composiciones.</li>
        <li><strong>Datos y SQL:</strong> consultas, análisis y transformación de datos.</li>
        <li><strong>Código:</strong> funciones, componentes, scripts y soluciones de programación.</li>
        <li><strong>Proyectos y aplicaciones:</strong> especificaciones, funcionalidades y propuestas de desarrollo.</li>
      </ul>

      <p>Promptiful no sustituye a ChatGPT, Claude, Gemini ni a las demás herramientas de IA. Su función es ayudarte a preparar mejores instrucciones para obtener resultados más útiles de ellas.</p>

      <div class="help-note">
        <strong>Nota de privacidad:</strong> Las peticiones se envían al servicio de inteligencia artificial DeepSeek para generar los prompts. Evita introducir contraseñas, datos personales o información confidencial.
      </div>
    </section>

    <!-- Pestaña 2: Prompt engineering -->
    <section class="help-panel" data-help-panel="pe" hidden>
      <h3 class="help-main-title">Aprende a construir mejores prompts</h3>
      <p>El prompt engineering o ingeniería de prompts es la técnica de diseñar y mejorar las instrucciones que damos a una inteligencia artificial para conseguir resultados más precisos, útiles y ajustados a nuestras necesidades.</p>
      <p>Una petición sencilla deja muchas decisiones en manos de la IA. Una instrucción bien construida aporta información sobre el objetivo, el contexto, el formato y las condiciones que debe cumplir el resultado.</p>
      <p class="muted">Promptiful analiza tu petición y construye una estructura adaptada al tipo de contenido que quieres generar. No necesita las mismas instrucciones una imagen que un artículo, una canción, una consulta SQL o una aplicación.</p>

      <div class="help-cat-bar" id="helpCatBar" role="tablist" aria-label="Categorías de prompts"></div>
      <p class="help-cat-tools" id="helpCatTools"></p>
      <div class="help-params" id="helpParams"></div>
    </section>

    <!-- Pestaña 3: Privacidad y uso de datos -->
    <section class="help-panel" data-help-panel="privacy" hidden>
      <h3 class="help-main-title">Privacidad y uso de datos</h3>
      <p>Antes de utilizar la herramienta, conviene saber cómo viaja y se gestiona la información que introduces en Promptiful:</p>
      <ul>
        <li><strong>Procesamiento con DeepSeek:</strong> Las peticiones y respuestas que escribes en el generador se envían a la API de DeepSeek para formular preguntas y construir el prompt final. Por ello, evita incluir contraseñas, datos personales o información confidencial.</li>
        <li><strong>Historial en el navegador:</strong> Los prompts generados se guardan en la base de datos del servidor asociados a una cookie técnica anónima (<code>HttpOnly</code>, <code>SameSite=Lax</code>) para que puedas recuperarlos, renombrarlos o marcarlos como favoritos. Desde el panel lateral puedes borrar entradas concretas o vaciar todo tu historial.</li>
        <li><strong>Control de uso y seguridad:</strong> Para gestionar las cuotas de prueba gratuita y evitar abusos, el sistema registra las consultas realizadas utilizando tu identificador de cookie y un resumen criptográfico (hash con sal) de la dirección IP, nunca la IP en claro.</li>
        <li><strong>Cuentas de usuario:</strong> Si decides crear una cuenta para acceder al panel privado, tu correo electrónico se guarda para identificarte y tu contraseña se almacena cifrada mediante hash seguro (<code>PASSWORD_DEFAULT</code>), nunca en texto plano.</li>
      </ul>
      <div class="help-note">
        Los textos de los historiales se almacenan sin cifrado adicional en la base de datos del proyecto. Tenlo en cuenta y no guardes información sensible en tus prompts.
      </div>
    </section>
  </div>

  <div class="help-foot">
    <button type="button" class="primary" id="helpClose">Cerrar</button>
  </div>
</dialog>

<script>
(() => {
  const dlg = document.getElementById('helpDialog');
  if (!dlg) return;

  const GUIDE_DATA = {
    texto: {
      label: 'Texto', icon: '📝', tools: 'ChatGPT, Claude, Gemini',
      params: [
        {
          name: 'Rol / Persona',
          what: 'Define el perfil profesional, especialidad o papel que debe adoptar la inteligencia artificial para realizar la tarea.',
          why: 'Orienta el vocabulario, el criterio y el enfoque de la respuesta hacia un nivel de experto concreto.',
          example: 'Actúa como una periodista especializada en viajes por Latinoamérica, con 10 años de experiencia.',
        },
        {
          name: 'Objetivo principal',
          what: 'Explica qué debe producir exactamente la IA y cuál es la meta concreta del contenido.',
          why: 'Evita respuestas ambiguas al dejar claro desde el inicio qué resultado esperas obtener.',
          example: 'Escribe un artículo práctico sobre cinco rutas para recorrer América del Sur en un mes.',
        },
        {
          name: 'Contexto',
          what: 'Describe la situación de partida, el entorno de publicación y la finalidad del texto.',
          why: 'Cuanto más contexto recibe la IA, menos tiene que adivinar sobre tus circunstancias o necesidades.',
          example: 'El artículo es para un blog de viajes económicos pensado para lectores que organizan su primer gran viaje.',
        },
        {
          name: 'Tono y estilo',
          what: 'Define cómo debe expresarse la IA: formal, cercano, técnico, divulgativo, divertido, persuasivo, etc.',
          why: 'Asegura que el texto conecte con tu audiencia y mantenga una voz coherente de principio a fin.',
          example: 'Utiliza un tono cercano, entusiasta y práctico, sin emplear lenguaje técnico.',
        },
        {
          name: 'Estructura / Formato',
          what: 'Indica cómo debe organizarse y presentarse el resultado: apartados, listas, tablas o extensión aproximada.',
          why: 'Te entrega el contenido con la disposición exacta que necesitas para leerlo o publicarlo sin maquetar desde cero.',
          example: 'Incluye un título, una introducción breve, cinco apartados con subtítulos y una conclusión. Entre 800 y 1.000 palabras.',
        },
        {
          name: 'Público lector',
          what: 'Especifica quién va a leer el texto final, su nivel de conocimiento y sus intereses.',
          why: 'Permite ajustar la profundidad de las explicaciones y elegir ejemplos que realmente entienda tu audiencia.',
          example: 'Jóvenes españoles de entre 20 y 30 años con presupuesto ajustado.',
        },
        {
          name: 'Restricciones',
          what: 'Establece los límites, condiciones y elementos que la IA debe respetar o evitar.',
          why: 'Previene errores habituales, datos inventados, relleno innecesario o enfoques no deseados.',
          example: 'No inventes precios ni datos de vuelos, evita tópicos como «paraíso terrenal» y no superes las 1.000 palabras.',
        },
        {
          name: 'Ejemplos',
          what: 'Proporciona una muestra breve del resultado esperado para guiar el estilo o la estructura.',
          why: 'Imitar una referencia concreta es la forma más rápida de que la IA acierte con el formato que tienes en mente.',
          example: 'Un titular como «Perú en 10 días: la ruta que me cambió la forma de viajar».',
        },
        {
          name: 'Instrucción directa',
          what: 'Es la orden final que indica a la IA qué debe hacer y qué resultado concreto debe entregar.',
          why: 'Garantiza que la IA genere el texto definitivo en lugar de devolverte un simple esquema o resumen.',
          example: 'Escribe directamente el artículo completo, listo para publicar. No lo resumas ni expliques el proceso.',
        },
      ],
    },
    imagen: {
      label: 'Imagen', icon: '🎨', tools: 'Midjourney, Flux, Nano Banana, Whisk',
      params: [
        {
          name: 'Sujeto principal',
          what: 'Describe el protagonista central de la escena, sus rasgos, pose o acción.',
          why: 'Centra la atención del generador visual en lo más importante de la imagen sin dispersarse.',
          example: 'Un frasco minimalista de perfume de cristal ámbar sobre una piedra volcánica negra.',
        },
        {
          name: 'Estilo artístico / fotográfico',
          what: 'Define el acabado visual: fotografía de estudio, ilustración 3D, acuarela, vector plano, cine analógico, etc.',
          why: 'Determina por completo la estética general y evita resultados genéricos o artificiales.',
          example: 'Fotografía publicitaria de producto de lujo, lente macro de 85 mm, alta nitidez.',
        },
        {
          name: 'Composición / Encuadre',
          what: 'Indica la distancia, el ángulo de cámara y la distribución de los elementos en el lienzo.',
          why: 'Controla si la imagen será un plano detalle, un gran angular o tendrá espacio libre para añadir textos después.',
          example: 'Plano medio ligeramente contrapicado, sujeto centrado con aire limpio en la parte superior.',
        },
        {
          name: 'Iluminación',
          what: 'Especifica el tipo de luz, su dirección, intensidad y el ambiente que crea.',
          why: 'La luz aporta volumen, realismo y emoción; cambia por completo la sensación que transmite la escena.',
          example: 'Luz cálida lateral de hora dorada creando reflejos suaves y sombras alargadas.',
        },
        {
          name: 'Paleta de color',
          what: 'Enumera los tonos dominantes y colores de acento de la imagen.',
          why: 'Mantiene coherencia visual con tu marca o con la atmósfera que buscas transmitir.',
          example: 'Tonos negros mate, dorados cálidos y reflejos ámbar sobre fondo neutro.',
        },
        {
          name: 'Relación de aspecto',
          what: 'Es la proporción entre el ancho y el alto de la imagen.',
          why: 'Adapta el encuadre al lugar donde la publicarás (redes verticales, banners horizontales o formato cuadrado).',
          example: 'Formato horizontal panorámico 16:9 para cabecera web (o 9:16 para historias verticales).',
        },
        {
          name: 'Elementos a evitar (prompt negativo)',
          what: 'Lista los defectos visuales o elementos que el modelo debe excluir.',
          why: 'Reduce fallos comunes como manos deformadas, textos ilegibles, marcas de agua o ruido visual.',
          example: 'Sin texto borroso, sin marcas de agua, sin elementos duplicados ni fondos recargados.',
        },
        {
          name: 'Prompt continuo listo para pegar',
          what: 'Reúne la descripción visual completa en un solo bloque optimizado para generadores de imagen.',
          why: 'Te permite copiar y pegar directamente en Midjourney o Flux sin tener que unir fragmentos sueltos.',
          example: 'Bloque único en inglés o español con todos los detalles visuales y parámetros técnicos integrados.',
        },
      ],
    },
    video: {
      label: 'Vídeo', icon: '🎬', tools: 'Google Flow, Veo, Sora, Runway',
      params: [
        {
          name: 'Escena inicial',
          what: 'Describe el punto de partida visual del clip: entorno, luz y elementos presentes en el primer segundo.',
          why: 'Fija el escenario base para que el modelo de vídeo genere una secuencia coherente desde el inicio.',
          example: 'Picos de montaña cubiertos de nieve emergiendo entre un mar de nubes bajas al amanecer.',
        },
        {
          name: 'Acción / Movimiento',
          what: 'Detalla qué ocurre o qué se transforma dentro de la toma a lo largo del clip.',
          why: 'Evita vídeos estáticos dando instrucciones claras de movimiento físico y natural.',
          example: 'La niebla se desplaza suavemente entre los valles mientras el sol comienza a iluminar las cumbres.',
        },
        {
          name: 'Movimiento de cámara',
          what: 'Indica cómo se mueve la cámara virtual: paneo, travelling, zoom lento, plano orbital o dron.',
          why: 'Aporta dinamismo cinematográfico y dirige la mirada del espectador.',
          example: 'Travelling aéreo fluido con dron avanzando hacia adelante y elevándose suavemente.',
        },
        {
          name: 'Duración / Ritmo',
          what: 'Establece la velocidad de la acción (tiempo real, cámara lenta) y la duración aproximada de la toma.',
          why: 'Ayuda a controlar que el movimiento no sea demasiado brusco ni apresurado.',
          example: 'Secuencia pausada y fluida de 5 segundos a 24 fotogramas por segundo.',
        },
        {
          name: 'Estilo visual',
          what: 'Define la estética cinematográfica, el realismo o el tratamiento de color del vídeo.',
          why: 'Unifica el aspecto visual para que parezca cine real, animación 3D o estilo documental.',
          example: 'Estética cinematográfica naturalista en 4K, colores orgánicos de alto rango dinámico.',
        },
        {
          name: 'Iluminación',
          what: 'Describe la luz de la escena y cómo interactúa con el movimiento.',
          why: 'Mantiene la continuidad lumínica mientras la cámara y los sujetos se desplazan.',
          example: 'Luz cálida rasante de amanecer con destellos suaves en la lente.',
        },
        {
          name: 'Consistencia de personaje',
          what: 'Fija rasgos invariables de personas u objetos clave para que no cambien de aspecto durante el plano.',
          why: 'Previene deformaciones o cambios inesperados de ropa y rostro entre fotogramas.',
          example: 'El excursionista lleva siempre chaqueta roja impermeable y mochila gris oscura.',
        },
        {
          name: 'Prompt continuo listo para pegar',
          what: 'Condensa toda la escena y el movimiento en una sola descripción directa para el generador de vídeo.',
          why: 'Te permite lanzarlo al instante en Veo, Sora o Runway sin pasos intermedios.',
          example: 'Párrafo continuo describiendo toma, cámara, luz y ritmo en orden natural.',
        },
      ],
    },
    audio: {
      label: 'Audio y música', icon: '🎵', tools: 'ElevenLabs, Suno, Flow Music',
      params: [
        {
          name: 'Tipo (Voz / Música / SFX)',
          what: 'Aclara si necesitas una canción completa, una locución hablada o un efecto de sonido concreto.',
          why: 'Cada tipo de audio requiere parámetros muy distintos de duración, ritmo y claridad.',
          example: 'Pista musical instrumental ambiental para estudiar sin distracciones.',
        },
        {
          name: 'Género o emoción',
          what: 'Define el estilo musical o el sentimiento que debe transmitir el audio o la voz.',
          why: 'Guía la armonía, la energía y la expresividad de la composición.',
          example: 'Lo-fi hip hop nostálgico, cálido y relajante.',
        },
        {
          name: 'Tempo o velocidad',
          what: 'Indica las pulsaciones por minuto (BPM) en música o el ritmo de lectura en una locución.',
          why: 'Controla si el resultado será enérgico y rápido o pausado y tranquilo.',
          example: 'Tempo lento y constante de 75 BPM.',
        },
        {
          name: 'Instrumentación / Timbre vocal',
          what: 'Detalla los instrumentos que suenan o las características de la voz (grave, cálida, juvenil, etc.).',
          why: 'Define la textura sonora exacta y evita mezclas saturadas o voces poco naturales.',
          example: 'Piano eléctrico Rhodes suave, batería con textura de vinilo y lluvia sutil de fondo.',
        },
        {
          name: 'Estructura temporal',
          what: 'Organiza cómo evoluciona el audio en el tiempo: introducción, desarrollo, estribillo o pausas.',
          why: 'Consigue transiciones limpias y evita cortes bruscos o repeticiones monótonas.',
          example: 'Introducción suave de 10 segundos con lluvia, entrada gradual del piano y cierre en fade out.',
        },
      ],
    },
    datos: {
      label: 'Datos y SQL', icon: '📊', tools: 'Gemini, ChatGPT, Claude, SQL/BI',
      params: [
        {
          name: 'Contexto del dataset',
          what: 'Explica de dónde proceden los datos, qué representan y para qué negocio o proyecto se analizan.',
          why: 'Ayuda a la IA a interpretar correctamente el significado real de cada cifra o registro.',
          example: 'Registros de pedidos mensuales de una tienda online durante el último año.',
        },
        {
          name: 'Esquema / Columnas de entrada',
          what: 'Enumera los nombres de las tablas o columnas disponibles y el tipo de dato que contiene cada una.',
          why: 'Evita que la IA invente nombres de campos inexistentes al escribir consultas o fórmulas.',
          example: 'Tabla ventas con columnas: id_pedido, fecha, cliente_id, categoria, total_eur.',
        },
        {
          name: 'Objetivo del análisis / limpieza',
          what: 'Especifica qué cálculo, cruce, limpieza de errores o métrica concreta quieres obtener.',
          why: 'Dirige la lógica de agrupación, filtrado o transformación hacia el resultado exacto.',
          example: 'Calcular el ticket medio mensual por categoría excluyendo pedidos cancelados.',
        },
        {
          name: 'Formato de salida',
          what: 'Define en qué lenguaje o formato quieres recibir la solución (SQL, Python, fórmula Excel, tabla CSV).',
          why: 'Entrega código o resultados listos para ejecutar en tu motor o herramienta sin adaptaciones.',
          example: 'Consulta SQL compatible con MySQL 8, comentada paso a paso.',
        },
        {
          name: 'Reglas de validación',
          what: 'Indica cómo comprobar que los cálculos son correctos y cómo tratar valores nulos o duplicados.',
          why: 'Reduce errores silenciosos en totales, divisiones por cero o fechas mal formateadas.',
          example: 'Ignorar filas con total_eur nulo y comprobar que la suma parcial coincida con el total global.',
        },
      ],
    },
    codigo: {
      label: 'Código', icon: '💻', tools: 'Cursor, Gemini CLI, Antigravity, GitHub Copilot',
      params: [
        {
          name: 'Lenguaje y versión',
          what: 'Especifica el lenguaje de programación, framework y versión exacta del proyecto.',
          why: 'Evita sintaxis obsoleta o funciones que no existen en tu entorno.',
          example: 'PHP 8.2 con tipado estricto sobre CodeIgniter 4.7.',
        },
        {
          name: 'Contexto / Entorno',
          what: 'Explica dónde se integrará el código y qué arquitectura o librerías ya existen.',
          why: 'Permite que la solución encaje con el estilo y las convenciones de tu proyecto.',
          example: 'Función auxiliar dentro de una librería de validación sin dependencias externas.',
        },
        {
          name: 'Entrada esperada',
          what: 'Describe qué parámetros, tipos de datos o formatos recibe la función o componente.',
          why: 'Garantiza contratos claros y evita errores de tipos al invocar el código.',
          example: 'Recibe una cadena de texto con la dirección de correo electrónico a validar.',
        },
        {
          name: 'Lógica / Requisitos',
          what: 'Detalla paso a paso qué debe hacer el código y qué resultado debe devolver.',
          why: 'Traduce tu necesidad funcional en reglas precisas de implementación.',
          example: 'Comprobar formato válido RFC, longitud máxima de 191 caracteres y devolver booleano.',
        },
        {
          name: 'Manejo de errores',
          what: 'Indica cómo reaccionar ante entradas inválidas, excepciones o fallos externos.',
          why: 'Produce código robusto que no se rompe en producción ante datos inesperados.',
          example: 'Devolver false si la cadena está vacía o supera la longitud permitida sin lanzar excepciones.',
        },
        {
          name: 'Restricciones de rendimiento',
          what: 'Marca límites de complejidad, memoria, consultas o librerías prohibidas.',
          why: 'Evita soluciones pesadas o acopladas a paquetes innecesarios.',
          example: 'Ejecución en memoria sin llamadas de red ni consultas DNS externas.',
        },
        {
          name: 'Casos de prueba',
          what: 'Define ejemplos válidos, inválidos y casos límite que el código debe superar.',
          why: 'Facilita verificar que la implementación funciona en escenarios reales y extremos.',
          example: 'Probar subdominios, alias con símbolo +, espacios accidentales y cadenas vacías.',
        },
      ],
    },
    proyecto: {
      label: 'Proyecto / Aplicación', icon: '🚀', tools: 'Google Stitch, v0, Antigravity',
      params: [
        {
          name: 'Visión del producto',
          what: 'Resume qué problema resuelve la aplicación, para quién está pensada y cuál es su propuesta principal.',
          why: 'Da coherencia global a todas las pantallas y decisiones de diseño.',
          example: 'Aplicación web minimalista para que equipos pequeños organicen tareas semanales sin configuraciones complejas.',
        },
        {
          name: 'Arquitectura UI / Secciones',
          what: 'Describe las páginas, vistas principales y estructura de navegación de la interfaz.',
          why: 'Organiza el diseño antes de escribir código, evitando pantallas desordenadas.',
          example: 'Cabecera fija, barra lateral colapsable de proyectos y área central con tablero de tareas.',
        },
        {
          name: 'Sistema de diseño',
          what: 'Fija la estética visual: paleta de colores, modo claro/oscuro, tipografía y estilo de componentes.',
          why: 'Asegura que toda la aplicación tenga un acabado profesional y uniforme.',
          example: 'Estilo limpio tipo SaaS moderno, modo oscuro por defecto y botones principales en azul.',
        },
        {
          name: 'Funcionalidades clave',
          what: 'Enumera las acciones concretas que el usuario podrá realizar en la primera versión.',
          why: 'Prioriza lo esencial y evita que la IA añada características innecesarias.',
          example: 'Crear tareas, asignar prioridad, mover entre columnas y filtrar por estado.',
        },
        {
          name: 'Flujo de usuario',
          what: 'Explica el recorrido paso a paso desde que la persona entra hasta que completa su objetivo.',
          why: 'Detecta pantallas o estados intermedios importantes (cargas, errores, confirmaciones).',
          example: 'El usuario entra, crea su primer tablero con un clic y añade tarjetas directamente en línea.',
        },
        {
          name: 'Preparación para backend',
          what: 'Define qué datos deben persistir, modelos básicos o integraciones necesarias.',
          why: 'Prepara la interfaz y la estructura de datos para conectarse fácilmente a una API o base de datos.',
          example: 'Separar los datos de tareas en JSON listo para persistir vía API REST.',
        },
      ],
    },
  };

  // Pestañas principales del modal
  const tabs = dlg.querySelectorAll('.help-tab');
  const panels = dlg.querySelectorAll('.help-panel');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = tab.dataset.helpTab;
      tabs.forEach(t => {
        const active = t === tab;
        t.classList.toggle('active', active);
        t.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      panels.forEach(p => {
        p.hidden = p.dataset.helpPanel !== target;
      });
    });
  });

  // Botón de cierre superior (X)
  document.getElementById('helpCloseX')?.addEventListener('click', () => dlg.close());

  // Navegación por categorías en Pestaña 2
  const catBar = document.getElementById('helpCatBar');
  const catTools = document.getElementById('helpCatTools');
  const paramsWrap = document.getElementById('helpParams');

  function renderCategory(key) {
    const cat = GUIDE_DATA[key];
    if (!cat || !catBar || !paramsWrap) return;

    catBar.querySelectorAll('.help-cat-btn').forEach(btn => {
      const active = btn.dataset.cat === key;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    if (catTools) {
      catTools.textContent = `Herramientas habituales: ${cat.tools}`;
    }

    paramsWrap.replaceChildren();
    cat.params.forEach((p, idx) => {
      const det = document.createElement('details');
      det.className = 'help-param';
      if (idx === 0) det.open = true;

      const sum = document.createElement('summary');
      sum.textContent = p.name;

      const body = document.createElement('div');
      body.className = 'help-param-body';

      const pWhat = document.createElement('p');
      const sWhat = document.createElement('strong');
      sWhat.textContent = 'Qué es: ';
      pWhat.append(sWhat, document.createTextNode(p.what));

      const pWhy = document.createElement('p');
      const sWhy = document.createElement('strong');
      sWhy.textContent = 'Para qué sirve: ';
      pWhy.append(sWhy, document.createTextNode(p.why));

      const pEx = document.createElement('div');
      pEx.className = 'help-param-ex';
      const sEx = document.createElement('strong');
      sEx.textContent = 'Ejemplo: ';
      pEx.append(sEx, document.createTextNode(p.example));

      body.append(pWhat, pWhy, pEx);
      det.append(sum, body);
      paramsWrap.append(det);
    });
  }

  if (catBar) {
    Object.entries(GUIDE_DATA).forEach(([key, cat]) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'help-cat-btn';
      btn.dataset.cat = key;
      btn.setAttribute('role', 'tab');
      btn.setAttribute('aria-selected', 'false');
      btn.textContent = `${cat.icon} ${cat.label}`;
      btn.addEventListener('click', () => renderCategory(key));
      catBar.append(btn);
    });
    renderCategory('texto');
  }
})();
</script>
