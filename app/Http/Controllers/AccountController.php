<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Apresenta os dados do utilizador autenticado.
     */
    public function profile(): View
    {
        return view('auth.profile.index');
    }

    /**
     * Apresenta as definições da conta.
     */
    public function settings(): View
    {
        return view('auth.settings.index');
    }

    /**
     * Altera a palavra-passe após confirmar a palavra-passe actual.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'A palavra-passe actual é obrigatória.',
            'current_password.current_password' => 'A palavra-passe actual não está correcta.',
            'password.required' => 'A nova palavra-passe é obrigatória.',
            'password.min' => 'A nova palavra-passe deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da palavra-passe não corresponde.',
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('status', 'Palavra-passe alterada com sucesso.');
    }

    /**
     * Apresenta instruções básicas de ajuda para o painel.
     */
    public function help(): View
    {
        return view('auth.help.index');
    }
}
