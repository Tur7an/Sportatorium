<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';
    protected $fillable = [
        'nama_peminjam',
        'no_wa',
        'tanggal_pinjam',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'organisasi',
        'keperluan',
        'status',
        'catatan_tolak',
        'bukti_bayar',
        'harga_estimasi'
    ];
}
