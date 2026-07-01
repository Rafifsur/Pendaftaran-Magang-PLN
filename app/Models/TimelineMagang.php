<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimelineMagang extends Model
{
    use HasFactory;

    protected $table = 'timeline_magang';

    public $timestamps = false;

    protected $fillable = [
        'tahap',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'tanggal_dibuat',
        'tanggal_diperbarui',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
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

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('tanggal_mulai', '<=', now())
                    ->where('tanggal_selesai', '>=', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_mulai', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('tanggal_selesai', '<', now());
    }
}
