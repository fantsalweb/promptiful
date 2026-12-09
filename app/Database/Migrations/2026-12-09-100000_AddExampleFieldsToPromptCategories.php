<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddExampleFieldsToPromptCategories extends Migration
{
    public function up(): void
    {
        $fields = [];
        if (! $this->db->fieldExists('example_quote', 'prompt_categories')) {
            $fields['example_quote'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'description',
            ];
        }
        if (! $this->db->fieldExists('example_excerpt', 'prompt_categories')) {
            $fields['example_excerpt'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'example_quote',
            ];
        }

        if ($fields !== []) {
            $this->forge->addColumn('prompt_categories', $fields);
        }

        $defaults = [
            'text' => [
                'example_quote'   => 'Créame un post para mi blog sobre viajes por América',
                'example_excerpt' => '**Rol:** Periodista de viajes con 10 años de experiencia en Latinoamérica. **Contexto:** Blog low cost para jóvenes que preparan su primer viaje. **Tema:** Las 5 mejores rutas de un mes por América del Sur. **Instrucción:** Escribe el post completo, listo para publicar.',
            ],
            'image' => [
                'example_quote'   => 'Quiero una imagen sobre el descuento que voy a dar en Black Friday',
                'example_excerpt' => '**Sujeto:** Escena minimalista de producto con etiqueta "BLACK FRIDAY -40%". **Estilo:** Fotografía publicitaria de estudio, fondo oscuro mate. **Iluminación:** Luz de contorno cálida dorada. **Parámetros:** 16:9, fotorrealista, sin marcas de agua.',
            ],
            'video' => [
                'example_quote'   => 'Un vídeo corto de un dron sobrevolando montañas al amanecer',
                'example_excerpt' => '**Escena:** Picos nevados emergiendo entre nubes bajas al alba. **Movimiento de cámara:** Travelling aéreo fluido hacia adelante con ligero ascenso. **Iluminación:** Hora dorada cálida. **Parámetros:** 5 segundos, 24fps, calidad cinematográfica 4K.',
            ],
            'audio_music' => [
                'example_quote'   => 'Una canción lo-fi relajante para estudiar con lluvia de fondo',
                'example_excerpt' => '**Género:** Lo-fi hip hop instrumental ambiental. **Instrumentación:** Piano eléctrico Rhodes cálido, batería suave con textura de vinilo y lluvia sutil. **Tempo:** 75 BPM relajado, progresión repetitiva sin voz.',
            ],
            'data_sql' => [
                'example_quote'   => 'Tengo un CSV con las ventas del año y quiero sacar los productos más rentables por mes',
                'example_excerpt' => '**Contexto:** Registro anual de ventas de tienda online. **Columnas:** fecha, producto, categoria, unidades, precio, coste. **Objetivo:** Calcular ingresos, margen neto y top 5 mensual. **Salida:** Consulta SQL y tabla resumen sin valores nulos.',
            ],
            'code' => [
                'example_quote'   => 'Una función para validar un email',
                'example_excerpt' => '**Stack:** PHP 8.2 sin dependencias externas. **Objetivo:** Validar sintaxis RFC, longitud máxima y verificación opcional de registro MX. **Casos borde y pruebas:** Subdominios, caracteres Unicode e instrucciones de test unitario.',
            ],
            'project_app' => [
                'example_quote'   => 'Una app web de gestión de tareas para equipos pequeños',
                'example_excerpt' => '**Visión:** Tablero Kanban ágil para equipos de 3-10 personas. **Stack:** React, Tailwind CSS y estado local persistente. **Componentes clave:** Barra lateral, tarjetas arrastrables, modal de detalle y filtros por prioridad.',
            ],
        ];

        $builder = $this->db->table('prompt_categories');
        foreach ($defaults as $code => $data) {
            $row = $builder->where('code', $code)->get()->getRowArray();
            if ($row && empty($row['example_quote']) && empty($row['example_excerpt'])) {
                $builder->where('id', $row['id'])->update($data);
            }
        }
    }

    public function down(): void
    {
        foreach (['example_excerpt', 'example_quote'] as $col) {
            if ($this->db->fieldExists($col, 'prompt_categories')) {
                $this->forge->dropColumn('prompt_categories', $col);
            }
        }
    }
}
