<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $table = 'mitra';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'user_id',
        'nama_mitra',
        'alamat',
        'no_hp',
        'email',
        'bidang_usaha',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
