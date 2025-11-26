<!-- resources/views/user/orders/index.blade.php -->
<x-layout title="Мои заказы">
    <x-section title="Мои заказы">
        <div class="container mx-auto px-4 py-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($orders->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50">
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-700">№ Заказа</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-700">Дата</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-700">Статус</th>
                                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-700">Сумма</th>
                                    <th class="px-6 py-4 text-right text-sm font-medium text-gray-700">Действия</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($orders as $order)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">
                                            {{ $order->created_at->format('d.m.Y H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full 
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
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ number_format($order->total, 0, '', ' ') }} ₽
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end space-x-3">
                                            <a href="{{ route('user.orders.show', $order) }}" 
                                               class="text-gray-600 hover:text-gray-900 px-3 py-1 text-sm rounded border border-gray-300 hover:border-gray-400 transition-colors">
                                                Подробнее
                                            </a>
                                            @if($order->status === 'pending')
                                            <form method="POST" action="{{ route('user.orders.cancel', $order) }}" 
                                                  onsubmit="return confirm('Вы уверены, что хотите отменить заказ?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900 px-3 py-1 text-sm rounded border border-red-300 hover:border-red-400 transition-colors">
                                                    Отменить
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Пагинация -->
                    @if($orders->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $orders->links() }}
                    </div>
                    @endif
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Заказов пока нет</h3>
                    <p class="text-gray-500 mb-6">Сделайте свой первый заказ в нашем каталоге</p>
                    <a href="{{ route('catalog') }}" 
                       class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-3 rounded-lg font-medium transition-colors inline-block">
                        Перейти в каталог
                    </a>
                </div>
            @endif
        </div>
    </x-section>
</x-layout>