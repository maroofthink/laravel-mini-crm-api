<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by'   => User::factory(),
            'name'         => fake()->name(),
            'email'        => fake()->unique()->companyEmail(),
            'phone'        => fake()->phoneNumber(),
            'company_name' => fake()->company(),
            'address'      => fake()->address(),
            'status'       => fake()->randomElement(['active', 'active', 'active', 'inactive', 'archived']),
            'notes'        => fake()->optional(0.4)->sentence(12),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function archived(): static
    {
        return $this->state(['status' => 'archived']);
    }
}
