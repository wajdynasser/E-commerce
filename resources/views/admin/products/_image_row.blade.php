<div class="image-entry mb-4 border border-dashed border-gray-300 rounded-lg p-4">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-center">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">الصورة *</label>
            <input type="file" name="images[{{ $i }}][file]" accept=".jpg,.jpeg,.png,.webp"
                   @if(empty($img)) required @endif
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">اللون *</label>
            <select name="images[{{ $i }}][color_id]" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">اختر لون</option>
                @foreach ($colors as $color)
                    <option value="{{ $color->id }}"
                        @selected(($img['color_id'] ?? '') == $color->id)>{{ $color->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">رئيسية؟</label>
            <label class="mt-2 inline-flex items-center gap-2">
                <input type="checkbox" class="main-image rounded border-gray-300 text-blue-600"
                       name="images[{{ $i }}][is_main]" value="1" @checked(!empty($img['is_main']))>
                <span class="text-sm text-gray-700">تعيين كصورة رئيسية</span>
            </label>

            <div class="mt-3 main-price-wrap {{ empty($img['is_main']) ? 'hidden' : '' }}">
                <label class="block text-sm text-gray-700">سعر خاص للصورة (اختياري)</label>
                <input type="number" step="0.01" min="0"
                       name="images[{{ $i }}][main_price]"
                       value="{{ $img['main_price'] ?? '' }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                       placeholder="مثال: 299.00">
            </div>
        </div>

        <div class="md:col-span-1">
            <button type="button" class="text-red-600 hover:text-red-900 remove-image mt-6 md:mt-8">
                <i class="fas fa-trash"></i> حذف
            </button>
        </div>
    </div>
</div>
