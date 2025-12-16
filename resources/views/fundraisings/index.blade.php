@extends('layouts.app')

@section('title', 'Lista de Recaudaciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Recaudaciones de Fondos</h1>
    <a href="{{ route('fundraisings.create') }}" class="btn btn-success">+ Nueva Recaudación</a>
</div>

<div class="row">
    @foreach($recaudaciones as $recaudacion)
    <div class="col-md-4 mb-4">
        <div class="card card-hover h-100">
            @if($recaudacion->imagen)
                <img src="{{ asset('storage/' . $recaudacion->imagen) }}" class="card-img-top" alt="{{ $recaudacion->titulo }}" style="height: 200px; object-fit: cover;">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $recaudacion->titulo }}</h5>
                <p class="card-text text-muted">{{ Str::limit($recaudacion->descripcion, 100) }}</p>
                
                <div class="mb-3">
                    <strong>Meta:</strong> ${{ number_format($recaudacion->meta, 2) }}<br>
                    <strong>Recaudado:</strong> ${{ number_format($recaudacion->recaudado, 2) }}
                    
                    <div class="progress mt-2">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $recaudacion->porcentaje }}%">
                            {{ $recaudacion->porcentaje }}%
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <span class="badge bg-{{ $recaudacion->estado == 'activo' ? 'success' : ($recaudacion->estado == 'completado' ? 'primary' : 'danger') }}">
                        {{ ucfirst($recaudacion->estado) }}
                    </span>
                    <span class="badge bg-info">{{ $recaudacion->categoria }}</span>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('fundraisings.show', $recaudacion->id) }}" class="btn btn-sm btn-primary">Ver</a>
                    <a href="{{ route('fundraisings.edit', $recaudacion->id) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('fundraisings.destroy', $recaudacion->id) }}" method="POST" 
                          onsubmit="return confirm('¿Eliminar esta recaudación?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($recaudaciones->isEmpty())
    <div class="alert alert-info">
        No hay recaudaciones registradas. <a href="{{ route('fundraisings.create') }}">Crea la primera</a>
    </div>
@endif
@endsection
