<?php

namespace App\Imports;

use Async;
use App\Models\MstDesa;
use App\Models\Puskesmas;
use App\Models\MstKecamatan;
use App\Models\DesaPuskesmas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DesaPusSyncImport implements ToCollection,WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        $dataBaru = [];
        $dataGagal = [];
        foreach($collection as $key => $row){

            $kec = str_replace(' ','',strtolower($row['kecamatan']));
            $cleaned_namaKec = preg_replace('/[^a-zA-Z\s]/', '', $kec);
            $split_charactersKec = str_split($cleaned_namaKec);
            $with_percentKec = "'%".implode('%', $split_charactersKec)."%'";
            $cekKec = MstKecamatan::whereRaw("lower(nama_kecamatan) like $with_percentKec")->first();

            $pus = str_replace(' ','',strtolower($row['puskesmas']));
            $cleaned_namaPus = preg_replace('/[^a-zA-Z0-9\s]/', '', $pus);
            $split_charactersPus = str_split($cleaned_namaPus);
            $with_percentPus = "'%".implode('%', $split_charactersPus)."%'";
            $cekPus = Puskesmas::whereRaw("lower(nama_puskesmas) like $with_percentPus")->first();

            $des = str_replace(' ','',strtolower($row['desa']));
            $cleaned_namaDes = preg_replace('/[^a-zA-Z\s]/', '', $des);
            $split_charactersDes = str_split($cleaned_namaDes);
            $with_percentDes = "'%".implode('%', $split_charactersDes)."%'";
            $cekDes = MstDesa::whereRaw("lower(nama_desa) like $with_percentDes")->first();


            if(!empty($cekKec)){
                $dataBaru[$key]['no'] = $row['no'];
                $dataBaru[$key]['kecamatan'] = $cekKec->kode_kecamatan;
                if(!empty($cekPus)){
                    $dataBaru[$key]['puskesmas'] = $cekPus->id_puskesmas;
                    if(!empty($cekDes)){
                        $dataBaru[$key]['desa'] = $cekDes->kode_desa;
                    }else{
                        $dataGagal[$key]['no'] = $row['no'];
                        $dataGagal[$key]['desa'] = $row['desa'];
                    }
                }else{
                    $dataGagal[$key]['no'] = $row['no'];
                    $dataGagal[$key]['puskesmas'] = $row['puskesmas'];
                }
            }else{
                $dataGagal[$key]['no'] = $row['no'];
                $dataGagal[$key]['kecamatan'] = $row['kecamatan'];
            }
        }
        // $data = [
        //     'dataBaru' => $dataBaru,
        //     'dataGagal' => $dataGagal,
        // ];
        $dataBaru = collect($dataBaru);
        $dataPusKec = $dataBaru->map(function($q){
            return collect($q)->only('kecamatan','puskesmas')->all();
        })->groupBy('puskesmas')->map(function($group) {
            return $group->first();
        })->values();

        $updatedPus = [];
        $sameDataPus = [];

        $addNewDesPus = [];
        // DB::beginTransaction();
        // $deleteDesaPuskesmas = DesaPuskesmas::truncate();
        // if($deleteDesaPuskesmas){
            // DB::commit();
            foreach($dataPusKec as $keyPus => $itemPus){
                //puskesmas
                $puskesmas = Puskesmas::where('id_puskesmas',$itemPus['puskesmas'])->first();
                if($puskesmas->kode_kecamatan != $itemPus['kecamatan']){
                    DB::beginTransaction();
                    $puskesmas->kode_kecamatan = $itemPus['kecamatan'];
                    $savePus = $puskesmas->save();

                    if($savePus){
                        DB::commit();
                        $updatedPus[$keyPus]['id_puskesmas'] = $puskesmas->id_puskesmas;
                        $updatedPus[$keyPus]['kode_kecamatan'] = $puskesmas->kode_kecamatan;
                    }else{
                        DB::rollBack();
                    }
                }else{
                    $sameDataPus[$keyPus]['id_puskesmas'] = $puskesmas->id_puskesmas;
                    $sameDataPus[$keyPus]['kode_kecamatan'] = $puskesmas->kode_kecamatan;
                }

                //desa puskesmas
                $dataDesaByPus = $dataBaru->where('puskesmas',$itemPus['puskesmas'])->all();
                foreach($dataDesaByPus as $keyDataDesaByPus => $itemDataDesaByPus){
                    DB::beginTransaction();
                    $desaPuskesmas = new DesaPuskesmas();
                    $desaPuskesmas->puskesmas_id = $itemDataDesaByPus['puskesmas'];
                    $desaPuskesmas->kode_desa = $itemDataDesaByPus['desa'];
                    $saveDesPus = $desaPuskesmas->save();

                    if($saveDesPus){
                        DB::commit();
                        $addNewDesPus[$keyDataDesaByPus]['puskesmas_id'] = $desaPuskesmas->puskesmas_id;
                        $addNewDesPus[$keyDataDesaByPus]['kode_desa'] = $desaPuskesmas->kode_desa;
                    }else{
                        DB::rollBack();
                    }
                }
            }
        // }else{
        //     DB::rollBack();
        // }

        $data = [
            'puskesmasKecamatan' => [
                'updatedPus' => $updatedPus,
                'sameDataPus' => $sameDataPus,
            ],
            'desaPuskesmas' => [
                'addNewDesPus' => $addNewDesPus,
            ],
        ];
        Log::info(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public function headingRow(): int
	{
		return 1;
	}
}
