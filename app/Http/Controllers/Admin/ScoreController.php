<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Score;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScoreController extends Controller
{
    // Lista os alunos e as notas da atribuição e do trimestre escolhidos.
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'teaching_assignment_id' => [
                'nullable',
                'integer',
                Rule::exists('teaching_assignments', 'id'),
            ],
            'trimester' => ['nullable', 'integer', Rule::in([1, 2, 3])],
        ]);

        $assignmentId = (string) ($filters['teaching_assignment_id'] ?? '');
        $trimester = (string) ($filters['trimester'] ?? '');
        $teachingAssignments = TeachingAssignment::with([
            'professor',
            'subject',
            'schoolClass.classLevel',
            'academicYear',
        ])->orderBy('academic_year_id')->orderBy('school_class_id')->get();

        $registrations = collect();
        $scoresByRegistration = collect();

        if ($assignmentId !== '' && $trimester !== '') {
            $teachingAssignment = $teachingAssignments->firstWhere('id', (int) $assignmentId);

            $registrations = Registration::query()
                ->where('schoolClassId', $teachingAssignment->school_class_id)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();

            $scoresByRegistration = Score::query()
                ->where('teaching_assignment_id', $assignmentId)
                ->where('trimester', $trimester)
                ->get()
                ->keyBy('registration_id');
        }

        return view('admin.scores.list.index', [
            'teachingAssignments' => $teachingAssignments,
            'registrations' => $registrations,
            'scoresByRegistration' => $scoresByRegistration,
            'assignmentId' => $assignmentId,
            'trimester' => $trimester,
        ]);
    }

    // Valida e guarda a nota de um aluno da turma.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_id' => [
                'required',
                'integer',
                'exists:registrations,id',
                Rule::unique('scores', 'registration_id')
                    ->where('teaching_assignment_id', $request->input('teaching_assignment_id'))
                    ->where('trimester', $request->input('trimester')),
            ],
            'teaching_assignment_id' => ['required', 'integer', 'exists:teaching_assignments,id'],
            'trimester' => ['required', 'integer', Rule::in([1, 2, 3])],
            'mac' => ['required', 'numeric', 'min:0', 'max:20'],
            'npt' => ['required', 'numeric', 'min:0', 'max:20'],
        ], [
            'mac.min' => 'A MAC não pode ser inferior a 0.',
            'mac.max' => 'A MAC não pode ser superior a 20.',
            'npt.min' => 'A NPT não pode ser inferior a 0.',
            'npt.max' => 'A NPT não pode ser superior a 20.',
            'registration_id.unique' => 'Este aluno já tem nota lançada neste trimestre.',
        ]);

        $teachingAssignment = TeachingAssignment::findOrFail($validated['teaching_assignment_id']);
        $registration = Registration::findOrFail($validated['registration_id']);

        if ((int) $registration->schoolClassId !== (int) $teachingAssignment->school_class_id) {
            return back()
                ->withInput()
                ->withErrors(['registration_id' => 'O aluno não pertence à turma desta atribuição.']);
        }

        Score::create($validated);

        return $this->scoresPage($validated['teaching_assignment_id'], $validated['trimester'])
            ->with('success', 'Nota guardada com sucesso.');
    }

    // Atualiza as notas de uma linha da tabela.
    public function update(Request $request, Score $score): RedirectResponse
    {
        $validated = $request->validate([
            'mac' => ['required', 'numeric', 'min:0', 'max:20'],
            'npt' => ['required', 'numeric', 'min:0', 'max:20'],
        ], [
            'mac.min' => 'A MAC não pode ser inferior a 0.',
            'mac.max' => 'A MAC não pode ser superior a 20.',
            'npt.min' => 'A NPT não pode ser inferior a 0.',
            'npt.max' => 'A NPT não pode ser superior a 20.',
        ]);

        $score->update($validated);

        return $this->scoresPage($score->teaching_assignment_id, $score->trimester)
            ->with('success', 'Nota atualizada com sucesso.');
    }

    // Elimina a nota selecionada.
    public function destroy(Score $score): RedirectResponse
    {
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
}
