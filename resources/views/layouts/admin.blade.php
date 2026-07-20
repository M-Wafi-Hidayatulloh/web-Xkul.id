<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | XKUL.id</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-tertiary-fixed": "#2a1700", "inverse-on-surface": "#eaf1ff", "primary": "#00236f",
                        "on-secondary": "#ffffff", "tertiary-fixed": "#ffddb8", "tertiary": "#3e2400",
                        "surface-dim": "#cbdbf5", "primary-container": "#1e3a8a", "on-tertiary-fixed-variant": "#653e00",
                        "on-primary": "#ffffff", "on-tertiary-container": "#ef9900", "primary-fixed-dim": "#b6c4ff",
                        "on-primary-fixed": "#00164e", "on-tertiary": "#ffffff", "on-surface-variant": "#444651",
                        "surface-container-high": "#dce9ff", "tertiary-fixed-dim": "#ffb95f", "outline": "#757682",
                        "primary-fixed": "#dce1ff", "surface-tint": "#4059aa", "on-secondary-fixed": "#00201d",
                        "secondary-fixed-dim": "#6bd8cb", "on-primary-container": "#90a8ff", "background": "#f8f9ff",
                        "outline-variant": "#c5c5d3", "error": "#ba1a1a", "secondary-fixed": "#89f5e7",
                        "on-primary-fixed-variant": "#264191", "surface-container-low": "#eff4ff",
                        "inverse-surface": "#213145", "on-secondary-fixed-variant": "#005049",
                        "on-secondary-container": "#006f66", "inverse-primary": "#b6c4ff",
                        "surface-container-lowest": "#ffffff", "surface-container": "#e5eeff",
                        "on-background": "#0b1c30", "surface-bright": "#f8f9ff", "on-error-container": "#93000a",
                        "surface-variant": "#d3e4fe", "on-error": "#ffffff", "secondary": "#006a61",
                        "tertiary-container": "#5c3800", "on-surface": "#0b1c30", "secondary-container": "#86f2e4",
                        "surface-container-highest": "#d3e4fe", "surface": "#f8f9ff", "error-container": "#ffdad6"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: { "stack-sm": "4px", "stack-md": "16px", "stack-lg": "32px", "margin-mobile": "16px", "container-max": "1280px", "margin-desktop": "32px", gutter: "24px", base: "8px" },
                    fontFamily: { "display-lg": ["Inter"], "label-md": ["Inter"], "headline-lg": ["Inter"], "title-md": ["Inter"], "body-md": ["Inter"], "body-lg": ["Inter"] },
                    fontSize: { "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }], "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "500" }], "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "600" }], "title-md": ["20px", { lineHeight: "28px", fontWeight: "600" }], "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }], "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }] }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/eduextra.css') }}">
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-surface flex min-h-screen overflow-hidden">
    <aside class="fixed left-0 top-0 h-screen w-[280px] bg-surface-container-low border-r border-outline-variant flex flex-col z-50">
        <div class="px-6 py-8">
            <div class="flex items-center gap-3 mb-8">
                <a class="flex items-center gap-3" href="{{ route('admin.dashboard') }}">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
                        <span class="material-symbols-outlined">school</span>
                    </div>
                    <div>
                        <h1 class="font-title-md text-title-md font-bold text-on-surface">XKUL.id</h1>
                        @if(Auth::user()->extracurricular_id)
                            <p class="font-label-md text-label-md text-on-surface-variant">{{ Auth::user()->managedExtracurricular->name ?? 'Ekskul' }}</p>
                        @else
                            <p class="font-label-md text-label-md text-on-surface-variant">Super Admin</p>
                        @endif
                    </div>
                </a>
            </div>
                    <nav class="flex-1 space-y-1 px-0">
                @php
                    $isSuper = !Auth::user()->extracurricular_id;
                    $navItems = [
                        ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dasbor'],
                        ['route' => 'admin.schedule', 'icon' => 'calendar_month', 'label' => 'Jadwal'],
                        ['route' => 'admin.analytics', 'icon' => 'analytics', 'label' => 'Analitik'],
                        ['route' => 'admin.directory', 'icon' => 'person_search', 'label' => 'Direktori'],
                    ];
                    $navItems[] = ['route' => 'admin.extracurriculars', 'icon' => 'settings', 'label' => 'Kelola Ekskul'];
                    $navItems[] = ['route' => 'admin.extracurriculars.create', 'icon' => 'add_circle', 'label' => 'Ekskul Baru'];
                @endphp
                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs($item['route']); @endphp
                    <a class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200
                        {{ $isActive ? 'text-primary font-bold border-r-4 border-primary bg-surface-container-low' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}"
                       href="{{ route($item['route']) }}">
                        <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
                        <span class="font-body-md">{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <div class="mt-10 px-0 space-y-2">
                    <a href="{{ route('admin.profile') }}" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg bg-primary text-on-primary font-medium hover:opacity-90 transition-all">
                        <span class="material-symbols-outlined">person</span>
                        <span class="font-body-md">Profil Saya</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border border-error/30 text-error hover:bg-error-container/10 transition-all font-medium">
                            <span class="material-symbols-outlined">logout</span>
                            <span class="font-body-md">Keluar</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>
        <div class="px-4 pb-6 mt-auto relative" id="admin-user-section">
            <button onclick="toggleAdminUser()" class="w-full flex items-center gap-3 px-4 py-4 bg-surface-container-high rounded-xl hover:bg-surface-container-higher transition-colors cursor-pointer">
                @if(Auth::user()->avatar)
                    <img class="w-10 h-10 rounded-full border-2 border-primary-container object-cover" src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}">
                @else
                    <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary font-bold text-sm shrink-0">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                @endif
                <div class="overflow-hidden text-left flex-1">
                    <p class="font-label-md font-bold truncate text-on-surface">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Administrator</p>
                </div>
                <span class="material-symbols-outlined text-outline text-[18px]">more_vert</span>
            </button>
            <div id="admin-user-dropdown" class="absolute bottom-full left-4 right-4 mb-2 bg-surface border border-outline-variant rounded-xl shadow-2xl hidden z-50 overflow-hidden">
                <a href="{{ route('admin.profile') }}" class="flex items-center gap-2 px-4 py-3 hover:bg-surface-container-low transition-colors text-on-surface font-body-md">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-3 hover:bg-surface-container-low transition-colors text-error font-body-md">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 ml-[280px] h-screen overflow-y-auto custom-scrollbar">
        <header class="sticky top-0 z-40 bg-surface border-b border-outline-variant flex justify-between items-center px-gutter py-stack-md">
            <div class="flex items-center gap-6">
                <div class="relative w-full max-w-md">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input class="w-full pl-10 pr-4 py-2 bg-surface-container border-none rounded-full focus:ring-2 focus:ring-primary text-body-md" placeholder="Cari jadwal ekskul..." type="text">
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative" id="admin-notif">
                    @php
                        $adminReadAt = session('admin_notifications_read_at', now()->subDays(30));
                        $adminNotifs = App\Models\Registration::with(['user', 'extracurricular'])
                            ->where(function ($q) use ($adminReadAt) {
                                $q->where('created_at', '>', $adminReadAt)
                                  ->orWhere(function ($q2) use ($adminReadAt) {
                                      $q2->where('status', 'cancelled')->where('updated_at', '>', $adminReadAt);
                                  });
                            })
                            ->orderBy('updated_at', 'desc')
                            ->take(10)
                            ->get();
                        $adminUnread = $adminNotifs->count();
                    @endphp
                    <button onclick="toggleAdminNotif()" class="p-2 rounded-full hover:bg-surface-container-high transition-shadow duration-200 text-on-surface-variant relative">
                        <span class="material-symbols-outlined">notifications</span>
                        @if($adminUnread > 0)
                            <span id="admin-notif-badge" class="absolute top-1 right-1 w-4 h-4 bg-error text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $adminUnread }}</span>
                        @endif
                    </button>
                    <div id="admin-notif-dropdown" class="absolute right-0 top-full mt-2 w-80 bg-surface border border-outline-variant rounded-xl shadow-2xl hidden z-50 overflow-hidden">
                        <div class="p-4 border-b border-outline-variant">
                            <h3 class="font-title-md text-title-md text-on-surface">Notifikasi</h3>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            @forelse($adminNotifs as $n)
                                <div class="flex items-start gap-3 p-4 hover:bg-surface-container-low transition-colors border-b border-outline-variant/50">
                                    <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-primary text-[16px]">{{ $n->status === 'cancelled' ? 'cancel' : 'check_circle' }}</span>
                                    </div>
                                    <div>
                                        <p class="font-body-md text-body-md text-on-surface">
                                            <strong>{{ $n->user->name }}</strong>
                                            {{ $n->status === 'cancelled' ? 'keluar dari' : 'mendaftar di' }}
                                            <strong>{{ $n->extracurricular->name }}</strong>
                                        </p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $n->status === 'cancelled' ? $n->updated_at->diffForHumans() : $n->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center">
                                    <span class="material-symbols-outlined text-outline text-4xl mb-2">notifications_off</span>
                                    <p class="font-body-md text-body-md text-on-surface-variant">Belum ada notifikasi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
                    <div class="text-right">
                        <p class="font-label-md text-on-surface font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Administrator</p>
                    </div>
                    @if(Auth::user()->avatar)
                        <img class="w-10 h-10 rounded-full border-2 border-primary-container object-cover" src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}">
                    @else
                        <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary font-bold text-sm shrink-0">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    @endif
                </div>
            </div>
        </header>

        <div class="max-w-container-max mx-auto">
            @if(session('success'))
                <div class="p-4 rounded-lg bg-secondary-container/30 border border-secondary/30 flex items-center gap-3 mx-gutter mt-4">
                    <span class="material-symbols-outlined text-secondary">check_circle</span>
                    <p class="font-body-md text-body-md text-on-surface">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-lg bg-error-container/20 border border-error/30 flex items-center gap-3 mx-gutter mt-4">
                    <span class="material-symbols-outlined text-error">error</span>
                    <p class="font-body-md text-body-md text-on-surface">{{ session('error') }}</p>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <div id="global-members-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50" onclick="closeGlobalMembers()"></div>
        <div class="relative bg-surface rounded-2xl max-w-lg w-full max-h-[80vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between p-6 border-b border-outline-variant sticky top-0 bg-surface rounded-t-2xl z-10">
                <div>
                    <h3 id="global-modal-title" class="font-title-md text-title-md text-on-surface"></h3>
                    <p id="global-modal-sub" class="text-sm text-on-surface-variant"></p>
                </div>
                <button onclick="closeGlobalMembers()" class="w-8 h-8 rounded-full hover:bg-surface-container-high flex items-center justify-center">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div id="global-members-list" class="p-6 space-y-3"></div>
        </div>
    </div>

    <script src="{{ asset('js/eduextra.js') }}"></script>
    <script>
        function openGlobalMembers(id, name) {
            document.getElementById('global-modal-title').textContent = name;
            document.getElementById('global-modal-sub').textContent = 'Memuat...';
            document.getElementById('global-members-list').innerHTML = '<div class="text-center py-4"><span class="material-symbols-outlined text-outline text-3xl mb-2">hourglass</span><p class="text-sm text-on-surface-variant">Memuat...</p></div>';
            document.getElementById('global-members-modal').classList.remove('hidden');
            document.getElementById('global-members-modal').classList.add('flex');
            document.body.style.overflow = 'hidden';
            fetch('{{ url("activities") }}/' + id + '/members')
                .then(r => r.json())
                .then(data => {
                    const list = document.getElementById('global-members-list');
                    list.innerHTML = '';
                    document.getElementById('global-modal-sub').textContent = data.length + ' anggota aktif';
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
                });
        }
        function closeGlobalMembers() {
            document.getElementById('global-members-modal').classList.add('hidden');
            document.getElementById('global-members-modal').classList.remove('flex');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') { closeGlobalMembers(); }
        });
        function toggleAdminUser() {
            document.getElementById('admin-user-dropdown').classList.toggle('hidden');
        }
        document.addEventListener('click', function(e) {
            const s = document.getElementById('admin-user-section');
            if (s && !s.contains(e.target)) {
                const dd = document.getElementById('admin-user-dropdown');
                if (dd) dd.classList.add('hidden');
            }
        });
        function toggleAdminNotif() {
            const d = document.getElementById('admin-notif-dropdown');
            d.classList.toggle('hidden');
            if (!d.classList.contains('hidden')) {
                const badge = document.getElementById('admin-notif-badge');
                if (badge) badge.remove();
                fetch('{{ route("admin.notifications.read") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
            }
        }
        document.addEventListener('click', function(e) {
            const c = document.getElementById('admin-notif');
            if (c && !c.contains(e.target)) {
                const dd = document.getElementById('admin-notif-dropdown');
                if (dd) dd.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
