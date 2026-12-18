<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'gramShow')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10 relative overflow-x-hidden text-white">

    <!-- دایره‌های نوری پس‌زمینه -->
    <div class="blob-1 fixed -top-24 -right-24 w-96 h-96 rounded-full bg-[#bc1888]/30 blur-[110px] pointer-events-none"></div>
    <div class="blob-2 fixed -bottom-24 -left-24 w-96 h-96 rounded-full bg-[#f09433]/30 blur-[110px] pointer-events-none"></div>
    <div class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-[#dc2743]/20 blur-[130px] pointer-events-none"></div>

    <!-- کانتینر اصلی: در موبایل تک ستونه، در دسکتاپ دو ستونه (راست: فرم | چپ: برند) -->
    <div class="w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center relative z-10">

        <!-- ستون راست (در RTL اولین المان سمت راست قرار می‌گیرد): فرم ورود یا ثبت‌نام -->
        <div class="w-full flex items-center justify-center lg:justify-start">
            @yield('content')
        </div>

        <!-- ستون چپ (فقط در دسکتاپ نمایش داده می‌شود): آیکون انیمیشن‌دار برند gramShow -->
        <div class="hidden lg:flex flex-col items-center justify-center text-center select-none relative py-10">

            <!-- محفظه آیکون و حلقه‌های انیمیشنی -->
            <div class="relative w-72 h-72 flex items-center justify-center mb-8">

                <!-- هاله نوری تپنده پشت لوگو -->
                <div class="pulse-glow absolute inset-6 rounded-full ig-gradient blur-3xl opacity-50"></div>

                <!-- حلقه چرخان بیرونی -->
                <div class="spin-slow absolute inset-0 rounded-full border border-dashed border-white/25"></div>

                <!-- حلقه شیشه‌ای میانی -->
                <div class="absolute inset-6 rounded-full border border-white/10 bg-white/[0.03] backdrop-blur-sm"></div>

                <!-- آیکون اصلی معلق gramShow -->
                <div class="brand-float relative z-10 w-36 h-36 rounded-[2.2rem] ig-gradient p-[3px] shadow-2xl shadow-pink-600/40">
                    <div class="w-full h-full rounded-[2rem] bg-[#160e29]/85 backdrop-blur-xl flex items-center justify-center relative overflow-hidden">
                        <!-- درخشش شیشه‌ای روی آیکون -->
                        <div class="absolute -top-10 -right-10 w-24 h-24 bg-white/15 rounded-full blur-xl"></div>

                        <!-- آیکون ترکیبی دوربین اینستاگرام و دکمه نمایش (Show) -->
                        <svg class="w-20 h-20 text-white drop-shadow-lg" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="8" width="48" height="48" rx="15" stroke="url(#igStroke)" stroke-width="4" />
                            <circle cx="46" cy="18" r="3" fill="#f09433" />
                            <path d="M27 23.5L41 32L27 40.5V23.5Z" fill="url(#igStroke)" stroke="white" stroke-width="2" stroke-linejoin="round" />
                            <defs>
                                <linearGradient id="igStroke" x1="8" y1="56" x2="56" y2="8" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#f09433" />
                                    <stop offset="0.5" stop-color="#dc2743" />
                                    <stop offset="1" stop-color="#bc1888" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                </div>

                <!-- بج شیشه‌ای شناور بالا راست -->
                <div class="badge-float-1 glass-card absolute top-4 -right-6 px-4 py-2 rounded-2xl flex items-center gap-2 text-xs font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399]"></span>
                    <span>کمپین‌های تبلیغاتی</span>
                </div>

                <!-- بج شیشه‌ای شناور پایین چپ -->
                <div class="badge-float-2 glass-card absolute bottom-6 -left-6 px-4 py-2 rounded-2xl flex items-center gap-2 text-xs font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-pink-400 shadow-[0_0_8px_#f472b6]"></span>
                    <span>پیج‌های معتبر اینستاگرام</span>
                </div>
            </div>

            <!-- نام برند و شعار -->
            <h2 class="text-5xl font-black tracking-tight mb-3">
                gram<span class="ig-text">Show</span>
            </h2>
            <p class="text-gray-300 text-base max-w-sm leading-relaxed">
                بستر هوشمند اتصال <span class="text-white font-semibold">صاحبان کسب‌وکار</span> به <span class="text-white font-semibold">برترین پیج‌های اینستاگرام</span> برای تبلیغات هدفمند
            </p>
        </div>

    </div>

    @stack('scripts')
</body>

</html>
