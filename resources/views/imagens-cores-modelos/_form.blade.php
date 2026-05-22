@csrf

<div class="space-y-6">

    <div>

        <x-input-label
            for="caminho_imagem"
            value="Caminho da Imagem"
        />

        <x-text-input
            id="caminho_imagem"
            name="caminho_imagem"
            type="text"
            class="mt-1 block w-full"
            :value="old('caminho_imagem', $imagem->caminho_imagem ?? '')"
            placeholder="uploads/modelos/1175823/preto/frente.jpg"
            required
            autofocus
        />

        <x-input-error
            :messages="$errors->get('caminho_imagem')"
            class="mt-2"
        />

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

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
                :value="old('ordem', $imagem->ordem ?? 0)"
                required
            />

            <x-input-error
                :messages="$errors->get('ordem')"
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
                    @selected(old('ativo', $imagem->ativo ?? 1) == 1)
                >
                    Ativa
                </option>

                <option
                    value="0"
                    @selected(old('ativo', $imagem->ativo ?? 1) == 0)
                >
                    Inativa
                </option>

            </select>

            <x-input-error
                :messages="$errors->get('ativo')"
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