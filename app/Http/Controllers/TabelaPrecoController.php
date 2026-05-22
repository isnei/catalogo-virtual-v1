<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarTabelaPrecoRequest;
use App\Http\Requests\SalvarTabelaPrecoRequest;
use App\Models\TabelaPreco;

class TabelaPrecoController extends Controller
{
    public function index()
    {
        $tabelas = TabelaPreco::query()
            ->latest()
            ->paginate(10);

        return view('tabelas-precos.index', compact('tabelas'));
    }

    public function create()
    {
        return view('tabelas-precos.create');
    }

    public function store(SalvarTabelaPrecoRequest $request)
    {
        TabelaPreco::create($request->validated());

        return redirect()
            ->route('tabelas-precos.index')
            ->with('success', 'Tabela criada com sucesso.');
    }

    public function edit(TabelaPreco $tabelas_preco)
    {
        return view('tabelas-precos.edit', [
            'tabela' => $tabelas_preco
        ]);
    }

    public function update(
        AtualizarTabelaPrecoRequest $request,
        TabelaPreco $tabelas_preco
    ) {
        $tabelas_preco->update($request->validated());

        return redirect()
            ->route('tabelas-precos.index')
            ->with('success', 'Tabela atualizada com sucesso.');
    }

    public function destroy(TabelaPreco $tabelas_preco)
    {
        $tabelas_preco->delete();

        return redirect()
            ->route('tabelas-precos.index')
            ->with('success', 'Tabela removida com sucesso.');
    }
}