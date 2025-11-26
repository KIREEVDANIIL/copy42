<!-- resources/views/user/orders/show.blade.php -->
<x-layout title="Заказ #{{ $order->id }}">
    <x-section title="Заказ #{{ $order->id }}">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Основная информация -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Статус заказа -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Статус заказа</h3>
                                <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full 
                                    @if($order->status === 'completed') bg-green-100 text-green-800
                                    @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    @if($order->status === 'pending') Ожидает подтверждения
                                    @elseif($order->status === 'processing') В обработке
                                    @elseif($order->status === 'completed') Завершен
                                    @elseif($order->status === 'cancelled') Отменен
                                    @else Неизвестен
                                    @endif
                                </span>
                            </div>
                            @if($order->status === 'pending')
                            <form method="POST" action="{{ route('user.cancel', $order) }}" 
                                  onsubmit="return confirm('Вы уверены, что хотите отменить заказ?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                    Отменить заказ
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>

                    <!-- Товары в заказе -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Состав заказа</h3>
                        <div class="space-y-4">
                            @foreach($order->products as $product)
                            <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" 
                                         alt="{{ $product->name }}"
                                         class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900">{{ $product->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $product->brand }}</p>
                                    <p class="text-sm text-gray-600">Количество: {{ $product->pivot->quantity }} шт.</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900">{{ number_format($product->pivot->price, 0, '', ' ') }} ₽</p>
                                    <p class="text-sm text-gray-600">
                                        {{ number_format($product->pivot->price * $product->pivot->quantity, 0, '', ' ') }} ₽
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Боковая панель -->
                <div class="space-y-6">
                    <!-- Информация о заказе -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Информация о заказе</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Дата оформления</p>
                                <p class="font-medium text-gray-900">{{ $order->created_at->format('d.m.Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Способ доставки</p>
                                <p class="font-medium text-gray-900">Курьерская доставка</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Способ оплаты</p>
                                <p class="font-medium text-gray-900">При получении</p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 mt-4 pt-4">
                            <div class="flex justify-between items-center text-lg font-bold">
                                <span>Итого:</span>
                                <span class="text-gray-900">{{ number_format($order->total, 0, '', ' ') }} ₽</span>
                            </div>
                        </div>
                    </div>

                    <!-- Контактная информация -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Контактная информация</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">Получатель</p>
                                <p class="font-medium text-gray-900">{{ $order->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Телефон</p>
                                <p class="font-medium text-gray-900">{{ $order->phone }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="font-medium text-gray-900">{{ $order->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Адрес доставки</p>
                                <p class="font-medium text-gray-900">{{ $order->city }}, {{ $order->address }}</p>
                            </div>
                        </div>

                        @if($order->comment)
                        <div class="border-t border-gray-200 mt-4 pt-4">
                            <p class="text-sm text-gray-600 mb-2">Комментарий</p>
                            <p class="font-medium text-gray-900">{{ $order->comment }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Действия -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <a href="{{ route('user.orders.index') }}" 
                           class="w-full bg-gray-900 hover:bg-gray-800 text-white py-3 px-6 rounded-lg font-medium transition-colors text-center block">
                            К списку заказов
                        </a>
                        <a href="{{ route('catalog') }}" 
                           class="w-full border border-gray-300 text-gray-700 hover:border-gray-400 py-3 px-6 rounded-lg font-medium transition-colors text-center block mt-3">
                            Продолжить покупки
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </x-section>
</x-layout>