<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InstructorSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $now = now();
        $instructores = [];

        for ($i = 1; $i <= 10; $i++) {
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $userTag = Str::slug("{$firstName}.{$lastName}.{$i}");

            $instructores[] = [
                'Instruc_Nombres' => $firstName,
                'Instruc_Apellidos' => $lastName,
                'Instruc_Documento' => $faker->numerify('###########'),
                'Instruc_EmailInstitucional' => "{$userTag}@sena.edu.co",
                'Instruc_EmailAlternativo' => $faker->unique()->safeEmail(),
                'Instruc_Celular' => $faker->numerify('3#########'),
                'Instruc_Foto' => "instructor-{$i}.jpg",
                'Instruc_Estado' => $faker->numberBetween(0, 1),
                'Tipo_vinculacion_id' => $faker->numberBetween(1, 3),
                'area_id' => $faker->numberBetween(1, 3),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('instructor')->insert($instructores);
    }
}
