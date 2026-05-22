<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Grupos
            </h2>

            <a
                href="{{ route('grupos.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
            >
                Novo Grupo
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

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Nome
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Ativo
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                Ações
                            </th>

                        </tr>

                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">

                        @forelse($grupos as $grupo)

                            <tr>

                                <td class="px-6 py-4">
                                    {{ $grupo->nome }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $grupo->ativo ? 'Sim' : 'Não' }}
                                </td>

                                <td class="px-6 py-4 text-right">

                                    <div class="flex justify-end gap-2">

                                        <a
                                            href="{{ route('grupos.edit', $grupo) }}"
                                            class="text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('grupos.destroy', $grupo) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                Excluir
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    Nenhum grupo encontrado.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $grupos->links() }}
            </div>

        </div>

    </div>

</x-app-layout>