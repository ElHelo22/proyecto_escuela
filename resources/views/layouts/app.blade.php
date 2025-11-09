<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unidad Educativa Armada Marina de Bolivia</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-results__option {
            color: black
        }

        .dt-input option {
            color: black
        }
    </style>
</head>

<body class="bg-dark light text-white">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ url('/') }}">Unidad Educativa Armada Marina de Bolivia</a>
        <span class="fs-6">navegando en las aguas de la educacion</span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('padres.index') }}">Padres</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('estudiantes.index') }}">Estudiantes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('materias.index') }}">Materias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('docentes.index') }}">Docentes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('aulas.index') }}">Aulas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('horarios.index') }}">Horarios</a>
                </li>
            </ul>
        </div>
        <br>
        
    </div>
</nav>

<br>


    @yield('content')
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @yield('scripts')

</body>

</html>
