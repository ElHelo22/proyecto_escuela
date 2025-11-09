@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Registrar Estudiante</h2>
        <form method="post" action="{{ route('estudiantes.store') }}">
            @csrf
            <div class="row">
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Carnet de Identidad</label>
                    <input type="text" name="ci" class="form-control" id="exampleFormControlInput1"
                        placeholder="12345678" maxlength="10">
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
                <div class="form-group mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Codigo RUDE</label>
                    <input type="text" name="rude" class="form-control" id="exampleFormControlInput1"
                        placeholder="20000023" maxlength="30" required>
                    @error('rude')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <select class="form-select" aria-label="Default select example" name="grado" required>
                        <option value="" selected>Grado</option>
                        <option value="1">1ro</option>
                        <option value="2">2do</option>
                        <option value="3">3ro</option>
                        <option value="4">4to</option>
                        <option value="5">5to</option>
                        <option value="6">6to</option>
                    </select>
                    @error('grado')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <select class="form-select" aria-label="Default select example" name="paralelo" required>
                        <option value="" selected>Paralelo</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                    </select>
                    @error('paralelo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mc-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Selecionar padre</label>
                    <select class="form-select select-padre text-dark" aria-label="Default select example" name="id_padre"
                        required>
                        <option value="" selected>Seleccione...</option>
                        @foreach ($padres as $padre)
                            <option value="{{ $padre->id_padre }}">{{ $padre->nombres }} {{ $padre->ap_paterno }}</option>
                        @endforeach
                    </select>
                    @error('id_padre')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mc-3 col-2">
                    <label for="exampleFormControlInput1" class="form-label">Padre no registrado?</label>
                    <a href="{{ route('padres.create') }}" class="btn btn-light m-1">Registrar Padre</a>
                </div>
                <div class="form-group mc-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Selecionar Materias a inscribir/editar</label>
                    @foreach ($materias as $materia)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="materias[]"
                                value="{{ $materia->id_materia }}" id="materia{{ $materia->id_materia }}">
                            <label class="form-check-label" for="materia{{ $materia->id_materia }}">
                                {{ $materia->nombre_materia }}
                            </label>
                        </div>
                    @endforeach
    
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
