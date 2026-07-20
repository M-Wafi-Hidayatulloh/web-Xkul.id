@extends('layouts.pembina')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="p-gutter max-w-2xl">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8">
        <div class="flex flex-col items-center text-center mb-8">
            <form method="POST" action="{{ route('pembina.profile.avatar') }}" enctype="multipart/form-data">
                @csrf
                <div class="relative w-24 h-24 mx-auto mb-4 group cursor-pointer" onclick="this.querySelector('input').click()">
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-primary-fixed-dim">
                        @if($user->avatar)
                            <img class="w-full h-full object-cover" src="{{ $user->avatar }}" alt="{{ $user->name }}">
                        @else
                            <div class="w-full h-full bg-primary-container flex items-center justify-center">
                                <span class="text-on-primary text-display-lg font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-white text-3xl">camera_alt</span>
                    </div>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" onchange="this.form.submit()">
                </div>
            </form>
            <h3 class="font-title-md text-title-md text-on-surface">{{ $user->name }}</h3>
            <p class="font-body-md text-on-surface-variant">{{ $user->email }}</p>
            <span class="mt-2 px-3 py-1 rounded-full text-xs font-bold bg-primary-container text-on-primary">Pembina {{ $user->managedExtracurricular->name ?? '' }}</span>
        </div>

        <div class="border-t border-outline-variant pt-6">
            <dl class="space-y-4">
                <div class="flex justify-between">
                    <dt class="font-label-md text-label-md text-outline">Nama</dt>
                    <dd class="font-body-md text-on-surface">{{ $user->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="font-label-md text-label-md text-outline">Email</dt>
                    <dd class="font-body-md text-on-surface">{{ $user->email }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="font-label-md text-label-md text-outline">Ekskul</dt>
                    <dd class="font-body-md text-on-surface">{{ $user->managedExtracurricular->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="font-label-md text-label-md text-outline">Bergabung</dt>
                    <dd class="font-body-md text-on-surface">{{ $user->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        <div class="border-t border-outline-variant pt-6 mt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border border-error/30 text-error hover:bg-error-container/10 transition-all font-medium">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
