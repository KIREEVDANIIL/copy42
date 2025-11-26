<x-layout title="Где нас найти?">
    <x-section title="Где нас найти?">
        <div class="max-w-6xl mx-auto">
            <!-- Контактная информация -->
            <div class="grid lg:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-200">
                    <div class="w-16 h-16 bg-gray-900 hover:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors duration-300 cursor-pointer">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 uppercase tracking-wide">Адрес</h3>
                    <p class="text-xl font-black text-black">г. Усть-Катав</p>
                    <p class="text-gray-600 mt-2 text-sm">ул. Центральная, 15</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-200">
                    <div class="w-16 h-16 bg-gray-900 hover:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors duration-300 cursor-pointer">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 uppercase tracking-wide">Телефон</h3>
                    <p class="text-xl font-black text-black">8 (800) 535-35-35</p>
                    <p class="text-gray-600 mt-2 text-sm">Бесплатный звонок по РФ</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-200">
                    <div class="w-16 h-16 bg-gray-900 hover:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 transition-colors duration-300 cursor-pointer">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 uppercase tracking-wide">Email</h3>
                    <p class="text-xl font-black text-black">copy_master@email.ru</p>
                    <p class="text-gray-600 mt-2 text-sm">Ответим в течение часа</p>
                </div>
            </div>

            <!-- Карта -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-gray-200">
                <div class="relative">
                    <img src="map.jpg" alt="Карта расположения компании Copy Master в г. Усть-Катав" 
                         class="w-full h-96 object-cover grayscale hover:grayscale-0 transition-all duration-500">
                    <div class="absolute top-4 left-4 bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-lg font-medium transition-colors cursor-pointer">
                        <span class="font-bold">CopyMaster</span>
                    </div>
                </div>
            </div>

            <!-- Дополнительная информация -->
            <div class="mt-8 text-center bg-white rounded-2xl p-6 border border-gray-200 shadow-lg">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-4 h-4 bg-gray-900 rounded-full mr-3"></div>
                    <h3 class="text-xl font-bold text-gray-900">График работы</h3>
                </div>
                <p class="text-gray-700 text-lg font-medium mb-2">
                    Ждем вас в нашем офисе! Работаем с понедельника по пятницу с 9:00 до 18:00
                </p>
                <p class="text-gray-600">
                    Суббота: с 10:00 до 16:00 | Воскресенье: выходной
                </p>
                <button class="mt-4 bg-gray-900 hover:bg-gray-800 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Заказать звонок
                </button>
            </div>
        </div>
    </x-section>
</x-layout>