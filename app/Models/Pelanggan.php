<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $primaryKey = 'PelangganID';

    protected $fillable = [
        'NamaPelanggan',
        'Alamat',
        'NoTelepon',
    ];

    public $timestamps = true;
}
