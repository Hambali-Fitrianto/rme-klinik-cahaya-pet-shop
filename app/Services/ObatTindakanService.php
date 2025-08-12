<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Repositories\ObatTindakan\ObatTindakanRepositoryInterface;

class ObatTindakanService
{
    protected $repo;

    public function __construct(ObatTindakanRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function validateAndSave(array $input)
    {
        $rules = [
            'kode_obat_tindakan' => [
                'required',
                Rule::unique('obat_tindakan', 'kode_obat_tindakan')->ignore($input['id_obat_tindakan'] ?? null, 'id_obat_tindakan'),
            ],
            'nama_obat_tindakan' => 'required|string',
            'exp_date' => 'nullable|date',
            'harga' => 'required|string',
        ];

        $messages = [
            'kode_obat_tindakan.required' => 'Kode obat tindakan wajib diisi.',
            'kode_obat_tindakan.unique' => 'Kode obat tindakan sudah digunakan.',
            'nama_obat_tindakan.required' => 'Nama obat/tindakan wajib diisi.',
            'exp_date.date' => 'Tanggal kadaluarsa harus berupa tanggal yang valid.',
            'harga.required' => 'Harga wajib diisi.',
        ];

        $validator = Validator::make($input, $rules, $messages);

        if ($validator->fails()) {
            return [
                'status' => 'failed',
                'code' => 400,
                'errors' => $validator->errors()
            ];
        }

        $hargaClean = str_replace(['Rp', '.', ',', ',-', ' '], '', $input['harga']);
        $input['harga'] = floatval($hargaClean);

        $data = $this->repo->save($input, $input['id_obat_tindakan'] ?? null);

        return [
            'status' => 'success',
            'code' => 200,
            'data' => $data
        ];
    }
}
