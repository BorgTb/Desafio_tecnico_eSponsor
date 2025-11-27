<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LinkController extends Controller
{
    /**
     * Almacena un nuevo link.
     */
    public function store(Request $request)
    {
        $creador = Auth::user()->creador;

        if (!$creador) {
            return response()->json(['error' => 'No tienes un perfil de creador'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url|max:255',
        ]);

        $maxOrder = $creador->links()->max('order') ?? 0;
        $validated['order'] = $maxOrder + 1;

        $link = $creador->links()->create($validated);

        return response()->json($link, 201);
    }

    /**
     * Actualiza un link existente.
     */
    public function update(Request $request, Link $link)
    {
        $creador = Auth::user()->creador;

        if (!$creador || $link->creador_id !== $creador->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url|max:255',
        ]);

        $link->update($validated);

        return response()->json($link);
    }

    /**
     * Elimina un link.
     */
    public function destroy(Link $link)
    {
        $creador = Auth::user()->creador;

        if (!$creador || $link->creador_id !== $creador->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $link->delete();

        return response()->json(['message' => 'Link eliminado exitosamente']);
    }

    /**
     * Actualiza el orden de los links.
     */
    public function reorder(Request $request)
    {
        $creador = Auth::user()->creador;

        if (!$creador) {
            return response()->json(['error' => 'No tienes un perfil de creador'], 403);
        }

        $validated = $request->validate([
            'links' => 'required|array',
            'links.*.id' => 'required|exists:links,id',
            'links.*.order' => 'required|integer',
        ]);

        foreach ($validated['links'] as $linkData) {
            $link = Link::find($linkData['id']);
            if ($link && $link->creador_id === $creador->id) {
                $link->update(['order' => $linkData['order']]);
            }
        }

        return response()->json(['message' => 'Orden actualizado exitosamente']);
    }
}
