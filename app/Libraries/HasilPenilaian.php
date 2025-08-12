<?php

namespace App\Libraries;

use App\Models\Penilaian;
use App\Libraries\Support;
use App\Models\ItemKompetensi;
use Illuminate\Support\Facades\DB;

class HasilPenilaian {
    public static function dataHasil($params)
    {
        // $data = [];
        $data['kader'] = Penilaian::with(['kader.mst_desa','kader.mst_kecamatan'])->where('kader_id',$params->id)->first();
        $data['penilaian_kader'] = Penilaian::with(['kader.mst_desa','kader.mst_kecamatan','pengamat_penilaian' => function($q) {
            $q->orderBy('urutan_pengamat','asc')->whereHas('nakes');
        }])->where('kader_id',$params->id)->get();
        if($data['penilaian_kader']){
            $new = [];
            foreach ($data['penilaian_kader'] as $keyPenilaian => $itemPenilaian) {
                // $itemPenilaian['kompetensi'] = ItemKompetensi::with(['segmen.soal.penilaian_soal'])->whereHas('segmen.soal.penilaian_soal',function($q) use ($itemPenilaian) {
                //     $q->where('penilaian_id',$itemPenilaian->id_penilaian);
                // })->orderBy('id_item_kompetensi')->get();
                // $data['kompetensi'] = ItemKompetensi::with(['segmen' => function($q) use ($itemPenilaian) {
                //     $q->whereHas('soal')->with(['soal' => function($q) use ($itemPenilaian) {
                //         $q->whereHas('penilaian_soal')->with(['penilaian_soal' => function($q) use ($itemPenilaian){
                //             $q->where('penilaian_id',$itemPenilaian->penilaian_id);
                //         }]);
                //     }]);
                // }])->orderBy('id_item_kompetensi')->get();//berhasil
                $itemPenilaian['kompetensi'] = ItemKompetensi::with(['segmen.soal' => function($q) use ($itemPenilaian) {
                    $q->whereHas('penilaian_soal')->with(['penilaian_soal' => function($q) use ($itemPenilaian){
                        $q->where('penilaian_id',$itemPenilaian->id_penilaian);
                    }]);
                }])->orderBy('id_item_kompetensi')->get();//berhasil
                // return $data['kompetensi'];

                $dataHasilAsessment = DB::table('vhasil_asessment_segmen')->where('penilaian_id',$itemPenilaian->id_penilaian)->get();
                $hasil_asessment_kompetensi = [];
                foreach ($itemPenilaian['kompetensi'] as $itemKompetensi) {
                    // $jumlahLulus = 0;
                    // foreach($dataHasilAsessment as $itemHasilAsessment){
                    //     if($itemHasilAsessment->item_kompetensi_id == $itemKompetensi->id_item_kompetensi && $itemHasilAsessment->status == 'LULUS'){
                    //         $jumlahLulus++;
                    //     }
                    // }
                    // $itemKompetensi['jumlahLulus'] = $jumlahLulus;

                    // if($itemKompetensi->id_item_kompetensi != 3){
                    //     if($itemPenilaian->total_nilai != null){
                    //         if($jumlahLulus >= 2){
                    //             $itemKompetensi['status_kompetensi'] = 'LULUS';
                    //             $hasil_asessment_kompetensi[] = $itemKompetensi->id_item_kompetensi;
                    //         }else{
                    //             $itemKompetensi['status_kompetensi'] = 'GAGAL';
                    //         }
                    //     }else{
                    //         $itemKompetensi['status_kompetensi'] = 'MENUNGGU';
                    //     }
                    // }else{
                    //     if($itemPenilaian->total_nilai != null){
                    //         $itemKompetensi['status_kompetensi'] = 'LULUS';
                    //         $hasil_asessment_kompetensi[] = $itemKompetensi->id_item_kompetensi;
                    //     }else{
                    //         $itemKompetensi['status_kompetensi'] = 'MENUNGGU';
                    //     }
                    // }

                    $jumlahLulus = 0;
                    foreach($dataHasilAsessment as $itemHasilAsessment){
                        if($itemHasilAsessment->item_kompetensi_id == $itemKompetensi->id_item_kompetensi && $itemHasilAsessment->status == 'LULUS'){
                            $jumlahLulus++;
                        }
                    }
                    $itemKompetensi['jumlahLulus'] = $jumlahLulus;
                    $itemKompetensi['jumlahSegmen'] = count($itemKompetensi['segmen']);
                    if($itemPenilaian->total_nilai != null){
                        if($jumlahLulus == count($itemKompetensi['segmen'])){
                            $itemKompetensi['status_kompetensi'] = 'LULUS';
                            $hasil_asessment_kompetensi[] = $itemKompetensi->id_item_kompetensi;
                        }else{
                            $itemKompetensi['status_kompetensi'] = 'GAGAL';
                        }
                    }else{
                        $itemKompetensi['status_kompetensi'] = 'MENUNGGU';
                    }
                }

                $urutan_hasil_asessment = [];
                foreach($itemPenilaian['kompetensi'] as $itemKomp){
                    if($itemKomp->no_urut == 1){
                        $urutan_hasil_asessment[0]['no_urut'] = $itemKomp->no_urut;
                        $urutan_hasil_asessment[0]['warna'] = $itemKomp->warna;
                        $urutan_hasil_asessment[0]['status_kompetensi'] = $itemKomp->status_kompetensi;
                    }
                    if($itemKomp->no_urut == 2){
                        $urutan_hasil_asessment[1]['no_urut'] = $itemKomp->no_urut;
                        $urutan_hasil_asessment[1]['warna'] = $itemKomp->warna;
                        $urutan_hasil_asessment[1]['status_kompetensi'] = $itemKomp->status_kompetensi;
                    }
                    if($itemKomp->no_urut == 3){
                        $urutan_hasil_asessment[2]['no_urut'] = $itemKomp->no_urut;
                        $urutan_hasil_asessment[2]['warna'] = $itemKomp->warna;
                        $urutan_hasil_asessment[2]['status_kompetensi'] = $itemKomp->status_kompetensi;
                    }
                    if($itemKomp->no_urut == 4){
                        $urutan_hasil_asessment[3]['no_urut'] = $itemKomp->no_urut;
                        $urutan_hasil_asessment[3]['warna'] = $itemKomp->warna;
                        $urutan_hasil_asessment[3]['status_kompetensi'] = $itemKomp->status_kompetensi;
                    }
                    if($itemKomp->no_urut == 5){
                        $urutan_hasil_asessment[4]['no_urut'] = $itemKomp->no_urut;
                        $urutan_hasil_asessment[4]['warna'] = $itemKomp->warna;
                        $urutan_hasil_asessment[4]['status_kompetensi'] = $itemKomp->status_kompetensi;
                    }
                }

                $new = Support::array_sort($urutan_hasil_asessment, 'no_urut', SORT_ASC);
            }
            $data['urutan_hasil_asessment'] = $new;
        }
        return $data??false;
    }
}
