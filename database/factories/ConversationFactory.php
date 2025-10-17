<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
          'title' => 'Direct Chat',

            // لو عندك أعمدة إلزامية في conversations أضفها هنا
            // 'type'  => 'private',
            // 'title' => 'Direct Chat',
        ];
    }
}
