@extends('layouts.app')
@section('title', 'Nueva solicitud')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4">Nueva solicitud</h1>
        <div class="card shadow-sm"><div class="card-body">
            <form method="POST" action="{{ route('tickets.store') }}" novalidate>
                @csrf
                @include('tickets._form')
                <button class="btn btn-primary">Registrar</button>
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        </div></div>
    </div>
</div>
@endsection
