{{-- الصور الحالية --}}
@if($product->images->count())
    <div class="mb-8">
        <h4 class="text-md font-medium text-gray-800 mb-4">الصور الحالية</h4>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            @foreach ($product->images as $image)
                <div class="border rounded-lg overflow-hidden relative">
                    <img src="{{ $image->url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    <div class="absolute top-2 right-2 flex space-x-1">
                        @if ($image->is_main)
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">رئيسية</span>
                        @else
                            <button type="submit" form="img-set-main-{{ $image->id }}"
                                    class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full hover:bg-blue-200">
                                تعيين رئيسية
                            </button>
                        @endif
                        <button type="submit" form="img-delete-{{ $image->id }}"
                                class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full hover:bg-red-200"
                                onclick="return confirm('هل تريد حذف هذه الصورة؟')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="p-2 bg-white">
                        <div class="flex items-center">
                            <div class="h-6 w-6 rounded-full border border-gray-300"
                                 style="background-color: {{ $image->color->hex_code }}"></div>
                            <span class="mr-2 text-sm">{{ $image->color->name }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- المتغيرات الحالية --}}
@if($product->variants->count())
    <div class="mb-8 overflow-x-auto">
        <h4 class="text-md font-medium text-gray-800 mb-4">المتغيرات الحالية</h4>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اللون</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الكمية</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الإجراءات</th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
            @foreach ($product->variants as $variant)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-6 w-6 rounded-full border border-gray-300"
                                 style="background-color: {{ $variant->color->hex_code }}"></div>
                            <span class="mr-2 text-sm">{{ $variant->color->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="number" name="variants[{{ $variant->id }}][quantity]" min="0"
                               value="{{ old('variants.' . $variant->id . '.quantity', $variant->quantity) }}"
                               class="w-24 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <div class="mt-1">
                            <label class="inline-flex items-center">
                                <input type="hidden" name="variants[{{ $variant->id }}][is_unlimited]" value="0">
                                <input type="checkbox" name="variants[{{ $variant->id }}][is_unlimited]" value="1"
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                       @checked(old('variants.' . $variant->id . '.is_unlimited', $variant->is_unlimited))>
                                <span class="mr-2 text-xs">غير محدود</span>
                            </label>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="text" name="variants[{{ $variant->id }}][sku]"
                               value="{{ old('variants.' . $variant->id . '.sku', $variant->sku) }}"
                               class="w-32 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button type="submit" form="variant-delete-{{ $variant->id }}"
                                class="text-red-600 hover:text-red-900"
                                onclick="return confirm('هل تريد حذف هذا المتغير؟')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
