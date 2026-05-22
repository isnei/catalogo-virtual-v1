@csrf

<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>

            <x-input-label
                for="referencia"
                value="Referência"
            />

            <x-text-input
                id="referencia"
                name="referencia"
                type="text"
                class="mt-1 block w-full"
                :value="old('referencia', $modelo->referencia ?? '')"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('referencia')"
                class="mt-2"
            />

        </div>

        <div>

            <x-input-label
                for="reduzido"
                value="Código Reduzido"
            />

            <x-text-input
                id="reduzido"
                name="reduzido"
                type="text"
                class="mt-1 block w-full"
                :value="old('reduzido', $modelo->reduzido ?? '')"
                required
            />

            <x-input-error
                :messages="$errors->get('reduzido')"
                class="mt-2"
            />

        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>

            <x-input-label
                for="preco_base"
                value="Preço Base"
            />

            <x-text-input
                id="preco_base"
                name="preco_base"
                type="number"
                step="0.01"
                min="0"
                class="mt-1 block w-full"
                :value="old('preco_base', $modelo->preco_base ?? 0)"
                required
            />

            <x-input-error
                :messages="$errors->get('preco_base')"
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
                    @selected(old('ativo', $modelo->ativo ?? 1) == 1)
                >
                    Ativo
                </option>

                <option
                    value="0"
                    @selected(old('ativo', $modelo->ativo ?? 1) == 0)
                >
                    Inativo
                </option>

            </select>

            <x-input-error
                :messages="$errors->get('ativo')"
                class="mt-2"
            />

        </div>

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
        >{{ old('observacoes', $modelo->observacoes ?? '') }}</textarea>

        <x-input-error
            :messages="$errors->get('observacoes')"
            class="mt-2"
        />

    </div>

    <div>

        <x-input-label
            value="Construções Vinculadas"
        />

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">

            @foreach($construcoes as $construcao)

                <label class="flex items-center gap-3">

                    <input
                        type="checkbox"
                        name="construcoes[]"
                        value="{{ $construcao->id }}"

                        @checked(
                            in_array(
                                $construcao->id,
                                old(
                                    'construcoes',
                                    isset($modelo)
                                        ? $modelo->construcoes
                                            ->pluck('id')
                                            ->toArray()
                                        : []
                                )
                            )
                        )

                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    >

                    <span class="text-sm text-gray-700">
                        {{ $construcao->codigo }}
                    </span>

                </label>

            @endforeach

        </div>

        <x-input-error
            :messages="$errors->get('construcoes')"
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