<x-layout title="Каталог техники">
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="container mx-auto px-4">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 text-center mb-4">Каталог техники</h1>
                <p class="text-gray-600 text-center max-w-2xl mx-auto">
                    Широкий выбор профессионального оборудования для вашего бизнеса
                </p>
            </div>

            <form method="GET" action="{{ route('catalog') }}" id="filterForm">
                <div class="space-y-4 mb-8">
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <div class="flex flex-col md:flex-row gap-6 items-end">
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4">
                                <!-- Сортировка -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Сортировка</label>
                                    <select name="sort" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 bg-white">
                                        <option value="">По умолчанию</option>
                                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Цена по возрастанию</option>
                                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Цена по убыванию</option>
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Название А-Я</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Название Я-А</option>
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Сначала новые</option>                                        
                                    </select>
                                </div>

                                <!-- Категория -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Категория</label>
                                    <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 bg-white">
                                        <option value="">Все категории</option>
                                        <option value="Широкоформатные" {{ request('category') == 'Широкоформатные' ? 'selected' : '' }}>Широкоформатные</option>
                                        <option value="Интерьерные" {{ request('category') == 'Интерьерные' ? 'selected' : '' }}>Интерьерные</option>
                                        <option value="Фотопринтеры" {{ request('category') == 'Фотопринтеры' ? 'selected' : '' }}>Фотопринтеры</option>
                                        <option value="Сувенирные" {{ request('category') == 'Сувенирные' ? 'selected' : '' }}>Сувенирные</option>
                                        <option value="Офисные" {{ request('category') == 'Офисные' ? 'selected' : '' }}>Офисные</option>
                                    </select>
                                </div>
                                
                                <!-- Бренд -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Бренд</label>
                                    <select name="brand" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 bg-white">
                                        <option value="">Все бренды</option>
                                        <option value="Epson" {{ request('brand') == 'Epson' ? 'selected' : '' }}>Epson</option>
                                        <option value="HP" {{ request('brand') == 'HP' ? 'selected' : '' }}>HP</option>
                                        <option value="Linea" {{ request('brand') == 'Linea' ? 'selected' : '' }}>Linea</option>
                                        <option value="Mimaki" {{ request('brand') == 'Mimaki' ? 'selected' : '' }}>Mimaki</option>
                                        <option value="Roland" {{ request('brand') == 'Roland' ? 'selected' : '' }}>Roland</option>
                                    </select>
                                </div>

                                <!-- Наличие -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Наличие</label>
                                    <select name="availability" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 bg-white">
                                        <option value="">Все товары</option>
                                        <option value="in_stock" {{ request('availability') == 'in_stock' ? 'selected' : '' }}>В наличии</option>
                                        <option value="out_of_stock" {{ request('availability') == 'out_of_stock' ? 'selected' : '' }}>Нет в наличии</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <button type="button" onclick="resetFilters()" 
                                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-3 rounded-lg font-medium transition-colors whitespace-nowrap">
                                    Сбросить
                                </button>
                                @auth
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.products.index') }}" 
                                           class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-3 rounded-lg font-medium transition-colors whitespace-nowrap">
                                            Управление
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>

                    <!-- Информация о фильтрах -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="text-sm text-gray-600">
                            Найдено товаров: <span class="font-medium text-gray-900">{{ $products->total() }}</span>
                            @if(request()->anyFilled(['category', 'brand', 'availability', 'sort']))
                                <span class="text-xs text-gray-500 ml-2">(применены фильтры)</span>
                            @endif
                        </div>

                        <!-- Активные фильтры -->
                        @if(request()->anyFilled(['category', 'brand', 'availability', 'sort']))
                        <div class="flex flex-wrap gap-2">
                            @if(request('category'))
                            <span class="inline-flex items-center bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                Категория: {{ request('category') }}
                                <button type="button" onclick="removeFilter('category')" class="ml-1 hover:text-blue-600">
                                    ×
                                </button>
                            </span>
                            @endif
                            
                            @if(request('brand'))
                            <span class="inline-flex items-center bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                Бренд: {{ request('brand') }}
                                <button type="button" onclick="removeFilter('brand')" class="ml-1 hover:text-green-600">
                                    ×
                                </button>
                            </span>
                            @endif
                            
                            @if(request('availability'))
                            <span class="inline-flex items-center bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">
                                Наличие: {{ request('availability') == 'in_stock' ? 'В наличии' : 'Нет в наличии' }}
                                <button type="button" onclick="removeFilter('availability')" class="ml-1 hover:text-purple-600">
                                    ×
                                </button>
                            </span>
                            @endif
                            
                            @if(request('sort'))
                            <span class="inline-flex items-center bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full">
                                Сортировка: 
                                @switch(request('sort'))
                                    @case('price_asc') По цене (возр.) @break
                                    @case('price_desc') По цене (убыв.) @break
                                    @case('name_asc') По названию (А-Я) @break
                                    @case('name_desc') По названию (Я-А) @break
                                    @case('newest') Новые @break
                                    @case('stock_desc') В наличии @break
                                @endswitch
                                <button type="button" onclick="removeFilter('sort')" class="ml-1 hover:text-orange-600">
                                    ×
                                </button>
                            </span>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </form>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:border-gray-300 transition-colors hover:shadow-lg">

                            <div class="h-48 bg-gray-100 overflow-hidden relative">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" 
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                        <div class="text-center">
                                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-gray-500 text-sm">Нет изображения</span>
                                        </div>
                                    </div>
                                @endif
                                
                                <span class="absolute top-3 right-3 bg-gray-900 text-white text-xs px-2 py-1 rounded-full">
                                    {{ $product->category }}
                                </span>

                                @if($product->discount_percentage > 0)
                                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                        -{{ $product->discount_percentage }}%
                                    </span>
                                @endif
                            </div>
                            
                            <div class="p-4">
                                <div class="mb-2">
                                    <span class="text-sm text-gray-500">{{ $product->brand }}</span>
                                </div>

                                <h3 class="font-medium text-gray-900 mb-2 line-clamp-2">
                                    <a href="{{ route('product.show', $product->id) }}" class="hover:text-gray-700 transition-colors">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                           
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                    {{ Str::limit($product->description, 80) }}
                                </p>
                                
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg font-bold text-gray-900">{{ $product->formatted_price }}</span>
                                        @if($product->old_price && $product->old_price > $product->price)
                                            <span class="text-sm text-gray-500 line-through">{{ $product->formatted_old_price }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center">
                                        @if($product->stock > 0)
                                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                            <span class="text-sm text-gray-600">{{ $product->stock }} шт.</span>
                                        @else
                                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                            <span class="text-sm text-gray-600">Нет в наличии</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex space-x-2">
                                    @if($product->stock > 0)
                                        <form method="POST" action="{{ route('cart.add', $product->id) }}" class="flex-1">
                                            @csrf
                                            <button type="submit" 
                                                    class="w-full bg-gray-900 hover:bg-gray-800 text-white py-2 px-4 rounded-lg font-medium transition-colors">
                                                В корзину
                                            </button>
                                        </form>
                                    @else
                                        <button disabled
                                                class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg font-medium cursor-not-allowed">
                                            Недоступно
                                        </button>
                                    @endif
                                    
                                    <a href="{{ route('product.show', $product->id) }}" 
                                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 px-4 rounded-lg font-medium transition-colors flex items-center justify-center"
                                       title="Подробнее">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($products->hasPages())
                    <div class="mt-8 flex justify-center">
                        <div class="bg-white rounded-xl border border-gray-200 p-4">
                            {{ $products->withQueryString()->links() }}
                        </div>
                    </div>
                @endif
                
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Товары не найдены</h2>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">
                        Попробуйте изменить параметры фильтрации или свяжитесь с нами для подбора оборудования
                    </p>
                    
                    <div class="flex gap-4 justify-center">
                        <button onclick="resetFilters()" 
                                class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            Сбросить фильтры
                        </button>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.products.create') }}" 
                                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                                    Добавить товар
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function resetFilters() {
            document.querySelectorAll('select').forEach(select => {
                select.selectedIndex = 0;
            });
            document.getElementById('filterForm').submit();
        }

        function removeFilter(filterName) {
            const url = new URL(window.location.href);
            url.searchParams.delete(filterName);
            window.location.href = url.toString();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('filterForm');
            const selects = form.querySelectorAll('select');
            
            selects.forEach(select => {
                select.addEventListener('change', function() {
                    form.submit();
                });
            });

            // Сохранение позиции скролла
            const scrollPosition = sessionStorage.getItem('catalogScrollPosition');
            if (scrollPosition) {
                window.scrollTo(0, parseInt(scrollPosition));
                sessionStorage.removeItem('catalogScrollPosition');
            }

            form.addEventListener('submit', function() {
                sessionStorage.setItem('catalogScrollPosition', window.pageYOffset.toString());
            });
        });
    </script>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</x-layout>