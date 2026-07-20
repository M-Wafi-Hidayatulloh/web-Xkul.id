@extends('layouts.eduextra')

@section('title', 'Dashboard Siswa')

@section('content')
<main class="max-w-container-max mx-auto px-margin-desktop py-stack-lg">
@if(!$user)
    <div class="text-center py-20">
        <span class="material-symbols-outlined text-outline text-6xl mb-4">account_circle</span>
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Belum Mendaftar?</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant mb-6">Jelajahi ekskul dan daftar untuk mulai bergabung!</p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:opacity-90 transition-all">
            <span class="material-symbols-outlined">explore</span> Jelajahi Ekskul
        </a>
    </div>
@else
    <section class="mb-stack-lg">
        <div class="bg-primary-container rounded-xl p-8 text-on-primary flex flex-col md:flex-row items-center justify-between overflow-hidden relative">
            <div class="relative z-10 space-y-2">
                <h1 class="font-display-lg text-display-lg">Halo, {{ $user->name }}!</h1>
                <p class="font-body-lg text-body-lg opacity-90 max-w-xl">
                    Anda terdaftar di {{ $todaySessions }} ekskul.
                    @if($newNotifications > 0) <span class="bg-on-primary/20 text-on-primary px-2 py-0.5 rounded-full text-sm font-bold">{{ $newNotifications }} notifikasi baru</span> @endif
                </p>
                <div class="pt-4 flex gap-3">
                    <a class="bg-on-primary text-primary px-6 py-3 rounded-lg font-bold hover:bg-surface-bright transition-all flex items-center justify-center" href="{{ route('home') }}">Jelajahi Ekskul Baru</a>
                </div>
            </div>
        </div>
    </section>

    <div class="bento-grid">
        <div class="col-span-12 lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-md flex flex-col items-center justify-center text-center">
            <div class="w-full mb-4 flex justify-between items-center">
                <span class="font-title-md text-title-md text-primary">ID Keanggotaan</span>
                <span class="material-symbols-outlined text-outline">verified</span>
            </div>
            <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" id="avatar-form">
                @csrf
                <div class="relative w-24 h-24 mx-auto mb-4 group cursor-pointer" onclick="document.getElementById('avatar-input').click()">
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-primary-fixed-dim">
                        @if($user->avatar)
                            <img class="w-full h-full object-cover" id="avatar-preview" src="{{ $user->avatar }}" alt="{{ $user->name }}">
                        @else
                            <div class="w-full h-full bg-primary-container flex items-center justify-center" id="avatar-preview">
                                <span class="text-on-primary text-display-lg font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-white text-3xl">camera_alt</span>
                    </div>
                    <input type="file" id="avatar-input" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" onchange="document.getElementById('avatar-form').submit()">
                </div>
            </form>
            <h3 class="font-title-md text-title-md mb-1">{{ $user->name }}</h3>
            <p class="font-label-md text-label-md text-outline uppercase tracking-widest">ID Siswa: EDU-{{ date('Y') }}-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
            <p class="mt-2 font-body-sm text-body-sm text-on-surface-variant">{{ $user->class ?? '-' }} | {{ $user->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-6 w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border border-error/30 text-error hover:bg-error-container/10 transition-all font-medium">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    Keluar
                </button>
            </form>
        </div>

        <div class="col-span-12 lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-title-md text-title-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">calendar_month</span>
                    Jadwal Minggu Ini
                </h2>
                <a href="{{ route('home') }}" class="text-primary font-bold text-sm hover:underline">Jelajahi Ekskul</a>
            </div>
            <div class="space-y-4">
                @forelse($scheduleItems as $item)
                    <div class="flex items-center gap-4 p-4 rounded-lg bg-secondary-container/30 border-l-4 border-secondary">
                        <div class="bg-secondary p-2 rounded-lg text-on-secondary">
                            <span class="material-symbols-outlined">rocket_launch</span>
                        </div>
                        <div class="flex-grow">
                            <h4 class="font-body-lg font-bold">{{ $item->extracurricular->name }}</h4>
                            <p class="text-body-md text-on-surface-variant">{{ $item->extracurricular->schedule }}</p>
                        </div>
                        <span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-xs font-bold">Aktif</span>
                    </div>
                @empty
                    <div class="flex gap-4">
                        <div class="flex-grow flex items-center justify-center border-2 border-dashed border-outline-variant rounded-lg p-4 opacity-50">
                            <span class="font-body-md text-on-surface-variant">Tidak ada aktivitas terjadwal</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-span-12 lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-title-md text-title-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">groups</span>
                    Ekskul Terdaftar Saya
                </h2>
                <span class="font-label-md text-label-md text-outline">{{ $registeredCount }} Pendaftaran Aktif</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($registeredClubs as $reg)
                    <div class="border border-outline-variant rounded-lg overflow-hidden flex flex-col hover:shadow-md transition-all group">
                        <div class="h-24 relative bg-gray-200">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $reg->extracurricular->image_display }}" alt="{{ $reg->extracurricular->name }}">
                            <div class="absolute top-2 right-2 bg-primary text-white text-[10px] px-2 py-1 rounded font-bold uppercase">Anggota</div>
                        </div>
                        <div class="p-4 flex-grow">
                            <h4 class="font-body-lg font-bold">{{ $reg->extracurricular->name }}</h4>
                            <p class="text-xs text-on-surface-variant mt-1">{{ $reg->extracurricular->schedule }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <form method="POST" action="{{ route('activities.leave', $reg->extracurricular) }}" onsubmit="return confirm('Yakin ingin keluar dari {{ $reg->extracurricular->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="flex items-center gap-1 text-xs text-error hover:underline font-medium">
                                        <span class="material-symbols-outlined text-[14px]">logout</span> Keluar
                                    </button>
                                </form>
                                <a href="{{ route('home') }}" class="text-primary text-xs font-bold hover:underline">Cari Ekskul</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 border-2 border-dashed border-outline-variant rounded-lg p-8 text-center">
                        <p class="text-on-surface-variant">Belum terdaftar di ekskul apapun.</p>
                        <a href="{{ route('home') }}" class="text-primary font-bold text-sm hover:underline mt-2 inline-block">Jelajahi Ekskul</a>
                    </div>
                @endforelse
            </div>
        </div>

        @if($waitingRegs->isNotEmpty())
        <div class="col-span-12 lg:col-span-7 bg-surface-container-lowest border border-amber-200 rounded-xl p-stack-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-title-md text-title-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-600">hourglass</span>
                    Waiting List
                </h2>
                <span class="font-label-md text-label-md text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">{{ $waitingRegs->count() }} Menunggu</span>
            </div>
            <div class="space-y-3">
                @foreach($waitingRegs as $reg)
                    <div class="flex items-center gap-3 p-3 rounded-lg bg-amber-50 border border-amber-200">
                        <span class="material-symbols-outlined text-amber-600">hourglass_empty</span>
                        <div class="flex-1">
                            <p class="font-body-md font-bold text-on-surface">{{ $reg->extracurricular->name }}</p>
                            <p class="text-xs text-on-surface-variant">Menunggu kursi tersedia</p>
                        </div>
                        <form method="POST" action="{{ route('activities.leave', $reg->extracurricular) }}" onsubmit="return confirm('Batalkan waiting list?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-error hover:underline">Batal</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="col-span-12 lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-title-md text-title-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">notifications_active</span>
                    Notifikasi Terbaru
                </h2>
                @if($newNotifications > 0)<span class="bg-error text-on-error px-2 py-0.5 rounded-full text-[10px] font-bold">{{ $newNotifications }} BARU</span>@endif
            </div>
            <div class="space-y-3">
                @forelse($studentNotifs as $notif)
                    <div class="p-3 rounded-lg bg-surface hover:bg-surface-container-high transition-colors border border-transparent hover:border-outline-variant">
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full {{ $notif->read_at ? 'bg-outline/20' : 'bg-error' }} mt-2 flex-shrink-0"></div>
                            <div>
                                <p class="font-body-md font-bold text-on-surface">{{ $notif->message }}</p>
                                <span class="text-[10px] text-outline mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <span class="material-symbols-outlined text-outline text-3xl mb-2">notifications_off</span>
                        <p class="text-sm text-on-surface-variant">Belum ada notifikasi</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endif
</main>

<div class="fixed bottom-8 right-8 z-40">
    <a href="{{ route('home') }}" class="w-14 h-14 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition-all group">
        <span class="material-symbols-outlined text-3xl">add</span>
        <span class="absolute right-full mr-4 bg-primary text-on-primary px-3 py-1 rounded text-sm font-bold opacity-0 group-hover:opacity-100 whitespace-nowrap transition-opacity">Cari Aktivitas Baru</span>
    </a>
</div>
@endsection
