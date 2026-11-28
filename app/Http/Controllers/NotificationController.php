<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function open(string $notification)
    {
        $item = Auth::user()->notifications()->whereKey($notification)->firstOrFail();
        $item->markAsRead();
        $target = $item->data['target'] ?? 'access-requests.mine';
        if ($target === 'activity_logs.index' && Auth::user()->role === 'admin') return redirect()->route('activity_logs.index');
        if ($target === 'access-requests.index' && Auth::user()->role === 'admin') return redirect()->route('access-requests.index');
        if ($target === 'access-requests.mine') return redirect()->route('access-requests.mine');
        $documentId = (int) ($item->data['document_id'] ?? 0);
        abort_unless($documentId > 0, 404);
        return redirect()->route('documents.show', $documentId);
    }

    public function readAll(Request $request)
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
