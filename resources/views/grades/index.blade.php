<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Grades
            </h2>

            <a
                href="{{ route('grades.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
            >
                Nova Grade
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-4 bg-green-100 text-green-800 p-4 rounded-lg">
                    {{ session('success') }}
                </div>

            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($grades as $grade)

                    <div class="bg-white shadow-sm rounded-lg p-6">

                        <div class="flex items-start justify-between">

                            <div>

                                <h3 class="font-semibold text-lg text-gray-900">
                                    {{ $grade->nome }}
                                </h3>

                            </div>

                            @if($grade->ativo)

                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Ativa
                                </span>

                            @else

                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Inativa
                                </span>

                            @endif

                        </div>

                        <div class="mt-6 flex items-center justify-end gap-4">

                            <a
                                href="{{ route('grades.itens.index', $grade) }}"
                                class="text-green-600 hover:text-green-900 text-sm"
                            >
                                Itens
                            </a>

                            <a
                                href="{{ route('grades.edit', $grade) }}"
                                class="text-indigo-600 hover:text-indigo-900 text-sm"
                            >
                                Editar
                            </a>

                            <form
                                action="{{ route('grades.destroy', $grade) }}"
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

                @empty

                    <div class="col-span-full bg-white shadow-sm rounded-lg p-8 text-center text-gray-500">
                        Nenhuma grade encontrada.
                    </div>

                @endforelse

            </div>

            <div class="mt-6">
                {{ $grades->links() }}
            </div>

        </div>

    </div>

</x-app-layout>