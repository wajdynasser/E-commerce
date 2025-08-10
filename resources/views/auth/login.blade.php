<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - متجرنا</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">

            <!-- Logo + Heading -->
            <div class="text-center mb-8">
                <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600">
                    <i class="fas fa-store mr-1"></i> متجرنا
                </a>
                <h2 class="text-2xl font-semibold mt-4">مرحباً بعودتك</h2>
                <p class="text-gray-500 text-sm">قم بتسجيل الدخول للمتابعة إلى حسابك</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm text-gray-700 mb-1">البريد الإلكتروني</label>
                    <div class="relative">
                        <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" id="email" required autofocus
                            class="w-full pr-10 pl-4 py-2 border rounded-md focus:outline-none focus:ring focus:ring-indigo-500 @error('email') border-red-500 @enderror"
                            placeholder="example@email.com" value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label for="password" class="block text-sm text-gray-700 mb-1">كلمة المرور</label>
                    <div class="relative">
                        <span class="absolute right-3 top-3 text-gray-400"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password" required
                            class="w-full pr-10 pl-4 py-2 border rounded-md focus:outline-none focus:ring focus:ring-indigo-500 @error('password') border-red-500 @enderror"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember & Forgot -->
                <div class="flex justify-between items-center mb-6 text-sm">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="mr-2 text-gray-700">تذكرني</span>
                    </label>
                    <a href="#" class="text-indigo-600 hover:underline">نسيت كلمة المرور؟</a>
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition">
                    تسجيل الدخول
                </button>

                <!-- Register -->
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-600">ليس لديك حساب؟
                        <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">أنشئ حساب جديد</a>
                    </p>
                </div>

                <!-- OR -->
                <div class="mt-6 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white px-2 text-gray-500">أو تسجيل دخول بواسطة</span>
                    </div>
                </div>

                <!-- Social Login -->
                <div class="mt-6 grid grid-cols-2 gap-4">
                    <a href="#" class="flex items-center justify-center border rounded-lg py-2 hover:bg-gray-100">
                        <i class="fab fa-google text-red-500 mr-2"></i> جوجل
                    </a>
                    <a href="#" class="flex items-center justify-center border rounded-lg py-2 hover:bg-gray-100">
                        <i class="fab fa-facebook text-blue-600 mr-2"></i> فيسبوك
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
