@extends('layouts.admin')

@section('title', 'Laporan & Analitik')
@section('page-title', 'Laporan & Analitik')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
</style>
@endpush

@section('content')
<div class="p-gutter">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-stack-lg gap-4">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Laporan &amp; Analitik Ekskul</h2>
            <p class="text-on-surface-variant font-body-md">Statistik performa kegiatan selama periode Semester Ganjil 2024/2025.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.analytics.export') }}" class="flex items-center gap-2 px-4 py-2 border border-secondary text-secondary rounded-lg font-label-md hover:bg-secondary-fixed-dim transition-colors">
                <span class="material-symbols-outlined text-[20px]">description</span>
                Ekspor ke Excel
            </a>
            <a href="{{ route('admin.analytics.print') }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg font-label-md hover:opacity-90 shadow-sm transition-all">
                <span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
                Cetak PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-stack-lg">
        <div class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-primary bg-primary-fixed p-2 rounded-lg">group</span>
                <span class="text-teal-600 font-bold text-label-md">+12%</span>
            </div>
            <p class="text-on-surface-variant font-label-md uppercase">Total Siswa Aktif</p>
            <h3 class="text-display-lg font-display-lg text-primary">{{ number_format($totalStudents) }}</h3>
            <p class="text-[10px] text-outline mt-1 italic">Dibandingkan bulan lalu</p>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-secondary bg-secondary-fixed p-2 rounded-lg">event_available</span>
                <span class="text-teal-600 font-bold text-label-md">+5%</span>
            </div>
            <p class="text-on-surface-variant font-label-md uppercase">Kehadiran Rata-rata</p>
            <h3 class="text-display-lg font-display-lg text-primary">{{ $averageAttendance }}%</h3>
            <p class="text-[10px] text-outline mt-1 italic">Sangat Memuaskan</p>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-tertiary-fixed-dim bg-tertiary-fixed p-2 rounded-lg" style="color: #653e00">stars</span>
                <span class="text-on-surface-variant font-bold text-label-md">Stabil</span>
            </div>
            <p class="text-on-surface-variant font-label-md uppercase">Ekskul Berjalan</p>
            <h3 class="text-display-lg font-display-lg text-primary">{{ $totalExtracurriculars }}</h3>
            <p class="text-[10px] text-outline mt-1 italic">{{ $categoryDistribution->count() }} Kategori Aktif</p>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="material-symbols-outlined text-error bg-error-container p-2 rounded-lg">report_problem</span>
                <span class="text-error font-bold text-label-md">-2%</span>
            </div>
            <p class="text-on-surface-variant font-label-md uppercase">Total Pendaftaran</p>
            <h3 class="text-display-lg font-display-lg text-primary">{{ number_format($totalRegistrations) }}</h3>
            <p class="text-[10px] text-outline mt-1 italic">Pendaftaran aktif</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-stack-lg">
        <div class="lg:col-span-2 bg-surface-container-lowest border border-outline-variant p-gutter rounded-xl shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between mb-stack-md">
                <h4 class="font-title-md text-title-md text-primary">Tren Pendaftaran Siswa</h4>
                <select class="text-label-md border-outline-variant rounded-lg bg-background py-1 px-3 focus:ring-primary">
                    <option>6 Bulan Terakhir</option>
                    <option>1 Tahun</option>
                </select>
            </div>
            <div class="h-64 flex items-end gap-2 px-2">
                @php $heights = [40, 55, 45, 75, 60, 90]; $months = ['Jan','Feb','Mar','Apr','Mei','Jun']; @endphp
                @foreach($heights as $i => $h)
                    <div class="flex-1 {{ $i === 5 ? 'bg-primary' : 'bg-primary-fixed-dim' }} rounded-t-lg relative group" style="height: {{ $h }}%">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-on-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">{{ rand(100,300) }}</div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between mt-4 text-[11px] text-outline uppercase font-bold tracking-wider">
                @foreach($months as $m)<span>{{ $m }}</span>@endforeach
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant p-gutter rounded-xl shadow-sm flex flex-col">
            <h4 class="font-title-md text-title-md text-primary mb-stack-md">Distribusi Minat</h4>
            <div class="flex-1 flex flex-col justify-center items-center relative">
                <div class="w-40 h-40 rounded-full border-[20px] border-primary flex items-center justify-center" style="border-right-color: #89f5e7; border-bottom-color: #ffb95f; border-left-color: #4059aa">
                    <div class="text-center">
                        <span class="text-label-md text-on-surface-variant block">Total</span>
                        <span class="text-title-md font-black text-primary">100%</span>
                    </div>
                </div>
                <div class="mt-stack-lg space-y-2 w-full">
                    @php $colors = ['bg-primary', 'bg-secondary-fixed-dim', 'bg-tertiary-fixed-dim', 'bg-surface-tint']; $i = 0; @endphp
                    @forelse($categoryDistribution as $cat => $count)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full {{ $colors[$i % count($colors)] }}"></div>
                                <span class="text-body-md">{{ $cat }}</span>
                            </div>
                            <span class="font-bold text-body-md">{{ round($count / max(1, $categoryDistribution->sum()) * 100) }}%</span>
                        </div>
                        @php $i++; @endphp
                    @empty
                        <div class="text-center text-on-surface-variant">Belum ada data</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="px-gutter py-stack-md border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
            <h4 class="font-title-md text-title-md text-primary">Performa Per Ekskul</h4>
            <button class="text-primary font-label-md flex items-center gap-1 hover:underline">
                Lihat Semua Detail <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </button>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container text-on-surface-variant font-label-md uppercase tracking-wider">
                        <th class="px-6 py-4">Nama Ekskul</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Siswa Terdaftar</th>
                        <th class="px-6 py-4">Kuota</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant text-body-md">
                    @forelse($extracurriculars as $ex)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-6 py-4 font-bold text-primary">{{ $ex->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-primary-fixed text-primary rounded-full text-[10px] font-bold">{{ strtoupper($ex->category) }}</span>
                            </td>
                            <td class="px-6 py-4">{{ $ex->registrations_count }} Siswa</td>
                            <td class="px-6 py-4">{{ $ex->filled_slots }}/{{ $ex->total_slots }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-[11px] font-medium
                                    {{ $ex->slots_left <= 0 ? 'bg-surface-container text-on-surface-variant' : ($ex->is_open ? 'bg-secondary-container text-on-secondary-container' : 'bg-outline-variant text-on-surface-variant') }}">
                                    {{ $ex->slots_left <= 0 ? 'Penuh' : ($ex->is_open ? 'Aktif' : 'Tutup') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.extracurriculars.edit', $ex) }}" class="p-1 hover:bg-outline-variant rounded inline-flex">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">Belum ada data ekskul.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 bg-surface-container-low flex justify-between items-center text-[12px] text-on-surface-variant">
            <p>Menampilkan 1-{{ $extracurriculars->count() }} dari {{ $totalExtracurriculars }} Ekskul</p>
        </div>
    </div>

    <div class="mt-stack-lg flex flex-col md:flex-row gap-gutter">
        <div class="flex-1 bg-primary text-on-primary-container p-gutter rounded-2xl flex items-center gap-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-on-primary opacity-5 rounded-full -mr-16 -mt-16"></div>
            <div class="bg-on-primary-container p-4 rounded-full">
                <span class="material-symbols-outlined text-[32px] text-primary">emoji_events</span>
            </div>
            <div>
                <h5 class="font-title-md text-title-md">Ekskul Terpopuler Bulan Ini</h5>
                <p class="font-body-md mt-1"><strong>{{ $extracurriculars->first()->name ?? '-' }}</strong> mencatat pendaftaran tertinggi dengan {{ $extracurriculars->first()->registrations_count ?? 0 }} siswa.</p>
                <button class="mt-3 text-white font-bold text-label-md flex items-center gap-1 hover:gap-2 transition-all">
                    Berikan Reward Pembina <span class="material-symbols-outlined text-sm">arrow_right_alt</span>
                </button>
            </div>
        </div>
        <div class="md:w-1/3 bg-error-container p-gutter rounded-2xl border-l-4 border-error">
            <div class="flex items-center gap-2 text-on-error-container mb-2">
                <span class="material-symbols-outlined">warning</span>
                <h5 class="font-bold text-label-md">Peringatan Kehadiran</h5>
            </div>
            <p class="text-on-error-container text-body-md leading-snug">Ekskul tertentu mengalami penurunan kehadiran. Segera tinjau data kehadiran.</p>
            <button class="mt-4 w-full py-2 bg-on-error-container text-white rounded-lg font-bold text-label-md">Kirim Notifikasi Pembina</button>
        </div>
    </div>
</div>
@endsection