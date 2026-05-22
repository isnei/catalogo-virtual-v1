<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarImagemCorModeloRequest;
use App\Http\Requests\SalvarImagemCorModeloRequest;
use App\Models\CorModelo;
use App\Models\ImagemCorModelo;
use App\Models\Modelo;

class ImagemCorModeloController extends Controller
{
    public function index(
        Modelo $modelo,
        CorModelo $core
    ) {
        $imagens = ImagemCorModelo::query()
            ->where('cor_modelo_id', $core->id)
            ->orderBy('ordem')
            ->paginate(12);

        return view('imagens-cores-modelos.index', [
            'modelo' => $modelo,
            'cor' => $core,
            'imagens' => $imagens,
        ]);
    }

    public function create(
        Modelo $modelo,
        CorModelo $core
    ) {
        return view('imagens-cores-modelos.create', [
            'modelo' => $modelo,
            'cor' => $core,
        ]);
    }

    public function store(
        SalvarImagemCorModeloRequest $request,
        Modelo $modelo,
        CorModelo $core
    ) {
        $dados = $request->validated();

        $dados['cor_modelo_id'] = $core->id;

        ImagemCorModelo::create($dados);

        return redirect()
            ->route('modelos.cores.imagens.index', [
                $modelo,
                $core,
            ])
            ->with('success', 'Imagem criada com sucesso.');
    }

    public function edit(
        Modelo $modelo,
        CorModelo $core,
        ImagemCorModelo $imagen
    ) {
        return view('imagens-cores-modelos.edit', [
            'modelo' => $modelo,
            'cor' => $core,
            'imagem' => $imagen,
        ]);
    }

    public function update(
        AtualizarImagemCorModeloRequest $request,
        Modelo $modelo,
        CorModelo $core,
        ImagemCorModelo $imagen
    ) {
        $imagen->update($request->validated());

        return redirect()
            ->route('modelos.cores.imagens.index', [
                $modelo,
                $core,
            ])
            ->with('success', 'Imagem atualizada com sucesso.');
    }

    public function destroy(
        Modelo $modelo,
        CorModelo $core,
        ImagemCorModelo $imagen
    ) {
        $imagen->delete();

        return redirect()
            ->route('modelos.cores.imagens.index', [
                $modelo,
                $core,
            ])
            ->with('success', 'Imagem removida com sucesso.');
    }
}