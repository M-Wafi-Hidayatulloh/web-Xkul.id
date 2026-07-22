@extends('layouts.eduextra')

@section('title', 'Cari Ekskul')

@push('styles')
<style>
    .active-filter {
        background-color: #1e3a8a !important;
        color: white !important;
        border-color: #1e3a8a !important;
    }
    .modal-backdrop { background: rgba(0,0,0,0.5); }
    .modal-open { overflow: hidden; }
    @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    .animate-fade-in { animation: fadeIn 0.2s ease-out; }
</style>
@endpush

@section('content')
<section class="mb-stack-lg relative overflow-hidden rounded-xl p-stack-lg bg-surface-container-low border border-outline-variant mx-margin-desktop max-w-container-max" style="margin-left: auto; margin-right: auto;">
    <div class="relative z-10 max-w-2xl">
        <h1 class="font-headline-lg text-headline-lg text-primary mb-4">Temukan Passion Kamu</h1>
        <p class="text-on-surface-variant mb-stack-md text-body-lg">Jelajahi berbagai pilihan ekstrakurikuler yang dirancang untuk mengasah bakat dan minatmu di luar jam pelajaran.</p>
        <form method="GET" action="{{ route('catalog') }}" class="flex flex-col md:flex-row gap-4 items-stretch">
            <div class="relative flex-grow">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input class="w-full pl-12 pr-4 h-12 rounded-lg border border-outline focus:border-primary focus:ring-2 focus:ring-primary-fixed outline-none transition-all" placeholder="Cari nama ekskul (cth: Robotik, Basket)..." type="text" name="search" value="{{ request('search') }}">
            </div>
            <button type="submit" class="h-12 px-8 bg-primary text-on-primary font-title-md text-title-md rounded-lg flex items-center justify-center gap-2 hover:opacity-90 transition-all active:scale-95">
                Cari
            </button>
        </form>
    </div>
    <div class="absolute -right-20 -top-20 w-80 h-80 bg-primary-container/10 rounded-full blur-3xl"></div>
    <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-secondary-container/20 rounded-full blur-3xl"></div>
</section>

