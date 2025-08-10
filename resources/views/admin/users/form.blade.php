{{-- resources/views/admin/users/upsert.blade.php --}}
@extends('layouts.admin')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">
                {{ isset($user) ? 'تعديل المستخدم' : 'إضافة مستخدم جديد' }}
            </h1>
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 -scale-x-100" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10.78 4.22a.75.75 0 010 1.06L6.56 9.5H16a.75.75 0 010 1.5H6.56l4.22 4.22a.75.75 0 11-1.06 1.06l-5.5-5.5a.75.75 0 010-1.06l5.5-5.5a.75.75 0 011.06 0z"
                        clip-rule="evenodd" />
                </svg>
                رجوع
            </a>
        </div>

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

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="p-6">
                <form method="POST"
                    action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @if (isset($user))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        {{-- Avatar column --}}
                        <div class="lg:col-span-1">
                            <div class="flex flex-col items-center text-center">
                                <img id="profileImagePreview"
                                    src="{{ isset($user) ? $user->profile_image_url : asset('images/image.png') }}"
                                    class="h-36 w-36 rounded-full object-cover ring-2 ring-gray-200 shadow-sm mb-4"
                                    alt="صورة المستخدم">

                                <input type="file" name="profile_image" id="profileImageInput" class="hidden" />
                                <label for="profileImageInput"
                                    class="cursor-pointer inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path d="M4 5a2 2 0 012-2h2l1-1h2l1 1h2a2 2 0 012 2v3H4V5z" />
                                        <path d="M4 10h12v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5zm6 4a3 3 0 100-6 3 3 0 000 6z" />
                                    </svg>
                                    تغيير الصورة
                                </label>
                            </div>
                        </div>

                        {{-- Form fields --}}
                        <div class="lg:col-span-2 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">الاسم الأول</label>
                                    <input type="text" name="first_name" required
                                        value="{{ old('first_name', $user->first_name ?? '') }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                                    @error('first_name')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">الاسم الأخير</label>
                                    <input type="text" name="last_name" required
                                        value="{{ old('last_name', $user->last_name ?? '') }}"
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                                    @error('last_name')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">البريد الإلكتروني</label>
                                <input type="email" name="email" required value="{{ old('email', $user->email ?? '') }}"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                                @error('email')
                                    <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">الدور</label>
                                <select name="role_id" required
                                    class="w-full rounded-lg border-gray-300 bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">اختر الدور</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Passwords --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">
                                        {{ isset($user) ? 'كلمة المرور الجديدة' : 'كلمة المرور' }}
                                    </label>
                                    <input type="password" name="password" {{ isset($user) ? '' : 'required' }}
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ isset($user) ? 'اترك الحقل فارغًا إن لم ترغب بتغييرها' : 'يجب أن تتكون من 8 أحرف على الأقل' }}
                                    </p>
                                    @error('password')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">تأكيد كلمة المرور</label>
                                    <input type="password" name="password_confirmation"
                                        {{ isset($user) ? '' : 'required' }}
                                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                                </div>
                            </div>

                            {{-- Active --}}
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">حالة الحساب</label>
                                <select name="is_active" required
                                    class="w-full rounded-lg border-gray-300 bg-white focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="1" @selected(old('is_active', $user->is_active ?? 1) == 1)>نشط</option>
                                    <option value="0" @selected(old('is_active', $user->is_active ?? 1) == 0)>معطّل</option>
                                </select>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path d="M17 4v12a2 2 0 01-2 2H5a2 2 0 01-2-2V4h14zM6 2h8v2H6V2z" />
                                        <path d="M7 10h6v2H7v-2z" />
                                    </svg>
                                    {{ isset($user) ? 'تحديث المستخدم' : 'إنشاء المستخدم' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('profileImageInput')?.addEventListener('change', function(e) {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                const img = document.getElementById('profileImagePreview');
                if (img) img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush
