<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}?v=2">
    @php
        $seoTitle = trim($__env->yieldContent('title', $settings['site_title'] ?? 'Sandipan Bhunia - Full Stack Developer & QA Engineer'));
        $seoDescription = trim($__env->yieldContent('description', $settings['site_description'] ?? 'Portfolio of Sandipan Bhunia — Full-Stack Laravel Developer & QA Engineer building scalable PHP, Laravel, MySQL, PostgreSQL, and Docker web applications.'));
        $seoUrl = url()->current();
        $seoImage = asset($settings['profile_photo'] ?? 'images/default-avatar.svg');
        $seoName = 'Sandipan Bhunia';
        $seoSameAs = array_values(array_filter([
            $settings['github'] ?? 'https://github.com/Sandip-2005',
            $settings['linkedin'] ?? 'https://linkedin.com/in/sandipan-bhunia/',
        ]));
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Person',
                    'name' => $seoName,
                    'url' => url('/'),
                    'image' => $seoImage,
                    'jobTitle' => $settings['hero_subtitle'] ?? 'Full Stack Developer & QA Engineer',
                    'description' => $seoDescription,
                    'email' => 'mailto:' . ($settings['email'] ?? 'sandipanbhunia18@gmail.com'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Purba Medinipur',
                        'addressRegion' => 'West Bengal',
                        'addressCountry' => 'IN',
                    ],
                    'alumniOf' => [
                        '@type' => 'CollegeOrUniversity',
                        'name' => 'Contai College (MAKAUT)',
                    ],
                    'sameAs' => $seoSameAs,
                    'knowsAbout' => ['PHP', 'Laravel', 'PostgreSQL', 'MySQL', 'JavaScript', 'Bootstrap', 'Tailwind CSS', 'Docker', 'Manual Testing', 'Quality Assurance'],
                ],
                [
                    '@type' => 'WebSite',
                    'name' => $seoName . ' Portfolio',
                    'url' => url('/'),
                    'description' => $seoDescription,
                ],
            ],
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="Sandipan Bhunia, Full Stack Developer, Laravel Developer, PHP Developer, QA Engineer, Software Tester, PostgreSQL, MySQL, Portfolio, West Bengal, Contai College, MAKAUT">
    <meta name="author" content="{{ $seoName }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#0D0D0F">
    <link rel="canonical" href="{{ $seoUrl }}">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:site_name" content="{{ $seoName }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:locale" content="en_US">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <!-- JSON-LD Structured Data (Person + WebSite) -->
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Prevent flash of wrong theme before paint -->
    <script>
        (function () {
            try {
                const saved = localStorage.getItem('portfolio_theme') || 'dark';
                document.documentElement.setAttribute('data-theme', saved);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <!-- Google Fonts: Dynamically loads active theme Heading & Body fonts -->
    @php
        $fontPresets = config('fonts.presets', []);
        $activeFonts = $activeTheme?->typography_tokens ?? [];
        $headCss = $activeFonts['--font-heading'] ?? "'Plus Jakarta Sans', 'Inter', system-ui, sans-serif";
        $bodyCss = $activeFonts['--font-body'] ?? "'Plus Jakarta Sans', 'Inter', system-ui, sans-serif";
        $googleFamilies = collect(['Plus+Jakarta+Sans:wght@500;600;700;800', 'Inter:wght@400;500;600;700']);
        foreach ($fontPresets as $fp) {
            if (str_contains($headCss, $fp['name']) || str_contains($bodyCss, $fp['name'])) {
                $googleFamilies->push($fp['google']);
            }
        }
        $googleFontUrl = 'https://fonts.googleapis.com/css2?family=' . $googleFamilies->unique()->implode('&family=') . '&display=swap';
    @endphp
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $googleFontUrl }}" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS CDN (utility compatibility) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style id="obsidian-design-system">
        /* =====================================================================
         * 1. FLAGSHIP DESIGN TOKENS — OBSIDIAN + LAVENDER / PEACH GRADIENT
         *    Easy to override via the Admin Theme Builder later.
         * ===================================================================== */
        :root,
        [data-theme="dark"] {
            --bg-primary: #0D0D0F;
            --bg-secondary: #141418;
            --bg-elevated: #1A1A20;
            --surface-card: #141418;
            --surface-pill: rgba(255, 255, 255, 0.03);
            --surface-pill-hover: rgba(255, 255, 255, 0.07);
            --border-hairline: rgba(255, 255, 255, 0.08);
            --border-strong: rgba(255, 255, 255, 0.16);
            --border-color: rgba(255, 255, 255, 0.08);
            --grid-line: rgba(255, 255, 255, 0.04);

            --text-primary: #FFFFFF;
            --text-secondary: #A1A1AA;
            --text-muted: #71717A;
            --text-on-gradient: #0D0D0F;

            --accent-start: #8B8BFF;
            --accent-mid: #D8A7FF;
            --accent-end: #FFD6BA;
            --accent-primary: #8B8BFF;
            --accent-secondary: #FFD6BA;
            --gradient-accent: linear-gradient(135deg, #8B8BFF 0%, #D8A7FF 50%, #FFD6BA 100%);
            --gradient-accent-rev: linear-gradient(135deg, #FFD6BA 0%, #D8A7FF 50%, #8B8BFF 100%);
            --gradient-bar: linear-gradient(90deg, #8B8BFF 0%, #D8A7FF 55%, #FFD6BA 100%);
            --glow-ambient: rgba(139, 139, 255, 0.18);

            --font-heading: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            --font-body: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
            --font-scale: 1;

            --card-radius: 16px;
            --card-blur: 12px;
            --card-border-width: 1px;
            --card-opacity: 1;
            --card-shadow: 0 12px 36px rgba(0, 0, 0, 0.45);
            --btn-radius: 9999px;
            --hover-transform: translateY(-4px);

            --nav-bg: rgba(13, 13, 15, 0.72);
            --success-color: #34D399;
            --danger-color: #F87171;
        }

        [data-theme="light"] {
            --bg-primary: #F8F7FA;
            --bg-secondary: #FFFFFF;
            --bg-elevated: #F1EFF6;
            --surface-card: #FFFFFF;
            --surface-pill: rgba(13, 13, 15, 0.04);
            --surface-pill-hover: rgba(13, 13, 15, 0.08);
            --border-hairline: rgba(13, 13, 15, 0.09);
            --border-strong: rgba(13, 13, 15, 0.18);
            --border-color: rgba(13, 13, 15, 0.10);
            --grid-line: rgba(13, 13, 15, 0.045);

            --text-primary: #0D0D0F;
            --text-secondary: #52525B;
            --text-muted: #71717A;
            --text-on-gradient: #0D0D0F;

            --accent-primary: #6366F1;
            --accent-secondary: #F4A261;
            --glow-ambient: rgba(139, 139, 255, 0.22);
            --card-shadow: 0 10px 30px rgba(13, 13, 15, 0.08);
            --nav-bg: rgba(248, 247, 250, 0.80);
        }

        /* =====================================================================
         * 2. BASE & TYPOGRAPHY
         * ===================================================================== */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: var(--font-body);
            font-size: calc(1rem * var(--font-scale, 1));
            line-height: 1.65;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            color: var(--text-primary);
            letter-spacing: -0.025em;
        }

        a {
            transition: color 0.2s ease, opacity 0.2s ease, transform 0.2s ease;
        }

        main {
            position: relative;
            z-index: 1;
            padding-top: 88px;
        }

        .container-obsidian {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        @media (min-width: 768px) {
            .container-obsidian {
                padding: 0 2rem;
            }
        }

        /* Sparkle & Gradient Helpers */
        .text-gradient {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sparkle-inline {
            display: inline-block;
            color: var(--accent-mid);
            font-size: 0.85em;
            vertical-align: middle;
            margin-left: 0.35rem;
            filter: drop-shadow(0 0 8px rgba(216, 167, 255, 0.55));
        }

        .section-heading {
            font-size: clamp(1.55rem, 2.8vw, 2.1rem);
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        /* =====================================================================
         * 3. FLOATING PILL NAVIGATION BAR
         * ===================================================================== */
        .obsidian-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 0;
            background: var(--nav-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid transparent;
            transition: border-color 0.3s ease, padding 0.3s ease, background-color 0.3s ease;
        }

        .obsidian-nav.scrolled {
            padding: 0.75rem 0;
            border-bottom-color: var(--border-hairline);
        }

        .nav-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: -0.02em;
            white-space: nowrap;
        }

        .nav-brand:hover {
            color: var(--text-primary);
            opacity: 0.9;
        }

        .nav-brand-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-accent);
            color: var(--text-on-gradient);
            font-size: 0.85rem;
            box-shadow: 0 0 18px rgba(139, 139, 255, 0.35);
        }

        .nav-pill-container {
            display: none;
            align-items: center;
            gap: 0.25rem;
            padding: 0.35rem 0.45rem;
            border-radius: 9999px;
            background: var(--surface-pill);
            border: 1px solid var(--border-strong);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        @media (min-width: 992px) {
            .nav-pill-container {
                display: inline-flex;
            }
        }

        .nav-pill-link {
            padding: 0.42rem 0.9rem;
            border-radius: 9999px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 500;
            white-space: nowrap;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .nav-pill-link:hover {
            color: var(--text-primary);
            background: var(--surface-pill-hover);
        }

        .nav-pill-link.active {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.10);
        }

        [data-theme="light"] .nav-pill-link.active {
            background: rgba(13, 13, 15, 0.08);
        }

        .btn-pill-gradient {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.52rem 1.15rem;
            border-radius: 9999px;
            background: var(--gradient-accent);
            color: var(--text-on-gradient) !important;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.22s ease, box-shadow 0.22s ease, opacity 0.22s ease;
        }

        .btn-pill-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(139, 139, 255, 0.35);
            opacity: 0.96;
        }

        .btn-pill-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.62rem 1.35rem;
            border-radius: 9999px;
            background: transparent;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-strong);
            font-weight: 500;
            font-size: 0.92rem;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.22s ease, background-color 0.22s ease, border-color 0.22s ease;
        }

        .btn-pill-outline:hover {
            transform: translateY(-2px);
            background: var(--surface-pill-hover);
            border-color: var(--text-secondary);
        }

        .btn-pill-lg {
            padding: 0.72rem 1.6rem;
            font-size: 0.95rem;
        }

        /* Sleek Theme Toggle Pill */
        .theme-toggle-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.32rem 0.5rem;
            border-radius: 9999px;
            background: var(--surface-pill);
            border: 1px solid var(--border-strong);
            cursor: pointer;
            color: var(--text-secondary);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .theme-toggle-pill:hover {
            border-color: var(--text-secondary);
            background: var(--surface-pill-hover);
        }

        .theme-toggle-dot {
            width: 24px;
            height: 24px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        [data-theme="dark"] .theme-toggle-dot--moon {
            background: rgba(255, 255, 255, 0.16);
            color: #FFD6BA;
        }

        [data-theme="light"] .theme-toggle-dot--sun {
            background: rgba(13, 13, 15, 0.10);
            color: #D97706;
        }

        /* Mobile Menu Drawer */
        .mobile-toggle-btn {
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            border: 1px solid var(--border-strong);
            background: var(--surface-pill);
            color: var(--text-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        @media (min-width: 992px) {
            .mobile-toggle-btn { display: none; }
        }

        .mobile-drawer {
            position: fixed;
            inset: 0;
            z-index: 1050;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
        }

        .mobile-drawer.open {
            opacity: 1;
            pointer-events: auto;
        }

        .mobile-drawer-panel {
            position: absolute;
            top: 1rem;
            right: 1rem;
            left: 1rem;
            max-width: 420px;
            margin-left: auto;
            background: var(--bg-secondary);
            border: 1px solid var(--border-strong);
            border-radius: 20px;
            padding: 1.25rem;
            transform: translateY(-16px);
            transition: transform 0.25s ease;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        }

        .mobile-drawer.open .mobile-drawer-panel {
            transform: translateY(0);
        }

        .mobile-drawer-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.72rem 1rem;
            border-radius: 9999px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .mobile-drawer-link:hover,
        .mobile-drawer-link.active {
            color: var(--text-primary);
            background: var(--surface-pill-hover);
        }

        /* =====================================================================
         * 4. HERO GRID CANVAS + SPARKLES
         * ===================================================================== */
        .hero-grid-section {
            position: relative;
            padding: clamp(4.5rem, 10vw, 7.5rem) 0 clamp(3.5rem, 8vw, 5.5rem);
            overflow: hidden;
            background-color: var(--bg-primary);
        }

        .hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, var(--grid-line) 1px, transparent 1px),
                linear-gradient(to bottom, var(--grid-line) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse 75% 70% at 50% 45%, #000 35%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 45%, #000 35%, transparent 100%);
            pointer-events: none;
        }

        .hero-glow-orb {
            position: absolute;
            width: 520px;
            height: 320px;
            left: 50%;
            top: 42%;
            transform: translate(-50%, -50%);
            background: radial-gradient(ellipse, rgba(139, 139, 255, 0.16) 0%, rgba(216, 167, 255, 0.08) 45%, transparent 75%);
            filter: blur(36px);
            pointer-events: none;
        }

        .hero-sparkle {
            position: absolute;
            pointer-events: none;
            animation: sparkleFloat 5.5s ease-in-out infinite;
        }

        @keyframes sparkleFloat {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.85; }
            50% { transform: translateY(-8px) scale(1.08); opacity: 1; }
        }

        .hero-title {
            font-size: clamp(2.15rem, 5.2vw, 3.85rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.04em;
            max-width: 780px;
            margin: 0 auto 1.25rem;
            color: var(--text-primary);
        }

        .hero-subtitle {
            font-size: clamp(0.98rem, 1.8vw, 1.12rem);
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.65;
        }

        /* =====================================================================
         * 5. TECH STACK MARQUEE TICKER
         * ===================================================================== */
        .marquee-strip {
            border-top: 1px solid var(--border-hairline);
            border-bottom: 1px solid var(--border-hairline);
            background: var(--bg-secondary);
            overflow: hidden;
            padding: 1rem 0;
            position: relative;
        }

        .marquee-track {
            display: flex;
            align-items: center;
            gap: 2.25rem;
            width: max-content;
            animation: marqueeScroll 32s linear infinite;
        }

        .marquee-strip:hover .marquee-track {
            animation-play-state: paused;
        }

        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .marquee-item {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.92rem;
            white-space: nowrap;
        }

        .marquee-item i {
            color: var(--text-primary);
            opacity: 0.85;
        }

        .marquee-sep {
            color: var(--accent-mid);
            font-size: 0.7rem;
            opacity: 0.75;
        }

        /* =====================================================================
         * 6. DYNAMIC CARD VARIANT ENGINE (applies to home & all multipage cards)
         * ===================================================================== */
        .obsidian-card,
        .ui-card {
            background: var(--surface-card);
            border-radius: var(--card-radius, 16px);
            border: var(--card-border-width, 1px) solid var(--border-hairline);
            box-shadow: var(--card-shadow, none);
            opacity: var(--card-opacity, 1);
            padding: 1.35rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.28s ease,
                        box-shadow 0.28s ease,
                        background-color 0.28s ease;
        }

        /* Variant: Glassmorphism */
        .ui-card--glass {
            background: var(--surface-card);
            backdrop-filter: blur(var(--card-blur, 18px));
            -webkit-backdrop-filter: blur(var(--card-blur, 18px));
            border: var(--card-border-width, 1px) solid var(--border-color);
            box-shadow: var(--card-shadow, 0 10px 40px rgba(0, 0, 0, 0.18));
        }

        /* Variant: Neo-Brutalism (matches bold ink-border + offset shadow mockups!) */
        .ui-card--neo {
            background: var(--surface-card);
            border: 3px solid var(--border-color, #0f172a);
            box-shadow: 6px 6px 0 var(--border-color, #0f172a);
            border-radius: min(var(--card-radius, 10px), 12px);
        }
        [data-theme="dark"] .ui-card--neo {
            border-color: var(--accent-primary, #facc15);
            box-shadow: 6px 6px 0 var(--accent-primary, #facc15);
        }
        [data-theme="light"] .ui-card--neo {
            border-color: #0f172a;
            box-shadow: 6px 6px 0 #0f172a;
        }

        /* Variant: Minimal */
        .ui-card--minimal {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            box-shadow: none;
        }

        /* Variant: Glow */
        .ui-card--glow {
            background: var(--surface-card);
            backdrop-filter: blur(var(--card-blur, 14px));
            -webkit-backdrop-filter: blur(var(--card-blur, 14px));
            border: var(--card-border-width, 1px) solid color-mix(in srgb, var(--accent-primary) 45%, transparent);
            box-shadow: 0 0 24px color-mix(in srgb, var(--accent-primary) 20%, transparent);
        }

        /* Variant: Elevated */
        .ui-card--elevated {
            background: var(--surface-card);
            border: 1px solid var(--border-hairline);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.30);
        }
        [data-theme="light"] .ui-card--elevated {
            box-shadow: 0 14px 36px rgba(13, 13, 15, 0.10);
        }

        /* Border styles */
        .ui-border--dashed { border-style: dashed !important; }
        .ui-border--dotted { border-style: dotted !important; }
        .ui-border--none { border-width: 0 !important; }

        /* Hover Effect Engine */
        .ui-hover--lift:hover {
            transform: var(--hover-transform, translateY(-4px));
        }
        .ui-card--neo.ui-hover--lift:hover {
            transform: translate(-3px, -3px);
            box-shadow: 9px 9px 0 var(--border-color, #0f172a);
        }
        [data-theme="dark"] .ui-card--neo.ui-hover--lift:hover {
            box-shadow: 9px 9px 0 var(--accent-primary, #facc15);
        }
        [data-theme="light"] .ui-card--neo.ui-hover--lift:hover {
            box-shadow: 9px 9px 0 #0f172a;
        }
        .ui-hover--glow:hover {
            transform: translateY(-4px);
            border-color: var(--accent-primary);
            box-shadow: 0 0 36px color-mix(in srgb, var(--accent-primary) 42%, transparent);
        }
        .ui-hover--tilt:hover {
            transform: perspective(900px) rotateX(2deg) rotateY(-2deg) translateY(-4px);
        }
        .ui-hover--none:hover {
            transform: none;
        }

        /* Subtle Neo-Brutalist page grid enhancement when active theme uses neo */
        body[data-card-variant="neo"] .hero-grid-bg {
            background-size: 40px 40px;
            opacity: 0.9;
        }
        body[data-card-variant="neo"] .btn-pill-gradient,
        body[data-card-variant="neo"] .btn-pill-outline {
            border: 2px solid #0f172a !important;
            box-shadow: 3px 3px 0 #0f172a;
        }
        [data-theme="dark"] body[data-card-variant="neo"] .btn-pill-gradient,
        [data-theme="dark"] body[data-card-variant="neo"] .btn-pill-outline,
        html[data-theme="dark"] body[data-card-variant="neo"] .btn-pill-gradient,
        html[data-theme="dark"] body[data-card-variant="neo"] .btn-pill-outline {
            border-color: var(--accent-primary, #facc15) !important;
            box-shadow: 3px 3px 0 var(--accent-primary, #facc15);
        }
        .ui-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.35rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }
        .ui-btn--primary {
            background: var(--gradient-accent);
            color: #FFFFFF !important;
        }
        [data-theme="dark"] .ui-btn--primary {
            color: var(--text-on-gradient) !important;
        }
        .ui-btn--outline {
            background: transparent;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-strong);
        }
        .ui-btn--primary:hover, .ui-btn--outline:hover { transform: translateY(-2px); }

        .tech-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.22rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-hairline);
            color: var(--text-secondary);
            white-space: nowrap;
        }

        [data-theme="light"] .tech-pill {
            background: rgba(13, 13, 15, 0.04);
        }

        .project-banner {
            height: 180px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1.1rem;
            position: relative;
        }

        .project-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .obsidian-card:hover .project-banner img {
            transform: scale(1.04);
        }

        .project-banner-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-accent);
            color: rgba(13, 13, 15, 0.75);
            font-size: 2.2rem;
            font-weight: 800;
        }

        .project-banner-placeholder.alt {
            background: var(--gradient-accent-rev);
        }

        /* Vertical Process Timeline */
        .process-timeline {
            position: relative;
            padding-left: 0;
        }

        .process-timeline::before {
            content: '';
            position: absolute;
            left: 17px;
            top: 22px;
            bottom: 22px;
            width: 1px;
            background: linear-gradient(180deg, rgba(139, 139, 255, 0.45), rgba(255, 214, 186, 0.25));
        }

        .process-step {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 1.1rem;
            padding-bottom: 2rem;
        }

        .process-step:last-child {
            padding-bottom: 0;
        }

        .process-num {
            width: 35px;
            height: 35px;
            border-radius: 9999px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            font-size: 0.82rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
        }

        .process-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Gradient Progress Bar (In the Lab) */
        .lab-progress-track {
            width: 100%;
            height: 8px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        [data-theme="light"] .lab-progress-track {
            background: rgba(13, 13, 15, 0.08);
        }

        .lab-progress-fill {
            height: 100%;
            border-radius: 9999px;
            background: var(--gradient-bar);
            transition: width 1s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Bento Metric Numbers */
        .metric-gradient {
            font-size: clamp(1.8rem, 3vw, 2.3rem);
            font-weight: 800;
            line-height: 1.1;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* CTA Card */
        .cta-obsidian {
            background: var(--bg-secondary);
            border: 1px solid var(--border-hairline);
            border-radius: 24px;
            padding: clamp(2.25rem, 5vw, 3.75rem) 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-obsidian::before {
            content: '';
            position: absolute;
            width: 420px;
            height: 200px;
            left: 50%;
            top: -80px;
            transform: translateX(-50%);
            background: radial-gradient(ellipse, rgba(139, 139, 255, 0.22), transparent 70%);
            filter: blur(28px);
            pointer-events: none;
        }

        /* =====================================================================
         * 7. FOOTER
         * ===================================================================== */
        .obsidian-footer {
            border-top: 1px solid var(--border-hairline);
            padding: 2rem 0 2.5rem;
            margin-top: 3rem;
        }

        .footer-social-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.5rem;
            border-radius: 9999px;
            background: var(--surface-pill);
            border: 1px solid var(--border-hairline);
        }

        .footer-social-link {
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .footer-social-link:hover {
            color: var(--text-primary);
            background: var(--surface-pill-hover);
        }

        /* =====================================================================
         * 8. CV MODAL & NOTIFICATIONS
         * ===================================================================== */
        .cv-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .cv-modal.active { display: flex; }
        .cv-modal-content {
            background: var(--bg-secondary);
            border: 1px solid var(--border-strong);
            border-radius: 18px;
            width: 100%;
            max-width: 960px;
            height: 88vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .cv-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid var(--border-hairline);
        }
        .btn-cv-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1.15rem;
            border-radius: 9999px;
            background: var(--gradient-accent);
            color: var(--text-on-gradient) !important;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            border: none;
        }
        .btn-cv-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1.15rem;
            border-radius: 9999px;
            background: transparent;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-strong);
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .toast-notification {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 3000;
            padding: 0.85rem 1.25rem;
            border-radius: 12px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.45);
            display: flex;
            align-items: center;
            gap: 0.65rem;
            max-width: 360px;
            font-size: 0.9rem;
        }
        .toast-notification.success { border-color: rgba(52, 211, 153, 0.5); }
        .toast-notification.error { border-color: rgba(248, 113, 113, 0.5); }

        /* Theme-aware QA Impact Callout Box */
        .impact-callout {
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(52, 211, 153, 0.35);
            color: #a7f3d0;
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
            font-size: 0.84rem;
            font-weight: 500;
            line-height: 1.45;
        }
        [data-theme="light"] .impact-callout {
            background: rgba(16, 185, 129, 0.10);
            border: 1px solid rgba(5, 150, 105, 0.32);
            color: #065f46;
        }

        /* Minimalist Thin 6-Arm Rotary Pinwheel Loader with Mirror Glass Backdrop */
        .page-loader-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            width: 0%;
            z-index: 100000;
            background: var(--text-primary, #000000);
            opacity: 0;
            pointer-events: none;
        }
        .page-loader-bar.active {
            opacity: 1;
            width: 85%;
            transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .page-loader-bar.done {
            opacity: 0;
            width: 100%;
            transition: width 0.15s ease, opacity 0.25s ease 0.1s;
        }

        .page-loader-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(13, 13, 15, 0.42);
            backdrop-filter: blur(14px) saturate(140%);
            -webkit-backdrop-filter: blur(14px) saturate(140%);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.28s ease, visibility 0.28s ease;
        }
        [data-theme="light"] .page-loader-overlay {
            background: rgba(255, 255, 255, 0.52);
        }
        .page-loader-overlay.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transition: none; /* show immediately on click */
        }

        .pinwheel-spinner {
            position: relative;
            width: 88px;
            height: 88px;
            animation: pinwheelSpin 2s linear infinite;
        }
        .pinwheel-arm {
            position: absolute;
            inset: 0;
        }
        .pinwheel-arm::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 15px;
            width: 5px;
            height: 5px;
            margin-left: -2.5px;
            border-radius: 9999px;
            background: #FFFFFF;
            transform-origin: center center;
            animation: pinwheelDotToStick 1s cubic-bezier(0.45, 0, 0.55, 1) infinite;
        }
        [data-theme="light"] .pinwheel-arm::before {
            background: #000000;
        }
        .pinwheel-arm:nth-child(1) { transform: rotate(0deg); }
        .pinwheel-arm:nth-child(2) { transform: rotate(60deg); }
        .pinwheel-arm:nth-child(3) { transform: rotate(120deg); }
        .pinwheel-arm:nth-child(4) { transform: rotate(180deg); }
        .pinwheel-arm:nth-child(5) { transform: rotate(240deg); }
        .pinwheel-arm:nth-child(6) { transform: rotate(300deg); }

        @keyframes pinwheelSpin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        @keyframes pinwheelDotToStick {
            0%, 100% {
                height: 5px;
                top: 15px;
                transform: rotate(0deg);
            }
            45%, 55% {
                height: 26px;
                top: 6px;
                transform: rotate(36deg);
            }
        }

        /* Form inputs in dark/light mode */
        .obsidian-input {
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid var(--border-strong) !important;
            color: var(--text-primary) !important;
            border-radius: 12px !important;
        }
        [data-theme="light"] .obsidian-input {
            background: rgba(13, 13, 15, 0.02) !important;
        }
        .obsidian-input:focus {
            border-color: var(--accent-start) !important;
            box-shadow: 0 0 0 3px rgba(139, 139, 255, 0.18) !important;
        }
    </style>

    <!-- Active Database Theme Overrides (from /secret-gateway/ui-builder) -->
    <style id="dynamic-theme-vars">
        {!! $themeCss ?? '' !!}
    </style>

    @stack('styles')
</head>

@php
    $globalMod = $themeService?->getModuleStyle('projects') ?? ['card_variant' => 'elevated', 'hover_effect' => 'lift', 'border_style' => 'solid'];
@endphp
<body data-card-variant="{{ $globalMod['card_variant'] ?? 'elevated' }}"
      data-hover-effect="{{ $globalMod['hover_effect'] ?? 'lift' }}"
      data-border-style="{{ $globalMod['border_style'] ?? 'solid' }}">
    <!-- Minimalist 2D 6-Arm Rotary Pinwheel Page Loader -->
    <div class="page-loader-bar" id="pageLoaderBar" aria-hidden="true"></div>
    <div class="page-loader-overlay active" id="pageLoaderOverlay" aria-hidden="true">
        <div class="pinwheel-spinner" role="status" aria-label="Loading">
            <span class="pinwheel-arm"></span>
            <span class="pinwheel-arm"></span>
            <span class="pinwheel-arm"></span>
            <span class="pinwheel-arm"></span>
            <span class="pinwheel-arm"></span>
            <span class="pinwheel-arm"></span>
        </div>
    </div>

    <!-- Floating Pill Navigation -->
    <header class="obsidian-nav" id="mainNavbar">
        <div class="container-obsidian d-flex align-items-center justify-content-between gap-3">
            <!-- Left: Brand -->
            <a href="{{ route('home') }}" class="nav-brand">
                <span class="nav-brand-icon"><i class="fas fa-rocket"></i></span>
                <span>Sandipan Bhunia</span>
            </a>

            <!-- Center: Floating Pill Nav -->
            <nav class="nav-pill-container" aria-label="Primary navigation">
                <a href="{{ route('home') }}" class="nav-pill-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-pill-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('projects.index') }}" class="nav-pill-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
                <a href="{{ route('skills') }}" class="nav-pill-link {{ request()->routeIs('skills') ? 'active' : '' }}">Skills</a>
                <a href="{{ route('achievements') }}" class="nav-pill-link {{ request()->routeIs('achievements') ? 'active' : '' }}">QA Achievements</a>
                <a href="{{ route('lab') }}" class="nav-pill-link {{ request()->routeIs('lab') ? 'active' : '' }}">Lab</a>
            </nav>

            <!-- Right: CTA + Theme Toggle + Mobile Trigger -->
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('contact.page') }}" class="btn-pill-gradient d-none d-sm-inline-flex">
                    <span>Hire Me</span>
                    <i class="fas fa-arrow-up-right-from-square" style="font-size: 0.72rem;"></i>
                </a>

                <button type="button" class="theme-toggle-pill" onclick="toggleTheme()" title="Toggle Dark / Light Mode" aria-label="Toggle theme">
                    <span class="theme-toggle-dot theme-toggle-dot--moon"><i class="fas fa-moon"></i></span>
                    <span class="theme-toggle-dot theme-toggle-dot--sun"><i class="fas fa-sun"></i></span>
                </button>

                <button type="button" class="mobile-toggle-btn" onclick="toggleMobileMenu()" aria-label="Open menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Menu -->
    <div class="mobile-drawer" id="mobileDrawer" onclick="if (event.target === this) toggleMobileMenu();">
        <div class="mobile-drawer-panel">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom: 1px solid var(--border-hairline);">
                <span class="nav-brand">
                    <span class="nav-brand-icon"><i class="fas fa-rocket"></i></span>
                    <span>Sandipan Bhunia</span>
                </span>
                <button type="button" class="mobile-toggle-btn" onclick="toggleMobileMenu()" aria-label="Close menu">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <a href="{{ route('home') }}" class="mobile-drawer-link {{ request()->routeIs('home') ? 'active' : '' }}">Home <i class="fas fa-chevron-right small opacity-50"></i></a>
            <a href="{{ route('about') }}" class="mobile-drawer-link {{ request()->routeIs('about') ? 'active' : '' }}">About <i class="fas fa-chevron-right small opacity-50"></i></a>
            <a href="{{ route('projects.index') }}" class="mobile-drawer-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects <i class="fas fa-chevron-right small opacity-50"></i></a>
            <a href="{{ route('skills') }}" class="mobile-drawer-link {{ request()->routeIs('skills') ? 'active' : '' }}">Skills <i class="fas fa-chevron-right small opacity-50"></i></a>
            <a href="{{ route('achievements') }}" class="mobile-drawer-link {{ request()->routeIs('achievements') ? 'active' : '' }}">QA Achievements <i class="fas fa-chevron-right small opacity-50"></i></a>
            <a href="{{ route('lab') }}" class="mobile-drawer-link {{ request()->routeIs('lab') ? 'active' : '' }}">Lab <i class="fas fa-chevron-right small opacity-50"></i></a>

            <div class="mt-3 pt-3" style="border-top: 1px solid var(--border-hairline);">
                <a href="{{ route('contact.page') }}" class="btn-pill-gradient w-100">
                    <span>Hire Me</span>
                    <i class="fas fa-arrow-up-right-from-square" style="font-size: 0.72rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Minimal Dark Footer -->
    <footer class="obsidian-footer">
        <div class="container-obsidian d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
            <a href="{{ route('home') }}" class="nav-brand">
                <span class="nav-brand-icon" style="width: 26px; height: 26px; font-size: 0.75rem;"><i class="fas fa-rocket"></i></span>
                <span class="small">Sandipan Bhunia</span>
            </a>

            <div class="footer-social-pill">
                <a href="{{ $settings['github'] ?? 'https://github.com/Sandip-2005' }}" target="_blank" rel="noopener noreferrer" class="footer-social-link" title="GitHub">
                    <i class="fab fa-github"></i>
                </a>
                <a href="{{ $settings['linkedin'] ?? 'https://linkedin.com/in/sandipan-bhunia/' }}" target="_blank" rel="noopener noreferrer" class="footer-social-link" title="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="mailto:{{ $settings['email'] ?? 'sandipanbhunia18@gmail.com' }}" class="footer-social-link" title="Email">
                    <i class="fas fa-envelope"></i>
                </a>
                <a href="{{ route('contact.page') }}" class="footer-social-link" title="Contact">
                    <i class="fas fa-paper-plane"></i>
                </a>
            </div>

            <p class="small mb-0" style="color: var(--text-muted);">
                &copy; {{ date('Y') }} Sandipan Bhunia. Built with Laravel &amp; PostgreSQL.
            </p>
        </div>
    </footer>

    <!-- CV Preview Modal -->
    <div class="cv-modal" id="cvModal" onclick="if (event.target === this) closeCVModal();">
        <div class="cv-modal-content">
            <div class="cv-modal-header">
                <h6 class="mb-0 fw-bold" id="cvModalTitle" style="color: var(--text-primary);">Resume Preview</h6>
                <div class="d-flex align-items-center gap-2">
                    <a id="cvDownloadBtn" href="#" target="_blank" class="btn-cv-download">
                        <i class="fas fa-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn-cv-view" onclick="closeCVModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <iframe id="cvIframe" src="about:blank" style="width: 100%; flex: 1; border: 0; background: #fff;"></iframe>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', next);
            try { localStorage.setItem('portfolio_theme', next); } catch (e) {}
        }

        // Minimalist 6-Arm Pinwheel Page-Switch Loader
        (function () {
            const bar = document.getElementById('pageLoaderBar');
            const overlay = document.getElementById('pageLoaderOverlay');
            const shownAt = Date.now();
            const MIN_SHOW_MS = 450;

            function showPageLoader() {
                if (bar) {
                    bar.classList.remove('done');
                    bar.classList.add('active');
                }
                if (overlay) {
                    overlay.classList.add('active');
                }
            }

            function hidePageLoader(immediate = false) {
                const elapsed = Date.now() - shownAt;
                const delay = immediate ? 0 : Math.max(0, MIN_SHOW_MS - elapsed);

                setTimeout(() => {
                    if (bar) {
                        bar.classList.remove('active');
                        bar.classList.add('done');
                        setTimeout(() => bar.classList.remove('done'), 320);
                    }
                    if (overlay) {
                        overlay.classList.remove('active');
                    }
                }, delay);
            }

            // Show immediately on internal navigation clicks, navigate smoothly after a brief frame
            document.addEventListener('click', (e) => {
                if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
                const link = e.target.closest('a[href]');
                if (!link) return;
                const href = link.getAttribute('href') || '';
                if (
                    link.hasAttribute('download') ||
                    link.getAttribute('target') === '_blank' ||
                    href.startsWith('#') ||
                    href.startsWith('mailto:') ||
                    href.startsWith('tel:') ||
                    href.startsWith('javascript:')
                ) return;

                try {
                    const url = new URL(link.href, window.location.origin);
                    if (url.origin !== window.location.origin) return;
                    if (url.pathname === window.location.pathname && url.search === window.location.search) return;
                    if (url.pathname.startsWith('/cv/')) return;
                    e.preventDefault();
                    showPageLoader();
                    setTimeout(() => {
                        window.location.href = link.href;
                    }, 120);
                } catch (_) {}
            });

            window.addEventListener('pageshow', (e) => hidePageLoader(e.persisted));
            if (document.readyState === 'complete') {
                hidePageLoader(false);
            } else {
                window.addEventListener('load', () => hidePageLoader(false));
            }
        })();

        function toggleMobileMenu() {
            document.getElementById('mobileDrawer')?.classList.toggle('open');
        }

        window.addEventListener('scroll', () => {
            document.getElementById('mainNavbar')?.classList.toggle('scrolled', window.scrollY > 24);
        });

        function viewCV(cvId, cvLabel, cvEmbedUrl, cvDownloadUrl) {
            const modal = document.getElementById('cvModal');
            document.getElementById('cvModalTitle').textContent = cvLabel || 'Resume Preview';
            document.getElementById('cvIframe').src = cvEmbedUrl || ('/cv/view/' + cvId);
            document.getElementById('cvDownloadBtn').href = cvDownloadUrl || ('/cv/download/' + cvId);
            modal.classList.add('active');
        }

        function closeCVModal() {
            const modal = document.getElementById('cvModal');
            modal.classList.remove('active');
            document.getElementById('cvIframe').src = 'about:blank';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeCVModal();
                document.getElementById('mobileDrawer')?.classList.remove('open');
            }
        });

        function confirmNavigation(event, message) {
            if (!confirm(message)) {
                event.preventDefault();
                return false;
            }
            return true;
        }

        function showNotification(message, type = 'info') {
            document.querySelectorAll('.toast-notification').forEach(el => el.remove());
            const toast = document.createElement('div');
            toast.className = `toast-notification ${type}`;
            const icon = type === 'success' ? 'fa-check-circle text-success' : (type === 'error' ? 'fa-exclamation-circle text-danger' : 'fa-info-circle');
            toast.innerHTML = `<i class="fas ${icon}"></i><span>${String(message).replace(/\n/g, '<br>')}</span>`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 6000);
        }

        function handleContact(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const btn = form.querySelector('button[type="submit"]');
            const original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';

            fetch('/contact', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) {
                        const msg = data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Failed to send message.');
                        throw new Error(msg);
                    }
                    return data;
                })
                .then(data => {
                    showNotification(data.message || 'Message sent successfully!', 'success');
                    form.reset();
                })
                .catch(err => showNotification(err.message || 'Could not send message.', 'error'))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = original;
                });
        }
    </script>

    @stack('scripts')
</body>

</html>
