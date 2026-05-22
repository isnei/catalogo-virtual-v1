<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarRepresentanteRequest;
use App\Http\Requests\SalvarRepresentanteRequest;
use App\Models\Representante;
use App\Models\TabelaPreco;

class RepresentanteController extends Controller
{
    public function index()
    {
        $representantes = Representante::query()
            ->with('tabelasPrecos')
            ->latest()
            ->paginate(10);

        return view('representantes.index', compact('representantes'));
    }

    public function create()
    {
        $tabelas = TabelaPreco::query()
            ->orderBy('nome')
            ->get();

        return view('representantes.create', compact('tabelas'));
    }

    public function store(SalvarRepresentanteRequest $request)
    {
        $dados = $request->validated();

        $representante = Representante::create([
            'razao_social' => $dados['razao_social'],
            'ativo' => $dados['ativo'],
        ]);

        $representante->tabelasPrecos()->sync(
            $dados['tabelas_precos'] ?? []
        );

        return redirect()
            ->route('representantes.index')
            ->with('success', 'Representante criado com sucesso.');
    }

    public function edit(Representante $representante)
    {
        $tabelas = TabelaPreco::query()
            ->orderBy('nome')
            ->get();

        return view('representantes.edit', compact(
            'representante',
            'tabelas'
        ));
    }

    public function update(
        AtualizarRepresentanteRequest $request,
        Representante $representante
    ) {
        $dados = $request->validated();

        $representante->update([
            'razao_social' => $dados['razao_social'],
            'ativo' => $dados['ativo'],
        ]);

        $representante->tabelasPrecos()->sync(
            $dados['tabelas_precos'] ?? []
        );

        return redirect()
            ->route('representantes.index')
            ->with('success', 'Representante atualizado com sucesso.');
    }

    public function destroy(Representante $representante)
    {
        $representante->delete();

        return redirect()
            ->route('representantes.index')
            ->with('success', 'Representante removido com sucesso.');
    }
}