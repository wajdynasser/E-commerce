@extends('layouts.admin')

@section('title', 'تعديل الحجم')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-semibold text-gray-800 mb-6">تعديل الحجم</h1>

        <form action="{{ route('admin.sizes.update', $size) }}" method="POST" id="sizeForm"
            class="bg-white rounded-lg shadow p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم الحجم</label>
                <input type="text" id="name" name="name" value="{{ old('name', $size->name) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="measurement_type" class="block text-sm font-medium text-gray-700">نوع القياس</label>
                <select id="measurement_type" name="measurement_type" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('measurement_type') border-red-500 @enderror">
                    <option value="basic"
                        {{ old('measurement_type', $size->measurement_type) == 'basic' ? 'selected' : '' }}>أساسي</option>
                    <option value="width"
                        {{ old('measurement_type', $size->measurement_type) == 'width' ? 'selected' : '' }}>عرض</option>
                    <option value="height"
                        {{ old('measurement_type', $size->measurement_type) == 'height' ? 'selected' : '' }}>طول</option>
                    <option value="width_height"
                        {{ old('measurement_type', $size->measurement_type) == 'width_height' ? 'selected' : '' }}>عرض وطول
                    </option>
                </select>
                @error('measurement_type')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="widthField" class="hidden">
                <label for="width" class="block text-sm font-medium text-gray-700">العرض (سم)</label>
                <input type="number" step="0.01" id="width" name="width" value="{{ old('width', $size->width) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('width') border-red-500 @enderror">
                @error('width')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="heightField" class="hidden">
                <label for="height" class="block text-sm font-medium text-gray-700">الطول (سم)</label>
                <input type="number" step="0.01" id="height" name="height"
                    value="{{ old('height', $size->height) }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('height') border-red-500 @enderror">
                @error('height')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    تحديث
                </button>
                <a href="{{ route('admin.sizes.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const measurementType = document.getElementById('measurement_type');
            const widthField = document.getElementById('widthField');
            const heightField = document.getElementById('heightField');

            function toggleFields() {
                const v = measurementType.value;
                widthField.classList.add('hidden');
                heightField.classList.add('hidden');
                if (v === 'width') widthField.classList.remove('hidden');
                else if (v === 'height') heightField.classList.remove('hidden');
                else if (v === 'width_height') {
                    widthField.classList.remove('hidden');
                    heightField.classList.remove('hidden');
                }
            }

            measurementType.addEventListener('change', toggleFields);
            toggleFields(); // initial
        });
    </script>
@endpush
