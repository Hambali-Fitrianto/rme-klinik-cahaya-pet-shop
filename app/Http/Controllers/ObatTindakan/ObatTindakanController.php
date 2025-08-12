<?php

namespace App\Http\Controllers\ObatTindakan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\ObatTindakanService;
use App\Repositories\ObatTindakan\ObatTindakanRepositoryInterface;
use Yajra\DataTables\Facades\DataTables;

class ObatTindakanController extends Controller
{
    private $title;
    private $menu;
    private $submenu;
    private $service;
    private $repo;

    public function __construct(ObatTindakanService $service, ObatTindakanRepositoryInterface $repo)
    {
        $this->title = 'ObatTindakan';
        $this->menu = '';
        $this->submenu = '';
        $this->middleware('auth');
        $this->service = $service;
        $this->repo = $repo;
    }

    public function main(Request $request)
    {
        if ($request->ajax()) {
            $data = $this->repo->all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('kode_obat_tindakan', fn($row) => $row->kode_obat_tindakan)
                ->addColumn('nama_obat_tindakan', fn($row) => $row->nama_obat_tindakan)
                ->addColumn('exp_date', fn($row) => $row->exp_date)
                ->addColumn('harga', fn($row) => $row->harga)
                ->addColumn('aksi', function ($row) {
                    return '
                        <button type="button" class="btn btn-info" onclick="form_content(' . $row->id_obat_tindakan . ')"><i class="mdi mdi-square-edit-outline"></i></button>
                        <button type="button" class="btn btn-danger" onclick="delete_data(' . $row->id_obat_tindakan . ')"><i class="mdi mdi-delete-outline"></i></button>
                    ';
                })
                ->rawColumns(['aksi'])
                ->toJson();
        }

        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        $data['data'] = $data;

        return view('data-master.obat-tindakan.main', $data);
    }

    public function form(Request $request)
    {
        $data['title'] = empty($request->id) ? 'Tambah ' . $this->title : 'Edit ' . $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        $data['data'] = $request->id ? $this->repo->find($request->id) : null;

        $content = view('data-master.obat-tindakan.form', $data)->render();

        return response()->json([
            'title' => $data['title'],
            'menu' => $data['menu'],
            'submenu' => $data['submenu'],
            'data' => $data['data'],
            'content' => $content,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $result = $this->service->validateAndSave($request->all());

            if ($result['status'] === 'failed') {
                return response()->json([
                    'status' => 'failed',
                    'code' => $result['code'],
                    'message' => 'Gagal menyimpan data',
                    'message_validation' => $result['errors'],
                ]);
            }

            return response()->json([
                'status' => 'success',
                'code' => 200,
                'message' => 'Berhasil menyimpan data',
                'data' => $result['data'],
            ]);
        }
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $deleted = $this->repo->delete($request->id);
            if ($deleted) {
                return response()->json([
                    'status' => 'success',
                    'code' => 200,
                    'message' => 'Berhasil menghapus data',
                ]);
            } else {
                return response()->json([
                    'status' => 'failed',
                    'code' => 400,
                    'message' => 'Data tidak ditemukan',
                ]);
            }
        }
    }
}
