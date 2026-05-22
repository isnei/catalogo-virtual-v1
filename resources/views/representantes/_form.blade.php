@csrf

<div class="space-y-6">

    <div>

        <x-input-label
            for="razao_social"
            value="Razão Social"
        />

        <x-text-input
            id="razao_social"
            name="razao_social"
            type="text"
            class="mt-1 block w-full"
            :value="old('razao_social', $representante->razao_social ?? '')"
            required
            autofocus
        />

        <x-input-error
            :messages="$errors->get('razao_social')"
            class="mt-2"
        />

    </div>

    <div>

        <x-input-label
            for="tabelas_precos"
            value="Tabelas de Preço"
        />

        <select
            name="tabelas_precos[]"
            id="tabelas_precos"
            multiple
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm min-h-[180px]"
        >

            @foreach($tabelas as $tabela)

                <option
                    value="{{ $tabela->id }}"

                    @selected(
                        in_array(
                            $tabela->id,
                            old(
                                'tabelas_precos',
                                isset($representante)
                                    ? $representante->tabelasPrecos
                                        ->pluck('id')
                                        ->toArray()
                                    : []
                            )
                        )
                    )
                >
                    {{ $tabela->nome }}
                </option>

            @endforeach

        </select>

        <p class="text-sm text-gray-500 mt-2">
            Segure CTRL para selecionar múltiplas tabelas.
        </p>

        <x-input-error
            :messages="$errors->get('tabelas_precos')"
            class="mt-2"
        />

    </div>

    <div>

        <x-input-label
            for="ativo"
            value="Situação"
        />

        <select
            name="ativo"
            id="ativo"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >

            <option
                value="1"
                @selected(old('ativo', $representante->ativo ?? 1) == 1)
            >
                Ativo
            </option>

            <option
                value="0"
                @selected(old('ativo', $representante->ativo ?? 1) == 0)
            >
                Inativo
            </option>

        </select>

        <x-input-error
            :messages="$errors->get('ativo')"
            class="mt-2"
        />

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