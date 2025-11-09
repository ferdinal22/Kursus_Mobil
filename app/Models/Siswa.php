<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_lengkap','no_hp','email','alamat','jenis_kelamin','tanggal_lahir','paket_kursus'
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'siswa_id');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'siswa_id');
    }
}
