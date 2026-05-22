<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Nova Imagem
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $modelo->referencia }} • {{ $cor->nome }}
                </p>

            </div>

            <a
                href="{{ route('modelos.cores.imagens.index', [$modelo, $cor]) }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
            >
                ← Voltar para Imagens
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('modelos.cores.imagens.store', [$modelo, $cor]) }}"
                    method="POST"
                >
                    @include('imagens-cores-modelos._form')
                </form>

            </div>

        </div>

    </div>

</x-app-layout>