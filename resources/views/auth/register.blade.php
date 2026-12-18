@extends('layouts.auth')

@section('title', 'ساخت حساب کاربری | gramShow')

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
        <h1 class="text-3xl font-black tracking-tight">عضویت در gram<span class="ig-text">Show</span></h1>
        <p class="text-sm text-gray-300 mt-2">پل ارتباطی هوشمند بین برندها و پیج‌های اینستاگرام</p>
    </div>

    <form action="{{ route('register.submit') }}" method="POST" class="space-y-4" novalidate>
        @csrf

        <!-- نام و نام خانوادگی -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-200 mb-1.5">نام و نام خانوادگی</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="مثلاً: علی محمدی"
                class="glass-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-400 outline-none @error('name') border-rose-400/80 @enderror">
            @error('name')
                <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- ایمیل -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-200 mb-1.5">ایمیل</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                placeholder="example@gmail.com"
                class="glass-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-400 outline-none text-left @error('email') border-rose-400/80 @enderror" dir="ltr">
            @error('email')
                <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- رمز عبور و تکرار آن -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-200 mb-1.5">رمز عبور</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    placeholder="حداقل ۸ کاراکتر"
                    class="glass-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-400 outline-none text-left @error('password') border-rose-400/80 @enderror" dir="ltr">
                @error('password')
                    <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-200 mb-1.5">تکرار رمز عبور</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    placeholder="••••••••"
                    class="glass-input w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-400 outline-none text-left" dir="ltr">
            </div>
        </div>

        <!-- دکمه ثبت‌نام -->
        <button type="submit" class="ig-gradient w-full py-3.5 rounded-xl font-bold text-sm text-white shadow-lg shadow-pink-600/30 hover:opacity-95 active:scale-[0.98] transition cursor-pointer mt-2">
            ایجاد حساب کاربری
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-white/10 text-center text-sm text-gray-300">
        قبلاً ثبت‌نام کردی؟
        <a href="{{ route('login') }}" class="font-bold text-pink-400 hover:text-pink-300 transition mr-1">وارد شو</a>
    </div>
</div>
@endsection