<section class="mb-stack-lg flex flex-col lg:flex-row justify-between items-start lg:items-center gap-gutter max-w-container-max mx-auto px-margin-desktop">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('catalog', array_merge(request()->except('category'), ['category' => 'all'])) }}"
           class="px-6 py-2 rounded-full border font-label-md text-label-md transition-all {{ (!request('category') || request('category') === 'all') ? 'active-filter' : 'border-outline text-on-surface-variant hover:border-primary hover:text-primary' }}">
            Semua
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('catalog', array_merge(request()->except('category'), ['category' => $cat])) }}"
               class="px-6 py-2 rounded-full border font-label-md text-label-md transition-all {{ request('category') === $cat ? 'active-filter' : 'border-outline text-on-surface-variant hover:border-primary hover:text-primary' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>
    <div class="flex items-center gap-3">
        <span class="text-label-md font-label-md text-outline">Urutkan:</span>
        <select name="sort" onchange="window.location.href=this.value" class="bg-surface border border-outline rounded-lg px-4 py-2 text-body-md outline-none focus:border-primary">
            <option value="{{ route('catalog', array_merge(request()->except('sort'), ['sort' => 'popular'])) }}" {{ request('sort', 'popular') === 'popular' ? 'selected' : '' }}>Paling Populer</option>
            <option value="{{ route('catalog', array_merge(request()->except('sort'), ['sort' => 'quota'])) }}" {{ request('sort') === 'quota' ? 'selected' : '' }}>Sisa Kuota Terbanyak</option>
            <option value="{{ route('catalog', array_merge(request()->except('sort'), ['sort' => 'az'])) }}" {{ request('sort') === 'az' ? 'selected' : '' }}>Nama A-Z</option>
        </select>
    </div>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter max-w-container-max mx-auto px-margin-desktop">
    @forelse($activities as $activity)
        @php
            $slotsLeft = $activity->slots_left;
            $percentage = $activity->slots_percentage;
            $isRegistered = in_array($activity->id, $registeredIds);
            $isWaiting = in_array($activity->id, $waitingIds ?? []);
            $quotaColor = $slotsLeft <= 5 ? 'text-error' : 'text-secondary';
            $barColor = $slotsLeft <= 5 ? 'bg-error' : 'bg-secondary';
            $barWidth = min(100, $percentage);
        @endphp
        <div class="flex flex-col bg-surface border border-outline-variant rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 group"
             data-id="{{ $activity->id }}"
             data-name="{{ $activity->name }}"
             data-category="{{ $activity->category }}"
             data-description="{{ str_replace(["\r", "\n"], ' ', $activity->description) }}"
             data-schedule="{{ $activity->schedule }}"
             data-slots="{{ $slotsLeft }}"
             data-total="{{ $activity->total_slots }}"
             data-image="{{ $activity->image_display }}">
            <div class="h-48 overflow-hidden relative">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                     src="{{ $activity->image_display }}"
                     alt="{{ $activity->name }}">
                <div class="absolute top-4 right-4 bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-md text-label-md shadow-sm">
                    {{ $activity->category }}
                </div>
            </div>
            <div class="p-stack-md flex flex-col flex-grow">
                <h3 class="font-title-md text-title-md text-primary mb-1">{{ $activity->name }}</h3>
                <div class="flex items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-[18px] text-outline">schedule</span>
                    <span class="text-body-md text-on-surface-variant">{{ $activity->schedule ?? 'Jadwal fleksibel' }}</span>
                </div>
                <p class="text-body-md text-on-surface-variant line-clamp-2 mb-4">{{ $activity->description }}</p>
                <div class="mt-auto">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex flex-col">
                            <span class="text-label-md font-label-md text-outline">Sisa Kuota</span>
                            <span class="text-title-md {{ $quotaColor }}">{{ $slotsLeft }} / {{ $activity->total_slots }}</span>
                        </div>
                        <div class="w-24 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                            <div class="{{ $barColor }} h-full" style="width: {{ $barWidth }}%"></div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        @if($isRegistered)
                            <form method="POST" action="{{ route('activities.leave', $activity) }}" class="flex-grow" onsubmit="return confirm('Keluar dari {{ $activity->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full py-2.5 rounded-lg border border-error/30 text-error font-title-md text-title-md hover:bg-error-container/10 active:scale-95 transition-all">
                                    <span class="flex items-center justify-center gap-1"><span class="material-symbols-outlined text-[18px]">logout</span> Keluar</span>
                                </button>
                            </form>
                        @elseif($isWaiting)
                            <form method="POST" action="{{ route('activities.leave', $activity) }}" class="flex-grow" onsubmit="return confirm('Batalkan waiting list?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full py-2.5 rounded-lg border border-amber-300 text-amber-700 font-title-md text-title-md hover:bg-amber-50 active:scale-95 transition-all">
                                    <span class="flex items-center justify-center gap-1"><span class="material-symbols-outlined text-[18px]">cancel</span> Batal</span>
                                </button>
                            </form>
                        @elseif($slotsLeft <= 0)
                            <button onclick="openRegister({{ $activity->id }})" class="flex-grow py-2.5 rounded-lg bg-amber-600 text-white font-title-md text-title-md active:scale-95 transition-all hover:opacity-90">
                                <span class="flex items-center justify-center gap-1"><span class="material-symbols-outlined text-[18px]">hourglass_empty</span> Waiting List</span>
                            </button>
                        @else
                            <button onclick="openRegister({{ $activity->id }})" class="flex-grow py-2.5 rounded-lg bg-primary text-on-primary font-title-md text-title-md active:scale-95 transition-all">
                                Gabung
                            </button>
                        @endif
                        <button onclick="openDetail({{ $activity->id }})" class="px-3 py-2.5 rounded-lg border border-secondary text-secondary hover:bg-secondary/5 active:scale-95 transition-all">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-surface-container/30 border-2 border-dashed border-outline-variant rounded-xl flex flex-col items-center justify-center p-8 text-center min-h-[400px]">
            <div class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-outline text-[32px]">search</span>
            </div>
            <h3 class="font-title-md text-title-md text-on-surface-variant mb-2">Ekskul Tidak Ditemukan</h3>
            <p class="font-body-md text-body-md text-on-surface-variant/70">Coba ubah kata kunci atau filter kategori.</p>
        </div>
    @endforelse
</div>

@if($activities->hasPages())
    <div class="mt-stack-lg flex justify-center items-center gap-2">
        @if($activities->onFirstPage())
            <span class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline text-outline cursor-not-allowed">
                <span class="material-symbols-outlined">chevron_left</span>
            </span>
        @else
            <a href="{{ $activities->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline hover:bg-surface-container-low transition-all">
                <span class="material-symbols-outlined">chevron_left</span>
            </a>
        @endif

        @foreach($activities->getUrlRange(1, $activities->lastPage()) as $page => $url)
            <a href="{{ $url }}"
               class="w-10 h-10 flex items-center justify-center rounded-lg font-bold transition-all {{ $page === $activities->currentPage() ? 'bg-primary text-on-primary' : 'border border-outline hover:bg-surface-container-low' }}">
                {{ $page }}
            </a>
        @endforeach

        @if($activities->hasMorePages())
            <a href="{{ $activities->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline hover:bg-surface-container-low transition-all">
                <span class="material-symbols-outlined">chevron_right</span>
            </a>
        @else
            <span class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline text-outline cursor-not-allowed">
                <span class="material-symbols-outlined">chevron_right</span>
            </span>
        @endif
    </div>
@endif
<div id="members-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeMembersModal()"></div>
    <div class="relative bg-surface rounded-2xl max-w-lg w-full max-h-[80vh] overflow-y-auto shadow-2xl animate-fade-in">
        <div class="flex items-center justify-between p-6 border-b border-outline-variant sticky top-0 bg-surface rounded-t-2xl z-10">
            <div>
                <h3 id="modal-title" class="font-title-md text-title-md text-on-surface"></h3>
                <p id="modal-subtitle" class="text-sm text-on-surface-variant"></p>
            </div>
            <button onclick="closeMembersModal()" class="w-8 h-8 rounded-full hover:bg-surface-container-high flex items-center justify-center">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div id="members-list" class="p-6 space-y-3">
        </div>
    </div>
