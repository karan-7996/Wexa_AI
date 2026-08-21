@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">
                Employee Skill &amp; Project Explorer powered by CognoDB.
                Every page you see is a live Cypher query traversing the graph below.
            </p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            'Employees' => [$counts['Employee'], route('employees.index'), 'primary'],
            'Skills' => [$counts['Skill'], route('skills.index'), 'success'],
            'Projects' => [$counts['Project'], route('projects.index'), 'info'],
            'Departments' => [$counts['Department'], null, 'secondary'],
        ] as $label => [$total, $url, $color])
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <p class="text-uppercase small text-muted mb-1">{{ $label }}</p>
                        <h2 class="fw-bold text-{{ $color }}">{{ $total }}</h2>
                        @if ($url)
                            <a href="{{ $url }}" class="small stretched-link">View all &rarr;</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Why a graph database?</h5>
            <p class="mb-2">The most interesting questions here are about <strong>connections</strong>, not single rows:</p>
            <ul class="mb-2">
                <li>Which employees have the skills required by this project?</li>
                <li>Which skills connect an employee to a project?</li>
                <li>Which projects need a particular skill?</li>
            </ul>
            <p class="mb-0 text-muted">
                In CognoDB these are answered by traversing relationships directly
                &mdash; try the <strong>Find Matching Employees</strong> button on any project.
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><strong>Relationships in the graph</strong></div>
        <div class="card-body p-0">
            @if (count($relationships) === 0)
                <div class="p-4 text-center text-muted">
                    No relationships found yet. Run the seed script:
                    <code>php database/seed/cognodb_seed.php</code>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Relationship</th>
                                <th>From</th>
                                <th>To</th>
                                <th class="text-end">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($relationships as $rel)
                                <tr>
                                    <td><span class="badge text-bg-dark">{{ $rel['relationship'] }}</span></td>
                                    <td>{{ $rel['from'] }}</td>
                                    <td>{{ $rel['to'] }}</td>
                                    <td class="text-end fw-semibold">{{ $rel['total'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
