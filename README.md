# Employee Skill & Project Explorer

A simple web application built with **Laravel 12** and **CognoDB Cloud** (a Neo4j-compatible graph database) that helps you answer one practical question:

> *"Which employees have the skills this project needs?"*

Instead of storing employees, skills and projects in separate relational tables, the application stores them as **nodes** in a graph and connects them with **relationships**. Every page is a live Cypher query traversing that graph.

---

## Overview

The application lets a user:

1. View all **employees**, their department, skills and projects
2. Open an employee to see everything connected to them
3. View all **projects** and the skills they require
4. Click **"Find Matching Employees"** on any project — the app runs a multi-hop graph traversal and lists every employee whose skills match the project's requirements, sorted by coverage
5. Browse **skills** and see which employees have them and which projects need them
6. See the shape of the whole graph (node counts + relationship summary) on the dashboard

Built with:

- Laravel 12, PHP 8.2+, Blade templates
- Bootstrap 5 (via CDN)
- Official [Neo4j PHP client](https://github.com/neo4j-php/neo4j-php-client) talking Bolt to CognoDB Cloud
- No MySQL for application data — the graph *is* the database

---

## Why a Graph Database?

A relational database can store employees, skills and projects, but queries involving many relationships become increasingly complicated as the number of connections grows.

CognoDB is useful here because the main questions are relationship-based:

- Which employees have the skills required by this project?
- Which skills connect an employee to a project?
- Which employees are connected through common skills?
- Which projects need a particular skill?

Graph traversal makes these relationship queries natural and easy to express using Cypher.

This does **not** mean graph databases are always better than relational databases — for simple tabular data, SQL remains a great choice. This particular use case simply benefits from relationship traversal: what would require several `JOIN`s across multiple lookup tables in SQL is one short, readable `MATCH` pattern in Cypher.

---

## Data Model

```mermaid
graph TD
    Employee -->|HAS_SKILL| Skill
    Employee -->|WORKS_ON| Project
    Project -->|REQUIRES_SKILL| Skill
    Employee -->|BELONGS_TO| Department
```

### Nodes

| Node         | Properties                        | Meaning                          |
|--------------|-----------------------------------|----------------------------------|
| `Employee`   | `id`, `name`, `email`, `title`    | A person working in the company  |
| `Skill`      | `id`, `name`                      | A technical skill                |
| `Project`    | `id`, `name`, `description`       | A project that needs people      |
| `Department` | `id`, `name`                      | An organizational unit           |

### Relationships

| Relationship                    | Direction                  | Meaning                              |
|---------------------------------|----------------------------|--------------------------------------|
| `[:HAS_SKILL]`                  | `Employee` → `Skill`       | The employee knows this skill        |
| `[:WORKS_ON]`                   | `Employee` → `Project`     | The employee is assigned to it       |
| `[:REQUIRES_SKILL]`             | `Project` → `Skill`        | The project needs this skill         |
| `[:BELONGS_TO]`                 | `Employee` → `Department`  | The employee's department            |

Because relationships are first-class citizens, questions like "who matches this project?" are answered by *walking* the graph instead of joining tables.

---

## Main Queries Explained

All queries live in [`database/cypher/`](database/cypher/) and always use **parameters** (`$id`, `$projectId`) — user input is never concatenated into Cypher strings.

### 1. Simple relationship query — get an employee's skills

```cypher
MATCH (e:Employee {id: $employeeId})-[:HAS_SKILL]->(s:Skill)
RETURN s ORDER BY s.name
```

Reads like English: "find the employee with this id, follow their `HAS_SKILL` arrows, return the skills." No join tables needed.

### 2. Multi-hop traversal — find employees matching a project

This is the heart of the app (`GraphController::matchingEmployees`):

```cypher
MATCH (p:Project {id: $projectId})
MATCH (e:Employee)-[:HAS_SKILL]->(s:Skill)<-[:REQUIRES_SKILL]-(p)
OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
RETURN e, d, collect(s) AS matchingSkills
ORDER BY size(matchingSkills) DESC, e.name
```

Step by step:

1. Find the selected project.
2. Follow its `REQUIRES_SKILL` arrows backwards to skills, then follow those same skills backwards along `HAS_SKILL` to employees. Any employee reachable through this two-hop path has at least one required skill.
3. Collect each employee's matching skills into one list and sort by best coverage.

In SQL this would need joins across `employees`, `skills`, `projects` plus two junction tables; here it is a single traversal pattern that stays readable no matter how many skills or employees exist.

### 3. Colleagues connected through shared skills

```cypher
MATCH (me:Employee {id: $employeeId})-[:HAS_SKILL]->(s:Skill)<-[:HAS_SKILL]-(other:Employee)
WHERE me <> other
RETURN other.name AS colleague, collect(s.name) AS sharedSkills
```

Two employees are connected if they share a skill node — again, pure traversal.

---

## Setup Instructions

Requirements: PHP 8.2+, Composer.

1. Clone the repository and enter the folder:

   ```bash
   git clone <your-repo-url>
   cd <project-folder>
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

3. Copy the environment file:

   ```bash
   cp .env.example .env
   # Windows (PowerShell):
   copy .env.example .env
   ```

4. Generate the Laravel app key:

   ```bash
   php artisan key:generate
   ```

5. Add your CognoDB credentials to `.env` (see next section).

6. Seed the graph with sample data:

   ```bash
   php database/seed/cognodb_seed.php
   ```

   The script uses `MERGE` everywhere, so it is safe to run again — duplicates are never created. Add `--fresh` to wipe the graph first:

   ```bash
   php database/seed/cognodb_seed.php --fresh
   ```

7. Start the app:

   ```bash
   php artisan serve
   ```

8. Open http://127.0.0.1:8000

> Note: Laravel still creates a tiny local SQLite file for sessions/cache (Laravel framework requirement). All application data lives in CognoDB.

---

## CognoDB Setup

1. Open [https://console.cognodb.com/](https://console.cognodb.com/)
2. Create an account and sign in
3. Create a free **C0 instance**
4. Select your preferred region
5. **Copy the generated password immediately** (it is shown only once)
6. Copy the instance's **Bolt URI** (looks like `bolt+s://your-instance.databases.cognodb.cloud`)
7. Put both values into your `.env`:

   ```env
   COGNODB_URI=bolt+s://your-instance.databases.cognodb.cloud
   COGNODB_USERNAME=cognodb
   COGNODB_PASSWORD=the-password-you-copied
   ```

8. Never commit credentials — `.env` is already listed in `.gitignore`. Only `.env.example` with placeholders belongs in the repository.

If CognoDB cannot be reached, the app shows a friendly "graph database is currently unavailable" page and logs the real error instead of crashing.

---

## Screenshots

Screenshots live in [`screenshots/`](screenshots/). Suggested captures after running the app:

| File                     | Page                                            |
|--------------------------|-------------------------------------------------|
| `dashboard.png`          | Dashboard with counts + relationship summary    |
| `employees.png`          | Employees table                                 |
| `employee-details.png`   | One employee with skills/projects               |
| `projects.png`           | Projects cards                                  |
| `matching-employees.png` | Matching Employees page (the multi-hop feature) |

---

## Deployment

The app is a standard Laravel application and only needs environment variables at deploy time — no secrets in code.

Example using [Render](https://render.com) (free tier):

1. Push this repository to GitHub.
2. On Render, create a new **Web Service** from the repo.
3. Environment: `PHP`, build command:
   `composer install --no-dev --optimize-autoloader && php artisan key:generate`
   start command:
   `php artisan serve --host=0.0.0.0 --port=$PORT`
4. Add environment variables in the Render dashboard:
   - `APP_ENV=production`, `APP_DEBUG=false`
   - `APP_KEY=` (generated during build)
   - `COGNODB_URI`, `COGNODB_USERNAME`, `COGNODB_PASSWORD` (from your CognoDB console)
5. Deploy — credentials come only from environment variables, never from committed files.

Railway / Fly.io work the same way: set the same environment variables in their dashboards.

---

## Project Structure

```
app/
  Http/Controllers/
    EmployeeController.php   # employees list + details
    ProjectController.php    # projects list + details
    SkillController.php      # skills list + details
    GraphController.php      # dashboard + matching employees (multi-hop)
  Services/
    CognoDbService.php       # single place that talks to CognoDB
  Exceptions/
    GraphDatabaseException.php
config/
  cognodb.php                # reads COGNODB_* env vars
database/
  seed/cognodb_seed.php      # idempotent sample data seeder
  cypher/                    # documented parameterized queries
resources/views/
  layouts/dashboard.blade.php
  dashboard.blade.php
  employees/  projects/  skills/  errors/
routes/web.php
```

Every controller calls `CognoDbService::run($cypher, $parameters)`; the service owns the connection, logging and error wrapping, so there is exactly one place where database access happens.
