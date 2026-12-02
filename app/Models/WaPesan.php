<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaPesan extends Model
{
    protected $fillable = ['anggota_id', 'user_id', 'nomor', 'pesan', 'berhasil', 'respon'];

    protected function casts(): array
    {
        return ['berhasil' => 'boolean'];
    }
}