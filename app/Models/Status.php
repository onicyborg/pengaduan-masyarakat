<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
