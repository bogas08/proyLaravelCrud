@extends('layouts.app')

@section('title', 'Nueva Recaudación')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Nueva Recaudación de Fondos</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('fundraisings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="organizador" class="form-label">Organizador *</label>
                        <input type="text" class="form-control" id="organizador" name="organizador" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría *</label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="">Seleccionar...</option>
                            <option value="educacion">Educación</option>
                            <option value="salud">Salud</option>
                            <option value="medioambiente">Medio Ambiente</option>
                            <option value="animales">Animales</option>
                            <option value="comunidad">Comunidad</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta" class="form-label">Meta ($) *</label>
                        <input type="number" step="0.01" class="form-control" id="meta" name="meta" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fecha_inicio" class="form-label">Fecha Inicio *</label>
                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fecha_fin" class="form-label">Fecha Fin *</label>
                        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label>
                        <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción *</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required></textarea>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('fundraisings.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Recaudación</button>
            </div>
        </form>
    </div>
</div>
@endsection
