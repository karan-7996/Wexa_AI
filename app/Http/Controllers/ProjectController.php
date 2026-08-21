<?php

namespace App\Http\Controllers;

use App\Exceptions\GraphDatabaseException;
use App\Services\CognoDbService;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private CognoDbService $db)
    {
    }

    public function index(): View
    {
        try {
            $result = $this->db->run(
                'MATCH (p:Project)
                 OPTIONAL MATCH (p)-[:REQUIRES_SKILL]->(s:Skill)
                 OPTIONAL MATCH (member:Employee)-[:WORKS_ON]->(p)
                 RETURN p,
                        collect(DISTINCT s) AS requiredSkills,
                        count(DISTINCT member) AS teamSize
                 ORDER BY p.name'
            );

            $projects = $result->map(function ($record) {
                return [
                    'id' => $record->get('p')->getProperty('id'),
                    'name' => $record->get('p')->getProperty('name'),
                    'description' => $record->get('p')->getProperty('description'),
                    'requiredSkills' => collect($record->get('requiredSkills'))
                        ->map(fn ($s) => $s->getProperty('name'))->sort()->values(),
                    'teamSize' => $record->get('teamSize'),
                ];
            })->toArray();

            return view('projects.index', ['projects' => $projects]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }

    public function show(string $id): View
    {
        try {
            $projectResult = $this->db->run(
                'MATCH (p:Project {id: $id})
                 OPTIONAL MATCH (p)-[:REQUIRES_SKILL]->(s:Skill)
                 RETURN p, collect(DISTINCT s) AS requiredSkills',
                ['id' => $id]
            );

            if ($projectResult->isEmpty()) {
                abort(404);
            }

            $record = $projectResult->first();
            $project = [
                'id' => $record->get('p')->getProperty('id'),
                'name' => $record->get('p')->getProperty('name'),
                'description' => $record->get('p')->getProperty('description'),
                'requiredSkills' => collect($record->get('requiredSkills'))
                    ->map(fn ($s) => ['id' => $s->getProperty('id'), 'name' => $s->getProperty('name')])
                    ->sortBy('name')->values(),
            ];

            $teamResult = $this->db->run(
                'MATCH (e:Employee)-[:WORKS_ON]->(p:Project {id: $id})
                 RETURN e ORDER BY e.name',
                ['id' => $id]
            );

            $team = $teamResult->map(function ($teamRecord) {
                $node = $teamRecord->get('e');

                return [
                    'id' => $node->getProperty('id'),
                    'name' => $node->getProperty('name'),
                    'title' => $node->getProperty('title'),
                ];
            })->toArray();

            return view('projects.show', ['project' => $project, 'team' => $team]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }
}
