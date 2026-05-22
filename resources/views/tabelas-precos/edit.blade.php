<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Tabela de Preço
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('tabelas-precos.update', $tabela) }}"
                    method="POST"
                >
                    @method('PUT')

                    @include('tabelas-precos._form')

                </form>

            </div>

        </div>

    </div>

</x-app-layout>