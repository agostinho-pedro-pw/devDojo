<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Services\SchoolClassNameGenerator;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    // Lista todas as turmas por ordem alfabética.
    public function index()
    {
        $schoolClasses = SchoolClass::with(['course', 'room', 'classLevel', 'academicYear'])
            ->orderBy('className')
            ->get();

        return view(
            'admin.schoolClasses.list.index',
            compact('schoolClasses')
        );
    }

    // Mostra o formulário para criar uma turma.
    public function create()
    {
        return view('admin.schoolClasses.create.index', [
            'courses' => Course::orderBy('courseName')->get(),
            'rooms' => Room::orderBy('designation')->get(),
            'classLevels' => ClassLevel::orderBy('classLevelName')->get(),
            'academicYears' => AcademicYear::orderBy('designation')->get(),
            'schoolClass' => null,
        ]);
    }

    public function previewName(Request $request, SchoolClassNameGenerator $nameGenerator)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'class_level_id' => ['required', 'exists:class_levels,classLevelId'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'period' => ['required', Rule::in(['manha', 'tarde', 'noite'])],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
        ]);

        $schoolClass = isset($validated['school_class_id'])
            ? SchoolClass::query()->findOrFail($validated['school_class_id'])
            : null;

        return response()->json([
            'className' => $nameGenerator->generate(
                Course::query()->findOrFail($validated['course_id']),
                ClassLevel::query()->findOrFail($validated['class_level_id']),
                (int) $validated['academic_year_id'],
                $validated['period'],
                $schoolClass
            ),
        ]);
    }

    // Guarda uma nova turma.
    public function store(Request $request, SchoolClassNameGenerator $nameGenerator)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'class_level_id' => ['required', 'exists:class_levels,classLevelId'],
            'room_id' => ['nullable', 'exists:rooms,room_id'],
            'period' => ['required', Rule::in(['manha', 'tarde', 'noite'])],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        DB::transaction(function () use ($validated, $nameGenerator): void {
            $course = Course::query()
                ->lockForUpdate()
                ->findOrFail($validated['course_id']);
            $classLevel = ClassLevel::query()->findOrFail($validated['class_level_id']);
            $className = $nameGenerator->generate(
                $course,
                $classLevel,
                (int) $validated['academic_year_id'],
                $validated['period']
            );

            $this->validateGeneratedName($className, $validated);

            SchoolClass::query()->create([
                'className' => $className,
                ...$validated,
            ]);
        });

        return redirect()
            ->route('schoolClasses.index')
            ->with('success', 'Turma criada com sucesso.');
    }

    // Mostra os detalhes de uma turma.
    public function show(SchoolClass $schoolClass)
    {
        $schoolClass->load(['course', 'room', 'classLevel', 'academicYear']);

        return view(
            'admin.schoolClasses.show.index',
            compact('schoolClass')
        );
    }

    // Mostra o formulário para editar uma turma.
    public function edit(SchoolClass $schoolClass)
    {
        return view('admin.schoolClasses.edit.index', [
            'schoolClass' => $schoolClass,
            'courses' => Course::orderBy('courseName')->get(),
            'rooms' => Room::orderBy('designation')->get(),
            'classLevels' => ClassLevel::orderBy('classLevelName')->get(),
            'academicYears' => AcademicYear::orderBy('designation')->get(),
        ]);
    }

    // Atualiza uma turma.
    public function update(
        Request $request,
        SchoolClass $schoolClass,
        SchoolClassNameGenerator $nameGenerator
    ) {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'class_level_id' => ['required', 'exists:class_levels,classLevelId'],
            'room_id' => ['nullable', 'exists:rooms,room_id'],
            'period' => ['required', Rule::in(['manha', 'tarde', 'noite'])],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        DB::transaction(function () use ($validated, $schoolClass, $nameGenerator): void {
            $schoolClass = SchoolClass::query()
                ->lockForUpdate()
                ->findOrFail($schoolClass->id);
            $course = Course::query()
                ->lockForUpdate()
                ->findOrFail($validated['course_id']);
            $classLevel = ClassLevel::query()->findOrFail($validated['class_level_id']);
            $className = $nameGenerator->generate(
                $course,
                $classLevel,
                (int) $validated['academic_year_id'],
                $validated['period'],
                $schoolClass
            );

            $this->validateGeneratedName($className, $validated, $schoolClass);

            $schoolClass->update([
                'className' => $className,
                ...$validated,
            ]);
        });

        return redirect()
            ->route('schoolClasses.index')
            ->with('success', 'Turma atualizada com sucesso.');
    }

    // Elimina uma turma.
    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();

        return redirect()
            ->route('schoolClasses.index')
            ->with('success', 'Turma eliminada com sucesso.');
    }

    /**
     * @param  array{course_id: int|string, class_level_id: int|string, academic_year_id: int|string}  $validated
     */
    private function validateGeneratedName(
        string $className,
        array $validated,
        ?SchoolClass $schoolClass = null
    ): void {
        Validator::make(
            ['className' => $className],
            [
                'className' => [
                    'required',
                    'string',
                    'max:150',
                    Rule::unique('school_classes', 'className')
                        ->where(fn (Builder $query) => $query
                            ->where('course_id', $validated['course_id'])
                            ->where('class_level_id', $validated['class_level_id'])
                            ->where('academic_year_id', $validated['academic_year_id']))
                        ->ignore($schoolClass),
                ],
            ]
        )->validate();
    }
}
