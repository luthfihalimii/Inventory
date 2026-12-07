@extends('layouts.app')
@section('title', $announcement->judul)
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ENT NEWSROOM · PENGUMUMAN</div>
        <h1>{{ $announcement->judul }}</h1>
        <p class="muted">
            {{ ($announcement->published_at ?? $announcement->created_at)?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB
            · {{ $announcement->readTimeMinutes() }} menit baca
            @if($announcement->creator)
                · Oleh {{ $announcement->creator->member?->nama ?? $announcement->creator->username }}
            @endif
        </p>
    </div>
    <div class="actions">
        @if($isManager)
            <a class="btn btn-secondary" href="{{ route('announcements.edit', $announcement) }}"><i class="fa-solid fa-pen"></i> Edit pengumuman</a>
        @endif
        <a class="btn btn-ghost" href="{{ route('notifications.index') }}"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>
</div>
<article class="panel">
    <div class="actions" style="margin-bottom:14px">
        <span class="status status-info">{{ $announcement->kategori === 'PEMELIHARAAN' ? 'Operasional' : ucfirst(strtolower($announcement->kategori ?? 'INFORMASI')) }}</span>
        @if($isManager)
            <span class="status {{ $announcement->status === 'PUBLISHED' ? 'status-success' : 'status-warning' }}">{{ $announcement->status === 'PUBLISHED' ? 'Terbit' : ($announcement->status === 'DRAFT' ? 'Draft' : 'Nonaktif') }}</span>
        @endif
        @if($announcement->is_pinned)
            <span class="status status-warning"><i class="fa-solid fa-thumbtack"></i> Disematkan</span>
        @endif
    </div>
    <div class="announcement-rendered">
        {!! \App\Support\AnnouncementHtmlSanitizer::clean($announcement->isi) !!}
    </div>
</article>
@push('styles')
<style>
.announcement-rendered{line-height:1.8;overflow-wrap:anywhere}
.announcement-rendered h1{font-size:2em;line-height:1.2;margin:.7em 0 .4em}
.announcement-rendered h2{font-size:1.65em;line-height:1.25;margin:.7em 0 .4em}
.announcement-rendered h3{font-size:1.4em;margin:.7em 0 .4em}
.announcement-rendered h4{font-size:1.2em;margin:.7em 0 .4em}
.announcement-rendered h5{font-size:1.05em;margin:.7em 0 .4em}
.announcement-rendered h6{font-size:.95em;margin:.7em 0 .4em}
.announcement-rendered img{max-width:100%;height:auto;border-radius:9px}
.announcement-rendered a{color:var(--navy);text-decoration:underline;overflow-wrap:anywhere}
.announcement-rendered blockquote{border-left:4px solid var(--teal);background:var(--teal-soft);padding:14px 18px;margin:14px 0;border-radius:0 9px 9px 0}
.announcement-rendered li.ql-indent-1{margin-left:1.5em}
.announcement-rendered li.ql-indent-2{margin-left:3em}
.announcement-rendered li.ql-indent-3{margin-left:4.5em}
.announcement-rendered li.ql-indent-4{margin-left:6em}
.announcement-rendered li[data-list="bullet"]{list-style-type:disc}
.announcement-rendered li[data-list="ordered"]{list-style-type:decimal}
.announcement-rendered ol,.announcement-rendered ul{padding-left:1.6em}
.announcement-rendered pre{background:var(--surface-2);padding:12px;border-radius:8px;white-space:pre-wrap}
</style>
@endpush
@endsection
