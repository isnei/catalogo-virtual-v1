<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarGradeRequest;
use App\Http\Requests\SalvarGradeRequest;
use App\Models\Grade;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::query()
            ->latest()
            ->paginate(12);

        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        return view('grades.create');
    }

    public function store(SalvarGradeRequest $request)
    {
        Grade::create($request->validated());

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade criada com sucesso.');
    }

    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    public function update(
        AtualizarGradeRequest $request,
        Grade $grade
    ) {
        $grade->update($request->validated());

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade atualizada com sucesso.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'Grade removida com sucesso.');
    }
}