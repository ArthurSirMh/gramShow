@extends('layouts.auth')

@section('title', 'ورود به حساب | gramShow')

@section('content')
<div class="glass-card w-full max-w-md rounded-3xl p-6 sm:p-8 relative z-10">

    <div class="text-center mb-7">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl ig-gradient shadow-lg shadow-pink-500/30 mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
        </div>
        <h1 class="text-3xl font-black tracking-tight">gram<span class="ig-text">Show</span></h1>
        <p class="text-sm text-gray-300 mt-2">خوش برگشتی! وارد حساب کاربریت شو</p>
    </div>

    <!-- نمایش پیام موفقیت (مثلاً بعد از خروج یا ثبت‌نام) -->
    @if (session('status'))
    <div class="mb-5 rounded-xl bg-emerald-500/15 border border-emerald-400/30 px-4 py-3 text-xs text-emerald-200">
        {{ session('status') }}
    </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST" class="space-y-5" novalidate>
        @csrf

        <!-- ایمیل -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-200 mb-1.5">ایمیل</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                placeholder="example@gmail.com"
                class="glass-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-400 outline-none text-left @error('email') border-rose-400/80 @enderror" dir="ltr">
            @error('email')
            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- رمز عبور -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-gray-200">رمز عبور</label>
                <a href="#" class="text-xs text-pink-300 hover:text-pink-200 transition">فراموشی رمز؟</a>
            </div>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    class="glass-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-400 outline-none text-left pr-4 pl-11 @error('password') border-rose-400/80 @enderror" dir="ltr">
                <button type="button" onclick="togglePassword('password')" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition" aria-label="نمایش رمز عبور">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
            @error('password')
            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- مرا به خاطر بسپار -->
        <div class="flex items-center">
            <input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="w-4 h-4 rounded border-white/20 bg-white/10 accent-pink-500 cursor-pointer">
            <label for="remember" class="mr-2 text-xs text-gray-300 cursor-pointer">مرا به خاطر بسپار</label>
        </div>

        <!-- دکمه ارسال -->
        <button type="submit" class="ig-gradient w-full py-3.5 rounded-xl font-bold text-sm text-white shadow-lg shadow-pink-600/30 hover:opacity-95 active:scale-[0.98] transition cursor-pointer">
            ورود به gramShow
        </button>
    </form>

    <div class="mt-7 pt-6 border-t border-white/10 text-center text-sm text-gray-300">
        هنوز حساب کاربری نداری؟
        <a href="{{ route('register') }}" class="font-bold text-pink-400 hover:text-pink-300 transition mr-1">ثبت‌نام کن</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush
