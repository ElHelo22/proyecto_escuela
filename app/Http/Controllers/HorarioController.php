<?php
namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::All();
        return view('horarios.horarios', compact('horarios'));
    }

    public function create()
    {
        $aulas = Aula::all();
        return view('horarios.create', compact('aulas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'turno'   => 'required',
            'id_aula' => 'required|exists:aula,id_aula',
        ]);

        //Estudiante::create($request->all());
        $horario          = new Horario();
        $horario->turno   = $request->input('turno');
        $horario->id_aula = $request->input('id_aula');
        $horario->save();
        return redirect()->route('horarios.index');
    }
    public function edit($id_aula)
    {
        $horario = Horario::where('id_aula', '=', $id_aula)->first();
        $aulas = Aula::all();
        return view('horarios.editar', compact('horario','aulas'));
    }

    public function update($id_aula, Request $request)
    {
        $request->validate([
            'turno'   => 'required',
            'id_aula' => 'required|exists:aula,id_aula',
        ]);
        $horario = Horario::where('id_aula', '=', $id_aula)->first();

        $horario->turno   = $request->input('turno');
        $horario->id_aula = $request->input('id_aula');
        $horario->save();
        return redirect()->route('horarios.index')->with('success', 'aula editada correctamente');

    }
    public function destroy($id_horario)
    {
        $horario = Horario::where('id_horario', $id_horario)->delete();
        return back();
    }

}
