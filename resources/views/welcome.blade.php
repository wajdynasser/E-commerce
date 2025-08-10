<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجرنا الإلكتروني</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }

        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1607082350899-7e105aa886ae?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600">
                <i class="fas fa-store mr-2"></i> متجرنا
            </a>

            <div class="hidden md:flex space-x-4">
                <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2">الرئيسية</a>
                <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2">المنتجات</a>
                <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2">الفئات</a>
                <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2">عنّا</a>
                <a href="#" class="text-gray-700 hover:text-indigo-600 px-3 py-2">تواصل معنا</a>
            </div>

            <div class="flex items-center space-x-2">
                @auth
                    <a href="{{ route('home') }}" class="px-4 py-2 text-indigo-600 hover:bg-indigo-50 rounded-lg">لوحة
                        التحكم</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-indigo-600 hover:bg-indigo-50 rounded-lg">تسجيل
                        الدخول</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">إنشاء حساب</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-bg text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">كل ما تحتاجه، يصلك إلى باب منزلك</h1>
            <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">تسوق الآن من أفضل المنتجات، بأفضل الأسعار وخدمة توصيل
                سريعة</p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('register') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg text-lg font-medium">
                    ابدأ الآن
                </a>
                <a href="#"
                    class="bg-white text-indigo-600 hover:bg-gray-100 px-6 py-3 rounded-lg text-lg font-medium">
                    تصفح المنتجات
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">لماذا نحن؟</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6 border rounded-lg hover:shadow-lg">
                    <div class="text-indigo-600 text-4xl mb-4">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">شحن سريع</h3>
                    <p class="text-gray-600">نوصل طلبك خلال 24-48 ساعة في جميع أنحاء المملكة</p>
                </div>
                <div class="text-center p-6 border rounded-lg hover:shadow-lg">
                    <div class="text-indigo-600 text-4xl mb-4">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">دفع آمن</h3>
                    <p class="text-gray-600">طرق دفع متعددة وآمنة 100% لحماية معلوماتك</p>
                </div>
                <div class="text-center p-6 border rounded-lg hover:shadow-lg">
                    <div class="text-indigo-600 text-4xl mb-4">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">دعم على مدار الساعة</h3>
                    <p class="text-gray-600">فريق الدعم جاهز لمساعدتك في أي وقت</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4 grid md:grid-cols-4 gap-8 text-sm">
            <div>
                <h4 class="text-lg font-bold mb-4">عن المتجر</h4>
                <p class="text-gray-300">نقدم تجربة تسوق إلكتروني مريحة وسهلة لجميع الفئات، مع أفضل المنتجات والأسعار.
                </p>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">روابط سريعة</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-white">الرئيسية</a></li>
                    <li><a href="#" class="hover:text-white">المنتجات</a></li>
                    <li><a href="#" class="hover:text-white">من نحن</a></li>
                    <li><a href="#" class="hover:text-white">اتصل بنا</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">فئات شائعة</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-white">ملابس رجالية</a></li>
                    <li><a href="#" class="hover:text-white">ملابس نسائية</a></li>
                    <li><a href="#" class="hover:text-white">أجهزة إلكترونية</a></li>
                    <li><a href="#" class="hover:text-white">إكسسوارات</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">معلومات التواصل</h4>
                <ul class="space-y-2">
                    <li><i class="fas fa-map-marker-alt mr-2"></i> الرياض، السعودية</li>
                    <li><i class="fas fa-phone mr-2"></i> +966 11 123 4567</li>
                    <li><i class="fas fa-envelope mr-2"></i> support@mystore.com</li>
                </ul>
            </div>
        </div>
        <div class="text-center text-gray-400 mt-8 border-t pt-6 text-sm">
            © {{ date('Y') }} متجرنا. جميع الحقوق محفوظة.
        </div>
    </footer>

</body>

</html>
