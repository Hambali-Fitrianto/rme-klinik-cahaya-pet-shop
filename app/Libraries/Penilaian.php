<?php

namespace App\Libraries;

use App\Models\PenilaianSoal;

class Penilaian {
    public static function simpanPenilaian($params)
    {
        $simpanJawaban = '';
        if($params->urutan_pengamat == 1){
            foreach($params->all() as $paramKey => $paramJawaban){
                if(!is_string($paramKey)){
                    if($paramKey !== 0){
                        // echo nl2br($paramKey.' = '.$paramJawaban."\n");
                        $simpanJawaban = PenilaianSoal::where('id_penilaian_soal',$paramKey)->update([
                            'jawaban' => $paramJawaban
                        ]);
                    }
                }
            }
        }else{
            foreach($params->all() as $paramKey => $paramJawaban){
                if(!is_string($paramKey)){
                    if($paramKey !== 0){
                        // echo nl2br($paramKey.' = '.$paramJawaban."\n");
                        $simpanJawaban = PenilaianSoal::where('id_penilaian_soal',$paramKey)->update([
                            'jawaban_pengamat_2' => $paramJawaban
                        ]);
                    }
                }
            }
        }

        return $simpanJawaban??false;
    }
}
