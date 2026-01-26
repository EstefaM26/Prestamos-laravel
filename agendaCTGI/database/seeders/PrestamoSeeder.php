<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrestamoSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $instructorIds = DB::table('instructor')->pluck('id')->all();
        $ambienteIds = DB::table('ambiente')->pluck('id')->all();

        if (empty($instructorIds) || empty($ambienteIds)) {
            return;
        }

        $faker = Faker::create();
        $cantidad = min(count($instructorIds), count($ambienteIds));

        shuffle($instructorIds);
        shuffle($ambienteIds);

        $registros = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $fechaPrestamo = $faker->dateTimeBetween('-7 days', 'now');

            $registros[] = [
                'instructor_id' => $instructorIds[$i],
                'ambiente_id' => $ambienteIds[$i],
                'observacion' => $faker->sentence(6),
                'estado' => 1,
                'fecha_prestamo' => $fechaPrestamo,
                'fecha_devolucion' => null,
                'created_at' => $fechaPrestamo,
                'updated_at' => $fechaPrestamo,
            ];
        }

        DB::table('prestamo')->insert($registros);
    }
}
