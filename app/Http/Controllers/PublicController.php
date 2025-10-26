<?php

namespace App\Http\Controllers;

use App\Models\Auto;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Mostrar página principal con todos los autos
     */
    public function index()
    {
        $autos = Auto::orderBy('created_at', 'desc')->get();
        return view('public.index', compact('autos'));
    }

    /**
     * Registrar interacción con un auto (cuando hacen clic en WhatsApp)
     */
    public function registrarInteraccion($id)
    {
        $auto = Auto::findOrFail($id);
        $auto->increment('interacciones');
        
        return response()->json(['success' => true]);
    }
}
