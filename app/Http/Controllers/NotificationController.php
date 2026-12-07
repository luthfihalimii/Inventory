<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $isManager = $request->user()->roles()->whereIn('nama', ['ADMIN', 'SUPER_ADMIN'])->exists();
        $announcementQuery = Announcement::query()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at');

        if (! $isManager) {
            $announcementQuery->where('status', 'PUBLISHED')
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
        }

        return view('notifications.index', [
            'notifications' => $request->user()->notifications()->latest()->paginate(20)->withQueryString(),
            'announcements' => $announcementQuery->paginate(6, ['*'], 'announcement_page')->withQueryString(),
            'isManager' => $isManager,
        ]);
    }

    public function markRead(Request $request, string $notification): RedirectResponse
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $record->markAsRead();

        $loanId = $record->data['loan_request_id'] ?? null;

        return $loanId
            ? redirect()->route('loan-requests.show', $loanId)
            : back()->with('success', 'Notifikasi ditandai telah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
