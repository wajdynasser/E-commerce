@extends('layouts.admin')

@section('content')
    @php
        // Keep selected permissions after validation errors or when editing
        $selectedPermissions = collect(
            old('permissions', isset($role) ? $role->permissions->pluck('id')->toArray() : []),
        );
    @endphp

    <div class="py-6" dir="rtl">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-indigo-600 px-6 py-4">
                    <h5 class="text-base font-semibold text-white">
                        {{ isset($role) ? 'تعديل الدور' : 'إضافة دور جديد' }}
                    </h5>
                </div>

                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4">
                            <div class="mb-2 font-semibold text-red-800">حدثت أخطاء:</div>
                            <ul class="list-inside list-disc text-red-700">
                                @foreach ($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ isset($role) ? route('admin.roles.update', $role->id) : route('admin.roles.store') }}"
                        method="POST" class="space-y-6">
                        @csrf
                        @if (isset($role))
                            @method('PUT')
                        @endif

                        {{-- Name --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">اسم الدور</label>
                            <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        {{-- Description --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">الوصف (اختياري)</label>
                            <textarea name="description" rows="2"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $role->description ?? '') }}</textarea>
                        </div>

                        {{-- Permissions --}}
                        <div>
                            <label class="mb-3 block text-sm font-medium text-gray-700">الصلاحيات</label>

                            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                                @foreach ($permissions as $permission)
                                    <label for="perm_{{ $permission->id }}"
                                        class="flex cursor-pointer items-center gap-2 rounded-md border border-gray-200 bg-white p-3 hover:bg-gray-50">
                                        <input id="perm_{{ $permission->id }}" type="checkbox" name="permissions[]"
                                            value="{{ $permission->id }}"
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                            @checked($selectedPermissions->contains($permission->id))>
                                        <span class="text-sm text-gray-800">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-6 flex items-center justify-between">
                            <a href="{{ route('admin.roles.index') }}"
                                class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                {{-- back arrow --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="ms-1 h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                                رجوع
                            </a>

                            <button type="submit"
                                class="inline-flex items-center rounded-md bg-indigo-600 px-5 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                {{-- save icon --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="ms-1 h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4.5 6.75A2.25 2.25 0 016.75 4.5h7.5a2.25 2.25 0 012.25 2.25v12.75l-6-3-6 3V6.75z" />
                                </svg>
                                {{ isset($role) ? 'تحديث' : 'حفظ' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
