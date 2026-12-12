<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    // Lista todas as turmas por ordem alfabética.
    public function index()
    {
        $schoolClasses = SchoolClass::with(['course', 'room', 'classLevel'])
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
        ]);
    }

    // Guarda uma nova turma.
    public function store(Request $request)
    {
        SchoolClass::create($request->only([
            'className',
            'course_id',
            'period',
            'room_id',
            'class_level_id',
        ]));

        return redirect()
            ->route('schoolClasses.index')
            ->with('success', 'Turma criada com sucesso.');
    }

    // Mostra os detalhes de uma turma.
    public function show(SchoolClass $schoolClass)
    {
        $schoolClass->load(['course', 'room', 'classLevel']);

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
        ]);
    }

    // Atualiza uma turma.
    public function update(Request $request, SchoolClass $schoolClass)
    {
        $schoolClass->update($request->only([
            'className',
            'course_id',
            'period',
            'room_id',
            'class_level_id',
        ]));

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
}
