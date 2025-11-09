<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instruktur extends Model
{
    use HasFactory;
    protected $fillable = ['nama','no_hp','email','alamat','pengalaman_tahun','status'];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'instruktur_id');
    }
}
