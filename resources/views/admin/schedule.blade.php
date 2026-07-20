@extends('layouts.admin')

@section('title', 'Jadwal Ekskul')
@section('page-title', 'Jadwal Ekskul')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif; }
    .bento-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .bento-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .schedule-item {
        transition: all 0.2s ease;
    }
    .schedule-item:hover {
        transform: scale(1.02);
        z-index: 10;
    }
</style>
@endpush

@php
    $dayColors = ['#dcfce7', '#dbeafe', '#fef3c7', '#fce7f3', '#e0e7ff'];
    $dayIcons = ['event', 'event', 'event', 'event', 'event'];
    $dayList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    $weekOffset = now()->startOfWeek()->dayOfWeek > 0 ? 0 : -7;
    $weekStart = now()->startOfWeek()->addDays($weekOffset);
@endphp

@section('content')
<div class="p-gutter">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-stack-lg">
        <div>
            <h2 class="font-display-lg text-display-lg text-primary mb-2">Jadwal Ekskul Mingguan</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Kelola dan pantau seluruh sesi kegiatan ekstrakurikuler.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.schedule.export') }}" class="px-4 py-2 border border-secondary text-secondary rounded-lg font-label-md hover:bg-secondary-fixed-dim transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">description</span> Excel
            </a>
            <a href="{{ route('admin.schedule.print') }}" target="_blank" class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">picture_as_pdf</span> PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-4 mb-stack-lg">
        <div class="col-span-12 md:col-span-4 lg:col-span-3 bento-card bg-surface-container-lowest p-5 rounded-xl border border-outline-variant">
            <p class="font-label-md text-on-surface-variant uppercase mb-1">Total Sesi</p>
            <p class="font-display-lg text-[28px] text-primary">{{ $totalSessions }}</p>
            <p class="text-xs text-secondary mt-1">{{ $extracurriculars->where('is_open', true)->count() }} aktif</p>
        </div>
        <div class="col-span-12 md:col-span-4 lg:col-span-3 bento-card bg-surface-container-lowest p-5 rounded-xl border border-outline-variant">
            <p class="font-label-md text-on-surface-variant uppercase mb-1">Total Pendaftaran</p>
            <p class="font-display-lg text-[28px] text-primary">{{ number_format($totalRegistrations) }}</p>
        </div>
        <div class="col-span-12 md:col-span-4 lg:col-span-3 bento-card bg-primary text-on-primary p-5 rounded-xl relative overflow-hidden">
            <div class="relative z-10">
                <p class="font-label-md opacity-80 uppercase mb-1">Terpopuler</p>
                <p class="font-title-md text-title-md">{{ $popular->name ?? '-' }}</p>
                <p class="text-xs opacity-70 mt-1">{{ $popular->schedule ?? '-' }}</p>
            </div>
        </div>
        <div class="col-span-12 lg:col-span-3 bento-card bg-surface-container-lowest p-5 rounded-xl border border-outline-variant flex items-center gap-3">
            <span class="material-symbols-outlined text-3xl text-secondary">calendar_today</span>
            <div>
                <p class="font-label-md text-on-surface-variant uppercase">Minggu Ini</p>
                <p class="font-title-md text-title-md text-primary">{{ $weekStart->format('d M') }} - {{ $weekStart->copy()->addDays(4)->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
        <div class="grid grid-cols-5 border-b border-outline-variant bg-surface-container-low">
            @foreach($dayList as $i => $day)
                <div class="p-3 text-center border-r border-outline-variant last:border-r-0">
                    <p class="font-label-md text-on-surface-variant uppercase text-xs">{{ $day }}</p>
                    <p class="font-title-md text-title-md text-primary">{{ $weekStart->copy()->addDays($i)->format('d') }}</p>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-5 divide-x divide-outline-variant min-h-[400px]">
            @foreach($dayList as $di => $day)
                <div class="p-2 space-y-2">
                    @php
                        $dayExkuls = $extracurriculars->filter(function($ex) use ($day) {
                            return str_contains(strtolower($ex->schedule), strtolower($day));
                        });
                    @endphp
                    @forelse($dayExkuls as $ex)
                        <div class="schedule-item p-3 rounded-lg text-sm cursor-pointer border schedule-item"
                             style="background:{{ $dayColors[$di % 5] }}; border-color: {{ $dayColors[$di % 5] }};"
                             onclick="alert('{{ $ex->name }}\nJadwal: {{ $ex->schedule }}\nKuota: {{ $ex->filled_slots }}/{{ $ex->total_slots }}\nKategori: {{ $ex->category }}')">
                            <p class="font-bold text-xs text-on-surface truncate">{{ $ex->name }}</p>
                            <p class="text-[10px] text-on-surface-variant mt-0.5 truncate">{{ $ex->schedule }}</p>
                            <div class="flex items-center gap-1 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full {{ $ex->slots_left > 0 ? 'bg-secondary' : 'bg-error' }}"></span>
                                <span class="text-[9px] text-on-surface-variant">{{ $ex->filled_slots }}/{{ $ex->total_slots }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-on-surface-variant/50 text-xs">Tidak ada jadwal</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-stack-lg grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
            <h3 class="font-title-md text-title-md text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">list_alt</span>
                Rangkuman Kehadiran Hari Ini
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-md border-b border-outline-variant">
                            <th class="p-3 font-medium">Ekskul</th>
                            <th class="p-3 font-medium">Jadwal</th>
                            <th class="p-3 font-medium text-center">Pendaftar</th>
                            <th class="p-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="font-body-md">
                        @forelse($extracurriculars->take(5) as $ex)
                            <tr class="border-b border-outline-variant hover:bg-surface-container-lowest/50 transition-colors">
                                <td class="p-3 font-medium">{{ $ex->name }}</td>
                                <td class="p-3 text-on-surface-variant">{{ $ex->schedule }}</td>
                                <td class="p-3 text-center">{{ $ex->filled_slots }}/{{ $ex->total_slots }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase
                                        {{ $ex->slots_left <= 0 ? 'bg-surface-container text-on-surface-variant' : ($ex->is_open ? 'bg-secondary-fixed text-on-secondary-fixed-variant' : 'bg-outline-variant text-on-surface-variant') }}">
                                        {{ $ex->slots_left <= 0 ? 'Penuh' : ($ex->is_open ? 'Aktif' : 'Tutup') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-6 text-center text-on-surface-variant">Belum ada ekskul.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 flex flex-col items-center justify-center text-center">
            <div class="mb-4 bg-white p-4 rounded-xl shadow-sm border border-outline-variant">
                <div class="w-32 h-32 grid grid-cols-5 grid-rows-5 gap-1">
                    @for($i = 0; $i < 25; $i++)
                        @php $isBlack = in_array($i, [0,1,2,3,4,5,9,10,14,15,19,20,21,22,23,24]); @endphp
                        <div class="{{ $isBlack ? 'bg-on-surface' : 'bg-white' }}"></div>
                    @endfor
                </div>
            </div>
            <h4 class="font-title-md text-title-md text-primary mb-2">QR Kehadiran Global</h4>
            <p class="font-body-md text-on-surface-variant mb-6">Scan untuk akses cepat daftar hadir seluruh ekskul hari ini.</p>
            <div class="flex flex-col w-full gap-2">
                <button class="w-full py-2 bg-secondary text-on-secondary rounded-lg font-label-md font-bold uppercase">Cetak QR Code</button>
                <button class="w-full py-2 border border-outline-variant text-on-surface-variant rounded-lg font-label-md font-bold uppercase">Bagikan Link</button>
            </div>
        </div>
    </div>
</div>
@endsection