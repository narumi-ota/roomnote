<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;
    
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->sentence(3),
            'description' => fake()->randomElement([
                'このルームは、日々の暮らしに合わせて使いやすいデザインです。上品な素材感と落ち着いたカラーで、空間を温かく整えます。',
                'このルームは、シンプルなデザインで、さまざまなインテリアに溶け込みます。',
                'このルームは、自然な風合いと使いやすさを追求した一品です。毎日の生活を快適に過ごせるよう、機能性にもこだわっています。',
                'このルームは、収納性と見た目の両方を兼ね備えたアイテムです。コンパクトなサイズながら、必要なものをすっきり整理できます。',
            ]),
            'image_url' => null,
            'image_url_2' => null,
            'image_url_3' => null,
        ];
    }
}