<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPengumuman extends Model
{
    use HasFactory;

    protected $table = 'hasil_pengumuman';

    protected $fillable = [
        'pendaftaran_id',
        'status_akhir',
        'catatan_tambahan',
    ];

    // Relationships
    public function pendaftaranMagang()
    {
        return $this->belongsTo(PendaftaranMagang::class, 'pendaftaran_id');
    }

    // Scopes
    public function scopeDiterima($query)
    {
        return $query->where('status_akhir', 'Diterima');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status_akhir', 'Ditolak');
    }
}
