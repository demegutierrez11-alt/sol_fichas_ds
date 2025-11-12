@extends('layouts.app')

@section('title', 'Crear Solicitud de ficha Ds')

@section('content')
<div class="container">
    <h2 class="mb-4">Crear Solicitud de ficha Ds</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Errores en la Solicitud:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('fichas.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nivel_estudios_padre" class="form-label">Nivel de estudios del padre</label>
                <input type="text" name="nivel_estudios_padre" class="form-control" value="{{ old('nivel_estudios_padre') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="nivel_estudios_madre" class="form-label">Nivel de estudios de la madre</label>
                <input type="text" name="nivel_estudios_madre" class="form-control" value="{{ old('nivel_estudios_madre') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="con_quien_vives" class="form-label">¿Con quién vives?</label>
                <input type="text" name="con_quien_vives" class="form-control" value="{{ old('con_quien_vives') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ingresos_padre" class="form-label">Ingresos del padre</label>
                <input type="number" step="0.01" name="ingresos_padre" class="form-control" value="{{ old('ingresos_padre') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ingresos_madre" class="form-label">Ingresos de la madre</label>
                <input type="number" step="0.01" name="ingresos_madre" class="form-control" value="{{ old('ingresos_madre') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ingresos_hermano" class="form-label">Ingresos de hermanos</label>
                <input type="number" step="0.01" name="ingresos_hermano" class="form-control" value="{{ old('ingresos_hermano') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ingresos_propios" class="form-label">Ingresos propios</label>
                <input type="number" step="0.01" name="ingresos_propios" class="form-control" value="{{ old('ingresos_propios') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="total_ingresos" class="form-label">Total de ingresos</label>
                <input type="number" step="0.01" name="total_ingresos" class="form-control" value="{{ old('total_ingresos') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ocupacion_padre" class="form-label">Ocupación del padre</label>
                <input type="text" name="ocupacion_padre" class="form-control" value="{{ old('ocupacion_padre') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ocupacion_madre" class="form-label">Ocupación de la madre</label>
                <input type="text" name="ocupacion_madre" class="form-control" value="{{ old('ocupacion_madre') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="de_quien_dependes" class="form-label">¿De quién dependes económicamente?</label>
                <input type="text" name="de_quien_dependes" class="form-control" value="{{ old('de_quien_dependes') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="casa_vives" class="form-label">Tipo de casa donde vives</label>
                <input type="text" name="casa_vives" class="form-control" value="{{ old('casa_vives') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="cuartos_casa" class="form-label">Número de cuartos en la casa</label>
                <input type="number" name="cuartos_casa" class="form-control" value="{{ old('cuartos_casa') }}">
            </div>
        </div>

        <!-- Botones -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('fichas.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar Solicitud
            </button>
        </div>

    </form>
</div>
@endsection