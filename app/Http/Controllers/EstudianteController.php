<?php
namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\EstudianteMateria;
use App\Models\Materia;
use App\Models\Padre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{

    public function index()
    {
        $estudiantes = Estudiante::All();
        $EstMat      = EstudianteMateria::all();
        $materias    = Materia::all();
        return view('estudiantes.estudiantes', compact('estudiantes', 'EstMat', 'materias'));
    }

    public function create()
    {
        $padres   = Padre::All();
        $materias = Materia::all();

        return view('estudiantes.create', compact('padres', 'materias'));
    }

    public function store(Request $request)
    {
        //dd($request->input('ci'));
        //return view('admin.estudiante.create', compact('request'));
        $request->validate([
            'ci'         => 'required|unique:estudiante',
            'nombres'    => 'required',
            'ap_paterno' => 'required',
            'ap_materno' => 'required',
            'rude'       => 'required|unique:estudiante',
            'grado'      => 'required',
            'paralelo'   => 'required',
            'id_padre'   => 'required|exists:padre,id_padre',
        ]);

        //Estudiante::create($request->all());
        $estudiante             = new Estudiante();
        $estudiante->ci         = $request->input('ci');
        $estudiante->nombres    = $request->input('nombres');
        $estudiante->ap_paterno = $request->input('ap_paterno');
        $estudiante->ap_materno = $request->input('ap_materno');
        $estudiante->rude       = $request->input('rude');
        $estudiante->grado      = $request->input('grado') . '°' . $request->input('paralelo');
        $estudiante->id_padre   = $request->input('id_padre');
        $estudiante->save();

        $materiasSeleccionadas = $request->input('materias'); // ej: [1, 3, 5]
        $estudiante->materias()->attach($materiasSeleccionadas);
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante creado correctamente');
    }
    public function edit($id_estudiante)
    {
        //$estudiante=Estudiante::findOrFail($id_estudiante);
        $estudiante = Estudiante::where('id_estudiante', '=', $id_estudiante)->first();
        $padres     = Padre::all();
        $materias   = Materia::all();
        return view('estudiantes.editar', compact('padres', 'estudiante', 'materias'));
    }

    public function update($id_estudiante, Request $request)
    {
        $request->validate([
            'ci'         => ['required', Rule::unique('estudiante')->ignore($id_estudiante, 'id_estudiante')],
            'nombres'    => 'required',
            'ap_paterno' => 'required',
            'ap_materno' => 'required',
            'rude'       => ['required', Rule::unique('estudiante')->ignore($id_estudiante, 'id_estudiante')],
            'grado'      => 'required',
            'paralelo'   => 'required',
            'id_padre'   => 'nullable|exists:padre,id_padre',
        ]);

        $estudiante = Estudiante::where('id_estudiante', $id_estudiante)->firstOrFail();

        $estudiante->ci         = $request->ci;
        $estudiante->nombres    = $request->nombres;
        $estudiante->ap_paterno = $request->ap_paterno;
        $estudiante->ap_materno = $request->ap_materno;
        $estudiante->rude       = $request->rude;
        $estudiante->grado      = $request->grado . '°' . $request->paralelo;
        $estudiante->id_padre   = $request->id_padre;
        $estudiante->save();

        //  Actualizar materias
        if ($request->has('materias')) {
            $estudiante->materias()->sync($request->materias);
        } else {
            // Si no marca ninguna, limpiamos las materias
            $estudiante->materias()->sync([]);
        }

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante editado correctamente');
    }

    public function destroy($id_estudiante)
    {
        $estudiante = Estudiante::where('id_estudiante', $id_estudiante)->delete();
        return back();
    }

}
