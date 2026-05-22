<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarModeloRequest;
use App\Http\Requests\SalvarModeloRequest;
use App\Models\Modelo;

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
        return view('modelos.create');
    }

    public function store(SalvarModeloRequest $request)
    {
        Modelo::create($request->validated());

        return redirect()
            ->route('modelos.index')
            ->with('success', 'Modelo criado com sucesso.');
    }

    public function edit(Modelo $modelo)
    {
        return view('modelos.edit', compact('modelo'));
    }

    public function update(
        AtualizarModeloRequest $request,
        Modelo $modelo
    ) {
        $modelo->update($request->validated());

        return redirect()
            ->route('modelos.index')
            ->with('success', 'Modelo atualizado com sucesso.');
    }

    public function destroy(Modelo $modelo)
    {
        $modelo->delete();

        return redirect()
            ->route('modelos.index')
            ->with('success', 'Modelo removido com sucesso.');
    }
}