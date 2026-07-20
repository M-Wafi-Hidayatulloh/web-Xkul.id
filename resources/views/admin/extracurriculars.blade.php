@extends('layouts.admin')

@section('title', 'Kelola Ekskul')
@section('page-title', 'Kelola Ekskul')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.extracurriculars.create') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-bold hover:opacity-90 transition-all flex items-center gap-2">
        <span class="material-symbols-outlined text-sm">add</span> Buat Ekskul Baru
    </a>
</div>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low text-on-surface-variant font-label-md uppercase text-[10px] tracking-widest">
                <th class="px-6 py-4">NAMA</th>
                <th class="px-6 py-4">KATEGORI</th>
                <th class="px-6 py-4">JADWAL</th>
                <th class="px-6 py-4">KUOTA</th>
                <th class="px-6 py-4">STATUS</th>
                <th class="px-6 py-4 text-right">AKSI</th>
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
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">{{ $ex->schedule }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-20 h-1.5 bg-surface-container-high rounded-full overflow-hidden">
                                <div class="h-full {{ $ex->slots_left <= 0 ? 'bg-error' : 'bg-secondary' }}" style="width: {{ $ex->slots_percentage }}%;"></div>
                            </div>
                            <span class="text-xs font-bold">{{ $ex->filled_slots }}/{{ $ex->total_slots }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $ex->is_open ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ $ex->is_open ? 'Buka' : 'Tutup' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="openGlobalMembers({{ $ex->id }}, '{{ $ex->name }}')" class="p-1.5 hover:bg-secondary-fixed rounded-md text-secondary" title="Lihat anggota">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                            </button>
                            <a href="{{ route('admin.extracurriculars.edit', $ex) }}" class="p-1.5 hover:bg-surface-container-high rounded-md text-primary">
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
                    <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">Belum ada ekskul.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
