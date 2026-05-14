<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    private static array $taskTitles = [
        'Write technical specifications',
        'Design wireframes',
        'Set up development environment',
        'Implement authentication module',
        'Create database schema',
        'Build REST API endpoints',
        'Write unit tests',
        'Conduct code review',
        'Deploy to staging environment',
        'QA testing and bug fixes',
        'Client feedback review',
        'Update project documentation',
        'Optimize database queries',
        'Configure CI/CD pipeline',
        'Implement email notifications',
        'Security audit',
        'Performance testing',
        'Prepare release notes',
    ];

    public function definition(): array
    {
        return [
            'project_id'  => Project::factory(),
            'assigned_to' => fake()->optional(0.8)->passthrough(User::factory()),
            'created_by'  => User::factory(),
            'title'       => fake()->randomElement(self::$taskTitles),
            'description' => fake()->optional(0.6)->paragraph(2),
            'priority'    => fake()->randomElement(['low', 'medium', 'medium', 'high', 'urgent']),
            'status'      => fake()->randomElement(['todo', 'todo', 'in_progress', 'review', 'completed']),
            'due_date'    => fake()->optional(0.7)->dateTimeBetween('now', '+3 months'),
        ];
    }

    public function todo(): static
    {
        return $this->state(['status' => 'todo']);
    }

    public function inProgress(): static
    {
        return $this->state(['status' => 'in_progress']);
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed']);
    }

    public function urgent(): static
    {
        return $this->state(['priority' => 'urgent']);
    }
}
