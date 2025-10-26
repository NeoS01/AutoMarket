@extends('admin.layout')

@section('title', 'Reportes de Interacción')
@section('breadcrumb', 'Inicio / Reportes')

@section('styles')
<style>
    .report-header {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .report-header h2 {
        font-size: 24px;
        color: #1e3c72;
        margin-bottom: 10px;
    }

    .report-header p {
        color: #666;
        font-size: 14px;
    }

    .report-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #f8f9fa;
    }

    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    td {
        padding: 15px;
        border-top: 1px solid #f0f0f0;
    }

    .auto-img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .progress-bar {
        width: 100%;
        height: 30px;
        background: #e9ecef;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 12px;
        font-weight: 600;
        transition: width 0.3s;
    }

    .progress-fill.success {
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .progress-fill.warning {
        background: linear-gradient(90deg, #ffc107, #fd7e14);
    }

    .progress-fill.secondary {
        background: linear-gradient(90deg, #6c757d, #495057);
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-secondary {
        background: #e2e3e5;
        color: #383d41;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }
</style>
@endsection

@section('content')
    <div class="report-header">
        <h2>Top 10 Autos con Más Interacción</h2>
        <p>Total de interacciones registradas: <strong>{{ $totalInteracciones }}</strong></p>
    </div>

    <div class="report-table">
        @if($autosConNivel->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Imagen</th>
                        <th>Auto</th>
                        <th>Interacciones</th>
                        <th>Porcentaje</th>
                        <th>Nivel de Interés</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($autosConNivel as $index => $auto)
                        <tr>
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td>
                                <img src="{{ $auto->imagen }}" alt="{{ $auto->marca }}" class="auto-img">
                            </td>
                            <td>
                                <strong>{{ $auto->marca }} {{ $auto->modelo }}</strong><br>
                                <small style="color: #666;">Año: {{ $auto->anio }}</small>
                            </td>
                            <td><strong>{{ $auto->interacciones }}</strong></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill {{ $auto->color_nivel }}" style="width: {{ $auto->porcentaje }}%">
                                        {{ $auto->porcentaje }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $auto->color_nivel }}">
                                    {{ $auto->nivel_interes }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <h3>No hay datos de interacciones</h3>
                <p>Los reportes aparecerán cuando los usuarios interactúen con los autos</p>
            </div>
        @endif
    </div>
@endsection