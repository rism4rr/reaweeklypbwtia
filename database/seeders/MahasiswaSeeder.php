<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nama' => 'Umarr',
                'nim' => '1234252978',
                'prodi' => 'Teknologi Informasi',
                'email' => 'uma@gmail.com',
                'nohp' => '081234567890',
                'foto' => 'umarr.jpg',
            ],
            [
                'nama' => 'Fai',
                'nim' => '12342520026',
                'prodi' => 'Kebidanan',
                'email' => 'fairus@gmail.com',
                'nohp' => '081234567891',
                'foto' => 'fai.jpg',
            ],
            [
                'nama' => 'Risma',
                'nim' => '12342520027',
                'prodi' => 'Teknologi Informasi',
                'email' => 'risma@gmail.com',
                'nohp' => '081234567892',
                'foto' => 'risma.jpg',
            ],
        ]);
    }
}
