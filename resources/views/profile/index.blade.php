<!-- resources/views/profile/index.blade.php -->
<x-layout title="Личный кабинет">
    <x-section title="Личный кабинет">
        <div class="container mx-auto px-4 py-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Основная информация -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Приветствие и статистика -->
                    <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-2xl font-bold mb-2">Добро пожаловать, {{ $user->name }}!</h1>
                                <p class="text-gray-300">Рады видеть вас в личном кабинете CopyMaster</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-300">На сайте с</p>
                                <p class="text-lg font-semibold">{{ $user->created_at->format('d.m.Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Статистика -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Всего заказов</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $ordersCount }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Всего потрачено</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalSpent, 0, '', ' ') }} ₽</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Последние заказы -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                Последние заказы
                            </h2>
                            <a href="{{ route('user.orders.index') }}" class="text-gray-600 hover:text-gray-900 font-medium transition-colors">
                                Все заказы →
                            </a>
                        </div>

                        @if($recentOrders->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentOrders as $order)
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                                    <div>
                                        <div class="flex items-center space-x-4">
                                            <div class="text-sm font-medium text-gray-900">Заказ #{{ $order->id }}</div>
                                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                                                @if($order->status === 'completed') bg-green-100 text-green-800
                                                @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ $order->getStatusText() }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">{{ $order->created_at->format('d.m.Y H:i') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-gray-900">{{ number_format($order->total, 0, '', ' ') }} ₽</p>
                                        <a href="{{ route('user.orders.show', $order) }}" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                                            Подробнее
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <p class="text-gray-600">У вас пока нет заказов</p>
                                <a href="{{ route('catalog') }}" class="text-blue-600 hover:text-blue-800 font-medium mt-2 inline-block">
                                    Сделать первый заказ
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Боковая панель -->
                <div class="space-y-6">
                    <!-- Информация профиля -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Информация профиля
                        </h3>
                        
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-600">ФИО</p>
                                <p class="font-medium text-gray-900">{{ $user->full_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Логин</p>
                                <p class="font-medium text-gray-900">{{ $user->login }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="font-medium text-gray-900">{{ $user->email }}</p>
                            </div>
                            @if($user->phone)
                            <div>
                                <p class="text-sm text-gray-600">Телефон</p>
                                <p class="font-medium text-gray-900">{{ $user->phone }}</p>
                            </div>
                            @endif
                        </div>

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('profile.edit') }}" 
                               class="w-full bg-gray-900 hover:bg-gray-800 text-white py-3 px-4 rounded-xl font-medium transition-colors text-center block">
                                Редактировать профиль
                            </a>
                            <a href="{{ route('user.orders.index') }}" 
                               class="w-full border border-gray-300 text-gray-700 hover:border-gray-400 py-3 px-4 rounded-xl font-medium transition-colors text-center block">
                                Мои заказы
                            </a>
                        </div>
                    </div>

                    <!-- Быстрые действия -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Быстрые действия</h3>
                        
                        <div class="space-y-3">
                            <a href="{{ route('catalog') }}" 
                               class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors group">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors">Каталог товаров</span>
                            </a>
                            
                            <a href="{{ route('basket') }}" 
                               class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors group">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 group-hover:text-green-600 transition-colors">Корзина</span>
                            </a>
                            
                            @if($user->isAdmin())
                            <a href="{{ route('admin.index') }}" 
                               class="flex items-center p-3 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors group">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-900 group-hover:text-purple-600 transition-colors">Админ панель</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-section>
</x-layout>