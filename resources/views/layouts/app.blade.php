<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - LMS</title>
    <link rel="icon" type="image/webp" href="{{ route('brand.logo') }}">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    {{-- Hotwire Turbo & NProgress for Smooth Navigation (self-hosted, built by scripts/build-static.mjs) --}}
    <script src="{{ asset('vendor/turbo-8.0.0.min.js') }}"></script>
    <script src="{{ asset('vendor/nprogress-0.2.0.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('vendor/nprogress-0.2.0.min.css') }}">

    <style>
        /* ── NProgress Custom Style ──────────────────── */
        #nprogress .bar {
            background: var(--nav-gold) !important;
            height: 3px !important;
        }
        #nprogress .spinner-icon {
            border-top-color: var(--nav-gold) !important;
            border-left-color: var(--nav-gold) !important;
        }
        #nprogress .peg {
            box-shadow: 0 0 10px var(--nav-gold), 0 0 5px var(--nav-gold) !important;
        }

        /* ── Root tokens ─────────────────────────────── */
        :root {
            --nav-navy:      #0B1E3F;
            --nav-navy-md:   #122247;
            --nav-red:       #C0111E;
            --nav-gold:      #C9A84C;
            --nav-gold-lt:   #E2C471;
            --nav-teal:      #0F7E6E;
            --nav-teal-lt:   #14A88F;
            --nav-border:    rgba(11,30,63,0.08);
            --nav-surface:   #FFFFFF;
            --nav-muted:     #6B7280;
            --nav-ink:       #111827;
            --font-body:     'DM Sans', sans-serif;
            --font-display:  'Playfair Display', Georgia, serif;
            --font-mono:     'JetBrains Mono', monospace;
        }

        /* ── Global body font override ───────────────── */
        body { font-family: var(--font-body); }

        /* ── Mobile student padding ──────────────────── */
        @media (max-width: 639px) {
            .nr-student main.nr-main {
                padding-bottom: calc(11rem + env(safe-area-inset-bottom));
            }
        }

        /* ══════════════════════════════════════════════
           MAIN NAVBAR
        ══════════════════════════════════════════════ */
        .nrn-bar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border-bottom: 1px solid var(--nav-border);
            box-shadow: 0 1px 0 rgba(11,30,63,0.05), 0 4px 20px rgba(11,30,63,0.04);
        }
        /* Thin gold accent under logo area */
        .nrn-bar::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(to bottom, var(--nav-gold), transparent);
            opacity: 0.6;
        }
        .nrn-bar-inner {
            max-width: 100%;
            margin: 0 auto;
            padding: 0 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100px;
            gap: 2rem;
        }
        @media (max-width: 639px) {
            .nrn-bar-inner {
                padding: 0 1rem;
                height: 76px;
                gap: 1rem;
            }
        }

        /* ── Logo cluster ───────────────────────────── */
        .nrn-logo-link {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            text-decoration: none;
            flex-shrink: 0;
        }
        .nrn-logo-img {
            height: 72px;
            width: 72px;
            object-fit: contain;
            background: white;
            border-radius: 16px;
            padding: 6px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1), 0 0 0 1px rgba(0,0,0,0.02);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @media (max-width: 639px) {
            .nrn-logo-link { gap: 0.8rem; }
            .nrn-logo-img {
                height: 56px;
                width: 56px;
                border-radius: 14px;
                padding: 5px;
            }
        }
        .nrn-logo-link:hover .nrn-logo-img { 
            transform: scale(1.1) rotate(-3deg);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .nrn-logo-wordmark {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .nrn-logo-word1 {
            font-family: var(--font-display);
            font-size: 1.2rem;
            font-weight: 850;
            color: var(--nav-navy);
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .nrn-logo-word2 {
            font-family: var(--font-body);
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            color: var(--nav-red);
            text-transform: uppercase;
            line-height: 1.2;
        }
        @media (max-width: 480px) {
            .nrn-logo-wordmark { display: none; }
        }

        /* Vertical rule between logo and nav links */
        .nrn-bar-rule {
            width: 1px;
            height: 24px;
            background: var(--nav-border);
            flex-shrink: 0;
        }

        /* ── Nav links (desktop) ────────────────────── */
        .nrn-links {
            display: none;
            align-items: center;
            gap: 0.25rem;
            flex: 1;
        }
        @media (min-width: 768px) { .nrn-links { display: flex; } }

        .nrn-link {
            position: relative;
            padding: 0.45rem 0.9rem;
            border-radius: 2px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--nav-muted);
            transition: color 0.2s ease, background 0.2s ease;
            white-space: nowrap;
        }
        .nrn-link::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            right: 50%;
            height: 2px;
            background: var(--nav-navy);
            transition: left 0.25s ease, right 0.25s ease;
        }
        .nrn-link:hover { color: var(--nav-navy); background: rgba(11,30,63,0.04); }
        .nrn-link:hover::after { left: 0.9rem; right: 0.9rem; }

        /* Active state */
        .nrn-link.nrn-active {
            color: var(--nav-navy);
            background: rgba(11,30,63,0.06);
            font-weight: 700;
        }
        .nrn-link.nrn-active::after { left: 0.9rem; right: 0.9rem; }

        /* Student active uses teal */
        .nrn-link.nrn-active-student {
            color: var(--nav-teal);
            background: rgba(15,126,110,0.07);
        }
        .nrn-link.nrn-active-student::after { background: var(--nav-teal); left: 0.9rem; right: 0.9rem; }

        /* ── Right cluster (actions) ────────────────── */
        .nrn-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }
        @media (max-width: 639px) {
            .nrn-actions { gap: 0.4rem; }
        }

        /* ── Icon button (notif, etc) ───────────────── */
        .nrn-icon-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: transparent;
            border: 1px solid var(--nav-border);
            border-radius: 2px;
            color: var(--nav-muted);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        @media (max-width: 639px) {
            .nrn-icon-btn { width: 34px; height: 34px; }
        }
        .nrn-icon-btn:hover {
            background: rgba(11,30,63,0.04);
            border-color: rgba(11,30,63,0.15);
            color: var(--nav-navy);
        }
        .nrn-icon-btn svg { width: 16px; height: 16px; }

        /* Notification badge */
        .nrn-badge-dot {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            border: 2px solid white;
        }
        .nrn-badge-dot-orange { background: #F97316; }
        .nrn-badge-dot-green  { background: #10B981; }

        /* Numeric notification badge */
        .nrn-badge-num {
            position: absolute;
            top: -4px;
            right: -4px;
            background: linear-gradient(135deg, #FF4B2B, #FF416C);
            color: white;
            font-size: 0.65rem;
            font-weight: 800;
            min-width: 18px;
            height: 18px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid white;
            box-shadow: 0 4px 10px rgba(255, 75, 43, 0.3);
            animation: nrn-pulse-red 2s infinite;
        }
        @keyframes nrn-pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(255, 75, 43, 0.4); }
            70% { box-shadow: 0 0 0 8px rgba(255, 75, 43, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 75, 43, 0); }
        }

        /* ── Dropdown panel ─────────────────────────── */
        .nrn-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            width: 320px;
            max-width: 90vw;
            background: white;
            border: 1px solid rgba(11,30,63,0.1);
            border-radius: 2px;
            box-shadow: 0 16px 48px rgba(11,30,63,0.12), 0 4px 16px rgba(11,30,63,0.06);
            overflow: hidden;
            animation: nrn-dropdown-in 0.2s ease both;
            z-index: 100;
        }
        @keyframes nrn-dropdown-in {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .nrn-dropdown.hidden { display: none !important; }

        .nrn-dd-head {
            padding: 0.85rem 1.1rem;
            border-bottom: 1px solid rgba(11,30,63,0.07);
            background: var(--nav-navy);
        }
        .nrn-dd-head-label {
            font-size: 0.5rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }
        .nrn-dd-head-title {
            font-family: var(--font-display);
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--nav-gold);
        }

        /* ── Student Specific Dropdown ───────────────── */
        #nrNotifMenu .nrn-lesson-card {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            border: 1px solid #F1F5F9;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 0.5rem;
            transition: all 0.2s;
            position: relative;
            background: white;
        }
        #nrNotifMenu .nrn-lesson-card:hover {
            background: #F8FAFC;
            border-color: #E2E8F0;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .nrn-notif-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--nav-teal);
            flex-shrink: 0;
        }
        .nrn-notif-icon-box-recommend { background: #ECFDF5; }
        .nrn-notif-icon-box-unread    { background: #F0FDF4; }
        .nrn-notif-icon-box-read      { background: #F8FAFC; }

        .nrn-notif-content-wrap { flex: 1; min-width: 0; }
        .nrn-notif-eyebrow      { font-size: 0.55rem; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.15rem; }
        .nrn-notif-main-title   { font-size: 0.85rem; font-weight: 800; color: var(--nav-navy); line-height: 1.3; }
        .nrn-notif-main-title-sm { font-size: 0.82rem; font-weight: 700; color: var(--nav-navy); line-height: 1.3; }
        .nrn-notif-desc-text    { font-size: 0.7rem; font-weight: 600; color: #64748B; margin-top: 0.25rem; }
        .nrn-notif-desc-text-sm { font-size: 0.7rem; font-weight: 500; color: #64748B; margin-top: 0.15rem; }
        
        .nrn-notif-unread-indicator {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 6px;
            height: 6px;
            background: var(--nav-teal);
            border-radius: 50%;
        }

        .nrn-dd-body {
            padding: 0.6rem;
            max-height: 380px;
            overflow-y: auto;
        }
        .nrn-dd-body::-webkit-scrollbar { width: 4px; }
        .nrn-dd-body::-webkit-scrollbar-track { background: transparent; }
        .nrn-dd-body::-webkit-scrollbar-thumb { background: rgba(11,30,63,0.1); border-radius: 2px; }

        /* Notification item */
        .nrn-notif-item {
            display: block;
            padding: 0.75rem 0.85rem;
            margin-bottom: 0.35rem;
            border: 1px solid rgba(11,30,63,0.06);
            border-radius: 2px;
            background: #FAFAFA;
            transition: all 0.2s ease;
            text-decoration: none;
            cursor: default;
        }
        .nrn-notif-item:last-child { margin-bottom: 0; }
        .nrn-notif-item:hover { background: white; border-color: rgba(11,30,63,0.12); box-shadow: 0 2px 8px rgba(11,30,63,0.06); }
        a.nrn-notif-item { cursor: pointer; }

        .nrn-notif-inner { display: flex; align-items: flex-start; gap: 0.65rem; }

        .nrn-notif-icon {
            width: 36px;
            height: 36px;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.8rem;
        }
        .nrn-notif-icon-orange { background: rgba(249,115,22,0.08); color: #EA580C; border: 1px solid rgba(249,115,22,0.15); }
        .nrn-notif-icon-teal   { background: rgba(15,126,110,0.08); color: var(--nav-teal); border: 1px solid rgba(15,126,110,0.15); }

        .nrn-notif-body { min-width: 0; flex: 1; }
        .nrn-notif-time {
            font-size: 0.5rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            color: rgba(107,114,128,0.7);
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }
        .nrn-notif-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--nav-ink);
            line-height: 1.4;
            margin-bottom: 0.2rem;
        }
        .nrn-notif-title strong { color: var(--nav-teal); font-weight: 700; }
        .nrn-notif-sub {
            font-size: 0.65rem;
            color: var(--nav-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.35rem;
        }
        .nrn-score-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.15rem 0.5rem;
            background: rgba(11,30,63,0.05);
            border: 1px solid rgba(11,30,63,0.08);
            border-radius: 2px;
            font-family: var(--font-mono);
            font-size: 0.58rem;
            font-weight: 600;
            color: var(--nav-muted);
            letter-spacing: 0.05em;
        }
        .nrn-score-pass { color: var(--nav-teal); }
        .nrn-score-fail { color: var(--nav-red); }

        .nrn-dd-empty {
            padding: 1.5rem 1rem;
            text-align: center;
        }
        .nrn-dd-empty-icon {
            width: 40px; height: 40px;
            background: rgba(11,30,63,0.03);
            border: 1px solid rgba(11,30,63,0.07);
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #D1D5DB;
            margin: 0 auto 0.6rem;
        }
        .nrn-dd-empty-text {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--nav-ink);
            margin-bottom: 0.25rem;
        }
        .nrn-dd-empty-sub {
            font-size: 0.62rem;
            color: var(--nav-muted);
            line-height: 1.5;
        }

        .nrn-dd-footer {
            display: block;
            padding: 0.85rem;
            text-align: center;
            background: #F8FAFC;
            border-top: 1px solid #F1F5F9;
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--nav-teal);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: background 0.2s ease;
        }
        .nrn-dd-footer:hover { background: #F1F5F9; }
        .nrn-dd-footer .fas { margin-left: 0.4rem; font-size: 0.5rem; }

        /* Lesson notif card (student) */
        .nrn-lesson-card {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.75rem 0.85rem;
            border: 1px solid rgba(15,126,110,0.12);
            border-radius: 2px;
            background: rgba(15,126,110,0.03);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .nrn-lesson-card:hover {
            background: rgba(15,126,110,0.06);
            border-color: rgba(15,126,110,0.22);
            box-shadow: 0 2px 8px rgba(15,126,110,0.08);
        }

        /* ── User menu button ───────────────────────── */
        .nrn-user-btn {
            display: none;
            align-items: center;
            gap: 0.6rem;
            padding: 0.4rem 0.75rem 0.4rem 0.5rem;
            background: transparent;
            border: 1px solid var(--nav-border);
            border-radius: 2px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        @media (min-width: 640px) { .nrn-user-btn { display: flex; } }
        .nr-admin .nrn-user-btn { display: flex; }
        @media (max-width: 639px) {
            .nr-admin .nrn-user-btn { padding: 0.35rem 0.55rem 0.35rem 0.45rem; gap: 0.5rem; }
        }
        .nrn-user-btn:hover {
            background: rgba(11,30,63,0.03);
            border-color: rgba(11,30,63,0.15);
        }
        .nrn-user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 2px;
            background: var(--nav-navy);
            color: var(--nav-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 0.85rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        @media (max-width: 639px) {
            .nrn-user-avatar { width: 28px; height: 28px; font-size: 0.8rem; }
        }
        /* Student avatar uses teal */
        .nrn-user-avatar-student {
            background: rgba(15,126,110,0.1);
            color: var(--nav-teal);
            border: 1px solid rgba(15,126,110,0.2);
        }
        .nrn-user-name {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--nav-ink);
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .nrn-user-name-mobile {
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--nav-ink);
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        @media (min-width: 640px) { .nrn-user-name-mobile { display: none; } }
        /* Tablet / small laptop: compact the bar so all links fit without horizontal scroll */
        @media (min-width: 768px) and (max-width: 1199px) {
            .nrn-bar-inner { padding: 0 1.25rem; gap: 1rem; }
            .nrn-logo-wordmark { display: none; }
            .nrn-link { padding: 0.45rem 0.6rem; }
            .nrn-user-btn .nrn-user-name { display: none; } /* beats Tailwind md:block */
        }
        .nrn-user-chevron {
            width: 12px;
            height: 12px;
            color: #9CA3AF;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .nrn-user-btn[aria-expanded="true"] .nrn-user-chevron { transform: rotate(180deg); }

        /* User dropdown */
        .nrn-user-dd {
            width: 220px;
        }
        .nrn-user-dd-head {
            padding: 0.85rem 1.1rem;
            border-bottom: 1px solid rgba(11,30,63,0.07);
            background: var(--nav-navy);
        }
        .nrn-user-dd-label {
            font-size: 0.5rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            margin-bottom: 0.15rem;
        }
        .nrn-user-dd-name {
            font-family: var(--font-display);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--nav-gold);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .nrn-user-dd-links { padding: 0.4rem 0; }
        .nrn-user-dd-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 1.1rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--nav-ink);
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .nrn-user-dd-link:hover { background: rgba(11,30,63,0.04); }
        .nrn-user-dd-link span { color: #D1D5DB; font-size: 0.8rem; }
        .nrn-user-dd-sep { height: 1px; background: rgba(11,30,63,0.07); margin: 0.25rem 0; }
        .nrn-user-dd-logout-wrap { padding: 0.4rem 0.5rem; }
        .nrn-user-dd-logout {
            width: 100%;
            display: block;
            padding: 0.5rem 0.75rem;
            border-radius: 2px;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--nav-red);
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: background 0.15s ease;
            letter-spacing: 0.03em;
        }
        .nrn-user-dd-logout:hover { background: rgba(192,17,30,0.05); }

        /* ══════════════════════════════════════════════
           BOTTOM MOBILE NAV — Admin (Original Style)
        ══════════════════════════════════════════════ */
        .nrn-bottom-admin { display: none; }
        @media (max-width: 639px) { .nrn-bottom-admin { display: block; } }

        .nrn-bottom-wrap-admin {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 50;
            padding-bottom: env(safe-area-inset-bottom);
        }
        .nrn-bottom-inner {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(16px);
            border-top: 2px solid var(--nav-red);
            display: flex; align-items: center; justify-content: space-around;
            padding: 0.5rem 0.25rem;
            box-shadow: 0 -4px 24px rgba(11,30,63,0.08);
        }
        .nrn-bottom-link {
            display: flex; flex-direction: column; align-items: center; gap: 0.2rem;
            padding: 0.4rem 0.75rem; color: #9CA3AF; text-decoration: none; transition: all 0.2s;
        }
        .nrn-bottom-link.nrn-btm-active { color: var(--nav-navy); background: rgba(11,30,63,0.07); }
        .nrn-bottom-icon { font-size: 1rem; }
        .nrn-bottom-label { font-size: 0.48rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; }

        /* ══════════════════════════════════════════════
           BOTTOM MOBILE NAV — Student Redesign (App-Style)
        ══════════════════════════════════════════════ */
        .nrn-bottom-student { display: none; }
        @media (max-width: 639px) { .nrn-bottom-student { display: block; } }

        .nrn-bottom-wrap-student {
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 50;
            padding-bottom: env(safe-area-inset-bottom);
            background: white;
            box-shadow: 0 -10px 25px rgba(0,0,0,0.05);
            height: 70px;
        }
        .nrn-bottom-inner-student {
            position: relative;
            display: flex; align-items: center; justify-content: space-between;
            height: 100%; padding: 0 10px;
        }

        .nrn-bottom-link-student {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: #94A3B8; transition: all 0.3s;
            flex: 1; height: 100%;
        }
        .nrn-bottom-link-student.nrn-btm-active { color: var(--nav-teal); }

        .nrn-bottom-icon-student { margin-bottom: 4px; transition: transform 0.3s; }
        .nrn-bottom-link-student.nrn-btm-active .nrn-bottom-icon-student { transform: scale(1.1); }

        .nrn-bottom-label-student {
            font-size: 0.65rem; font-weight: 700; transition: all 0.3s;
        }

        /* Center Action Button (Belajar) */
        .nrn-center-wrap {
            position: absolute; left: 50%; top: -30px; transform: translateX(-50%);
            z-index: 60;
        }
        .nrn-center-btn {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--nav-teal), #14A88F);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 10px 20px rgba(15, 126, 110, 0.3), inset 0 0 0 4px rgba(255,255,255,0.1);
            color: white; border: 5px solid white;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .nrn-center-btn:active { transform: scale(0.9); }
        .nrn-center-label {
            position: absolute; bottom: -22px; left: 50%; transform: translateX(-50%);
            font-size: 0.65rem; font-weight: 800; color: var(--nav-teal);
            text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;
        }

        /* Spacing for center button */
        .nrn-spacer { flex: 0.8; }

        /* ══════════════════════════════════════════════
           Relative wrapper for dropdowns
        ══════════════════════════════════════════════ */
        .nrn-dropdown-wrap { position: relative; }

        /* ══════════════════════════════════════════════
           STUDENT MOBILE — app-style header and notif sheet
        ══════════════════════════════════════════════ */
        .nrn-mobile-hello { display: none; }

        @media (max-width: 639px) {
            .nr-student .nrn-bar {
                background: rgba(255,255,255,0.9);
                border-bottom: 1px solid rgba(15,126,110,0.08);
                box-shadow: 0 6px 24px rgba(11,30,63,0.06);
            }
            .nr-student .nrn-bar::after { display: none; }
            .nr-student .nrn-bar-inner {
                height: 68px;
                padding: 0 0.9rem 0 0.85rem;
                padding-top: env(safe-area-inset-top);
                box-sizing: content-box;
            }
            .nr-student .nrn-logo-link { gap: 0.7rem; min-width: 0; flex-shrink: 1; }
            .nr-student .nrn-logo-img {
                width: 44px; height: 44px; padding: 4px; border-radius: 14px;
                box-shadow: 0 4px 14px rgba(15,126,110,0.14), 0 0 0 1px rgba(15,126,110,0.08);
            }
            .nr-student .nrn-logo-wordmark { display: none; }
            .nr-student .nrn-mobile-hello {
                display: flex; flex-direction: column; min-width: 0; line-height: 1.15;
            }
            .nrn-mobile-hello-eyebrow {
                font-size: 0.62rem; font-weight: 600; color: #64748B; letter-spacing: 0.01em;
            }
            .nrn-mobile-hello-name {
                font-family: var(--font-display); font-size: 1.08rem; font-weight: 800;
                color: var(--nav-navy); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
                max-width: 42vw;
            }
            .nr-student .nrn-actions { gap: 0.55rem; }

            /* Round, soft icon buttons */
            .nr-student .nrn-icon-btn {
                width: 42px; height: 42px; border-radius: 14px;
                background: #F1F5F4; border: 1px solid rgba(15,126,110,0.08);
                color: var(--nav-navy);
                -webkit-tap-highlight-color: transparent;
                transition: transform .15s ease, background .2s ease;
            }
            .nr-student .nrn-icon-btn svg { width: 19px; height: 19px; }
            .nr-student .nrn-icon-btn:active { transform: scale(0.92); }
            .nr-student .nrn-icon-btn[aria-expanded="true"] { background: rgba(15,126,110,0.12); color: var(--nav-teal); }
            .nr-student .nrn-icon-btn .nrn-badge-num { top: -5px; right: -5px; }

            /* Notification dropdown becomes a rounded sheet under the header */
            .nr-student #nrNotifMenu {
                position: fixed;
                top: calc(76px + env(safe-area-inset-top));
                left: 12px; right: 12px; width: auto; max-width: none;
                border-radius: 22px;
                border: 1px solid rgba(15,126,110,0.1);
                box-shadow: 0 24px 60px rgba(11,30,63,0.22), 0 4px 16px rgba(11,30,63,0.08);
                max-height: calc(100dvh - 76px - 110px - env(safe-area-inset-top));
                display: flex; flex-direction: column;
                animation: nrn-sheet-in .28s cubic-bezier(.22,1,.36,1) both;
            }
            .nr-student #nrNotifMenu.hidden { display: none !important; }
            .nr-student #nrNotifMenu .nrn-dd-head {
                background: linear-gradient(135deg, #0B1E3F, #12395A) !important;
                padding: 1.1rem 1.25rem !important;
            }
            .nr-student #nrNotifMenu .nrn-dd-body { overflow-y: auto; -webkit-overflow-scrolling: touch; }
            .nr-student #nrNotifMenu .nrn-lesson-card { border-radius: 16px; }
            .nr-student #nrNotifMenu .nrn-dd-footer { flex-shrink: 0; }

        }
        @keyframes nrn-sheet-in {
            from { opacity: 0; transform: translateY(-10px) scale(.98); }
            to   { opacity: 1; transform: none; }
        }

        /* ══════════════════════════════════════════════
           FLASH MESSAGES
        ══════════════════════════════════════════════ */
        .nrn-flash {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            border-left: 3px solid;
            border-radius: 0 2px 2px 0;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .nrn-flash-success { background: #F0FDF4; border-color: #16A34A; color: #15803D; }
        .nrn-flash-error   { background: #FEF2F2; border-color: var(--nav-red); color: #B91C1C; }

        /* ── Modern Background & Container ──────────── */
        body {
            background-color: #f8fafc;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .bg-fixed-overlay {
            position: fixed;
            inset: 0;
            background: 
                linear-gradient(135deg, rgba(240, 253, 244, 0.70) 0%, rgba(248, 250, 252, 0.70) 100%),
                var(--bg-desktop) no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            z-index: -10;
            pointer-events: none;
        }

        .main-container {
            padding: 24px 0;
            position: relative;
            z-index: 1;
        }

        /* Upgrade Card Premium - Subtle/Seamless */
        .card, .nrn-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 20px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02) !important;
            border: 1px solid rgba(255,255,255,0.3) !important;
            transition: all 0.3s ease !important;
        }

        .card:hover, .nrn-card:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 30px rgba(0,0,0,0.04) !important;
        }

        /* Optimasi Mobile */
        @media (max-width: 768px) {
            .bg-fixed-overlay {
                background: 
                    linear-gradient(135deg, rgba(240, 253, 244, 0.90) 0%, rgba(248, 250, 252, 0.90) 100%),
                    var(--bg-mobile) no-repeat center center;
                background-size: cover;
            }

            .main-container {
                padding: 16px 0;
            }

            .card, .nrn-card {
                background: rgba(255, 255, 255, 0.6);
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
            }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Precompiled Tailwind v3 utilities (formerly the in-browser Play CDN); kept last so it wins like the CDN did. --}}
    <link rel="stylesheet" href="{{ asset('css/tailwind-v3.css') }}?v={{ @filemtime(public_path('css/tailwind-v3.css')) }}">
</head>

<body class="text-text-main antialiased {{ Auth::check() && Auth::user()->role !== 'admin' ? 'nr-student' : '' }} {{ Auth::check() && Auth::user()->role === 'admin' ? 'nr-admin' : '' }} @yield('body-class')"
        style="font-family: var(--font-body); --bg-image: url('{{ route('brand.bg-lms') }}'); --bg-desktop: url('{{ route('brand.bg-desktop') }}'); --bg-mobile: url('{{ route('brand.bg-mobile') }}');">

<div class="bg-fixed-overlay"></div>

{{-- ════════════════════════════════════════════════════
     PAGE LOADER
════════════════════════════════════════════════════ --}}
<div id="nrLoader" class="fixed inset-0 bg-white flex items-center justify-center z-[9999] opacity-100 transition-opacity duration-500" style="display:none">
    <div class="flex flex-col items-center gap-4">
        <img src="{{ route('brand.logo') }}" alt="{{ config('app.name') }}" class="w-24 h-24 sm:w-28 sm:h-28 object-cover rounded-xl shadow-lg">
        <div style="font-family:var(--font-body);font-size:0.6rem;font-weight:700;letter-spacing:0.22em;color:var(--nav-navy);text-transform:uppercase">NUTRITION EDUCATION MISSION</div>
        <div class="w-8 h-8 border-2 border-gray-200 rounded-none" style="border-top-color:var(--nav-red);animation:spin 0.8s linear infinite"></div>
    </div>
</div>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
<script>
    try {
        if (!sessionStorage.getItem('nrmlms_loaded')) {
            const loader = document.getElementById('nrLoader');
            if (loader) loader.style.display = 'flex';
        }
    } catch (e) {}
</script>

@auth
@php
    $nextLesson = null;
    $nextCourse = null;
    $studentNotifications = collect();
    $adminNotifications = collect();
    $unreadCount = 0;

    if (Auth::check()) {
        if (Auth::user()->role === 'student') {
            $user_id = Auth::id();

            // Heavy post-test reminder check: once per session, not every page load
            if (! session('posttest_notif_checked')) {
                $courses = \App\Models\Course::query()
                    ->with(['lessons:id,course_id,order_number'])
                    ->select(['id', 'title'])
                    ->get();

                $completedLessonIds = \App\Models\UserProgress::where('user_id', $user_id)
                    ->where('is_completed', true)
                    ->pluck('lesson_id')
                    ->all();

                $postResults = \App\Models\Result::where('user_id', $user_id)
                    ->where('type', 'post')
                    ->get(['id', 'course_id', 'score', 'mc_score', 'likert_score'])
                    ->keyBy('course_id');

                foreach ($courses as $c) {
                    $lessonIds = $c->lessons->pluck('id')->all();
                    $totalL = count($lessonIds);
                    if ($totalL === 0) {
                        continue;
                    }

                    $doneL = count(array_intersect($completedLessonIds, $lessonIds));
                    $testDone = $postResults->get($c->id);

                    if ($doneL === $totalL && ! $testDone) {
                        $targetUrl = route('tests.index', $c->id);
                        $existsNotif = \App\Models\Notification::where('user_id', $user_id)
                            ->where('action_url', $targetUrl)
                            ->exists();

                        if (! $existsNotif) {
                            \App\Models\Notification::create([
                                'user_id' => $user_id,
                                'title' => 'Materi Tuntas: '.$c->title,
                                'message' => 'Selamat! Kamu telah menyelesaikan semua materi di '.$c->title.'. Ayo ambil Post Test sekarang untuk mendapatkan nilai!',
                                'type' => 'result',
                                'action_url' => $targetUrl,
                                'is_read' => false,
                            ]);
                        }
                    } elseif ($testDone) {
                        $resultUrl = route('results.show', $testDone->id);
                        $existsResultNotif = \App\Models\Notification::where('user_id', $user_id)
                            ->where('action_url', $resultUrl)
                            ->exists();

                        if (! $existsResultNotif) {
                            \App\Models\Notification::create([
                                'user_id' => $user_id,
                                'title' => 'Post Test Selesai: '.$c->title,
                                'message' => 'Selamat! Kamu telah menyelesaikan Post Test untuk '.$c->title.' dengan nilai '.\App\Services\TestScoringService::summary($testDone->mc_score, $testDone->likert_score, (int) $testDone->score).'. Klik di sini untuk melihat detail hasil belajarmu.',
                                'type' => 'result',
                                'action_url' => $resultUrl,
                                'is_read' => false,
                            ]);
                        }
                    }
                }

                session(['posttest_notif_checked' => true]);
            }

            $studentNotifications = \App\Models\Notification::where('user_id', $user_id)
                ->latest()
                ->take(5)
                ->get();

            $unreadCount = \App\Models\Notification::where('user_id', $user_id)
                ->where('is_read', false)
                ->count();

            $latestProgress = \App\Models\UserProgress::where('user_id', $user_id)
                ->where('is_completed', true)
                ->with('lesson.course.lessons')
                ->latest('updated_at')
                ->first();

            if ($latestProgress && $latestProgress->lesson && $latestProgress->lesson->course) {
                $nextCourse = $latestProgress->lesson->course;
                $courseLessonIds = $nextCourse->lessons->pluck('id');
                $completedLessonIds = \App\Models\UserProgress::where('user_id', $user_id)
                    ->where('is_completed', true)
                    ->whereIn('lesson_id', $courseLessonIds)
                    ->pluck('lesson_id')
                    ->all();

                $currentOrder = (int) $latestProgress->lesson->order_number;
                $nextLesson = $nextCourse->lessons->first(function ($lesson) use ($completedLessonIds, $currentOrder) {
                    return (int) $lesson->order_number > $currentOrder && ! in_array($lesson->id, $completedLessonIds, true);
                });

                if (! $nextLesson) {
                    $nextLesson = $nextCourse->lessons->first(function ($lesson) use ($completedLessonIds) {
                        return ! in_array($lesson->id, $completedLessonIds, true);
                    });
                }
            }
        } elseif (Auth::user()->role === 'admin') {
            $adminNotifications = \App\Models\Result::with(['user', 'course'])
                ->latest()
                ->take(5)
                ->get();

            $unreadCount = \App\Models\Result::whereDate('created_at', \Carbon\Carbon::today())->count();
        }
    }
@endphp

{{-- ════════════════════════════════════════════════════
     MAIN NAVBAR
════════════════════════════════════════════════════ --}}
<nav class="nrn-bar">
    <div class="nrn-bar-inner">

        {{-- Logo --}}
        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="nrn-logo-link">
            <img src="{{ route('brand.logo') }}" alt="{{ config('app.name') }}" class="nrn-logo-img">
            <div class="nrn-logo-wordmark">
                <span class="nrn-logo-word1">Nutrition Education</span>
                <span class="nrn-logo-word2">Mission</span>
            </div>
            @if(Auth::user()->role !== 'admin')
            <div class="nrn-mobile-hello">
                <span class="nrn-mobile-hello-eyebrow">Halo, selamat belajar</span>
                <span class="nrn-mobile-hello-name">{{ \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first() }}</span>
            </div>
            @endif
        </a>

        <div class="nrn-bar-rule hidden md:block"></div>

        {{-- Desktop nav links --}}
        <div class="nrn-links">
            @if(Auth::user()->role !== 'admin')
                <a href="{{ route('dashboard') }}"
                   class="nrn-link {{ request()->routeIs('dashboard') ? 'nrn-active-student' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('courses.index') }}"
                   class="nrn-link {{ request()->routeIs('courses.*') ? 'nrn-active-student' : '' }}">
                    Pembelajaran
                </a>
                <a href="{{ route('results.index') }}"
                   class="nrn-link {{ request()->routeIs('results.*') ? 'nrn-active-student' : '' }}">
                    Nilai
                </a>
                <a href="{{ route('nutrition.index') }}"
                   class="nrn-link {{ request()->routeIs('nutrition.*') ? 'nrn-active-student' : '' }}">
                    Status Gizi
                </a>
                <a href="{{ route('notifications.index') }}"
                   class="nrn-link {{ request()->routeIs('notifications.*') ? 'nrn-active-student' : '' }}"
                   style="position:relative;">
                    Notif
                    @if(isset($unreadCount) && $unreadCount > 0)
                        <span class="nrn-badge-num" style="position:static; margin-left:0.4rem; transform:none;">{{ $unreadCount }}</span>
                    @endif
                </a>
            @else
                <a href="{{ route('admin.dashboard') }}"
                   class="nrn-link {{ request()->routeIs('admin.dashboard') ? 'nrn-active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.schools.index') }}"
                   class="nrn-link {{ request()->routeIs('admin.schools.*') ? 'nrn-active' : '' }}">
                    Sekolah
                </a>
                <a href="{{ route('admin.students.index') }}"
                   class="nrn-link {{ request()->routeIs('admin.students.*') ? 'nrn-active' : '' }}">
                    Siswa
                </a>
                <a href="{{ route('admin.courses.index') }}"
                   class="nrn-link {{ request()->routeIs('admin.courses.*') ? 'nrn-active' : '' }}">
                    Kursus
                </a>
                <a href="{{ route('admin.results.index') }}"
                   class="nrn-link {{ request()->routeIs('admin.results.*') ? 'nrn-active' : '' }}">
                    Nilai
                </a>
            @endif
        </div>

        {{-- Right actions --}}
        <div class="nrn-actions">

            {{-- ADMIN notification bell --}}
            @if(Auth::user()->role === 'admin')
            <div class="nrn-dropdown-wrap">
                <button id="nrAdminNotifBtn" type="button"
                        class="nrn-icon-btn"
                        aria-expanded="false"
                        aria-controls="nrAdminNotifMenu"
                        aria-label="Notifikasi Admin">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 7h18s-3 0-3-7"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if(isset($unreadCount) && $unreadCount > 0)
                        <span class="nrn-badge-num">{{ $unreadCount }}</span>
                    @endif
                </button>

                <div id="nrAdminNotifMenu" class="nrn-dropdown hidden">
                    <div class="nrn-dd-head">
                        <div class="nrn-dd-head-label">Notifikasi Admin</div>
                        <div class="nrn-dd-head-title">Aktivitas Siswa</div>
                    </div>
                    <div class="nrn-dd-body">
                        @forelse($adminNotifications as $notif)
                        <div class="nrn-notif-item">
                            <div class="nrn-notif-inner">
                                <div class="nrn-notif-icon nrn-notif-icon-orange">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div class="nrn-notif-body">
                                    <div class="nrn-notif-time">{{ $notif->created_at->locale('id')->diffForHumans() }}</div>
                                    <div class="nrn-notif-title">
                                        <strong>{{ $notif->user->name }}</strong> menyelesaikan post-test
                                    </div>
                                    <div class="nrn-notif-sub">{{ $notif->course->title }}</div>
                                    <span class="nrn-score-chip">
                                        @php($notifKnow = $notif->knowledgeScore())
                                        @php($notifAtt = $notif->attitudeScore())
                                        @if($notifKnow !== null)
                                            PENGETAHUAN: <span class="{{ $notifKnow >= 70 ? 'nrn-score-pass' : 'nrn-score-fail' }}">{{ $notifKnow }}</span>
                                        @endif
                                        @if($notifAtt !== null)
                                            {{ $notifKnow !== null ? '·' : '' }} SIKAP: <span>{{ $notifAtt }}</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="nrn-dd-empty">
                            <div class="nrn-dd-empty-icon"><i class="fas fa-bell-slash"></i></div>
                            <div class="nrn-dd-empty-text">Belum ada aktivitas.</div>
                            <div class="nrn-dd-empty-sub">Notifikasi muncul saat siswa menyelesaikan test.</div>
                        </div>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.results.index') }}" class="nrn-dd-footer">
                        Lihat Semua Hasil <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @endif

            {{-- STUDENT notification bell --}}
            @if(Auth::user()->role !== 'admin')
            <div class="nrn-dropdown-wrap">
                <button id="nrNotifBtn" type="button"
                        class="nrn-icon-btn"
                        aria-expanded="false"
                        aria-controls="nrNotifMenu"
                        aria-label="Notifikasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 7h18s-3 0-3-7"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if(isset($unreadCount) && $unreadCount > 0)
                        <span class="nrn-badge-num">{{ $unreadCount }}</span>
                    @endif
                </button>

                <div id="nrNotifMenu" class="nrn-dropdown hidden">
                    <div class="nrn-dd-head" style="background: var(--nav-navy); padding: 1.25rem 1.5rem;">
                        <div class="nrn-dd-head-label" style="color: rgba(255,255,255,0.5); font-weight: 800; font-size: 0.55rem; letter-spacing: 0.15em; text-transform: uppercase;">Notifikasi</div>
                        <div class="nrn-dd-head-title" style="color: var(--nav-gold); font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; margin-top: 0.25rem;">Aktivitas Pembelajaran</div>
                    </div>
                    <div class="nrn-dd-body" style="padding: 0.75rem;">
                        {{-- Priority Recommendation --}}
                        @if($nextLesson && $nextCourse)
                        <a href="{{ route('lessons.show', $nextLesson->id) }}" class="nrn-lesson-card">
                            <div class="nrn-notif-icon-box nrn-notif-icon-box-recommend">
                                <i data-lucide="list" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div class="nrn-notif-content-wrap">
                                <div class="nrn-notif-eyebrow">Lanjutkan materi berikutnya</div>
                                <div class="nrn-notif-main-title">Bab {{ $nextLesson->order_number }}: {{ $nextLesson->title }}</div>
                                <div class="nrn-notif-desc-text">{{ $nextCourse->title }}</div>
                            </div>
                        </a>
                        @endif

                        {{-- Real Notifications --}}
                        @forelse($studentNotifications as $notif)
                        <a href="{{ $notif->action_url ? route('notifications.read', $notif->id) : route('notifications.show', $notif->id) }}" class="nrn-lesson-card">
                            <div class="nrn-notif-icon-box {{ $notif->is_read ? 'nrn-notif-icon-box-read' : 'nrn-notif-icon-box-unread' }}">
                                @if($notif->type == 'course') <i data-lucide="book-open" style="width: 18px; height: 18px;"></i>
                                @elseif($notif->type == 'result') <i data-lucide="award" style="width: 18px; height: 18px;"></i>
                                @else <i data-lucide="bell" style="width: 18px; height: 18px;"></i> @endif
                            </div>
                            <div class="nrn-notif-content-wrap">
                                <div class="nrn-notif-eyebrow">{{ $notif->created_at->locale('id')->diffForHumans() }}</div>
                                <div class="nrn-notif-main-title-sm">{{ $notif->title }}</div>
                                <div class="nrn-notif-desc-text-sm">{{ Str::limit($notif->message, 45) }}</div>
                            </div>
                            @if(!$notif->is_read)
                                <div class="nrn-notif-unread-indicator"></div>
                            @endif
                        </a>
                        @empty
                            @if(!$nextLesson)
                            <div class="nrn-dd-empty" style="padding: 3rem 1.5rem; text-align: center;">
                                <div class="nrn-dd-empty-icon" style="font-size: 1.5rem; color: #CBD5E1; margin-bottom: 0.75rem;"><i class="fas fa-bell-slash"></i></div>
                                <div class="nrn-dd-empty-text" style="font-size: 0.8rem; font-weight: 700; color: var(--nav-navy);">Belum ada notifikasi.</div>
                                <div class="nrn-dd-empty-sub" style="font-size: 0.65rem; color: #94A3B8; margin-top: 0.25rem;">Kabar terbaru seputar belajarmu akan muncul di sini.</div>
                            </div>
                            @endif
                        @endforelse
                    </div>
                    @if($studentNotifications->isNotEmpty())
                    <a href="{{ route('notifications.index') }}" class="nrn-dd-footer">
                        Lihat Semua Notifikasi <i class="fas fa-arrow-right" style="font-size: 0.6rem; margin-left: 0.25rem;"></i>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- User menu --}}
            <div class="nrn-dropdown-wrap">
                <button id="nrUserMenuBtn" type="button"
                        class="nrn-user-btn"
                        aria-expanded="false"
                        aria-controls="nrUserMenu">
                    <div class="nrn-user-avatar {{ Auth::user()->role !== 'admin' ? 'nrn-user-avatar-student' : '' }}">
                        {{ mb_substr(Auth::user()->name, 0, 1) }}
                    </div>
                    @if(Auth::user()->role === 'admin')
                        <span class="nrn-user-name-mobile">Admin LMS</span>
                    @endif
                    <span class="nrn-user-name hidden md:block">{{ Auth::user()->name }}</span>
                    <svg class="nrn-user-chevron" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.24 4.5a.75.75 0 0 1-1.08 0l-4.24-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/>
                    </svg>
                </button>

                <div id="nrUserMenu" class="nrn-dropdown nrn-user-dd hidden">
                    <div class="nrn-user-dd-head">
                        <div class="nrn-user-dd-label">Akun Aktif</div>
                        <div class="nrn-user-dd-name">{{ Auth::user()->name }}</div>
                    </div>
                    <div class="nrn-user-dd-links">
                        @if(Auth::user()->role !== 'admin')
                        <a href="{{ route('dashboard') }}" class="nrn-user-dd-link">
                            Dashboard <span>&rarr;</span>
                        </a>
                        <a href="{{ route('profile') }}" class="nrn-user-dd-link">
                            Profil <span>&rarr;</span>
                        </a>
                        <a href="{{ route('results.index') }}" class="nrn-user-dd-link">
                            Nilai <span>&rarr;</span>
                        </a>
                        <a href="{{ route('nutrition.index') }}" class="nrn-user-dd-link">
                            Status Gizi <span>&rarr;</span>
                        </a>
                        @else
                        <a href="{{ route('admin.dashboard') }}" class="nrn-user-dd-link">
                            Admin Panel <span>&rarr;</span>
                        </a>
                        @endif
                    </div>
                    <div class="nrn-user-dd-sep"></div>
                    <div class="nrn-user-dd-logout-wrap">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nrn-user-dd-logout">
                                <i class="fas fa-sign-out-alt" style="margin-right:0.4rem;font-size:0.7rem"></i>Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>{{-- /nrn-actions --}}
    </div>
</nav>

@endauth

{{-- ════════════════════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════════════════ --}}
@hasSection('no-container')
    @yield('content')
@else
    @yield('hero')
    <main class="nr-main {{ View::hasSection('hero') ? 'pb-6 sm:pb-10' : 'py-6 sm:py-10' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="main-container">
                @if(session('success'))
                <div class="nrn-flash nrn-flash-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="nrn-flash nrn-flash-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>
@endif

{{-- ════════════════════════════════════════════════════
     MOBILE BOTTOM NAV — Student
════════════════════════════════════════════════════ --}}
@auth
@if(Auth::user()->role === 'student')
<div class="nrn-bottom-student">
    <div class="nrn-bottom-wrap-student">
        <div class="nrn-bottom-inner-student">
            
            <a href="{{ route('dashboard') }}"
               class="nrn-bottom-link-student {{ request()->routeIs('dashboard') ? 'nrn-btm-active' : '' }}">
                <i data-lucide="home" class="nrn-bottom-icon-student" style="width:24px;height:24px"></i>
                <span class="nrn-bottom-label-student">Home</span>
            </a>

            <a href="{{ route('results.index') }}"
               class="nrn-bottom-link-student {{ request()->routeIs('results.*') ? 'nrn-btm-active' : '' }}">
                <i data-lucide="line-chart" class="nrn-bottom-icon-student" style="width:24px;height:24px"></i>
                <span class="nrn-bottom-label-student">Nilai</span>
            </a>

            {{-- Center Button --}}
            <div class="nrn-spacer"></div>
            <div class="nrn-center-wrap">
                <a href="{{ route('courses.index') }}" class="nrn-center-btn">
                    <i data-lucide="book-open" style="width:28px;height:28px"></i>
                </a>
                <span class="nrn-center-label">Belajar</span>
            </div>

            <a href="{{ route('notifications.index') }}"
               class="nrn-bottom-link-student {{ request()->routeIs('notifications.*') ? 'nrn-btm-active' : '' }}">
                <div class="relative">
                    <i data-lucide="bell" class="nrn-bottom-icon-student" style="width:24px;height:24px"></i>
                    @if(isset($unreadCount) && $unreadCount > 0)
                        <span class="nrn-badge-num" style="top: -8px; right: -8px; min-width: 14px; height: 14px; font-size: 0.55rem;">{{ $unreadCount }}</span>
                    @endif
                </div>
                <span class="nrn-bottom-label-student">Notif</span>
            </a>

            <a href="{{ route('profile') }}"
               class="nrn-bottom-link-student {{ request()->routeIs('profile') ? 'nrn-btm-active' : '' }}">
                <i data-lucide="user" class="nrn-bottom-icon-student" style="width:24px;height:24px"></i>
                <span class="nrn-bottom-label-student">Profil</span>
            </a>

        </div>
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════
     MOBILE BOTTOM NAV — Admin
════════════════════════════════════════════════════ --}}
@if(Auth::user()->role === 'admin')
<div class="nrn-bottom-admin">
    <div class="nrn-bottom-wrap-admin">
        <div class="nrn-bottom-inner">
            <a href="{{ route('admin.dashboard') }}"
               class="nrn-bottom-link {{ request()->routeIs('admin.dashboard') ? 'nrn-btm-active' : '' }}">
                <i class="fas fa-home nrn-bottom-icon"></i>
                <span class="nrn-bottom-label">Home</span>
            </a>
            <a href="{{ route('admin.schools.index') }}"
               class="nrn-bottom-link {{ request()->routeIs('admin.schools.*') ? 'nrn-btm-active' : '' }}">
                <i class="fas fa-school nrn-bottom-icon"></i>
                <span class="nrn-bottom-label">Sekolah</span>
            </a>
            <a href="{{ route('admin.students.index') }}"
               class="nrn-bottom-link {{ request()->routeIs('admin.students.*') ? 'nrn-btm-active' : '' }}">
                <i class="fas fa-user-graduate nrn-bottom-icon"></i>
                <span class="nrn-bottom-label">Siswa</span>
            </a>
            <a href="{{ route('admin.courses.index') }}"
               class="nrn-bottom-link {{ request()->routeIs('admin.courses.*') ? 'nrn-btm-active' : '' }}">
                <i class="fas fa-book-open nrn-bottom-icon"></i>
                <span class="nrn-bottom-label">Kursus</span>
            </a>
            <a href="{{ route('admin.results.index') }}"
               class="nrn-bottom-link {{ request()->routeIs('admin.results.*') ? 'nrn-btm-active' : '' }}">
                <div class="relative inline-block">
                    <i class="fas fa-poll nrn-bottom-icon"></i>
                    @if(isset($unreadCount) && $unreadCount > 0)
                        <span class="nrn-badge-num" style="top: -8px; right: -8px; min-width: 14px; height: 14px; font-size: 0.55rem;">{{ $unreadCount }}</span>
                    @endif
                </div>
                <span class="nrn-bottom-label">Nilai</span>
            </a>
        </div>
    </div>
