<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KuaKhunPlub - ครัวคุณพลับ</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans bg-green-50 text-gray-800">
    <div class="flex flex-col min-h-screen">

        <!-- Header -->
        <header class="bg-white/90 backdrop-blur shadow-sm sticky top-0 z-50">
            <nav class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="text-2xl font-extrabold text-orange-500 flex items-center gap-2">
                        🍳 <span class="text-green-700">KuaKhunPlub</span>
                    </a>

                    <div class="flex items-center gap-x-4">
                        @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-gray-600 hover:text-primary transition">
                            เข้าสู่ระบบ
                        </a>
                        @endif
                    </div>
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <section
            class="flex-1 flex flex-col items-center justify-center text-center px-4 py-16 bg-gradient-to-b from-green-50 to-orange-50">
            <h1 class="text-4xl md:text-5xl font-extrabold text-green-800 mb-4">
                ยินดีต้อนรับสู่ <span class="text-orange-500">ครัวคุณพลับ 🍳</span>
            </h1>
            <p class="text-gray-700 text-lg max-w-2xl">
                เสิร์ฟความอร่อยด้วยหัวใจ ❤️ อาหารสด สะอาด และรสชาติกลมกล่อมแบบบ้าน ๆ
                ที่พร้อมให้คุณลิ้มลองทุกเมนู
            </p>

        </section>

        <!-- Footer -->
        <footer class="bg-green-700 text-green-50 text-center py-4 mt-auto">
            <p>© 2025 ครัวคุณพลับ | พัฒนาโดย ทีมงานครัวคุณพลับ 💚</p>
        </footer>
    </div>
</body>

</html>