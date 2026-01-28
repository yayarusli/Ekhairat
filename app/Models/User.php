<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'ic_number',
        'tarikh_lahir',
        'umur',
        'jantina',
        'bangsa',
        'statususer',
        'alamat',
        'telefon_rumah',
        'telefon_pejabat',
        'telefon_bimbit',
        'email',
        'password',
        'masjid_id',
        'agree_terms',
        'role',
        'status',
        'membership_start',
        'membership_end',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tarikh_lahir' => 'date',
        'agree_terms' => 'boolean',
    ];

    protected $dates = [
    'membership_start',
    'membership_end',
];


    public function waris()
{
    return $this->hasMany(Waris::class);
}

public function tanggungan()
{
    return $this->hasMany(Tanggungan::class, 'user_id', 'id');
}


public function payments()
{
    return $this->hasMany(\App\Models\Payment::class, 'user_id');
}

public function tuntutan()
{
    return $this->hasMany(TuntutanKhairat::class, 'user_id');
}

// User.php
public function masjidDetail()
{
    return $this->belongsTo(Masjid::class, 'masjid_id', 'id');
}

public function masjid()
{
    return $this->belongsTo(Masjid::class);
}

public function ahliKariah()
{
return $this->hasOne(AhliKariah::class, 'user_id', 'id');
}


}
