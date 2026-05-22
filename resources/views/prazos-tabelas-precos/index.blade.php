<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Prazos da Tabela
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $tabela->nome }}
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('tabelas-precos.index') }}"
                    class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
                >
                    ← Voltar para Tabelas
                </a>

                <a
                    href="{{ route('tabelas-precos.prazos.create', $tabela) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
                >
                    Novo Prazo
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

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Nome
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Dias
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Markup
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Acr. %
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Acr. R$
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

                        @forelse($prazos as $prazo)

                            <tr>

                                <td class="px-6 py-4">
                                    {{ $prazo->nome }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $prazo->dias }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ number_format($prazo->markup, 4, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ number_format($prazo->acrescimo_percentual, 4, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    R$ {{ number_format($prazo->acrescimo_valor, 2, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($prazo->ativo)

                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Ativo
                                        </span>

                                    @else

                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Inativo
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4 text-right">

                                    <div class="flex justify-end gap-3">

                                        <a
                                            href="{{ route('tabelas-precos.prazos.edit', [$tabela, $prazo]) }}"
                                            class="text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('tabelas-precos.prazos.destroy', [$tabela, $prazo]) }}"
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
                                    colspan="7"
                                    class="px-6 py-4 text-center text-gray-500"
                                >
                                    Nenhum prazo encontrado.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">
                {{ $prazos->links() }}
            </div>

        </div>

    </div>

</x-app-layout>