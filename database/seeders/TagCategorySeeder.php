<?php

namespace Database\Seeders;

use App\Models\TagCategory;
use Illuminate\Database\Seeder;

class TagCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = require database_path('seeders/data/tag_categories.php');
        $codes = array_column($categories, 'code');

        foreach ($categories as $category) {
            TagCategory::query()->updateOrCreate(
                ['code' => $category['code']],
                ['name' => $category['name']],
            );
        }

        TagCategory::query()->whereNotIn('code', $codes)->delete();
    }
}
