@extends('admin.layout')

@section('title', 'Gestionar Autos')
@section('breadcrumb', 'Inicio / Autos')

@section('styles')
<style>
    .actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #2a5298;
        color: white;
    }

    .btn-primary:hover {
        background: #1e3c72;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(42, 82, 152, 0.3);
    }

    .btn-edit {
        background: #ffc107;
        color: #333;
        padding: 8px 16px;
        font-size: 12px;
        margin-right: 5px;
    }

    .btn-edit:hover {
        background: #ffb300;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 8px 16px;
        font-size: 12px;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    .btn img {
    width: 18px;               /* Tamaño fijo y proporcional */
    height: 18px;
    object-fit: contain;       /* Evita deformación */
    display: inline-block;
    vertical-align: middle;    /* Alinea con el texto */
    margin-right: 8px;         /* Espacio entre ícono y texto */
}


    .table-container {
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
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 15px;
        border-top: 1px solid #f0f0f0;
    }

    tbody tr:hover {
        background: #f8f9fa;
    }

    .auto-img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        padding: 20px;
    }

    .pagination a,
    .pagination span {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        text-decoration: none;
        color: #333;
    }

    .pagination .active {
        background: #2a5298;
        color: white;
        border-color: #2a5298;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }

    .empty-state h3 {
        font-size: 24px;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
    <div class="actions-bar">
        <div></div>
        <a href="{{ route('admin.autos.create') }}" class="btn btn-primary">
            <img src="{{ asset('images/addition.png') }}" alt=" + ">Agregar Nuevo Auto
        </a>
    </div>

    <div class="table-container">
        @if($autos->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Precio</th>
                        <th>Interacciones</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($autos as $auto)
                        <tr>
                            <td>
                                <img src="{{ $auto->imagen }}" alt="{{ $auto->marca }}" class="auto-img">
                            </td>
                            <td>{{ $auto->marca }}</td>
                            <td>{{ $auto->modelo }}</td>
                            <td>{{ $auto->anio }}</td>
                            <td>${{ number_format($auto->precio, 2) }}</td>
                            <td>{{ $auto->interacciones }}</td>
                            <td>
                                <a href="{{ route('admin.autos.edit', $auto) }}" class="btn btn-edit">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('admin.autos.destroy', $auto) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('¿Estás seguro de eliminar este auto?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $autos->links() }}
            </div>
        @else
            <div class="empty-state">
                <h3>No hay autos registrados</h3>
                <p>Comienza agregando tu primer auto al inventario</p>
            </div>
        @endif
    </div>
@endsection