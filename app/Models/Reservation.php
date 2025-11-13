<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_personil',
        'perusahaan',
        'telepon',
        'email',
        'jumlah_personil',
        'tanggal_kunjungan',
        'waktu_kunjungan',
        'foto',
        'status'
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'waktu_kunjungan' => 'string'
    ];
}