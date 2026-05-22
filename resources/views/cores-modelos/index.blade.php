<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Cores do Modelo
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $modelo->referencia }}
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('modelos.index') }}"
                    class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
                >
                    ← Voltar para Modelos
                </a>

                <a
                    href="{{ route('modelos.cores.create', $modelo) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
                >
                    Nova Cor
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($cores as $cor)

                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                        <div class="aspect-square bg-gray-100 flex items-center justify-center relative">

                            @if($cor->codigo_cor)

                                <div
                                    class="w-24 h-24 rounded-full border border-gray-300"
                                    style="background-color: {{ $cor->codigo_cor }}"
                                ></div>

                            @else

                                <span class="text-gray-400 text-sm">
                                    Sem cor definida
                                </span>

                            @endif

                        </div>

                        <div class="p-4">

                            <div class="flex items-start justify-between">

                                <div>

                                    <h3 class="font-semibold text-lg text-gray-900">
                                        {{ $cor->nome }}
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        {{ $cor->codigo_cor }}
                                    </p>

                                </div>

                                @if($cor->ativo)

                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Ativo
                                    </span>

                                @else

                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        Inativo
                                    </span>

                                @endif

                            </div>

                            @if($cor->observacoes)

                                <div class="mt-4 text-sm text-gray-600 line-clamp-3">
                                    {{ $cor->observacoes }}
                                </div>

                            @endif

                            <div class="mt-6 flex items-center justify-end gap-4">

                                <a
                                    href="{{ route('modelos.cores.edit', [$modelo, $cor]) }}"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm"
                                >
                                    Editar
                                </a>

                                <a
                                    href="{{ route('modelos.cores.imagens.index', [$modelo, $cor]) }}"
                                    class="text-green-600 hover:text-green-900 text-sm"
                                >
                                    Imagens
                                </a>

                                <form
                                    action="{{ route('modelos.cores.destroy', [$modelo, $cor]) }}"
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

                    </div>

                @empty

                    <div class="col-span-full bg-white shadow-sm rounded-lg p-8 text-center text-gray-500">
                        Nenhuma cor encontrada.
                    </div>

                @endforelse

            </div>

            <div class="mt-6">
                {{ $cores->links() }}
            </div>

        </div>

    </div>

</x-app-layout>