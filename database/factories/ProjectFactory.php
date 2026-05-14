<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    private static array $projectTitles = [
        'Website Redesign',
        'Mobile App Development',
        'Brand Identity Refresh',
        'CRM Integration',
        'E-commerce Platform',
        'SEO & Content Strategy',
        'Cloud Infrastructure Migration',
        'Customer Portal Development',
        'Marketing Automation Setup',
        'Data Analytics Dashboard',
        'API Integration Project',
        'Digital Transformation Initiative',
    ];

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-6 months', 'now');
        $dueDate   = fake()->dateTimeBetween($startDate, '+6 months');

        return [
            'client_id'   => Client::factory(),
            'created_by'  => User::factory(),
            'title'       => fake()->randomElement(self::$projectTitles) . ' — ' . fake()->company(),
            'description' => fake()->optional(0.8)->paragraph(3),
            'budget'      => fake()->optional(0.7)->randomFloat(2, 1000, 150000),
            'start_date'  => $startDate,
            'due_date'    => $dueDate,
            'status'      => fake()->randomElement(['planned', 'active', 'active', 'on_hold', 'completed', 'cancelled']),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed']);
    }

    public function planned(): static
    {
        return $this->state(['status' => 'planned']);
    }
}
