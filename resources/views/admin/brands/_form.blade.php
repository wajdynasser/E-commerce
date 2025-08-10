@props(['brand' => null, 'action', 'method' => 'POST'])

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">
            {{ $brand ? 'تعديل العلامة: ' . $brand->name : 'إضافة علامة تجارية جديدة' }}
        </h3>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- الاسم --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">اسم العلامة التجارية *</label>
                <input type="text" name="name" required
                       value="{{ old('name', optional($brand)->name) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            {{-- الشعار --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">الشعار</label>
                <div class="mt-1 flex items-center">
                    <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100 mr-3">
                        @if(optional($brand)->logo_path)
                            <img src="{{ asset('storage/' . $brand->logo_path) }}" alt="{{ $brand->name }}" class="h-full w-full object-contain">
                        @else
                            <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-full flex items-center justify-center">
                                <i class="fas fa-camera text-gray-400"></i>
                            </div>
                        @endif
                    </span>
                    <input type="file" name="logo" accept=".jpg,.jpeg,.png,.svg" class="py-2 px-3 border border-gray-300 rounded-md shadow-sm">
                </div>
                @error('logo')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            {{-- الوصف --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">الوصف</label>
                <textarea name="description" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', optional($brand)->description) }}</textarea>
                @error('description')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            {{-- الحالة --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">الحالة</label>
                <div class="mt-2">
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_active" value="1"
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                               {{ old('is_active', optional($brand)->is_active ?? 1) ? 'checked' : '' }}>
                        <span class="mr-2">علامة نشطة</span>
                    </label>
                </div>
                @error('is_active')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
        <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <i class="fas fa-save mr-2"></i> {{ $brand ? 'تحديث العلامة' : 'حفظ العلامة' }}
        </button>
    </div>
</form>