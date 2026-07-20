@extends('layouts.admin')

@section('title', 'Edit Ekskul')
@section('page-title', 'Edit Ekskul')

@section('content')
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 max-w-2xl">
    <form method="POST" action="{{ route('admin.extracurriculars.update', $extracurricular) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        <div class="space-y-2">
            <label class="font-label-md text-label-md text-on-surface-variant block" for="name">Nama Ekskul <span class="text-error">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $extracurricular->name) }}" required
                class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('name') border-error @enderror">
            @error('name')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="font-label-md text-label-md text-on-surface-variant block" for="category">Kategori <span class="text-error">*</span></label>
                <input id="category" name="category" type="text" value="{{ old('category', $extracurricular->category) }}" required
                    class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('category') border-error @enderror">
                @error('category')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="space-y-2">
                <label class="font-label-md text-label-md text-on-surface-variant block" for="total_slots">Total Kuota <span class="text-error">*</span></label>
                <input id="total_slots" name="total_slots" type="number" min="1" value="{{ old('total_slots', $extracurricular->total_slots) }}" required
                    class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('total_slots') border-error @enderror">
                @error('total_slots')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="space-y-2">
            <label class="font-label-md text-label-md text-on-surface-variant block" for="schedule">Jadwal <span class="text-error">*</span></label>
            <input id="schedule" name="schedule" type="text" value="{{ old('schedule', $extracurricular->schedule) }}" required
                class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('schedule') border-error @enderror">
            @error('schedule')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-2">
            <label class="font-label-md text-label-md text-on-surface-variant block" for="description">Deskripsi <span class="text-error">*</span></label>
            <textarea id="description" name="description" rows="4" required
                class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all @error('description') border-error @enderror">{{ old('description', $extracurricular->description) }}</textarea>
            @error('description')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="space-y-2">
            <label class="font-label-md text-label-md text-on-surface-variant block" for="image">Foto Ekskul</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/jpg,image/webp"
                class="w-full px-4 py-3 bg-white border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-white file:font-bold file:cursor-pointer hover:file:opacity-90 @error('image') border-error @enderror">
            @if($extracurricular->image_url)
                <p class="text-xs text-on-surface-variant mt-1">Gambar saat ini: {{ basename($extracurricular->image_url) }}</p>
            @endif
            @error('image')<p class="font-body-sm text-body-sm text-error mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_open" id="is_open" value="1" {{ old('is_open', $extracurricular->is_open) ? 'checked' : '' }}
                class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary">
            <label class="font-body-md text-body-md text-on-surface-variant cursor-pointer" for="is_open">Buka Pendaftaran</label>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:opacity-90 transition-all">Simpan Perubahan</button>
            <a href="{{ route('admin.extracurriculars') }}" class="border border-outline-variant text-on-surface-variant px-8 py-3 rounded-lg font-bold hover:bg-surface-container-low transition-all">Batal</a>
        </div>
    </form>
</div>
@endsection
