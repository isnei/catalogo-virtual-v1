@csrf

<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>

            <x-input-label
                for="codigo"
                value="Código"
            />

            <x-text-input
                id="codigo"
                name="codigo"
                type="text"
                class="mt-1 block w-full"
                :value="old('codigo', $construcao->codigo ?? '')"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('codigo')"
                class="mt-2"
            />

        </div>

        <div>

            <x-input-label
                for="preco"
                value="Preço"
            />

            <x-text-input
                id="preco"
                name="preco"
                type="number"
                step="0.01"
                min="0"
                class="mt-1 block w-full"
                :value="old('preco', $construcao->preco ?? 0)"
                required
            />

            <x-input-error
                :messages="$errors->get('preco')"
                class="mt-2"
            />

        </div>

    </div>

    <div>

        <x-input-label
            for="descricao"
            value="Descrição"
        />

        <textarea
            name="descricao"
            id="descricao"
            rows="4"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required
        >{{ old('descricao', $construcao->descricao ?? '') }}</textarea>

        <x-input-error
            :messages="$errors->get('descricao')"
            class="mt-2"
        />

    </div>

    <div>

        <x-input-label
            for="imagem"
            value="Imagem"
        />

        <x-text-input
            id="imagem"
            name="imagem"
            type="text"
            class="mt-1 block w-full"
            placeholder="uploads/construcoes/pvc.jpg"
            :value="old('imagem', $construcao->imagem ?? '')"
        />

        <x-input-error
            :messages="$errors->get('imagem')"
            class="mt-2"
        />

    </div>

    <div>

        <x-input-label
            for="grade_id"
            value="Grade"
        />

        <select
            name="grade_id"
            id="grade_id"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >

            <option value="">
                Selecione
            </option>

            @foreach($grades as $grade)

                <option
                    value="{{ $grade->id }}"
                    @selected(
                        old(
                            'grade_id',
                            $construcao->grade_id ?? ''
                        ) == $grade->id
                    )
                >
                    {{ $grade->nome }}
                </option>

            @endforeach

        </select>

        <x-input-error
            :messages="$errors->get('grade_id')"
            class="mt-2"
        />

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
        >{{ old('observacoes', $construcao->observacoes ?? '') }}</textarea>

        <x-input-error
            :messages="$errors->get('observacoes')"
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
                @selected(old('ativo', $construcao->ativo ?? 1) == 1)
            >
                Ativa
            </option>

            <option
                value="0"
                @selected(old('ativo', $construcao->ativo ?? 1) == 0)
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