@extends('layouts.admin')

@section('title', 'Dasbor' . ($managedId && $extracurriculars->first() ? ' - ' . $extracurriculars->first()->name : ''))
@section('page-title', $managedId && $extracurriculars->first() ? $extracurriculars->first()->name : 'Dasbor')

@section('content')
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
    <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div class="p-2 bg-primary-fixed rounded-lg">
                <span class="material-symbols-outlined text-on-primary-fixed">person</span>
            </div>
            <span class="text-secondary font-bold text-label-md flex items-center">+12% <span class="material-symbols-outlined text-sm">trending_up</span></span>
        </div>
        <div>
            <p class="text-on-surface-variant font-label-md">{{ $managedId ? 'Siswa Terdaftar' : 'Total Siswa' }}</p>
            <h3 class="text-display-lg font-display-lg leading-tight">{{ number_format($totalStudents) }}</h3>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div class="p-2 bg-secondary-fixed rounded-lg">
                <span class="material-symbols-outlined text-on-secondary-fixed">groups</span>
            </div>
            <span class="text-on-surface-variant font-label-md">Stabil</span>
        </div>
        <div>
            <p class="text-on-surface-variant font-label-md">Total Ekskul</p>
            <h3 class="text-display-lg font-display-lg leading-tight">{{ $totalExtracurriculars }}</h3>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl flex flex-col justify-between h-40">
        <div class="flex justify-between items-start">
            <div class="p-2 bg-tertiary-fixed rounded-lg">
                <span class="material-symbols-outlined text-on-tertiary-fixed">app_registration</span>
            </div>
            <span class="text-secondary font-bold text-label-md flex items-center">+{{ $recentRegistrations }} <span class="material-symbols-outlined text-sm">expand_less</span></span>
        </div>
        <div>
            <p class="text-on-surface-variant font-label-md">Pendaftaran Aktif</p>
            <h3 class="text-display-lg font-display-lg leading-tight">{{ number_format($totalRegistrations) }}</h3>
        </div>
    </div>
    <div class="bg-inverse-surface text-inverse-on-surface p-6 rounded-xl relative overflow-hidden h-40 flex flex-col justify-between">
        <div class="relative z-10">
            <h4 class="font-title-md text-body-lg font-bold">Periode Pendaftaran</h4>
            <p class="text-outline-variant text-[12px] opacity-80">
                @if($regPeriodActive) Tutup dalam {{ $regDaysLeft }} hari
                @else Pendaftaran ditutup
                @endif
            </p>
        </div>
        <div class="flex items-center justify-between relative z-10">
            <span class="font-label-md text-label-md px-3 py-1 rounded-full {{ $regPeriodActive ? 'bg-secondary text-on-secondary' : 'bg-outline text-white' }}">
                {{ $regPeriodActive ? 'AKTIF' : 'TUTUP' }}
            </span>
            <form method="POST" action="{{ route('admin.registration-period.toggle') }}">
                @csrf
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" onchange="this.form.submit()" {{ $regPeriodActive ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-outline rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-secondary"></div>
                </label>
            </form>
        </div>
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-primary opacity-20 rounded-full blur-3xl"></div>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <section class="lg:col-span-2 space-y-4">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-outline-variant flex justify-between items-center bg-surface-container-low/50">
                <h3 class="font-title-md text-title-md">Kelola Ekskul</h3>
                <div class="flex gap-2">
                    <a href="{{ route('admin.analytics.export') }}" class="flex items-center gap-1 font-label-md text-label-md border border-outline-variant px-3 py-1.5 rounded-lg hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-sm">download</span> Ekspor
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-md uppercase text-[10px] tracking-widest">
                            <th class="px-6 py-4">NAMA EKSKUL</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Status Kuota</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($extracurriculars as $ex)
                            <tr class="hover:bg-surface-container-low/30 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-primary-fixed flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary text-sm">code</span>
                                        </div>
                                        <span class="font-body-md font-bold">{{ $ex->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-surface-container rounded-md text-[11px] font-medium uppercase">{{ $ex->category }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="w-full max-w-[120px]">
                                        <div class="flex justify-between text-[10px] mb-1">
                                            <span class="font-bold">{{ $ex->filled_slots }}/{{ $ex->total_slots }}</span>
                                            <span class="{{ $ex->slots_left <= 0 ? 'text-error' : ($ex->slots_left <= 5 ? 'text-error font-bold' : 'text-secondary font-bold') }}">
                                                {{ $ex->slots_left <= 0 ? 'Penuh' : ($ex->slots_left <= 5 ? 'Hampir Penuh' : 'Tersedia') }}
                                            </span>
                                        </div>
                                        <div class="w-full h-1.5 bg-surface-container-high rounded-full overflow-hidden">
                                            <div class="h-full {{ $ex->slots_left <= 0 ? 'bg-outline' : ($ex->slots_left <= 5 ? 'bg-error' : 'bg-secondary') }}" style="width: {{ $ex->slots_percentage }}%;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button onclick="openGlobalMembers({{ $ex->id }}, '{{ $ex->name }}')" class="p-1.5 hover:bg-secondary-fixed rounded-md text-secondary cursor-pointer" title="Lihat anggota">
                                            <span class="material-symbols-outlined text-sm">visibility</span>
                                        </button>
                                        <a href="{{ route('admin.extracurriculars.edit', $ex) }}" class="p-1.5 hover:bg-surface-container-high rounded-md text-primary cursor-pointer">
                                            <span class="material-symbols-outlined text-sm">edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.extracurriculars.destroy', $ex) }}" onsubmit="return confirm('Hapus {{ $ex->name }}?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 hover:bg-error-container rounded-md text-error">
                                                <span class="material-symbols-outlined text-sm">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-on-surface-variant">Belum ada ekskul.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-lowest flex justify-between items-center">
                <span class="font-label-md text-label-md text-on-surface-variant">Menampilkan {{ $extracurriculars->count() }} dari {{ $totalExtracurriculars }} Ekskul</span>
            </div>
        </div>
    </section>

    <section class="space-y-gutter">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-title-md text-title-md">Aktivitas Terbaru</h3>
                <a class="text-primary font-bold text-[12px] hover:underline" href="{{ route('admin.activities') }}">Lihat Semua</a>
            </div>
            <div class="space-y-6">
                @forelse($recentActivities as $activity)
                    <div class="flex gap-4 relative">
                        <div class="relative z-10 w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-on-secondary-container text-sm">person_add</span>
                        </div>
                        <div class="flex-1 border-b border-outline-variant pb-4">
                            <p class="font-body-md text-body-md">
                                <span class="font-bold">{{ $activity->user->name ?? 'Siswa' }}</span> 
                                {{ $activity->status === 'active' ? 'bergabung dengan' : 'membatalkan' }} 
                                <span class="font-bold">{{ $activity->extracurricular->name ?? 'Ekskul' }}</span>
                            </p>
                            <p class="text-[12px] text-on-surface-variant mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex gap-4 relative">
                        <div class="flex-1 text-center text-on-surface-variant py-4">
                            <p>Belum ada aktivitas</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col items-center text-center">
            <h3 class="font-title-md text-title-md mb-2">Terminal QR</h3>
            <p class="font-label-md text-label-md text-on-surface-variant mb-6">Pindai untuk absensi cepat ekskul</p>
            <div class="p-4 bg-white border border-outline-variant rounded-xl mb-4">
                <div class="w-32 h-32 grid grid-cols-5 grid-rows-5 gap-1">
                    <div class="bg-on-surface"></div><div class="bg-on-surface"></div><div class="bg-on-surface"></div><div class="bg-on-surface"></div><div class="bg-on-surface"></div>
                    <div class="bg-on-surface"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-on-surface"></div>
                    <div class="bg-on-surface"></div><div class="bg-white"></div><div class="bg-on-surface"></div><div class="bg-white"></div><div class="bg-on-surface"></div>
                    <div class="bg-on-surface"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-white"></div><div class="bg-on-surface"></div>
                    <div class="bg-on-surface"></div><div class="bg-on-surface"></div><div class="bg-on-surface"></div><div class="bg-on-surface"></div><div class="bg-on-surface"></div>
                </div>
            </div>
            <a href="{{ route('admin.dashboard') }}?download=qr" onclick="alert('Fitur QR Terminal akan segera hadir. Gunakan menu Cetak PDF untuk laporan.')" class="block text-center text-primary font-bold text-body-md hover:bg-primary-fixed w-full py-2 rounded-lg transition-colors">Unduh Kit Terminal</a>
        </div>
    </section>
</div>
@endsection
