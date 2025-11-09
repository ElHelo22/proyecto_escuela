@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('horarios.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de Horarios</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-aula">
            <thead class="table-primary">
                <tr>
                    <th>id_horario</th>
                    <th>Turno</th>
                    <th>cod_Aula desiganada</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($horarios as $horario)
                    <tr>
                        <td>{{ $horario->id_horario }}</td>
                        <td>{{ $horario->turno }}</td>
                        <td>{{ $horario->aula->id_aula }}</td>
                        <td>
                            <a href="{{ route('horarios.edit', $horario->id_horario) }}" class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $horario->id_horario }}')">destruir</button>
                            <form id="borrarPrro-{{ $horario->id_horario }}"
                                action="{{ route('horarios.destroy', $horario->id_horario) }}" method="POST">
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
