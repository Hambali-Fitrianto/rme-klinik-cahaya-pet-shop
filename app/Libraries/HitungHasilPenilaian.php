<?php

namespace App\Libraries;

use App\Models\Penilaian;
use App\Models\ItemKompetensi;
use App\Models\PengamatPenilaian;
use Illuminate\Support\Facades\DB;
use App\Models\PengamatPenilaianKompetensi;
use App\Models\PengamatPenilaianKompetensiSegmen;

class HitungHasilPenilaian
{
    public static function hitungHasil($params)
    {
        $pengamatPenilaian = PengamatPenilaian::with('penilaian')->where('penilaian_id',$params->penilaian_id)->where('urutan_pengamat',$params->urutan_pengamat)->first();

        // $kompetensi = ItemKompetensi::with(['segmen.soal.penilaian_soal'])->whereHas('segmen.soal.penilaian_soal',function($q) use ($params) {
        //     $q->where('penilaian_id',$params->penilaian_id);
        // })->get();
        // $data['kompetensi'] = ItemKompetensi::with(['segmen' => function($q) use ($params) {
        //     $q->whereHas('soal')->with(['soal' => function($q) use ($params) {
        //         $q->whereHas('penilaian_soal')->with(['penilaian_soal' => function($q) use ($params){
        //             $q->where('penilaian_id',$params->penilaian_id);
        //         }]);
        //     }]);
        // }])->orderBy('id_item_kompetensi')->get();//berhasil
        $kompetensi = ItemKompetensi::with(['segmen.soal' => function($q) use ($params) {
            $q->whereHas('penilaian_soal')->with(['penilaian_soal' => function($q) use ($params){
                $q->where('penilaian_id',$params->penilaian_id);
            }]);
        }])->orderBy('id_item_kompetensi')->get();//berhasil
        // return $data['kompetensi'];

        #mendapatkan total jawaba tiap pengamat
        foreach ($kompetensi as &$itemKompetensi) {
            $totalJawabanKompetensiTrue = 0;
            $totalJawabanKompetensiFalse = 0;
            foreach ($itemKompetensi['segmen'] as $segmen) {
                $totalJawabanSegmenTrue = 0;
                $totalJawabanSegmenFalse = 0;
                foreach ($segmen['soal'] as $soal) {
                    #mengambil jumlah jawaban sesuai tiap segmen tiap kompetensi pengamat 1 atau 2
                    $jawaban = $params->urutan_pengamat == 1 ? $soal['penilaian_soal']['jawaban'] : $soal['penilaian_soal']['jawaban_pengamat_2'];
                    if ($jawaban === true) {
                        $totalJawabanKompetensiTrue++;
                        $totalJawabanSegmenTrue++;
                    } else {
                        $totalJawabanKompetensiFalse++;
                        $totalJawabanSegmenFalse++;
                    }
                }


                $segmen['jawaban_true'] = $totalJawabanSegmenTrue;
                $segmen['jawaban_false'] = $totalJawabanSegmenFalse;

                #simpan atay update nilai tiap segmen
                $pengamatPenilaianKompetensiSegmen = PengamatPenilaianKompetensiSegmen::where('pengamat_penilaian_id',$pengamatPenilaian->id_pengamat_penilaian)->where('item_kompetensi_id',$itemKompetensi->id_item_kompetensi)->where('segmen_id',$segmen->id_segmen)->first();
                if(empty($pengamatPenilaianKompetensiSegmen)){
                    $pengamatPenilaianKompetensiSegmen = new PengamatPenilaianKompetensiSegmen;

                    $pengamatPenilaianKompetensiSegmen->pengamat_penilaian_id = $pengamatPenilaian->id_pengamat_penilaian;
                    $pengamatPenilaianKompetensiSegmen->item_kompetensi_id = $itemKompetensi->id_item_kompetensi;
                    $pengamatPenilaianKompetensiSegmen->segmen_id = $segmen->id_segmen;
                }
                $pengamatPenilaianKompetensiSegmen->sub_nilai_true = $segmen['jawaban_true'];
                $pengamatPenilaianKompetensiSegmen->sub_nilai_false = $segmen['jawaban_false'];
                $pengamatPenilaianKompetensiSegmen->save();


            }
            $itemKompetensi['jawaban_true'] = $totalJawabanKompetensiTrue;
            $itemKompetensi['jawaban_false'] = $totalJawabanKompetensiFalse;

            #simpan atau update nilai tiap kompetensi
            $pengamatPenilaianKompetensi = PengamatPenilaianKompetensi::where('pengamat_penilaian_id',$pengamatPenilaian->id_pengamat_penilaian)->where('item_kompetensi_id',$itemKompetensi->id_item_kompetensi)->first();
            if(empty($pengamatPenilaianKompetensi)){
                $pengamatPenilaianKompetensi = new PengamatPenilaianKompetensi;

                $pengamatPenilaianKompetensi->pengamat_penilaian_id = $pengamatPenilaian->id_pengamat_penilaian;
                $pengamatPenilaianKompetensi->item_kompetensi_id = $itemKompetensi->id_item_kompetensi;
            }
            $pengamatPenilaianKompetensi->sub_nilai_true = $itemKompetensi['jawaban_true'];
            $pengamatPenilaianKompetensi->sub_nilai_false = $itemKompetensi['jawaban_false'];
            $pengamatPenilaianKompetensi->save();
        }
        #ambil total nial semua kompetensi
        $dataPengamatPenilaianKompetensi = PengamatPenilaianKompetensi::selectRaw('sum(sub_nilai_true) as nilai')->where('pengamat_penilaian_id',$pengamatPenilaian->id_pengamat_penilaian)->first();
        $totalNilaiKompetensi = $dataPengamatPenilaianKompetensi->nilai;

        #simpan total ke pengamat penilaian
        $pengamatPenilaian->nilai = $totalNilaiKompetensi;
        $pengamatPenilaian->save();
        // return $pengamatPenilaianKompetensi;

        //==============================
        #menentukan simpan total nilai
        $cekNilaiPengamatPenilaian = PengamatPenilaian::selectRaw('nilai')->where('penilaian_id',$params->penilaian_id)->get();
        $nilai=[];
        foreach($cekNilaiPengamatPenilaian as $itemCekNilaiPengamatPenilaian){
            if($itemCekNilaiPengamatPenilaian->nilai !== null){
                $nilai[] = $itemCekNilaiPengamatPenilaian->nilai;
            }
        }

        if(count($nilai) < 2){
            $penilaian = Penilaian::find($params->penilaian_id);
        }else{
            #hitung total penilaian dari pengamat 1 dan 2
            $dataPengamatPenilaian = PengamatPenilaian::selectRaw('sum(nilai) as total_nilai')->where('penilaian_id',$params->penilaian_id)->first();
            $total_nilai = $dataPengamatPenilaian->total_nilai;
            #simpan total nilai ke tabel penilaian
            $penilaian = Penilaian::find($params->penilaian_id);
            $penilaian->total_nilai = $total_nilai;
            $penilaian->save();
        }
        //==============================

        return $penilaian??false;
    }
}
