@extends('layouts.pembina')

@section('title', 'Kirim Informasi' . ($ex ? ' - ' . $ex->name : ''))
@section('page-title', 'Kirim Informasi')

@section('content')
<div class="p-gutter max-w-2xl">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
            <h3 class="font-title-md text-title-md text-on-surface mb-4">Kirim ke Semua Anggota</h3>
            <form method="POST" action="{{ route('pembina.notify.send-all') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Pesan <span class="text-error">*</span></label>
                    <textarea name="message" required rows="4" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright resize-none" placeholder="Tulis pesan untuk semua anggota..."></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-lg bg-primary text-on-primary font-title-md text-title-md hover:opacity-90 transition-all">
                    Kirim ke Semua ({{ $students->count() }} siswa)
                </button>
            </form>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
            <h3 class="font-title-md text-title-md text-on-surface mb-4">Kirim ke Siswa Tertentu</h3>
            <form method="POST" action="{{ route('pembina.notify.send') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Siswa <span class="text-error">*</span></label>
                    <select name="user_id" required class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright">
                        <option value="">Pilih siswa...</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->class ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Pesan <span class="text-error">*</span></label>
                    <textarea name="message" required rows="3" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright resize-none" placeholder="Tulis pesan..."></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-lg border border-primary text-primary font-title-md text-title-md hover:bg-primary-fixed transition-all">
                    Kirim ke Siswa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
