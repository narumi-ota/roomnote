<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\TagCategory;
use Illuminate\Database\Seeder;
use RuntimeException;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = require database_path('seeders/data/tags.php');
        $codes = array_column($tags, 'code');

        $categoryIds = TagCategory::query()
            ->pluck('id', 'code');

        foreach ($tags as $tag) {
            $categoryId = $categoryIds[$tag['category_code']] ?? null;

            if ($categoryId === null) {
                throw new RuntimeException("Tag category not found: {$tag['category_code']}");
            }

            Tag::query()->updateOrCreate(
                ['code' => $tag['code']],
                [
                    'name' => $tag['name'],
                    'tag_category_id' => $categoryId,
                ],
            );
        }

        Tag::query()->whereNotIn('code', $codes)->delete();
    }
}
