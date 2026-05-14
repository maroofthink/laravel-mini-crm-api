# ClientFlow API

A professional REST API for a Mini CRM / Client Management System built with **Laravel 12**, **MySQL**, and **Laravel Sanctum** authentication.

---

## Overview

ClientFlow API provides a complete backend for managing clients, projects, tasks, notes, and file attachments. It is built with a clean, layered architecture that separates business logic from HTTP concerns using Services, Policies, Form Requests, and API Resources.

---

## Features

- **Role-based access control** — Admin, Manager, Staff
- **Client management** — CRUD, search, filters, soft deletes
- **Project management** — Scoped to clients, status tracking, budget
- **Task management** — Priority levels, status workflow, assignees
- **Notes** — Polymorphic notes attached to clients or tasks
- **Document uploads** — Upload, download, and delete client files
- **Dashboard API** — Real-time summary metrics
- **Sanctum token authentication** — Stateless API tokens
- **Swagger/OpenAPI documentation** — Interactive docs at `/api/documentation`
- **Rate limiting** — 120 requests/minute per user

---

## Tech Stack

| Layer           | Technology                        |
|-----------------|-----------------------------------|
| Framework       | Laravel 12 (PHP 8.3)              |
| Database        | MySQL 8.0                         |
| Authentication  | Laravel Sanctum                   |
| API Docs        | l5-swagger (swagger-php v6)       |
| Authorization   | Laravel Policies                  |
| Validation      | Form Requests                     |
| Responses       | API Resources                     |

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/yourname/clientflow-api.git
cd clientflow-api
```

### 2. Install dependencies

```bash
composer install
```

### 3. Create environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure MySQL

Create the database:

```sql
CREATE DATABASE clientflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Update `.env` with your credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clientflow
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Seed demo data

```bash
php artisan db:seed
```

This will create:
- 3 demo users (admin, manager, staff)
- 8 additional randomised users
- 25 clients with notes
- 20 projects with tasks

### 7. Generate Swagger documentation

```bash
php artisan l5-swagger:generate
```

### 8. Start the server

```bash
php artisan serve
```

The API is now available at `http://localhost:8000`.

---

## Demo Credentials

| Role    | Email                         | Password       |
|---------|-------------------------------|----------------|
| Admin   | admin@clientflow.test         | Admin@1234     |
| Manager | manager@clientflow.test       | Manager@1234   |
| Staff   | staff@clientflow.test         | Staff@1234     |

---

## API Documentation

Swagger UI is available at:

```
http://localhost:8000/api/documentation
```

To authenticate in Swagger UI:
1. Call `POST /api/login` with your credentials
2. Copy the `token` value from the response
3. Click **Authorize** at the top of the page
4. Enter: `Bearer {your_token}` and click **Authorize**

---

## API Endpoints

### Authentication

| Method | Endpoint        | Description                  | Auth Required |
|--------|-----------------|------------------------------|---------------|
| POST   | /api/register   | Register a new account       | No            |
| POST   | /api/login      | Login and get API token      | No            |
| POST   | /api/logout     | Revoke current token         | Yes           |
| GET    | /api/me         | Authenticated user profile   | Yes           |

### Clients

| Method | Endpoint              | Description               |
|--------|-----------------------|---------------------------|
| GET    | /api/clients          | List clients (paginated)  |
| POST   | /api/clients          | Create a client           |
| GET    | /api/clients/{id}     | Get client details        |
| PUT    | /api/clients/{id}     | Update a client           |
| DELETE | /api/clients/{id}     | Soft-delete a client      |

**Query filters:** `search`, `status`, `company`, `per_page`

### Projects

| Method | Endpoint                | Description                |
|--------|-------------------------|----------------------------|
| GET    | /api/projects           | List projects (paginated)  |
| POST   | /api/projects           | Create a project           |
| GET    | /api/projects/{id}      | Get project details        |
| PUT    | /api/projects/{id}      | Update a project           |
| DELETE | /api/projects/{id}      | Soft-delete a project      |

**Query filters:** `search`, `status`, `client_id`, `per_page`

### Tasks

| Method | Endpoint                    | Description               |
|--------|-----------------------------|---------------------------|
| GET    | /api/tasks                  | List tasks (paginated)    |
| POST   | /api/tasks                  | Create a task             |
| GET    | /api/tasks/{id}             | Get task details          |
| PUT    | /api/tasks/{id}             | Update a task             |
| PATCH  | /api/tasks/{id}/status      | Update task status only   |
| DELETE | /api/tasks/{id}             | Soft-delete a task        |

