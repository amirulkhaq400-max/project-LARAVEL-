<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'avatar',
        'role', 'status', 'keahlian', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Scopes
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeTeknisi($query)
    {
        return $query->where('role', 'teknisi');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Relasi
    public function tugasDibuat()
    {
        return $this->hasMany(Tugas::class, 'admin_id');
    }

    public function tugasDiterima()
    {
        return $this->hasMany(Tugas::class, 'teknisi_id');
    }

    public function riwayatTugas()
    {
        return $this->hasMany(RiwayatTugas::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function notifikasiUnread()
    {
        return $this->notifikasi()->where('is_read', false);
    }

    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeknisi(): bool
    {
        return $this->role === 'teknisi';
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=3b82f6&color=fff';
    }
}
