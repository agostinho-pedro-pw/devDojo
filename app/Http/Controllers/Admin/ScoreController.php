<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Score;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScoreController extends Controller
{
    // Lista os alunos e as notas da atribuição e do trimestre escolhidos.
    public function index(Request $request): View
    {
        $professorId = $this->professorId($request);
        $filters = $request->validate([
            'teaching_assignment_id' => [
                'nullable',
                'integer',
            ],
            'trimester' => ['nullable', 'integer', Rule::in([1, 2, 3])],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $assignmentId = (string) ($filters['teaching_assignment_id'] ?? '');
        $trimester = (string) ($filters['trimester'] ?? '');
        $search = trim($filters['search'] ?? '');
        $assignmentsQuery = TeachingAssignment::with([
            'professor',
            'subject',
            'schoolClass.classLevel',
            'schoolClass.course',
            'academicYear',
        ]);

        if ($professorId !== null) {
            $assignmentsQuery->where('professor_id', $professorId);
        }

        $teachingAssignments = $assignmentsQuery
            ->orderBy('academic_year_id')
            ->orderBy('school_class_id')
            ->get();
        $registrationsQuery = Registration::query()->whereNull('id');
        $scoresByRegistration = collect();
        $selectedAssignment = null;

        if ($assignmentId !== '') {
            $selectedAssignment = $teachingAssignments->firstWhere('id', (int) $assignmentId);
            abort_if($selectedAssignment === null, 403);

            $registrationsQuery = Registration::query()
                ->where('schoolClassId', $selectedAssignment->school_class_id);

            if ($search !== '') {
                $registrationsQuery->where(function (Builder $query) use ($search): void {
                    $query->where('fullName', 'like', '%'.$search.'%')
                        ->orWhere('studentId', 'like', '%'.$search.'%');
                });
            }

            if ($trimester !== '') {
                $scoresByRegistration = Score::query()
                    ->where('teaching_assignment_id', $assignmentId)
                    ->where('trimester', $trimester)
                    ->get()
                    ->keyBy('registration_id');
            }
        }

        $registrations = $registrationsQuery
            ->orderBy('fullName')
            ->orderBy('studentId')
            ->paginate(10)
            ->withQueryString();

        return view('admin.scores.list.index', [
            'teachingAssignments' => $teachingAssignments,
            'selectedAssignment' => $selectedAssignment,
            'registrations' => $registrations,
            'scoresByRegistration' => $scoresByRegistration,
            'assignmentId' => $assignmentId,
            'trimester' => $trimester,
            'search' => $search,
        ]);
    }

    // Valida e guarda a nota de um aluno da turma.
    public function store(Request $request): RedirectResponse
    {
        $professorId = $this->professorId($request);
        $assignmentData = $request->validate([
            'teaching_assignment_id' => ['required', 'integer', 'exists:teaching_assignments,id'],
        ]);
        $teachingAssignment = TeachingAssignment::findOrFail($assignmentData['teaching_assignment_id']);
        $this->authorizeAssignment($teachingAssignment, $professorId);

        $validated = $request->validate([
            'registration_id' => [
                'required',
                'integer',
                'exists:registrations,id',
                Rule::unique('scores', 'registration_id')
                    ->where('teaching_assignment_id', $teachingAssignment->id)
                    ->where('trimester', $request->input('trimester')),
            ],
            'trimester' => ['required', 'integer', Rule::in([1, 2, 3])],
            'p1' => ['nullable', 'numeric', 'min:0', 'max:20', 'required_without_all:p2,mac'],
            'p2' => ['nullable', 'numeric', 'min:0', 'max:20', 'required_without_all:p1,mac'],
            'mac' => ['nullable', 'numeric', 'min:0', 'max:20', 'required_without_all:p1,p2'],
        ], [
            'p1.min' => 'A P1 não pode ser inferior a 0.',
            'p1.max' => 'A P1 não pode ser superior a 20.',
            'p2.min' => 'A P2 não pode ser inferior a 0.',
            'p2.max' => 'A P2 não pode ser superior a 20.',
            'mac.min' => 'A MAC não pode ser inferior a 0.',
            'mac.max' => 'A MAC não pode ser superior a 20.',
            'p1.required_without_all' => 'Introduza pelo menos uma das notas P1, P2 ou MAC.',
            'p2.required_without_all' => 'Introduza pelo menos uma das notas P1, P2 ou MAC.',
            'mac.required_without_all' => 'Introduza pelo menos uma das notas P1, P2 ou MAC.',
            'registration_id.unique' => 'Este aluno já tem nota lançada neste trimestre.',
        ]);

        $validated['teaching_assignment_id'] = $teachingAssignment->id;
        $registration = Registration::findOrFail($validated['registration_id']);

        if ((int) $registration->schoolClassId !== (int) $teachingAssignment->school_class_id) {
            return back()
                ->withInput()
                ->withErrors(['registration_id' => 'O aluno não pertence à turma desta atribuição.']);
        }

        if ($registration->academic_year_id !== null
            && (int) $registration->academic_year_id !== (int) $teachingAssignment->academic_year_id) {
            return back()
                ->withInput()
                ->withErrors(['registration_id' => 'O aluno não pertence ao ano lectivo desta atribuição.']);
        }

        Score::create($validated);

        return $this->scoresPage($validated['teaching_assignment_id'], $validated['trimester'])
            ->with('success', 'Nota guardada com sucesso.');
    }

    // Atualiza as notas de um aluno num trimestre.
    public function update(Request $request, Score $score): RedirectResponse
    {
        $professorId = $this->professorId($request);
        $teachingAssignment = $score->teachingAssignment;
        $this->authorizeAssignment($teachingAssignment, $professorId);
        if ($professorId !== null
            && (int) $score->registration->schoolClassId !== (int) $teachingAssignment->school_class_id) {
            abort(403);
        }

        $validated = $request->validate([
            'p1' => ['nullable', 'numeric', 'min:0', 'max:20', 'required_without_all:p2,mac'],
            'p2' => ['nullable', 'numeric', 'min:0', 'max:20', 'required_without_all:p1,mac'],
            'mac' => ['nullable', 'numeric', 'min:0', 'max:20', 'required_without_all:p1,p2'],
        ], [
            'p1.min' => 'A P1 não pode ser inferior a 0.',
            'p1.max' => 'A P1 não pode ser superior a 20.',
            'p2.min' => 'A P2 não pode ser inferior a 0.',
            'p2.max' => 'A P2 não pode ser superior a 20.',
            'mac.min' => 'A MAC não pode ser inferior a 0.',
            'mac.max' => 'A MAC não pode ser superior a 20.',
            'p1.required_without_all' => 'Introduza pelo menos uma das notas P1, P2 ou MAC.',
            'p2.required_without_all' => 'Introduza pelo menos uma das notas P1, P2 ou MAC.',
            'mac.required_without_all' => 'Introduza pelo menos uma das notas P1, P2 ou MAC.',
        ]);

        $score->update($validated);

        return $this->scoresPage($score->teaching_assignment_id, $score->trimester)
            ->with('success', 'Nota atualizada com sucesso.');
    }

    // Elimina a nota selecionada.
    public function destroy(Request $request, Score $score): RedirectResponse
    {
        $professorId = $this->professorId($request);
        $teachingAssignment = $score->teachingAssignment;
        $this->authorizeAssignment($teachingAssignment, $professorId);
        if ($professorId !== null
            && (int) $score->registration->schoolClassId !== (int) $teachingAssignment->school_class_id) {
            abort(403);
        }

        $assignmentId = $score->teaching_assignment_id;
        $trimester = $score->trimester;
        $score->delete();

        return $this->scoresPage($assignmentId, $trimester)
            ->with('success', 'Nota eliminada com sucesso.');
    }

    private function scoresPage(int|string $assignmentId, int|string $trimester): RedirectResponse
    {
        return redirect()->route('scores.index', [
            'teaching_assignment_id' => $assignmentId,
            'trimester' => $trimester,
        ]);
    }

    private function professorId(Request $request): ?int
    {
        if ($request->user()->role !== 'professor') {
            return null;
        }

        $professorId = $request->user()->professor?->id;
        abort_if($professorId === null, 403);

        return (int) $professorId;
    }

    private function authorizeAssignment(TeachingAssignment $assignment, ?int $professorId): void
    {
        if ($professorId !== null) {
            abort_unless((int) $assignment->professor_id === $professorId, 403);
        }
    }
}
