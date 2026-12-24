<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Curriculum;
use App\Models\Professor;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeachingAssignmentController extends Controller
{
    // Lista as atribuições com filtros.
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'school_class_id' => ['nullable', 'integer', Rule::exists('school_classes', 'id')],
            'academic_year_id' => ['nullable', 'integer', Rule::exists('academic_years', 'id')],
        ]);

        $search = trim($filters['search'] ?? '');
        $schoolClassId = $filters['school_class_id'] ?? '';
        $academicYearId = $filters['academic_year_id'] ?? '';

        $teachingAssignments = TeachingAssignment::query()
            ->with(['professor', 'subject', 'schoolClass', 'academicYear'])
            ->when($schoolClassId !== '', fn (Builder $query) => $query->where('school_class_id', $schoolClassId))
            ->when($academicYearId !== '', fn (Builder $query) => $query->where('academic_year_id', $academicYearId))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('professor', fn (Builder $related) => $related->where('fullName', 'like', "%{$search}%"))
                        ->orWhereHas('subject', fn (Builder $related) => $related->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('schoolClass', fn (Builder $related) => $related->where('className', 'like', "%{$search}%"))
                        ->orWhereHas('academicYear', fn (Builder $related) => $related->where('designation', 'like', "%{$search}%"));
                });
            })
            ->orderBy('school_class_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.teachingAssignments.list.index', [
            'teachingAssignments' => $teachingAssignments,
            'schoolClasses' => SchoolClass::orderBy('className')->get(),
            'academicYears' => AcademicYear::orderBy('designation')->get(),
            'search' => $search,
            'schoolClassId' => (string) $schoolClassId,
            'academicYearId' => (string) $academicYearId,
        ]);
    }

    // Mostra o formulário para criar uma atribuição.
    public function create(): View
    {
        return view('admin.teachingAssignments.create.index', $this->formOptions());
    }

    // Valida e guarda uma atribuição.
    public function store(Request $request): RedirectResponse
    {
        return $this->saveAssignment($request, null);
    }

    // Mostra os detalhes da atribuição.
    public function show(TeachingAssignment $teachingAssignment): View
    {
        $teachingAssignment->load(['professor', 'subject', 'schoolClass.course', 'schoolClass.classLevel', 'academicYear']);

        return view('admin.teachingAssignments.show.index', compact('teachingAssignment'));
    }

    // Mostra o formulário para editar uma atribuição.
    public function edit(TeachingAssignment $teachingAssignment): View
    {
        return view('admin.teachingAssignments.edit.index', [
            ...$this->formOptions(),
            'teachingAssignment' => $teachingAssignment->load('professor.subject'),
        ]);
    }

    // Valida e atualiza uma atribuição.
    public function update(Request $request, TeachingAssignment $teachingAssignment): RedirectResponse
    {
        return $this->saveAssignment($request, $teachingAssignment);
    }

    // Elimina uma atribuição.
    public function destroy(TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $teachingAssignment->delete();

        return redirect()
            ->route('teachingAssignments.index')
            ->with('success', 'Atribuição eliminada com sucesso.');
    }

    /**
     * @return array{
     *     schoolClasses: Collection<int, SchoolClass>,
     *     professors: Collection<int, Professor>,
     *     academicYears: Collection<int, AcademicYear>,
     *     curricularSubjectsByClass: array<string, array<int, string>>
     * }
     */
    private function formOptions(): array
    {
        $curricularSubjectsByClass = Curriculum::query()
            ->get(['course_id', 'class_level_id', 'subject_id'])
            ->groupBy(fn (Curriculum $curriculum): string => "{$curriculum->course_id}:{$curriculum->class_level_id}")
            ->map(fn (Collection $curriculums): array => $curriculums
                ->pluck('subject_id')
                ->unique()
                ->map(fn ($subjectId): string => (string) $subjectId)
                ->values()
                ->all())
            ->all();

        return [
            'schoolClasses' => SchoolClass::with(['course', 'classLevel'])->orderBy('className')->get(),
            'professors' => Professor::with('subject')
                ->where('status', 'active')
                ->orderBy('fullName')
                ->get(),
            'academicYears' => AcademicYear::orderBy('designation')->get(),
            'curricularSubjectsByClass' => $curricularSubjectsByClass,
        ];
    }

    // Confirma se a disciplina do professor pertence ao plano da turma.
    private function saveAssignment(Request $request, ?TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $validated = $request->validate([
            'professor_id' => ['required', 'integer', Rule::exists('professors', 'id')->where('status', 'active')],
            'school_class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
        ]);

        $professor = Professor::findOrFail($validated['professor_id']);
        $schoolClass = SchoolClass::findOrFail($validated['school_class_id']);

        $disciplineIsInCurriculum = Curriculum::query()
            ->where('course_id', $schoolClass->course_id)
            ->where('class_level_id', $schoolClass->class_level_id)
            ->where('subject_id', $professor->subject_id)
            ->exists();

        if (! $disciplineIsInCurriculum) {
            return back()
                ->withInput()
                ->withErrors(['professor_id' => 'A disciplina deste professor não pertence ao plano curricular da turma.']);
        }

        $duplicateAssignment = TeachingAssignment::query()
            ->where('subject_id', $professor->subject_id)
            ->where('school_class_id', $schoolClass->id)
            ->where('academic_year_id', $validated['academic_year_id'])
            ->when(
                $teachingAssignment !== null,
                fn (Builder $query) => $query->where('id', '!=', $teachingAssignment->id)
            )
            ->exists();

        if ($duplicateAssignment) {
            return back()
                ->withInput()
                ->withErrors(['professor_id' => 'Já existe um professor para esta disciplina, turma e ano letivo.']);
        }

        $teachingAssignment ??= new TeachingAssignment;
        $teachingAssignment->fill([
            'professor_id' => $professor->id,
            'subject_id' => $professor->subject_id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $validated['academic_year_id'],
        ]);
        $teachingAssignment->save();

        return redirect()
            ->route('teachingAssignments.index')
            ->with('success', 'Atribuição guardada com sucesso.');
    }
}
