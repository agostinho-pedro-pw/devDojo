<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const INITIAL_PASSWORD = 'Sgschool@2026';

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($filters['search'] ?? '');

        $users = $this->usersQuery($search)
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function usersQuery(string $search): Builder
    {
        return User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->orderBy('name');
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => User::ROLES,
            'initialPassword' => self::INITIAL_PASSWORD,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'email', 'max:255', 'unique:users,username'],
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        // Cada nova conta começa com a palavra-passe inicial da escola.
        $data['password'] = self::INITIAL_PASSWORD;
        User::create($data);

        return redirect()->route('users.index')->with('success', 'Utilizador criado com sucesso.');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => User::ROLES,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        // Evita que o último administrador perca o acesso ao sistema.
        if ($user->role === 'admin' && $data['role'] !== 'admin'
            && User::where('role', 'admin')->count() === 1) {
            abort(403);
        }

        if ($user->is($request->user()) && $data['role'] !== 'admin') {
            abort(403);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Utilizador atualizado com sucesso.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Impede a remoção da própria conta e do último administrador.
        if ($user->is($request->user())
            || ($user->role === 'admin' && User::where('role', 'admin')->count() === 1)) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Utilizador eliminado com sucesso.');
    }
}
