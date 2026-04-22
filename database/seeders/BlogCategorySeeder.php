<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Teknologi',
            'Pendidikan',
            'Organisasi',
            'Kegiatan',
            'Pengumuman',
        ];

        foreach ($categories as $name) {
            DB::table('blog_category')->updateOrInsert(
                ['name' => $name],
                ['name' => $name, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
