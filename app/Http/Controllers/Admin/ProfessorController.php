<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professor;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class ProfessorController extends Controller
{
    // Lista professores com pesquisa e paginação.
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $professors = Professor::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('fullName', 'like', "%{$search}%")
                        ->orWhere('employeeNumber', 'like', "%{$search}%")
                        ->orWhere('idCard', 'like', "%{$search}%");
                });
            })
            ->orderBy('fullName')
            ->paginate(10)
            ->withQueryString();

        return view('admin.professors.list.index', compact('professors', 'search'));
    }

    // Mostra o formulário de criação.
    public function create(): View
    {
        return view('admin.professors.create.index', ['professor' => new Professor]);
    }

    // Valida e guarda um professor e a respetiva fotografia.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fullName' => ['required', 'string', 'max:255'],
            'employeeNumber' => ['required', 'string', 'max:50', 'unique:professors,employeeNumber'],
            'idCard' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'observation' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($validated['photo']);

        $photo = $request->file('photo');

        if ($photo !== null) {
            $photoPath = $photo->store('professors/photos', 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Não foi possível guardar a fotografia.');
            }

            $validated['photoPath'] = $photoPath;
        }

        Professor::create($validated);

        return redirect()
            ->route('professors.index')
            ->with('success', 'Professor criado com sucesso.');
    }

    // Mostra os detalhes de um professor.
    public function show(Professor $professor): View
    {
        return view('admin.professors.show.index', compact('professor'));
    }

    // Mostra o formulário de edição.
    public function edit(Professor $professor): View
    {
        return view('admin.professors.edit.index', compact('professor'));
    }

    // Atualiza os dados e mantém a fotografia se não for enviada outra.
    public function update(Request $request, Professor $professor): RedirectResponse
    {
        $validated = $request->validate([
            'fullName' => ['required', 'string', 'max:255'],
            'employeeNumber' => [
                'required',
                'string',
                'max:50',
                Rule::unique('professors', 'employeeNumber')->ignore($professor),
            ],
            'idCard' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'observation' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($validated['photo']);

        $photo = $request->file('photo');
        $previousPhotoPath = $professor->photoPath;

        if ($photo !== null) {
            $photoPath = $photo->store('professors/photos', 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Não foi possível guardar a fotografia.');
            }

            $validated['photoPath'] = $photoPath;
        }

        $professor->update($validated);

        if ($photo !== null && $previousPhotoPath !== null) {
            Storage::disk('public')->delete($previousPhotoPath);
        }

        return redirect()
            ->route('professors.index')
            ->with('success', 'Professor atualizado com sucesso.');
    }

    // Elimina um professor e a fotografia guardada.
    public function destroy(Professor $professor): RedirectResponse
    {
        $photoPath = $professor->photoPath;
        $professor->delete();

        if ($photoPath !== null) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('professors.index')
            ->with('success', 'Professor eliminado com sucesso.');
    }
}
