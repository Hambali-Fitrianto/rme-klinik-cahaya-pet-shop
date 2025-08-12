<?php

namespace App\Repositories\ObatTindakan;

interface ObatTindakanRepositoryInterface
{
    public function all();
    public function find($id);
    public function save(array $data, $id = null);
    public function delete($id);
}
