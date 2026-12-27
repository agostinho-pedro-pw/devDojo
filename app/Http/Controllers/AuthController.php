<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Apresenta o formulário de início de sessão.
     */
    public function showLogin(): View
    {
        return view('auth.login.index');
    }

    /**
     * Valida as credenciais e inicia a sessão do utilizador.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Introduza um endereço de email válido.',
            'password.required' => 'A palavra-passe é obrigatória.',
        ]);

        // O email de acesso está guardado na coluna username do modelo existente.
        if (! Auth::attempt([
            'username' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            return back()
                ->withErrors(['email' => 'As credenciais introduzidas não são válidas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        $destination = match ($user->role) {
            'admin' => 'dashboard',
            'secretaria' => 'enrollments.index',
            'professor' => 'professor.portal.index',
            'aluno' => 'student.portal.profile',
            default => 'admin.profile',
        };

        return redirect()->route($destination);
    }

    /**
     * Termina a sessão e renova o token CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('homePage');
    }
}
