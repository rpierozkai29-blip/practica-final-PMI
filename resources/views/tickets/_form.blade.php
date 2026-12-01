{{-- Formulario compartido por create y edit --}}
<div class="mb-3">
    <label class="form-label" for="title">Título</label>
    <input type="text" id="title" name="title" value="{{ old('title', $ticket->title) }}"
           class="form-control @error('title') is-invalid @enderror" required>
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="description">Descripción</label>
    <textarea id="description" name="description" rows="5"
              class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $ticket->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="category">Categoría</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">-- Selecciona --</option>
            @foreach(\App\Models\SupportTicket::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $ticket->category) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="priority">Prioridad</label>
        <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror" required>
            <option value="">-- Selecciona --</option>
            @foreach(\App\Models\SupportTicket::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $ticket->priority) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Estado</label>
    <input type="text" class="form-control" value="{{ $ticket->exists ? $ticket->statusLabel() : 'Pendiente' }}" disabled>
    <div class="form-text">El estado lo actualiza el administrador.</div>
</div>
