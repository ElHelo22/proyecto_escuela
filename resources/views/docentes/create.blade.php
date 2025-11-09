@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Registrar Docente</h2>
        <form method="POST" action="{{ route('docentes.store') }}">
            @csrf
            <div class="row">
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Carnet de Identidad</label>
                    <input type="text" name="ci" class="form-control" id="exampleFormControlInput1"
                        placeholder="12345678" maxlength="10" required>
                    @error('ci')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-8">
                    <label for="exampleFormControlInput1" class="form-label">Nombres</label>
                    <input type="text" name="nombres" class="form-control" id="exampleFormControlInput1"
                        placeholder="Nombres" maxlength="30" required>
                    @error('nombres')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Apellido Paterno</label>
                    <input type="text" name="ap_paterno" class="form-control" id="exampleFormControlInput1"
                        placeholder="Apellido Paterno" maxlength="20" required>
                    @error('ap_paterno')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Apellido Materno</label>
                    <input type="text" name="ap_materno" class="form-control" id="exampleFormControlInput1"
                        placeholder="Apellido Materno" maxlength="20" required>
                    @error('ap_materno')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Telefono</label>
                    <input type="text" name="telefono_docente" class="form-control" id="exampleFormControlInput1"
                        placeholder="20000023" maxlength="20" required>
                    @error('telefono_docente')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Fecha de ingreso</label>
                    <input type="date" name="fecha_ingreso" class="form-control" id="exampleFormControlInput1"
                        placeholder="20000023" required>
                    @error('sueldo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Sueldo</label>
                    <input type="number" name="sueldo" class="form-control" id="exampleFormControlInput1"
                        placeholder="20000023" maxlength="10" required>
                    @error('sueldo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group mc-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Selecionar materia</label>
                    <select class="form-select select-padre text-dark" aria-label="Default select example" name="id_materia" required>
                        <option value="" selected>Seleccione...</option>
                        @foreach ($materias as $materia)
                            <option value="{{ $materia->id_materia }}">{{ $materia->nombre_materia }}</option>
                        @endforeach
                    </select>
                    @error('id_materia')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mc-3 col-2">
                    <a href="{{ route('materias.create') }}" class="btn btn-light m-1">Registrar Materia</a>
                </div>
            </div>
            <button class="btn btn-success m-1" type="submit">Subir</button>
        </form>
    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.select-padre').select2();
        });
    </script>
@endsection
