<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'masjid_id',
        'amount',
        'payment_method',
        'status',
        'resit_path',
        'remarks',
        'paid_at',
    ];

    public $timestamps = true;

    public function user() {
        return $this->belongsTo(User::class);
    }
}
