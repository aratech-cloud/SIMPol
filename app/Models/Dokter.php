<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Authenticatable
{
    use HasFactory;

    protected $table = 'dokter';
    protected $fillable = ['nama', 'alamat', 'no_hp', 'id_poli'];
    
    // Tambahkan guard untuk dokter
    protected $guard = 'dokter';

    /**
     * Relasi Dokter dengan Poli (Many-to-One)
     */
    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli');
    }

    /**
     * Override method untuk authentication tanpa password
     */
    public function getAuthPassword()
    {
        return null; // Karena kita menggunakan nama dan alamat untuk login
    }

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'id'; // Kolom yang digunakan sebagai identifier
    }

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifier()
    {
        return $this->getKey();
    }
    public function jadwals()
{
    return $this->hasMany(JadwalPeriksa::class, 'id_dokter');
}

}