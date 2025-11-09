@extends('layouts.app')
@section('content')
    <div class="container">
        <div>
            <span><a href="{{ route('padres.create') }}" class="btn btn-primary" style="float: right;">Añadir
                    Registro</a></span>
            <center>
                <h2 class="bg-dark text-white p-2 rounded text-center">Registro de padres</h2>
            </center>
        </div>

        <table class="table table-striped table-hover align-middle" id="tabla-padre">
            <thead class="table-primary">
                <tr>
                    <th>id_padre</th>
                    <th>CI</th>
                    <th>Nombres</th>
                    <th>Ap_Paterno</th>
                    <th>Ap_Materno</th>
                    <th>Direccion</th>
                    <th>celular</th>
                    <th>acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($padres as $padre)
                    <tr>
                        <td>{{ $padre->id_padre }}</td>
                        <td>{{ $padre->ci }}</td>
                        <td>{{ $padre->nombres }}</td>
                        <td>{{ $padre->ap_paterno }}</td>
                        <td>{{ $padre->ap_materno }}</td>
                        <td>{{ $padre->direccion }}</td>
                        <td>{{ $padre->celular }}</td>
                        <td>
                            <a href="{{ route('padres.edit', $padre->id_padre) }}"
                                class="btn btn-warning">editar</a>
                            <button type="button" class="btn btn-danger"
                                onclick="borrar('borrarPrro-{{ $padre->id_padre }}')">destruir</button>
                            <form id="borrarPrro-{{ $padre->id_padre }}"
                                action="{{ route('padres.destroy', $padre->id_padre) }}" method="POST">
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
        function borrar(id){
            let confirmar=confirm('seguro que quieres borrar?')
            if (confirmar){
                document.getElementById(id).submit()
            }
        }

        let table = new DataTable('#tabla-padre');
    </script>
@endsection