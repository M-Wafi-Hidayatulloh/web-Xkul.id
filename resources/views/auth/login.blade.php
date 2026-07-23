@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<main class="min-h-screen flex flex-col md:flex-row relative">
    <div class="hidden md:flex md:w-1/2 lg:w-3/5 bg-primary relative overflow-hidden flex-col justify-between p-margin-desktop">
        <div class="relative z-10">
            <div class="flex items-center gap-base">
                <a class="flex items-center gap-base hover:opacity-80 transition-opacity" href="{{ route('login') }}">
                    <span class="material-symbols-outlined text-on-primary text-[40px]">school</span>
                    <h1 class="font-display-lg text-display-lg text-on-primary">XKUL.id</h1>
                </a>
            </div>
        </div>
        <div class="relative z-10 max-w-xl">
            <h2 class="font-headline-lg text-headline-lg text-on-primary mb-stack-md leading-tight">Tingkatkan kehidupan sekolah Anda dengan keterlibatan yang bermakna.</h2>
            <p class="font-body-lg text-body-lg text-primary-fixed-dim opacity-90">Kelola klub ekstrakurikuler, lacak kemajuan, dan temukan gairah baru dalam komunitas siswa yang dinamis.</p>
        </div>
        <div class="relative z-10 flex gap-gutter">
            <div class="flex flex-col">
                <span class="font-headline-lg text-headline-lg text-on-primary">50+</span>
                <span class="font-label-md text-label-md text-primary-fixed-dim uppercase tracking-wider">Ekskul Aktif</span>
            </div>
            <div class="w-px h-12 bg-on-primary/20"></div>
            <div class="flex flex-col">
                <span class="font-headline-lg text-headline-lg text-on-primary">12rb</span>
                <span class="font-label-md text-label-md text-primary-fixed-dim uppercase tracking-wider">Siswa Bergabung</span>
            </div>
            <div class="w-px h-12 bg-on-primary/20"></div>
            <div class="flex flex-col items-center">
                <a href="https://youtu.be/PMEhsPUcdmY?si=-Yy6By-Oz6KUMjki" target="_blank" class="flex items-center gap-1 text-on-primary hover:opacity-80 transition-opacity">
                    <span class="material-symbols-outlined text-[20px]">play_circle</span>
                    <span class="font-label-md text-label-md uppercase tracking-wider">Demo</span>
                </a>
            </div>
        </div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-secondary-container/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary-container/20 rounded-full blur-3xl -ml-48 -mb-48"></div>
    </div>

    <div class="w-full md:w-1/2 lg:w-2/5 min-h-screen flex items-center justify-center p-margin-mobile md:p-margin-desktop bg-surface relative">
        <div class="w-full max-w-md">
            <div class="flex md:hidden items-center justify-center gap-base mb-stack-lg">
                <a class="flex items-center justify-center gap-base hover:opacity-80 transition-opacity" href="{{ route('login') }}">
                    <span class="material-symbols-outlined text-primary text-[32px]">school</span>
                    <h1 class="font-title-md text-title-md text-primary">XKUL.id</h1>
                </a>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-lg md:p-10 shadow-sm relative overflow-hidden">
                <div class="mb-stack-lg">
                    <h3 class="font-headline-lg text-headline-lg text-on-surface mb-stack-sm">Welcome</h3>
                    <p class="text-on-surface-variant font-body-md text-body-md">Masuk dengan email Anda untuk melanjutkan.</p>
                </div>
                <form method="POST" action="{{ route('login') }}" class="space-y-stack-md">
                    @csrf
                    @if($errors->any())
                        <div class="p-3 rounded-lg bg-error-container/20 border border-error/30">
                            <p class="font-body-sm text-body-sm text-error">{{ $errors->first() }}</p>
                        </div>
                    @endif
                    <div class="space-y-stack-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant" for="email">ALAMAT EMAIL</label>
                        <div class="relative">
                            <input class="w-full px-10 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-surface-bright text-on-surface" id="email" name="email" value="{{ old('email') }}" placeholder="email@sekolah.ac.id" required type="email">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">alternate_email</span>
                        </div>
                    </div>
                    <div class="space-y-stack-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant" for="password">KATA SANDI</label>
                        <div class="relative">
                            <input class="w-full px-10 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all bg-surface-bright text-on-surface" id="password" name="password" placeholder="••••••••" required type="password">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-2">
                        <input class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" id="remember" name="remember" type="checkbox">
                        <label class="font-body-md text-body-md text-on-surface-variant cursor-pointer" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="w-full h-[48px] bg-primary text-on-primary font-title-md text-title-md rounded-lg hover:shadow-lg transition-all active:scale-[0.98] mt-stack-md flex items-center justify-center gap-2">
                        <span>Masuk</span>
                        <span class="material-symbols-outlined text-[20px]">login</span>
                    </button>
                </form>
            </div>

            <div class="mt-stack-lg flex justify-between items-center px-stack-sm">
                <p class="font-body-md text-body-md text-on-surface-variant">&copy; 2024 XKUL.id</p>
                <div class="flex gap-stack-md">
                    <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary" href="#">Bantuan</a>
                    <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary" href="#">Privasi</a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
