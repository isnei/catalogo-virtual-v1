@csrf

<div class="space-y-6">

    <div>

        <x-input-label for="nome" value="Nome" />

        <x-text-input
            id="nome"
            name="nome"
            type="text"
            class="mt-1 block w-full"
            :value="old('nome', $prazo->nome ?? '')"
            required
            autofocus
        />

        <x-input-error :messages="$errors->get('nome')" class="mt-2" />

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>

            <x-input-label for="dias" value="Dias" />

            <x-text-input
                id="dias"
                name="dias"
                type="number"
                min="0"
                class="mt-1 block w-full"
                :value="old('dias', $prazo->dias ?? 0)"
                required
            />

            <x-input-error :messages="$errors->get('dias')" class="mt-2" />

        </div>

        <div>

            <x-input-label for="ordem" value="Ordem" />

            <x-text-input
                id="ordem"
                name="ordem"
                type="number"
                min="0"
                class="mt-1 block w-full"
                :value="old('ordem', $prazo->ordem ?? 0)"
                required
            />

            <x-input-error :messages="$errors->get('ordem')" class="mt-2" />

        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div>

            <x-input-label for="markup" value="Markup" />

            <x-text-input
                id="markup"
                name="markup"
                type="number"
                step="0.0001"
                min="0"
                class="mt-1 block w-full"
                :value="old('markup', $prazo->markup ?? 1)"
                required
            />

            <x-input-error :messages="$errors->get('markup')" class="mt-2" />

        </div>

        <div>

            <x-input-label
                for="acrescimo_percentual"
                value="Acréscimo (%)"
            />

            <x-text-input
                id="acrescimo_percentual"
                name="acrescimo_percentual"
                type="number"
                step="0.0001"
                min="0"
                class="mt-1 block w-full"
                :value="old('acrescimo_percentual', $prazo->acrescimo_percentual ?? 0)"
                required
            />

            <x-input-error
                :messages="$errors->get('acrescimo_percentual')"
                class="mt-2"
            />

        </div>

        <div>

            <x-input-label
                for="acrescimo_valor"
                value="Acréscimo (R$)"
            />

            <x-text-input
                id="acrescimo_valor"
                name="acrescimo_valor"
                type="number"
                step="0.01"
                min="0"
                class="mt-1 block w-full"
                :value="old('acrescimo_valor', $prazo->acrescimo_valor ?? 0)"
                required
            />

            <x-input-error
                :messages="$errors->get('acrescimo_valor')"
                class="mt-2"
            />

        </div>

    </div>

    <div>

        <x-input-label for="ativo" value="Situação" />

        <select
            name="ativo"
            id="ativo"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >
            <option value="1" @selected(old('ativo', $prazo->ativo ?? 1) == 1)>
                Ativo
            </option>

            <option value="0" @selected(old('ativo', $prazo->ativo ?? 1) == 0)>
                Inativo
            </option>
        </select>

        <x-input-error :messages="$errors->get('ativo')" class="mt-2" />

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