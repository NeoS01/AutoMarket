<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auto;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAutos = Auto::count();
        $totalInteracciones = Auto::sum('interacciones');
        $autosRecientes = Auto::orderBy('created_at', 'desc')->take(5)->get();
        $autosMasVistos = Auto::orderBy('interacciones', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAutos',
            'totalInteracciones',
            'autosRecientes',
            'autosMasVistos'
        ));
    }
}
