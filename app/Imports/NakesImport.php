<?php

namespace App\Imports;

use App\Models\Nakes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NakesImport implements ToCollection,WithHeadingRow{

    private $puskesmas_id;

    public function __construct($puskesmas_id)
    {
        $this->puskesmas_id = $puskesmas_id;
    }

	public function collection(Collection $rows){
		foreach ($rows as $row){

			$cekNakes = Nakes::where(
                DB::raw('lower(nama)'),
                'like',
                '%'.strtolower($row['nama']).'%'
            )->
            where('puskesmas_id',$this->puskesmas_id)->first();

			if (empty($cekNakes)) {
			 	Nakes::create([
	                'nama' => ($row['nama']=="null" || empty($row['nama']))
                        ? 'TANPA NAMA'
                        : $row['nama'],
	                'telp' => ($row['telp']=="null" || empty($row['telp']))
                        ? '0'
                        : $row['telp'],
	                'jenis_nakes' => ($row['jenis_nakes']=="null" || empty($row['jenis_nakes']))
                        ? null
                        : $row['jenis_nakes'],
	                'puskesmas_id' => (int)$this->puskesmas_id,
	            ]);
			}else{
				$cekNakes->nama = ($row['nama']=="null" || empty($row['nama']))
                    ? 'TANPA NAMA'
                    : $row['nama'];
				$cekNakes->telp = ($row['telp']=="null" || empty($row['telp']))
                    ? '0'
                    : $row['telp'];
				$cekNakes->jenis_nakes = ($row['jenis_nakes']=="null" || empty($row['jenis_nakes']))
                    ? ''
                    : $row['jenis_nakes'];
				$cekNakes->puskesmas_id =  (int)$this->puskesmas_id;
				$cekNakes->save();
			}

		}
	}

	public function headingRow(): int
	{
		return 1;
	}
}
