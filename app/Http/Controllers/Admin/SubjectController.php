<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    // Lista disciplinas com pesquisa e paginação.
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $subjects = Subject::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.subjects.list.index', compact('subjects', 'search'));
    }

    // Mostra o formulário de criação.
    public function create(): View
    {
        return view('admin.subjects.create.index', ['subject' => new Subject]);
    }

    // Valida e guarda uma disciplina.
    public function store(Request $request): RedirectResponse
    {
        $this->normalizeCode($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'code' => ['required', 'string', 'max:50', 'regex:/^\p{L}+$/u', 'unique:subjects,code'],
        ]);

        Subject::create($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Disciplina criada com sucesso.');
    }

    // Mostra os detalhes de uma disciplina.
    public function show(Subject $subject): View
    {
        return view('admin.subjects.show.index', compact('subject'));
    }

    // Mostra o formulário de edição.
    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit.index', compact('subject'));
    }

    // Valida e atualiza uma disciplina.
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $this->normalizeCode($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'code' => ['required', 'string', 'max:50', 'regex:/^\p{L}+$/u', Rule::unique('subjects', 'code')->ignore($subject)],
        ]);

        $subject->update($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Disciplina atualizada com sucesso.');
    }

    // Elimina uma disciplina.
    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->professors()->exists()) {
            return redirect()
                ->route('subjects.index')
                ->with('error', 'Não é possível eliminar uma disciplina que tem professores associados.');
        }

        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Disciplina eliminada com sucesso.');
    }

    // Guarda o código sempre sem espaços e em maiúsculas.
    private function normalizeCode(Request $request): void
    {
        $code = $request->input('code');

        if (is_string($code)) {
            $request->merge(['code' => Str::upper(trim($code))]);
        }
    }
}
