<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    Modelo {{ $modelo->referencia }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Ref. reduzida: {{ $modelo->reduzido }}
                </p>

            </div>

            <a
                href="{{ route('modelos.index') }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
            >
                ← Voltar para Modelos
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- DADOS PRINCIPAIS --}}

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>

                        <div class="text-sm text-gray-500">
                            Referência
                        </div>

                        <div class="font-semibold text-lg text-gray-900 mt-1">
                            {{ $modelo->referencia }}
                        </div>

                    </div>

                    <div>

                        <div class="text-sm text-gray-500">
                            Reduzido
                        </div>

                        <div class="font-semibold text-lg text-gray-900 mt-1">
                            {{ $modelo->reduzido }}
                        </div>

                    </div>

                    <div>

                        <div class="text-sm text-gray-500">
                            Preço Base
                        </div>

                        <div class="font-semibold text-2xl text-gray-900 mt-1">
                            R$ {{ number_format($modelo->preco_base, 2, ',', '.') }}
                        </div>

                    </div>

                </div>

            </div>

            {{-- CORES --}}

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="font-semibold text-lg text-gray-900 mb-6">
                    Cores
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    @foreach($modelo->cores as $cor)

                        <div class="border rounded-lg overflow-hidden">

                            @if($cor->imagens->count())

                                <img
                                    src="{{ asset($cor->imagens->first()->caminho_imagem) }}"
                                    class="w-full aspect-square object-cover"
                                    alt=""
                                >

                            @endif

                            <div class="p-4">

                                <div class="font-semibold text-gray-900">
                                    {{ $cor->nome }}
                                </div>

                                <div class="text-sm text-gray-500 mt-1">
                                    {{ $cor->codigo_cor }}
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- CONSTRUÇÕES --}}

            <div class="space-y-6">

                @foreach($modelo->construcoes as $construcao)

                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                        <div class="p-6 border-b">

                            <div class="flex items-start justify-between">

                                <div>

                                    <h3 class="font-semibold text-xl text-gray-900">
                                        {{ $construcao->codigo }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $construcao->descricao }}
                                    </p>

                                </div>

                                <div class="text-right">

                                    <div class="text-sm text-gray-500">
                                        Acréscimo da Construção
                                    </div>

                                    <div class="text-2xl font-bold text-gray-900 mt-1">
                                        R$ {{ number_format($construcao->preco, 2, ',', '.') }}
                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- TABELA DE PREÇOS --}}

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <tbody class="bg-white divide-y divide-gray-200">

                                    <div class="space-y-8">

                                        @foreach($tabelasPrecos as $tabelaPreco)

                                            <div class="border rounded-lg overflow-hidden">

                                                <div class="bg-gray-50 px-6 py-4 border-b">

                                                    <div class="flex items-center justify-between">

                                                        <div>

                                                            <h4 class="font-semibold text-lg text-gray-900">
                                                                {{ $tabelaPreco->nome }}
                                                            </h4>

                                                            @if($tabelaPreco->observacoes)

                                                                <p class="text-sm text-gray-500 mt-1">
                                                                    {{ $tabelaPreco->observacoes }}
                                                                </p>

                                                            @endif

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="overflow-x-auto">

                                                    <table class="min-w-full divide-y divide-gray-200">

                                                        <thead class="bg-white">

                                                            <tr>

                                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                                    Prazo
                                                                </th>

                                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                                    Markup
                                                                </th>

                                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                                    Preço Final
                                                                </th>

                                                            </tr>

                                                        </thead>

                                                        <tbody class="bg-white divide-y divide-gray-200">

                                                            @foreach($tabelaPreco->prazos as $prazo)

                                                                <tr>

                                                                    <td class="px-6 py-4 whitespace-nowrap">

                                                                        <div class="font-medium text-gray-900">
                                                                            {{ $prazo->nome }}
                                                                        </div>

                                                                        <div class="text-sm text-gray-500">
                                                                            {{ $prazo->dias }} dias
                                                                        </div>

                                                                    </td>

                                                                    <td class="px-6 py-4 whitespace-nowrap">

                                                                        {{ number_format($prazo->markup, 2, ',', '.') }}

                                                                    </td>

                                                                    <td class="px-6 py-4 whitespace-nowrap">

                                                                        <div class="text-2xl font-bold text-indigo-600">

                                                                            R$

                                                                            {{
                                                                                number_format(
                                                                                    $precos[
                                                                                        $construcao->id
                                                                                    ][
                                                                                        $tabelaPreco->id
                                                                                    ][
                                                                                        $prazo->id
                                                                                    ]['valor_final'],
                                                                                    2,
                                                                                    ',',
                                                                                    '.'
                                                                                )
                                                                            }}

                                                                        </div>

                                                                    </td>

                                                                </tr>

                                                            @endforeach

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                </tbody>

                            </table>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</x-app-layout>