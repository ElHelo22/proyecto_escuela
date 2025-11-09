<?php
namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    // public function materiaDepuracion() {
    //     //a dd es depuracion pa yo
    //     $materias = DB::table('materia')->get();
    //     dd($materias);
    //     return view('materias.index', compact('materias'));
    // }
    public function index()
    {
        $materias = Materia::All();
        return view('materias.materias', compact('materias', ));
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
        $materia                 = new Materia();
        $materia->nombre_materia = $request->input('nombre_materia');
        $materia->area           = $request->input('area');
        $materia->save();
        return redirect()->route('materias.index');
    }
    public function edit($id_materia)
    {
        //$estudiante=Estudiante::findOrFail($id_materia);
        $materia = Materia::where('id_materia', '=', $id_materia)->first();
        return view('materias.editar', compact('materia'));
    }

    public function update($id_materia, Request $request)
    {
        $request->validate([
            'nombre_materia' => 'required',
            'area'           => 'required',
        ]);
        $materia = Materia::where('id_materia', '=', $id_materia)->first();

        $materia->nombre_materia = $request->input('nombre_materia');
        $materia->area           = $request->input('area');
        $materia->save();
        return redirect()->route('materias.index')->with('success', 'materia editada correctamente');

    }
    public function destroy($id_materia)
    {
        $materia = Materia::where('id_materia', $id_materia)->delete();
        return back();
    }
}
