<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarPrazoTabelaPrecoRequest;
use App\Http\Requests\SalvarPrazoTabelaPrecoRequest;
use App\Models\PrazoTabelaPreco;
use App\Models\TabelaPreco;

class PrazoTabelaPrecoController extends Controller
{
    public function index(TabelaPreco $tabelas_preco)
    {
        $prazos = PrazoTabelaPreco::query()
            ->where('tabela_preco_id', $tabelas_preco->id)
            ->orderBy('ordem')
            ->paginate(10);

        return view('prazos-tabelas-precos.index', [
            'tabela' => $tabelas_preco,
            'prazos' => $prazos,
        ]);
    }

    public function create(TabelaPreco $tabelas_preco)
    {
        return view('prazos-tabelas-precos.create', [
            'tabela' => $tabelas_preco,
        ]);
    }

    public function store(
        SalvarPrazoTabelaPrecoRequest $request,
        TabelaPreco $tabelas_preco
    ) {
        $dados = $request->validated();

        $dados['tabela_preco_id'] = $tabelas_preco->id;

        PrazoTabelaPreco::create($dados);

        return redirect()
            ->route('tabelas-precos.prazos.index', $tabelas_preco)
            ->with('success', 'Prazo criado com sucesso.');
    }

    public function edit(
        TabelaPreco $tabelas_preco,
        PrazoTabelaPreco $prazo
    ) {
        return view('prazos-tabelas-precos.edit', [
            'tabela' => $tabelas_preco,
            'prazo' => $prazo,
        ]);
    }

    public function update(
        AtualizarPrazoTabelaPrecoRequest $request,
        TabelaPreco $tabelas_preco,
        PrazoTabelaPreco $prazo
    ) {
        $prazo->update($request->validated());

        return redirect()
            ->route('tabelas-precos.prazos.index', $tabelas_preco)
            ->with('success', 'Prazo atualizado com sucesso.');
    }

    public function destroy(
        TabelaPreco $tabelas_preco,
        PrazoTabelaPreco $prazo
    ) {
        $prazo->delete();

        return redirect()
            ->route('tabelas-precos.prazos.index', $tabelas_preco)
            ->with('success', 'Prazo removido com sucesso.');
    }
}