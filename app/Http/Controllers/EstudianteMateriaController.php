<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\EstudianteMateria;
use App\Models\Materia;
use Illuminate\Http\Request;

class EstudianteMateriaController extends Controller
{
    public function index()
    {
        $estudiante_materia = EstudianteMateria::All();
        $estudiantes = Estudiante::all();
        $materias = Materia::all();
        return view('estudiante_materia.estudiante_materia', compact('estudiante_materia','estudiantes','materias' ));
    }

    public function create()
    {
        return view('materias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_materia' => 'required',
            'area'           => 'required',
        ]);

        //Estudiante::create($request->all());
        $materia                 = new EstudianteMateria();
        $materia->nombre_materia = $request->input('nombre_materia');
        $materia->area           = $request->input('area');
        $materia->save();
        return redirect()->route('materias.index');
    }
    public function edit($id_materia)
    {
        //$estudiante=Estudiante::findOrFail($id_materia);
        $materia = EstudianteMateria::where('id_materia', '=', $id_materia)->first();
        return view('materias.editar', compact('materia'));
    }

    public function update($id_materia, Request $request)
    {
        $request->validate([
            'nombre_materia' => 'required',
            'area'           => 'required',
        ]);
        $padre = EstudianteMateria::where('id_materia', '=', $id_materia)->first();

        $padre->nombre_materia = $request->input('nombre_materia');
        $padre->area           = $request->input('area');
        $padre->save();
        return redirect()->route('materias.index')->with('success', 'materia editada correctamente');

    }
    public function destroy($id_materia)
    {
        $materia = EstudianteMateria::where('id_materia', $id_materia)->delete();
        return back();
    }
}
