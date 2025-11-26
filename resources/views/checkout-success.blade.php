<!-- resources/views/checkout-success.blade.php -->
<x-layout title="Заказ оформлен">
    <x-section title="Заказ оформлен">
        <div class="container mx-auto px-4 py-16">
            <div class="max-w-2xl mx-auto text-center">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Заказ успешно оформлен!</h1>
                <p class="text-lg text-gray-600 mb-2">Номер вашего заказа: <span class="font-bold text-gray-900">#{{ $order->id }}</span></p>
                <p class="text-gray-600 mb-8">Мы свяжемся с вами в ближайшее время для подтверждения заказа</p>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-8 text-left">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Информация о заказе</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Данные получателя</h4>
                            <p class="text-gray-600">{{ $order->name }}</p>
                            <p class="text-gray-600">{{ $order->email }}</p>
                            <p class="text-gray-600">{{ $order->phone }}</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Адрес доставки</h4>
                            <p class="text-gray-600">{{ $order->city }}</p>
                            <p class="text-gray-600">{{ $order->address }}</p>
                        </div>
                    </div>

                    @if($order->comment)
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Комментарий</h4>
                        <p class="text-gray-600">{{ $order->comment }}</p>
                    </div>
                    @endif

                    <div class="border-t border-gray-200 mt-6 pt-6">
                        <div class="flex justify-between items-center text-lg font-bold">
                            <span>Общая сумма:</span>
                            <span class="text-gray-900">{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('catalog') }}" 
                       class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        Продолжить покупки
                    </a>
                    <a href="{{ route('home') }}" 
                       class="border border-gray-300 text-gray-700 hover:border-gray-400 px-8 py-3 rounded-lg font-medium transition-colors">
                        На главную
                    </a>
                </div>
            </div>
        </div>
    </x-section>
</x-layout>