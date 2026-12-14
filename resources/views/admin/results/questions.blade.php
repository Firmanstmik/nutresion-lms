@extends('layouts.app')

@section('content')
@php
    $num = fn ($v) => $v === null ? '–' : (str_contains($s = number_format((float) $v, 2, ',', ''), ',') ? rtrim(rtrim($s, '0'), ',') : $s);
    $mc = $table['mc'];
    $likert = $table['likert'];
    $rows = $table['rows'];
    $query = ['course_id' => $course?->id, 'school_id' => $schoolId];
@endphp

<style>
.qs-root{padding-bottom:5rem;display:flex;flex-direction:column;gap:1.25rem}
.qs-head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem}
.qs-title{font-size:1.5rem;font-weight:800;color:#0B1E3F;line-height:1.2;margin:0}
.qs-sub{font-size:.8rem;color:#4B5563;margin:.35rem 0 0;max-width:60ch;line-height:1.5}
.qs-back{font-size:.75rem;font-weight:700;color:#0F7E6E;text-decoration:none}
.qs-bar{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center}
.qs-select,.qs-btn{min-height:42px;max-width:100%;padding:.55rem .85rem;border:1px solid #D1D5DB;border-radius:4px;background:#fff;font-size:.8rem;font-weight:600;color:#111827;text-decoration:none}
.qs-btn{display:inline-flex;align-items:center;gap:.5rem;background:#0F7E6E;border-color:#0F7E6E;color:#fff}
.qs-tabs{display:inline-flex;border:1px solid #D1D5DB;border-radius:4px;overflow:hidden}
.qs-tab{min-height:42px;padding:.55rem 1.1rem;font-size:.8rem;font-weight:700;color:#4B5563;text-decoration:none;background:#fff;display:inline-flex;align-items:center}
.qs-tab-on{background:#0B1E3F;color:#fff}
.qs-wrap{position:relative;overflow:auto;max-height:75vh;border:1px solid #E5E7EB;border-radius:4px;background:#fff}
.qs-table{border-collapse:separate;border-spacing:0;font-size:.78rem;font-variant-numeric:tabular-nums;width:max-content;min-width:100%}
.qs-table th,.qs-table td{padding:.5rem .6rem;border-bottom:1px solid #E5E7EB;border-right:1px solid #F3F4F6;text-align:center;white-space:nowrap;background:#fff;color:#111827}
.qs-table thead th{position:sticky;top:0;z-index:2;background:#F3F4F6;font-weight:700}
.qs-table .qs-name{position:sticky;left:0;z-index:1;text-align:left;width:150px;min-width:150px;max-width:220px;white-space:normal;font-weight:700}
.qs-table thead .qs-name{z-index:3}
.qs-table td.qs-ok{background:#E7F6F2;color:#0B5F53;font-weight:700}
.qs-table td.qs-no{background:#FDECEE;color:#A50E1A}
.qs-table td.qs-sum{background:#F9FAFB;font-weight:800}
.qs-table tfoot td{background:#F3F4F6;font-weight:700}
.qs-school{display:block;font-size:.68rem;font-weight:500;color:#6B7280}
.qs-list{border:1px solid #E5E7EB;border-radius:4px;background:#fff;padding:1rem 1.25rem}
.qs-list summary{font-size:.85rem;font-weight:700;color:#0B1E3F;cursor:pointer}
.qs-list dl{display:grid;grid-template-columns:auto 1fr;gap:.5rem .9rem;margin:.9rem 0 0;font-size:.8rem;line-height:1.5;color:#111827}
.qs-list dt{font-weight:800}
.qs-list dd{margin:0}
.qs-empty{padding:3rem 1rem;text-align:center;font-size:.85rem;color:#4B5563}
</style>

<div class="qs-root">
    <a class="qs-back" href="{{ route('admin.results.index') }}"><i class="fas fa-arrow-left"></i> Kembali ke Hasil Test</a>

    <div class="qs-head">
        <div>
            <h1 class="qs-title">Skor per Soal</h1>
            <p class="qs-sub">
                P = soal pengetahuan{{ $mc->count() ? ', benar '.$num(100 / $mc->count()).' dan salah 0' : '' }}. S = soal sikap, skor 1–5.
                Kategori: Baik ≥ 75, Cukup 56–74, Kurang di bawah 56.
            </p>
        </div>
        <a class="qs-btn" data-turbo="false" href="{{ route('admin.results.questions', $query + ['format' => 'xlsx']) }}">
            <i class="fas fa-download"></i> Download Excel
        </a>
    </div>

    <div class="qs-bar">
        <div class="qs-tabs">
            @foreach($types as $key => $label)
                <a class="qs-tab {{ $type === $key ? 'qs-tab-on' : '' }}" @if($type === $key) aria-current="page" @endif
                   href="{{ route('admin.results.questions', $query + ['type' => $key]) }}">{{ $label }}</a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('admin.results.questions') }}" class="qs-bar">
            <input type="hidden" name="type" value="{{ $type }}">
            <select name="course_id" class="qs-select" aria-label="Kursus" onchange="this.form.requestSubmit()">
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" @selected($course?->id === $c->id)>{{ $c->title }}</option>
                @endforeach
            </select>
            <select name="school_id" class="qs-select" aria-label="Sekolah" onchange="this.form.requestSubmit()">
                <option value="all">Semua Sekolah</option>
                <option value="null" @selected($schoolId === 'null')>Institusi Umum</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}" @selected($schoolId === (string) $school->id)>{{ $school->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="qs-wrap">
        @if($rows === [])
            <div class="qs-empty">Belum ada hasil test untuk pilihan ini.</div>
        @else
            <table class="qs-table">
                <thead>
                    <tr>
                        <th class="qs-name" scope="col">Nama Siswa</th>
                        @foreach($mc as $q)<th scope="col" title="{{ $q->question }}">P{{ $loop->iteration }}</th>@endforeach
                        @if($mc->count())<th scope="col">Total</th><th scope="col">%</th><th scope="col">Kategori</th>@endif
                        @foreach($likert as $q)<th scope="col" title="{{ $q->question }}">S{{ $loop->iteration }}</th>@endforeach
                        @if($likert->count())<th scope="col">Total Sikap</th><th scope="col">% Sikap</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td class="qs-name">{{ $loop->iteration }}. {{ $row['student']->name }}<span class="qs-school">{{ $row['student']->school->name ?? 'Institusi Umum' }}</span></td>
                            @foreach($mc as $q)
                                @php $score = $row['scores'][$q->id] ?? null; @endphp
                                <td class="{{ $score === null ? '' : ($score > 0 ? 'qs-ok' : 'qs-no') }}">{{ $num($score) }}</td>
                            @endforeach
                            @if($mc->count())
                                <td class="qs-sum">{{ $num($row['mc_total']) }}</td>
                                <td class="qs-sum">{{ $num($row['mc_percent']) }}</td>
                                <td class="qs-sum">{{ $row['category'] ?? '–' }}</td>
                            @endif
                            @foreach($likert as $q)<td>{{ $num($row['scores'][$q->id] ?? null) }}</td>@endforeach
                            @if($likert->count())
                                <td class="qs-sum">{{ $num($row['likert_total']) }}</td>
                                <td class="qs-sum">{{ $num($row['likert_percent']) }}</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td class="qs-name">Rata-rata skor</td>
                        @foreach($mc as $q)<td>{{ $num($table['averages'][$q->id]) }}</td>@endforeach
                        @if($mc->count())<td colspan="3"></td>@endif
                        @foreach($likert as $q)<td>{{ $num($table['averages'][$q->id]) }}</td>@endforeach
                        @if($likert->count())<td colspan="2"></td>@endif
                    </tr>
                    @if($mc->count())
                        <tr>
                            <td class="qs-name">Jumlah siswa benar</td>
                            @foreach($mc as $q)<td>{{ $table['correct'][$q->id] }}</td>@endforeach
                            <td colspan="{{ 3 + ($likert->count() ? $likert->count() + 2 : 0) }}"></td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        @endif
    </div>

    <details class="qs-list">
        <summary>Daftar soal {{ $types[$type] }}</summary>
        <dl>
            @foreach($mc as $q)<dt>P{{ $loop->iteration }}</dt><dd>{{ $q->question }} (kunci {{ $q->correct_answer }})</dd>@endforeach
            @foreach($likert as $q)<dt>S{{ $loop->iteration }}</dt><dd>{{ $q->question }}</dd>@endforeach
        </dl>
    </details>
</div>
@endsection
