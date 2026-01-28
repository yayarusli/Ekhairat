<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggungan extends Model
{
    use HasFactory;

    protected $table = 'tanggungan'; // nama table kau

    protected $fillable = [
        'user_id',
        'nama',
        'ic_number',
        'hubungan',
        'jantina',
        'oku',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tuntutan()
    {
        return $this->hasMany(
            TuntutanKhairat::class,
            'ahli_id', // ✅ FK sebenar dalam table tuntutan_khairat
            'id'
        );
    }

}
