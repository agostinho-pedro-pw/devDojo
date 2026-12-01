<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\ClassesLevel;

class ClassesLevelController extends Controller
{
    // Lista os níveis de classe por ordem alfabética.
    public function index()
    {
        $classLevels = ClassesLevel::orderBy('classLevelName')->get();

        return view('admin.grade.all-grade.index', compact('classLevels'));
    }

    // Mostra o formulário para criar um nível de classe.
    public function create()
    {
        return view('admin.grade.add-grade.index');
    }

    // Guarda um novo nível de classe.
    public function store(Request $request)
    {

        ClassesLevel::create($request->only([
            'classLevelName',
            'description',
        ]));
        // dd($request->all());

        return redirect()
            ->route('admin.classLevels.index')
            ->with('success', 'Classe criado com sucesso.');
    }

    // Mostra os detalhes de um nível de classe.
    public function show(ClassesLevel $classLevel)
    {
        return view('admin.grade.grade-info.index', compact('classLevel'));
    }

    // Mostra o formulário para editar um nível de classe.
    public function edit(ClassesLevel $classLevel)
    {
        return view('admin.grade.edit-grade.index', compact('classLevel'));
    }

    // Atualiza um nível de classe.
    public function update(Request $request, ClassesLevel $classLevel)
    {
        $classLevel->update($request->only([
            'classLevelName',
            'description',
        ]));

        return redirect()
            ->route('admin.classLevels.index')
            ->with('success', 'Nível de classe atualizado com sucesso.');
    }

    // Elimina um nível de classe.
    public function destroy(ClassesLevel $classLevel)
    {
        $classLevel->delete();

        return redirect()
            ->route('admin.classLevels.index')
            ->with('success', 'Nível de classe eliminado com sucesso.');
    }
}
