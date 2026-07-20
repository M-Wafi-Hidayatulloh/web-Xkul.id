<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'XKUL.id') | XKUL.id</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                    spacing: { "stack-md": "16px", "stack-lg": "32px", "margin-mobile": "16px", "container-max": "1280px", "margin-desktop": "32px", gutter: "24px", base: "8px", "stack-sm": "4px" },
                    fontFamily: { "display-lg": ["Inter"], "label-md": ["Inter"], "headline-lg-mobile": ["Inter"], "body-lg": ["Inter"], "headline-lg": ["Inter"], "title-md": ["Inter"], "body-md": ["Inter"] },
                    fontSize: { "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }], "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "500" }], "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }], "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }], "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "600" }], "title-md": ["20px", { lineHeight: "28px", fontWeight: "600" }], "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }] }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/eduextra.css') }}">
    @stack('styles')
</head>
@php use Illuminate\Support\Facades\Auth; $sessionUser = Auth::user(); @endphp
<body class="text-on-surface">
    <header class="bg-surface docked full-width top-0 border-b border-outline-variant z-50 sticky h-20">
        <div class="flex justify-between items-center px-margin-desktop w-full max-w-container-max mx-auto h-full">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="font-display-lg text-display-lg font-bold text-primary cursor-pointer">XKUL.id</a>
                <nav class="hidden md:flex items-center gap-6">
                    <a class="font-title-md text-title-md {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors" href="{{ route('home') }}">Ekskul</a>
                    @if($sessionUser)
                    <a class="font-title-md text-title-md {{ request()->routeIs('dashboard*') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }} transition-colors" href="{{ route('dashboard') }}">Dashboard Saya</a>
                    @endif
                </nav>
            </div>
            <div class="flex items-center gap-4">
                @if($sessionUser)
                <div class="relative" id="notif-container">
                    @php
                        $stuNotifs = \App\Models\StudentNotification::where('user_id', $sessionUser->id)->latest()->take(10)->get();
                        $unreadNotifCount = \App\Models\StudentNotification::where('user_id', $sessionUser->id)->whereNull('read_at')->count();
                    @endphp
                    <button onclick="toggleNotif()" class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-all active:scale-95 relative" id="notif-btn">
                        notifications
                        @if($unreadNotifCount > 0)
                            <span id="notif-badge" class="absolute -top-1 -right-1 w-4 h-4 bg-error text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $unreadNotifCount }}</span>
                        @endif
                    </button>
                    <div id="notif-dropdown" class="absolute right-0 top-full mt-2 w-80 bg-surface border border-outline-variant rounded-xl shadow-2xl hidden z-50 overflow-hidden">
                        <div class="p-4 border-b border-outline-variant">
                            <h3 class="font-title-md text-title-md text-on-surface">Notifikasi</h3>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            @forelse($stuNotifs as $n)
                                <div class="flex items-start gap-3 p-4 hover:bg-surface-container-low transition-colors border-b border-outline-variant/50">
                                    <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-primary text-[16px]">notifications</span>
                                    </div>
                                    <div>
                                        <p class="font-body-md text-body-md text-on-surface">{{ $n->message }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $n->created_at->diffForHumans() }}</p>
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
                <div class="relative" id="user-menu">
                    <button onclick="toggleUserMenu()" class="flex items-center gap-2 cursor-pointer active:scale-95 transition-transform" title="Menu">
                        <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant">
                            @if($sessionUser->avatar)
                                <img class="w-full h-full object-cover" src="{{ $sessionUser->avatar }}" alt="{{ $sessionUser->name }}">
                            @else
                                <div class="w-full h-full bg-primary-container flex items-center justify-center text-on-primary text-title-md font-bold">{{ strtoupper(substr($sessionUser->name, 0, 1)) }}</div>
                            @endif
                        </div>
                    </button>
                    <div id="user-dropdown" class="absolute right-0 top-full mt-2 w-48 bg-surface border border-outline-variant rounded-xl shadow-2xl hidden z-50 overflow-hidden">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-3 hover:bg-surface-container-low transition-colors text-on-surface font-body-md">
                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                            Dashboard
                        </a>
                        <a href="{{ route('help') }}" class="flex items-center gap-2 px-4 py-3 hover:bg-surface-container-low transition-colors text-on-surface font-body-md">
                            <span class="material-symbols-outlined text-[18px]">help</span>
                            Bantuan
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
                @endif
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-container-max mx-auto px-margin-desktop mt-4">
            <div class="p-4 rounded-lg bg-secondary-container/30 border border-secondary/30 flex items-center gap-3">
                <span class="material-symbols-outlined text-secondary">check_circle</span>
                <p class="font-body-md text-body-md text-on-surface">{{ session('success') }}</p>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-container-max mx-auto px-margin-desktop mt-4">
            <div class="p-4 rounded-lg bg-error-container/20 border border-error/30 flex items-center gap-3">
                <span class="material-symbols-outlined text-error">error</span>
                <p class="font-body-md text-body-md text-on-surface">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if($sessionUser)
        @php
            $pendingNotifs = \App\Models\StudentNotification::where('user_id', $sessionUser->id)
                ->whereNull('read_at')
                ->get();
        @endphp
        @foreach($pendingNotifs as $notif)
            <div class="max-w-container-max mx-auto px-margin-desktop mt-4 notif-banner" data-id="{{ $notif->id }}">
                <div class="p-4 rounded-lg bg-error-container/20 border border-error/30 flex items-center gap-3">
                    <span class="material-symbols-outlined text-error">error</span>
                    <p class="font-body-md text-body-md text-on-surface flex-1">{{ $notif->message }}</p>
                    <button onclick="dismissNotif({{ $notif->id }})" class="text-error/70 hover:text-error text-sm font-bold">Tutup</button>
                </div>
            </div>
        @endforeach
    @endif

    <main>@yield('content')</main>

    <footer class="bg-surface-dim full-width bottom-0 border-t border-outline-variant">
        <div class="py-stack-lg px-margin-desktop flex flex-col md:flex-row justify-between items-start md:items-center w-full max-w-container-max mx-auto gap-8">
            <div class="max-w-xs">
                <a href="{{ route('home') }}" class="font-title-md text-title-md font-bold text-primary cursor-pointer">XKUL.id</a>
                <p class="mt-2 text-body-md text-on-surface-variant">Platform manajemen ekskul terpadu untuk sekolah Indonesia.</p>
            </div>
            <div class="flex flex-col md:flex-row gap-8 md:gap-16">
                <nav class="flex flex-col gap-2">
                    <span class="font-label-md font-bold text-on-surface mb-2">Platform</span>
                    <a class="text-on-surface-variant hover:underline decoration-primary text-body-md" href="{{ route('help') }}">Kebijakan Privasi</a>
                    <a class="text-on-surface-variant hover:underline decoration-primary text-body-md" href="{{ route('help') }}">Ketentuan Layanan</a>
                </nav>
                <nav class="flex flex-col gap-2">
                    <span class="font-label-md font-bold text-on-surface mb-2">Bantuan</span>
                    <a class="text-on-surface-variant hover:underline decoration-primary text-body-md" href="mailto:admin@xkul.id">Hubungi Admin</a>
                    <a class="text-on-surface-variant hover:underline decoration-primary text-body-md" href="{{ route('help') }}">Pusat Bantuan</a>
                </nav>
                <div class="flex flex-col gap-2">
                    <span class="font-label-md font-bold text-on-surface mb-2">Sosial</span>
                    <div class="flex gap-4">
                        <span class="material-symbols-outlined text-primary cursor-pointer hover:opacity-80">face_nod</span>
                        <span class="material-symbols-outlined text-primary cursor-pointer hover:opacity-80">language</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-outline-variant py-6 text-center">
            <p class="font-body-md text-body-md text-on-surface-variant opacity-70">&copy; 2024 XKUL.id. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script src="{{ asset('js/eduextra.js') }}"></script>
    <script>
        function toggleNotif() {
            const d = document.getElementById('notif-dropdown');
            d.classList.toggle('hidden');
            if (!d.classList.contains('hidden')) {
                const badge = document.getElementById('notif-badge');
                if (badge) badge.remove();
            }
        }
        function toggleUserMenu() {
            document.getElementById('user-dropdown').classList.toggle('hidden');
        }
        document.addEventListener('click', function(e) {
            const c = document.getElementById('notif-container');
            if (c && !c.contains(e.target)) {
                const dd = document.getElementById('notif-dropdown');
                if (dd) dd.classList.add('hidden');
            }
            const m = document.getElementById('user-menu');
            if (m && !m.contains(e.target)) {
                const ud = document.getElementById('user-dropdown');
                if (ud) ud.classList.add('hidden');
            }
        });

        function dismissNotif(id) {
            const el = document.querySelector(`.notif-banner[data-id="${id}"]`);
            if (el) el.remove();
            fetch('{{ url("notifications") }}/' + id + '/dismiss', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
        }

        document.querySelectorAll('.notif-banner').forEach(function(banner) {
            let timer;
            banner.addEventListener('mouseenter', function() {
                timer = setTimeout(function() {
                    const id = banner.dataset.id;
                    banner.style.transition = 'opacity 0.5s';
                    banner.style.opacity = '0';
                    setTimeout(function() { dismissNotif(id); }, 500);
                }, 2000);
            });
            banner.addEventListener('mouseleave', function() {
                clearTimeout(timer);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
