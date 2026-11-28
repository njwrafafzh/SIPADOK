<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentAccessRequest;
use App\Models\ActivityLog;
use App\Notifications\DocumentAccessNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentAccessRequestController extends Controller
{
    public function mine()
    {
        abort_if(Auth::user()->role === 'admin_fakultas', 403);
        $requests = Auth::user()->documentAccessRequests()->with('document.category')->latest()->get();
        return view('access-requests.mine', compact('requests'));
    }

    public function store(Request $request, Document $document)
    {
        abort_if(in_array(Auth::user()->role, ['admin', 'admin_fakultas'], true), 403);
        abort_unless($document->status === 'approved' && $document->visibility !== 'admin_only', 404);
        $level = $document->access_level ?: strtolower(str_replace(' ', '_', optional($document->category)->name ?? 'biasa'));
        abort_unless(in_array($level, ['terbatas', 'rahasia'], true), 403, 'Permintaan akses hanya tersedia untuk dokumen Terbatas atau Rahasia.');
        abort_if((int) $document->user_id === (int) Auth::id(), 403, 'Pemilik dokumen sudah memiliki akses.');
        abort_if(DB::table('document_user_access')->where('document_id', $document->id)->where('user_id', Auth::id())->whereNull('revoked_at')->exists(), 409, 'Anda sudah memiliki akses ke dokumen ini.');

        $validated = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:1000']]);
        if (DocumentAccessRequest::where('document_id', $document->id)->where('user_id', Auth::id())->where('status', 'pending')->exists()) {
            return back()->with('info', 'Permintaan akses Anda sedang menunggu keputusan Admin.');
        }
        $accessRequest = DocumentAccessRequest::create(['document_id' => $document->id, 'user_id' => Auth::id(), 'reason' => $validated['reason'], 'status' => 'pending']);

        \App\Models\User::where('role', 'admin')->get()->each(fn ($admin) => $admin->notify(new DocumentAccessNotification(
            'Permintaan akses dokumen baru',
            Auth::user()->name.' mengajukan akses untuk dokumen "'.$document->title.'".',
            $document->id,
            'access-requests.index'
        )));

        ActivityLog::create(['user_id' => Auth::id(), 'action' => 'request_document_access', 'description' => 'Mengajukan akses dokumen: '.$document->title, 'ip_address' => $request->ip()]);
        return back()->with('success', 'Permintaan akses telah dikirim kepada Admin.');
    }

    public function index()
    {
        $requests = DocumentAccessRequest::with(['document.category', 'user', 'decider'])->latest()->get();
        return view('access-requests.index', compact('requests'));
    }

    public function decide(Request $request, DocumentAccessRequest $accessRequest)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'decision_note' => ['nullable', 'string', 'max:1000', 'required_if:decision,rejected'],
        ]);
        abort_unless($accessRequest->status === 'pending', 409, 'Permintaan ini sudah diproses.');

        DB::transaction(function () use ($accessRequest, $data, $request) {
            $accessRequest->update(['status' => $data['decision'], 'decision_note' => $data['decision_note'] ?? null, 'decided_by' => Auth::id(), 'decided_at' => now()]);
            if ($data['decision'] === 'approved') {
                DB::table('document_user_access')->updateOrInsert(
                    ['document_id' => $accessRequest->document_id, 'user_id' => $accessRequest->user_id],
                    ['granted_by' => Auth::id(), 'revoked_at' => null, 'revoked_by' => null, 'created_at' => now(), 'updated_at' => now()]
                );
                DocumentAccessRequest::where('document_id', $accessRequest->document_id)
                    ->where('user_id', $accessRequest->user_id)->where('status', 'pending')
                    ->where('id', '!=', $accessRequest->id)
                    ->update(['status' => 'rejected', 'decision_note' => 'Permintaan lain untuk dokumen ini telah diproses.', 'decided_by' => Auth::id(), 'decided_at' => now(), 'updated_at' => now()]);
            }
            ActivityLog::create(['user_id' => Auth::id(), 'action' => 'decide_document_access', 'description' => 'Permintaan akses dokumen "'.$accessRequest->document->title.'" '.$data['decision'].'.', 'ip_address' => $request->ip()]);
        });

        $accessRequest->user->notify(new DocumentAccessNotification(
            $data['decision'] === 'approved' ? 'Permintaan akses disetujui' : 'Permintaan akses ditolak',
            'Permintaan Anda untuk dokumen "'.$accessRequest->document->title.'" '.($data['decision'] === 'approved' ? 'disetujui.' : 'ditolak. '.($data['decision_note'] ?? '')),
            $accessRequest->document_id,
            $data['decision'] === 'approved' ? 'documents.show' : 'access-requests.mine'
        ));
        return back()->with('success', 'Keputusan permintaan akses tersimpan.');
    }

    public function revoke(Request $request, DocumentAccessRequest $accessRequest)
    {
        abort_unless($accessRequest->status === 'approved', 409, 'Permintaan ini tidak memiliki izin aktif.');
        DB::transaction(function () use ($accessRequest, $request) {
            DB::table('document_user_access')->where('document_id', $accessRequest->document_id)->where('user_id', $accessRequest->user_id)
                ->whereNull('revoked_at')->update(['revoked_at' => now(), 'revoked_by' => Auth::id(), 'updated_at' => now()]);
            DocumentAccessRequest::where('document_id', $accessRequest->document_id)->where('user_id', $accessRequest->user_id)->where('status', 'approved')
                ->update(['status' => 'revoked', 'decision_note' => 'Izin akses dicabut oleh Admin.', 'decided_by' => Auth::id(), 'decided_at' => now(), 'updated_at' => now()]);
            ActivityLog::create(['user_id' => Auth::id(), 'action' => 'revoke_document_access', 'description' => 'Mencabut akses dokumen "'.$accessRequest->document->title.'" untuk '.$accessRequest->user->name.'.', 'ip_address' => $request->ip()]);
        });
        $accessRequest->user->notify(new DocumentAccessNotification('Akses dokumen dicabut', 'Izin akses Anda untuk dokumen "'.$accessRequest->document->title.'" telah dicabut Admin.', $accessRequest->document_id, 'access-requests.mine'));
        return back()->with('success', 'Izin akses berhasil dicabut.');
    }
}
