<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CenterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'          => 'Main Center',
            'location'      => 'Gaza',
            'description'   => 'Test center',
            'contact_phone' => '0590000000',
            'contact_email' => 'center@example.com',
            'opening_time'  => '08:00:00',
            'closing_time'  => '16:00:00',
            // supervisor_id و user_id سنمررهم من الاختبار
        ];
    }
}
