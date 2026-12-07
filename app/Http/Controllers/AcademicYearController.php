<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    // Lista todos os anos letivos.
    public function index()
    {
        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();

        return view('admin.academicYears.list.index', compact('academicYears'));
    }

    // Mostra o formulário para criar um ano letivo.
    public function create()
    {
        return view('admin.academicYears.create.index');
    }

    // Guarda um novo ano letivo.
    public function store(Request $request)
    {

        AcademicYear::create($request->only([
            'designation',
            'start_date',
            'end_date',
        ]));

        return redirect()
            ->route('academicYears.index')
            ->with('success', 'Ano letivo criado com sucesso.');
    }

    // Mostra os detalhes de um ano letivo.
    public function show(AcademicYear $academicYear)
    {
        return view('admin.academicYears.show.index', compact('academicYear'));
    }

    // Mostra o formulário para editar um ano letivo.
    public function edit(AcademicYear $academicYear)
    {
        return view('admin.academicYears.edit.index', compact('academicYear'));
    }

    // Atualiza um ano letivo.
    public function update(Request $request, AcademicYear $academicYear)
    {
        $academicYear->update($request->only([
            'designation',
            'start_date',
            'end_date',
        ]));

        return redirect()
            ->route('academicYears.index')
            ->with('success', 'Ano letivo atualizado com sucesso.');
    }

    // Elimina um ano letivo.
    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return redirect()
            ->route('academicYears.index')
            ->with('success', 'Ano letivo eliminado com sucesso.');
    }
}
