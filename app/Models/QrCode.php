<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $fillable = [
        'jenis_qr',
        'isi_qr',
        'hasil_qr',
    ];
}