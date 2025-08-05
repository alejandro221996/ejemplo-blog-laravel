<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index()
    {
        $mensajes = ContactMessage::latest()->paginate(15);
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        $mensajes = ContactMessage::latest()->paginate(15);
        return view('contact_messages.index', compact('mensajes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'mensaje' => 'required|string|max:1000',
        ]);
        ContactMessage::create($data);
        return back()->with('success', '¡Mensaje enviado correctamente!');
    }
}
