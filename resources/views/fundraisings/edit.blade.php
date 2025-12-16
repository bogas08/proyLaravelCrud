@extends('layouts.app')

@section('title', 'Editar Recaudación')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Editar Recaudación</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('fundraisings.update', $fundraising->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="{{ old('titulo', $fundraising->titulo) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="organizador" class="form-label">Organizador *</label>
                        <input type="text" class="form-control" id="organizador" name="organizador" value="{{ old('organizador', $fundraising->organizador) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría *</label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="">Seleccionar...</option>
                            <option value="educacion" {{ old('categoria', $fundraising->categoria) == 'educacion' ? 'selected' : '' }}>Educación</option>
                            <option value="salud" {{ old('categoria', $fundraising->categoria) == 'salud' ? 'selected' : '' }}>Salud</option>
                            <option value="medioambiente" {{ old('categoria', $fundraising->categoria) == 'medioambiente' ? 'selected' : '' }}>Medio Ambiente</option>
                            <option value="animales" {{ old('categoria', $fundraising->categoria) == 'animales' ? 'selected' : '' }}>Animales</option>
                            <option value="comunidad" {{ old('categoria', $fundraising->categoria) == 'comunidad' ? 'selected' : '' }}>Comunidad</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="meta" class="form-label">Meta ($) *</label>
                        <input type="number" step="0.01" class="form-control" id="meta" name="meta" value="{{ old('meta', $fundraising->meta) }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fecha_inicio" class="form-label">Fecha Inicio *</label>
                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $fundraising->fecha_inicio) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_fin" class="form-label">Fecha Fin *</label>
                        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin', $fundraising->fecha_fin) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label>
                        <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                        @if($fundraising->imagen)
                            <small class="text-muted">Imagen actual: {{ $fundraising->imagen }}</small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción *</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required>{{ old('descripcion', $fundraising->descripcion) }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('fundraisings.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar Recaudación</button>
            </div>
        </form>
    </div>
</div>
@endsection
