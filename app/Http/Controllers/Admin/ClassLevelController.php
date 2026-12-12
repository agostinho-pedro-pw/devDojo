<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ClassLevel;
use Illuminate\Http\Request;

class ClassLevelController extends Controller
{
    // Lista os níveis de classe por ordem alfabética.
    public function index()
    {
        $classLevels = ClassLevel::orderBy('classLevelName')->get();

        return view('admin.grade.list.index', compact('classLevels'));
    }

    // Mostra o formulário para criar um nível de classe.
    public function create()
    {
        return view('admin.grade.create.index');
    }

    // Guarda um novo nível de classe.
    public function store(Request $request)
    {

        ClassLevel::create($request->only([
            'classLevelName',
            'description',
        ]));
        // dd($request->all());

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe criado com sucesso.');
    }

    // Mostra os detalhes de um nível de classe.
    public function show(ClassLevel $classLevel)
    {
        return view('admin.grade.show.index', compact('classLevel'));
    }

    // Mostra o formulário para editar um nível de classe.
    public function edit(ClassLevel $classLevel)
    {
        return view('admin.grade.edit.index', compact('classLevel'));
    }

    // Atualiza um nível de classe.
    public function update(Request $request, ClassLevel $classLevel)
    {
        $classLevel->update($request->only([
            'classLevelName',
            'description',
        ]));

        return redirect()
            ->route('classes.index')
            ->with('success', 'Nível de classe atualizado com sucesso.');
    }

    // Elimina um nível de classe.
    public function destroy(ClassLevel $classLevel)
    {
        $classLevel->delete();

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe eliminado com sucesso.');
    }
}
