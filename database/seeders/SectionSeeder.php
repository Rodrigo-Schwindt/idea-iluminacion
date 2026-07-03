<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Home
        Section::create([
            'page_id' => 1,
            'section' => 'section_1'
        ]);
        Section::create([
            'page_id' => 1,
            'section' => 'section_2'
        ]);
        Section::create([
            'page_id' => 1,
            'section' => 'section_3'
        ]);
        Section::create([
            'page_id' => 1,
            'section' => 'section_4'
        ]);
        Section::create([
            'page_id' => 1,
            'section' => 'section_5'
        ]);
        Section::create([
            'page_id' => 1,
            'section' => 'section_6'
        ]);

        // Nosotros
        Section::create([
            'page_id' => 2,
            'section' => 'section_1'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_2'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_3'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_4'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_5'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_6'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_7'
        ]);
        Section::create([
            'page_id' => 2,
            'section' => 'section_8'
        ]);

        // Inspiracion
        Section::create([
            'page_id' => 3,
            'section' => 'section_1'
        ]);

        // Proyecto
        Section::create([
            'page_id' => 4,
            'section' => 'section_1'
        ]);

        // Blog notas
        Section::create([
            'page_id' => 5,
            'section' => 'section_1'
        ]);

        Section::create([
            'page_id' => 5,
            'section' => 'section_2'
        ]);

        // Blog agenda
        Section::create([
            'page_id' => 6,
            'section' => 'section_1'
        ]);

        Section::create([
            'page_id' => 6,
            'section' => 'section_2'
        ]);

        Section::create([
            'page_id' => 6,
            'section' => 'section_3'
        ]);

        Section::create([
            'page_id' => 6,
            'section' => 'section_4'
        ]);

        Section::create([
            'page_id' => 6,
            'section' => 'section_5'
        ]);

        // Blog videos
        Section::create([
            'page_id' => 7,
            'section' => 'section_1'
        ]);

        Section::create([
            'page_id' => 7,
            'section' => 'section_2'
        ]);


        // Blog academia
        Section::create([
            'page_id' => 8,
            'section' => 'section_1'
        ]);
        Section::create([
            'page_id' => 8,
            'section' => 'section_2'
        ]);
        Section::create([
            'page_id' => 8,
            'section' => 'section_3'
        ]);


        
        // Contacto
        Section::create([
            'page_id' => 9,
            'section' => 'section_1'
        ]);
        Section::create([
            'page_id' => 9,
            'section' => 'section_2'
        ]);
        Section::create([
            'page_id' => 9,
            'section' => 'section_3'
        ]);

        // Comparador
        Section::create([
            'page_id' => 10,
            'section' => 'section_1'
        ]);
        Section::create([
            'page_id' => 10,
            'section' => 'section_2'
        ]);

        // Solicita tu cuenta profesional
        Section::create([
            'page_id' => 11,
            'section' => 'section_1'
        ]);

        // Intra
        Section::create([
            'page_id' => 12,
            'section' => 'section_1'
        ]);

        // Intra mi perfil

        Section::create([
            'page_id' => 13,
            'section' => 'section_1'
        ]);
        Section::create([
            'page_id' => 13,
            'section' => 'section_2'
        ]);
        Section::create([
            'page_id' => 13,
            'section' => 'section_3'
        ]);
        Section::create([
            'page_id' => 13,
            'section' => 'section_4'
        ]);

        // Intra mis proyectos
        Section::create([
            'page_id' => 14,
            'section' => 'section_1'
        ]);

        // Intra mis descargar
        Section::create([
            'page_id' => 15,
            'section' => 'section_1'
        ]);

        // Intra Tableros
        Section::create([
            'page_id' => 16,
            'section' => 'section_1'
        ]);

        // Intra muestra 
        Section::create([
            'page_id' => 17,
            'section' => 'section_1'
        ]);

        // Carrito
        Section::create([
            'page_id' => 18,
            'section' => 'section_1'
        ]);
    }
}
