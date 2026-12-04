<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    protected $table = 'data';

    // Wajib ditambahkan agar Laravel tahu Primary Key Anda adalah 'kode' (String)
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
}