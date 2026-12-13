@extends('layouts._admin.main')

@section('title', 'Ecrã Bloqueado - sgSchool')

@section('language', 'pt-PT')

@section('head')
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif;
            display: flex
        }

        .auth-container {
            width: 100%;
            max-width: 420px;
            padding: 20px
        }

        .auth-card {
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 40px #0000001a
        }

        .lock-header {
            text-align: center;
            margin-bottom: 30px
        }

        .user-avatar-large {
            border: 4px solid #f3f4f6;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            display: block;
            box-shadow: 0 4px 6px #0000001a
        }

        .lock-icon {
            color: #fff;
            background: #ef4444;
            border: 3px solid #fff;
            border-radius: 50%;
            justify-content: center;
            align-items: center;
            width: 32px;
            height: 32px;
            display: flex;
            position: absolute;
            bottom: -5px;
            right: 50%;
            transform: translate(50%)
        }
    </style>
    <link rel="stylesheet" crossorigin href="{{ asset('dashboard/assets/dist/assets/main-DVYj-QCH.css') }}">
@endsection

@section('content')

    <div class="auth-container">
        <div class="auth-card">
            <div class="lock-header">
                <div class="position-relative d-inline-block">
                    <img src="https://ui-avatars.com/api/?name=John+Doe&background=6366f1&color=fff&size=100"
                        alt="Avatar do utilizador" class="user-avatar-large" loading="lazy">
                    <div class="lock-icon">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

                <h1 class="h4 mb-2 fw-bold mt-3">John Doe</h1>
                <p class="text-muted mb-1">john.doe@sgschool.edu</p>

                <div class="text-center my-3">
                    <div class="badge bg-secondary">
                        <i class="bi bi-clock me-1"></i>
                        <span id="currentTime">3:43:15 PM</span>
                    </div>
                    <div class="text-muted small mt-2">
                        <span id="currentDate">sexta-feira, 27 de fevereiro de 2025</span>
                    </div>
                </div>

                <p class="text-muted small">
                    A sua sessão está bloqueada. Introduza a palavra-passe para continuar.
                </p>
            </div>

            <form id="unlockForm" novalidate>
                <div class="mb-3">
                    <label for="password" class="form-label visually-hidden">Palavra-passe</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-key"></i>
                        </span>
                        <input type="password" autocomplete="current-password" class="form-control" id="password"
                            name="password" placeholder="Introduza a sua palavra-passe" required autofocus
                            aria-describedby="passwordHelp">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                            aria-label="Alternar a visibilidade da palavra-passe">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback">
                        A palavra-passe é obrigatória para desbloquear.
                    </div>
                    <small id="passwordHelp" class="form-text text-muted">
                        Introduza a sua palavra-passe para desbloquear o ecrã
                    </small>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-lg" type="submit">
                        <i class="bi bi-unlock me-2"></i>
                        Desbloquear Ecrã
                    </button>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <p class="mb-2">
                        <a href="#" class="text-decoration-none">
                            <i class="bi bi-person-switch me-1"></i>
                            Mudar de Utilizador
                        </a>
                    </p>
                    <p>
                        <a href="login.html" class="text-decoration-none text-danger">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Terminar Sessão Completamente
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <div class="text-center mt-4">
            <p class="text-white-50 small">
                &copy; 2025 sgSchool. Todos os direitos reservados.
                <a href="#" class="text-white-50">Privacidade</a> ·
                <a href="#" class="text-white-50">Termos</a>
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        // Update time and date
        function updateDateTime() {
            const now = new Date();

            // Format time
            const timeOptions = {
                hour: 'numeric',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            };
            const timeString = now.toLocaleTimeString('pt-PT', timeOptions);

            // Format date
            const dateOptions = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const dateString = now.toLocaleDateString('pt-PT', dateOptions);

            // Update elements
            const timeElement = document.getElementById('currentTime');
            const dateElement = document.getElementById('currentDate');

            if (timeElement) timeElement.textContent = timeString;
            if (dateElement) dateElement.textContent = dateString;
        }

        // Update immediately and then every second
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.querySelector('i').classList.toggle('bi-eye');
                this.querySelector('i').classList.toggle('bi-eye-slash');
            });
        }

        // Form validation
        const form = document.getElementById('unlockForm');
        if (form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();

                if (form.checkValidity()) {
                    // Form is valid - would verify password and unlock here
                    console.log('Unlocking screen...');
                    // window.location.href = 'index.html';
                }

                form.classList.add('was-validated');
            });
        }

        // Auto-focus password field
        if (password) {
            password.focus();
        }
    });
    </script>
@endsection
