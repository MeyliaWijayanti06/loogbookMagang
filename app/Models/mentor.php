<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $table = 'mentor';

    protected $fillable = [
        'id',
        'user_id',
        'mitra_id',
        'nama',
        'email',
        'no_hp',
        'jabatan',
        'bidang_keahlian',
        'alamat',
    ];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
