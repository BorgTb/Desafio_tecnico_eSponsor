<?php

namespace App\Http\Controllers;

use App\Models\Apoyo;
use App\Models\Creador;
use Illuminate\Http\Request;

class ApoyoController extends Controller
{
    /**
     * Almacena un nuevo apoyo.
     */
    public function store(Request $request, $slug)
    {
        $creador = Creador::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'supporter_name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'amount' => 'required|integer|min:1|max:100',
        ]);

        $validated['creador_id'] = $creador->id;

        $apoyo = Apoyo::create($validated);

        return response()->json([
            'message' => '¡Gracias por tu apoyo!',
            'apoyo' => $apoyo
        ], 201);
    }
}
