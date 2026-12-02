@extends('layouts.app')

@section('title', 'Ver Producto')

@section('content')
    <h2>{{ $producto->nombre }}</h2>

    <p><strong>Categoría:</strong> {{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
    <p><strong>Precio:</strong> Bs. {{ number_format($producto->precio, 2) }}</p>

    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver</a>
    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">Editar</a>
@endsection