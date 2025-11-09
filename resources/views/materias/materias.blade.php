@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('materias.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de materias</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-materia">
            <thead class="table-primary">
                <tr>
                    <th>id_materia</th>
                    <th>Nombre de materia</th>
                    <th>Area</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($materias as $materia)
                    <tr>
                        <td>{{ $materia->id_materia }}</td>
                        <td>{{ $materia->nombre_materia }}</td>
                        <td>{{ $materia->area }}</td>
                        <td>
                            <a href="{{ route('materias.edit', $materia->id_materia) }}" class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $materia->id_materia }}')">destruir</button>
                            <form id="borrarPrro-{{ $materia->id_materia }}"
                                action="{{ route('materias.destroy', $materia->id_materia) }}" method="POST">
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

        let table = new DataTable('#tabla-materia');
    </script>
@endsection
