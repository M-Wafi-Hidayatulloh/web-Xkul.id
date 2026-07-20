@extends('layouts.admin')

@section('title', 'Pendaftaran')
@section('page-title', 'Pendaftaran')

@section('content')
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low text-on-surface-variant font-label-md uppercase text-[10px] tracking-widest">
                <th class="px-6 py-4">SISWA</th>
                <th class="px-6 py-4">EKSKUL</th>
                <th class="px-6 py-4">STATUS</th>
                <th class="px-6 py-4">TANGGAL DAFTAR</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            @forelse($registrations as $reg)
                <tr class="hover:bg-surface-container-low/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-sm font-bold">
                                {{ strtoupper(substr($reg->user->name ?? '?', 0, 1)) }}
                            </div>
                            <span class="font-body-md font-bold">{{ $reg->user->name ?? 'Dihapus' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-body-md">{{ $reg->extracurricular->name ?? 'Dihapus' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $reg->status === 'active' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ $reg->status === 'active' ? 'Aktif' : 'Dibatalkan' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">{{ $reg->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">Belum ada pendaftaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
