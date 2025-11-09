@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('aulas.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de Aulas</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-aula">
            <thead class="table-primary">
                <tr>
                    <th>id_aula</th>
                    <th>Capacidad</th>
                    <th>Estado</th>
                    <th>materias</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($aulas as $aula)
                    <tr>
                        <td>{{ $aula->id_aula }}</td>
                        <td>{{ $aula->capacidad }}</td>
                        <td>{{ $aula->estado }}</td>
                        <td>
                            @if (count($aula->materias)<>0)
                            <ul>
                                @foreach ($aula->materias as $materia)
                                    <li>{{ $materia->nombre_materia }}</li>
                                @endforeach
                            </ul>    
                            @else
                                <span style="color: red">Sin materias asignadas</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('aulas.edit', $aula->id_aula) }}" class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $aula->id_aula }}')">destruir</button>
                            <form id="borrarPrro-{{ $aula->id_aula }}"
                                action="{{ route('aulas.destroy', $aula->id_aula) }}" method="POST">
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

        let table = new DataTable('#tabla-aula');
    </script>
@endsection
