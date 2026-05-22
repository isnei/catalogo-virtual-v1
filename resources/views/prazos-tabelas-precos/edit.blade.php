<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Editar Prazo
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Tabela: {{ $tabela->nome }}
                </p>

            </div>

            <a
                href="{{ route('tabelas-precos.prazos.index', $tabela) }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
            >
                ← Voltar para Prazos
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('tabelas-precos.prazos.update', [$tabela, $prazo]) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    @include('prazos-tabelas-precos._form')

                </form>

            </div>

        </div>

    </div>

</x-app-layout>