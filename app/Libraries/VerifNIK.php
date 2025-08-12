<?php

namespace App\Libraries;

use App\Models\Kader;
use Illuminate\Support\Facades\DB;

class VerifNIK
{
    public function checkNik($nik)
    {
        $cekNIK = PCare::peserta_jenis($nik);//,$id_puskesmas);
        $data = json_decode($cekNIK['metaData']);
        if($data->code == 200){
            DB::beginTransaction();
            $kader = Kader::where('nik',$nik)->first();
            $kader->verif_nik = 1;
            $saveKader = $kader->save();
            if($saveKader){
                DB::commit();
                return ['code' => 200, 'message' => 'NIK Kader terverifikasi'];
            }else{
                DB::rollBack();
                return ['code' => 500, 'message' => 'Gagal memverifikasi NIK Kader'];
            }
        }else{
            return ['code' => 400, 'message' => 'tidak ada data'];
        }
    }
}
