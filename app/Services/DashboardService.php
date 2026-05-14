<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;

class DashboardService
{
    public function getSummary(): array
    {
        return [
            'total_clients'      => Client::count(),
            'active_projects'    => Project::where('status', 'active')->count(),
            'pending_tasks'      => Task::whereIn('status', ['todo', 'in_progress', 'review'])->count(),
            'completed_tasks'    => Task::where('status', 'completed')->count(),
            'overdue_tasks'      => Task::overdue()->count(),
            'recent_clients'     => $this->getRecentClients(),
            'recent_tasks'       => $this->getRecentTasks(),
            'projects_by_status' => $this->getProjectsByStatus(),
        ];
    }

    private function getRecentClients(): array
    {
        return Client::with('creator')
            ->active()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($client) => [
                'id'           => $client->id,
                'name'         => $client->name,
                'company_name' => $client->company_name,
                'email'        => $client->email,
                'status'       => $client->status,
                'created_at'   => $client->created_at->toIso8601String(),
            ])
            ->toArray();
    }

    private function getRecentTasks(): array
    {
        return Task::with(['project.client', 'assignee'])
            ->pending()
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($task) => [
                'id'         => $task->id,
                'title'      => $task->title,
                'priority'   => $task->priority,
                'status'     => $task->status,
                'due_date'   => $task->due_date?->toDateString(),
                'is_overdue' => $task->due_date && $task->due_date->isPast(),
                'project'    => [
                    'id'    => $task->project?->id,
                    'title' => $task->project?->title,
                ],
                'assignee' => $task->assignee ? [
                    'id'   => $task->assignee->id,
                    'name' => $task->assignee->name,
                ] : null,
            ])
            ->toArray();
    }

    private function getProjectsByStatus(): array
    {
        return Project::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }
}
