<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarGradeItemRequest;
use App\Http\Requests\SalvarGradeItemRequest;
use App\Models\Grade;
use App\Models\GradeItem;

class GradeItemController extends Controller
{
    public function index(Grade $grade)
    {
        $itens = GradeItem::query()
            ->where('grade_id', $grade->id)
            ->orderBy('ordem')
            ->paginate(30);

        return view('grades-itens.index', [
            'grade' => $grade,
            'itens' => $itens,
        ]);
    }

    public function create(Grade $grade)
    {
        return view('grades-itens.create', compact('grade'));
    }

    public function store(
        SalvarGradeItemRequest $request,
        Grade $grade
    ) {
        $dados = $request->validated();

        $dados['grade_id'] = $grade->id;

        GradeItem::create($dados);

        return redirect()
            ->route('grades.itens.index', $grade)
            ->with('success', 'Item criado com sucesso.');
    }

    public function edit(
        Grade $grade,
        GradeItem $iten
    ) {
        return view('grades-itens.edit', [
            'grade' => $grade,
            'item' => $iten,
        ]);
    }

    public function update(
        AtualizarGradeItemRequest $request,
        Grade $grade,
        GradeItem $iten
    ) {
        $iten->update($request->validated());

        return redirect()
            ->route('grades.itens.index', $grade)
            ->with('success', 'Item atualizado com sucesso.');
    }

    public function destroy(
        Grade $grade,
        GradeItem $iten
    ) {
        $iten->delete();

        return redirect()
            ->route('grades.itens.index', $grade)
            ->with('success', 'Item removido com sucesso.');
    }
}