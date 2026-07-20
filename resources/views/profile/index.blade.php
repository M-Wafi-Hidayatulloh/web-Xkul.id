@extends('layouts.eduextra')

@section('title', 'Profil')

@section('content')
<section class="py-16">
    <div class="max-w-container-max mx-auto px-margin-desktop">
        <div class="mb-12">
            <h1 class="font-headline-lg text-headline-lg text-on-background mb-2">Profil Saya</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Kelola informasi akun Anda.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="md:col-span-1">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 text-center">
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
                    <h3 class="font-title-md text-title-md text-on-surface mb-1">{{ $user->name }}</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4">{{ $user->email }}</p>
                    <div class="bg-surface-container-low rounded-lg p-4 mb-4">
                        <span class="text-label-md font-label-md text-on-surface-variant">Active Registrations</span>
                        <p class="font-display-lg text-display-lg text-primary mt-1">{{ $registrationCount }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border border-error/30 text-error hover:bg-error-container/10 transition-all font-bold">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
            <div class="md:col-span-2">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8">
                    <h3 class="font-title-md text-title-md text-on-surface mb-6">Edit Profile</h3>
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf @method('PUT')
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="name">Nama Lengkap <span class="text-error">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('name') border-error @enderror">
                                @error('name')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="email">Email <span class="text-error">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('email') border-error @enderror">
                                @error('email')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="class">Kelas</label>
                                <input id="class" name="class" type="text" value="{{ old('class', $user->class) }}" class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="major">Jurusan</label>
                                <input id="major" name="major" type="text" value="{{ old('major', $user->major) }}" class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="phone">Nomor Telepon</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="address">Alamat</label>
                                <textarea id="address" name="address" rows="2" class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none">{{ old('address', $user->address) }}</textarea>
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="password">Password Baru</label>
                                <input id="password" name="password" type="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('password') border-error @enderror">
                                @error('password')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md font-label-md text-on-surface-variant block" for="password_confirmation">Konfirmasi Password</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password baru" class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            </div>
                        </div>
                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:opacity-90 transition-opacity flex items-center gap-2">
                                <span class="material-symbols-outlined">save</span> Simpan Perubahan
                            </button>
                            <a href="{{ route('home') }}" class="border border-outline-variant text-on-surface-variant px-8 py-3 rounded-lg font-bold hover:bg-surface-container-low transition-all">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