</div>
@endif
@endauth

{{-- ════════════════════════════════════════════════════
     SCRIPTS — Turbo + NProgress + UI Logic
════════════════════════════════════════════════════ --}}
<script>
// Turbo re-executes body scripts on every visit: bind global listeners once only.
// (Block scope also keeps `const nrnSetupUI` from being redeclared.)
if (!window.__nrnLayoutBooted) {
window.__nrnLayoutBooted = true;

// NProgress configuration
if (typeof NProgress !== 'undefined') {
    NProgress.configure({ 
        showSpinner: false,
        trickleSpeed: 200,
        minimum: 0.1
    });

    document.addEventListener('turbo:click', () => NProgress.start());
    document.addEventListener('turbo:visit', () => NProgress.start());
    document.addEventListener('turbo:submit-start', () => NProgress.start());
    document.addEventListener('turbo:load', () => NProgress.done());
    document.addEventListener('turbo:render', () => NProgress.done());
}

const nrnSetupUI = () => {
    const loader = document.getElementById('nrLoader');
    if (loader) {
        loader.classList.add('opacity-0');
        window.setTimeout(() => { loader.style.display = 'none'; }, 500);
    }

    const userBtn        = document.getElementById('nrUserMenuBtn');
    const userMenu       = document.getElementById('nrUserMenu');
    const notifBtn       = document.getElementById('nrNotifBtn');
    const notifMenu      = document.getElementById('nrNotifMenu');
    const adminNotifBtn  = document.getElementById('nrAdminNotifBtn');
    const adminNotifMenu = document.getElementById('nrAdminNotifMenu');

    const closeUserMenu = () => {
        if (!userMenu || !userBtn) return;
        userMenu.classList.add('hidden');
        userBtn.setAttribute('aria-expanded', 'false');
    };
    const closeNotifMenu = () => {
        if (!notifMenu || !notifBtn) return;
        notifMenu.classList.add('hidden');
        notifBtn.setAttribute('aria-expanded', 'false');
    };
    const closeAdminNotifMenu = () => {
        if (!adminNotifMenu || !adminNotifBtn) return;
        adminNotifMenu.classList.add('hidden');
        adminNotifBtn.setAttribute('aria-expanded', 'false');
    };

    if (userBtn && userMenu) {
        userBtn.onclick = (e) => {
            e.stopPropagation();
            const hidden = userMenu.classList.contains('hidden');
            closeNotifMenu();
            closeAdminNotifMenu();
            userMenu.classList.toggle('hidden', !hidden);
            userBtn.setAttribute('aria-expanded', hidden ? 'true' : 'false');
        };
    }
    if (notifBtn && notifMenu) {
        notifBtn.onclick = (e) => {
            e.stopPropagation();
            const hidden = notifMenu.classList.contains('hidden');
            closeUserMenu();
            closeAdminNotifMenu();
            notifMenu.classList.toggle('hidden', !hidden);
            notifBtn.setAttribute('aria-expanded', hidden ? 'true' : 'false');
        };
    }
    if (adminNotifBtn && adminNotifMenu) {
        adminNotifBtn.onclick = (e) => {
            e.stopPropagation();
            const hidden = adminNotifMenu.classList.contains('hidden');
            closeUserMenu();
            closeNotifMenu();
            adminNotifMenu.classList.toggle('hidden', !hidden);
            adminNotifBtn.setAttribute('aria-expanded', hidden ? 'true' : 'false');
        };
    }

    if (!window.__nrnDocHandlersBound) {
        window.__nrnDocHandlersBound = true;
        document.addEventListener('click', () => {
            const uBtn = document.getElementById('nrUserMenuBtn');
            const uMenu = document.getElementById('nrUserMenu');
            const nBtn = document.getElementById('nrNotifBtn');
            const nMenu = document.getElementById('nrNotifMenu');
            const aBtn = document.getElementById('nrAdminNotifBtn');
            const aMenu = document.getElementById('nrAdminNotifMenu');

            if (uBtn && uMenu) { uMenu.classList.add('hidden'); uBtn.setAttribute('aria-expanded', 'false'); }
            if (nBtn && nMenu) { nMenu.classList.add('hidden'); nBtn.setAttribute('aria-expanded', 'false'); }
            if (aBtn && aMenu) { aMenu.classList.add('hidden'); aBtn.setAttribute('aria-expanded', 'false'); }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            const uBtn = document.getElementById('nrUserMenuBtn');
            const uMenu = document.getElementById('nrUserMenu');
            const nBtn = document.getElementById('nrNotifBtn');
            const nMenu = document.getElementById('nrNotifMenu');
            const aBtn = document.getElementById('nrAdminNotifBtn');
            const aMenu = document.getElementById('nrAdminNotifMenu');

            if (uBtn && uMenu) { uMenu.classList.add('hidden'); uBtn.setAttribute('aria-expanded', 'false'); }
            if (nBtn && nMenu) { nMenu.classList.add('hidden'); nBtn.setAttribute('aria-expanded', 'false'); }
            if (aBtn && aMenu) { aMenu.classList.add('hidden'); aBtn.setAttribute('aria-expanded', 'false'); }
        });
    }

    document.querySelectorAll('[data-progress]').forEach(el => {
        const raw = el.getAttribute('data-progress');
        const value = Number.parseFloat(raw ?? '');
        if (!Number.isFinite(value)) return;
        el.style.width = `${Math.max(0, Math.min(100, value))}%`;
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
};

document.addEventListener('turbo:load', nrnSetupUI);
document.addEventListener('DOMContentLoaded', nrnSetupUI);
}
</script>

@yield('scripts')

</body>
</html>
