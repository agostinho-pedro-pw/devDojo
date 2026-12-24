@extends('layouts._admin.main')

@section('title', 'Entrar - sgSchool')

@section('language', 'pt-PT')

@section('head')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('site/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">

    <style>
        body {
            margin: 0;
        }

        .login-page {
            align-items: center;
            background: #fff;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
            font-family: Arial, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            background: #fff;
            border: 1px solid #e8edf3;
            border-radius: 16px;
            box-shadow: 0 12px 36px rgba(26, 58, 102, 0.1);
            padding: 40px;
        }

        .login-brand {
            align-items: center;
            color: #1a3a66;
            display: flex;
            font-size: 28px;
            font-weight: 700;
            gap: 10px;
            justify-content: center;
            margin-bottom: 28px;
        }

        .login-brand i {
            font-size: 32px;
        }

        .login-title {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-title h1 {
            color: #1a3a66;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .login-title p {
            color: #68778a;
            margin: 0;
        }

        .login-field {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .login-input {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
            display: block;
            font: inherit;
            margin-bottom: 18px;
            padding: 12px 14px;
            width: 100%;
        }

        .login-input:focus {
            border-color: #1a3a66;
            box-shadow: 0 0 0 3px rgba(26, 58, 102, 0.12);
            outline: none;
        }

        .login-error {
            color: #b42318;
            display: block;
            font-size: 14px;
            margin: -10px 0 14px;
        }

        .login-submit {
            background: #1a3a66;
            border: 0;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            padding: 13px;
            transition: background-color 0.2s ease;
            width: 100%;
        }

        .login-submit:hover {
            background: #122b4d;
        }

        .login-back {
            color: #1a3a66;
            display: block;
            margin-top: 22px;
            text-align: center;
            text-decoration: none;
        }

        .login-back:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 16px;
            }

            .login-card {
                padding: 30px 22px;
            }
        }
    </style>
@endsection

@section('content')
    <main class="login-page">
        <div class="login-container">
            <section class="login-card" aria-labelledby="login-title">
                <div class="login-brand">
                    <i class="bi bi-mortarboard-fill" aria-hidden="true"></i>
                    <span>sgSchool</span>
                </div>
                <div class="login-title">
                    <h1 id="login-title">Área restrita</h1>
                    <p>Inicie sessão para continuar</p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <label class="login-field" for="email">Email</label>
                    <input class="login-input" id="email" name="email" type="email"
                        autocomplete="username" placeholder="nome@exemplo.com" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="login-error">{{ $message }}</span>
                    @enderror

                    <label class="login-field" for="password">Palavra-passe</label>
                    <input class="login-input" id="password" name="password" type="password"
                        autocomplete="current-password" placeholder="Introduza a sua palavra-passe" required>
                    @error('password')
                        <span class="login-error">{{ $message }}</span>
                    @enderror

                    <button class="login-submit" type="submit">Entrar</button>
                </form>

                <a class="login-back" href="{{ route('homePage') }}">Voltar ao site</a>
            </section>
        </div>
    </main>
@endsection
