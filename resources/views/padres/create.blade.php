@extends('layouts.app')
@section('content')
    <div class="container">
        <h2 class="fs-5">Registrar Padre</h2>
        <form method="POST" action="{{ route('padres.store') }}">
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
                <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Direccion</label>
                    <input type="text" name="direccion" class="form-control" id="exampleFormControlInput1"
                        placeholder="Av, Onasuyos" maxlength="50" required>
                    @error('direccion')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                 <div class="form-group mb-3 col-6">
                    <label for="exampleFormControlInput1" class="form-label">Celular</label>
                    <input type="text" name="celular" class="form-control" id="exampleFormControlInput1"
                        placeholder="76786456" maxlength="15" required>
                    @error('celular')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

            </div>
            <button class="btn btn-success m-1" type="submit">Subir</button>
        </form>
    </div>
@endsection
