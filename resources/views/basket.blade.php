<x-layout title="Корзина">
    <x-section title="Корзина">
        <div class="container mx-auto px-4 py-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(empty($products))
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-900 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Корзина пуста</h2>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">Добавьте товары из нашего каталога принтеров и оргтехники</p>
                    <a href="{{ route('catalog') }}" 
                       class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-4 rounded-lg font-medium transition-colors inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Перейти в каталог
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Товары в корзине -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                            @foreach($products as $product)
                                <div class="flex items-center p-6 border-b border-gray-100 last:border-b-0 hover:bg-gray-50 transition-colors">
                                    <!-- Изображение товара -->
                                    @if($product->image)
                                        <img src="{{ Storage::url($product->image) }}" 
                                             alt="{{ $product->name }}"
                                             class="w-24 h-24 object-cover rounded-xl border border-gray-200">
                                    @else
                                        <div class="w-24 h-24 bg-gray-100 rounded-xl border border-gray-200 flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Информация о товаре -->
                                    <div class="ml-6 flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $product->name }}</h3>
                                        <p class="text-gray-600 text-sm mb-2">{{ $product->brand }}</p>
                                        <p class="text-xl font-black text-gray-900">{{ $product->formatted_price }}</p>
                                        <p class="text-sm text-gray-500 mt-1">В наличии: {{ $product->stock }} шт.</p>
                                    </div>
                                    
                                    <!-- Управление количеством и удаление -->
                                    <div class="flex items-center space-x-4">
                                        <form method="POST" action="{{ route('cart.update', $product) }}" class="flex items-center">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $product->quantity }}" 
                                                   min="1" max="{{ $product->stock }}"
                                                   class="w-20 px-3 py-2 border border-gray-300 rounded-lg text-center font-medium focus:border-gray-900 focus:ring-1 focus:ring-gray-900">
                                        </form>
                                        
                                        <form method="POST" action="{{ route('cart.remove', $product) }}">
                                            @csrf
                                            <button type="submit" 
                                                    class="w-10 h-10 bg-gray-900 hover:bg-gray-800 text-white rounded-lg flex items-center justify-center transition-colors"
                                                    title="Удалить из корзины">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Очистка корзины -->
                        <div class="mt-6">
                            <form method="POST" action="{{ route('cart.clear') }}">
                                @csrf
                                <button type="submit" 
                                        class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Очистить корзину
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Боковая панель с итогами -->
                    <div>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-4">
                            <h3 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-200">Ваш заказ</h3>
                            
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Товары ({{ count($products) }})</span>
                                    <span class="font-bold text-gray-900">{{ number_format($total, 0, '', ' ') }} ₽</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Доставка</span>
                                    <span class="font-bold text-green-600">Бесплатно</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4 mt-2">
                                    <div class="flex justify-between items-center text-lg">
                                        <span class="font-bold text-gray-900">Общая сумма</span>
                                        <span class="font-black text-gray-900 text-xl">{{ number_format($total, 0, '', ' ') }} ₽</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Кнопка оформления заказа с навигацией -->
                            <a href="{{ route('checkout') }}" 
                               class="w-full bg-gray-900 hover:bg-gray-800 text-white py-4 px-6 rounded-lg font-bold text-lg transition-colors shadow-sm mb-4 inline-flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Оформить заказ
                            </a>
                            
                            <a href="{{ route('catalog') }}" 
                               class="block text-center text-gray-900 hover:text-gray-700 font-medium transition-colors py-2 border border-gray-300 rounded-lg hover:border-gray-400">
                                Продолжить покупки
                            </a>

                            <!-- Преимущества -->
                            <div class="mt-6 space-y-3 text-sm">
                                <div class="flex items-center text-gray-600">
                                    <div class="w-5 h-5 bg-gray-900 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    Бесплатная доставка от 5 000 ₽
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <div class="w-5 h-5 bg-gray-900 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    Гарантия 1 год на всю технику
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <div class="w-5 h-5 bg-gray-900 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    Быстрая обработка заказов
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </x-section>
</x-layout>