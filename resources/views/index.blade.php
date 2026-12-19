@extends('layouts.dashboard')

@section('title', 'پیشخوان کاربری | gramShow')
@section('page_title', 'پیشخوان کاربری')

@section('content')
<div class="space-y-6">

    <!-- بنر خوش‌آمدگویی و دکمه‌های اقدام سریع -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 relative overflow-hidden">
        <div class="absolute -left-16 -top-16 w-56 h-56 rounded-full ig-gradient opacity-20 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div>
                <h1 class="text-xl sm:text-2xl font-black mb-2">سلام مهدی 👋 به <span class="ig-text">gramShow</span> خوش اومدی</h1>
                <p class="text-sm text-gray-300 max-w-xl leading-relaxed">
                    از اینجا می‌تونی برای محصولاتت آگهی تبلیغاتی ثبت کنی، پیج اینستاگرامت رو معرفی کنی و درخواست‌های همکاری رو مدیریت کنی.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="#" class="ig-gradient px-5 py-3 rounded-xl text-sm font-bold text-white shadow-lg shadow-pink-600/30 hover:opacity-95 active:scale-[0.98] transition">
                    + ثبت آگهی محصول
                </a>
                <a href="#" class="px-5 py-3 rounded-xl text-sm font-bold text-white bg-white/10 hover:bg-white/15 border border-white/15 transition">
                    + ثبت پیج اینستاگرام
                </a>
            </div>
        </div>
    </div>

    <!-- کارت‌های آمار (KPI) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="glass-card glass-card-hover rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-gray-300">آگهی‌های فعال من</span>
                <span class="w-9 h-9 rounded-xl bg-pink-500/20 text-pink-300 flex items-center justify-center text-base">📢</span>
            </div>
            <div class="text-2xl font-black">۴</div>
            <div class="text-[11px] text-emerald-400 mt-1">+۲ آگهی جدید در این هفته</div>
        </div>

        <div class="glass-card glass-card-hover rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-gray-300">پیج‌های ثبت‌شده</span>
                <span class="w-9 h-9 rounded-xl bg-orange-500/20 text-orange-300 flex items-center justify-center text-base">📱</span>
            </div>
            <div class="text-2xl font-black">۲</div>
            <div class="text-[11px] text-gray-400 mt-1">مجموعاً ۱۲۵K فالوور</div>
        </div>

        <div class="glass-card glass-card-hover rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-gray-300">درخواست‌های جدید</span>
                <span class="w-9 h-9 rounded-xl bg-purple-500/20 text-purple-300 flex items-center justify-center text-base">🤝</span>
            </div>
            <div class="text-2xl font-black">۳</div>
            <div class="text-[11px] text-amber-300 mt-1">در انتظار بررسی شما</div>
        </div>

        <div class="glass-card glass-card-hover rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-gray-300">بازدید کل آگهی‌ها</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-base">👁️</span>
            </div>
            <div class="text-2xl font-black">۱,۸۴۰</div>
            <div class="text-[11px] text-emerald-400 mt-1">+۱۸٪ نسبت به ماه گذشته</div>
        </div>
    </div>

    <!-- بخش دو ستونه: آگهی‌های اخیر + درخواست‌های همکاری -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ستون راست (۲/۳ عرض): آخرین آگهی‌های محصول و پیج -->
        <div class="lg:col-span-2 glass-card rounded-3xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base sm:text-lg font-bold">آخرین آگهی‌های شما</h3>
                <a href="#" class="text-xs text-pink-300 hover:text-pink-200 transition">مشاهده همه ←</a>
            </div>

            <div class="space-y-3">
                <!-- آیتم ۱ -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl ig-gradient flex items-center justify-center text-lg shrink-0">🛍️</div>
                        <div>
                            <div class="text-sm font-bold">تبلیغ کالکشن جدید کفش اسپرت</div>
                            <div class="text-xs text-gray-400 mt-1">دسته‌بندی: مد و پوشاک • بودجه: ۳,۵۰۰,۰۰۰ تومان</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-3">
                        <span class="px-3 py-1 rounded-full text-[11px] font-medium bg-emerald-500/20 text-emerald-300 border border-emerald-400/20">تایید شده</span>
                        <a href="#" class="text-xs px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition">مدیریت</a>
                    </div>
                </div>

                <!-- آیتم ۲ -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-purple-500/25 border border-purple-400/30 flex items-center justify-center text-lg shrink-0">📱</div>
                        <div>
                            <div class="text-sm font-bold">پیج @tech_review_ir</div>
                            <div class="text-xs text-gray-400 mt-1">۸۵K فالوور • تعرفه استوری: ۱,۲۰۰,۰۰۰ تومان</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-3">
                        <span class="px-3 py-1 rounded-full text-[11px] font-medium bg-emerald-500/20 text-emerald-300 border border-emerald-400/20">فعال</span>
                        <a href="#" class="text-xs px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition">مدیریت</a>
                    </div>
                </div>

                <!-- آیتم ۳ -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-white/[0.04] border border-white/10 hover:bg-white/[0.08] transition">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-orange-500/25 border border-orange-400/30 flex items-center justify-center text-lg shrink-0">🛍️</div>
                        <div>
                            <div class="text-sm font-bold">معرفی دوره آموزش برنامه‌نویسی وب</div>
                            <div class="text-xs text-gray-400 mt-1">دسته‌بندی: آموزش • بودجه: ۵,۰۰۰,۰۰۰ تومان</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-3">
                        <span class="px-3 py-1 rounded-full text-[11px] font-medium bg-amber-500/20 text-amber-300 border border-amber-400/20">در انتظار تایید</span>
                        <a href="#" class="text-xs px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition">ویرایش</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ستون چپ (۱/۳ عرض): درخواست‌های همکاری اخیر -->
        <div class="glass-card rounded-3xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base sm:text-lg font-bold">درخواست‌های همکاری</h3>
                <span class="text-xs text-gray-400">۳ مورد جدید</span>
            </div>

            <div class="space-y-3.5">
                <!-- درخواست ۱ -->
                <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold">پیج @style_daily</span>
                        <span class="text-[11px] text-gray-400">۲ ساعت پیش</span>
                    </div>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        پیشنهاد تبلیغ استوری + پست برای آگهی «کالکشن کفش اسپرت»
                    </p>
                    <div class="flex items-center gap-2 pt-1">
                        <button type="button" class="flex-1 py-2 rounded-xl ig-gradient text-xs font-bold text-white hover:opacity-95 transition">تایید</button>
                        <button type="button" class="flex-1 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-xs text-gray-200 transition">رد کردن</button>
                    </div>
                </div>

                <!-- درخواست ۲ -->
                <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold">فروشگاه دیجیتال پلاس</span>
                        <span class="text-[11px] text-gray-400">دیروز</span>
                    </div>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        درخواست رزرو استوری در پیج @tech_review_ir برای هفته آینده
                    </p>
                    <div class="flex items-center gap-2 pt-1">
                        <button type="button" class="flex-1 py-2 rounded-xl ig-gradient text-xs font-bold text-white hover:opacity-95 transition">تایید</button>
                        <button type="button" class="flex-1 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-xs text-gray-200 transition">رد کردن</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
