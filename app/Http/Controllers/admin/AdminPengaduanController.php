<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Status;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\PengaduanStatusUpdated;
use App\Mail\PengaduanReplied;
use App\Models\TicketAttachment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminPengaduanController extends Controller
{
    public function index()
    {
        $statuses = Status::with(['pengaduans.user'])->get();
        return view('admin.pengaduan.index', compact('statuses'));
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user.role', 'status', 'tickets.user', 'attachments']);
        $statuses = Status::all();
        return view('admin.pengaduan.show', compact('pengaduan', 'statuses'));
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);
    
        DB::beginTransaction();
    
        try {
            $oldStatus = $pengaduan->status->name;
            $newStatusName = Status::find($request->status_id)->name;
    
            // Update status pengaduan di database
            $pengaduan->update(['status_id' => $request->status_id]);
            
            // RELOAD model pengaduan untuk mendapatkan data terbaru
            $pengaduan->refresh();
    
            Ticket::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => Auth::id(),
                'message' => "Status pengaduan diubah dari '{$oldStatus}' menjadi '{$newStatusName}'",
                'type' => 'status_update',
            ]);
    
            DB::commit();
    
            // Sekarang objek $pengaduan sudah berisi data status terbaru
            Mail::to($pengaduan->user->email)->send(new PengaduanStatusUpdated($pengaduan));
    
            return back()->with('success', 'Status pengaduan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status pengaduan.');
        }
    }

    public function reply(Request $request, Pengaduan $pengaduan)
    {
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
            
            Mail::to($pengaduan->user->email)->send(new PengaduanReplied($pengaduan));
            
            return back()->with('success', 'Balasan berhasil dikirim.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal mengirim balasan: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim balasan. Silakan coba lagi.');
        }
    }
}
