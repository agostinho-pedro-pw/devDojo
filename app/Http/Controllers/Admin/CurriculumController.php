<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CurriculumController extends Controller
{
    // Lista o plano curricular com filtros.
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'class_level_id' => ['nullable', 'integer', Rule::exists('class_levels', 'classLevelId')],
        ]);

        $search = trim($filters['search'] ?? '');
        $courseId = $filters['course_id'] ?? '';
        $classLevelId = $filters['class_level_id'] ?? '';

        $curriculums = Curriculum::query()
            ->with(['course', 'classLevel', 'subject'])
            ->when($courseId !== '', fn (Builder $query) => $query->where('course_id', $courseId))
            ->when($classLevelId !== '', fn (Builder $query) => $query->where('class_level_id', $classLevelId))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('course', fn (Builder $related) => $related->where('courseName', 'like', "%{$search}%"))
                        ->orWhereHas('classLevel', fn (Builder $related) => $related->where('classLevelName', 'like', "%{$search}%"))
                        ->orWhereHas('subject', fn (Builder $related) => $related->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('course_id')
            ->orderBy('class_level_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.curriculums.list.index', [
            'curriculums' => $curriculums,
            'courses' => Course::orderBy('courseName')->get(),
            'classLevels' => ClassLevel::orderBy('classLevelName')->get(),
            'search' => $search,
            'courseId' => (string) $courseId,
            'classLevelId' => (string) $classLevelId,
        ]);
    }

    // Mostra o formulário para adicionar disciplinas ao plano.
    public function create(): View
    {
        return view('admin.curriculums.create.index', [
            'courses' => Course::orderBy('courseName')->get(),
            'classLevels' => ClassLevel::orderBy('classLevelName')->get(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    // Guarda várias disciplinas para o curso e a classe escolhidos.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'class_level_id' => ['required', 'integer', Rule::exists('class_levels', 'classLevelId')],
            'subject_ids' => ['required', 'array', 'min:1'],
            'subject_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('subjects', 'id'),
                Rule::unique('curriculums', 'subject_id')
                    ->where('course_id', $request->input('course_id'))
                    ->where('class_level_id', $request->input('class_level_id')),
            ],
        ], [
            'subject_ids.required' => 'Selecione pelo menos uma disciplina.',
            'subject_ids.min' => 'Selecione pelo menos uma disciplina.',
            'subject_ids.*.unique' => 'Esta disciplina já está no plano deste curso e classe.',
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['subject_ids'] as $subjectId) {
                Curriculum::create([
                    'course_id' => $validated['course_id'],
                    'class_level_id' => $validated['class_level_id'],
                    'subject_id' => $subjectId,
                ]);
            }
        });

        return redirect()
            ->route('curriculums.index')
            ->with('success', 'Plano curricular criado com sucesso.');
    }

    // Mostra os detalhes de uma disciplina do plano.
    public function show(Curriculum $curriculum): View
    {
        $curriculum->load(['course', 'classLevel', 'subject']);

        return view('admin.curriculums.show.index', compact('curriculum'));
    }

    // Mostra o formulário para editar uma disciplina do plano.
    public function edit(Curriculum $curriculum): View
    {
        return view('admin.curriculums.edit.index', [
            'curriculum' => $curriculum,
            'courses' => Course::orderBy('courseName')->get(),
            'classLevels' => ClassLevel::orderBy('classLevelName')->get(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    // Valida e atualiza uma disciplina do plano.
    public function update(Request $request, Curriculum $curriculum): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'class_level_id' => ['required', 'integer', Rule::exists('class_levels', 'classLevelId')],
            'subject_id' => [
                'required',
                'integer',
                Rule::exists('subjects', 'id'),
                Rule::unique('curriculums', 'subject_id')
                    ->where('course_id', $request->input('course_id'))
                    ->where('class_level_id', $request->input('class_level_id'))
                    ->ignore($curriculum->id),
            ],
        ], [
            'subject_id.unique' => 'Esta disciplina já está no plano deste curso e classe.',
        ]);

        $curriculum->update($validated);

        return redirect()
            ->route('curriculums.index')
            ->with('success', 'Plano curricular atualizado com sucesso.');
    }

    // Elimina uma disciplina do plano.
    public function destroy(Curriculum $curriculum): RedirectResponse
    {
        $curriculum->delete();

        return redirect()
            ->route('curriculums.index')
            ->with('success', 'Disciplina removida do plano curricular.');
    }
}
