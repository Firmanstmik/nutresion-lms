@extends('layouts.app')

@section('content')

<style>
:root {
    --s-navy:     #0B1E3F;
    --s-navy-md:  #122247;
    --s-red:      #C0111E;
    --s-gold:     #C9A84C;
    --s-gold-lt:  #E2C471;
    --s-teal:     #0F7E6E;
    --s-teal-lt:  #14A88F;
    --s-blue:     #1E40AF;
    --s-ink:      #111827;
    --s-muted:    #6B7280;
    --s-border:   #E5E7EB;
    --s-surface:  #F9FAFB;
    --s-white:    #FFFFFF;
    --font-body:    'DM Sans', 'Plus Jakarta Sans', sans-serif;
    --font-display: 'Playfair Display', Georgia, serif;
    --font-mono:    'JetBrains Mono', monospace;
}

.sp-root {
    padding-bottom: 5rem;
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

/* ══════════════════════════════════════════════
   HEADER BAND
══════════════════════════════════════════════ */
.sp-header {
    position: relative;
    background: var(--s-navy);
    border-radius: 2px;
    overflow: hidden;
    padding: 2.25rem 2.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    flex-wrap: wrap;
}
.sp-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(201,168,76,0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201,168,76,0.06) 1px, transparent 1px);
    background-size: 48px 48px;
    pointer-events: none;
}
.sp-header::after {
    content: '';
    position: absolute;
    top: 0; left: 0; bottom: 0;
    width: 4px;
    background: linear-gradient(to bottom, var(--s-teal), rgba(15,126,110,0.3));
}
.sp-header-stripe {
    position: absolute;
    top: -20px; right: 100px;
    width: 200px; height: 200%;
    background: rgba(255,255,255,0.015);
    transform: skewX(-20deg);
    pointer-events: none;
}

.sp-header-left {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.sp-header-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-family: var(--font-mono);
    font-size: 0.55rem;
    font-weight: 600;
    letter-spacing: 0.22em;
    color: var(--s-gold);
    text-transform: uppercase;
}
.sp-header-eyebrow-dot {
    width: 4px; height: 4px;
    background: var(--s-gold);
    border-radius: 50%;
}
.sp-header-title {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 3vw, 2.5rem);
    font-weight: 900;
    color: var(--s-white);
    line-height: 1.1;
}
.sp-header-title em {
    font-style: normal;
    color: var(--s-gold);
}
.sp-header-sub {
    font-size: 0.75rem;
    font-weight: 400;
    color: rgba(255,255,255,0.45);
    letter-spacing: 0.01em;
    max-width: 420px;
    margin-top: 0.1rem;
}

/* ══════════════════════════════════════════════
   CHART SECTION
══════════════════════════════════════════════ */
.sp-chart-card {
    background: var(--s-white);
    border: 1px solid var(--s-border);
    border-radius: 2px;
    padding: 1.5rem;
    box-shadow: 0 4px 24px rgba(11,30,63,0.05);
}
.sp-chart-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--s-surface);
    gap: 1rem;
    flex-wrap: wrap;
}
.sp-chart-title {
    font-family: var(--font-display);
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--s-navy);
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.sp-chart-title i { color: var(--s-teal); }

.sp-chart-card #resultsChart { min-height: 340px; }
.sp-chart-body { position: relative; }
.sp-chart-empty {
    position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 0.5rem; color: var(--s-muted); font-size: 0.75rem; font-weight: 700; background: rgba(255,255,255,0.85);
}
.sp-chart-empty i { font-size: 1.6rem; opacity: 0.45; }
.sp-chart-note { margin: 0.5rem 0 0; font-size: 0.68rem; color: var(--s-muted); font-weight: 600; }
@media (max-width: 639px) {
    .sp-chart-card #resultsChart { min-height: 240px; }
    .sp-export-select { min-width: 100%; }
    .sp-export { width: 100%; }
    .sp-export-dd { width: 100%; }
    .sp-export-trigger { width: 100%; justify-content: space-between; }
    .sp-export-menu { width: 100%; left: 0; right: 0; }
}

