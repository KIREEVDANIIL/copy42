<x-layout title="{{ $product->name }}">
    <x-section title="{{ $product->name }}">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Изображение товара -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-96 object-cover rounded-lg">
                    @else
                        <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>
                
                <!-- Информация о товаре -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="mb-4">
                        <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                            {{ $product->category }}
                        </span>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                    <p class="text-xl text-gray-600 mb-2">{{ $product->brand }}</p>
                    
                    <div class="flex items-center mb-6">
                        <span class="text-3xl font-bold text-blue-600">{{ $product->formatted_price }}</span>
                        <span class="ml-4 text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? '✓ В наличии' : '✗ Нет в наличии' }}
                        </span>
                    </div>
                    
                    <p class="text-gray-700 mb-6 leading-relaxed">{{ $product->description }}</p>
                    
                    @if($product->stock > 0)
                        <form method="POST" action="{{ route('cart.add', $product) }}" class="mb-4">
                            @csrf
                            <button type="submit" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg font-medium transition-colors shadow-sm flex items-center justify-center text-lg">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Добавить в корзину
                            </button>
                        </form>
                    @else
                        <button disabled
                                class="w-full bg-gray-400 text-white py-3 px-6 rounded-lg font-medium cursor-not-allowed text-lg">
                            Товар отсутствует
                        </button>
                    @endif
                    
                    <a href="{{ route('catalog') }}" 
                       class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 px-6 rounded-lg font-medium transition-colors text-center block">
                        ← Назад к каталогу
                    </a>
                </div>
            </div>
            
            <!-- Характеристики -->
            @if(!empty($product->specifications))
                <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Характеристики</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($product->specifications as $key => $value)
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">{{ $key }}</span>
                                <span class="text-gray-800">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </x-section>
</x-layout>