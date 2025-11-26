<x-layout title="Редактировать товар">
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Редактировать товар</h1>
                            <p class="text-gray-600 mt-2">Обновите информацию о товаре</p>
                        </div>
                        <a href="{{ route('admin.products.index') }}" 
                           class="text-gray-600 hover:text-gray-900 px-4 py-2 rounded-lg border border-gray-300 hover:border-gray-400 transition-colors">
                            ← Назад
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200">
                    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="p-8">
                        @csrf
                        @method('PUT')
                        

                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6 pb-4 border-b border-gray-200">Основная информация</h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div class="md:col-span-2">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-3">Название товара</label>
                                    <input type="text" 
                                           name="name" 
                                           id="name" 
                                           value="{{ old('name', $product->name) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 transition-colors"
                                           placeholder="Введите название товара"
                                           required>
                                    @error('name')
                                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="brand" class="block text-sm font-medium text-gray-700 mb-3">Бренд</label>
                                    <input type="text" 
                                           name="brand" 
                                           id="brand" 
                                           value="{{ old('brand', $product->brand) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 transition-colors"
                                           placeholder="Производитель"
                                           required>
                                    @error('brand')
                                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div>
                                    <label for="category" class="block text-sm font-medium text-gray-700 mb-3">Категория</label>
                                    <select name="category" 
                                            id="category" 
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 transition-colors bg-white"
                                            required>
                                        <option value="">Выберите категорию</option>
                                        <option value="Широкоформатные" {{ old('category', $product->category) == 'Широкоформатные' ? 'selected' : '' }}>Широкоформатные</option>
                                        <option value="Интерьерные" {{ old('category', $product->category) == 'Интерьерные' ? 'selected' : '' }}>Интерьерные</option>
                                        <option value="Фотопринтеры" {{ old('category', $product->category) == 'Фотопринтеры' ? 'selected' : '' }}>Фотопринтеры</option>
                                        <option value="Сувенирные" {{ old('category', $product->category) == 'Сувенирные' ? 'selected' : '' }}>Сувенирные</option>
                                        <option value="Офисные" {{ old('category', $product->category) == 'Офисные' ? 'selected' : '' }}>Офисные</option>
                                        <option value="Маркировочные" {{ old('category', $product->category) == 'Маркировочные' ? 'selected' : '' }}>Маркировочные</option>
                                        <option value="Промышленные" {{ old('category', $product->category) == 'Промышленные' ? 'selected' : '' }}>Промышленные</option>
                                    </select>
                                    @error('category')
                                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 mb-3">Цена, ₽</label>
                                    <input type="number" 
                                           name="price" 
                                           id="price" 
                                           step="0.01" 
                                           min="0"
                                           value="{{ old('price', $product->price) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 transition-colors"
                                           placeholder="0.00"
                                           required>
                                    @error('price')
                                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>


                                <div>
                                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-3">Количество</label>
                                    <input type="number" 
                                           name="stock" 
                                           id="stock" 
                                           min="0"
                                           value="{{ old('stock', $product->stock) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 transition-colors"
                                           required>
                                    @error('stock')
                                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6 pb-4 border-b border-gray-200">Изображение</h2>
                            
                            <div class="flex flex-col md:flex-row gap-8 items-start">

                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">Текущее изображение</label>
                                    @if($product->image)
                                        <div class="space-y-3">
                                            <img src="{{ Storage::url($product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-48 h-48 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                                            <label class="flex items-center text-sm text-gray-600">
                                                <input type="checkbox" name="remove_image" value="1" class="mr-3 w-4 h-4">
                                                Удалить текущее изображение
                                            </label>
                                        </div>
                                    @else
                                        <div class="w-48 h-48 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400">
                                            <div class="text-center">
                                                <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <span class="text-sm">Нет изображения</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>


                                <div class="flex-1">
                                    <label for="image" class="block text-sm font-medium text-gray-700 mb-3">Новое изображение</label>
                                    <input type="file" 
                                           name="image" 
                                           id="image" 
                                           accept="image/*"
                                           onchange="previewImage(this)"
                                           class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 transition-colors">
                                    @error('image')
                                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                    
                                    <div id="image-preview" class="mt-4 hidden">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Предпросмотр:</label>
                                        <img id="preview" class="w-48 h-48 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

             
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6 pb-4 border-b border-gray-200">Описание</h2>
                            
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-3">Описание товара</label>
                                <textarea name="description" 
                                          id="description" 
                                          rows="5"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:border-gray-400 transition-colors resize-none"
                                          placeholder="Опишите особенности товара...">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

      
                        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.products.index') }}" 
                               class="text-gray-600 hover:text-gray-900 px-6 py-3 rounded-lg font-medium transition-colors">
                                Отмена
                            </a>
                            <button type="submit" 
                                    class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-sm">
                                Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.classList.add('hidden');
            }
        }


        document.addEventListener('DOMContentLoaded', function() {
            const imageInput = document.getElementById('image');
            if (imageInput.files && imageInput.files[0]) {
                previewImage(imageInput);
            }
        });
    </script>
</x-layout>