@csrf

<div class="space-y-6">

    <div>

        <x-input-label for="nome" value="Nome" />

        <x-text-input
            id="nome"
            name="nome"
            type="text"
            class="mt-1 block w-full"
            :value="old('nome', $tabela->nome ?? '')"
            required
        />

        <x-input-error :messages="$errors->get('nome')" class="mt-2" />

    </div>

    <div>

        <x-input-label
            for="observacoes"
            value="Observações"
        />

        <textarea
            name="observacoes"
            id="observacoes"
            rows="4"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >{{ old('observacoes', $tabela->observacoes ?? '') }}</textarea>

    </div>

    <div>

        <x-input-label for="ativa" value="Situação" />

        <select
            name="ativa"
            id="ativa"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >
            <option value="1" @selected(old('ativa', $tabela->ativa ?? 1) == 1)>
                Ativa
            </option>

            <option value="0" @selected(old('ativa', $tabela->ativa ?? 1) == 0)>
                Inativa
            </option>
        </select>

    </div>

    <div class="flex justify-end">

        <button
            type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg"
        >
            Salvar
        </button>

    </div>

</div>