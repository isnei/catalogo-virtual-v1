<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Editar Item da Grade
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $grade->nome }}
                </p>

            </div>

            <a
                href="{{ route('grades.itens.index', $grade) }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
            >
                ← Voltar para Itens
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('grades.itens.update', [$grade, $item]) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    @include('grades-itens._form')

                </form>

            </div>

        </div>

    </div>

</x-app-layout>