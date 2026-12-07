<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TiangModel extends Model
{
    protected $table = 'tiang';
    protected $primaryKey = 'kode_tiang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_tiang',
        'wilayah',
        'kode_wilayah',
        'kecamatan',
        'kelurahan',
        'deskripsi_tiang',
        'foto_tiang_1',
        'foto_tiang_2',
        'foto_tiang_3',
        'foto_tiang_4',
        'foto_tiang_5',
        'latitude',
        'longitude',
        'nama_petugas',
        'status',
    ];
}
