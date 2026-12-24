<form action="{{ $subject->exists ? route('subjects.update', $subject) : route('subjects.store') }}" method="POST">
    @csrf
    @if ($subject->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $subject->name) }}" placeholder="Ex.: Matemática" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="code" class="form-label">Código</label>
            <input type="text" id="code" name="code"
                class="form-control @error('code') is-invalid @enderror"
                value="{{ old('code', $subject->code) }}" placeholder="Ex.: MAT101" maxlength="50"
                oninput="this.value = this.value.toUpperCase()"
                required>
            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Descrição</label>
            <textarea id="description" name="description" rows="3"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Escreva uma descrição da disciplina (opcional)">{{ old('description', $subject->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                {{ $subject->exists ? 'Atualizar Disciplina' : 'Criar Disciplina' }}
            </button>
            <a href="{{ route('subjects.index') }}" class="btn btn-light">Cancelar</a>
        </div>
    </div>
</form>
