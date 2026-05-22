<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Imagens da Cor
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $modelo->referencia }} • {{ $cor->nome }}
                </p>

            </div>

            <div class="flex items-center gap-4">

                <a
                    href="{{ route('modelos.cores.index', $modelo) }}"
                    class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
                >
                    ← Voltar para Cores
                </a>

                <a
                    href="{{ route('modelos.cores.imagens.create', [$modelo, $cor]) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
                >
                    Nova Imagem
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                @forelse($imagens as $imagem)

                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                        <div class="aspect-square bg-gray-100 overflow-hidden">

                            <img
                                src="{{ asset($imagem->caminho_imagem) }}"
                                alt=""
                                class="w-full h-full object-cover"
                            >

                        </div>

                        <div class="p-4">

                            <div class="text-sm text-gray-600 break-all">
                                {{ $imagem->caminho_imagem }}
                            </div>

                            <div class="mt-4 flex items-center justify-between">

                                <div class="text-sm text-gray-500">
                                    Ordem: {{ $imagem->ordem }}
                                </div>

                                @if($imagem->ativo)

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
                                    href="{{ route('modelos.cores.imagens.edit', [$modelo, $cor, $imagem]) }}"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('modelos.cores.imagens.destroy', [$modelo, $cor, $imagem]) }}"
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
                        Nenhuma imagem encontrada.
                    </div>

                @endforelse

            </div>

            <div class="mt-6">
                {{ $imagens->links() }}
            </div>

        </div>

    </div>

</x-app-layout>