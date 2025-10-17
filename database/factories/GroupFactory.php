<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GroupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Group '. $this->faker->unique()->numberBetween(1, 999),
            // أضف أي أعمدة مطلوبة فعلاً في جدول groups لديك (center_id, supervisor_id ... إلخ)
        ];
    }
}
