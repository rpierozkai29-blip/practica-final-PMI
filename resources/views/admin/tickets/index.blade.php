@extends('layouts.app')
@section('title', 'Panel administrativo')

@section('content')
<h1 class="h3 mb-4">Panel administrativo</h1>

{{-- Contadores por estado --}}
<div class="row g-3 mb-4">
    @foreach(\App\Models\SupportTicket::STATUSES as $value => $label)
        @php $color = ['pendiente' => 'warning', 'en_proceso' => 'info', 'resuelto' => 'success'][$value]; @endphp
        <div class="col-md-4">
            <div class="card border-{{ $color }} shadow-sm">
                <div class="card-body">
                    <div class="text-muted">{{ $label }}</div>
                    <div class="display-6 fw-bold">{{ $counts[$value] ?? 0 }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Filtro por estado --}}
<form method="GET" action="{{ route('admin.tickets.index') }}" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label class="form-label" for="status">Filtrar por estado</label>
        <select name="status" id="status" class="form-select">
            <option value="">Todos</option>
            @foreach(\App\Models\SupportTicket::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-dark">Filtrar</button>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Título</th><th>Usuario</th><th>Categoría</th><th>Prioridad</th><th>Estado</th><th>Fecha</th><th>Cambiar estado</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ $ticket->user->name }}<br><small class="text-muted">{{ $ticket->user->email }}</small></td>
                    <td>{{ $ticket->categoryLabel() }}</td>
                    <td><span class="badge bg-{{ $ticket->priorityColor() }}">{{ $ticket->priorityLabel() }}</span></td>
                    <td><span class="badge bg-{{ $ticket->statusColor() }}">{{ $ticket->statusLabel() }}</span></td>
                    <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                                @foreach(\App\Models\SupportTicket::STATUSES as $value => $label)
                                    <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">OK</button>
                        </form>
                    </td>
                    <td><a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-sm btn-outline-secondary">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No hay solicitudes.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $tickets->links('pagination::bootstrap-5') }}</div>
@endsection
