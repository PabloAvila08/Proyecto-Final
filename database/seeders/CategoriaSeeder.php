<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Alimentación',
            'Transporte',
            'Servicios',
            'Salud',
            'Entretenimiento',
            'Educación',
            'Hogar',
            'Otros',
        ];

        foreach ($categorias as $nombre) {
            Categoria::firstOrCreate(['clasificacion' => $nombre]);
        }
    }
}
