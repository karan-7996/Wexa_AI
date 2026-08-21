@extends('layouts.dashboard')

@section('title', 'Matching Employees · ' . $project['name'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
            <li class="breadcrumb-item"><a href="{{ route('projects.show', $project['id']) }}">{{ $project['name'] }}</a></li>
            <li class="breadcrumb-item active">Matching Employees</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 mb-1">Matching Employees for {{ $project['name'] }}</h1>
        <p class="text-muted mb-2">
            Found by traversing the graph:
            <code>(Employee)-[:HAS_SKILL]-&gt;(Skill)&lt;-[:REQUIRES_SKILL]-(Project)</code>
        </p>
        <div>
            @foreach ($project['requiredSkills'] as $skill)
                <span class="badge text-bg-warning-subtle text-warning-emphasis border border-warning-subtle me-1">{{ $skill }}</span>
            @endforeach
        </div>
    </div>

    @if (count($matches) === 0)
        <div class="card"><div class="card-body text-center text-muted py-5">
            No employees in the graph have any of the skills this project requires.
        </div></div>
    @else
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ count($matches) }} {{ Str::plural('match', count($matches)) }} found</strong>
                <span class="text-muted small">sorted by best skill coverage</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Matching Skills</th>
                            <th>Coverage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($matches as $match)
                            <tr>
                                <td>
                                    <a href="{{ route('employees.show', $match['id']) }}" class="fw-semibold">{{ $match['name'] }}</a>
                                    <div class="text-muted small">{{ $match['title'] }}</div>
                                </td>
                                <td>
                                    @if ($match['department'])
                                        <span class="badge text-bg-secondary">{{ $match['department'] }}</span>
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td>
                                    @foreach ($match['skills'] as $skill)
                                        <span class="badge text-bg-success">{{ $skill }}</span>
                                    @endforeach
                                </td>
                                <td style="min-width: 140px;">
                                    <div class="progress" role="progressbar"
                                         aria-label="Skill coverage" aria-valuenow="{{ $match['coverage'] }}"
                                         aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar bg-success"
                                             style="width: {{ $match['coverage'] }}%">{{ $match['coverage'] }}%</div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <p class="small text-muted mb-1">The Cypher query behind this page:</p>
                <pre class="mb-0 small"><code>MATCH (p:Project {id: $projectId})
MATCH (e:Employee)-[:HAS_SKILL]->(s:Skill)<-[:REQUIRES_SKILL]-(p)
OPTIONAL MATCH (e)-[:BELONGS_TO]->(d:Department)
RETURN e, d, collect(s) AS matchingSkills
ORDER BY size(matchingSkills) DESC, e.name</code></pre>
            </div>
        </div>
    @endif
@endsection
