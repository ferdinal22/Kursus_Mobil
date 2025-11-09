<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;
    protected $fillable = ['plat_nomor','merek','model','tahun','transmisi','status'];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'mobil_id');
    }
}
