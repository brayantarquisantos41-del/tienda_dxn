@extends('layouts.app')
@section('title', 'Categorias')

@section('content')
	
	<div class="d-flex justify-content-betwen align-items-center mb-3">
	  <h2>Categorias</h2>
	 <a href="{{route('categorias.create') }}" class="btn btn-success">Nueva Categoria</a>
</div>
	<table class="table table-bordered bg-white">
	  <thead>
	 <tr>
	  <th>Nombre</th>
	  <th>Acciones</th>
	</tr>
	</thead>
	<tbody>
	   @forelse($categorias as $categoria)
	    <tr>
		<td>{{ $categoria->nombre }}</td>
		  <td>
		<a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-warning btn-sm">Editar</a>
		<form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoria?')">
		@csrf
		@method('DELETE')
	    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
	    </form>
	 </td>
	</tr>
      @empty
	<tr>
		<td colspan="2" class="text-center">No ay categorias registradas.</td>
		</tr>
	   @endforelse
	</tbody>
       </table>
     @endsection