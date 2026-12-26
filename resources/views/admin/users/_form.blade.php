<div class="user-form-card">
    <div class="user-form-card-body">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $action }}" method="POST">
            @csrf
            @if ($user)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label">Nome</label>
                    <input id="name" name="name" type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user?->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="username" class="form-label">Email</label>
                    <input id="username" name="username" type="email"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username', $user?->username) }}" required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="role" class="form-label">Nível de acesso</label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if ($user)
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label">Nova palavra-passe (opcional)</label>
                        <input id="password" name="password" type="password" minlength="8"
                            class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                        {{ $user ? 'Atualizar Utilizador' : 'Criar Utilizador' }}
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-light">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
