@extends('layouts.app')
@section('content')
    <div class="container text-center mt-5">
        <h1 class="display-5 fw-bold text-primary">Bienvenido al Sistema Escolar</h1>
        <p class="lead">Gestiona estudiantes, padres, docentes y materias.</p>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-primary btn-lg mt-3">Ingresar al sistema</a>
    </div>

    <div class="container text-center mt-5">
        <h2 class="fw-bold text-primary mb-4">Lista de Integrantes</h2>

        <ul class="list-group bg-dark dark w-50 mx-auto shadow">
            <li class="list-group-item bg-dark text-light fw-semibold border-secondary">1. Apaza Mamani Helmer Rudel</li>
            <li class="list-group-item bg-dark text-light fw-semibold border-secondary">2. Chavez Mamani Joel Alexis</li>
            <li class="list-group-item bg-dark text-light fw-semibold border-secondary">3. Mamani Quiste Miguel Angel</li>
            <li class="list-group-item bg-dark text-light fw-semibold border-secondary">4. Tudela Limachi Fabiola Maribel</li>
        </ul>
    </div>


    <footer class="text-center mt-5 text-muted">
        <p>© 2025 Escuela Aguas del pacifico | Proyecto Laravel</p>
    </footer>
@endsection
