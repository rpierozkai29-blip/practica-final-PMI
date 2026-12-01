@extends('layouts.app')
@section('title', 'Solicitud #'.$ticket->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Solicitud #{{ $ticket->id }}</strong>
                <span class="badge bg-{{ $ticket->statusColor() }}">{{ $ticket->statusLabel() }}</span>
            </div>
            <div class="card-body">
                <h1 class="h4">{{ $ticket->title }}</h1>
                <p class="text-muted small mb-3">
                    Creada el {{ $ticket->created_at->format('d/m/Y H:i') }}
                    · Actualizada el {{ $ticket->updated_at->format('d/m/Y H:i') }}
                </p>
                <dl class="row">
                    <dt class="col-sm-3">Categoría</dt><dd class="col-sm-9">{{ $ticket->categoryLabel() }}</dd>
                    <dt class="col-sm-3">Prioridad</dt><dd class="col-sm-9"><span class="badge bg-{{ $ticket->priorityColor() }}">{{ $ticket->priorityLabel() }}</span></dd>
                </dl>
                <h2 class="h6">Descripción</h2>
                <p style="white-space: pre-line">{{ $ticket->description }}</p>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Volver</a>
                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-primary">Editar</a>
                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('¿Eliminar esta solicitud?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
