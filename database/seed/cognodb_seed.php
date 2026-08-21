<?php

/**
 * Seeds CognoDB with realistic sample data for the Employee Skill & Project Explorer.
 *
 * Safe to run again: every write uses MERGE, so duplicates are never created.
 * Run with --fresh to wipe the graph first (MATCH (n) DETACH DELETE n).
 *
 * Usage:
 *   php database/seed/cognodb_seed.php
 *   php database/seed/cognodb_seed.php --fresh
 *
 * Credentials are read from the .env file (COGNODB_URI, COGNODB_USERNAME, COGNODB_PASSWORD).
 */

use App\Services\CognoDbService;
use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$db = $app->make(CognoDbService::class);

$fresh = in_array('--fresh', $_SERVER['argv'] ?? [], true);

if ($fresh) {
    echo "Wiping existing graph data...\n";
    $db->run('MATCH (n) DETACH DELETE n');
}

// ---------------------------------------------------------------------
// Nodes
// ---------------------------------------------------------------------

$departments = [
    ['id' => 'engineering', 'name' => 'Engineering'],
    ['id' => 'hr', 'name' => 'HR'],
    ['id' => 'operations', 'name' => 'Operations'],
];

$skills = [
    ['id' => 'laravel', 'name' => 'Laravel'],
    ['id' => 'php', 'name' => 'PHP'],
    ['id' => 'react', 'name' => 'React'],
    ['id' => 'javascript', 'name' => 'JavaScript'],
    ['id' => 'mysql', 'name' => 'MySQL'],
    ['id' => 'python', 'name' => 'Python'],
    ['id' => 'aws', 'name' => 'AWS'],
    ['id' => 'docker', 'name' => 'Docker'],
    ['id' => 'nodejs', 'name' => 'Node.js'],
    ['id' => 'git', 'name' => 'Git'],
];

$employees = [
    ['id' => 'karan', 'name' => 'Karan', 'email' => 'karan@example.com', 'title' => 'Senior Backend Developer'],
    ['id' => 'rahul', 'name' => 'Rahul', 'email' => 'rahul@example.com', 'title' => 'Backend Developer'],
    ['id' => 'priya', 'name' => 'Priya', 'email' => 'priya@example.com', 'title' => 'Frontend Developer'],
    ['id' => 'amit', 'name' => 'Amit', 'email' => 'amit@example.com', 'title' => 'DevOps Engineer'],
    ['id' => 'neha', 'name' => 'Neha', 'email' => 'neha@example.com', 'title' => 'HR Manager'],
    ['id' => 'arjun', 'name' => 'Arjun', 'email' => 'arjun@example.com', 'title' => 'Full Stack Developer'],
    ['id' => 'riya', 'name' => 'Riya', 'email' => 'riya@example.com', 'title' => 'Data Analyst'],
    ['id' => 'vikas', 'name' => 'Vikas', 'email' => 'vikas@example.com', 'title' => 'Full Stack Developer'],
    ['id' => 'anjali', 'name' => 'Anjali', 'email' => 'anjali@example.com', 'title' => 'Technical Writer'],
    ['id' => 'rohit', 'name' => 'Rohit', 'email' => 'rohit@example.com', 'title' => 'Backend Developer'],
];

$projects = [
    ['id' => 'crm-system', 'name' => 'CRM System', 'description' => 'Customer relationship platform for tracking leads, deals and client communication.'],
    ['id' => 'hr-management', 'name' => 'HR Management', 'description' => 'Internal portal for attendance, payroll and employee records.'],
    ['id' => 'travel-booking', 'name' => 'Travel Booking', 'description' => 'Online booking engine for flights and hotels with live pricing.'],
    ['id' => 'hospital-management', 'name' => 'Hospital Management', 'description' => 'Patient records, appointments and billing system for clinics.'],
    ['id' => 'ecommerce', 'name' => 'E-Commerce', 'description' => 'Online store with catalog, cart and payment integration.'],
];

// ---------------------------------------------------------------------
// Relationships
// ---------------------------------------------------------------------

