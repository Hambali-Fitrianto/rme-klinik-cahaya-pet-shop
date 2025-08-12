<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObatTindakan extends Model
{
    use HasFactory;

    protected $table = 'obat_tindakan';
    protected $primaryKey = 'id_obat_tindakan';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'kode_obat_tindakan',
        'nama_obat_tindakan',
        'exp_date',
        'harga',
    ];
}
