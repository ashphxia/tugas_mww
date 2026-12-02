<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class biodata extends Model
{
    protected $table = 'biodata';

    protected $fillable = [
        'email',
        'nama',
        'nik',
        'tanggal_lahir',
        'gender',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'agama',
        'nomor_hp',
        'confirmed'
    ];

    public function getIsCompleteAttribute(): bool
    {
        return !empty($this->nama)
            && !empty($this->nik)
            && !empty($this->tanggal_lahir)
            && !empty($this->gender)
            && !empty($this->alamat)
            && !empty($this->rt)
            && !empty($this->rw)
            && !empty($this->kelurahan)
            && !empty($this->kecamatan)
            && !empty($this->agama)
            && !empty($this->nomor_hp);
    }
}