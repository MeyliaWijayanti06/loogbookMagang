<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Logbook extends Model
{

    protected $primaryKey = 'uuid';

    use HasUuids;

    protected $keyType = 'string';

    protected $fillable = [
        'uuid',
        'deskripsi',
        'status',
        'waktu_mulai',
        'waktu_selesai',
        'user_id',
        'foto',
        'Approval',
    ];
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    protected static function booted()
    {
        static::deleting(function ($post) {
            if ($post->foto) {
                Storage::disk('public')->delete($post->foto);
            }
        });

        static::updating(function ($post) {
            if ($post->isDirty('foto')) {
                $original = $post->getOriginal('foto');
                if ($original) {
                    Storage::disk('public')->delete($original);
                }
            }
        });
    }
}
