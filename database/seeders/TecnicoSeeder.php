<?php

namespace Database\Seeders;

use App\Models\Tecnico;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TecnicoSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_ES');
        for ($i = 0; $i < 5; $i++) {
            Tecnico::create([
                'nombre' => $faker->name,
                 'especialidad' => $faker->jobTitle, 
                'telefono' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
            ]);
        }
    }
}



