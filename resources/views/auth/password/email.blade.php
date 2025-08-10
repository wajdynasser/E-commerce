<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نسيت كلمة المرور - متجرنا</title>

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
                <h2 class="text-xl font-semibold mt-4">استعادة كلمة المرور</h2>
                <p class="text-gray-500 text-sm">أدخل بريدك الإلكتروني لتصلك رسالة إعادة تعيين كلمة المرور</p>
            </div>

            <!-- Status message -->
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600 bg-green-100 border border-green-200 rounded p-3">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email"
                        class="w-full px-4 py-2 border rounded-md @error('email') border-red-500 @enderror"
                        value="{{ old('email') }}" required autofocus>

                    @error('email')
                        <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-md transition">
                    إرسال رابط إعادة التعيين
                </button>
            </form>

            <!-- Link to login -->
            <div class="text-center mt-6 text-sm">
                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">
                    العودة لتسجيل الدخول
                </a>
            </div>
        </div>
    </div>

</body>
</html>
