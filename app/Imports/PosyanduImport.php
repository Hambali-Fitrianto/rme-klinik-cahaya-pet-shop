<?php

namespace App\Imports;

use App\Models\Posyandu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PosyanduImport implements ToCollection,WithHeadingRow{

    private $puskesmas_id;

    public function __construct($puskesmas_id)
    {
        $this->puskesmas_id = $puskesmas_id;
    }

	public function collection(Collection $rows){
		foreach ($rows as $row){

			$cekPosyandu = Posyandu::where(
                DB::raw('lower(nama_posyandu)'),
                'like',
                '%'.strtolower($row['nama_posyandu']).'%'
            )->
            where('id_puskesmas',$this->puskesmas_id)->first();

			if (empty($cekPosyandu)) {
			 	Posyandu::create([
	                'nama_posyandu' => ($row['nama_posyandu']=="null" || empty($row['nama_posyandu']))
                        ? 'TANPA NAMA'
                        : $row['nama_posyandu'],
	                'telp_posyandu' => ($row['telp_posyandu']=="null" || empty($row['telp_posyandu']))
                        ? '0'
                        : $row['telp_posyandu'],
	                'alamat_posyandu' => ($row['alamat_posyandu']=="null" || empty($row['alamat_posyandu']))
                        ? null
                        : $row['alamat_posyandu'],
                    'kode_desa' => ($row['desa_alamat_posyandu']=="null" || empty($row['desa_alamat_posyandu']))
                        ? null
                        : $row['desa_alamat_posyandu'],
	                'id_puskesmas' => (int)$this->puskesmas_id,
	            ]);
			}else{
				$cekPosyandu->nama_posyandu = ($row['nama_posyandu']=="null" || empty($row['nama_posyandu']))
                    ? 'TANPA NAMA'
                    : $row['nama_posyandu'];
				$cekPosyandu->telp_posyandu = ($row['telp_posyandu']=="null" || empty($row['telp_posyandu']))
                    ? '0'
                    : $row['telp_posyandu'];
				$cekPosyandu->alamat_posyandu = ($row['alamat_posyandu']=="null" || empty($row['alamat_posyandu']))
                    ? ''
                    : $row['alamat_posyandu'];
				$cekPosyandu->kode_desa = ($row['desa_alamat_posyandu']=="null" || empty($row['desa_alamat_posyandu']))
                    ? ''
                    : $row['desa_alamat_posyandu'];
				$cekPosyandu->id_puskesmas =  (int)$this->puskesmas_id;
				$cekPosyandu->save();
			}

		}
	}

	public function headingRow(): int
	{
		return 1;
	}
}
