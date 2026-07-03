<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::create(['name' => 'Home']);
        Page::create(['name' => 'Nosotros']);

        Page::create(['name' => 'Blog-notas']);
        Page::create(['name' => 'Blog-agenda']);
        Page::create(['name' => 'Blog-videos']);
        Page::create(['name' => 'Blog-academia']);
        Page::create(['name' => 'Contacto']);
        Page::create(['name' => 'Comparador']);
        Page::create(['name' => 'Cuenta-profesional']);

        // Productos 
        // Clientes
        Page::create(['name' => 'Inspiracion']);
        Page::create(['name' => 'Proyectos']);


        // ---------------------------------------------------------
        Page::create(['name' => 'Intra']);
        Page::create(['name' => 'Intra-mi_pefil']);
        Page::create(['name' => 'Intra-mis_proyectos']);
        Page::create(['name' => 'Intra-mis_descargas']);
        Page::create(['name' => 'Intra-favoritos']);
        Page::create(['name' => 'Intra-muestra']);
        Page::create(['name' => 'Carrito']);

        Page::create(['name' => 'Proyecto']);


    }
}
