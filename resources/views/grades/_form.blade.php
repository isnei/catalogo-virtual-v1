@csrf

<div class="space-y-6">

    <div>

        <x-input-label
            for="nome"
            value="Nome da Grade"
        />

        <x-text-input
            id="nome"
            name="nome"
            type="text"
            class="mt-1 block w-full"
            :value="old('nome', $grade->nome ?? '')"
            required
            autofocus
        />

        <x-input-error
            :messages="$errors->get('nome')"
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
                @selected(old('ativo', $grade->ativo ?? 1) == 1)
            >
                Ativa
            </option>

            <option
                value="0"
                @selected(old('ativo', $grade->ativo ?? 1) == 0)
            >
                Inativa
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