@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('docentes.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de Docentes</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-docente">
            <thead class="table-primary">
                <tr>
                    <th>id_docente</th>
                    <th>CI</th>
                    <th>Nombres</th>
                    <th>Ap_Paterno</th>
                    <th>Ap_Materno</th>
                    <th>Telefono</th>
                    <th>Ingreso</th>
                    <th>Sueldo</th>
                    <th>Materia</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($docentes as $docente)
                    <tr>
                        <td>{{ $docente->id_docente }}</td>
                        <td>{{ $docente->ci }}</td>
                        <td>{{ $docente->nombres }}</td>
                        <td>{{ $docente->ap_paterno }}</td>
                        <td>{{ $docente->ap_materno }}</td>
                        <td>{{ $docente->telefono_docente }}</td>
                        <td>{{ $docente->fecha_ingreso }}</td>
                        <td>{{ $docente->sueldo }}bs</td>
                        @if ($docente->id_materia != null)
                            <td>{{ $docente->materia->nombre_materia }}</td>
                        @else
                            <td style="color: red">Materia sin asignar</td>
                        @endif
                        <td>
                            <a href="{{ route('docentes.edit', $docente->id_docente) }}" class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $docente->id_docente }}')">destruir</button>
                            <form id="borrarPrro-{{ $docente->id_docente }}"
                                action="{{ route('docentes.destroy', $docente->id_docente) }}" method="POST">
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

        let table = new DataTable('#tabla-docente');
    </script>
@endsection
