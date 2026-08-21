<?php

namespace App\Http\Controllers;

use App\Exceptions\GraphDatabaseException;
use App\Services\CognoDbService;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function __construct(private CognoDbService $db)
    {
    }

    /**
     * All skills with how many employees have them and how many projects need them.
     */
    public function index(): View
    {
        try {
            $result = $this->db->run(
                'MATCH (s:Skill)
                 OPTIONAL MATCH (e:Employee)-[:HAS_SKILL]->(s)
                 OPTIONAL MATCH (p:Project)-[:REQUIRES_SKILL]->(s)
                 RETURN s.name AS name, s.id AS id,
                        count(DISTINCT e) AS employeeCount,
                        count(DISTINCT p) AS projectCount
                 ORDER BY name'
            );

            $skills = $result->map(fn ($record) => [
                'id' => $record->get('id'),
                'name' => $record->get('name'),
                'employeeCount' => $record->get('employeeCount'),
                'projectCount' => $record->get('projectCount'),
            ])->toArray();

            return view('skills.index', ['skills' => $skills]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }

    /**
     * One skill plus everyone and everything connected to it.
     */
    public function show(string $id): View
    {
        try {
            $result = $this->db->run(
                'MATCH (s:Skill {id: $id})
                 OPTIONAL MATCH (e:Employee)-[:HAS_SKILL]->(s)
                 OPTIONAL MATCH (p:Project)-[:REQUIRES_SKILL]->(s)
                 RETURN s,
                        collect(DISTINCT e) AS employees,
                        collect(DISTINCT p) AS projects',
                ['id' => $id]
            );

            if ($result->isEmpty()) {
                abort(404);
            }

            $record = $result->first();
            $skill = [
                'id' => $record->get('s')->getProperty('id'),
                'name' => $record->get('s')->getProperty('name'),
                'employees' => collect($record->get('employees'))
                    ->map(fn ($e) => ['id' => $e->getProperty('id'), 'name' => $e->getProperty('name')])
                    ->sortBy('name')->values(),
                'projects' => collect($record->get('projects'))
                    ->map(fn ($p) => ['id' => $p->getProperty('id'), 'name' => $p->getProperty('name')])
                    ->sortBy('name')->values(),
            ];

            return view('skills.show', ['skill' => $skill]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }
}
