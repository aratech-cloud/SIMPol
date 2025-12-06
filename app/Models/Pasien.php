<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pasien extends Authenticatable
{
    use Notifiable;

    protected $table = 'pasien';
    
    protected $fillable = [
        'nama', 'alamat', 'no_ktp', 'no_hp', 'no_rm'
    ];

    protected $guarded = [];

    // Boot method untuk generate no_rm otomatis
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pasien) {
            if (!$pasien->no_rm) {
                // Ambil pasien terakhir berdasarkan urutan
                $latest = self::latest()->first();
                $noUrut = 1;

                // Jika ada pasien sebelumnya, ambil nomor urut terakhir dan increment
                if ($latest) {
                    $lastNoRm = $latest->no_rm;
                    $lastNumber = (int) substr($lastNoRm, -3);
                    $noUrut = $lastNumber + 1;
                }

                // Format no_rm menjadi YYYMM-XXX (misalnya: 202506-003)
                $pasien->no_rm = date('Ym') . '-' . str_pad($noUrut, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
