<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personal;
use App\Models\Articulo;
use App\Models\Gerencia;

class PersonalController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'apellido' => ['required', 'string', 'max:100'],
            'nombre'   => ['required', 'string', 'max:100'],
            'dni'      => ['required', 'digits:8', 'unique:personals,dni'],
            'cargo'    => ['required', 'in:Gerente,Asistente,Técnico'],
            'tipo'     => ['required', 'in:Administrador,Técnico Operación,Técnico administrativo'],
            'gerencia_id' => ['required', 'exists:gerencias,id'],
        ]);

        $data['estado'] = 'activo';

        Personal::create($data);

        return back()->with('success', 'Personal registrado correctamente.');
    }
    public function desactivar($id)
    {
        $persona = Personal::findOrFail($id);
        $persona->estado = 'inactivo';
        $persona->save();

        return back();
    }

    public function activar($id)
    {
        $persona = Personal::findOrFail($id);
        $persona->estado = 'activo';
        $persona->save();

        return back();
    }

    public function index($gerencia)
    {
        $areasValidas = ['comercial', 'tecnica', 'operaciones'];

        if (!in_array($gerencia, $areasValidas)) {
            abort(404);
        }
        $gerenciaModel = Gerencia::where('area', $gerencia)->firstOrFail();
        $personal = Personal::with('gerencia')
            ->whereRelation('gerencia', 'area', $gerencia)
            ->latest()
            ->get();

        $articulos = Articulo::where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return view('entregas.personal.gerencia', compact('personal', 'articulos', 'gerencia','gerenciaModel'));
    }

    
}