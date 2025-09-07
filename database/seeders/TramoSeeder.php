<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tramo;


class TramoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nombres = ['Lima Centro', 'Lima Este', 'Lima Norte', 'Lima Sur'];

        foreach ($nombres as $nombre) {
            Tramo::create([
                'nombre' => $nombre
            ]);
        }
    }
}
