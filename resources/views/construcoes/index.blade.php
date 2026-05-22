@php
    use Illuminate\Support\Str;
@endphp

<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Construções
            </h2>

            <a
                href="{{ route('construcoes.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm"
            >
                Nova Construção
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

                @forelse($construcoes as $construcao)

                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                        <div class="aspect-square bg-gray-100 overflow-hidden">

                            @if($construcao->imagem)

                                <img
                                    src="{{ asset($construcao->imagem) }}"
                                    alt=""
                                    class="w-full h-full object-cover"
                                >

                            @else

                                <div class="w-full h-full flex items-center justify-center">

                                    <span class="text-gray-400 text-sm">
                                        Sem imagem
                                    </span>

                                </div>

                            @endif

                        </div>

                        <div class="p-4">

                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <h3 class="font-semibold text-lg text-gray-900">
                                        {{ $construcao->codigo }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ Str::limit($construcao->descricao, 80) }}
                                    </p>

                                </div>

                                @if($construcao->ativo)

                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Ativa
                                    </span>

                                @else

                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                        Inativa
                                    </span>

                                @endif

                            </div>

                            <div class="mt-4">

                                <div class="text-sm text-gray-500">
                                    Preço da Construção
                                </div>

                                <div class="text-2xl font-bold text-gray-900 mt-1">
                                    R$ {{ number_format($construcao->preco, 2, ',', '.') }}
                                </div>

                            </div>

                            @if($construcao->observacoes)

                                <div class="mt-4 text-sm text-gray-600 line-clamp-3">
                                    {{ $construcao->observacoes }}
                                </div>

                            @endif

                            <div class="mt-6 flex items-center justify-end gap-4">

                                <a
                                    href="{{ route('construcoes.edit', $construcao) }}"
                                    class="text-indigo-600 hover:text-indigo-900 text-sm"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('construcoes.destroy', $construcao) }}"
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
                        Nenhuma construção encontrada.
                    </div>

                @endforelse

            </div>

            <div class="mt-6">
                {{ $construcoes->links() }}
            </div>

        </div>

    </div>

</x-app-layout>