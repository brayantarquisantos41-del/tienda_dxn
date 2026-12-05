@extends('layouts.app')

@section('title', 'Catálogo - Tienda DXN')

@section('content')
    <h2 class="mb-4 text-center">Nuestros Productos</h2>

    <div class="row">
        @forelse($productos as $producto)
    <div class="col-md-4 mb-4">
    <div class="card h-100">
        @if($producto->imagen)
            <img src="{{ Str::startsWith($producto->imagen, 'http') ? $producto->imagen : asset($producto->imagen) }}"
                 class="card-img-top" alt="{{ $producto->nombre }}"
                 style="height: 220px; object-fit: cover;">
        @endif
        <div class="card-body">
                        <h5 class="card-title">{{ $producto->nombre }}</h5>
                        <p class="text-muted">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
                        <p>{{ $producto->descripcion }}</p>
                        <p class="precio">Bs. {{ number_format($producto->precio, 2) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Todavía no hay productos en el catálogo.</p>
        @endforelse
    </div>
@endsection