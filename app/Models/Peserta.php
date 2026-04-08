<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';

    protected $fillable = [
        'nama',
        'tempatlahir',
        'tanggallahir',
        'agama',
        'alamat',
        'telepon',
        'jk',
        'hobi',
        'id_provinsi',
        'kabko_id',
        'foto'
    ];

    public $timestamps = false;

    // Relasi ke provinsi
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'id_provinsi', 'id_provinsi');
    }

    // Relasi ke kabko
    public function kabko()
    {
        return $this->belongsTo(Kabko::class, 'kabko_id', 'id');
    }
}