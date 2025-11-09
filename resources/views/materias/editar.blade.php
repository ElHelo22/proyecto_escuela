@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Editar Materia</h2>

        <form method="POST" action="{{ route('materias.update', $materia->id_materia) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="form-group mb-3 col-8">
                    <label for="exampleFormControlInput1" class="form-label">Nombre de Materia</label>
                    <input type="text" name="nombre_materia" class="form-control" id="exampleFormControlInput1"
                        placeholder="Nombre de materia" value="{{ $materia->nombre_materia }}" maxlength="20" required>
                    @error('nombre_materia')
                        <span class=" text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Area</label>
                    <input type="text" name="area" class="form-control" id="exampleFormControlInput1"
                        placeholder="Area" value="{{ $materia->area }}" maxlength="30" required>
                    @error('area')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

            </div>
            <button class="btn btn-success m-1" type="submit">Subir</button>
        </form>
    </div>
@endsection
