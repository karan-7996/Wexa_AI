@extends('layouts.dashboard')

@section('title', 'Projects')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Projects</h1>
        <p class="text-muted mb-0">Each project requires certain skills &mdash; find people who have them.</p>
    </div>

    @if (count($projects) === 0)
        <div class="card"><div class="card-body text-center text-muted py-5">
            No projects found in the graph. Run the seed script:
            <code>php database/seed/cognodb_seed.php</code>
        </div></div>
    @else
        <div class="row g-4">
            @foreach ($projects as $project)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-2">{{ $project['name'] }}</h5>
                            <p class="card-text text-muted small">{{ $project['description'] }}</p>

                            <p class="small mb-1"><strong>Required skills</strong></p>
                            <div class="mb-3">
                                @foreach ($project['requiredSkills'] as $skill)
                                    <span class="badge text-bg-warning-subtle text-warning-emphasis border border-warning-subtle me-1 mb-1">{{ $skill }}</span>
                                @endforeach
                            </div>

                            <p class="small text-muted mb-3">
                                Team size: <strong>{{ $project['teamSize'] }}</strong>
                                {{ Str::plural('employee', $project['teamSize']) }}
                            </p>

                            <div class="d-flex gap-2">
                                <a href="{{ route('projects.show', $project['id']) }}"
                                   class="btn btn-sm btn-outline-secondary">Details</a>
                                <a href="{{ route('projects.matching', $project['id']) }}"
                                   class="btn btn-sm btn-success" data-loading>Find Matching Employees</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
