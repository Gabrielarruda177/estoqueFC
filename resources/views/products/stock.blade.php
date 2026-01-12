<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Movimentar Estoque: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-6 text-center">
                        <p class="text-sm text-gray-500">Estoque Atual</p>
                        <p class="text-4xl font-bold">{{ $product->current_stock }} {{ $product->unit }}</p>
                    </div>
                    
                    <form action="{{ route('products.stock.update', $product->id) }}" method="POST">
                        @csrf 

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="entrada" class="peer sr-only" required>
                                <div class="p-4 text-center rounded-lg border-2 border-gray-200 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 hover:bg-gray-50 transition">
                                    <div class="font-bold text-lg">⬇️ ENTRADA</div>
                                    <div class="text-sm">Compra / Reposição</div>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="saida" class="peer sr-only" required>
                                <div class="p-4 text-center rounded-lg border-2 border-gray-200 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 hover:bg-gray-50 transition">
                                    <div class="font-bold text-lg">⬆️ SAÍDA</div>
                                    <div class="text-sm">Venda / Perda</div>
                                </div>
                            </label>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Quantidade</label>
                            <input type="number" name="quantity" min="1" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1 text-lg" required>
                            @error('quantity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Motivo / Observação</label>
                            <input type="text" name="reason" placeholder="Ex: Venda Balcão, Validade..." class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1">
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">Cancelar</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-2 px-6 rounded shadow-lg">
                                Confirmar Movimentação
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>