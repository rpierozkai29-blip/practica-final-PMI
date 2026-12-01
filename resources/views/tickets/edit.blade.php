@extends('layouts.app')
@section('title', 'Editar solicitud')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4">Editar solicitud #{{ $ticket->id }}</h1>
        <div class="card shadow-sm"><div class="card-body">
            <form method="POST" action="{{ route('tickets.update', $ticket) }}" novalidate>
                @csrf
                @method('PUT')
                @include('tickets._form')
                <button class="btn btn-primary">Guardar cambios</button>
                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        </div></div>
    </div>
</div>
@endsection
