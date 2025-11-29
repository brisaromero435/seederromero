<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estudiante; // IMPORTANTE

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        Estudiante::create([
            'nombre' => 'josefina',
            'edad' => 17,
            'curso' => '5to 3ra',
        ]);

        Estudiante::create([
            'nombre' => 'Valentina',
            'edad' => 16,
            'curso' => '4to 1ra',
        ]);
    }
}
