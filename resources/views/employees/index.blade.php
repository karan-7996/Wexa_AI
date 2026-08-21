@extends('layouts.dashboard')

@section('title', 'Employees')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Employees</h1>
            <p class="text-muted mb-0">Everyone in the organization and what connects them.</p>
        </div>
    </div>

    @if (count($employees) === 0)
        <div class="card"><div class="card-body text-center text-muted py-5">
            No employees found in the graph. Run the seed script:
            <code>php database/seed/cognodb_seed.php</code>
        </div></div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Skills</th>
                            <th>Projects</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="fw-semibold">{{ $employee['name'] }}</td>
                                <td class="text-muted small">{{ $employee['email'] }}</td>
                                <td>
                                    @if ($employee['department'])
                                        <span class="badge text-bg-secondary">{{ $employee['department'] }}</span>
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td>
                                    @foreach ($employee['skills']->take(4) as $skill)
                                        <span class="badge text-bg-success-subtle text-success border border-success-subtle">{{ $skill }}</span>
                                    @endforeach
                                    @if ($employee['skills']->count() > 4)
                                        <span class="text-muted small">+{{ $employee['skills']->count() - 4 }}</span>
                                    @endif
                                </td>
                                <td>{{ $employee['projects']->implode(', ') ?: '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('employees.show', $employee['id']) }}"
                                       class="btn btn-sm btn-outline-primary" data-loading>View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
