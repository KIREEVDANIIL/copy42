<!-- resources/views/checkout.blade.php -->
<x-layout title="Оформление заказа">
    <x-section title="Оформление заказа">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Форма оформления -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Данные для доставки</h2>
                    
                    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
                        @csrf
                        
                        <div class="space-y-6">
                            <!-- Личная информация -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Контактная информация</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">ФИО *</label>
                                        <input type="text" id="name" name="name" required
                                               value="{{ Auth::user()->name ?? '' }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-gray-900 focus:ring-1 focus:ring-gray-900 transition-colors"
                                               placeholder="Иванов Иван Иванович">
                                    </div>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                        <input type="email" id="email" name="email" required
                                               value="{{ Auth::user()->email ?? '' }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-gray-900 focus:ring-1 focus:ring-gray-900 transition-colors"
                                               placeholder="example@mail.ru">
                                    </div>
                                </div>
                            </div>

                            <!-- Телефон -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Телефон *</label>
                                <input type="tel" id="phone" name="phone" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-gray-900 focus:ring-1 focus:ring-gray-900 transition-colors"
                                       placeholder="+7 (999) 999-99-99">
                            </div>

                            <!-- Адрес -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Адрес доставки</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">Город *</label>
                                        <input type="text" id="city" name="city" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-gray-900 focus:ring-1 focus:ring-gray-900 transition-colors"
                                               placeholder="г. Усть-Катав">
                                    </div>
                                    <div>
                                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Адрес *</label>
                                        <textarea id="address" name="address" required rows="3"
                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-gray-900 focus:ring-1 focus:ring-gray-900 transition-colors"
                                                  placeholder="ул. Центральная, д. 15, кв. 25"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Комментарий -->
                            <div>
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Комментарий к заказу</label>
                                <textarea id="comment" name="comment" rows="4"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-gray-900 focus:ring-1 focus:ring-gray-900 transition-colors"
                                          placeholder="Дополнительные пожелания по доставке..."></textarea>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Информация о заказе -->
                <div class="space-y-6">
                    <!-- Товары в заказе -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Ваш заказ</h3>
                        
                        <div class="space-y-4">
                            @foreach($products as $product)
                            <div class="flex items-center space-x-4">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" 
                                         alt="{{ $product->name }}"
                                         class="w-16 h-16 object-cover rounded-lg border border-gray-200">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900">{{ $product->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $product->brand }}</p>
                                    <p class="text-sm text-gray-600">Количество: {{ $product->quantity }} шт.</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900">{{ $product->formatted_price }}</p>
                                    <p class="text-sm text-gray-600">{{ number_format($product->price * $product->quantity, 0, '', ' ') }} ₽</p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Итоги -->
                        <div class="border-t border-gray-200 mt-6 pt-6 space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Товары ({{ count($products) }})</span>
                                <span class="font-medium text-gray-900">{{ number_format($total, 0, '', ' ') }} ₽</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Доставка</span>
                                <span class="font-medium text-green-600">Бесплатно</span>
                            </div>
                            <div class="flex justify-between items-center text-lg font-bold border-t border-gray-200 pt-3">
                                <span>Общая сумма</span>
                                <span class="text-gray-900">{{ number_format($total, 0, '', ' ') }} ₽</span>
                            </div>
                        </div>
                    </div>

                    <!-- Кнопка оформления -->
                    <button type="submit" form="checkout-form"
                            class="w-full bg-gray-900 hover:bg-gray-800 text-white py-4 px-6 rounded-lg font-bold text-lg transition-colors shadow-sm">
                        Подтвердить заказ
                    </button>

                    <!-- Преимущества -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center text-gray-600">
                                <div class="w-5 h-5 bg-gray-900 rounded-full flex items-center justify-center mr-3">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                Бесплатная доставка по г. Усть-Катав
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
                                Свяжемся для подтверждения заказа
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-section>
</x-layout>