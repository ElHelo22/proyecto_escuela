<?php
namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\Materia;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    public function index()
    {
        $aulas = Aula::All();

        return view('aulas.aulas', compact('aulas', ));
    }

    public function create()
    {
        $materias = Materia::all();

        return view('aulas.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'capacidad' => 'required',
            'estado'    => 'required',
        ]);

        //Estudiante::create($request->all());
        $aula            = new Aula();
        $aula->capacidad = $request->input('capacidad');
        $aula->estado    = $request->input('estado');
        $aula->save();

        $materiasSeleccionadas = $request->input('materias'); // ej: [1, 3, 5]
        $aula->materias()->attach($materiasSeleccionadas);

        return redirect()->route('aulas.index');
    }
    public function edit($id_aula)
    {
        $materias = Materia::all();
        $aula = Aula::where('id_aula', '=', $id_aula)->first();
        return view('aulas.editar', compact('aula', 'materias'));
    }

    public function update($id_aula, Request $request)
    {
        $request->validate([
            'capacidad' => 'required',
            'estado'    => 'required',
        ]);
        $aula = Aula::where('id_aula', '=', $id_aula)->first();

        $aula->capacidad = $request->input('capacidad');
        $aula->estado    = $request->input('estado');
        $aula->save();

        if ($request->has('materias')) {
            $aula->materias()->sync($request->materias);
        } else {
            // Si no marca ninguna, limpiamos las materias
            $aula->materias()->sync([]);
        }
        return redirect()->route('aulas.index')->with('success', 'aula editada correctamente');
    }
    public function destroy($id_aula)
    {
        $aula = Aula::where('id_aula', $id_aula)->delete();
        return back();
    }
}
