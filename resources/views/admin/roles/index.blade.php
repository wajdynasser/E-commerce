@extends('layouts.admin')

@section('content')
    <div class="py-6" dir="rtl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-semibold text-gray-900">إدارة الأدوار</h1>

                <a href="{{ route('admin.roles.create') }}"
                    class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    {{-- plus icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    إضافة دور
                </a>
            </div>

            {{-- Success alert --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show"
                    class="mb-6 rounded-md border border-green-200 bg-green-50 p-4 text-green-800">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2">
                            {{-- check-circle icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12.75l2.25 2.25L15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show=false" class="ms-4 text-green-800/70 hover:text-green-900">
                            {{-- x-mark --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endif

            {{-- Card --}}
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="p-4 sm:p-6">
                    @if ($roles->count())
                        {{-- Table --}}
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr class="text-right">
                                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">#
                                        </th>
                                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">
                                            الاسم</th>
                                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">
                                            الوصف</th>
                                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">عدد
                                            الصلاحيات</th>
                                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">
                                            المستخدمين المرتبطين</th>
                                        <th class="px-4 py-3 text-xs font-medium uppercase tracking-wider text-gray-500">
                                            الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($roles as $role)
                                        <tr class="hover:bg-gray-50">
                                            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                                {{ $loop->iteration }}</td>

                                            <td class="whitespace-nowrap px-4 py-3">
                                                <span
                                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                                {{ $role->name === 'super_admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                                    {{ $role->name }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3 text-sm text-gray-700">{{ $role->description ?? '-' }}</td>

                                            <td class="whitespace-nowrap px-4 py-3">
                                                <span
                                                    class="inline-flex items-center rounded-full border border-gray-300 bg-gray-50 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                                    {{ $role->permissions->count() }}
                                                </span>
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                                {{ $role->users->count() }}
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                        class="inline-flex items-center justify-center rounded-md border border-indigo-200 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                                        {{-- pencil icon --}}
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5"
                                                                d="M16.862 4.487l1.651-1.651a1.875 1.875 0 112.652 2.652l-9.193 9.193a4.5 4.5 0 01-1.897 1.13L6 17.25l.439-4.075a4.5 4.5 0 011.13-1.897l9.293-9.291z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5" d="M19.5 7.5L16.5 4.5" />
                                                        </svg>
                                                    </a>

                                                    @if ($role->name !== 'super_admin' && $role->users->count() === 0)
                                                        <form action="{{ route('admin.roles.destroy', $role->id) }}"
                                                            method="POST" onsubmit="return confirm('هل تريد حذف الدور؟')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit"
                                                                class="inline-flex items-center justify-center rounded-md border border-rose-200 px-3 py-1.5 text-sm font-medium text-rose-700 hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-500">
                                                                {{-- trash icon --}}
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                    fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="1.5"
                                                                        d="M6 7.5h12M9.75 7.5v-1.5A1.5 1.5 0 0111.25 4.5h1.5A1.5 1.5 0 0114.25 6v1.5M7.5 7.5l.72 10.083A2.25 2.25 0 0010.47 19.5h3.06a2.25 2.25 0 002.25-1.917L16.5 7.5" />
                                                                </svg>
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
                        <div class="mt-6 flex justify-center">
                            {{ $roles->links() }}

                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16 text-center text-gray-500">
                            {{-- shield-slash-ish icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="mb-4 h-12 w-12" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 3l7.5 3v5.25a9 9 0 01-4.5 7.794L12 21l-3-1.956A9 9 0 014.5 11.25V6L12 3zM4.5 6l15 12" />
                            </svg>
                            لا توجد أدوار حالياً.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
