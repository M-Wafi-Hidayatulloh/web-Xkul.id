@extends('layouts.admin')

@section('title', 'Pencarian Global')
@section('page-title', 'Pencarian Global')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>
@endpush

@section('content')
<div class="p-gutter">
    <div class="mb-stack-lg">
        <h2 class="font-display-lg text-display-lg text-primary mb-2">Pencarian Global</h2>
        <p class="font-body-lg text-on-surface-variant">Temukan data siswa dan daftar ekskul di seluruh sistem sekolah secara real-time.</p>
    </div>

    <div class="flex flex-wrap gap-4 mb-stack-lg items-center">
        <div class="flex bg-white p-1 rounded-xl border border-outline-variant">
            <button class="px-6 py-2 rounded-lg bg-primary text-white font-medium text-sm filter-btn active" data-filter="all">Semua</button>
            <button class="px-6 py-2 rounded-lg text-on-surface-variant hover:bg-surface-container text-sm font-medium filter-btn" data-filter="siswa">Siswa</button>
            <button class="px-6 py-2 rounded-lg text-on-surface-variant hover:bg-surface-container text-sm font-medium filter-btn" data-filter="ekskul">Ekskul</button>
        </div>
        <div class="ml-auto text-on-surface-variant font-label-md">
            Menampilkan <span class="font-bold text-primary">{{ $totalResults }}</span> hasil
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="results-grid">
        @forelse($students as $student)
            <div class="group bg-white rounded-xl border border-outline-variant overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col result-card" data-type="siswa">
                <div class="p-6 flex gap-4 border-b border-outline-variant bg-surface-container-lowest">
                    <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 border-2 border-primary-container">
                        @if($student->avatar)
                            <img class="w-full h-full object-cover" src="{{ $student->avatar }}" alt="{{ $student->name }}">
                        @else
                            <div class="w-full h-full bg-primary-container flex items-center justify-center text-on-primary text-title-md font-bold">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center">
                        <h3 class="font-title-md text-title-md text-primary group-hover:text-primary-container transition-colors">{{ $student->name }}</h3>
                        <p class="font-body-md text-on-surface-variant">{{ $student->email }}</p>
                        <span class="mt-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-secondary-container text-on-secondary-container w-fit">{{ $student->registrations_count }} Ekskul</span>
                    </div>
                </div>
                <div class="p-4 bg-surface-container-low flex justify-between items-center mt-auto">
                    <button onclick="openStudent({{ $student->id }})" class="flex items-center gap-1 text-primary font-bold text-sm hover:underline">
                        <span class="material-symbols-outlined text-[18px]">visibility</span> Detail
                    </button>
                    <form method="POST" action="{{ route('admin.students.remove', $student) }}" onsubmit="return confirm('Nonaktifkan {{ $student->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="flex items-center gap-1 px-2 py-1 rounded text-xs text-error hover:bg-error-container/10 transition-colors" title="Nonaktifkan siswa">
                            <span class="material-symbols-outlined text-[18px]">person_remove</span>
                        </button>
                    </form>
                </div>
            </div>

            <div id="student-{{ $student->id }}" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/50" onclick="closeStudent({{ $student->id }})"></div>
                <div class="relative bg-surface rounded-2xl max-w-lg w-full max-h-[80vh] overflow-y-auto shadow-2xl">
                    <div class="flex items-center justify-between p-6 border-b border-outline-variant sticky top-0 bg-surface rounded-t-2xl z-10">
                        <h3 class="font-title-md text-title-md text-on-surface">Profil Siswa</h3>
                        <button onclick="closeStudent({{ $student->id }})" class="w-8 h-8 rounded-full hover:bg-surface-container-high flex items-center justify-center">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-primary-container shrink-0">
                                @if($student->avatar)
                                    <img class="w-full h-full object-cover" src="{{ $student->avatar }}" alt="{{ $student->name }}">
                                @else
                                    <div class="w-full h-full bg-primary-container flex items-center justify-center text-on-primary text-title-md font-bold">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-title-md text-title-md text-on-surface">{{ $student->name }}</h4>
                                <p class="font-body-md text-on-surface-variant">{{ $student->email }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-secondary-container text-on-secondary-container mt-1">{{ $student->registrations_count }} Ekskul Aktif</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-surface-container-low rounded-xl">
                            <div>
                                <p class="font-label-md text-label-md text-outline">KELAS</p>
                                <p class="font-body-md text-on-surface">{{ $student->class ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-outline">JURUSAN</p>
                                <p class="font-body-md text-on-surface">{{ $student->major ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-outline">NOMOR TELEPON</p>
                                <p class="font-body-md text-on-surface">{{ $student->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-outline">ALAMAT</p>
                                <p class="font-body-md text-on-surface">{{ $student->address ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="mb-6">
                            <p class="font-label-md text-label-md text-on-surface-variant mb-2">EKSPUL TERDAFTAR</p>
                            @php $activeRegs = $student->registrations->where('status', 'active'); @endphp
                            @forelse($activeRegs as $reg)
                                <div class="p-4 rounded-lg bg-surface-container-low mb-3">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                            <span class="font-body-md font-bold text-on-surface">{{ $reg->extracurricular->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs px-2 py-0.5 rounded bg-secondary-container text-on-secondary-container font-medium">{{ $reg->extracurricular->category }}</span>
                                            <form method="POST" action="{{ route('admin.extracurriculars.members.remove', [$reg->extracurricular, $student]) }}" onsubmit="return confirm('Keluarkan {{ $student->name }} dari {{ $reg->extracurricular->name }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="flex items-center gap-0.5 px-2 py-1 rounded text-xs text-error hover:bg-error-container/10 transition-colors" title="Keluarkan">
                                                    <span class="material-symbols-outlined text-[14px]">person_remove</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="ml-8">
                                        <p class="font-label-md text-label-md text-outline mb-1">ALASAN MASUK</p>
                                        <p class="text-sm text-on-surface-variant">{{ $reg->reason ?? 'Tidak ada alasan' }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-on-surface-variant">Tidak ada ekskul aktif.</p>
                            @endforelse
                        </div>

                        <form method="POST" action="{{ route('admin.students.remove', $student) }}" onsubmit="return confirm('Nonaktifkan {{ $student->name }}? Semua pendaftaran ekskul akan dibatalkan, tetapi akun tetap tersimpan.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border border-error/30 text-error hover:bg-error-container/10 transition-all font-medium">
                                <span class="material-symbols-outlined text-[20px]">person_remove</span>
                                Nonaktifkan Siswa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-on-surface-variant py-8">Belum ada siswa terdaftar.</div>
        @endforelse

        @forelse($extracurriculars as $ex)
            @php
                $slotsLeft = $ex->slots_left;
                $isFull = $slotsLeft <= 0;
            @endphp
            <div class="group bg-white rounded-xl border border-outline-variant overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col result-card {{ $isFull ? 'opacity-90' : '' }}" data-type="ekskul">
                <div class="h-32 relative overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 {{ $isFull ? 'grayscale group-hover:grayscale-0' : '' }}"
                         src="{{ $ex->image_display }}"
                         alt="{{ $ex->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h3 class="font-title-md text-title-md font-bold">{{ $ex->name }}</h3>
                        <p class="text-xs opacity-90">Kategori: {{ $ex->category }}</p>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $isFull ? 'bg-outline text-white' : ($ex->is_open ? 'bg-secondary text-white' : 'bg-outline-variant text-on-surface-variant') }}">
                            {{ $isFull ? 'FULL' : ($ex->is_open ? 'ACTIVE' : 'TUTUP') }}
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-1 bg-white">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="flex flex-col">
                            <span class="font-label-md text-outline">KUOTA</span>
                            <span class="font-body-md font-bold text-on-surface">{{ $ex->filled_slots }} / {{ $ex->total_slots }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-label-md text-outline">JADWAL</span>
                            <span class="font-body-md font-bold text-on-surface text-sm">{{ $ex->schedule ?? '-' }}</span>
                        </div>
                    </div>
                    <p class="font-body-md text-on-surface-variant line-clamp-2">{{ $ex->description }}</p>
                </div>
                <div class="p-4 bg-surface-container-low flex justify-between items-center">
                    <button onclick="openMembers({{ $ex->id }})" class="text-primary font-bold text-sm hover:underline">Lihat Anggota ({{ $ex->users_count }})</button>
                    <div class="flex items-center gap-1 font-bold text-xs px-2 py-1 rounded {{ $ex->is_open ? 'bg-tertiary-fixed-dim text-on-tertiary-container' : 'bg-outline-variant text-on-surface-variant' }}">
                        <span class="material-symbols-outlined text-[14px]">{{ $ex->is_open ? 'lock_open' : 'lock' }}</span>
                        {{ $ex->is_open ? 'BUKA' : 'TUTUP' }}
                    </div>
                </div>
            </div>

            <div id="members-{{ $ex->id }}" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/50" onclick="closeMembers({{ $ex->id }})"></div>
                <div class="relative bg-surface rounded-2xl max-w-lg w-full max-h-[80vh] overflow-y-auto shadow-2xl">
                    <div class="flex items-center justify-between p-6 border-b border-outline-variant sticky top-0 bg-surface rounded-t-2xl z-10">
                        <h3 class="font-title-md text-title-md text-on-surface">Anggota {{ $ex->name }}</h3>
                        <button onclick="closeMembers({{ $ex->id }})" class="w-8 h-8 rounded-full hover:bg-surface-container-high flex items-center justify-center">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>
                    <div class="p-6 space-y-3">
                        @forelse($ex->users as $member)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-surface-container-low hover:bg-surface-container-high transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant">
                                        @if($member->avatar)
                                            <img class="w-full h-full object-cover" src="{{ $member->avatar }}" alt="{{ $member->name }}">
                                        @else
                                            <div class="w-full h-full bg-primary-container flex items-center justify-center text-on-primary text-sm font-bold">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-body-md text-on-surface font-medium">{{ $member->name }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $member->class ?? '-' }} @if($member->major) | {{ $member->major }} @endif</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('admin.extracurriculars.members.remove', [$ex, $member]) }}" onsubmit="return confirm('Yakin ingin mengeluarkan {{ $member->name }} dari {{ $ex->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-error/30 text-error text-sm hover:bg-error-container/10 transition-all font-medium">
                                        <span class="material-symbols-outlined text-[16px]">person_remove</span>
                                        Keluarkan
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <span class="material-symbols-outlined text-outline text-4xl mb-2">people_outline</span>
                                <p class="font-body-md text-on-surface-variant">Belum ada anggota aktif</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-on-surface-variant py-8">Belum ada ekskul.</div>
        @endforelse

        <div class="bg-surface-container-low rounded-xl border-2 border-dashed border-outline-variant flex flex-col items-center justify-center p-8 text-center min-h-[300px]">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-primary mb-4 shadow-sm">
                <span class="material-symbols-outlined text-4xl">search</span>
            </div>
            <h3 class="font-title-md text-title-md text-on-surface mb-2">Tidak Ada Data</h3>
            <p class="font-body-md text-on-surface-variant">Hasil pencarian akan muncul di sini.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-primary', 'text-white');
                b.classList.add('text-on-surface-variant', 'hover:bg-surface-container');
            });
            this.classList.add('bg-primary', 'text-white');
            this.classList.remove('text-on-surface-variant', 'hover:bg-surface-container');

            const filter = this.dataset.filter;
            document.querySelectorAll('.result-card').forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'flex';
                } else {
                    card.style.display = card.dataset.type === filter ? 'flex' : 'none';
                }
            });
        });
    });

    document.querySelectorAll('.group').forEach(card => {
        card.addEventListener('mouseenter', () => { card.style.transform = 'translateY(-4px)'; });
        card.addEventListener('mouseleave', () => { card.style.transform = 'translateY(0)'; });
        card.style.transition = 'transform 0.2s ease';
    });

    function openMembers(id) {
        document.getElementById('members-' + id).classList.remove('hidden');
        document.getElementById('members-' + id).classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function closeMembers(id) {
        document.getElementById('members-' + id).classList.add('hidden');
        document.getElementById('members-' + id).classList.remove('flex');
        document.body.style.overflow = '';
    }
    function openStudent(id) {
        document.getElementById('student-' + id).classList.remove('hidden');
        document.getElementById('student-' + id).classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function closeStudent(id) {
        document.getElementById('student-' + id).classList.add('hidden');
        document.getElementById('student-' + id).classList.remove('flex');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="members-"], [id^="student-"]').forEach(m => {
                m.classList.add('hidden');
                m.classList.remove('flex');
            });
            document.body.style.overflow = '';
        }
    });
</script>
@endpush
@endsection