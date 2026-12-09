<?php

namespace App\Database\Seeds;

use App\Models\PromptCategoryModel;
use CodeIgniter\Database\Seeder;

class PromptCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $model = new PromptCategoryModel();

        $rows = [
            [
                'code'                => 'text',
                'name'                => 'Texto',
                'description'         => 'Generación, redacción, síntesis y análisis textual basada en la fórmula oficial de ocho parámetros (material formativo de referencia, págs. 20-29).',
                'example_quote'       => 'Créame un post para mi blog sobre viajes por América',
                'example_excerpt'     => '**Rol:** Periodista de viajes con 10 años de experiencia en Latinoamérica. **Contexto:** Blog low cost para jóvenes que preparan su primer viaje. **Tema:** Las 5 mejores rutas de un mes por América del Sur. **Instrucción:** Escribe el post completo, listo para publicar.',
                'methodology_origin'  => 'course_reference',
                'methodology_version' => '1.0',
                'display_order'       => 1,
                'is_active'           => 1,
            ],
            [
                'code'                => 'image',
                'name'                => 'Imagen',
                'description'         => 'Generación y edición de imágenes basada en la estructura oficial de ocho parámetros visuales (material formativo de referencia, págs. 44-55).',
                'example_quote'       => 'Quiero una imagen sobre el descuento que voy a dar en Black Friday',
                'example_excerpt'     => '**Sujeto:** Escena minimalista de producto con etiqueta "BLACK FRIDAY -40%". **Estilo:** Fotografía publicitaria de estudio, fondo oscuro mate. **Iluminación:** Luz de contorno cálida dorada. **Parámetros:** 16:9, fotorrealista, sin marcas de agua.',
                'methodology_origin'  => 'course_reference',
                'methodology_version' => '1.0',
                'display_order'       => 2,
                'is_active'           => 1,
            ],
            [
                'code'                => 'video',
                'name'                => 'Vídeo',
                'description'         => 'Generación de escenas y secuencias audiovisuales basada en la estructura oficial de cinco parámetros temporales (material formativo de referencia, págs. 56-62).',
                'example_quote'       => 'Un vídeo corto de un dron sobrevolando montañas al amanecer',
                'example_excerpt'     => '**Escena:** Picos nevados emergiendo entre nubes bajas al alba. **Movimiento de cámara:** Travelling aéreo fluido hacia adelante con ligero ascenso. **Iluminación:** Hora dorada cálida. **Parámetros:** 5 segundos, 24fps, calidad cinematográfica 4K.',
                'methodology_origin'  => 'course_reference',
                'methodology_version' => '1.0',
                'display_order'       => 3,
                'is_active'           => 1,
            ],
            [
                'code'                => 'audio_music',
                'name'                => 'Audio/Música',
                'description'         => 'Generación sonora organizada en tres modalidades específicas: Música, Voz y Efectos de sonido.',
                'example_quote'       => 'Una canción lo-fi relajante para estudiar con lluvia de fondo',
                'example_excerpt'     => '**Género:** Lo-fi hip hop instrumental ambiental. **Instrumentación:** Piano eléctrico Rhodes cálido, batería suave con textura de vinilo y lluvia sutil. **Tempo:** 75 BPM relajado, progresión repetitiva sin voz.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 4,
                'is_active'           => 1,
            ],
            [
                'code'                => 'data_sql',
                'name'                => 'Datos/SQL',
                'description'         => 'Análisis de datos, generación y optimización de consultas SQL, limpieza y transformación con reglas estrictas de seguridad.',
                'example_quote'       => 'Tengo un CSV con las ventas del año y quiero sacar los productos más rentables por mes',
                'example_excerpt'     => '**Contexto:** Registro anual de ventas de tienda online. **Columnas:** fecha, producto, categoria, unidades, precio, coste. **Objetivo:** Calcular ingresos, margen neto y top 5 mensual. **Salida:** Consulta SQL y tabla resumen sin valores nulos.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 5,
                'is_active'           => 1,
            ],
            [
                'code'                => 'code',
                'name'                => 'Código',
                'description'         => 'Desarrollo, corrección, refactorización, pruebas y documentación de software con alcance y criterios de aceptación explícitos.',
                'example_quote'       => 'Una función para validar un email',
                'example_excerpt'     => '**Stack:** PHP 8.2 sin dependencias externas. **Objetivo:** Validar sintaxis RFC, longitud máxima y verificación opcional de registro MX. **Casos borde y pruebas:** Subdominios, caracteres Unicode e instrucciones de test unitario.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 6,
                'is_active'           => 1,
            ],
            [
                'code'                => 'project_app',
                'name'                => 'Proyecto/App',
                'description'         => 'Diseño funcional y técnico de aplicaciones, prototipos, SaaS y sistemas completos por fases verificables.',
                'example_quote'       => 'Una app web de gestión de tareas para equipos pequeños',
                'example_excerpt'     => '**Visión:** Tablero Kanban ágil para equipos de 3-10 personas. **Stack:** React, Tailwind CSS y estado local persistente. **Componentes clave:** Barra lateral, tarjetas arrastrables, modal de detalle y filtros por prioridad.',
                'methodology_origin'  => 'promptiful',
                'methodology_version' => '1.0',
                'display_order'       => 7,
                'is_active'           => 1,
            ],
        ];

        foreach ($rows as $row) {
            $existing = $model->where('code', $row['code'])->first();
            if ($existing) {
                $model->update($existing['id'], $row);
            } else {
                $model->insert($row);
            }
        }
    }
}
