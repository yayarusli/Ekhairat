<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AhliKariah extends Model
{
    use HasFactory;

    protected $table = 'ahli_kariah';
    public $timestamps = false; // table hanya ada created_at

    protected $fillable = [
        'user_id',
        'masjid_id',
        'ic',
        'notel',
        'umur',
        'jantina',
        'alamat',
        'status',
        'membership_start',
        'membership_end',
    ];
    protected $dates = [
    'membership_start',
    'membership_end',
    ];

    public function masjid()
    {
    return $this->belongsTo(Masjid::class, 'masjid_id', 'id');
    }



    
}
