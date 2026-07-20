@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-background">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a class="inline-flex items-center gap-2 hover:opacity-80 transition-opacity" href="{{ route('login') }}">
                <span class="material-symbols-outlined text-primary text-[32px]">school</span>
                <h1 class="font-display-lg text-4xl font-bold text-primary">XKUL.id</h1>
            </a>
            <p class="text-on-surface-variant mt-2">Kelola Ekskul Sekolah Anda</p>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-6 text-center">Buat Akun</h2>
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                @if($errors->any())
                    <div class="p-3 rounded-lg bg-error-container/20 border border-error/30">
                        @foreach($errors->all() as $error) <p class="font-body-sm text-body-sm text-error">{{ $error }}</p> @endforeach
                    </div>
                @endif
                <div class="space-y-2">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="name">Nama Lengkap <span class="text-error">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="John Doe"
                        class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="email">Email <span class="text-error">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="your@email.com"
                        class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="password">Kata Sandi <span class="text-error">*</span></label>
                    <input id="password" name="password" type="password" required placeholder="Min. 8 karakter"
                        class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="password_confirmation">Konfirmasi Kata Sandi <span class="text-error">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi"
                        class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <button type="submit" class="w-full py-3 bg-primary text-on-primary rounded-lg font-bold hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                    Daftar <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </form>
            <p class="text-center mt-6 font-body-sm text-body-sm text-on-surface-variant">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
