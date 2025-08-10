@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">إضافة مستخدم جديد</h1>

            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                {{-- back arrow --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 -scale-x-100" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10.78 4.22a.75.75 0 010 1.06L6.56 9.5H16a.75.75 0 010 1.5H6.56l4.22 4.22a.75.75 0 11-1.06 1.06l-5.5-5.5a.75.75 0 010-1.06l5.5-5.5a.75.75 0 011.06 0z"
                        clip-rule="evenodd" />
                </svg>
                رجوع
            </a>
        </div>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-rose-800">
                <p class="font-semibold">حدثت أخطاء:</p>
                <ul class="mt-2 list-disc pr-6 space-y-1">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Card --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="p-6">
                @include('admin.users.form')
            </div>
        </div>
    </div>
@endsection
