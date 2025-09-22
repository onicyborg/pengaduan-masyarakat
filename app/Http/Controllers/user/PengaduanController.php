<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Mail\NewPengaduanNotification;
use App\Mail\NewReplyNotification;
use App\Models\Pengaduan;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Attachment;
use App\Models\TicketAttachment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduans = Auth::user()->pengaduans()->latest()->get();
        return view('user.pengaduan.index', compact('pengaduans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $statusBaru = Status::where('name', 'baru')->firstOrFail();

            $pengaduan = Pengaduan::create([
                'user_id' => Auth::id(),
                'subject' => $request->subject,
                'body' => $request->body,
                'status_id' => $statusBaru->id,
            ]);

            $pengaduan->tickets()->create([
                'user_id' => Auth::id(),
                'message' => $request->body,
                'type' => 'reply',
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('public/attachments', $filename);

                    Attachment::create([
                        'pengaduan_id' => $pengaduan->id,
                        'filename' => $filename,
                        'file_path' => 'attachments/' . $filename,
                        'mime_type' => $file->getClientMimeType(),
                    ]);
                }
            }

            DB::commit();

            $admins = User::whereHas('role', function ($query) {
                $query->where('name', 'admin');
            })->get();

            Mail::to($admins)->send(new NewPengaduanNotification($pengaduan));

            return redirect()->route('user.pengaduan.index')->with('success', 'Pengaduan berhasil diajukan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal mengajukan pengaduan: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengajukan pengaduan. Silakan coba lagi.');
        }
    }

    public function show(Pengaduan $pengaduan)
    {
        // dd('ID Pengaduan: ' . $pengaduan->user_id, 'ID Pengguna Login: ' . Auth::id());
        
        // if ($pengaduan->user_id !== Auth::id()) {
        //     abort(403);
        // }
        
        $tickets = $pengaduan->tickets()->with('user')->latest()->get();
        return view('user.pengaduan.show', compact('pengaduan', 'tickets'));
    }

    public function reply(Request $request, Pengaduan $pengaduan)
    {
        // if ($pengaduan->user_id !== Auth::id()) {
        //     abort(403);
        // }

        $request->validate([
            'message' => 'required|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:2048',
            'attachments' => 'array|max:5',
        ]);
        
        DB::beginTransaction();
        
        try {
            $ticket = $pengaduan->tickets()->create([
                'user_id' => Auth::id(),
                'message' => $request->message,
                'type' => 'reply',
            ]);
            
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('public/attachments', $filename);
                    
                    TicketAttachment::create([
                        'ticket_id' => $ticket->id,
                        'filename' => $filename,
                        'file_path' => 'attachments/' . $filename,
                        'mime_type' => $file->getClientMimeType(),
                    ]);
                }
            }
            
            DB::commit();

            $admins = User::whereHas('role', function ($query) {
                $query->whereIn('name', ['admin', 'petugas']);
            })->get();
            
            Mail::to($admins)->send(new NewReplyNotification($pengaduan));

            return back()->with('success', 'Balasan berhasil dikirim.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal mengirim balasan dari user: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim balasan. Silakan coba lagi.');
        }
    }

    public function rate(Request $request, Pengaduan $pengaduan)
    {
        // if ($pengaduan->user_id !== Auth::id()) {
        //     abort(403);
        // }

        if ($pengaduan->status->name !== 'selesai') {
            return back()->with('error', 'Rating hanya bisa diberikan pada pengaduan yang sudah selesai.');
        }

        if ($pengaduan->rating !== null) {
            return back()->with('error', 'Pengaduan ini sudah pernah diberikan rating.');
        }
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $pengaduan->update([
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return back()->with('success', 'Rating dan komentar berhasil disimpan.');
    }
}