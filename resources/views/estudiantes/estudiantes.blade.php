@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('estudiantes.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de estudiantes</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-estudiante">
            <thead class="table-primary">
                <tr>
                    <th>id_estudiante</th>
                    <th>CI</th>
                    <th>Nombres</th>
                    <th>Ap_Paterno</th>
                    <th>Ap_Materno</th>
                    <th>RUDE</th>
                    <th>Grado</th>
                    <th>Padre</th>
                    <th>Materias Inscritas</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($estudiantes as $estudiante)
                    <tr>
                        <td>{{ $estudiante->id_estudiante }}</td>
                        <td>{{ $estudiante->ci }}</td>
                        <td>{{ $estudiante->nombres }}</td>
                        <td>{{ $estudiante->ap_paterno }}</td>
                        <td>{{ $estudiante->ap_materno }}</td>
                        <td>{{ $estudiante->rude }}</td>
                        <td>{{ $estudiante->grado }}</td>
                        @if ($estudiante->id_padre != null)
                            <td>{{ $estudiante->padre->nombres }} {{ $estudiante->padre->ap_paterno }}</td>
                        @else
                            <td style="color: red">Sin Padre/tutor</td>
                        @endif
                        <td>
                            {{-- @foreach ($EstMat as $est_mat)
                                @if ($est_mat->id_estudiante == $estudiante->id_estudiante)
                                    <span>{{ $est_mat->id_materia }},</span>
                                @endif
                            @endforeach --}}
                            <ul>
                                @foreach ($estudiante->materias as $materia)
                                    <li>{{ $materia->nombre_materia }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="{{ route('estudiantes.edit', $estudiante->id_estudiante) }}"
                                class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $estudiante->id_estudiante }}')">destruir</button>
                            <form id="borrarPrro-{{ $estudiante->id_estudiante }}"
                                action="{{ route('estudiantes.destroy', $estudiante->id_estudiante) }}" method="POST">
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

        let table = new DataTable('#tabla-estudiante');
    </script>
@endsection