.sp-live {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.65rem;
    border-radius: 100px;
    border: 1px solid rgba(15,126,110,0.18);
    background: rgba(15,126,110,0.06);
    font-size: 0.55rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--s-teal);
}
.sp-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--s-teal);
    box-shadow: 0 0 0 0 rgba(15,126,110,0.45);
    animation: sp-pulse 1.2s infinite;
}
@keyframes sp-pulse {
    0% { box-shadow: 0 0 0 0 rgba(15,126,110,0.45); }
    70% { box-shadow: 0 0 0 10px rgba(15,126,110,0); }
    100% { box-shadow: 0 0 0 0 rgba(15,126,110,0); }
}
.sp-updated {
    font-family: var(--font-mono);
    font-size: 0.6rem;
    font-weight: 600;
    color: rgba(107,114,128,0.75);
    letter-spacing: 0.06em;
}

.sp-export {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.sp-export-select {
    padding: 0.65rem 0.85rem;
    border: 1px solid var(--s-border);
    border-radius: 2px;
    background: var(--s-white);
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--s-ink);
    min-width: 220px;
}
.sp-export-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.65rem 0.95rem;
    border-radius: 2px;
    border: 1px solid var(--s-border);
    background: var(--s-white);
    color: var(--s-ink);
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.2s ease;
}
.sp-export-btn:hover {
    border-color: rgba(15,126,110,0.25);
    background: rgba(15,126,110,0.05);
    color: var(--s-teal);
}
.sp-export-btn-pre:hover {
    border-color: rgba(217,119,6,0.25);
    background: rgba(217,119,6,0.06);
    color: #B45309;
}
.sp-export-btn i { font-size: 0.75rem; }

.sp-export-dd { position: relative; }
.sp-export-trigger {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.65rem 0.95rem;
    border-radius: 2px;
    border: 1px solid var(--s-border);
    background: var(--s-white);
    color: var(--s-ink);
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.sp-export-trigger:hover {
    border-color: rgba(15,126,110,0.25);
    background: rgba(15,126,110,0.05);
    color: var(--s-teal);
}
.sp-export-trigger-pre:hover {
    border-color: rgba(217,119,6,0.25);
    background: rgba(217,119,6,0.06);
    color: #B45309;
}
.sp-export-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 220px;
    background: var(--s-white);
    border: 1px solid var(--s-border);
    border-radius: 2px;
    box-shadow: 0 14px 40px rgba(11,30,63,0.16);
    padding: 0.5rem;
    display: none;
    z-index: 50;
}
.sp-export-menu.open { display: block; }
.sp-export-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.75rem 0.85rem;
    border-radius: 2px;
    text-decoration: none;
    color: var(--s-ink);
    font-size: 0.75rem;
    font-weight: 700;
}
.sp-export-item:hover { background: var(--s-surface); color: var(--s-navy); }
.sp-export-item small {
    font-family: var(--font-mono);
    font-size: 0.6rem;
    font-weight: 600;
    color: rgba(107,114,128,0.7);
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

/* ══════════════════════════════════════════════
   STATS STRIP
══════════════════════════════════════════════ */
.sp-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: var(--s-border);
    border: 1px solid var(--s-border);
    border-radius: 2px;
    overflow: hidden;
}
@media (max-width: 639px) { .sp-stats { grid-template-columns: repeat(2, 1fr); } }

.sp-stat-item {
    background: var(--s-white);
    padding: 1.1rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
    position: relative;
}
.sp-stat-label {
    font-size: 0.52rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    color: var(--s-muted);
    text-transform: uppercase;
}
.sp-stat-value {
    font-family: var(--font-mono);
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--s-navy);
    line-height: 1;
}
.sp-stat-unit {
    font-size: 0.52rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    color: rgba(107,114,128,0.5);
    text-transform: uppercase;
}

