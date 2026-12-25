<div class="dashboard-card">
    <div class="dashboard-card-body">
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
                <div class="col-md-6">
                    <label for="name" class="form-label">Nome</label>
                    <input id="name" name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="username" class="form-label">Email</label>
                    <input id="username" name="username" type="email" class="form-control"
                        value="{{ old('username', $user?->username) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="role" class="form-label">Nível de acesso</label>
                    <select id="role" name="role" class="form-select" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if ($user)
                    <div class="col-md-6">
                        <label for="password" class="form-label">Nova palavra-passe (opcional)</label>
                        <input id="password" name="password" type="password" class="form-control" minlength="8">
                    </div>
                @endif
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
