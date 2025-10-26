@extends('admin.layout')

@section('title', 'Editar Auto')
@section('breadcrumb', 'Inicio / Autos / Editar')

@section('styles')
<style>
    .form-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 30px;
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2a5298;
        box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        color: #666;
        font-size: 12px;
    }

    .error-text {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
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
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }

    .preview-image {
        max-width: 200px;
        border-radius: 8px;
        margin-top: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('content')
    <div class="form-container">
        <form method="POST" action="{{ route('admin.autos.update', $auto) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="marca">Marca *</label>
                <input 
                    type="text" 
                    id="marca" 
                    name="marca" 
                    value="{{ old('marca', $auto->marca) }}" 
                    required
                >
                @error('marca')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="modelo">Modelo *</label>
                <input 
                    type="text" 
                    id="modelo" 
                    name="modelo" 
                    value="{{ old('modelo', $auto->modelo) }}" 
                    required
                >
                @error('modelo')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="anio">Año *</label>
                <input 
                    type="number" 
                    id="anio" 
                    name="anio" 
                    value="{{ old('anio', $auto->anio) }}" 
                    required
                    min="1900"
                    max="{{ date('Y') + 1 }}"
                >
                @error('anio')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="precio">Precio *</label>
                <input 
                    type="number" 
                    id="precio" 
                    name="precio" 
                    value="{{ old('precio', $auto->precio) }}" 
                    required
                    step="0.01"
                    min="0"
                >
                @error('precio')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="imagen">URL de la Imagen *</label>
                <input 
                    type="url" 
                    id="imagen" 
                    name="imagen" 
                    value="{{ old('imagen', $auto->imagen) }}" 
                    required
                >
                <small>Esta imagen se mostrará en el catálogo público</small>
                @error('imagen')
                    <span class="error-text">{{ $message }}</span>
                @enderror
                <img src="{{ $auto->imagen }}" alt="Preview" class="preview-image">
            </div>

            <!-- Agregado campo para modelo 3D de Sketchfab -->
            <div class="form-group">
                <label for="modelo_3d">URL del Modelo 3D (Sketchfab)</label>
                <input 
                    type="url" 
                    id="modelo_3d" 
                    name="modelo_3d" 
                    value="{{ old('modelo_3d', $auto->modelo_3d) }}" 
                    placeholder="https://sketchfab.com/models/.../embed"
                >
                <small>Ingresa solo la URL del iframe de Sketchfab (opcional). Ejemplo: https://sketchfab.com/models/689a4000e97843b89a206b19e5c34895/embed</small>
                @error('modelo_3d')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción *</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    required
                >{{ old('descripcion', $auto->descripcion) }}</textarea>
                @error('descripcion')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Actualizar Auto
                </button>
                <a href="{{ route('admin.autos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection
