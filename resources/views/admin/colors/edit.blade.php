@extends('layouts.admin')

@section('title', 'تعديل اللون: ' . $color->name)

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">تعديل اللون: {{ $color->name }}</h3>
        </div>

        <form action="{{ route('admin.colors.update', $color->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">اسم اللون *</label>
                        <input type="text" name="name" value="{{ old('name', $color->name) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">كود اللون *</label>
                        <div class="mt-1 flex">
                            <input type="text" name="hex_code" value="{{ old('hex_code', $color->hex_code) }}" required
                                class="rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 block w-24">
                            <input type="color" name="color_picker"
                                class="h-10 w-10 rounded-r-md border border-gray-300 cursor-pointer"
                                value="{{ $color->hex_code }}">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">عينة اللون الحالية</label>
                        <div class="mt-1">
                            @if ($color->swatch_path)
                                <img src="{{ asset('storage/' . $color->swatch_path) }}" alt="{{ $color->name }}"
                                    class="h-16 w-16 object-cover rounded border">
                            @else
                                <div
                                    class="h-16 w-16 bg-gray-200 border-2 border-dashed rounded-xl flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">تغيير عينة اللون</label>
                        <input type="file" name="swatch"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">اللون الرئيسي</label>
                        <div class="mt-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_main"
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                    {{ $color->is_main ? 'checked' : '' }}>
                                <span class="mr-2">تعيين كلون رئيسي</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-save mr-2"></i> تحديث اللون
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.querySelector('input[name="color_picker"]').addEventListener('input', function() {
                document.querySelector('input[name="hex_code"]').value = this.value;
            });

            document.querySelector('input[name="hex_code"]').addEventListener('input', function() {
                const colorPicker = document.querySelector('input[name="color_picker"]');
                if (this.value.match(/^#[0-9A-F]{6}$/i)) {
                    colorPicker.value = this.value;
                }
            });
        </script>
    @endpush
@endsection
