<?php

namespace App\Http\Controllers;

use App\Exceptions\GraphDatabaseException;
use App\Services\CognoDbService;
use Illuminate\View\View;

class GraphController extends Controller
{
    public function __construct(private CognoDbService $db)
    {
    }

    public function dashboard(): View
    {
        try {
            $nodeCounts = ['Employee' => 0, 'Skill' => 0, 'Project' => 0, 'Department' => 0];

            $result = $this->db->run('MATCH (n) RETURN labels(n)[0] AS label, count(n) AS total');
            foreach ($result as $record) {
                $nodeCounts[$record->get('label')] = (int) $record->get('total');
            }

            $relResult = $this->db->run(
                'MATCH (a)-[r]->(b)
                 RETURN type(r) AS relationship,
                        labels(a)[0] AS fromLabel, a.name AS fromName,
                        labels(b)[0] AS toLabel, b.name AS toName,
                        count(r) AS total
                 ORDER BY total DESC'
            );

            $relationships = $relResult->map(fn ($record) => [
                'relationship' => $record->get('relationship'),
                'from' => $record->get('fromLabel') . ' · ' . $record->get('fromName'),
                'to' => $record->get('toLabel') . ' · ' . $record->get('toName'),
                'total' => (int) $record->get('total'),
            ])->toArray();

            return view('dashboard', [
                'counts' => $nodeCounts,
                'relationships' => $relationships,
            ]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }

    /**
     * THE graph feature: multi-hop traversal that finds employees whose
     * skills match what a project requires.
     *
     * Path traversed: (Employee)-[:HAS_SKILL]->(Skill)<-[:REQUIRES_SKILL]-(Project)
     */
    public function matchingEmployees(string $projectId): View
    {
        try {
            $projectResult = $this->db->run(
                'MATCH (p:Project {id: $projectId})
                 OPTIONAL MATCH (p)-[:REQUIRES_SKILL]->(s:Skill)
                 RETURN p, collect(s) AS requiredSkills',
                ['projectId' => $projectId]
            );

            if ($projectResult->isEmpty()) {
                abort(404);
            }

            $projectRecord = $projectResult->first();
            $project = [
                'id' => $projectRecord->get('p')->getProperty('id'),
                'name' => $projectRecord->get('p')->getProperty('name'),
                'description' => $projectRecord->get('p')->getProperty('description'),
                'requiredSkills' => collect($projectRecord->get('requiredSkills'))
                    ->map(fn ($s) => $s->getProperty('name'))->sort()->values(),
            ];

            // Multi-hop query: Employee -> Skill <- Project in one traversal.
            $matchResult = $this->db->run(
                'MATCH (p:Project {id: $projectId})
                 MATCH (e:Employee)-[:HAS_SKILL]->(s:Skill)<-[:REQUIRES_SKILL]-(p)
                 OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
                 RETURN e, d, collect(s) AS matchingSkills
                 ORDER BY size(matchingSkills) DESC, e.name',
                ['projectId' => $projectId]
            );

            $requiredCount = $project['requiredSkills']->count();

            $matches = $matchResult->map(function ($record) use ($requiredCount) {
                $skills = collect($record->get('matchingSkills'))
                    ->map(fn ($s) => $s->getProperty('name'))->sort()->values();

                return [
                    'id' => $record->get('e')->getProperty('id'),
                    'name' => $record->get('e')->getProperty('name'),
                    'title' => $record->get('e')->getProperty('title'),
                    'department' => $record->get('d')?->getProperty('name'),
                    'skills' => $skills,
                    'coverage' => $requiredCount > 0 ? round($skills->count() / $requiredCount * 100) : 0,
                ];
            })->toArray();

            return view('projects.matching', [
                'project' => $project,
                'matches' => $matches,
                'requiredCount' => $requiredCount,
            ]);
        } catch (GraphDatabaseException) {
            return view('errors.database');
        }
    }
}
