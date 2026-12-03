<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Hogar y cocina', 'slug' => 'hogar-y-cocina'],
            ['name' => 'Tecnología', 'slug' => 'tecnologia'],
            ['name' => 'Deporte y aire libre', 'slug' => 'deporte-y-aire-libre'],
            ['name' => 'Cuidado personal', 'slug' => 'cuidado-personal'],
        ] as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']],
            );
        }
    }
}
