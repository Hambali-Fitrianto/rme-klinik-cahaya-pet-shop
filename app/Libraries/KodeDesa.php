<?php

namespace App\Libraries;

use App\Models\MstDesa;

class KodeDesa {
    public function generateKode($params){
        $kode_kecamatan = $params;
        $data_desa = MstDesa::selectRaw('RIGHT(kode_desa::text,3) AS kode_desa')->where('kode_kecamatan',$kode_kecamatan)->orderBy('kode_desa','desc')->first();
        if($data_desa){
            $no_reff = $data_desa->kode_desa+1;
        }else{
            $no_reff = 0;
        }
        $create_kode_desa = str_pad($no_reff, 3, "0", STR_PAD_LEFT);
        $kode_desa = $kode_kecamatan.$create_kode_desa;
        return $kode_desa;
    }
}
