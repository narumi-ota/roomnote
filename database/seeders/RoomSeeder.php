<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class RoomSeeder extends Seeder
{
    private array $imageQueries = [
        'リビング' => 'living room interior',
        'ダイニング' => 'dining room interior',
        '寝室' => 'bedroom interior',
    ];

    public function run(): void
    {
        $users = User::where('is_admin', 0)->get();

        $roomTypes = [
            'リビング' => [
                'ソファ',
                'テーブル',
                'カーテン',
                'ライト・照明器具',
                'カーペット・ラグ・マット',
            ],
            'ダイニング' => [
                'テーブル',
                '椅子・チェア',
                'ライト・照明器具',
                '食器・カトラリー',
            ],
            '寝室' => [
                'ベッド',
                'マットレス',
                'カーテン',
                'クッション・カバー',
                'ライト・照明器具',
            ],
        ];

        foreach ($users as $user) {

            foreach ($roomTypes as $roomType => $categories) {

                // テイストのタグを紐付け
                $styleTag = Tag::where('tag_category_id', 1)
                    ->inRandomOrder()
                    ->first();

                if (!$styleTag) {
                    continue;
                }

                $style = $styleTag->name;

                $image = $this->getFurnitureImage($roomType)?? '/images/default_room.jpg';

                $room = Room::factory()->create([
                    'user_id' => $user->id,
                    'name' => "{$style} {$roomType}",
                    'image_url' => $image,
                ]);

                // 商品カテゴリごとに1商品取得
                foreach ($categories as $categoryName) {
                    $product = Product::whereHas('category', function ($query) use ($categoryName) {
                        $query->where('name', $categoryName);
                    })
                    ->inRandomOrder()
                    ->first();

                    if ($product) {
                        $room->products()->attach($product->id);
                    }
                }

                // テイストタグを紐付け
                $room->tags()->attach($styleTag->id);

                // 部屋タイプのタグを紐付け
                $roomTypeTag = Tag::where('tag_category_id', 6)
                    ->where('name', $roomType)
                    ->first();

                if ($roomTypeTag) {
                    $room->tags()->attach($roomTypeTag->id);
                }               
            }
        }
    }

    /*
    * Unsplashから家具画像を取得する
    */
    private function getFurnitureImage(
        string $roomType,
    ): ?string {
        $query = $this->imageQueries[$roomType]
            ?? 'furniture interior';

        $accessKey = config('services.unsplash.access_key');

        if (!$accessKey) {
            $this->command?->warn(
                'UNSPLASH_ACCESS_KEY が設定されていません。'
            );

            return null;
        }

        try {
            $response = Http::timeout(10)
                ->get('https://api.unsplash.com/search/photos', [
                    'client_id' => $accessKey,
                    'query' => $query,
                    'orientation' => 'landscape',
                    'content_filter' => 'high',
                    'per_page' => 1,
                ]);

            if ($response->failed()) {
                $this->command?->error(
                    "Unsplash画像取得失敗: {$roomType}"
                );

                $this->command?->error(
                    'Status: ' . $response->status()
                );

                $this->command?->error(
                    $response->body()
                );

                return null;
            }

            $photos = $response->json('results', []);

            return $photos[0]['urls']['regular'] ?? null;

        } catch (\Throwable $e) {

            $this->command?->warn(
                "Unsplash APIエラー: {$roomType}"
            );

            $this->command?->warn(
                $e->getMessage()
            );

            return null;
        }
    }
}