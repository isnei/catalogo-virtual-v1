<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarConstrucaoRequest;
use App\Http\Requests\SalvarConstrucaoRequest;
use App\Models\Construcao;

class ConstrucaoController extends Controller
{
    public function index()
    {
        $construcoes = Construcao::query()
            ->latest()
            ->paginate(12);

        return view('construcoes.index', compact('construcoes'));
    }

    public function create()
    {
        return view('construcoes.create');
    }

    public function store(SalvarConstrucaoRequest $request)
    {
        Construcao::create($request->validated());

        return redirect()
            ->route('construcoes.index')
            ->with('success', 'Construção criada com sucesso.');
    }

    public function edit(Construcao $construcao)
    {
        return view('construcoes.edit', compact('construcao'));
    }

    public function update(
        AtualizarConstrucaoRequest $request,
        Construcao $construcao
    ) {
        $construcao->update($request->validated());

        return redirect()
            ->route('construcoes.index')
            ->with('success', 'Construção atualizada com sucesso.');
    }

    public function destroy(Construcao $construcao)
    {
        $construcao->delete();

        return redirect()
            ->route('construcoes.index')
            ->with('success', 'Construção removida com sucesso.');
    }
}