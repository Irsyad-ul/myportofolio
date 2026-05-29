<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- PROFILE ----
        DB::table('profile')->insert([
            'name'         => 'Irsyadul Ibad',
            'tagline'      => 'Fullstack Developer',
            'bio'          => 'Mahasiswa semester 8 Sistem Informasi Universitas Buana Perjuangan Karawang dengan IPK 3,73. Memiliki pengalaman magang di PT Pegadaian Cabang Karawang.',
            'photo'        => 'irsyad.jpg',
            'email'        => 'irsyadulibad833@gmail.com',
            'github_url'   => 'https://github.com/Irsad-ul',
            'linkedin_url' => 'https://linkedin.com/in/irsyadulibad',
            'location'     => 'Karawang',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // ---- SKILLS ----
        $skills = [
            ['name' => 'Laravel',     'icon' => 'fab fa-laravel',  'level' => 90, 'color' => 'violet',  'sort_order' => 1],
            ['name' => 'PHP',         'icon' => 'fab fa-php',      'level' => 88, 'color' => 'violet',  'sort_order' => 2],
            ['name' => 'JavaScript',  'icon' => 'fab fa-js',       'level' => 75, 'color' => 'emerald', 'sort_order' => 3],
            ['name' => 'Tailwind CSS','icon' => 'fab fa-css3',     'level' => 85, 'color' => 'emerald', 'sort_order' => 4],
            ['name' => 'MySQL',       'icon' => 'fas fa-database', 'level' => 80, 'color' => 'violet',  'sort_order' => 5],
            ['name' => 'Git',         'icon' => 'fab fa-git-alt',  'level' => 78, 'color' => 'emerald', 'sort_order' => 6],
        ];
        foreach ($skills as $skill) {
            DB::table('skills')->insert(array_merge($skill, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ---- PROJECTS ----
        $projects = [
            [
                'title'       => 'Karawang Collection',
                'type'        => 'E-Commerce App',
                'description' => 'Sistem showcase produk pakaian lokal Karawang yang dirancang responsif menggunakan metode Waterfall.',
                'icon'        => 'fas fa-shopping-bag',
                'color'       => 'violet',
                'sort_order'  => 1,
                'is_featured' => true,
                'tags'        => [
                    ['name' => 'Laravel', 'color' => 'violet'],
                    ['name' => 'MySQL',   'color' => 'violet'],
                    ['name' => 'Tailwind','color' => 'violet'],
                ],
            ],
            [
                'title'       => 'Apotek Bima Farma',
                'type'        => 'Inventory System',
                'description' => 'Sistem informasi manajemen stok logistik obat berbasis web pada Apotek Bima Farma secara real-time.',
                'icon'        => 'fas fa-capsules',
                'color'       => 'emerald',
                'sort_order'  => 2,
                'is_featured' => true,
                'tags'        => [
                    ['name' => 'Laravel', 'color' => 'emerald'],
                    ['name' => 'MySQL',   'color' => 'emerald'],
                ],
            ],
            [
                'title'       => 'BlackPearl Agency',
                'type'        => 'Digital Agency',
                'description' => 'Landing page interaktif profil agensi penyedia layanan pembuatan website dan desain sistem.',
                'icon'        => 'fas fa-building',
                'color'       => 'violet',
                'sort_order'  => 3,
                'is_featured' => true,
                'tags'        => [
                    ['name' => 'Laravel', 'color' => 'violet'],
                    ['name' => 'Tailwind','color' => 'violet'],
                ],
            ],
        ];

        foreach ($projects as $project) {
            $tags = $project['tags'];
            unset($project['tags']);
            $id = DB::table('projects')->insertGetId(array_merge($project, [
                'github_url' => null,
                'live_url'   => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            foreach ($tags as $tag) {
                DB::table('project_tags')->insert(array_merge($tag, [
                    'project_id' => $id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        // ---- EXPERIENCES ----
        $experiences = [
            [
                'title'       => 'Administrasi & Pemasaran (Magang)',
                'company'     => 'PT Pegadaian Cabang Karawang',
                'period'      => '2024 - Present',
                'description' => 'Bertanggung jawab atas administrasi data nasabah, pengolahan data menggunakan Ms. Excel, serta aktif dalam pemasaran digital dan produk non-gadai kepada masyarakat.',
                'main_image'  => null,
                'sort_order'  => 1,
                'photos'      => ['pegadaian-1.jpg', 'pegadaian-2.jpg', 'pegadaian-3.jpg'],
            ],
            [
                'title'       => 'Sales Promotor',
                'company'     => 'Indodana Fintech',
                'period'      => '2026',
                'description' => 'Menawarkan produk cicilan di toko Erablue.',
                'main_image'  => null,
                'sort_order'  => 2,
                'photos'      => [],
            ],
            [
                'title'       => 'Himpunan Mahasiswa Sistem Informasi',
                'company'     => 'UBP Karawang',
                'period'      => '2022 - 2024',
                'description' => 'Berperan aktif dalam berbagai kegiatan kampus, mengasah kemampuan komunikasi, kerjasama tim, dan pengorganisasian acara kemahasiswaan skala regional.',
                'main_image'  => null,
                'sort_order'  => 3,
                'photos'      => [],
            ],
        ];

        foreach ($experiences as $exp) {
            $photos = $exp['photos'];
            unset($exp['photos']);
            $id = DB::table('experiences')->insertGetId(array_merge($exp, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            foreach ($photos as $i => $filename) {
                DB::table('experience_photos')->insert([
                    'experience_id' => $id,
                    'filename'      => $filename,
                    'caption'       => null,
                    'sort_order'    => $i + 1,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}