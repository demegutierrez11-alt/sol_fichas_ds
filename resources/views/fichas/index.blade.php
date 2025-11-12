@extends('layouts.app')

@section('title', 'Solicitud de ficha Ds')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Solicitud de ficha Ds</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('fichas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Solicitud 
            </a>
        </div>
</div> 

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($fichas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Estudios Padre</th>
                                <th>Estudios Madre</th>
                                <th>Con quién vives</th>
                                <th>Ingresos Padre</th>
                                <th>Ingresos Madre</th>
                                <th>Ingresos Hermano</th>
                                <th>Ingresos Propios</th>
                                <th>Total Ingresos</th>
                                <th>Ocupación Padre</th>
                                <th>Ocupación Madre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fichas as $ficha)
                                <tr>
                                    <td>{{ $ficha->id }}</td>
                                    <td>{{ $ficha->nivel_estudios_padre }}</td>
                                    <td>{{ $ficha->nivel_estudios_madre }}</td>
                                    <td>{{ $ficha->con_quien_vives }}</td>
                                    <td>${{ $ficha->ingresos_padre }}</td>
                                    <td>${{ $ficha->ingresos_madre }}</td>
                                    <td>${{ $ficha->ingresos_hermano }}</td>
                                    <td>${{ $ficha->ingresos_propios  }}</td>
                                    <td>${{ $ficha->total_ingresos }}</td>
                                    <td>{{ $ficha->ocupacion_padre }}</td>
                                    <td>{{ $ficha->ocupacion_madre }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('fichas.show', $ficha->id) }}" class="btn btn-sm btn-info" title="Ver detalle">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('fichas.edit', $ficha->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                            <form action="{{ route('fichas.destroy', $ficha->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar esta ficha?')">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay fichas registradas.
                    <a href="{{ route('fichas.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
