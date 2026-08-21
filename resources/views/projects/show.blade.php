@extends('layouts.dashboard')

@section('title', $project['name'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
            <li class="breadcrumb-item active">{{ $project['name'] }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="mb-2">{{ $project['name'] }}</h4>
                    <p class="text-muted">{{ $project['description'] }}</p>

                    <p class="small mb-1"><strong>Required skills</strong> <span class="text-muted">(:REQUIRES_SKILL)</span></p>
                    @if (count($project['requiredSkills']) === 0)
                        <p class="text-muted mb-0">No required skills recorded.</p>
                    @else
                        @foreach ($project['requiredSkills'] as $skill)
                            <a href="{{ route('skills.show', $skill['id']) }}"
                               class="btn btn-sm btn-outline-warning me-1 mb-1">{{ $skill['name'] }}</a>
                        @endforeach
                    @endif
                </div>
            </div>

            <a href="{{ route('projects.matching', $project['id']) }}" class="btn btn-success" data-loading>
                Find Matching Employees
            </a>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>Current team</strong> <span class="text-muted small">(:WORKS_ON)</span></div>
                <div class="card-body p-0">
                    @if (count($team) === 0)
                        <p class="text-muted text-center py-4 mb-0">No employees assigned to this project yet.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($team as $member)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('employees.show', $member['id']) }}">{{ $member['name'] }}</a>
                                    <span class="text-muted small">{{ $member['title'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
