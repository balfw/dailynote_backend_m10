<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $table = 'catatan';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'kategori',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