$belongsTo = [
    ['employeeId' => 'karan', 'departmentId' => 'engineering'],
    ['employeeId' => 'rahul', 'departmentId' => 'engineering'],
    ['employeeId' => 'priya', 'departmentId' => 'engineering'],
    ['employeeId' => 'amit', 'departmentId' => 'operations'],
    ['employeeId' => 'neha', 'departmentId' => 'hr'],
    ['employeeId' => 'arjun', 'departmentId' => 'engineering'],
    ['employeeId' => 'riya', 'departmentId' => 'operations'],
    ['employeeId' => 'vikas', 'departmentId' => 'engineering'],
    ['employeeId' => 'anjali', 'departmentId' => 'hr'],
    ['employeeId' => 'rohit', 'departmentId' => 'engineering'],
];

$hasSkill = [
    ['employeeId' => 'karan', 'skillId' => 'laravel'],
    ['employeeId' => 'karan', 'skillId' => 'php'],
    ['employeeId' => 'karan', 'skillId' => 'mysql'],
    ['employeeId' => 'karan', 'skillId' => 'git'],

    ['employeeId' => 'rahul', 'skillId' => 'php'],
    ['employeeId' => 'rahul', 'skillId' => 'laravel'],
    ['employeeId' => 'rahul', 'skillId' => 'docker'],
    ['employeeId' => 'rahul', 'skillId' => 'aws'],

    ['employeeId' => 'priya', 'skillId' => 'react'],
    ['employeeId' => 'priya', 'skillId' => 'javascript'],
    ['employeeId' => 'priya', 'skillId' => 'nodejs'],
    ['employeeId' => 'priya', 'skillId' => 'git'],

    ['employeeId' => 'amit', 'skillId' => 'python'],
    ['employeeId' => 'amit', 'skillId' => 'aws'],
    ['employeeId' => 'amit', 'skillId' => 'docker'],
    ['employeeId' => 'amit', 'skillId' => 'mysql'],

    ['employeeId' => 'neha', 'skillId' => 'python'],
    ['employeeId' => 'neha', 'skillId' => 'git'],

    ['employeeId' => 'arjun', 'skillId' => 'nodejs'],
    ['employeeId' => 'arjun', 'skillId' => 'javascript'],
    ['employeeId' => 'arjun', 'skillId' => 'aws'],
    ['employeeId' => 'arjun', 'skillId' => 'docker'],

    ['employeeId' => 'riya', 'skillId' => 'python'],
    ['employeeId' => 'riya', 'skillId' => 'mysql'],
    ['employeeId' => 'riya', 'skillId' => 'git'],

    ['employeeId' => 'vikas', 'skillId' => 'react'],
    ['employeeId' => 'vikas', 'skillId' => 'javascript'],
    ['employeeId' => 'vikas', 'skillId' => 'php'],

    ['employeeId' => 'anjali', 'skillId' => 'python'],
    ['employeeId' => 'anjali', 'skillId' => 'git'],
    ['employeeId' => 'anjali', 'skillId' => 'mysql'],

    ['employeeId' => 'rohit', 'skillId' => 'laravel'],
    ['employeeId' => 'rohit', 'skillId' => 'php'],
    ['employeeId' => 'rohit', 'skillId' => 'react'],
    ['employeeId' => 'rohit', 'skillId' => 'git'],
];

$worksOn = [
    ['employeeId' => 'karan', 'projectId' => 'crm-system'],
    ['employeeId' => 'rahul', 'projectId' => 'crm-system'],
    ['employeeId' => 'priya', 'projectId' => 'crm-system'],
    ['employeeId' => 'rohit', 'projectId' => 'crm-system'],

    ['employeeId' => 'neha', 'projectId' => 'hr-management'],
    ['employeeId' => 'anjali', 'projectId' => 'hr-management'],
    ['employeeId' => 'vikas', 'projectId' => 'hr-management'],

    ['employeeId' => 'arjun', 'projectId' => 'travel-booking'],
    ['employeeId' => 'amit', 'projectId' => 'travel-booking'],
    ['employeeId' => 'priya', 'projectId' => 'travel-booking'],

    ['employeeId' => 'riya', 'projectId' => 'hospital-management'],
    ['employeeId' => 'karan', 'projectId' => 'hospital-management'],
    ['employeeId' => 'anjali', 'projectId' => 'hospital-management'],

    ['employeeId' => 'vikas', 'projectId' => 'ecommerce'],
    ['employeeId' => 'rahul', 'projectId' => 'ecommerce'],
    ['employeeId' => 'rohit', 'projectId' => 'ecommerce'],
];

