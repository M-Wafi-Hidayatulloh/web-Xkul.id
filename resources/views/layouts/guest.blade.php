<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') | XKUL.id</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-tint": "#4059aa", "on-tertiary-fixed": "#2a1700", "on-surface": "#0b1c30",
                        "surface-variant": "#d3e4fe", "on-tertiary-container": "#ef9900",
                        "secondary-fixed-dim": "#6bd8cb", "tertiary-fixed-dim": "#ffb95f",
                        "tertiary-container": "#5c3800", "surface-container-lowest": "#ffffff",
                        "surface-container-highest": "#d3e4fe", "error": "#ba1a1a", "secondary": "#006a61",
                        "on-secondary-fixed": "#00201d", "on-primary-container": "#90a8ff", "tertiary": "#3e2400",
                        "primary-container": "#1e3a8a", "on-primary-fixed-variant": "#264191",
                        "on-surface-variant": "#444651", "secondary-container": "#86f2e4",
                        "error-container": "#ffdad6", "tertiary-fixed": "#ffddb8", "background": "#f8f9ff",
                        "on-secondary": "#ffffff", "on-secondary-fixed-variant": "#005049",
                        "inverse-primary": "#b6c4ff", "on-secondary-container": "#006f66",
                        "surface-container-low": "#eff4ff", "on-primary": "#ffffff", "outline-variant": "#c5c5d3",
                        "surface": "#f8f9ff", "on-background": "#0b1c30", "surface-dim": "#cbdbf5",
                        "inverse-on-surface": "#eaf1ff", "on-tertiary-fixed-variant": "#653e00",
                        "on-error": "#ffffff", "primary": "#00236f", "outline": "#757682",
                        "on-error-container": "#93000a", "primary-fixed-dim": "#b6c4ff",
                        "secondary-fixed": "#89f5e7", "primary-fixed": "#dce1ff", "inverse-surface": "#213145",
                        "on-primary-fixed": "#00164e", "surface-bright": "#f8f9ff",
                        "surface-container-high": "#dce9ff", "on-tertiary": "#ffffff",
                        "surface-container": "#e5eeff"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: { "stack-md": "16px", "margin-mobile": "16px", gutter: "24px", "stack-sm": "4px", base: "8px", "stack-lg": "32px", "margin-desktop": "32px", "container-max": "1280px" },
                    fontFamily: { "title-md": ["Inter"], "display-lg": ["Inter"], "headline-lg-mobile": ["Inter"], "label-md": ["Inter"], "headline-lg": ["Inter"], "body-md": ["Inter"], "body-lg": ["Inter"] },
                    fontSize: { "title-md": ["20px", { lineHeight: "28px", fontWeight: "600" }], "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }], "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }], "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "500" }], "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "600" }], "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }], "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }] }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/eduextra.css') }}">
    @stack('styles')
</head>
<body class="bg-background text-on-background font-body-md text-body-md overflow-x-hidden antialiased">
    @yield('content')
    <script src="{{ asset('js/eduextra.js') }}"></script>
    @stack('scripts')
</body>
</html>
