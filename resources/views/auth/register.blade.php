<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - متجرنا</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">

            <!-- Logo -->
            <div class="text-center mb-8">
                <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600">
                    <i class="fas fa-store mr-2"></i> متجرنا
                </a>
                <h2 class="text-2xl font-semibold mt-4">إنشاء حساب جديد</h2>
                <p class="text-gray-500 text-sm">املأ البيانات أدناه للانضمام إلينا</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <!-- First + Last Name -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                    <div>
                        <label for="first_name" class="text-sm text-gray-700">الاسم الأول</label>
                        <div class="relative">
                            <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-user"></i></span>
                            <input type="text" name="first_name" id="first_name" required
                                class="w-full pr-10 pl-4 py-2 border rounded-md @error('first_name') border-red-500 @enderror"
                                value="{{ old('first_name') }}" placeholder="محمد">
                        </div>
                        @error('first_name')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="text-sm text-gray-700">الاسم الأخير</label>
                        <div class="relative">
                            <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-user"></i></span>
                            <input type="text" name="last_name" id="last_name" required
                                class="w-full pr-10 pl-4 py-2 border rounded-md @error('last_name') border-red-500 @enderror"
                                value="{{ old('last_name') }}" placeholder="أحمد">
                        </div>
                        @error('last_name')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Profile Image -->
                <div class="mb-5">
                    <label for="profile_image" class="text-sm text-gray-700">صورة الملف الشخصي (اختياري)</label>
                    <input type="file" name="profile_image" id="profile_image"
                        class="w-full text-sm mt-1 border rounded-md @error('profile_image') border-red-500 @enderror">
                    @error('profile_image')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="text-sm text-gray-700">البريد الإلكتروني</label>
                    <div class="relative">
                        <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" id="email" required
                            class="w-full pr-10 pl-4 py-2 border rounded-md @error('email') border-red-500 @enderror"
                            value="{{ old('email') }}" placeholder="you@example.com">
                    </div>
                    @error('email')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password + Confirmation -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                    <div>
                        <label for="password" class="text-sm text-gray-700">كلمة المرور</label>
                        <div class="relative">
                            <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" id="password" required
                                class="w-full pr-10 pl-4 py-2 border rounded-md @error('password') border-red-500 @enderror"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="text-sm text-gray-700">تأكيد كلمة المرور</label>
                        <div class="relative">
                            <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="w-full pr-10 pl-4 py-2 border rounded-md" placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <!-- Terms -->
                <div class="mb-6">
                    <label class="flex items-center text-sm">
                        <input type="checkbox" name="terms" required class="rounded border-gray-300 text-indigo-600 shadow-sm">
                        <span class="mr-2">أوافق على <a href="#" class="text-indigo-600 hover:underline">الشروط والأحكام</a></span>
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-md font-semibold hover:bg-indigo-700 transition">
                    إنشاء حساب
                </button>

                <!-- Already have account -->
                <div class="text-center mt-6 text-sm">
                    لديك حساب بالفعل؟
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">سجل الدخول الآن</a>
                </div>

                <!-- Divider -->
                <div class="relative mt-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white px-2 text-gray-500">أو باستخدام</span>
                    </div>
                </div>

                <!-- Social buttons -->
                <div class="mt-6 grid grid-cols-2 gap-4">
                    <a href="#" class="flex justify-center items-center border rounded-md py-2 hover:bg-gray-100">
                        <i class="fab fa-google text-red-500 mr-2"></i> جوجل
                    </a>
                    <a href="#" class="flex justify-center items-center border rounded-md py-2 hover:bg-gray-100">
                        <i class="fab fa-facebook text-blue-600 mr-2"></i> فيسبوك
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
