<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AmbienteSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $now = now();
        $ambientes = [];

        for ($i = 1; $i <= 10; $i++) {
            $ambientes[] = [
                'Ambien_Nombre' => "Ambiente {$i}",
                'Ambien_Capacidad' => (string) $faker->numberBetween(10, 80),
                'Ambien_Foto' => "ambiente-{$i}.jpg",
                'Ambien_Observaciones' => $faker->words(3, true),
                'Ambien_Estado' => $faker->numberBetween(0, 1),
                'Tipo_A_id' => $faker->numberBetween(1, 3),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('ambiente')->insert($ambientes);
    }
}
