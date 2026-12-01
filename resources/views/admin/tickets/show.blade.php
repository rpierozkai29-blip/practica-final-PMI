@extends('layouts.app')
@section('title', 'Solicitud #'.$ticket->id)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Solicitud #{{ $ticket->id }}</strong>
                <span class="badge bg-{{ $ticket->statusColor() }}">{{ $ticket->statusLabel() }}</span>
            </div>
            <div class="card-body">
                <h1 class="h4">{{ $ticket->title }}</h1>
                <p class="text-muted small">Creada el {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                <dl class="row">
                    <dt class="col-sm-3">Categoría</dt><dd class="col-sm-9">{{ $ticket->categoryLabel() }}</dd>
                    <dt class="col-sm-3">Prioridad</dt><dd class="col-sm-9"><span class="badge bg-{{ $ticket->priorityColor() }}">{{ $ticket->priorityLabel() }}</span></dd>
                </dl>
                <h2 class="h6">Descripción</h2>
                <p style="white-space: pre-line">{{ $ticket->description }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Datos del solicitante</strong></div>
            <div class="card-body">
                <p class="mb-1"><strong>Nombre:</strong> {{ $ticket->user->name }}</p>
                <p class="mb-1"><strong>Correo:</strong> {{ $ticket->user->email }}</p>
                <p class="mb-1"><strong>Rol:</strong> {{ $ticket->user->role }}</p>
                <p class="mb-0"><strong>Registrado:</strong> {{ $ticket->user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header"><strong>Cambiar estado</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select mb-2">
                        @foreach(\App\Models\SupportTicket::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary w-100">Actualizar</button>
                </form>
            </div>
        </div>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary w-100 mt-3">Volver al panel</a>
    </div>
</div>
@endsection