$requiresSkill = [
    ['projectId' => 'crm-system', 'skillId' => 'laravel'],
    ['projectId' => 'crm-system', 'skillId' => 'react'],
    ['projectId' => 'crm-system', 'skillId' => 'mysql'],
    ['projectId' => 'crm-system', 'skillId' => 'git'],

    ['projectId' => 'hr-management', 'skillId' => 'python'],
    ['projectId' => 'hr-management', 'skillId' => 'mysql'],
    ['projectId' => 'hr-management', 'skillId' => 'git'],

    ['projectId' => 'travel-booking', 'skillId' => 'nodejs'],
    ['projectId' => 'travel-booking', 'skillId' => 'javascript'],
    ['projectId' => 'travel-booking', 'skillId' => 'aws'],
    ['projectId' => 'travel-booking', 'skillId' => 'docker'],

    ['projectId' => 'hospital-management', 'skillId' => 'python'],
    ['projectId' => 'hospital-management', 'skillId' => 'mysql'],
    ['projectId' => 'hospital-management', 'skillId' => 'docker'],

    ['projectId' => 'ecommerce', 'skillId' => 'react'],
    ['projectId' => 'ecommerce', 'skillId' => 'javascript'],
    ['projectId' => 'ecommerce', 'skillId' => 'nodejs'],
    ['projectId' => 'ecommerce', 'skillId' => 'php'],
];

// ---------------------------------------------------------------------
// Write everything with MERGE (idempotent)
// ---------------------------------------------------------------------

try {
    if ($fresh) {
        $db->run('MATCH (n) DETACH DELETE n');
    }

    $db->run(
        'UNWIND $rows AS row MERGE (d:Department {id: row.id}) SET d.name = row.name',
        ['rows' => $departments]
    );
    echo 'Departments created: ' . count($departments) . "\n";

    $db->run(
        'UNWIND $rows AS row MERGE (s:Skill {id: row.id}) SET s.name = row.name',
        ['rows' => $skills]
    );
    echo 'Skills created: ' . count($skills) . "\n";

    $db->run(
        'UNWIND $rows AS row MERGE (e:Employee {id: row.id}) SET e.name = row.name, e.email = row.email, e.title = row.title',
        ['rows' => $employees]
    );
    echo 'Employees created: ' . count($employees) . "\n";

    $db->run(
        'UNWIND $rows AS row MERGE (p:Project {id: row.id}) SET p.name = row.name, p.description = row.description',
        ['rows' => $projects]
    );
    echo 'Projects created: ' . count($projects) . "\n";

    $db->run(
        'UNWIND $rows AS row MATCH (e:Employee {id: row.employeeId}) MATCH (d:Department {id: row.departmentId}) MERGE (e)-[:BELONGS_TO]->(d)',
        ['rows' => $belongsTo]
    );

    $db->run(
        'UNWIND $rows AS row MATCH (e:Employee {id: row.employeeId}) MATCH (s:Skill {id: row.skillId}) MERGE (e)-[:HAS_SKILL]->(s)',
        ['rows' => $hasSkill]
    );

    $db->run(
        'UNWIND $rows AS row MATCH (e:Employee {id: row.employeeId}) MATCH (p:Project {id: row.projectId}) MERGE (e)-[:WORKS_ON]->(p)',
        ['rows' => $worksOn]
    );

    $db->run(
        'UNWIND $rows AS row MATCH (p:Project {id: row.projectId}) MATCH (s:Skill {id: row.skillId}) MERGE (p)-[:REQUIRES_SKILL]->(s)',
        ['rows' => $requiresSkill]
    );

    echo 'Relationships created: '
        . count($belongsTo) . " BELONGS_TO, "
        . count($hasSkill) . " HAS_SKILL, "
        . count($worksOn) . " WORKS_ON, "
        . count($requiresSkill) . " REQUIRES_SKILL\n";

    // Quick verification summary straight from the graph.
    $counts = $db->run('MATCH (n) RETURN labels(n)[0] AS label, count(n) AS total ORDER BY label');
    echo "\nGraph summary:\n";
    foreach ($counts as $record) {
        echo sprintf("  %-12s %d\n", $record->get('label'), $record->get('total'));
    }

    echo "\nSeed completed successfully.\n";
} catch (\App\Exceptions\GraphDatabaseException $e) {
    fwrite(STDERR, "\nSeed failed: could not reach CognoDB. Check COGNODB_URI / COGNODB_PASSWORD in your .env file.\n");
    exit(1);
}
