<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Employee Skill &amp; Project Explorer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f6f8fa; }
        .navbar-brand span { color: #7cb342; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0, 0, 0, .08); }
        .stat-card h2 { font-size: 2.2rem; margin-bottom: 0; }
        .table > :not(caption) > * > * { padding: .75rem; }
        footer { color: #6c757d; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">CognoDB <span>Explorer</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('employees.index') }}">Employees</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('skills.index') }}">Skills</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @yield('content')
</main>

<footer class="border-top py-4 text-center small">
    Employee Skill &amp; Project Explorer &mdash; powered by CognoDB graph database.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Simple loading indication: elements with [data-loading] show a spinner when clicked.
    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-loading]');
        if (!trigger) return;

        if (trigger.tagName === 'A') {
            trigger.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Loading…';
        } else {
            trigger.disabled = true;
            trigger.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Searching…';
        }
    });
</script>
</body>
</html>
