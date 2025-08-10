{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">إدارة المستخدمين</h1>

            @if (auth()->user()->hasPermission('create_users'))
                <a href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    {{-- plus icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 4.5a1 1 0 011 1v5.5h5.5a1 1 0 010 2H13v5.5a1 1 0 01-2 0V13H5.5a1 1 0 010-2H11V5.5a1 1 0 011-1z" />
                    </svg>
                    <span>إضافة مستخدم جديد</span>
                </a>
            @endif
        </div>

        {{-- Success flash --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 10-1.214-.882l-3.3 4.533-1.77-1.77a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.141-.094l3.703-5.348z"
                            clip-rule="evenodd" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Table card --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-right">
                    <thead class="bg-gray-50">
                        <tr class="text-xs font-semibold uppercase tracking-wider text-gray-600">
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">الصورة</th>
                            <th class="px-4 py-3">الاسم</th>
                            <th class="px-4 py-3">البريد الإلكتروني</th>
                            <th class="px-4 py-3">الدور</th>
                            <th class="px-4 py-3">الحالة</th>
                            <th class="px-4 py-3">تاريخ الإنشاء</th>
                            <th class="px-4 py-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>

                                <td class="px-4 py-3">
                                    <img src="{{ $user->profile_image_url }}"
                                        class="h-10 w-10 rounded-full object-cover ring-1 ring-gray-200"
                                        alt="صورة المستخدم">
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $user->first_name }} {{ $user->last_name }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">{{ $user->email }}</td>

                                <td class="px-4 py-3">
                                    @php
                                        $role = $user->role?->name;
                                        $styles = match ($role) {
                                            'super_admin' => 'bg-rose-100 text-rose-700 ring-rose-200',
                                            'admin' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
                                            default => 'bg-sky-100 text-sky-700 ring-sky-200',
                                        };
                                        $label = match ($role) {
                                            'super_admin' => 'مشرف عام',
                                            'admin' => 'مدير',
                                            default => 'مستخدم',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $styles }}">
                                        {{ $label }}
                                    </span>
                                </td>

                                {{-- الحالة --}}
                                <td class="px-4 py-3">
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggleActive', $user->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-medium
                                                {{ $user->is_active
                                                    ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200'
                                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                                {{ $user->is_active ? 'نشط' : 'معطّل' }}
                                            </button>
                                        </form>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-medium text-amber-800">
                                            لا يمكن
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $user->created_at->translatedFormat('d F Y') }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @if (auth()->user()->hasPermission('edit_users'))
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="inline-flex items-center justify-center rounded-lg border border-indigo-200 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-50">
                                                {{-- pencil icon --}}
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM4 13.5V16h2.5l7.146-7.146-2.5-2.5L4 13.5z" />
                                                </svg>
                                                <span class="sr-only">تعديل</span>
                                            </a>
                                        @endif

                                        @if (auth()->user()->hasPermission('delete_users') && $user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-50">
                                                    {{-- trash icon --}}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M6 7a1 1 0 011 1v7a1 1 0 11-2 0V8a1 1 0 011-1zm4 0a1 1 0 011 1v7a1 1 0 11-2 0V8a1 1 0 011-1zm4 1a1 1 0 00-1-1v7a1 1 0 102 0V8z" />
                                                        <path
                                                            d="M5 4a2 2 0 012-2h6a2 2 0 012 2h2a1 1 0 110 2h-1.055l-1.1 10.45A2 2 0 0112.86 18H7.14a2 2 0 01-1.985-1.55L4.055 6H3a1 1 0 110-2h2zm2 0h6V3H7v1z" />
                                                    </svg>
                                                    <span class="sr-only">حذف</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-200 px-4 py-4">
                <div class="flex justify-center">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
