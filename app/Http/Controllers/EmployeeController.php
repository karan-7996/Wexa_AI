<?php

namespace App\Http\Controllers;

use App\Exceptions\GraphDatabaseException;
use App\Services\CognoDbService;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(private CognoDbService $db)
    {
    }

    public function index(): View
    {
        try {
            $result = $this->db->run(
                'MATCH (e:Employee)
                 OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
                 OPTIONAL MATCH (e)-[:HAS_SKILL]->(s:Skill)
                 OPTIONAL MATCH (e)-[:WORKS_ON]->(p:Project)
                 RETURN e, d,
                        collect(DISTINCT s) AS skills,
                        collect(DISTINCT p) AS projects
                 ORDER BY e.name'
            );

            $employees = $result->map(function ($record) {
                return [
                    'id' => $record->get('e')->getProperty('id'),
                    'name' => $record->get('e')->getProperty('name'),
                    'email' => $record->get('e')->getProperty('email'),
                    'title' => $record->get('e')->getProperty('title'),
                    'department' => $record->get('d')?->getProperty('name'),
                    'skills' => collect($record->get('skills'))->map(fn ($s) => $s->getProperty('name'))->sort()->values(),
                    'projects' => collect($record->get('projects'))->map(fn ($p) => $p->getProperty('name'))->sort()->values(),
                ];
            })->toArray();

            return view('employees.index', ['employees' => $employees]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }

    public function show(string $id): View
    {
        try {
            $result = $this->db->run(
                'MATCH (e:Employee {id: $id})
                 OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
                 OPTIONAL MATCH (e)-[:HAS_SKILL]->(s:Skill)
                 OPTIONAL MATCH (e)-[:WORKS_ON]->(p:Project)
                 RETURN e, d,
                        collect(DISTINCT s) AS skills,
                        collect(DISTINCT p) AS projects',
                ['id' => $id]
            );

            if ($result->isEmpty()) {
                abort(404);
            }

            $record = $result->first();
            $employee = [
                'id' => $record->get('e')->getProperty('id'),
                'name' => $record->get('e')->getProperty('name'),
                'email' => $record->get('e')->getProperty('email'),
                'title' => $record->get('e')->getProperty('title'),
                'department' => $record->get('d')?->getProperty('name'),
                'departmentId' => $record->get('d')?->getProperty('id'),
                'skills' => collect($record->get('skills'))
                    ->map(fn ($s) => ['id' => $s->getProperty('id'), 'name' => $s->getProperty('name')])
                    ->sortBy('name')->values(),
                'projects' => collect($record->get('projects'))
                    ->map(fn ($p) => ['id' => $p->getProperty('id'), 'name' => $p->getProperty('name')])
                    ->sortBy('name')->values(),
            ];

            return view('employees.show', ['employee' => $employee]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }
}
