<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'id',
        'nama',
        'user_id',
        'no_hp',
        'nip',
        'alamat',
        'jabatan',
        'bidang_keahlian',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
