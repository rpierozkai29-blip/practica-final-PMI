@extends('layouts.app')
@section('title', 'Mis solicitudes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Mis solicitudes</h1>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Nueva solicitud</a>
</div>

@if($tickets->isEmpty())
    <div class="alert alert-info">Aún no has registrado solicitudes.</div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Título</th><th>Categoría</th><th>Prioridad</th><th>Estado</th><th>Fecha</th><th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->id }}</td>
                        <td>{{ $ticket->title }}</td>
                        <td>{{ $ticket->categoryLabel() }}</td>
                        <td><span class="badge bg-{{ $ticket->priorityColor() }}">{{ $ticket->priorityLabel() }}</span></td>
                        <td><span class="badge bg-{{ $ticket->statusColor() }}">{{ $ticket->statusLabel() }}</span></td>
                        <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta solicitud?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $tickets->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
