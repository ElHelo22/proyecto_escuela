<?php
namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Padre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PadreController extends Controller
{
    // public function padreDepuracion() {
    //     //a dd es depuracion pa yo
    //     $padres = DB::table('padre')->get();
    //     dd($padres);
    //     return view('padres.index', compact('padres'));
    // }

    public function index()
    {
        $padres = Padre::All();
        return view('padres.padres', compact('padres', ));
    }

    public function create()
    {
        return view('padres.create');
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
            //'direccion'  => 'nullable', puede no ponerce
            'celular'    => 'required',
        ]);

        //Estudiante::create($request->all());
        $padre             = new Padre();
        $padre->ci         = $request->input('ci');
        $padre->nombres    = $request->input('nombres');
        $padre->ap_paterno = $request->input('ap_paterno');
        $padre->ap_materno = $request->input('ap_materno');
        $padre->direccion  = $request->input('direccion');
        $padre->celular    = $request->input('celular');
        $padre->save();
        return redirect()->route('padres.index');
    }
    public function edit($id_padre)
    {
        //$estudiante=Estudiante::findOrFail($id_padre);
        $padre = Padre::where('id_padre', '=', $id_padre)->first();
        return view('padres.editar', compact('padre'));
    }

    public function update($id_padre, Request $request)
    {
        $request->validate([
            'ci'         => ['required', Rule::unique('padre')->ignore($id_padre, 'id_padre')],
            'nombres'    => 'required',
            'ap_paterno' => 'required',
            'ap_materno' => 'required',
            'direccion'  => 'required',
            'celular'    => 'required',
        ]);
        $padre = Padre::where('id_padre', '=', $id_padre)->first();

        $padre->ci         = $request->input('ci');
        $padre->nombres    = $request->input('nombres');
        $padre->ap_paterno = $request->input('ap_paterno');
        $padre->ap_materno = $request->input('ap_materno');
        $padre->direccion  = $request->input('direccion');
        $padre->celular    = $request->input('celular');
        $padre->save();
        return redirect()->route('padres.index')->with('success', 'padre editado correctamente');

    }
    public function destroy($id_padre)
    {
        // $estudiante = Estudiante::where('id_estudiante', '=', $id_estudiante)->first();

        $padre = Padre::where('id_padre', $id_padre)->delete();
        return back();
    }
}
