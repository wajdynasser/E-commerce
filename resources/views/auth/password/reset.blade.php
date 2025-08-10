<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور - متجرنا</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-md">

            <!-- Header -->
            <div class="text-center mb-6">
                <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600">
                    <i class="fas fa-store-alt mr-2"></i> متجرنا
                </a>
                <h2 class="text-xl font-semibold mt-4">إعادة تعيين كلمة المرور</h2>
                <p class="text-gray-500 text-sm">قم بإدخال بريدك وكلمة المرور الجديدة</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <!-- Reset token -->
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email"
                        class="w-full px-4 py-2 border rounded-md @error('email') border-red-500 @enderror"
                        value="{{ $email ?? old('email') }}" required autofocus autocomplete="email">
                    @error('email')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="mb-5">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">كلمة المرور الجديدة</label>
                    <input id="password" type="password" name="password"
                        class="w-full px-4 py-2 border rounded-md @error('password') border-red-500 @enderror"
                        required autocomplete="new-password">
                    @error('password')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">تأكيد كلمة المرور</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="w-full px-4 py-2 border rounded-md" required autocomplete="new-password">
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-md hover:bg-indigo-700 transition">
                    إعادة تعيين كلمة المرور
                </button>
            </form>

            <!-- Link to login -->
            <div class="text-center mt-6 text-sm">
                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">العودة لتسجيل الدخول</a>
            </div>
        </div>
    </div>

</body>
</html>
