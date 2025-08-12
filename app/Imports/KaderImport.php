<?php

namespace App\Imports;

use DB,Auth;
use App\Models\Kader;
use App\Models\Puskesmas;
use App\Libraries\VerifNIK;
use App\Libraries\VerifBank;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class KaderImport implements ToCollection,WithHeadingRow{

    private $id_puskesmas;

    public function __construct($id_puskesmas)
    {
        $this->id_puskesmas = $id_puskesmas;
    }

	public function collection(Collection $rows){
		foreach ($rows as $row){

			$cekKader = Kader::where([
					['nik', $row['nik']],
					['puskesmas_id', (int)$this->id_puskesmas],
				])->first();

			if (empty($cekKader)) {
			 	Kader::create([
	                'nama' => ($row['nama']=="null" || empty($row['nama'])) ? 'TANPA NAMA':$row['nama'],
	                'nik' => ($row['nik']=="null" || empty($row['nik'])) ? '0':(int)$row['nik'],
	                'rek_bank' => ($row['rek_bank']=="null" || empty($row['rek_bank'])) ? '0':(int)$row['rek_bank'],
	                'nama_bank' => ($row['nama_bank']=="null" || empty($row['nama_bank'])) ? '-':$row['nama_bank'],
	                'puskesmas_id' => (int)$this->id_puskesmas,
	            ]);
                if($row['nik']!="null" || !empty($row['nik'])){
                    VerifNIK::checkNik($row['nik']);
                }
                if($row['rek_bank']!="null" || !empty($row['rek_bank'])){
                    VerifBank::checkBank($row['rek_bank']);
                }

			}else{
				$cekKader->nama = ($row['nama']=="null" || empty($row['nama'])) ? 'TANPA NAMA':$row['nama'];
				$cekKader->rek_bank = ($row['rek_bank']=="null" || empty($row['rek_bank'])) ? '0':(int)$row['rek_bank'];
				$cekKader->nama_bank = ($row['nama_bank']=="null" || empty($row['nama_bank'])) ? '':$row['nama_bank'];
				$cekKader->nik = ($row['nik']=="null" || empty($row['nik'])) ? '0':(int)$row['nik'];
				$cekKader->puskesmas_id =  (int)$this->id_puskesmas;
				$cekKader->save();
                if($row['nik']!="null" || !empty($row['nik'])){
                    VerifNIK::checkNik($row['nik']);
                }
                if($row['rek_bank']!="null" || !empty($row['rek_bank'])){
                    VerifBank::checkBank($row['rek_bank']);
                }
			}

		}
	}

	public function headingRow(): int
	{
		return 1;
	}
}
