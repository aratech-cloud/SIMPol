<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPeriksa extends Model
{
    use HasFactory;

    protected $table = 'jadwal_periksa';

    protected $fillable = [
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'status',
    ];

    // Relasi dengan Dokter (Many-to-One)
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'id_dokter');
    }

    // Relasi dengan Poli (Many-to-One) - Ditambahkan
    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli');
    }

    // Relasi dengan DaftarPoli (One-to-Many)
    // Diubah ke bentuk tunggal untuk konsistensi
    public function daftarPoli()
    {
        return $this->hasMany(DaftarPoli::class, 'id_jadwal');
    }

    // Relasi dengan Periksa (One-to-Many)
    public function periksas()
    {
        return $this->hasMany(Periksa::class, 'id_jadwal');
    }
    
}