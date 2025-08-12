<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rajal extends Model
{
    use HasFactory;

    protected $table = 'rajal'; // Nama tabel di database

    // Menentukan primary key
    protected $primaryKey = 'id_rajal';

    // Menentukan tipe data primary key
    protected $keyType = 'int'; // atau 'bigint' jika menggunakan BIGINT

    // Menentukan bahwa primary key adalah auto-increment
    public $incrementing = true;

    // Menentukan apakah Eloquent mengelola timestamps
    public $timestamps = false; // Jika tidak ada created_at dan updated_at di tabel

    // Kolom yang bisa diisi secara mass-assignment
    protected $fillable = [
        'no_RM',
        'id_pendaftaran',
        'status_pasien',
        'nama_hewan',
        'nama_pemilik',
        'jenis_hewan',
        'jenis_kelamin',
        'no_telepon',
        'tanggal_masuk',
        'alamat',
        'keluhan',
        'jenis',
        'tindakan',
        'kebijakan',
    ];

    public function getTindakanListAttribute()
    {
        $ids = json_decode($this->tindakan, true) ?? [];
        return ObatTindakan::whereIn('id_obat_tindakan', $ids)->get();
    }
}
