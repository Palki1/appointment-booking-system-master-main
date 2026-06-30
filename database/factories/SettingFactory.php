<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bname' => 'Appointment Booking System',
            'email' => 'admin@example.com',
            'phone' => '+1 123 456 7890',
            'currency' => 'USD',
            'meta_title' => 'Appointment Booking System - Advance Booking',
        ];
    }
}
