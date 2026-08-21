@extends('layouts.dashboard')

@section('title', $employee['name'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
            <li class="breadcrumb-item active">{{ $employee['name'] }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="display-6 mb-2">&#128100;</div>
                    <h4 class="mb-1">{{ $employee['name'] }}</h4>
                    <p class="text-muted mb-3">{{ $employee['title'] }}</p>

                    <dl class="row text-start small mb-0">
                        <dt class="col-5">Email</dt>
                        <dd class="col-7">{{ $employee['email'] }}</dd>
                        <dt class="col-5">Department</dt>
                        <dd class="col-7">
                            @if ($employee['department'])
                                <span class="badge text-bg-secondary">{{ $employee['department'] }}</span>
                            @else
                                &mdash;
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white"><strong>Skills</strong> <span class="text-muted small">(:HAS_SKILL)</span></div>
                <div class="card-body">
                    @if (count($employee['skills']) === 0)
                        <p class="text-muted mb-0">This employee has no skills recorded yet.</p>
                    @else
                        @foreach ($employee['skills'] as $skill)
                            <a href="{{ route('skills.show', $skill['id']) }}"
                               class="btn btn-sm btn-outline-success me-1 mb-1">{{ $skill['name'] }}</a>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white"><strong>Projects</strong> <span class="text-muted small">(:WORKS_ON)</span></div>
                <div class="card-body">
                    @if (count($employee['projects']) === 0)
                        <p class="text-muted mb-0">This employee is not assigned to any project.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($employee['projects'] as $project)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <a href="{{ route('projects.show', $project['id']) }}">{{ $project['name'] }}</a>
                                    <span class="badge text-bg-info text-dark">Project</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
