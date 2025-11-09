<?php
namespace App\Http\Controllers;

use App\Models\Docente;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocenteController extends Controller
{
    // public function docenteDepuracion() {
    //     //a dd es depuracion pa yo
    //     $docentes = DB::table('docente')->get();
    //     dd($docentes);
    //     return view('docentes.index', compact('docentes'));
    // }

    public function index()
    {
        $docentes = Docente::All();
        $materias = Materia::all();
        return view('docentes.docentes', compact('docentes', 'materias'));
    }

    public function create()
    {
        $materias = Materia::All();
        return view('docentes.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ci'               => 'required|unique:docente',
            'nombres'          => 'required',
            'ap_paterno'       => 'required',
            'ap_materno'       => 'required',
            'telefono_docente' => 'required',
            'fecha_ingreso'    => 'required',
            'sueldo'           => 'required',
            'id_materia'       => 'nullable|exists:materia,id_materia',
        ]);

        //Docente::create($request->all());
        $docente                   = new Docente();
        $docente->ci               = $request->input('ci');
        $docente->nombres          = $request->input('nombres');
        $docente->ap_paterno       = $request->input('ap_paterno');
        $docente->ap_materno       = $request->input('ap_materno');
        $docente->telefono_docente = $request->input('telefono_docente');
        $docente->fecha_ingreso    = $request->input('fecha_ingreso');
        $docente->sueldo           = $request->input('sueldo');
        $docente->id_materia       = $request->input('id_materia');
        $docente->save();
        return redirect()->route('docentes.index')->with('success', 'docente registrado correctamente');
    }
    public function edit($id_docente)
    {
        $docente  = Docente::where('id_docente', '=', $id_docente)->first();
        $materias = Materia::all();
        return view('docentes.editar', compact('materias', 'docente'));
    }

    public function update($id_docente, Request $request)
    {
        $request->validate([
            'ci'               => ['required', Rule::unique('docente')->ignore($id_docente, 'id_docente')],
            'nombres'          => 'required',
            'ap_paterno'       => 'required',
            'ap_materno'       => 'required',
            'telefono_docente' => 'required',
            'fecha_ingreso'    => 'required',
            'sueldo'           => 'required',
            'id_materia'       => 'required|exists:materia,id_materia',
        ]);
        $docente = Docente::where('id_docente', '=', $id_docente)->first();

        $docente->ci               = $request->input('ci');
        $docente->nombres          = $request->input('nombres');
        $docente->ap_paterno       = $request->input('ap_paterno');
        $docente->ap_materno       = $request->input('ap_materno');
        $docente->telefono_docente = $request->input('telefono_docente');
        $docente->fecha_ingreso    = $request->input('fecha_ingreso');
        $docente->sueldo           = $request->input('sueldo');
        $docente->id_materia       = $request->input('id_materia');
        $docente->save();
        return redirect()->route('docentes.index')->with('success', 'docente editado correctamente');

    }

    public function destroy($id_docente)
    {
        $docente = Docente::where('id_docente', $id_docente)->delete();
        return back();
    }
}
