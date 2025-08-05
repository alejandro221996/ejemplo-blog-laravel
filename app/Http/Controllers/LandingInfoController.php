<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LandingInfo;

class LandingInfoController extends Controller
{
    // Landing page (vista)
    public function show()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $info = LandingInfo::latest()->first();
        return view('landing', ['info' => $info]);
    }

    // API para obtener la info
    public function api()
    {
        $info = LandingInfo::latest()->first();
        return response()->json($info);
    }

    // Mostrar todas las configuraciones
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        $infos = LandingInfo::all();
        return view('landing_config.index', compact('infos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        return view('landing_config.create');
    }

    // Guardar nueva configuración
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        $data = $request->validate([
            'titulo' => 'required|string',
            'descripcion' => 'required|string',
            'imagen_url' => 'nullable|string',
            'boton_texto' => 'nullable|string',
            'boton_url' => 'nullable|string',
        ]);
        LandingInfo::create($data);
        return redirect()->route('landing.config.index')->with('success', 'Configuración creada');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        $info = LandingInfo::findOrFail($id);
        return view('landing_config.edit', compact('info'));
    }

    // Actualizar configuración
    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        $data = $request->validate([
            'titulo' => 'required|string',
            'descripcion' => 'required|string',
            'imagen_url' => 'nullable|string',
            'boton_texto' => 'nullable|string',
            'boton_url' => 'nullable|string',
        ]);
        $info = LandingInfo::findOrFail($id);
        $info->update($data);
        return redirect()->route('landing.config.index')->with('success', 'Configuración actualizada');
    }

    // Eliminar configuración
    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        $info = LandingInfo::findOrFail($id);
        $info->delete();
        return redirect()->route('landing.config.index')->with('success', 'Configuración eliminada');
    }
}
