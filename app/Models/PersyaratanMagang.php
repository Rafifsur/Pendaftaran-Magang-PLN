<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersyaratanMagang extends Model
{
    use HasFactory;

    protected $table = 'persyaratan_magang';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_dibuat',
        'tanggal_diperbarui',
    ];

    protected $casts = [
        'tanggal_dibuat' => 'datetime',
        'tanggal_diperbarui' => 'datetime',
    ];

    // Auto update tanggal_diperbarui when saving
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->tanggal_diperbarui = now();
        });

        static::creating(function ($model) {
            $model->tanggal_dibuat = now();
            $model->tanggal_diperbarui = now();
        });
    }
}
