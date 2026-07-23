@extends('layout')

@section('title', 'Listado de Servicios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Servicios</h2>
    <a href="{{ route('servicios.create') }}" class="btn btn-success">Nuevo Servicio</a>
</div>

<div class="card shadow">
    <div class="card-body">
        @if ($servicios->isEmpty())
            <p class="text-muted text-center">No hay servicios registrados.</p>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Servicio</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Registrado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($servicios as $servicio)
                            <tr>
                                <td>{{ $servicio->nombre }}</td>
                                <td>${{ number_format($servicio->precio, 2) }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $servicio->estado }}</span>
                                </td>
                                <td>{{ $servicio->user->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
