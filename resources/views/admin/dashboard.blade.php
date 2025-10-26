@extends('admin.layout')

@section('title', 'Dashboard')
@section('breadcrumb', 'Inicio / Dashboard')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #2a5298;
    }

    .stat-card h3 {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card .value {
        font-size: 36px;
        font-weight: bold;
        color: #1e3c72;
    }

    .section-title {
        font-size: 20px;
        color: #1e3c72;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e0e0e0;
    }

    .auto-list {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .auto-item {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.3s;
    }

    .auto-item:hover {
        background: #f8f9fa;
    }

    .auto-item:last-child {
        border-bottom: none;
    }

    .auto-item img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
    }

    .auto-info {
        flex: 1;
    }

    .auto-info h4 {
        font-size: 16px;
        color: #333;
        margin-bottom: 5px;
    }

    .auto-info p {
        font-size: 14px;
        color: #666;
    }

    .auto-badge {
        background: #2a5298;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total de Autos</h3>
            <div class="value">{{ $totalAutos }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Interacciones</h3>
            <div class="value">{{ $totalInteracciones }}</div>
        </div>
    </div>

    <h2 class="section-title">Autos Recientes</h2>
    <div class="auto-list">
        @forelse($autosRecientes as $auto)
            <div class="auto-item">
                <img src="{{ $auto->imagen }}" alt="{{ $auto->marca }} {{ $auto->modelo }}">
                <div class="auto-info">
                    <h4>{{ $auto->marca }} {{ $auto->modelo }}</h4>
                    <p>Año: {{ $auto->anio }} | Precio: ${{ number_format($auto->precio, 2) }}</p>
                </div>
            </div>
        @empty
            <div class="auto-item">
                <p>No hay autos registrados aún.</p>
            </div>
        @endforelse
    </div>

    <h2 class="section-title">Autos Más Vistos</h2>
    <div class="auto-list">
        @forelse($autosMasVistos as $auto)
            <div class="auto-item">
                <img src="{{ $auto->imagen }}" alt="{{ $auto->marca }} {{ $auto->modelo }}">
                <div class="auto-info">
                    <h4>{{ $auto->marca }} {{ $auto->modelo }}</h4>
                    <p>Año: {{ $auto->anio }} | Precio: ${{ number_format($auto->precio, 2) }}</p>
                </div>
                <span class="auto-badge">{{ $auto->interacciones }} vistas</span>
            </div>
        @empty
            <div class="auto-item">
                <p>No hay datos de interacciones aún.</p>
            </div>
        @endforelse
    </div>
@endsection