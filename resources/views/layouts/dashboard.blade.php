<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'داشبورد | gramShow')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="min-h-screen text-white overflow-x-hidden relative">

    <!-- دایره‌های نوری پس‌زمینه -->
    <div class="fixed -top-28 -right-28 w-96 h-96 rounded-full bg-[#bc1888]/25 blur-[120px] pointer-events-none"></div>
    <div class="fixed -bottom-28 -left-28 w-96 h-96 rounded-full bg-[#f09433]/25 blur-[120px] pointer-events-none"></div>

    <!-- لایه تیره پشت منوی موبایل -->
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <div class="min-h-screen flex relative z-10">

        <!-- سایدبار (ثابت در دسکتاپ، کشویی در موبایل) -->
        <aside id="sidebar" class="fixed lg:sticky top-0 right-0 z-50 h-screen w-72 glass-panel border-l border-white/10 flex flex-col justify-between p-5 transform translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

            <div>
                <!-- لوگو و دکمه بستن در موبایل -->
                <div class="flex items-center justify-between pb-6 mb-6 border-b border-white/10">
                    <a href="/dashboard" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl ig-gradient flex items-center justify-center shadow-lg shadow-pink-600/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </div>
                        <span class="text-2xl font-black tracking-tight">gram<span class="ig-text">Show</span></span>
                    </a>
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl hover:bg-white/10 text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- منوی ناوبری -->
                <nav class="space-y-2 text-sm">
                    <a href="/dashboard" class="nav-item-active flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition">
                        <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>پیشخوان</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-300 hover:text-white hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                        <span>آگهی‌های محصول من</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-300 hover:text-white hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                        </svg>
                        <span>پیج‌های اینستاگرام من</span>
                    </a>

                    <a href="#" class="flex items-center justify-between px-4 py-3 rounded-2xl text-gray-300 hover:text-white hover:bg-white/10 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <span>درخواست‌های همکاری</span>
                        </div>
                        <span class="px-2 py-0.5 text-[11px] font-bold rounded-full ig-gradient text-white">۳</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-gray-300 hover:text-white hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>پروفایل و تنظیمات</span>
                    </a>
                </nav>
            </div>

            <!-- کارت خروج پایین سایدبار -->
            <div class="pt-4 border-t border-white/10">
                <a href="/login" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-rose-300 hover:text-rose-200 hover:bg-rose-500/15 transition text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>خروج از حساب</span>
                </a>
            </div>
        </aside>

        <!-- بخش اصلی صفحه (هدر + محتوا) -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- هدر بالا (Topbar) -->
            <header class="sticky top-0 z-30 glass-panel border-b border-white/10 px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3">
                        <!-- دکمه همبرگری موبایل -->
                        <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold">@yield('page_title', 'پیشخوان')</h2>
                            <p class="text-xs text-gray-400 hidden sm:block">مدیریت هوشمند تبلیغات و پیج‌های اینستاگرام</p>
                        </div>
                    </div>

                    <!-- جستجو + اعلان + آواتار کاربر -->
                    <div class="flex items-center gap-3">
                        <div class="hidden md:block relative w-64">
                            <input type="text" placeholder="جستجو در آگهی‌ها و پیج‌ها..." class="glass-input w-full rounded-xl pr-10 pl-4 py-2 text-xs text-white placeholder-gray-400 outline-none">
                            <svg class="w-4 h-4 text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <button type="button" class="relative p-2.5 rounded-xl bg-white/10 hover:bg-white/15 transition">
                            <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-pink-500"></span>
                        </button>

                        <div class="flex items-center gap-2.5 pr-2 border-r border-white/10">
                            <div class="w-9 h-9 rounded-xl ig-gradient flex items-center justify-center font-bold text-sm shadow-md">
                                م
                            </div>
                            <div class="hidden sm:block text-right">
                                <div class="text-xs font-bold">مهدی محمودی</div>
                                <div class="text-[11px] text-gray-400">کاربر فعال</div>
                            </div>
                        </div>
                    </div>

                </div>
            </header>

            <!-- محتوای اختصاصی هر صفحه -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
