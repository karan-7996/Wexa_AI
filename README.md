# Employee Skill & Project Explorer

Employee Skill & Project Explorer is a small web application that helps answer a simple question:

> **Which employees have the skills required for a project?**

The application is built with **Laravel 12**, **Blade**, and **CognoDB Cloud**, a Neo4j-compatible graph database.

Instead of storing employees, skills, and projects in separate relational tables, the application represents them as connected nodes in a graph. This makes it easier to explore relationships between employees, skills, departments, and projects.

---

## What This Application Does

The application provides a simple interface to explore company employees and projects.

You can:

* View all employees and their basic information
* See an employee's skills, department, and projects
* View all projects and the skills they require
* Find employees who match a project's required skills
* Browse skills and see which employees have them
* See which projects require a particular skill
* View basic graph statistics from the dashboard

The main feature is **Find Matching Employees**, which uses a graph traversal to find employees who have the skills required by a selected project.

---

## Why Use a Graph Database?

This project uses a graph database because the main purpose of the application is to explore **relationships**.

For example:

```text
Employee
   ↓
HAS_SKILL
   ↓
Skill
   ↑
REQUIRES_SKILL
   ↑
Project
```

This makes questions such as:

* Which employees have the skills required by this project?
* Which employees share the same skills?
* Which projects require a specific skill?
* What skills does an employee have?

easy to express using Cypher.

A relational database could also handle this data, but it would require several tables and joins. A graph database is a good fit for this particular relationship-focused use case.

---

## Technologies Used

* **Laravel 12**
* **PHP 8.2+**
* **Blade**
* **Bootstrap 5**
* **CognoDB Cloud**
* **Neo4j PHP Client**
* **Cypher**
* **Composer**

There is no MySQL database for the application data. The employee, project, skill, and department data is stored in CognoDB.

---

## Data Model

The application contains four main types of nodes:

| Node       | Description                     |
| ---------- | ------------------------------- |
| Employee   | Company employee                |
| Skill      | Technical or professional skill |
| Project    | Company project                 |
| Department | Employee's department           |

Relationships:

| Relationship     | Description                      |
| ---------------- | -------------------------------- |
| `HAS_SKILL`      | Employee has a skill             |
| `WORKS_ON`       | Employee works on a project      |
| `REQUIRES_SKILL` | Project requires a skill         |
| `BELONGS_TO`     | Employee belongs to a department |

### Graph Structure

```mermaid
graph TD
    Employee -->|HAS_SKILL| Skill
    Employee -->|WORKS_ON| Project
    Project -->|REQUIRES_SKILL| Skill
    Employee -->|BELONGS_TO| Department
```

---

## Main Feature: Find Matching Employees

The main query in the application finds employees who have skills required by a project.

```cypher
MATCH (p:Project {id: $projectId})
MATCH (e:Employee)-[:HAS_SKILL]->(s:Skill)<-[:REQUIRES_SKILL]-(p)
OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
RETURN e, d, collect(s) AS matchingSkills
ORDER BY size(matchingSkills) DESC, e.name
```

In simple terms, the query does this:

1. Find the selected project.
2. Find the skills required by that project.
3. Find employees who have those skills.
4. Count the matching skills.
5. Show the employees with the highest number of matches first.

For example, if a project requires:

```text
Laravel
React
MySQL
```

and an employee has:

```text
Laravel
React
```

the employee will have **2 matching skills out of 3**.

This makes it easy to see which employees are the closest match for a project.

---

## Other Graph Queries

### Employee Skills

```cypher
MATCH (e:Employee {id: $employeeId})-[:HAS_SKILL]->(s:Skill)
RETURN s
ORDER BY s.name
```

This gets all skills connected to an employee.

### Shared Skills

```cypher
MATCH (me:Employee {id: $employeeId})-[:HAS_SKILL]->(s:Skill)<-[:HAS_SKILL]-(other:Employee)
WHERE me <> other
RETURN other.name AS colleague, collect(s.name) AS sharedSkills
```

This finds other employees who share skills with the selected employee.

All queries are stored in:

```text
database/cypher/
```

User input is passed through Cypher parameters instead of being directly added to query strings.

---

# Getting Started

## Requirements

Before running the project, make sure you have:

* PHP 8.2 or higher
* Composer
* Git
* A CognoDB Cloud account

---

## 1. Clone the Project

```bash
git clone <your-repository-url>
cd <project-folder>
```

---

## 2. Install Dependencies

```bash
composer install
```

---

## 3. Create the Environment File

### Windows

```bash
copy .env.example .env
```

### Linux / macOS

```bash
cp .env.example .env
```

Then generate the Laravel application key:

```bash
php artisan key:generate
```

---

# CognoDB Setup

The application needs a CognoDB Cloud instance to store the graph data.

1. Go to the CognoDB Cloud console.
2. Create an account.
3. Create a free C0 instance.
4. Select your preferred region.
5. Copy the database password when it is displayed.
6. Copy the Bolt connection URI.

Add the credentials to your `.env` file:

```env
COGNODB_URI=bolt+s://your-instance.databases.cognodb.cloud
COGNODB_USERNAME=cognodb
COGNODB_PASSWORD=your-password
```

Do not commit the real `.env` file to GitHub.

---

# Load Sample Data

The project includes a sample data loader.

Run:

```bash
php database/seed/cognodb_seed.php
```

The script uses `MERGE`, so running it multiple times will not create duplicate records.

If you want to clear the existing graph and load the data again:

```bash
php database/seed/cognodb_seed.php --fresh
```

---

# Run the Application

Start Laravel:

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

You should see the application dashboard.

---

# Application Pages

### Dashboard

Shows basic information about the graph, including:

* Number of employees
* Number of skills
* Number of projects
* Number of departments
* Relationship information

### Employees

Displays employees with their:

* Name
* Email
* Job title
* Department
* Skills

### Employee Details

Shows everything connected to a selected employee, including their:

* Department
* Skills
* Projects
* Shared skills with other employees

### Projects

Displays available projects and their required skills.

### Matching Employees

From a project, click:

**Find Matching Employees**

The application then searches the graph and displays employees based on how many required skills they have.

### Skills

Shows skills and their relationships with:

* Employees
* Projects

---

# Screenshots

Screenshots of the application are stored in:

```text
screenshots/
```

Recommended screenshots:

```text
screenshots/
├── dashboard.png
├── employees.png
├── employee-details.png
├── projects.png
└── matching-employees.png
```

---

# Project Structure

```text
app/
├── Http/
│   └── Controllers/
│       ├── EmployeeController.php
│       ├── ProjectController.php
│       ├── SkillController.php
│       └── GraphController.php
│
├── Services/
│   └── CognoDbService.php
│
└── Exceptions/
    └── GraphDatabaseException.php

config/
└── cognodb.php

database/
├── cypher/
└── seed/
    └── cognodb_seed.php

resources/
└── views/
    ├── layouts/
    ├── employees/
    ├── projects/
    ├── skills/
    └── errors/

routes/
└── web.php
```

`CognoDbService` is responsible for communicating with CognoDB. Controllers use this service instead of creating database connections themselves.

This keeps the database logic in one place and makes the application easier to maintain.

---

# Error Handling

If CognoDB is unavailable, the application does not expose the database error directly to the user.

Instead, it shows a simple message such as:

```text
The graph database is currently unavailable.
Please try again later.
```

The actual error is logged by the application for debugging.

---

# Deployment

The application can be deployed to a cloud hosting provider that supports Laravel/PHP.

For example:

* Render
* Railway
* Fly.io

The important environment variables are:

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=your-app-key

COGNODB_URI=your-cognodb-uri
COGNODB_USERNAME=cognodb
COGNODB_PASSWORD=your-cognodb-password
```

The database credentials should always be stored as environment variables and should never be committed to the repository.

---

# Security Notes

* `.env` is not committed to Git.
* Database credentials are stored in environment variables.
* Cypher queries use parameters.
* User input is not directly concatenated into Cypher queries.
* Database errors are logged instead of being displayed to users.

---

# Why This Project?

This project demonstrates how a graph database can be used in a practical employee/project management scenario.

The goal is not to show that graph databases replace relational databases. Instead, the project shows a situation where relationships are the main part of the problem.

The **employee → skill → project** relationship makes graph traversal a natural solution.

---

# License

This project is created for learning, demonstration, and portfolio purposes.
