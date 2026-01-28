<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Tanggungan;

class TuntutanKhairat extends Model
{
    protected $table = 'tuntutan_khairat';

    protected $fillable = [
        'user_id',
        'ahli_id', // 👈 ID tanggungan
        'nama_ahli',
        'ic_ahli',
        'tarikh_meninggal',
        'nama_pewaris',
        'ic_pewaris',
        'hubungan',
        'telefon',
        'alamat',
        'nama_bank',
        'no_akaun',
        'nama_akaun',
        'status',
    ];

    public function tanggungan()
    {
        return $this->belongsTo(Tanggungan::class, 'ahli_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dokumen()
{
    return $this->hasOne(TuntutanDokumen::class, 'tuntutan_id');
}

 public function pembayaran()
    {
        return $this->hasMany(PembayaranKhairat::class, 'tuntutan_id');
    }


}
