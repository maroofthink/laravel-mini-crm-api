<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin   = User::where('email', 'admin@clientflow.test')->first();
        $manager = User::where('email', 'manager@clientflow.test')->first();
        $staff   = User::where('email', 'staff@clientflow.test')->first();

        $clients = Client::active()->limit(5)->get();

        foreach ($clients as $client) {
            $projectsData = [
                [
                    'title'       => 'Website Redesign & Development',
                    'description' => 'Full redesign of the corporate website including new brand guidelines, responsive design, and CMS integration.',
                    'budget'      => 18500.00,
                    'start_date'  => now()->subMonths(2)->toDateString(),
                    'due_date'    => now()->addMonths(1)->toDateString(),
                    'status'      => 'active',
                    'created_by'  => $admin->id,
                ],
                [
                    'title'       => 'Mobile Application — Phase 1',
                    'description' => 'iOS and Android native apps for client-facing operations. Scope covers authentication, dashboard, and reporting.',
                    'budget'      => 42000.00,
                    'start_date'  => now()->subMonth()->toDateString(),
                    'due_date'    => now()->addMonths(4)->toDateString(),
                    'status'      => 'planned',
                    'created_by'  => $manager->id,
                ],
            ];

            foreach ($projectsData as $data) {
                $project = Project::create(array_merge($data, ['client_id' => $client->id]));

                $tasks = [
                    ['title' => 'Discovery & requirements gathering', 'priority' => 'high',   'status' => 'completed'],
                    ['title' => 'Design mockups and prototypes',       'priority' => 'high',   'status' => 'completed'],
                    ['title' => 'Backend API development',             'priority' => 'urgent', 'status' => 'in_progress'],
                    ['title' => 'Frontend integration',                'priority' => 'high',   'status' => 'todo'],
                    ['title' => 'QA testing and bug fixes',            'priority' => 'medium', 'status' => 'todo'],
                    ['title' => 'Client review and sign-off',          'priority' => 'medium', 'status' => 'todo'],
                    ['title' => 'Production deployment',               'priority' => 'urgent', 'status' => 'todo'],
                ];

                foreach ($tasks as $taskData) {
                    Task::create(array_merge($taskData, [
                        'project_id'  => $project->id,
                        'assigned_to' => fake()->randomElement([$admin->id, $manager->id, $staff->id]),
                        'created_by'  => $admin->id,
                        'due_date'    => $project->due_date,
                    ]));
                }
            }
        }

        Project::factory()->active()->count(10)->create([
            'client_id'  => Client::active()->inRandomOrder()->first()->id,
            'created_by' => $manager->id,
        ]);
    }
}
