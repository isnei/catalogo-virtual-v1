<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Construção
            </h2>

            <a
                href="{{ route('construcoes.index') }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
            >
                ← Voltar para Construções
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('construcoes.update', $construcao) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    @include('construcoes._form')

                </form>

            </div>

        </div>

    </div>

</x-app-layout>