/* ══════════════════════════════════════════════
   TABLE STYLING
══════════════════════════════════════════════ */
.sp-table-wrap {
    background: var(--s-white);
    border: 1px solid var(--s-border);
    border-radius: 2px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(11,30,63,0.05);
}
.sp-table-toolbar {
    padding: 1.1rem 1.75rem;
    border-bottom: 1px solid var(--s-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--s-surface);
    flex-wrap: wrap;
    gap: 1rem;
}
.sp-table-toolbar-left {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.sp-table-icon {
    width: 32px; height: 32px;
    background: var(--s-navy);
    border-radius: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    color: var(--s-gold);
}
.sp-table-title-text {
    font-family: var(--font-display);
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--s-navy);
}

.sp-table { width: 100%; border-collapse: collapse; }
.sp-thead { background: var(--s-navy); }
.sp-th {
    padding: 0.85rem 1.5rem;
    font-size: 0.52rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    color: rgba(255,255,255,0.45);
    text-transform: uppercase;
    text-align: left;
}
.sp-td { padding: 1rem 1.5rem; vertical-align: middle; border-bottom: 1px solid var(--s-border); }
tr:last-child .sp-td { border-bottom: none; }

.sp-monogram {
    width: 36px; height: 36px;
    background: var(--s-navy);
    color: var(--s-gold);
    border-radius: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--font-display);
    font-size: 0.95rem;
    font-weight: 700;
    flex-shrink: 0;
}

.sp-score-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 0.85rem;
    border-radius: 2px;
    font-family: var(--font-mono);
    font-size: 0.85rem;
    font-weight: 700;
}
.sp-score-pass { background: rgba(15,126,110,0.08); color: var(--s-teal); border: 1px solid rgba(15,126,110,0.15); }
.sp-score-fail { background: rgba(192,17,30,0.08); color: var(--s-red); border: 1px solid rgba(192,17,30,0.15); }

.sp-status-chip {
    font-size: 0.55rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 0.25rem 0.65rem;
    border-radius: 100px;
}
.sp-status-pass { background: var(--s-teal); color: white; }
.sp-status-fail { background: var(--s-red); color: white; }

.sp-type-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.25rem 0.65rem;
    border-radius: 100px;
    font-size: 0.55rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
.sp-type-pre {
    background: rgba(217, 119, 6, 0.1);
    border: 1px solid rgba(217, 119, 6, 0.2);
    color: #B45309;
}
.sp-type-post {
    background: rgba(15, 126, 110, 0.1);
    border: 1px solid rgba(15, 126, 110, 0.2);
    color: var(--s-teal);
}
.sp-action-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border: 1px solid var(--s-border);
    border-radius: 2px;
    background: var(--s-white);
    color: var(--s-muted);
    text-decoration: none;
    transition: all 0.2s ease;
}
.sp-action-link:hover {
    border-color: rgba(15, 126, 110, 0.25);
    background: rgba(15, 126, 110, 0.05);
    color: var(--s-teal);
}

/* Search Input */
.sp-search-wrap {
    position: relative;
    width: 100%;
    max-width: 300px;
}
.sp-search-icon {
    position: absolute;
    left: 1rem; top: 50%;
    transform: translateY(-50%);
    font-size: 0.7rem;
    color: var(--s-muted);
}
.sp-search-input {
    width: 100%;
    padding: 0.65rem 1rem 0.65rem 2.4rem;
    background: var(--s-white);
    border: 1px solid var(--s-border);
    border-radius: 2px;
    font-size: 0.75rem;
    font-weight: 500;
    outline: none;
    transition: all 0.2s;
}
.sp-search-input:focus { border-color: var(--s-teal); box-shadow: 0 0 0 3px rgba(15,126,110,0.05); }

