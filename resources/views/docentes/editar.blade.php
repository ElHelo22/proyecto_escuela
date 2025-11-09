@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Editar Docente</h2>

        <form method="POST" action="{{ route('docentes.update', $docente->id_docente) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Carnet de Identidad</label>
                    <input type="text" name="ci" class="form-control" id="exampleFormControlInput1"
                        placeholder="12345678" value="{{ $docente->ci }}" maxlength="10" required>
                    @error('ci')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-8">
                    <label for="exampleFormControlInput1" class="form-label">Nombres</label>
                    <input type="text" name="nombres" class="form-control" id="exampleFormControlInput1"
                        placeholder="Nombres" value="{{ $docente->nombres }}" maxlength="30" required>
                    @error('nombres')
                        <span class=" text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Apellido Paterno</label>
                    <input type="text" name="ap_paterno" class="form-control" id="exampleFormControlInput1"
                        placeholder="Apellido Paterno" value="{{ $docente->ap_paterno }}" maxlength="20" required>
                    @error('ap_paterno')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Apellido Materno</label>
                    <input type="text" name="ap_materno" class="form-control" id="exampleFormControlInput1"
                        placeholder="Apellido Materno" value="{{ $docente->ap_materno }}" maxlength="20" required>
                    @error('ap_materno')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Telefono</label>
                    <input type="text" name="telefono_docente" class="form-control" id="exampleFormControlInput1"
                        placeholder="20000023" value="{{ $docente->telefono_docente }}" maxlength="20" required>
                    @error('telefono_docente')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Fecha de ingreso</label>
                    <input type="date" name="fecha_ingreso" class="form-control" id="exampleFormControlInput1"
                        placeholder="2000-12-30" value="{{ $docente->fecha_ingreso }}" required>  
                    @error('fecha_ingreso')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-4">
                    <label for="exampleFormControlInput1" class="form-label">Sueldo</label>
                    <input type="text" name="sueldo" class="form-control" id="exampleFormControlInput1"
                        placeholder="20000023" value="{{ $docente->sueldo }}" maxlength="10" required>
                    @error('sueldo')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group mc-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Selecionar materia</label>
                    <select class="form-select" aria-label="Default select example" name="id_materia" required>

                        @foreach ($materias as $materia)
                            <option value="{{ $materia->id_materia }}"
                                {{ $docente->id_materia == $materia->id_materia ? 'selected' : '' }}>
                                {{ $materia->nombre_materia }}
                            </option>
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
