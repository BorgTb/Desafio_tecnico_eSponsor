<?php

namespace App\Http\Controllers;

use App\Models\Creador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CreadorController extends Controller
{
    /**
     * Muestra el panel del creador.
     */
    public function dashboard()
    {
        $creador = Auth::user()->creador;
        
        if (!$creador) {
            return redirect()->route('creador.create');
        }

        $creador->load(['links', 'apoyos' => function($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        return Inertia::render('Creador/Dashboard', [
            'creador' => $creador
        ]);
    }

    /**
     * Muestra el formulario para crear el perfil de creador.
     */
    public function create()
    {
        if (Auth::user()->creador) {
            return redirect()->route('creador.dashboard');
        }

        return Inertia::render('Creador/Create');
    }

    /**
     * Guarda el perfil de creador.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:creadores,slug|alpha_dash',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|url|max:255',
        ]);

        $creador = Auth::user()->creador()->create($validated);

        return redirect()->route('creador.dashboard');
    }

    /**
     * Muestra el formulario de edición del perfil.
     */
    public function edit()
    {
        $creador = Auth::user()->creador;

        if (!$creador) {
            return redirect()->route('creador.create');
        }

        return Inertia::render('Creador/Edit', [
            'creador' => $creador
        ]);
    }

    /**
     * Actualiza el perfil del creador.
     */
    public function update(Request $request)
    {
        $creador = Auth::user()->creador;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|alpha_dash|unique:creadores,slug,' . $creador->id,
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|url|max:255',
        ]);

        $creador->update($validated);

        return redirect()->route('creador.dashboard')->with('success', 'Perfil actualizado exitosamente');
    }

    /**
     * Muestra la página pública del creador.
     */
    public function show($slug)
    {
        $creador = Creador::where('slug', $slug)
            ->with('links')
            ->firstOrFail();

        return Inertia::render('Public/CreadorPublic', [
            'creador' => $creador
        ]);
    }
}