/* Animations */
@keyframes sp-fade-up {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.sp-root > * { animation: sp-fade-up 0.4s ease both; }
</style>

<div class="sp-root">
    {{-- ═══ HEADER BAND ════════════════════════════ --}}
    <div class="sp-header">
        <div class="sp-header-stripe"></div>
        <div class="sp-header-left">
            <div class="sp-header-eyebrow">
                <span class="sp-header-eyebrow-dot"></span>
                Monitoring Akademis
            </div>
            <h1 class="sp-header-title">
                Hasil <em>Pre & Post Test</em><br>Siswa Nasional
            </h1>
            <p class="sp-header-sub">
                Pantau capaian pembelajaran dan evaluasi pemahaman gizi dari seluruh peserta didik.
            </p>
        </div>
    </div>

    {{-- ═══ STATS STRIP ═════════════════════════════ --}}
    <div class="sp-stats">
        <div class="sp-stat-item">
            <span class="sp-stat-label">Rata-rata Pengetahuan</span>
            <span class="sp-stat-value" id="sp-stat-avg">{{ str_pad((string) round($results->avg('score')), 3, '0', STR_PAD_LEFT) }}</span>
            <span class="sp-stat-unit">Poin</span>
        </div>
        <div class="sp-stat-item">
            <span class="sp-stat-label">Total Ujian</span>
            <span class="sp-stat-value" id="sp-stat-total">{{ str_pad($results->count(), 3, '0', STR_PAD_LEFT) }}</span>
            <span class="sp-stat-unit">Selesai</span>
        </div>
        <div class="sp-stat-item">
            <span class="sp-stat-label">Tingkat Kelulusan</span>
            <span class="sp-stat-value" id="sp-stat-passrate">
                {{ $results->count() > 0 ? round(($results->where('score', '>=', 70)->count() / $results->count()) * 100) : 0 }}%
            </span>
            <span class="sp-stat-unit">Lulus</span>
        </div>
        <div class="sp-stat-item">
            <span class="sp-stat-label">Pengetahuan Tertinggi</span>
            <span class="sp-stat-value" id="sp-stat-max">{{ str_pad((string) ($results->max('score') ?? 0), 3, '0', STR_PAD_LEFT) }}</span>
            <span class="sp-stat-unit">Poin</span>
        </div>
    </div>

    {{-- ═══ CHART SECTION ═══════════════════════════ --}}
    <div class="sp-chart-card">
        <div class="sp-chart-header">
            <div style="display:flex; align-items:center; gap:0.9rem; flex-wrap:wrap;">
                <h3 class="sp-chart-title"><i class="fas fa-chart-area"></i> Tren Performa Nilai</h3>
                <span class="sp-live" title="Auto update">
                    <span class="sp-live-dot"></span>
                    Live
                </span>
                <span class="sp-updated" id="sp-last-updated"></span>
            </div>
            <div class="sp-export">
                <select id="sp-school-filter" class="sp-export-select">
                    <option value="all">Semua Sekolah</option>
                    <option value="null">Institusi Umum</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
                <a class="sp-export-btn" href="{{ route('admin.results.questions') }}">
                    <i class="fas fa-table"></i>
                    Skor per Soal
                </a>
                <div class="sp-export-dd">
                    <button type="button" class="sp-export-trigger sp-export-trigger-pre" id="sp-export-pre-trigger">
                        <i class="fas fa-download"></i>
                        Download Pretest
                        <i class="fas fa-chevron-down" style="font-size:0.65rem;opacity:0.7;"></i>
                    </button>
                    <div class="sp-export-menu" id="sp-export-pre-menu">
                        <a class="sp-export-item" id="sp-export-pre-excel" href="{{ route('admin.results.export', ['type' => 'pre']) }}">
                            Excel
                            <small>XLS</small>
                        </a>
                        <a class="sp-export-item" id="sp-export-pre-pdf" href="{{ route('admin.results.export', ['type' => 'pre', 'format' => 'pdf']) }}">
                            PDF
                            <small>PDF</small>
                        </a>
                    </div>
                </div>
                <div class="sp-export-dd">
                    <button type="button" class="sp-export-trigger" id="sp-export-post-trigger">
                        <i class="fas fa-download"></i>
                        Download Posttest
                        <i class="fas fa-chevron-down" style="font-size:0.65rem;opacity:0.7;"></i>
                    </button>
                    <div class="sp-export-menu" id="sp-export-post-menu">
                        <a class="sp-export-item" id="sp-export-post-excel" href="{{ route('admin.results.export', ['type' => 'post']) }}">
                            Excel
                            <small>XLS</small>
                        </a>
                        <a class="sp-export-item" id="sp-export-post-pdf" href="{{ route('admin.results.export', ['type' => 'post', 'format' => 'pdf']) }}">
                            PDF
                            <small>PDF</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="sp-chart-body">
            <div id="resultsChart" style="min-height: 340px;"></div>
            <div id="sp-chart-empty" class="sp-chart-empty" style="display:none;">
                <i class="fas fa-chart-line"></i>
                <span>Belum ada hasil test untuk ditampilkan.</span>
            </div>
        </div>
        <p class="sp-chart-note">{{ count($trend['points']) }} hasil terbaru · garis hijau = nilai pengetahuan (dasar kelulusan), garis oranye putus-putus = nilai sikap.</p>
    </div>

    {{-- ═══ TABLE DATA ══════════════════════════════ --}}
    <div class="sp-table-wrap">
        <div class="sp-table-toolbar">
            <div class="sp-table-toolbar-left">
                <div class="sp-table-icon"><i class="fas fa-list-check"></i></div>
                <span class="sp-table-title-text">Daftar Hasil Test</span>
            </div>
            <div class="sp-search-wrap">
                <i class="fas fa-search sp-search-icon"></i>
                <input type="text" id="tableSearch" placeholder="Cari nama siswa..." class="sp-search-input">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="sp-table" id="resultsTable">
                <thead class="sp-thead">
                    <tr>
                        <th class="sp-th" style="width: 60px;">No</th>
                        <th class="sp-th">Peserta</th>
                        <th class="sp-th">Materi Kursus</th>
                        <th class="sp-th" style="width: 140px;">Jenis Test</th>
                        <th class="sp-th">Pengetahuan</th>
                        <th class="sp-th">Sikap</th>
                        <th class="sp-th">Waktu Selesai</th>
                        <th class="sp-th" style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $result)
                    <tr>
                        <td class="sp-td" style="font-family: var(--font-mono); font-size: 0.65rem; color: var(--s-muted);">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="sp-td">
                            <div style="display: flex; align-items: center; gap: 0.85rem;">
                                <div class="sp-monogram">{{ substr($result->user->name, 0, 1) }}</div>
                                <div>
                                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--s-ink);">{{ $result->user->name }}</div>
                                    <div style="font-size: 0.55rem; font-weight: 600; color: var(--s-muted); text-transform: uppercase;">{{ $result->user->school->name ?? 'Institusi Umum' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="sp-td">
                            <div style="font-size: 0.78rem; font-weight: 600; color: var(--s-muted);">{{ $result->course->title }}</div>
                        </td>
                        <td class="sp-td">
                            <span class="sp-type-chip {{ $result->type === 'pre' ? 'sp-type-pre' : 'sp-type-post' }}">
                                <i class="fas {{ $result->type === 'pre' ? 'fa-clipboard-list' : 'fa-trophy' }}" style="font-size:0.6rem;"></i>
                                {{ $result->type === 'pre' ? 'Pre Test' : 'Post Test' }}
                            </span>
                        </td>
                        <td class="sp-td">
                            @php($know = $result->knowledgeScore())
                            @if($know !== null)
                                <div class="sp-score-badge {{ $know >= 70 ? 'sp-score-pass' : 'sp-score-fail' }}">{{ $know }}</div>
                            @else
                                <span style="color: var(--s-muted);">—</span>
                            @endif
                        </td>
                        <td class="sp-td">
                            @if($result->attitudeScore() !== null)
                                <div class="sp-score-badge" style="background: rgba(100,116,139,0.08); color: var(--s-ink); border: 1px solid rgba(100,116,139,0.18);">{{ $result->attitudeScore() }}</div>
                            @else
                                <span style="color: var(--s-muted);">—</span>
                            @endif
                        </td>
                        <td class="sp-td" style="font-size: 0.72rem; font-weight: 500; color: var(--s-muted);">
                            {{ $result->created_at->format('d/m/Y') }}
                            <span style="display: block; font-size: 0.6rem; opacity: 0.6;">{{ $result->created_at->format('H:i') }} WITA</span>
                        </td>
                        <td class="sp-td" style="text-align: right;">
                            <a class="sp-action-link" href="{{ route('admin.results.show', $result->id) }}" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 4rem; text-align: center;">
                            <div style="font-size: 0.72rem; font-weight: 600; color: var(--s-muted); text-transform: uppercase; letter-spacing: 0.1em;">
                                Belum ada data hasil test yang tersedia.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="resultsTrendConfig"
     data-url="{{ route('admin.results.trend-data') }}"
     data-apex-src="{{ asset('vendor/apexcharts-4.7.0.min.js') }}"
     style="display:none;"></div>
<script type="application/json" id="resultsSeedData">{!! json_encode($trend, JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>

<script>
// Turbo re-runs this script on every visit and never fires DOMContentLoaded, so: no top-level
// const/let, global listeners bound once, and the page boots at the end of this script.
(function () {
    function loadApexCharts(src) {
        if (window.ApexCharts) return Promise.resolve(window.ApexCharts);
        if (!window.__nrApexLoading) {
            window.__nrApexLoading = new Promise(function (resolve, reject) {
                var tag = document.createElement('script');
                tag.src = src;
                tag.async = true;
                tag.onload = function () { resolve(window.ApexCharts); };
                tag.onerror = function () { window.__nrApexLoading = null; reject(new Error('ApexCharts failed to load')); };
                document.head.appendChild(tag);
            });
        }
        return window.__nrApexLoading;
    }

    function pad3(n) { return String(n == null ? 0 : n).padStart(3, '0'); }

    function escapeHtml(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function seriesFrom(points) {
        return [
            { name: 'Pengetahuan', type: 'area', data: points.map(function (p) { return p.knowledge; }) },
            { name: 'Sikap', type: 'line', data: points.map(function (p) { return p.attitude; }) },
        ];
    }

    function initAdminResultsPage() {
        var chartHost = document.getElementById('resultsChart');
        var config = document.getElementById('resultsTrendConfig');
        if (!chartHost || !config || chartHost.dataset.inited === '1') return;
        chartHost.dataset.inited = '1';

        var page = { chart: null, pollId: null, points: [], alive: true };
        var trendUrl = config.dataset.url || '';
        var schoolFilterEl = document.getElementById('sp-school-filter');
        var emptyEl = document.getElementById('sp-chart-empty');
        var lastUpdatedEl = document.getElementById('sp-last-updated');

        // ── Table search ──
        var searchInput = document.getElementById('tableSearch');
        var table = document.getElementById('resultsTable');
        if (searchInput && table) {
            searchInput.addEventListener('input', function () {
                var filter = searchInput.value.toLowerCase();
                var rows = table.tBodies[0] ? table.tBodies[0].rows : [];
                for (var i = 0; i < rows.length; i++) {
                    var cell = rows[i].cells[1];
                    if (!cell || rows[i].cells.length < 3) continue;
                    rows[i].style.display = cell.textContent.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
                }
            });
        }

        function applyData(data) {
            page.points = Array.isArray(data && data.points) ? data.points : [];
            var stats = (data && data.stats) || {};
            var set = function (id, text) { var el = document.getElementById(id); if (el) el.textContent = text; };
            set('sp-stat-avg', pad3(stats.avg));
            set('sp-stat-total', pad3(stats.total));
            set('sp-stat-passrate', String(stats.pass_rate || 0) + '%');
            set('sp-stat-max', pad3(stats.max));
            if (emptyEl) emptyEl.style.display = page.points.length ? 'none' : 'flex';
            if (page.chart) {
                page.chart.updateOptions({
                    series: seriesFrom(page.points),
                    xaxis: { categories: page.points.map(function (p) { return p.label; }) },
                }, false, true);
            }
        }

        function buildChart(ApexCharts) {
            if (!page.alive) return;
            page.chart = new ApexCharts(chartHost, {
                series: seriesFrom(page.points),
                chart: {
                    height: 340,
                    type: 'line',
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    fontFamily: 'DM Sans, sans-serif',
                    animations: { enabled: true, speed: 450, dynamicAnimation: { enabled: true, speed: 350 } },
                },
                colors: ['#0F7E6E', '#D97706'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: [3, 2.5], dashArray: [0, 5] },
                markers: { size: 4, strokeWidth: 2, strokeColors: '#FFFFFF', hover: { size: 6 } },
                fill: {
                    type: ['gradient', 'solid'],
                    gradient: { type: 'vertical', shade: 'light', shadeIntensity: 0, opacityFrom: 0.32, opacityTo: 0.02, stops: [0, 100] },
                },
                legend: { show: true, position: 'top', horizontalAlign: 'right', fontWeight: 700, fontSize: '12px' },
                xaxis: {
                    categories: page.points.map(function (p) { return p.label; }),
                    labels: { rotate: -35, hideOverlappingLabels: true, style: { fontSize: '10px', fontWeight: 600, colors: '#6B7280' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    tooltip: { enabled: false },
                },
                yaxis: {
                    min: 0, max: 100, tickAmount: 5,
                    labels: { style: { fontSize: '10px', fontWeight: 600, colors: '#6B7280' } },
                },
                annotations: {
                    yaxis: [{
                        y: 70, borderColor: '#C0111E', strokeDashArray: 4, opacity: 0.6,
                        label: { text: 'Batas lulus 70', position: 'left', textAnchor: 'start', borderWidth: 0,
                                 style: { background: 'transparent', color: '#C0111E', fontSize: '10px', fontWeight: 700 } },
                    }],
                },
                grid: { borderColor: '#EEF0F2', strokeDashArray: 3, padding: { left: 8, right: 12 } },
                tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function (ctx) {
                        var p = page.points[ctx.dataPointIndex];
                        if (!p) return '';
                        var isPre = p.type === 'pre';
                        var row = function (label, value, color) {
                            return '<div style="display:flex;justify-content:space-between;gap:16px;margin-top:6px;font-size:12px;">'
                                + '<span style="color:#CBD5E1;font-weight:700;"><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:' + color + ';margin-right:6px;"></span>' + label + '</span>'
                                + '<span style="color:#fff;font-weight:900;">' + (value == null ? '—' : value) + '</span></div>';
                        };
                        return '<div style="padding:10px 12px;min-width:210px;background:#0F172A;border-radius:10px;">'
                            + '<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">'
                            + '<div style="font-weight:900;font-size:13px;color:#fff;">' + escapeHtml(p.name) + '</div>'
                            + '<span style="padding:3px 8px;border-radius:999px;font-size:9px;font-weight:900;letter-spacing:.12em;text-transform:uppercase;'
                            + (isPre ? 'background:rgba(217,119,6,.2);color:#FDBA74;' : 'background:rgba(15,126,110,.25);color:#5EEAD4;') + '">'
                            + (isPre ? 'Pre Test' : 'Post Test') + '</span></div>'
                            + '<div style="color:#94A3B8;font-size:11px;margin-top:3px;">' + escapeHtml(p.course) + ' · ' + escapeHtml(p.date) + '</div>'
                            + row('Pengetahuan', p.knowledge, '#14B8A6')
                            + row('Sikap', p.attitude, '#F59E0B')
                            + '</div>';
                    },
                },
                responsive: [{ breakpoint: 640, options: { chart: { height: 270 }, legend: { position: 'bottom', horizontalAlign: 'center' } } }],
            });
            page.chart.render();
        }

        function refreshTrend() {
            if (!trendUrl || !page.alive || document.visibilityState === 'hidden') return;
            var schoolId = (schoolFilterEl && schoolFilterEl.value) || 'all';
            fetch(trendUrl + '?school_id=' + encodeURIComponent(schoolId), {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (!data || !page.alive) return;
                    applyData(data);
                    if (lastUpdatedEl) {
                        lastUpdatedEl.textContent = 'Update: ' + new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    }
                })
                .catch(function () {});
        }

        // Seed from the server-rendered payload so the chart draws without waiting for a request.
        try { applyData(JSON.parse((document.getElementById('resultsSeedData') || {}).textContent || '{}')); } catch (e) {}

        loadApexCharts(config.dataset.apexSrc).then(buildChart).catch(function () {
            if (emptyEl) {
                emptyEl.textContent = 'Grafik gagal dimuat. Muat ulang halaman.';
                emptyEl.style.display = 'flex';
            }
        });
        page.pollId = window.setInterval(refreshTrend, 30000);

        // ── Export menus follow the school filter ──
        var exportLinks = ['sp-export-pre-excel', 'sp-export-pre-pdf', 'sp-export-post-excel', 'sp-export-post-pdf'];
        function setExportLinks() {
            var schoolId = (schoolFilterEl && schoolFilterEl.value) || 'all';
            exportLinks.forEach(function (id) {
                var a = document.getElementById(id);
                if (!a) return;
                var format = id.indexOf('pdf') > -1 ? 'pdf' : 'excel';
                a.setAttribute('href', (a.getAttribute('href') || '').split('?')[0] + '?school_id=' + encodeURIComponent(schoolId) + '&format=' + format);
            });
        }
        if (schoolFilterEl) {
            schoolFilterEl.addEventListener('change', function () { setExportLinks(); refreshTrend(); });
            setExportLinks();
        }

        var menus = [['sp-export-pre-trigger', 'sp-export-pre-menu'], ['sp-export-post-trigger', 'sp-export-post-menu']];
        function closeMenus() {
            menus.forEach(function (m) { var el = document.getElementById(m[1]); if (el) el.classList.remove('open'); });
        }
        menus.forEach(function (m) {
            var trigger = document.getElementById(m[0]);
            var menu = document.getElementById(m[1]);
            if (!trigger || !menu) return;
            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = !menu.classList.contains('open');
                closeMenus();
                if (open) menu.classList.add('open');
            });
        });

        window.__nrResultsPage = {
            refresh: refreshTrend,
            closeMenus: closeMenus,
            destroy: function () {
                page.alive = false;
                if (page.pollId) window.clearInterval(page.pollId);
                try { if (page.chart) page.chart.destroy(); } catch (e) {}
                chartHost.dataset.inited = '0';
                window.__nrResultsPage = null;
            },
        };
    }

    if (!window.__nrResultsListeners) {
        window.__nrResultsListeners = true;
        document.addEventListener('turbo:load', initAdminResultsPage);
        document.addEventListener('turbo:before-cache', function () {
            if (window.__nrResultsPage) window.__nrResultsPage.destroy();
        });
        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible' && window.__nrResultsPage) window.__nrResultsPage.refresh();
        });
        document.addEventListener('click', function (e) {
            if (!window.__nrResultsPage) return;
            if (e.target.closest && e.target.closest('.sp-export-menu')) return;
            window.__nrResultsPage.closeMenus();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && window.__nrResultsPage) window.__nrResultsPage.closeMenus();
        });
    }

    initAdminResultsPage();
})();
</script>

@endsection
