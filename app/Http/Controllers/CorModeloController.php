<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarCorModeloRequest;
use App\Http\Requests\SalvarCorModeloRequest;
use App\Models\CorModelo;
use App\Models\Modelo;

class CorModeloController extends Controller
{
    public function index(Modelo $modelo)
    {
        $cores = CorModelo::query()
            ->where('modelo_id', $modelo->id)
            ->latest()
            ->paginate(12);

        return view('cores-modelos.index', [
            'modelo' => $modelo,
            'cores' => $cores,
        ]);
    }

    public function create(Modelo $modelo)
    {
        return view('cores-modelos.create', compact('modelo'));
    }

    public function store(
        SalvarCorModeloRequest $request,
        Modelo $modelo
    ) {
        $dados = $request->validated();

        $dados['modelo_id'] = $modelo->id;

        CorModelo::create($dados);

        return redirect()
            ->route('modelos.cores.index', $modelo)
            ->with('success', 'Cor criada com sucesso.');
    }

    public function edit(
        Modelo $modelo,
        CorModelo $core
    ) {
        return view('cores-modelos.edit', [
            'modelo' => $modelo,
            'cor' => $core,
        ]);
    }

    public function update(
        AtualizarCorModeloRequest $request,
        Modelo $modelo,
        CorModelo $core
    ) {
        $core->update($request->validated());

        return redirect()
            ->route('modelos.cores.index', $modelo)
            ->with('success', 'Cor atualizada com sucesso.');
    }

    public function destroy(
        Modelo $modelo,
        CorModelo $core
    ) {
        $core->delete();

        return redirect()
            ->route('modelos.cores.index', $modelo)
            ->with('success', 'Cor removida com sucesso.');
    }
}