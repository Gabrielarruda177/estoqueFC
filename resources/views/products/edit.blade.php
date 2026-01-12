<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar Produto: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf 
                        @method('PUT') 

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nome</label>
                                <input type="text" name="name" value="{{ $product->name }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1" required>
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Categoria</label>
                                <select name="category_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Descrição / Observações</label>
                                <textarea name="description" rows="3" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1" placeholder="Ex: Detalhes do fornecedor, local de armazenamento, etc.">{{ old('description', $product->description ?? '') }}</textarea>
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Preço Custo</label>
                                <input type="number" step="0.01" name="cost_price" value="{{ $product->cost_price }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1" required>
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Preço Venda</label>
                                <input type="number" step="0.01" name="sale_price" value="{{ $product->sale_price }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1" required>
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Estoque Atual</label>
                                <input type="number" name="current_stock" value="{{ $product->current_stock }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1" required>
                            </div>

                            <div class="bg-yellow-50 dark:bg-yellow-900 p-2 rounded">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Estoque Mínimo</label>
                                <input type="number" name="min_stock" value="{{ $product->min_stock }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 rounded-md shadow-sm block w-full mt-1" required>
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Unidade</label>
                                <select name="unit" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full mt-1">
                                    <option value="un" {{ $product->unit == 'un' ? 'selected' : '' }}>Unidade (un)</option>
                                    <option value="kg" {{ $product->unit == 'kg' ? 'selected' : '' }}>Quilo (kg)</option>
                                    <option value="lt" {{ $product->unit == 'lt' ? 'selected' : '' }}>Litro (l)</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-6 rounded shadow-lg transition duration-150 ease-in-out">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>

                    <hr class="my-8 border-gray-300 dark:border-gray-600">

                    <div class="flex justify-between items-center bg-red-50 dark:bg-red-900/20 p-4 rounded-lg border border-red-200 dark:border-red-800">
                        <div class="text-sm text-red-600 dark:text-red-400">
                            <strong>Zona de Perigo:</strong> Essa ação não pode ser desfeita.
                        </div>
                        
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja apagar este produto permanentemente?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-700 font-bold py-2 px-4 rounded transition duration-150 ease-in-out">
                                Excluir Produto
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>