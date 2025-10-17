<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'  => 'Weekly Report',
            'status' => 'submitted', // أو 'pending' حسب قيمتك
            // لا تضع review_status أو content
        ];
    }
}
