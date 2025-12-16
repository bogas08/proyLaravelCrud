@extends('layouts.app')

@section('title', $fundraising->titulo)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2>{{ $fundraising->titulo }}</h2>
        <div>
            <a href="{{ route('fundraisings.edit', $fundraising->id) }}" class="btn btn-sm btn-warning">Editar</a>
            <form action="{{ route('fundraisings.destroy', $fundraising->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta recaudación?')">Eliminar</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        @if($fundraising->imagen)
            <img src="{{ asset('storage/' . $fundraising->imagen) }}" class="img-fluid mb-3" alt="{{ $fundraising->titulo }}">
        @endif

        <p>{{ $fundraising->descripcion }}</p>

        <p><strong>Meta:</strong> ${{ number_format($fundraising->meta, 2) }}</p>
        <p><strong>Recaudado:</strong> ${{ number_format($fundraising->recaudado, 2) }}</p>

        <div class="mb-4">
            <form action="{{ route('fundraisings.addDonation', $fundraising->id) }}" method="POST" class="row g-2">
                @csrf
                <div class="col-auto">
                    <input type="number" step="0.01" name="monto" class="form-control" placeholder="Monto" required>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">Donar</button>
                </div>
            </form>
        </div>

        <a href="{{ route('fundraisings.index') }}" class="btn btn-secondary">Regresar</a>
    </div>
</div>
@endsection
