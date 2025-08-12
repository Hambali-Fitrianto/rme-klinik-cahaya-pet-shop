<?php

namespace App\Repositories\ObatTindakan;

use App\Models\ObatTindakan;

class ObatTindakanRepository implements ObatTindakanRepositoryInterface
{
    public function all()
    {
        return ObatTindakan::orderBy('created_at', 'desc')->get();
    }

    public function find($id)
    {
        return ObatTindakan::find($id);
    }

    public function save(array $data, $id = null)
    {
        $model = $id ? ObatTindakan::find($id) : new ObatTindakan;
        $model->fill($data);
        $model->save();
        return $model;
    }

    public function delete($id)
    {
        $data = ObatTindakan::find($id);
        if ($data) {
            $data->delete();
            return true;
        }
        return false;
    }
}
