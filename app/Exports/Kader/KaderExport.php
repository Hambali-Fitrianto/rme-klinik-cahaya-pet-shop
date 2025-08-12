<?php

namespace App\Exports\Kader;

use App\Models\Kader;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithProperties;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class KaderExport implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithProperties
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $parameter;

    public function __construct($parameter)
    {
        $this->parameter = $parameter;
    }

    public function properties(): array
    {
        return [
            'title' => 'Data Kader',
        ];
    }
    public function collection()
    {
        ini_set('max_execution_time', 260);
        $data = Kader::select(
            DB::raw('ROW_NUMBER() OVER (ORDER BY id_kader) AS no'),
            'nik',
            'nama',
            'rek_bank',
        )
        ->with([
            'mst_desa',
            'mst_desa.mst_kecamatan',
            'mst_desa.sk_desa',
        ])
        ->when($this->parameter['id_puskesmas'] !== 'all',function($q){
            $q->where('puskesmas_id',$this->parameter['id_puskesmas']);
        })
        ->get();

        return $data;
    }

    public function startCell(): string
    {
        return 'A2';
    }
    public function headings(): array
    {
        return [
            ['Si Kado'],
            ['Data Kader'],
            [''],

            [
                'Puskesmas: '.$this->parameter['nama_puskesmas']
            ],
            [
                'No. SK: '.$this->parameter['filter_no_sk']
            ],

            [''],
            [
                'NO',
                'NIK',
                'NAMA KADER',
                'NO REKENING',
            ]
        ];
    }
    public function registerEvents(): array
    {
        ini_set('max_execution_time', 260);
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $query = Kader::with([
                    'mst_desa',
                    'mst_desa.mst_kecamatan',
                    'mst_desa.sk_desa'
                ])
                ->when($this->parameter['id_puskesmas'] !== 'all',function($q){
                    $q->where('puskesmas_id',$this->parameter['id_puskesmas']);
                })
                ->get();
                $count = count($query);
                $styleBorder = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ],
                    ],
                ];
                $styleCenterAlignHV = [
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ];
                $styleCenterAlignV = [
                    'alignment' => [
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ];
                $cellRange = 'A8:D8';
                $event->sheet->mergeCells('A2:D2');
                $event->sheet->mergeCells('A3:D3');
                $event->sheet->mergeCells('A4:D4');
                $event->sheet->mergeCells('A5:D5');
                $event->sheet->mergeCells('A6:D6');
                $event->sheet->getDelegate()->getStyle('A2:D2')->applyFromArray($styleCenterAlignHV);
                $event->sheet->getDelegate()->getStyle('A3:D3')->applyFromArray($styleCenterAlignHV);
                $event->sheet->getDelegate()->getStyle('A4:D4')->applyFromArray($styleCenterAlignHV);
                $event->sheet->getDelegate()->getStyle('A5:D5')->applyFromArray($styleCenterAlignHV);
                $event->sheet->getDelegate()->getStyle('A6:D6')->applyFromArray($styleCenterAlignHV);
                $event->sheet->getDelegate()->getStyle('B')->getNumberFormat()->setFormatCode('0');
                $event->sheet->getDelegate()->getStyle('A2:D2')->getFont()->setSize(14)->setBold(true);
                $event->sheet->getDelegate()->getStyle('A3:D3')->getFont()->setSize(14)->setBold(true);
                $event->sheet->getDelegate()->getStyle('A4:D4')->getFont()->setSize(12)->setBold(false);
                $event->sheet->getDelegate()->getStyle('A5:D5')->getFont()->setSize(12)->setBold(false);
                $event->sheet->getDelegate()->getStyle('A6:D6')->getFont()->setSize(12)->setBold(false);
                $event->sheet->getDelegate()->getStyle($cellRange)
                        ->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB('BDD7EE');
                for ($i = 9; $i <= $count + 8; $i++) {
                    $cellValueB = $event->sheet->getCell('B' . $i)->getValue();
                    $event->sheet->getCell('B' . $i)->setValueExplicit($cellValueB, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
                }
                $event->sheet->getDelegate()->getStyle($cellRange)->applyFromArray($styleCenterAlignHV);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(12)->setBold(true);
                $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(5);
                $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(25);
                $event->sheet->getDelegate()->getColumnDimension('C')->setWidth(40);
                $event->sheet->getDelegate()->getColumnDimension('D')->setWidth(30);
                for($i=8; $i<=$count+8; $i++){
                    $event->sheet->getStyle('A'.$i)->applyFromArray($styleBorder);
                    $event->sheet->getStyle('B'.$i)->applyFromArray($styleBorder);
                    $event->sheet->getStyle('C'.$i)->applyFromArray($styleBorder);
                    $event->sheet->getStyle('D'.$i)->applyFromArray($styleBorder);
                }
                for($i=9; $i<=$count+9; $i++){
                    $event->sheet->getStyle('A'.$i)->applyFromArray($styleCenterAlignHV);
                    $event->sheet->getStyle('B'.$i)->applyFromArray($styleCenterAlignHV);
                    $event->sheet->getStyle('C'.$i)->applyFromArray($styleCenterAlignHV);
                    $event->sheet->getStyle('D'.$i)->applyFromArray($styleCenterAlignHV);
                }
            },
        ];
    }
}
