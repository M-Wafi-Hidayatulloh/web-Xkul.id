@extends('layouts.admin')

@section('title', 'Buat Ekskul Baru')
@section('page-title', 'Buat Ekskul Baru')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif; }
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        display: inline-block;
        line-height: 1;
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
<div class="p-8 max-w-5xl mx-auto">
    <div class="mb-10">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Buat Ekskul Baru</h2>
        <p class="font-body-lg text-on-surface-variant">Lengkapi informasi di bawah ini untuk mendaftarkan kegiatan ekstrakurikuler baru ke dalam sistem.</p>
    </div>

    <form method="POST" action="{{ route('admin.extracurriculars.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <section class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant transition-shadow duration-300 hover:shadow-md">
            <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                <span class="material-symbols-outlined text-primary">info</span>
                <h3 class="font-title-md text-primary">Informasi Utama Ekskul</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block font-label-md text-on-surface-variant" for="name">Nama Ekskul <span class="text-error">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('name') border-error @enderror"
                        placeholder="Contoh: Robotika Dasar">
                    @error('name')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-on-surface-variant" for="category">Kategori <span class="text-error">*</span></label>
                    <select id="category" name="category" required
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all bg-white @error('category') border-error @enderror">
                        <option value="">Pilih kategori...</option>
                        <option value="Sains & Teknologi" {{ old('category') == 'Sains & Teknologi' ? 'selected' : '' }}>Sains &amp; Teknologi</option>
                        <option value="Olahraga" {{ old('category') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                        <option value="Seni & Budaya" {{ old('category') == 'Seni & Budaya' ? 'selected' : '' }}>Seni &amp; Budaya</option>
                        <option value="Bahasa & Sastra" {{ old('category') == 'Bahasa & Sastra' ? 'selected' : '' }}>Bahasa &amp; Sastra</option>
                        <option value="Kepemimpinan" {{ old('category') == 'Kepemimpinan' ? 'selected' : '' }}>Kepemimpinan</option>
                        <option value="STEM" {{ old('category') == 'STEM' ? 'selected' : '' }}>STEM</option>
                        <option value="Musik & Seni" {{ old('category') == 'Musik & Seni' ? 'selected' : '' }}>Musik &amp; Seni</option>
                        <option value="Akademik" {{ old('category') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                    </select>
                    @error('category')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 space-y-2">
                    <label class="block font-label-md text-on-surface-variant" for="description">Deskripsi Kegiatan <span class="text-error">*</span></label>
                    <textarea id="description" name="description" rows="4" required
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('description') border-error @enderror"
                        placeholder="Jelaskan visi, misi, dan aktivitas utama kegiatan ini...">{{ old('description') }}</textarea>
                    @error('description')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 space-y-2">
                    <label class="block font-label-md text-on-surface-variant" for="image">Foto Ekskul</label>
                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-white file:font-bold file:cursor-pointer hover:file:opacity-90 @error('image') border-error @enderror">
                    @error('image')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant transition-shadow duration-300 hover:shadow-md">
            <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                <span class="material-symbols-outlined text-primary">schedule</span>
                <h3 class="font-title-md text-primary">Pengaturan Waktu &amp; Tempat</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block font-label-md text-on-surface-variant" for="schedule">Jadwal Kegiatan <span class="text-error">*</span></label>
                    <input id="schedule" name="schedule" type="text" value="{{ old('schedule') }}" required
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('schedule') border-error @enderror"
                        placeholder="Senin & Rabu, 15:00-17:00">
                    @error('schedule')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-on-surface-variant" for="total_slots">Kuota Maksimal Siswa <span class="text-error">*</span></label>
                    <input id="total_slots" name="total_slots" type="number" min="1" value="{{ old('total_slots', 30) }}" required
                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('total_slots') border-error @enderror">
                    @error('total_slots')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <div class="flex items-center justify-between pt-8 border-t border-outline-variant">
            <a href="{{ route('admin.extracurriculars') }}" class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-bold hover:bg-surface-container-high transition-colors">
                Batal
            </a>
            <button type="submit" class="px-10 py-3 rounded-lg bg-primary text-white font-bold hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all flex items-center gap-2">
                <span>Publikasikan Ekskul</span>
                <span class="material-symbols-outlined text-[20px]">send</span>
            </button>
        </div>
    </form>
</div>
@endsection