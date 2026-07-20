@extends('layouts.pembina')

@section('title', 'Dasbor Pembina')
@section('page-title', $ex ? $ex->name : 'Semua Ekskul')

@section('content')
<div class="p-gutter">
    <section class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-6">
        <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl">
            <p class="text-on-surface-variant font-label-md">Siswa Aktif</p>
            <h3 class="text-display-lg font-display-lg text-primary">{{ $activeStudents }}</h3>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl">
            <p class="text-on-surface-variant font-label-md">Waiting List</p>
            <h3 class="text-display-lg font-display-lg text-amber-600">{{ $waitingCount }}</h3>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl">
            <p class="text-on-surface-variant font-label-md">Kuota Terisi</p>
            <h3 class="text-display-lg font-display-lg text-primary">{{ $filledSlots }}/{{ $totalSlots }}</h3>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-6 rounded-xl">
            <p class="text-on-surface-variant font-label-md">Sisa Kuota</p>
            @php $sisa = $ex ? $ex->slots_left : $totalSlots - $filledSlots; @endphp
            <h3 class="text-display-lg font-display-lg {{ $sisa > 0 ? 'text-secondary' : 'text-error' }}">{{ $sisa }}</h3>
        </div>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter mb-6">
        <a href="{{ route('pembina.students') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 hover:shadow-md transition-all flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">group</span>
            </div>
            <div>
                <h3 class="font-title-md text-title-md text-on-surface">Nilai Siswa</h3>
                <p class="text-sm text-on-surface-variant">Kelola penilaian dan catatan siswa</p>
            </div>
        </a>
        <a href="{{ route('pembina.notify') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 hover:shadow-md transition-all flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center">
                <span class="material-symbols-outlined text-secondary">notifications</span>
            </div>
            <div>
                <h3 class="font-title-md text-title-md text-on-surface">Kirim Informasi</h3>
                <p class="text-sm text-on-surface-variant">Kirim notifikasi ke siswa</p>
            </div>
        </a>
    </div>

    @if(!$ex)
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-outline-variant">
            <h3 class="font-title-md text-title-md text-on-surface">Semua Ekskul</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4">NAMA</th>
                        <th class="px-6 py-4">KATEGORI</th>
                        <th class="px-6 py-4">KUOTA</th>
                        <th class="px-6 py-4">STATUS</th>
                        <th class="px-6 py-4 text-right">ANGGOTA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @foreach($extracurriculars as $exs)
                        <tr class="hover:bg-surface-container-low/30 transition-colors">
                            <td class="px-6 py-4 font-body-md font-bold">{{ $exs->name }}</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-surface-container rounded-md text-[11px] font-medium uppercase">{{ $exs->category }}</span></td>
                            <td class="px-6 py-4">{{ $exs->filled_slots }}/{{ $exs->total_slots }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $exs->slots_left <= 0 ? 'bg-surface-container text-on-surface-variant' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                                    {{ $exs->slots_left <= 0 ? 'Penuh' : 'Tersedia' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button onclick="openGlobalMembers({{ $exs->id }}, '{{ $exs->name }}')" class="text-primary text-sm font-bold hover:underline">Lihat Anggota</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