**Query filters:** `search`, `status`, `priority`, `project_id`, `assigned_to`, `per_page`

### Notes

| Method | Endpoint            | Description          |
|--------|---------------------|----------------------|
| POST   | /api/notes          | Create a note        |
| GET    | /api/notes/{id}     | Get a note           |
| PUT    | /api/notes/{id}     | Update a note        |
| DELETE | /api/notes/{id}     | Delete a note        |

### Client Documents

| Method | Endpoint                                               | Description              |
|--------|--------------------------------------------------------|--------------------------|
| GET    | /api/clients/{client}/documents                        | List documents           |
| POST   | /api/clients/{client}/documents                        | Upload a document        |
| GET    | /api/clients/{client}/documents/{doc}/download         | Download a document      |
| DELETE | /api/clients/{client}/documents/{doc}                  | Delete a document        |

### Dashboard

| Method | Endpoint         | Description             |
|--------|------------------|-------------------------|
| GET    | /api/dashboard   | Get summary metrics     |

---

## Example API Requests

### Register

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "password": "Secret@123",
    "password_confirmation": "Secret@123",
    "role": "staff"
  }'
```

### Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@clientflow.test","password":"Admin@1234"}'
```

### Create a Client

```bash
curl -X POST http://localhost:8000/api/clients \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Sarah Johnson",
    "email": "sarah@acme.com",
    "phone": "+1-415-555-0199",
    "company_name": "Acme Corporation",
    "address": "123 Main St, San Francisco, CA 94105",
    "status": "active"
  }'
```

### Create a Project

```bash
curl -X POST http://localhost:8000/api/projects \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "client_id": 1,
    "title": "Website Redesign",
    "description": "Full redesign of the corporate website.",
    "budget": 18500.00,
    "start_date": "2026-06-01",
    "due_date": "2026-09-30",
    "status": "planned"
  }'
```

### Update Task Status

```bash
curl -X PATCH http://localhost:8000/api/tasks/1/status \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"status":"in_progress"}'
```

### Upload a Document

```bash
curl -X POST http://localhost:8000/api/clients/1/documents \
  -H "Authorization: Bearer {token}" \
  -F "document=@/path/to/contract.pdf" \
  -F "label=Signed Contract"
```

---

## Standard Response Format

### Success

```json
{
    "success": true,
    "message": "Client created successfully.",
    "data": { ... }
}
```

### Validation Error

```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

### Unauthenticated

```json
{
    "success": false,
    "message": "Unauthenticated. Please log in to continue."
}
```

---

## Role Permissions

| Action                 | Admin | Manager      | Staff         |
|------------------------|-------|--------------|---------------|
| View clients           | ✓     | ✓            | ✓             |
| Create/update clients  | ✓     | ✓            | ✗             |
| Delete clients         | ✓     | Own only     | ✗             |
| Manage projects        | ✓     | ✓            | ✗             |
| Create tasks           | ✓     | ✓            | ✗             |
| Update tasks           | ✓     | ✓            | Assigned only |
| Update task status     | ✓     | ✓            | Assigned only |
| Manage notes           | ✓     | ✓            | Own only      |
| Upload documents       | ✓     | ✓            | ✗             |

---

## Folder Structure

```
app/
├── Filters/                  Query filter classes (search, status, etc.)
├── Http/
│   ├── Controllers/API/      Thin API controllers
│   ├── Requests/             Form Request validation classes
│   └── Resources/            API Resource transformers
├── Models/                   Eloquent models with relationships and scopes
├── Policies/                 Authorization policies per model
├── Services/                 Business logic layer
└── Traits/
    └── ApiResponse.php       Standardised JSON response helpers

database/
├── factories/                Model factories
├── migrations/               Database schema migrations
└── seeders/                  Demo data seeders

routes/
└── api.php                   All API route definitions
```

---

## Environment Variables

| Variable                     | Description                                          |
|------------------------------|------------------------------------------------------|
| `APP_URL`                    | Application base URL                                 |
| `DB_DATABASE`                | MySQL database name                                  |
| `DB_USERNAME`                | MySQL username                                       |
| `DB_PASSWORD`                | MySQL password                                       |
| `L5_SWAGGER_GENERATE_ALWAYS` | Auto-regenerate Swagger on each request (dev only)   |
| `L5_SWAGGER_CONST_HOST`      | Base URL shown in Swagger UI                         |
