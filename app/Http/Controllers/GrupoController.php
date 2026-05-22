<?php

namespace App\Http\Controllers;

use App\Http\Requests\AtualizarGrupoRequest;
use App\Http\Requests\SalvarGrupoRequest;
use App\Models\Grupo;

class GrupoController extends Controller
{
    public function index()
    {
        $grupos = Grupo::query()
            ->latest()
            ->paginate(10);

        return view('grupos.index', compact('grupos'));
    }

    public function create()
    {
        return view('grupos.create');
    }

    public function store(SalvarGrupoRequest $request)
    {
        Grupo::create($request->validated());

        return redirect()
            ->route('grupos.index')
            ->with('success', 'Grupo criado com sucesso.');
    }

    public function edit(Grupo $grupo)
    {
        return view('grupos.edit', compact('grupo'));
    }

    public function update(
        AtualizarGrupoRequest $request,
        Grupo $grupo
    ) {
        $grupo->update($request->validated());

        return redirect()
            ->route('grupos.index')
            ->with('success', 'Grupo atualizado com sucesso.');
    }

    public function destroy(Grupo $grupo)
    {
        $grupo->delete();

        return redirect()
            ->route('grupos.index')
            ->with('success', 'Grupo removido com sucesso.');
    }
}