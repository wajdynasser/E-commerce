@extends('layouts.admin')

@section('title', 'تعديل الفئة: ' . $category->name)

@section('content')
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">تعديل الفئة: {{ $category->name }}</h3>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">اسم الفئة *</label>
                        <input type="text" name="name" value="{{ $category->name }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">المورد *</label>
                        <select name="supplier_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ $category->supplier_id == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">النوع *</label>
                        <select name="type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="men" {{ $category->type == 'men' ? 'selected' : '' }}>رجالي</option>
                            <option value="women" {{ $category->type == 'women' ? 'selected' : '' }}>نسائي</option>
                            <option value="kids" {{ $category->type == 'kids' ? 'selected' : '' }}>أطفال</option>
                            <option value="accessories" {{ $category->type == 'accessories' ? 'selected' : '' }}>إكسسوارات</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">الفئة الرئيسية</label>
                        <select name="parent_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">بدون فئة رئيسية</option>
                            @foreach ($parents  as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">الحالة</label>
                        <div class="mt-2">
                            <label class="inline-flex items-center">
                                {{-- Hidden input to send 0 when unchecked --}}
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1"
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                    {{ $category->is_active ? 'checked' : '' }}>
                                <span class="mr-2">فئة نشطة</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-save mr-2"></i> تحديث الفئة
                </button>
            </div>
        </form>
    </div>
@endsection
