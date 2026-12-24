@extends('layouts._admin.account')

@section('title', 'Definições - sgSchool')

@section('account-content')
    <section class="dashboard-card p-4" aria-labelledby="settings-title">
        <h1 class="h4 mb-4" id="settings-title">Definições</h1>
        <h2 class="h6 mb-3">Alterar palavra-passe</h2>

        <form action="{{ route('admin.settings.password') }}" method="POST" class="col-lg-6">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="current_password">Palavra-passe actual</label>
                <input class="form-control @error('current_password') is-invalid @enderror" id="current_password"
                    name="current_password" type="password" autocomplete="current-password" required>
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Nova palavra-passe</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                    type="password" autocomplete="new-password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="password_confirmation">Confirmar nova palavra-passe</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password"
                    autocomplete="new-password" required>
            </div>

            <button class="btn btn-primary" type="submit">Guardar nova palavra-passe</button>
        </form>
    </section>
@endsection
