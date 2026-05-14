<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'ClientFlow API',
    version: '1.0.0',
    description: 'A professional Mini CRM / Client Management REST API built with Laravel and Sanctum authentication.',
    contact: new OA\Contact(email: 'hello@clientflow.test')
)]
#[OA\Server(url: 'http://localhost:8000', description: 'Local Development Server')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Obtain your token via POST /api/login and pass it as: Bearer {token}'
)]

// ─── Reusable Schemas ────────────────────────────────────────────────────────

#[OA\Schema(
    schema: 'User',
    properties: [
        new OA\Property(property: 'id',         type: 'integer', example: 1),
        new OA\Property(property: 'name',       type: 'string',  example: 'Alex Morgan'),
        new OA\Property(property: 'email',      type: 'string',  example: 'admin@clientflow.test'),
        new OA\Property(property: 'role',       type: 'string',  enum: ['admin', 'manager', 'staff'], example: 'admin'),
        new OA\Property(property: 'is_active',  type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string',  format: 'date-time'),
    ]
)]

#[OA\Schema(
    schema: 'Client',
    properties: [
        new OA\Property(property: 'id',           type: 'integer', example: 1),
        new OA\Property(property: 'name',         type: 'string',  example: 'Sarah Johnson'),
        new OA\Property(property: 'email',        type: 'string',  example: 'sarah@acme.com'),
        new OA\Property(property: 'phone',        type: 'string',  example: '+1-415-555-0199'),
        new OA\Property(property: 'company_name', type: 'string',  example: 'Acme Corporation'),
        new OA\Property(property: 'address',      type: 'string',  example: '123 Main St, San Francisco, CA'),
        new OA\Property(property: 'status',       type: 'string',  enum: ['active', 'inactive', 'archived'], example: 'active'),
        new OA\Property(property: 'notes',        type: 'string',  example: 'Enterprise client.'),
        new OA\Property(property: 'created_at',   type: 'string',  format: 'date-time'),
        new OA\Property(property: 'updated_at',   type: 'string',  format: 'date-time'),
    ]
)]

#[OA\Schema(
    schema: 'Project',
    properties: [
        new OA\Property(property: 'id',          type: 'integer', example: 1),
        new OA\Property(property: 'client_id',   type: 'integer', example: 1),
        new OA\Property(property: 'title',       type: 'string',  example: 'Website Redesign'),
        new OA\Property(property: 'description', type: 'string',  example: 'Full redesign of the corporate website.'),
        new OA\Property(property: 'budget',      type: 'number',  format: 'float', example: 18500.00),
        new OA\Property(property: 'start_date',  type: 'string',  format: 'date', example: '2026-06-01'),
        new OA\Property(property: 'due_date',    type: 'string',  format: 'date', example: '2026-09-30'),
        new OA\Property(property: 'status',      type: 'string',  enum: ['planned', 'active', 'on_hold', 'completed', 'cancelled'], example: 'active'),
        new OA\Property(property: 'created_at',  type: 'string',  format: 'date-time'),
        new OA\Property(property: 'updated_at',  type: 'string',  format: 'date-time'),
    ]
)]

#[OA\Schema(
    schema: 'Task',
    properties: [
        new OA\Property(property: 'id',          type: 'integer', example: 1),
        new OA\Property(property: 'project_id',  type: 'integer', example: 1),
        new OA\Property(property: 'title',       type: 'string',  example: 'Build REST API endpoints'),
        new OA\Property(property: 'description', type: 'string',  example: 'Implement all CRUD endpoints.'),
        new OA\Property(property: 'priority',    type: 'string',  enum: ['low', 'medium', 'high', 'urgent'], example: 'high'),
        new OA\Property(property: 'status',      type: 'string',  enum: ['todo', 'in_progress', 'review', 'completed'], example: 'todo'),
        new OA\Property(property: 'due_date',    type: 'string',  format: 'date', example: '2026-07-15'),
        new OA\Property(property: 'is_overdue',  type: 'boolean', example: false),
        new OA\Property(property: 'created_at',  type: 'string',  format: 'date-time'),
        new OA\Property(property: 'updated_at',  type: 'string',  format: 'date-time'),
    ]
)]

// ─── Reusable Responses ──────────────────────────────────────────────────────

#[OA\Response(
    response: 'ValidationError',
    description: 'Validation failed',
    content: new OA\JsonContent(properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string',  example: 'Validation failed.'),
        new OA\Property(property: 'errors',  type: 'object'),
    ])
)]

#[OA\Response(
    response: 'Unauthenticated',
    description: 'Unauthenticated — token missing or expired',
    content: new OA\JsonContent(properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string',  example: 'Unauthenticated. Please log in to continue.'),
    ])
)]

#[OA\Response(
    response: 'Forbidden',
    description: 'Forbidden — insufficient permissions',
    content: new OA\JsonContent(properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string',  example: 'You do not have permission to perform this action.'),
    ])
)]

#[OA\Response(
    response: 'NotFound',
    description: 'Resource not found',
    content: new OA\JsonContent(properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string',  example: 'The requested resource was not found.'),
    ])
)]

abstract class Controller
{
    use AuthorizesRequests;
}
