@csrf

<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>

            <x-input-label
                for="numero"
                value="Número"
            />

            <x-text-input
                id="numero"
                name="numero"
                type="text"
                class="mt-1 block w-full"
                :value="old('numero', $item->numero ?? '')"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('numero')"
                class="mt-2"
            />

        </div>

        <div>

            <x-input-label
                for="ordem"
                value="Ordem"
            />

            <x-text-input
                id="ordem"
                name="ordem"
                type="number"
                min="0"
                class="mt-1 block w-full"
                :value="old('ordem', $item->ordem ?? 0)"
                required
            />

            <x-input-error
                :messages="$errors->get('ordem')"
                class="mt-2"
            />

        </div>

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