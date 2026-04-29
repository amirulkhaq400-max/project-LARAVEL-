<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatTugas extends Model
{
    protected $table = 'riwayat_tugas';

    protected $fillable = [
        'tugas_id', 'user_id', 'status_lama', 'status_baru', 'keterangan',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
