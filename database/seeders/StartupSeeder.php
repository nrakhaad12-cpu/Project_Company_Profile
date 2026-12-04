<?php

namespace Database\Seeders;

use App\Models\Startup;
use Illuminate\Database\Seeder;

class StartupSeeder extends Seeder
{
    public function run(): void
    {
        $startups = [
            [
                'nama' => 'KebunKita',
                'slug' => 'kebunkita',
                'deskripsi' => 'Platform digital yang membantu petani dan masyarakat mengakses informasi serta produk pertanian lokal.',
                'kategori' => 'Agrikultur',
                'kota' => 'Bogor',
                'website' => null,
                'email' => null,
                'logo' => null,
            ],
            [
                'nama' => 'EduSaku',
                'slug' => 'edusaku',
                'deskripsi' => 'Platform pendidikan digital untuk membantu pelajar mengakses materi pembelajaran secara praktis.',
                'kategori' => 'Pendidikan',
                'kota' => 'Jakarta',
                'website' => null,
                'email' => null,
                'logo' => null,
            ],
            [
                'nama' => 'BayarCerdas',
                'slug' => 'bayarcerdas',
                'deskripsi' => 'Layanan teknologi keuangan yang membantu pengguna memahami dan mengelola transaksi digital.',
                'kategori' => 'Fintech',
                'kota' => 'Tangerang',
                'website' => null,
                'email' => null,
                'logo' => null,
            ],
        ];

        foreach ($startups as $data) {
            Startup::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}

