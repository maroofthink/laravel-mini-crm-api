<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Dashboard', description: 'Aggregated summary metrics for the CRM dashboard')]
class DashboardController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly DashboardService $dashboardService)
    {
    }

    #[OA\Get(
        path: '/api/dashboard',
        summary: 'Get dashboard summary metrics',
        security: [['sanctum' => []]],
        tags: ['Dashboard'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dashboard summary data',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'success', type: 'boolean', example: true),
                    new OA\Property(property: 'message', type: 'string',  example: 'Request successful.'),
                    new OA\Property(property: 'data',    type: 'object',  properties: [
                        new OA\Property(property: 'total_clients',      type: 'integer', example: 48),
                        new OA\Property(property: 'active_projects',    type: 'integer', example: 12),
                        new OA\Property(property: 'pending_tasks',      type: 'integer', example: 35),
                        new OA\Property(property: 'completed_tasks',    type: 'integer', example: 127),
                        new OA\Property(property: 'overdue_tasks',      type: 'integer', example: 4),
                        new OA\Property(property: 'projects_by_status', type: 'object'),
                        new OA\Property(property: 'recent_clients',     type: 'array', items: new OA\Items(type: 'object')),
                        new OA\Property(property: 'recent_tasks',       type: 'array', items: new OA\Items(type: 'object')),
                    ]),
                ])
            ),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        return $this->success($this->dashboardService->getSummary());
    }
}
