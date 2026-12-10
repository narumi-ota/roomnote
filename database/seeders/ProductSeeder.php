<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Tag;
use Illuminate\Support\Facades\Http;

class ProductSeeder extends Seeder
{
    /**
     * カテゴリごとのUnsplash検索キーワード
     */
    private array $imageQueries = [
        'ベッド' => 'bed furniture product',
        'マットレス' => 'mattress product',
        '布団・寝具' => 'bedding duvet pillow product',
        'ソファ' => 'sofa furniture product',
        '家電' => 'home appliance product',
        'ライト・照明器具' => 'lamp lighting product',
        'カーテン' => 'curtain fabric product',
        'カーペット・ラグ・マット' => 'rug carpet product',
        'クッション・カバー' => 'cushion pillow cover product',
        'テーブル' => 'table furniture product',
        '椅子・チェア' => 'chair furniture product',
        '食器棚・キッチンボード' => 'kitchen cabinet furniture',
        'テレビ・リビング収納・仏壇' => 'tv cabinet storage furniture',
        '収納家具' => 'storage cabinet furniture',
        '収納ケース・衣類整理用品' => 'storage box organizer product',
        '本棚・ラック・シェルフ' => 'bookshelf shelf furniture',
        'デスク・オフィスチェア' => 'desk office chair furniture',
        'こたつ' => 'kotatsu table Japanese furniture',
        'キッチン用品・調理器具' => 'kitchen cookware utensils product',
        'キッチン整理・キッチン収納' => 'kitchen organizer storage product',
        '食器・カトラリー' => 'tableware cutlery dishes product',
        'インテリア雑貨' => 'home decor objects product',
        '生活雑貨・日用品' => 'household goods products',
        'バス・洗面用品' => 'bathroom accessories products',
        'トイレ用品' => 'toilet bathroom accessories product',
        '洗濯用品' => 'laundry supplies products',
        '掃除道具' => 'cleaning tools products',
        'ベビー用品・ベビーベッド・キッズアイテム' => 'baby products kids furniture',
        'ガーデニング雑貨・園芸用品・エクステリア' => 'gardening tools garden products',
        'ペット用品' => 'pet supplies products',
        'ファッション・ルームウェア・インナー' => 'clothing loungewear fashion product',
        '健康・美容器具・スキンケア' => 'beauty products skincare',
        'その他' => 'home goods products',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productCategories = ProductCategory::all();
        $tagIds = Tag::pluck('id')->all();

        foreach ($productCategories as $productCategory) {

            $productCategoryName = $productCategory->name ?? '';

            if ($productCategoryName === '') {
                continue;
            }

            /*
             * カテゴリごとにUnsplashから画像をまとめて取得
             *
             * 10商品 × 3画像 = 最大30枚
             */
            $images = $this->getFurnitureImages(
                $productCategoryName,
                30
            );

            Product::factory()
                ->category($productCategoryName)
                ->count(2)
                ->create()
                ->each(function ($product, $index) use (
                    $tagIds,
                    $images
                ) {

                    /*
                     * 商品ごとに3枚の画像を割り当て
                     */
                    $image1 = $images[$index * 3] ?? null;
                    $image2 = $images[$index * 3 + 1] ?? null;
                    $image3 = $images[$index * 3 + 2] ?? null;

                    $product->update([
                        'image_url' => $image1,
                        'image_url_2' => $image2,
                        'image_url_3' => $image3,
                    ]);

                    /*
                     * タグをランダムで2つ付与
                     */
                    $randomTagIds = [];

                    $randomTagIds = collect($tagIds)
                        ->random(min(2, count($tagIds)))
                        ->all();

                    $product->tags()->attach($randomTagIds);
                });
        }
    }

    /*
     * Unsplashから家具画像を取得する
     */
    private function getFurnitureImages(
        string $categoryName,
        int $count = 30
    ): array {
        $query = $this->imageQueries[$categoryName]
            ?? 'furniture interior';

        $accessKey = config('services.unsplash.access_key');

        if (!$accessKey) {
            $this->command?->warn(
                'UNSPLASH_ACCESS_KEY が設定されていません。'
            );

            return [];
        }

        try {
            $response = Http::timeout(10)
                ->get('https://api.unsplash.com/photos/random', [
                    'client_id' => $accessKey,
                    'query' => $query,
                    'orientation' => 'landscape',
                    'content_filter' => 'high',
                    'count' => min($count, 30),
                ]);

                if ($response->failed()) {
                    $this->command?->error(
                        "Unsplash画像取得失敗: {$categoryName}"
                    );

                    $this->command?->error(
                        'Status: ' . $response->status()
                    );

                    $this->command?->error(
                        $response->body()
                    );

                    return [];
                }

            $photos = $response->json();

            return collect($photos)
                ->map(function ($photo) {
                    return $photo['urls']['regular'] ?? null;
                })
                ->filter()
                ->values()
                ->all();

        } catch (\Throwable $e) {

            $this->command?->warn(
                "Unsplash APIエラー: {$categoryName}"
            );

            $this->command?->warn(
                $e->getMessage()
            );

            return [];
        }
    }
}