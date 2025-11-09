@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Registrar Horario</h2>
        <form method="POST" action="{{ route('horarios.store') }}">
            @csrf
            <div class="row">
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Turno</label>

                        <select class="form-select" aria-label="Default select example" name="turno">
                            <option value="Manaña" selected>Manaña</option>
                            <option value="Tarde">Tarde</option>
                        </select>
                        @error('turno')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                </div>
                <div class="form-group mb-3 col-8">
                    <label for="exampleFormControlInput1" class="form-label">Codigo de aula</label>
                    <select class="form-select select-aula" aria-label="Default select example" name="id_aula">
                        @foreach ($aulas as $aula)
                            <option value="{{ $aula->id_aula }}">{{ $aula->id_aula }}</option>
                        @endforeach
                    </select>
                    @error('id_aula')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group mc-3 col-2">
                    <label for="exampleFormControlInput1" class="form-label">Aula no registrada?</label>
                    <a href="{{ route('aulas.create') }}" class="btn btn-light m-1">Registrar Aula</a>
                </div>

            </div>
            <button class="btn btn-success m-1" type="submit">Subir</button>
        </form>
    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.select-aula').select2();
        });
    </script>
@endsection
