<div class="variant-entry mb-4 border border-dashed border-gray-300 rounded-lg p-4">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">اللون *</label>
            <select name="variants[{{ $i }}][color_id]" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">اختر لون</option>
                @foreach ($colors as $color)
                    <option value="{{ $color->id }}"
                        @selected(($var['color_id'] ?? '') == $color->id)>{{ $color->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">الكمية *</label>
            <input type="number" name="variants[{{ $i }}][quantity]" min="0"
                   value="{{ $var['quantity'] ?? 0 }}" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">SKU *</label>
            <input type="text" name="variants[{{ $i }}][sku]"
                   value="{{ $var['sku'] ?? '' }}" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">غير محدود</label>
            <div class="mt-2">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="variants[{{ $i }}][is_unlimited]" value="1"
                           class="rounded border-gray-300 text-blue-600" @checked(!empty($var['is_unlimited']))>
                    <span class="mr-2">كمية غير محدودة</span>
                </label>
            </div>
            <button type="button" class="mt-2 text-red-600 hover:text-red-900 remove-variant">
                <i class="fas fa-trash"></i> حذف
            </button>
        </div>
    </div>
</div>
