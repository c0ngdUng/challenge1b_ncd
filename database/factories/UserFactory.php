<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(), 'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(), 'phone' => '0901234567',
            'role' => 'student', 'password' => '123456a@A',
        ];
    }
}
