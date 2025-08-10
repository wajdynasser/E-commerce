@extends('layouts.admin')

@section('content')
    <div class="mb-6" dir="rtl">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">
                تعديل الدور: {{ $role->name }}
            </h1>
        </div>

        <a href="{{ route('admin.roles.index') }}"
            class="mt-3 inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            {{-- back arrow --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="ms-1 h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
            رجوع
        </a>
    </div>

    @include('admin.roles.form', ['role' => $role])
@endsection
