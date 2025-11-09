<?php

use App\Http\Controllers\AulaController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\EstudianteMateriaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\PadreController;
use App\Http\Controllers\SumaController;
use App\Models\EstudianteMateria;
use App\Models\Horario;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('bootstras', function () {
    return view(('bootstras'));
});

Route::controller(EstudianteController::class)->prefix('estudiantes')->group(function () {
    Route::get('/', 'index')->name('estudiantes.index');
    Route::get('/create', 'create')->name('estudiantes.create');
    Route::post('/', 'store')->name('estudiantes.store');
    Route::get('/{id_estudiante}', 'edit')->name('estudiantes.edit');
    Route::put('/{id_estudiante}', 'update')->name('estudiantes.update');
    Route::delete('/{id_estudiante}', 'destroy')->name('estudiantes.destroy');
});

Route::controller(PadreController::class)->prefix('padres')->group(function () {
    Route::get('/', 'index')->name('padres.index');
    Route::get('/create', 'create')->name('padres.create');
    Route::post('/', 'store')->name('padres.store');
    Route::get('/{id_padre}', 'edit')->name('padres.edit');
    Route::put('/{id_padre}', 'update')->name('padres.update');
    Route::delete('/{id_padre}', 'destroy')->name('padres.destroy');
});

Route::controller(MateriaController::class)->prefix('materias')->group(function () {
    Route::get('/', 'index')->name('materias.index');
    Route::get('/create', 'create')->name('materias.create');
    Route::post('/', 'store')->name('materias.store');
    Route::get('/{id_materia}', 'edit')->name('materias.edit');
    Route::put('/{id_materia}', 'update')->name('materias.update');
    Route::delete('/{id_materia}', 'destroy')->name('materias.destroy');
});

Route::controller(DocenteController::class)->prefix('docentes')->group(function () {
    Route::get('/', 'index')->name('docentes.index');
    Route::get('/create', 'create')->name('docentes.create');
    Route::post('/', 'store')->name('docentes.store');
    Route::get('/{id_docente}', 'edit')->name('docentes.edit');
    Route::put('/{id_docente}', 'update')->name('docentes.update');
    Route::delete('/{id_docente}', 'destroy')->name('docentes.destroy');
});

Route::controller(AulaController::class)->prefix('aulas')->group(function () {
    Route::get('/', 'index')->name('aulas.index');
    Route::get('/create', 'create')->name('aulas.create');
    Route::post('/', 'store')->name('aulas.store');
    Route::get('/{id_aula}', 'edit')->name('aulas.edit');
    Route::put('/{id_aula}', 'update')->name('aulas.update');
    Route::delete('/{id_aula}', 'destroy')->name('aulas.destroy');
});

Route::controller(HorarioController::class)->prefix('horarios')->group(function () {
    Route::get('/', 'index')->name('horarios.index');
    Route::get('/create', 'create')->name('horarios.create');
    Route::post('/', 'store')->name('horarios.store');
    Route::get('/{id_horario}', 'edit')->name('horarios.edit');
    Route::put('/{id_horario}', 'update')->name('horarios.update');
    Route::delete('/{id_horario}', 'destroy')->name('horarios.destroy');
});

Route::controller(EstudianteMateriaController::class)->prefix('estudiante_materia')->group(function () {
    Route::get('/', 'index')->name('estudiante_materia.index');
    Route::get('/create', 'create')->name('estudiante_materia.create');
    Route::post('/', 'store')->name('estudiante_materia.store');
    Route::get('/{id_est_mat}', 'edit')->name('estudiante_materia.edit');
    Route::put('/{id_est_mat}', 'update')->name('estudiante_materia.update');
    Route::delete('/{id_est_mat}', 'destroy')->name('estudiante_materia.destroy');
});

Route::get('/aulaDD', [AulaController::class, 'aulaDepuracion']);
Route::get('/docenteDD', [DocenteController::class, 'docenteDepuracion']);
Route::get('/horarioDD', [HorarioController::class, 'horarioDepuracion']);
Route::get('/materiaDD', [MateriaController::class, 'materiaDepuracion']);
Route::get('/padreDD', [PadreController::class, 'padreDepuracion']);
Route::get('/suma', [SumaController::class, 'index']);
Route::post('/suma', [SumaController::class, 'suma']);
