@extends('layouts.app')
@section('title', 'Editar categoria')
@section('content')
	<h2>Editar Categoria</h2>
	<form action="{{ route('categorias.update', $categoria) }}" method="POST">
	@csrf
	@method('PUT')
	<div class="mb-3">
		<label class="form-label">Nombre</label>
		<input type="text" name="nombre" class="form-control" value="{{ old('nombre', $categoria->nombre) }}">
	</div> 

	<button type="submit" class="btn btn-success">Actualizar</button>
	<a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
 	</form>
    @endsection