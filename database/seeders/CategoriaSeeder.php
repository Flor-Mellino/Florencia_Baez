<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Electrónica',
            'Alimentos',
            'Ropa y Calzado',
            'Hogar y Muebles',
            'Papelería',
            'Juguetes',
        ];

        foreach ($categorias as $nombre) {
            Categoria::create(['nombre_categoria' => $nombre]);
        }
    }
}
