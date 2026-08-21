@extends('layouts.dashboard')

@section('title', $skill['name'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('skills.index') }}">Skills</a></li>
            <li class="breadcrumb-item active">{{ $skill['name'] }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>Employees with {{ $skill['name'] }}</strong> <span class="text-muted small">(:HAS_SKILL)</span></div>
                <div class="card-body p-0">
                    @if (count($skill['employees']) === 0)
                        <p class="text-muted text-center py-4 mb-0">No employees have this skill yet.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($skill['employees'] as $employee)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('employees.show', $employee['id']) }}">{{ $employee['name'] }}</a>
                                    <span class="badge text-bg-success-subtle text-success border border-success-subtle">{{ $skill['name'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>Projects requiring {{ $skill['name'] }}</strong> <span class="text-muted small">(:REQUIRES_SKILL)</span></div>
                <div class="card-body p-0">
                    @if (count($skill['projects']) === 0)
                        <p class="text-muted text-center py-4 mb-0">No projects require this skill.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($skill['projects'] as $project)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('projects.show', $project['id']) }}">{{ $project['name'] }}</a>
                                    <a href="{{ route('projects.matching', $project['id']) }}" class="small">Find matches &rarr;</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
