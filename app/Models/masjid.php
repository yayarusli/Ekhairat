<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masjid extends Model
{
    protected $table = 'masjids';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'type',
        'negeri',
        'alamat',
        'alamat2',
        'poskod',
        'bandar',
        'kariah',
        'status',
    ];

    // =====================
    // RELATIONSHIPS
    // =====================

    // Masjid → ramai user (AJK + ahli kariah)
    public function users()
    {
        return $this->hasMany(User::class, 'masjid_id', 'id');
    }

    // Masjid → satu harga khairat
    public function hargaKhairat()
    {
        return $this->hasOne(HargaKhairat::class, 'masjid_id', 'id');
    }

    // Masjid → satu bank (atau tukar hasMany kalau nak banyak bank)
    public function bank()
    {
        return $this->hasOne(Bank::class, 'masjid_id', 'id');
    }
    public function ahliKariah()
    {
    return $this->hasMany(AhliKariah::class, 'masjid_id', 'id');
    }
}
