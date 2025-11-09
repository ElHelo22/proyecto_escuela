@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('estudiante_materia.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de estudiante_materia</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-est_mat">
            <thead class="table-primary">
                <tr>
                    <th>id_est_mat</th>
                    <th>Nombre del estudiante</th>
                    <th>Nombre de materia</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($estudiante_materia as $est_mat)
                    <tr>
                        <td>{{ $est_mat->id_est_mat }}</td>
                        <td>{{ $est_mat->id_estudiante }}</td>
                        <td>{{ $est_mat->id_materia }}</td>
                        <td>
                            <a href="{{ route('estudiante_materia.edit', $est_mat->id_materia) }}" class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $est_mat->id_materia }}')">destruir</button>
                            <form id="borrarPrro-{{ $est_mat->id_materia }}"
                                action="{{ route('estudiante_materia.destroy', $est_mat->id_materia) }}" method="POST">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
@section('scripts')
    <script>
        function borrar(id) {
            let confirmar = confirm('seguro que quieres borrar?')
            if (confirmar) {
                document.getElementById(id).submit()
            }
        }

        let table = new DataTable('#tabla-est_mat');
    </script>
@endsection
