<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranMagang extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_magang';

     protected $fillable = [
        'user_id',
        'nama_lengkap',
        'email',
        'nomor_hp',
        'institusi',
        'jurusan',
        'surat_pengantar_kp',
        'kartu_identitas',
        'cv',
        'tanggal_masuk',
        'tanggal_keluar',
        'status_permohonan',  
        'keterangan_admin',   
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
        'tanggal_pengajuan' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasilPengumuman()
    {
        return $this->hasOne(HasilPengumuman::class, 'pendaftaran_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_permohonan', 'Pending');
    }

    public function scopeProses($query)
    {
        return $query->where('status_permohonan', 'Proses');
    }

    public function scopeDiterima($query)
    {
        return $query->where('status_permohonan', 'Diterima');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status_permohonan', 'Ditolak');
    }
}
