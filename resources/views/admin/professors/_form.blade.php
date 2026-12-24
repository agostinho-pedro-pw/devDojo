<form action="{{ $professor->exists ? route('professors.update', $professor) : route('professors.store') }}"
    method="POST" enctype="multipart/form-data">
    @csrf
    @if ($professor->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="fullName" class="form-label">Nome completo</label>
            <input type="text" id="fullName" name="fullName"
                class="form-control @error('fullName') is-invalid @enderror"
                value="{{ old('fullName', $professor->fullName) }}" placeholder="Ex.: Ana Silva" required>
            @error('fullName')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="subject_id" class="form-label">Disciplina</label>
            <select id="subject_id" name="subject_id"
                class="form-select @error('subject_id') is-invalid @enderror" required>
                <option value="">Selecione...</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}"
                        @selected((string) old('subject_id', $professor->subject_id) === (string) $subject->id)>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
            @error('subject_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if ($professor->exists)
        <div class="col-md-3">
            <label for="employeeNumber" class="form-label">Número de processo</label>
            <input type="text" id="employeeNumber" value="{{ $professor->employeeNumber }}"
                class="form-control" placeholder="Gerado ao criar" readonly>
        </div>
        @endif

        <div class="col-md-3">
            <label for="idCard" class="form-label">Bilhete de identidade</label>
            <input type="text" id="idCard" name="idCard"
                class="form-control @error('idCard') is-invalid @enderror"
                value="{{ old('idCard', $professor->idCard) }}" placeholder="Ex.: 000000000LA000" maxlength="50"
                required>
            @error('idCard')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="phone" class="form-label">Telefone</label>
            <input type="tel" id="phone" name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $professor->phone) }}" placeholder="ex: xxxxxxxxx/xxxxxxxxx">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $professor->email) }}" placeholder="Ex.: ana@escola.ao">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="address" class="form-label">Morada</label>
            <input type="text" id="address" name="address"
                class="form-control @error('address') is-invalid @enderror"
                value="{{ old('address', $professor->address) }}" placeholder="Ex.: Rua Central, Luanda">
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if ($professor->exists)
            <div class="col-md-4">
                <label for="status" class="form-label">Estado</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="">Selecione...</option>
                    <option value="active" @selected(old('status', $professor->status) === 'active')>Ativo</option>
                    <option value="inactive" @selected(old('status', $professor->status) === 'inactive')>Inativo</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <div class="col-12">
            <label for="observation" class="form-label">Observações</label>
            <textarea id="observation" name="observation" rows="3"
                class="form-control @error('observation') is-invalid @enderror"
                placeholder="Escreva observações sobre o professor (opcional)">{{ old('observation', $professor->observation) }}</textarea>
            @error('observation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="photo" class="form-label">Foto tipo passe</label>
            <input type="file" id="photo" name="photo" accept="image/*"
                class="form-control @error('photo') is-invalid @enderror">
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label d-block">Pré-visualização</label>
            <div class="d-flex align-items-center" style="min-height: 96px;">
                <img id="photoPreview"
                    @if ($professor->photoPath)
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($professor->photoPath) }}"
                    @else
                        hidden
                    @endif
                    alt="Foto do professor" class="rounded border"
                    style="width: 80px; height: 96px; object-fit: cover;">
                <span id="photoPlaceholder" class="text-muted" @if ($professor->photoPath) hidden @endif>
                    Sem fotografia
                </span>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                {{ $professor->exists ? 'Atualizar Professor' : 'Criar Professor' }}
            </button>
            <a href="{{ route('professors.index') }}" class="btn btn-light">Cancelar</a>
        </div>
    </div>
</form>

<script>
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');

    if (photoInput && photoPreview && photoPlaceholder) {
        photoInput.addEventListener('change', function () {
            const photo = this.files[0];

            if (photo) {
                photoPreview.src = URL.createObjectURL(photo);
                photoPreview.hidden = false;
                photoPlaceholder.hidden = true;
            }
        });
    }
</script>
