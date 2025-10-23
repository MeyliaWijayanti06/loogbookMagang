<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'id',
        'user_id',
        'mentor_id',
        'dosen_id',
        'mitra_id',
        'nama',
        'no_hp',
        'jurusan',
        'fakultas',
        'alamat',
    ];

    public function mentor()
    {
        return $this->belongsTo(mentor::class, 'mentor_id');
    }

    public function dosen()
    {
        return $this->belongsTo(dosen::class, 'dosen_id');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
