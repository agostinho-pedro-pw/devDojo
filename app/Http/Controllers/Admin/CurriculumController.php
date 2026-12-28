<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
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
            ->join('courses', 'courses.id', '=', 'curriculums.course_id')
            ->join('class_levels', 'class_levels.classLevelId', '=', 'curriculums.class_level_id')
            ->select('curriculums.course_id', 'curriculums.class_level_id')
            ->selectRaw('MIN(curriculums.id) as id, COUNT(*) as subjects_count')
            ->with(['course', 'classLevel'])
            ->when($courseId !== '', fn (Builder $query) => $query->where('curriculums.course_id', $courseId))
            ->when($classLevelId !== '', fn (Builder $query) => $query->where('curriculums.class_level_id', $classLevelId))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('courses.courseName', 'like', "%{$search}%")
                        ->orWhere('class_levels.classLevelName', 'like', "%{$search}%")
                        ->orWhereExists(function (QueryBuilder $query) use ($search): void {
                            $query->selectRaw('1')
                                ->from('curriculums as matching_curriculums')
                                ->join('subjects as matching_subjects', 'matching_subjects.id', '=', 'matching_curriculums.subject_id')
                                ->whereColumn('matching_curriculums.course_id', 'curriculums.course_id')
                                ->whereColumn('matching_curriculums.class_level_id', 'curriculums.class_level_id')
                                ->where('matching_subjects.name', 'like', "%{$search}%");
                        });
                });
            })
            ->groupBy(
                'curriculums.course_id',
                'curriculums.class_level_id',
                'courses.courseName',
                'class_levels.classLevelName'
            )
            ->orderBy('courses.courseName')
            ->orderBy('class_levels.classLevelName')
            ->orderBy('curriculums.course_id')
            ->orderBy('curriculums.class_level_id')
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
    public function create(Request $request): View
    {
        $filters = $request->validate([
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'class_level_id' => ['nullable', 'integer', Rule::exists('class_levels', 'classLevelId')],
        ]);

        return view('admin.curriculums.create.index', [
            'courses' => Course::orderBy('courseName')->get(),
            'classLevels' => ClassLevel::orderBy('classLevelName')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'courseId' => (string) ($filters['course_id'] ?? ''),
            'classLevelId' => (string) ($filters['class_level_id'] ?? ''),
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

    // Mostra todas as disciplinas do curso e classe.
    public function show(Curriculum $curriculum): View
    {
        $curriculum->load(['course', 'classLevel']);
        $subjects = Curriculum::query()
            ->with('subject')
            ->where('course_id', $curriculum->course_id)
            ->where('class_level_id', $curriculum->class_level_id)
            ->get()
            ->sortBy(fn (Curriculum $item): string => $item->subject->name)
            ->values();

        return view('admin.curriculums.show.index', [
            'curriculum' => $curriculum,
            'curriculums' => $subjects,
        ]);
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

    // Elimina o plano completo do curso e classe.
    public function destroy(Curriculum $curriculum): RedirectResponse
    {
        if ($this->hasTeachingAssignments($curriculum->course_id, $curriculum->class_level_id)) {
            return back()->with('error', 'Não é possível eliminar este plano curricular porque existem notas ou atribuições associadas.');
        }

        DB::transaction(function () use ($curriculum): void {
            Curriculum::query()
                ->where('course_id', $curriculum->course_id)
                ->where('class_level_id', $curriculum->class_level_id)
                ->delete();
        });

        return redirect()
            ->route('curriculums.index')
            ->with('success', 'Plano curricular eliminado com sucesso.');
    }

    // Elimina uma disciplina individual do plano.
    public function destroySubject(Curriculum $curriculum): RedirectResponse
    {
        if ($this->hasTeachingAssignments(
            $curriculum->course_id,
            $curriculum->class_level_id,
            $curriculum->subject_id
        )) {
            return back()->with('error', 'Não é possível remover esta disciplina porque existem notas ou atribuições associadas.');
        }

        $curriculum->delete();

        return redirect()
            ->route('curriculums.index')
            ->with('success', 'Disciplina removida do plano curricular.');
    }

    private function hasTeachingAssignments(int $courseId, int $classLevelId, ?int $subjectId = null): bool
    {
        $subjectIds = Curriculum::query()
            ->where('course_id', $courseId)
            ->where('class_level_id', $classLevelId)
            ->when($subjectId !== null, fn (Builder $query) => $query->where('subject_id', $subjectId))
            ->select('subject_id');

        return TeachingAssignment::query()
            ->whereIn('subject_id', $subjectIds)
            ->whereHas('schoolClass', function (Builder $query) use ($courseId, $classLevelId): void {
                $query->where('course_id', $courseId)
                    ->where('class_level_id', $classLevelId);
            })
            ->exists();
    }
}
