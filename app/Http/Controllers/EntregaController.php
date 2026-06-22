<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entrega;

class EntregaController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'personal_id' => ['required','exists:personals,id'],
            'items' => ['required','array','min:1'],
            'items.*.articulo_id' => ['required','exists:articulos,id'],
            'items.*.fecha_entrega' => ['required','date'],
            'items.*.cantidad' => ['required','integer','min:1'],
        ]);

        foreach ($data['items'] as $item) {

            Entrega::create([
                'personal_id' => $data['personal_id'],
                'articulo_id' => $item['articulo_id'],
                'fecha_entrega' => $item['fecha_entrega'],
                'cantidad' => $item['cantidad'],
            ]);

        }

        return response()->json([
            'success' => true,
            'message' => 'Entregas registradas correctamente'
        ]);
    }

    public function getByPersonal($id)
    {
        $entregas = Entrega::with('articulo')
            ->where('personal_id', $id)
            ->orderByDesc('fecha_entrega')
            ->get();

        return response()->json($entregas);
    }
    public function destroy($id)
    {
        $entrega = Entrega::findOrFail($id);
        $entrega->delete();

        return response()->json([
            'success' => true
        ]);
    }
}