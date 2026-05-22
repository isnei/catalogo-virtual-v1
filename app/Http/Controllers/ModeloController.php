<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarModeloRequest;
use App\Http\Requests\SalvarModeloRequest;
use App\Models\Modelo;
use App\Models\Construcao;
use App\Models\PrazoTabelaPreco;
use App\Models\TabelaPreco;
use App\Services\CalculadoraPrecoService;


class ModeloController extends Controller
{
    public function index()
    {
        $modelos = Modelo::query()
            ->latest()
            ->paginate(12);

        return view('modelos.index', compact('modelos'));
    }

    public function create()
    {
        $construcoes = Construcao::query()
            ->orderBy('codigo')
            ->get();

        return view('modelos.create', compact('construcoes'));
    }

    public function store(SalvarModeloRequest $request)
    {
        $dados = $request->validated();

        $modelo = Modelo::create([
            'referencia' => $dados['referencia'],
            'reduzido' => $dados['reduzido'],
            'preco_base' => $dados['preco_base'],
            'observacoes' => $dados['observacoes'] ?? null,
            'ativo' => $dados['ativo'],
        ]);

        $modelo->construcoes()->sync(
            $dados['construcoes'] ?? []
        );

        return redirect()
            ->route('modelos.index')
            ->with('success', 'Modelo criado com sucesso.');
    }

    public function edit(Modelo $modelo)
    {
        $construcoes = Construcao::query()
            ->orderBy('codigo')
            ->get();

        return view('modelos.edit', compact(
            'modelo',
            'construcoes'
        ));
    }

    public function update(
        AtualizarModeloRequest $request,
        Modelo $modelo
    ) {
        $dados = $request->validated();

        $modelo->update([
            'referencia' => $dados['referencia'],
            'reduzido' => $dados['reduzido'],
            'preco_base' => $dados['preco_base'],
            'observacoes' => $dados['observacoes'] ?? null,
            'ativo' => $dados['ativo'],
        ]);

        $modelo->construcoes()->sync(
            $dados['construcoes'] ?? []
        );

        return redirect()
            ->route('modelos.index')
            ->with('success', 'Modelo atualizado com sucesso.');
    }

    public function show(
        Modelo $modelo,
        CalculadoraPrecoService $calculadoraPrecoService
    ) {

        $modelo->load([
            'cores.imagens',
            'construcoes.grade',
        ]);

        $tabelasPrecos = TabelaPreco::query()
            ->with([
                'prazos' => function ($query) {

                    $query->where('ativo', true)
                        ->orderBy('ordem');

                }
            ])
            ->where('ativa', true)
            ->orderBy('nome')
            ->get();

        $precos = [];

        foreach ($modelo->construcoes as $construcao) {

            foreach ($tabelasPrecos as $tabelaPreco) {

                foreach ($tabelaPreco->prazos as $prazo) {

                    $precos[
                        $construcao->id
                    ][
                        $tabelaPreco->id
                    ][
                        $prazo->id
                    ] =
                        $calculadoraPrecoService->calcular(
                            $modelo,
                            $construcao,
                            $prazo
                        );
                }
            }
        }

        return view('modelos.show', [

            'modelo' => $modelo,
            'tabelasPrecos' => $tabelasPrecos,
            'precos' => $precos,

        ]);
    }

    public function destroy(Modelo $modelo)
    {
        $modelo->delete();

        return redirect()
            ->route('modelos.index')
            ->with('success', 'Modelo removido com sucesso.');
    }
}