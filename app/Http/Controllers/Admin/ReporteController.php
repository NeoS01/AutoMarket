<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auto;

class ReporteController extends Controller
{
    /**
     * Mostrar reportes de autos con más interacciones
     */
    public function index()
    {
        // Obtener autos ordenados por interacciones
        $autosMasInteraccion = Auto::orderBy('interacciones', 'desc')
            ->take(10)
            ->get();
        
        // Calcular estadísticas
        $totalInteracciones = Auto::sum('interacciones');
        
        $autosConNivel = $autosMasInteraccion->map(function($auto) use ($totalInteracciones) {
            $porcentaje = $totalInteracciones > 0 
                ? ($auto->interacciones / $totalInteracciones) * 100 
                : 0;
            
            if ($porcentaje >= 20) {
                $nivel = 'Alto';
                $color = 'success';
            } elseif ($porcentaje >= 10) {
                $nivel = 'Medio';
                $color = 'warning';
            } else {
                $nivel = 'Bajo';
                $color = 'secondary';
            }
            
            $auto->nivel_interes = $nivel;
            $auto->color_nivel = $color;
            $auto->porcentaje = round($porcentaje, 2);
            
            return $auto;
        });

        return view('admin.reportes', compact('autosConNivel', 'totalInteracciones'));
    }
}
