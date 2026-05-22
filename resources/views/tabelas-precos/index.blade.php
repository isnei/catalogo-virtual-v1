<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tabelas de Preço
            </h2>

            <a
                href="{{ route('tabelas-precos.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
            >
                Nova Tabela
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
                                Situação
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                Ações
                            </th>

                        </tr>

                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">

                        @forelse($tabelas as $tabela)

                            <tr>

                                <td class="px-6 py-4">

                                    <div class="font-medium text-gray-900">
                                        {{ $tabela->nome }}
                                    </div>

                                    @if($tabela->observacoes)

                                        <div class="text-sm text-gray-500 mt-1">
                                            {{ $tabela->observacoes }}
                                        </div>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    @if($tabela->ativa)

                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Ativa
                                        </span>

                                    @else

                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Inativa
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4 text-right">

                                    <div class="flex justify-end gap-3">

                                        <a
                                            href="{{ route('tabelas-precos.edit', $tabela) }}"
                                            class="text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <a
                                            href="{{ route('tabelas-precos.prazos.index', $tabela) }}"
                                            class="text-green-600 hover:text-green-900"
                                        >
                                            Prazos
                                        </a>

                                        <form
                                            action="{{ route('tabelas-precos.destroy', $tabela) }}"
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

                                <td
                                    colspan="3"
                                    class="px-6 py-4 text-center text-gray-500"
                                >
                                    Nenhuma tabela encontrada.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $tabelas->links() }}
            </div>

        </div>

    </div>

</x-app-layout>