<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'kode_tugas', 'judul', 'deskripsi', 'lokasi',
        'prioritas', 'status', 'admin_id', 'teknisi_id',
        'deadline', 'mulai_at', 'selesai_at',
        'lampiran', 'catatan_admin', 'catatan_teknisi',
    ];

    protected $casts = [
        'deadline'   => 'date',
        'mulai_at'   => 'datetime',
        'selesai_at' => 'datetime',
    ];

    // Auto-generate kode tugas
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tugas) {
            $year  = now()->format('Y');
            $count = self::whereYear('created_at', $year)->count() + 1;
            $tugas->kode_tugas = 'TGS-' . $year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        });
    }

    // Relasi
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatTugas::class)->latest();
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByTeknisi($query, $teknisiId)
    {
        return $query->where('teknisi_id', $teknisiId);
    }

    // Helpers
    public function getBadgePrioritasAttribute(): string
    {
        return match ($this->prioritas) {
            'rendah' => 'bg-gray-100 text-gray-700',
            'sedang' => 'bg-blue-100 text-blue-700',
            'tinggi' => 'bg-orange-100 text-orange-700',
            'urgent' => 'bg-red-100 text-red-700',
            default  => '',
        };
    }

    public function getBadgeStatusAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'bg-yellow-100 text-yellow-700',
            'in_progress' => 'bg-blue-100 text-blue-700',
            'selesai'     => 'bg-green-100 text-green-700',
            'ditolak'     => 'bg-red-100 text-red-700',
            default       => '',
        };
    }

    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'Pending',
            'in_progress' => 'In Progress',
            'selesai'     => 'Selesai',
            'ditolak'     => 'Ditolak',
            default       => $this->status,
        };
    }

    public function isOverdue(): bool
    {
        return $this->deadline && $this->deadline->isPast() && $this->status !== 'selesai';
    }
}
