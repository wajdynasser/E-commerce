@extends('layouts.admin')

@section('title', 'إضافة لون جديد')

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">إضافة لون جديد</h3>
        </div>

        <form action="{{ route('admin.colors.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="p-6">
                {{-- Global errors --}}
                @if ($errors->any())
                    <div class="mb-4 rounded bg-red-50 p-4 text-red-700">
                        <ul class="list-disc mr-6">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">اسم اللون *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hex + Picker --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">كود اللون *</label>
                        <div class="mt-1 flex items-stretch">
                            <input type="text" name="hex_code" value="{{ old('hex_code', '#ffffff') }}" required
                                pattern="^#(?:[0-9A-Fa-f]{3}){1,2}$"
                                class="rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 w-28 text-center uppercase">
                            <input type="color" name="color_picker"
                                class="h-10 w-10 rounded-r-md border border-gray-300 cursor-pointer"
                                value="{{ old('hex_code', '#ffffff') }}">
                        </div>
                        @error('hex_code')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Swatch file --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">عينة اللون (اختياري)</label>
                        <input type="file" name="swatch" accept=".jpg,.jpeg,.png"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('swatch')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Main color --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">اللون الرئيسي</label>
                        <div class="mt-2">
                            {{-- send 0 when unchecked --}}
                            <input type="hidden" name="is_main" value="0">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_main" value="1"
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                    {{ old('is_main') ? 'checked' : '' }}>
                                <span class="mr-2">تعيين كلون رئيسي</span>
                            </label>
                        </div>
                        @error('is_main')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition">
                    <i class="fas fa-save mr-2"></i> حفظ اللون
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            (function() {
                const hex = document.querySelector('input[name="hex_code"]');
                const picker = document.querySelector('input[name="color_picker"]');
                const hexRe = /^#(?:[0-9A-Fa-f]{3}){1,2}$/;

                // picker -> hex
                picker.addEventListener('input', function() {
                    hex.value = this.value.toUpperCase();
                });

                // hex -> picker (only when valid)
                hex.addEventListener('input', function() {
                    if (hexRe.test(this.value)) {
                        picker.value = this.value;
                    }
                });
            })();
        </script>
    @endpush
@endsection
