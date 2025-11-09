<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $table = 'jadwal_kursus';
    protected $fillable = [
        'siswa_id','instruktur_id','mobil_id','tanggal_latihan','jam_mulai','jam_selesai','status'
    ];

    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function instruktur() { return $this->belongsTo(Instruktur::class); }
    public function mobil() { return $this->belongsTo(Mobil::class); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'jadwal_id'); }
}
