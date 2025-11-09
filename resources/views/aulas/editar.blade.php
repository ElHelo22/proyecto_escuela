@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Editar Aula</h2>

        <form method="POST" action="{{ route('aulas.update', $aula->id_aula) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Capacidad</label>
                    <input type="text" name="capacidad" class="form-control" id="exampleFormControlInput1"
                        placeholder="1,2,3...." value="{{ $aula->capacidad }}" maxlength="4" required>
                    @error('capacidad')
                        <span class=" text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Estado</label>
                    <select class="form-select" aria-label="Default select example" name="estado">
                        <option value="Libre" selected>Libre</option>
                        <option value="Ocupado">Ocupado</option>
                    </select>
                    @error('estado')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                @php
                     $materiasInscritas=$aula->materias->pluck('id_materia')->toArray();
                @endphp
                <div class="form-group mc-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Selecionar Materias </label>
                    @foreach ($materias as $materia)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="materias[]"
                                value="{{ $materia->id_materia }}" id="materia{{ $materia->id_materia }}"
                                {{ in_array($materia->id_materia, $materiasInscritas) ? 'checked' : '' }}>
                            <label class="form-check-label" for="matematicas">{{ $materia->nombre_materia }}</label>
                        </div>
                    @endforeach

                </div>

            </div>
            <button class="btn btn-success m-1" type="submit">Subir</button>
        </form>
    </div>
@endsection
