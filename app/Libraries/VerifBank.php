<?php

namespace App\Libraries;

use App\Models\Kader;
use Illuminate\Support\Facades\DB;

class VerifBank
{
    public function checkBank($norek)
    {
        DB::beginTransaction();
        $kader = Kader::where('rek_bank',$norek)->first();
        $kader->verif_bank = 1;
        $saveKader = $kader->save();
        if($saveKader){
            DB::commit();
            return ['code' => 200, 'message' => 'No. Rekening Kader terverifikasi'];
        }else{
            DB::rollBack();
            return ['code' => 500, 'message' => 'Gagal memverifikasi No. Rekening Kader'];
        }
    }
}
