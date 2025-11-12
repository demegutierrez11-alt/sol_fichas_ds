@extends('layouts.app')

@section('title', 'Detalle de Ficha')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Detalle de Ficha #{{ $ficha->id }}</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('fichas.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <a href="{{ route('fichas.edit', $ficha->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Editar
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Información de la Ficha</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Información Académica de los Padres -->
                <div class="col-md-6 mb-3">
                    <h6 class="text-primary">Nivel de Estudios</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="50%">Nivel estudios padre:</th>
                            <td>{{ $ficha->nivel_estudios_padre ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Nivel estudios madre:</th>
                            <td>{{ $ficha->nivel_estudios_madre ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Información de Vivienda -->
                <div class="col-md-6 mb-3">
                    <h6 class="text-primary">Información de Vivienda</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="50%">Con quién vives:</th>
                            <td>{{ $ficha->con_quien_vives ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Casa donde vives:</th>
                            <td>{{ $ficha->casa_vives ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Cuartos en casa:</th>
                            <td>{{ $ficha->cuartos_casa ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Información de Ingresos -->
                <div class="col-md-6 mb-3">
                    <h6 class="text-primary">Ingresos Familiares</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="50%">Ingresos padre:</th>
                            <td>${{ number_format($ficha->ingresos_padre ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Ingresos madre:</th>
                            <td>${{ number_format($ficha->ingresos_madre ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Ingresos hermano:</th>
                            <td>${{ number_format($ficha->ingresos_hermano ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Ingresos propios:</th>
                            <td>${{ number_format($ficha->ingresos_propios ?? 0, 2) }}</td>
                        </tr>
                        <tr class="table-active">
                            <th>Total ingresos:</th>
                            <td><strong>${{ number_format($ficha->total_ingresos ?? 0, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>

                <!-- Información de Ocupación -->
                <div class="col-md-6 mb-3">
                    <h6 class="text-primary">Ocupación y Dependencia</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="50%">Ocupación padre:</th>
                            <td>{{ $ficha->ocupacion_padre ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Ocupación madre:</th>
                            <td>{{ $ficha->ocupacion_madre ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>De quién dependes:</th>
                            <td>{{ $ficha->de_quien_dependes ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Fechas de registro -->
            <div class="row mt-3">
                <div class="col-12">
                    <hr>
                    <small class="text-muted">
                        <i class="bi bi-calendar"></i> Creado: {{ $ficha->created_at->format('d/m/Y H:i') }}
                        @if($ficha->updated_at != $ficha->created_at)
                            | Actualizado: {{ $ficha->updated_at->format('d/m/Y H:i') }}
                        @endif
                    </small>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <form action="{{ route('fichas.destroy', $ficha->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta ficha?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection