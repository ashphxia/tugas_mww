<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class data_pendaftar extends Model
{
    protected $table = 'data_pendaftar';
    protected $fillable = [
        'email',
        'ruangan',
        'gelombang',
        'status',   
        'jalur',
        'Pilihan1',
        'Pilihan2',
        'Pilihan3',
        'confirmed',
        'pembayaran'];

    public function pembayaran()
{
    return $this->hasOne(pembayaran::class, 'id_daftar');
}
}
