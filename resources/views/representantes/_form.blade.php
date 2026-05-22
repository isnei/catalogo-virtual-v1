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

    <div>

        <x-input-label
            value="Tabelas Permitidas"
        />

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">

            @foreach($tabelas as $tabelaPreco)

                <label class="flex items-center gap-3">

                    <input
                        type="checkbox"
                        name="tabelas_precos[]"
                        value="{{ $tabelaPreco->id }}"

                        @checked(
                            in_array(
                                $tabelaPreco->id,
                                old(
                                    'tabelas_precos',
                                    isset($representante)
                                        ? $representante
                                            ->tabelasPrecos
                                            ->pluck('id')
                                            ->toArray()
                                        : []
                                )
                            )
                        )

                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    >

                    <span class="text-sm text-gray-700">
                        {{ $tabelaPreco->nome }}
                    </span>

                </label>

            @endforeach

        </div>

        <x-input-error
            :messages="$errors->get('tabelas_precos')"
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