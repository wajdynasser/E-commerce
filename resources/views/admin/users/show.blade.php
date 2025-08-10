@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        {{-- Header --}}
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">تفاصيل المستخدم</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.edit', $user->id) }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793z" />
                        <path fill-rule="evenodd" d="M4 13.5V16h2.5l7.146-7.146-2.5-2.5L4 13.5z" clip-rule="evenodd" />
                    </svg>
                    تعديل
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 -scale-x-100" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10.78 4.22a.75.75 0 010 1.06L6.56 9.5H16a.75.75 0 010 1.5H6.56l4.22 4.22a.75.75 0 11-1.06 1.06l-5.5-5.5a.75.75 0 010-1.06l5.5-5.5a.75.75 0 011.06 0z"
                            clip-rule="evenodd" />
                    </svg>
                    رجوع
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {{-- Left: Avatar & status --}}
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ $user->profile_image_url }}"
                            class="h-48 w-48 rounded-full object-cover shadow mb-4 ring-2 ring-gray-200"
                            alt="صورة المستخدم">

                        <h3 class="text-xl font-bold">{{ $user->full_name }}</h3>
                        <p class="text-gray-500">{{ $user->email }}</p>

                        <div class="mt-3 flex flex-wrap justify-center gap-2">
                            @php
                                $roleStyles = $user->isSuperAdmin()
                                    ? 'bg-rose-100 text-rose-700 ring-rose-200'
                                    : ($user->isAdmin()
                                        ? 'bg-emerald-100 text-emerald-700 ring-emerald-200'
                                        : 'bg-sky-100 text-sky-700 ring-sky-200');
                            @endphp
                            <span class="rounded-full px-3 py-1 text-sm font-semibold ring-1 {{ $roleStyles }}">
                                {{ $user->isSuperAdmin() ? 'مشرف عام' : ($user->isAdmin() ? 'مدير' : 'مستخدم') }}
                            </span>

                            <span
                                class="rounded-full px-3 py-1 text-sm font-semibold ring-1 {{ $user->is_active ? 'bg-emerald-100 text-emerald-700 ring-emerald-200' : 'bg-gray-100 text-gray-700 ring-gray-200' }}">
                                {{ $user->is_active ? 'نشط' : 'معطّل' }}
                            </span>
                        </div>
                    </div>

                    {{-- Right: Info --}}
                    <div class="md:col-span-2 space-y-6">
                        {{-- Dates --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="rounded-lg bg-gray-50 p-4">
                                <h5 class="text-sm font-medium text-gray-500">تاريخ الإنشاء</h5>
                                <p class="mt-1 text-lg font-semibold text-gray-900">
                                    {{ $user->created_at->translatedFormat('Y-m-d') }}
                                </p>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-4">
                                <h5 class="text-sm font-medium text-gray-500">آخر تحديث</h5>
                                <p class="mt-1 text-lg font-semibold text-gray-900">
                                    {{ $user->updated_at->translatedFormat('Y-m-d') }}
                                </p>
                            </div>
                        </div>

                        {{-- Personal info --}}
                        <div class="rounded-lg border border-gray-200">
                            <div class="border-b border-gray-200 bg-gray-50 px-4 py-3">
                                <h5 class="font-semibold">المعلومات الشخصية</h5>
                            </div>
                            <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-y-4">
                                <div>
                                    <p class="text-sm text-gray-500">الاسم الأول:</p>
                                    <p class="font-medium text-gray-900">{{ $user->first_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">الاسم الأخير:</p>
                                    <p class="font-medium text-gray-900">{{ $user->last_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">البريد الإلكتروني:</p>
                                    <p class="font-medium text-gray-900">{{ $user->email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">الدور:</p>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $roleStyles }}">
                                        {{ $user->isSuperAdmin() ? 'مشرف عام' : ($user->isAdmin() ? 'مدير' : 'مستخدم') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Uncomment if you want to show permissions --}}
                        {{--
                    @php
                        $rolePermissions = $user->role?->permissions->pluck('name')->toArray() ?? [];
                        $customPermissions = $user->permissions ?? [];
                        $allPermissions = array_unique(array_merge($rolePermissions, $customPermissions));
                        $labels = [
                            'view_users' => 'عرض المستخدمين',
                            'create_users' => 'إنشاء مستخدمين',
                            // ...
                        ];
                    @endphp

                    @if (count($allPermissions))
                        <div class="rounded-lg border border-gray-200">
                            <div class="border-b border-gray-200 bg-gray-50 px-4 py-3">
                                <h5 class="font-semibold">الصلاحيات</h5>
                            </div>
                            <div class="p-4 grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach ($allPermissions as $perm)
                                    <span class="rounded-md bg-gray-100 px-2 py-1 text-sm text-gray-700">
                                        {{ $labels[$perm] ?? $perm }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-800">
                            لا توجد صلاحيات مرتبطة بهذا المستخدم.
                        </div>
                    @endif
                    --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