</div>

<script>
function openDetail(id) {
    const card = document.querySelector(`[data-id="${id}"]`);
    if (!card) return;
    const name = card.dataset.name;
    const slots = card.dataset.slots;
    const total = card.dataset.total;
    document.getElementById('modal-title').textContent = name;
    document.getElementById('modal-subtitle').textContent = 'Anggota aktif: ' + slots + ' / ' + total;

    const list = document.getElementById('members-list');
    list.innerHTML = '<div class="text-center py-4"><span class="material-symbols-outlined text-outline text-3xl mb-2">group</span><p class="text-sm text-on-surface-variant">Memuat data siswa...</p></div>';

    fetch('{{ url("activities") }}/' + id + '/members')
        .then(r => r.json())
        .then(data => {
            list.innerHTML = '';
            if (data.length === 0) {
                list.innerHTML = '<div class="text-center py-8"><span class="material-symbols-outlined text-outline text-4xl mb-2">person_off</span><p class="text-sm text-on-surface-variant">Belum ada anggota</p></div>';
                return;
            }
            data.forEach(function(s) {
                const d = document.createElement('div');
                d.className = 'flex items-center gap-3 p-3 rounded-lg bg-surface-container-low';
                d.innerHTML = '<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary text-sm font-bold shrink-0">' + s.initials + '</div>' +
                    '<div><p class="font-body-md font-bold text-on-surface">' + s.name + '</p><p class="text-xs text-on-surface-variant">' + s.class + (s.major ? ' | ' + s.major : '') + '</p></div>';
                list.appendChild(d);
            });
        })
        .catch(() => {
            list.innerHTML = '<div class="text-center py-4 text-error">Gagal memuat data</div>';
        });

    document.getElementById('members-modal').classList.remove('hidden');
    document.getElementById('members-modal').classList.add('flex');
    document.body.classList.add('modal-open');
}
function closeMembersModal() {
    document.getElementById('members-modal').classList.add('hidden');
    document.getElementById('members-modal').classList.remove('flex');
    document.body.classList.remove('modal-open');
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeMembersModal(); closeRegister(); }
});

function openRegister(id) {
    document.getElementById('register-id').value = id;
    document.getElementById('register-modal').classList.remove('hidden');
    document.getElementById('register-modal').classList.add('flex');
    document.body.classList.add('modal-open');
}
function closeRegister() {
    document.getElementById('register-modal').classList.add('hidden');
    document.getElementById('register-modal').classList.remove('flex');
    document.body.classList.remove('modal-open');
}
</script>

<div id="register-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeRegister()"></div>
    <div class="relative bg-surface rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl animate-fade-in p-6">
        <button onclick="closeRegister()" class="absolute top-4 right-4 w-8 h-8 rounded-full hover:bg-surface-container-high flex items-center justify-center">
            <span class="material-symbols-outlined">close</span>
        </button>
        <h3 class="font-headline-lg text-headline-lg text-on-surface mb-1">Formulir Pendaftaran</h3>
        <p class="text-body-md text-on-surface-variant mb-6">Lengkapi data diri dan alasan Anda bergabung.</p>
        <form method="POST" action="" id="register-form">
            @csrf
            <input type="hidden" id="register-id" name="activity_id" value="">
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Kelas <span class="text-error">*</span></label>
                        <input type="text" name="class" required value="{{ Auth::user()->class }}" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright text-on-surface" placeholder="X-A, XI IPA 1">
                    </div>
                    <div>
                        <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Jurusan <span class="text-error">*</span></label>
                        <input type="text" name="major" required value="{{ Auth::user()->major }}" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright text-on-surface" placeholder="IPA, IPS, Bahasa">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Nomor Telepon <span class="text-error">*</span></label>
                        <input type="tel" name="phone" required value="{{ Auth::user()->phone }}" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright text-on-surface" placeholder="08xxxxxxxxxx">
                    </div>
                    <div>
                        <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Alamat <span class="text-error">*</span></label>
                        <input type="text" name="address" required value="{{ Auth::user()->address }}" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright text-on-surface" placeholder="Alamat lengkap">
                    </div>
                </div>
                <div>
                    <label class="font-label-md text-label-md text-on-surface-variant block mb-1">Alasan Masuk <span class="text-error">*</span></label>
                    <textarea name="reason" required rows="3" class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-bright text-on-surface resize-none" placeholder="Ceritakan alasan dan motivasi Anda bergabung..."></textarea>
                </div>
            </div>
            <button type="submit" class="w-full mt-6 py-3 rounded-lg bg-primary text-on-primary font-title-md text-title-md hover:opacity-90 transition-all active:scale-95">
                Daftar Sekarang
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('register-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('register-id').value;
    this.action = '{{ url("activities") }}/' + id + '/register';
    this.submit();
});
</script>
@endsection