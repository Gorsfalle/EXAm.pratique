<!DOCTYPE html>
<html>
<head>
    <title>RH Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 220px; height: 100vh;">
        <h4>RH-Manager</h4>
        <hr>
        <a href="{{ route('employees.index') }}" class="btn btn-success w-100 mb-2">
            Liste du personnel
        </a>
        <a href="{{ route('employees.create') }}" class="btn btn-outline-light w-100">
            Nouvel employé
        </a>
    </div>

    <!-- Content -->
    <div class="p-4 w-100">
        @yield('content')
    </div>

</div>

</body>
</html>