@extends('layouts.dashboard')

@section('title', 'Skills')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Skills</h1>
        <p class="text-muted mb-0">Every skill node, with how it connects people and projects.</p>
    </div>

    @if (count($skills) === 0)
        <div class="card"><div class="card-body text-center text-muted py-5">
            No skills found in the graph. Run the seed script:
            <code>php database/seed/cognodb_seed.php</code>
        </div></div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Skill</th>
                            <th class="text-center">Employees with this skill</th>
                            <th class="text-center">Projects requiring it</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skills as $skill)
                            <tr>
                                <td>
                                    <a href="{{ route('skills.show', $skill['id']) }}" class="fw-semibold">{{ $skill['name'] }}</a>
                                </td>
                                <td class="text-center"><span class="badge text-bg-success">{{ $skill['employeeCount'] }}</span></td>
                                <td class="text-center"><span class="badge text-bg-warning text-dark">{{ $skill['projectCount'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
