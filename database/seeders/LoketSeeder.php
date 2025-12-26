<?php

namespace Database\Seeders;

use App\Models\Loket;
use Illuminate\Database\Seeder;

class LoketSeeder extends Seeder
{
    public function run(): void
    {
        $lokets = [
            [
                'nama_loket' => 'Pendaftaran Umum',
                'kode' => 'A',
                'deskripsi' => 'Loket untuk pendaftaran pasien umum',
            ],
            [
                'nama_loket' => 'Poli Gigi',
                'kode' => 'B',
                'deskripsi' => 'Loket untuk pendaftaran poli gigi',
            ],
            [
                'nama_loket' => 'Farmasi',
                'kode' => 'C',
                'deskripsi' => 'Loket untuk pengambilan obat',
            ],
        ];

        foreach ($lokets as $loket) {
            Loket::create($loket);
        }
    }
}