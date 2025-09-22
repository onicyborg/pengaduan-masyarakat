<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TicketAttachment extends Model
{
    protected $fillable = [
        'ticket_id',
        'filename', 
        'file_path',
        'mime_type'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function getUrlAttribute()
    {
        return Storage::disk('public')->url($this->file_path);
        
    }

    public function fileExists()
    {
        return Storage::disk('public')->exists($this->file_path);
    }

    public function getFileSizeAttribute()
    {
        if ($this->fileExists()) {
            $bytes = Storage::disk('public')->size($this->file_path);
            return $this->formatBytes($bytes);
        }
        return 'File tidak ditemukan';
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}