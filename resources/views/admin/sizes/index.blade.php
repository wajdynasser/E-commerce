@extends('layouts.admin')

@section('title', 'إدارة الأحجام')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">إدارة الأحجام والوحدات</h1>
            <a href="{{ route('admin.sizes.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                <i class="fas fa-plus ml-2"></i> إضافة حجم جديد
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-green-700">{{ session('success') }}</div>
        @endif

        @if ($sizes->count() > 0)
            <div class="bg-white rounded-lg shadow divide-y">
                @foreach ($sizes as $size)
                    <div class="p-4 flex items-center justify-between">
                        <div class="space-x-4 space-x-reverse">
                            <span class="font-medium text-gray-900">{{ $size->name }}</span>
                            <span class="text-sm text-gray-600">
                                @switch($size->measurement_type)
                                    @case('basic')
                                        أساسي
                                    @break

                                    @case('width')
                                        عرض
                                    @break

                                    @case('height')
                                        طول
                                    @break

                                    @case('width_height')
                                        عرض وطول
                                    @break
                                @endswitch
                            </span>
                            <span class="text-sm text-gray-500">
                                العرض: {{ $size->width ?? '-' }} ، الطول: {{ $size->height ?? '-' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.sizes.edit', $size) }}"
                                class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                                <i class="fas fa-pen ml-1"></i> تعديل
                            </a>
                            <form action="{{ route('admin.sizes.destroy', $size) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                    <i class="fas fa-trash ml-1"></i> حذف
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $sizes->links() }}
            </div>
        @else
            <p class="text-center text-gray-500">لا توجد أحجام حتى الآن.</p>
        @endif
    </div>
@endsection
