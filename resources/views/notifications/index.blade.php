@extends('layouts.app')
@section('title', 'Notifikasi & Pengumuman')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PUSAT INFORMASI</div>
        <h1>Notifikasi &amp; pengumuman</h1>
        <p class="muted">Pemberitahuan akun dan informasi resmi ENT dalam satu tempat.</p>
    </div>
    <div class="actions">
        @if($isManager)
            <a class="btn btn-primary" href="{{ route('announcements.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Buat pengumuman</a>
        @endif
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="btn btn-secondary" type="submit"><i class="fa-solid fa-check-double" aria-hidden="true"></i> Tandai notifikasi dibaca</button>
        </form>
    </div>
</div>
<section class="panel information-section">
    <div class="section-heading">
        <div>
            <h2><i class="fa-solid fa-bullhorn" aria-hidden="true"></i> Pengumuman</h2>
            <p class="muted">Informasi operasional terbaru.</p>
        </div>
        <span class="status status-info">{{ $announcements->total() }} informasi</span>
    </div>
    <div class="announcement-list">
        @forelse($announcements as $announcement)
            <article class="announcement-row">
                <div class="announcement-row-icon"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i></div>
                <div class="announcement-row-content">
                    <div class="announcement-row-meta">
                        <span class="status status-info">{{ $announcement->kategori === 'PEMELIHARAAN' ? 'Operasional' : ucfirst(strtolower($announcement->kategori ?? 'INFORMASI')) }}</span>
                        @if($isManager)
                            <span class="status {{ $announcement->status === 'PUBLISHED' ? 'status-success' : 'status-warning' }}">{{ $announcement->status === 'PUBLISHED' ? 'Terbit' : ($announcement->status === 'DRAFT' ? 'Draft' : 'Nonaktif') }}</span>
                        @endif
                        @if($announcement->is_pinned)<span class="announcement-pinned">Disematkan</span>@endif
                        <time datetime="{{ $announcement->published_at?->toIso8601String() ?? $announcement->created_at?->toIso8601String() }}">{{ ($announcement->published_at ?? $announcement->created_at)?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</time>
                    </div>
                    <h3><a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->judul }}</a></h3>
                    <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags(\App\Support\AnnouncementHtmlSanitizer::clean($announcement->isi))), 220) }}</p>
                    <a class="muted" href="{{ route('announcements.show', $announcement) }}" style="font-size:12px;font-weight:700">Baca selengkapnya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
                @if($isManager)
                    <a class="btn btn-secondary btn-sm" href="{{ route('announcements.edit', $announcement) }}" aria-label="Edit {{ $announcement->judul }}"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                @endif
            </article>
        @empty
            <div class="empty-state"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i><strong>Belum ada pengumuman</strong><span>Informasi resmi ENT akan muncul di sini.</span></div>
        @endforelse
    </div>
    @if($announcements->hasPages())
        <div class="pagination">{{ $announcements->onEachSide(1)->links() }}</div>
    @endif
</section>
<section class="panel information-section">
    <div class="section-heading">
        <div>
            <h2><i class="fa-regular fa-bell" aria-hidden="true"></i> Aktivitas akun</h2>
            <p class="muted">Pemberitahuan yang ditujukan untuk akunmu.</p>
        </div>
        <span class="status status-info">{{ $notifications->total() }} notifikasi</span>
    </div>
    <div class="notification-list-full">
        @forelse($notifications as $notification)
            <article class="notification-row {{ $notification->read_at ? '' : 'is-unread' }}">
                <span class="notification-row-icon"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
                <div class="notification-row-content">
                    <div class="notification-row-heading">
                        <strong>{{ $notification->data['title'] ?? 'Notifikasi' }}</strong>
                        <span class="status {{ $notification->read_at ? 'status-success' : 'status-info' }}">{{ $notification->read_at ? 'Dibaca' : 'Baru' }}</span>
                    </div>
                    <p>{{ $notification->data['message'] ?? '' }}</p>
                    <time datetime="{{ $notification->created_at?->toIso8601String() }}">{{ $notification->created_at?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB · {{ $notification->created_at?->locale('id')->diffForHumans() }}</time>
                </div>
                @if(!$notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button class="btn btn-secondary btn-sm" type="submit" aria-label="Tandai notifikasi telah dibaca"><i class="fa-solid fa-check" aria-hidden="true"></i></button>
                    </form>
                @endif
            </article>
        @empty
            <div class="empty-state"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i><strong>Belum ada notifikasi</strong><span>Pemberitahuan akun akan muncul di sini.</span></div>
        @endforelse
    </div>
    @if($notifications->hasPages())
        <div class="pagination">{{ $notifications->onEachSide(1)->links() }}</div>
    @endif
</section>
@endsection
@push('styles')
<style>
.information-section{margin-bottom:20px}.section-heading{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:16px}.section-heading h2{margin:0;font-size:18px}.section-heading p{margin:4px 0 0;font-size:13px}.announcement-row,.notification-row{display:flex;align-items:flex-start;gap:14px;padding:16px 0;border-top:1px solid var(--line)}.announcement-row:first-child,.notification-row:first-child{border-top:0}.announcement-row-icon,.notification-row-icon{width:38px;height:38px;display:grid;place-items:center;flex:none;border-radius:50%;border:1px solid var(--line);background:var(--teal-soft);color:var(--text);font-size:16px}.notification-row-icon i{font-size:16px;line-height:1}.announcement-row-content,.notification-row-content{flex:1;min-width:0}.announcement-row-meta,.notification-row-heading{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.announcement-row-meta time,.notification-row-content time{font-size:11px;color:var(--muted)}.announcement-pinned{font-size:10px;color:var(--teal);font-weight:700}.announcement-row h3{margin:7px 0 3px;font-size:15px}.announcement-row p,.notification-row-content p{margin:0 0 5px;color:var(--muted);font-size:13px;line-height:1.55}.notification-row.is-unread{background:color-mix(in srgb,var(--blue-soft),transparent 50%);padding-inline:12px;border-radius:10px}.notification-row-heading{justify-content:space-between}.notification-row-heading strong{font-size:14px}.notification-row form{flex:none}.notification-list-full{display:grid;gap:4px}@media(max-width:640px){.page-heading>.actions{width:100%;display:grid}.page-heading>.actions>*{width:100%}.announcement-row,.notification-row{gap:10px}.announcement-row .btn,.notification-row .btn{flex:none}.announcement-row-icon,.notification-row-icon{width:36px;height:36px}}
</style>
@endpush
