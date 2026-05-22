<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Itens da Grade
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $grade->nome }}
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('grades.index') }}"
                    class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
                >
                    ← Voltar para Grades
                </a>

                <a
                    href="{{ route('grades.itens.create', $grade) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
                >
                    Novo Item
                </a>

            </div>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-4 bg-green-100 text-green-800 p-4 rounded-lg">
                    {{ session('success') }}
                </div>

            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">

                @if($itens->count())

                    <div class="flex flex-wrap gap-4">

                        @foreach($itens as $item)

                            <div class="border border-gray-200 rounded-lg px-4 py-3 flex items-center gap-4">

                                <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-lg">
                                    {{ $item->numero }}
                                </div>

                                <div>

                                    <div class="text-sm text-gray-500">
                                        Ordem
                                    </div>

                                    <div class="font-semibold text-gray-900">
                                        {{ $item->ordem }}
                                    </div>

                                </div>

                                <div class="flex items-center gap-3 ml-4">

                                    <a
                                        href="{{ route('grades.itens.edit', [$grade, $item]) }}"
                                        class="text-indigo-600 hover:text-indigo-900 text-sm"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('grades.itens.destroy', [$grade, $item]) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-red-600 hover:text-red-900 text-sm"
                                        >
                                            Excluir
                                        </button>

                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="text-center text-gray-500 py-8">
                        Nenhum item cadastrado nesta grade.
                    </div>

                @endif

            </div>

            <div class="mt-6">
                {{ $itens->links() }}
            </div>

        </div>

    </div>

</x-app-layout>