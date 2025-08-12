<?php

namespace App\Http\Controllers\Tindakan;

use App\Models\Tindakan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TindakanController extends Controller
{
    private $title;
    private $menu;
    private $submenu;

    public function __construct()
    {
        $this->title = 'Tindakan';
        $this->menu = '';
        $this->submenu = '';
        $this->middleware('auth');
    }

    public function main(Request $request)
    {
        if ($request->ajax()) {
            $data = Tindakan::orderBy('created_at', 'desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_hewan', function ($row) {
                    return $row->nama_hewan;
                })
                ->addColumn('jenis_hewan', function ($row) {
                    return $row->jenis_hewan;
                })
                ->addColumn('nama_pemilik', function ($row) {
                    return $row->nama_pemilik;
                })
                ->addColumn('no_telepon', function ($row) {
                    return $row->no_telepon;
                })
                ->addColumn('aksi', function ($row) {
                    return '
                        <button type="button" class="btn btn-info" onclick="form_content(' . $row->id_tindakan . ')"><i class="mdi mdi-square-edit-outline"></i></button>
                        <button type="button" class="btn btn-danger" onclick="delete_data(' . $row->id_tindakan . ')"><i class="mdi mdi-delete-outline"></i></button>
                    ';
                })
                ->rawColumns(['aksi'])
                ->toJson();
        }

        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        $data['data'] = $data;
        return view('data-master.tindakan.main', $data);
    }

    // public function form(Request $request)
    // {
    //     $data['title'] = empty($request->id) ? 'Tambah ' . $this->title : 'Edit ' . $this->title;
    //     $data['menu'] = $this->menu;
    //     $data['submenu'] = $this->submenu;
    //     $data['data'] = $request->id ? Rajal::find($request->id) : null;

    //     $content = view('rajal.form', $data)->render();

    //     return response()->json([
    //         'title' => $data['title'],
    //         'menu' => $data['menu'],
    //         'submenu' => $data['submenu'],
    //         'data' => $data['data'],
    //         'content' => $content,
    //     ]);
    // }


    // public function store(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $rules = [
    //             'nama_hewan' => 'nullable',
    //             'jenis_hewan' => 'nullable',
    //             'nama_pemilik' => 'nullable',
    //             'no_telepon' => 'nullable|numeric',
    //             'tanggal_masuk' => 'nullable|date',
    //         ];

    //         $validator = Validator::make($request->all(), $rules);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'status' => 'failed',
    //                 'code' => 400,
    //                 'message' => 'Gagal menyimpan data',
    //                 'message_validation' => $validator->getMessageBag(),
    //             ]);
    //         }

    //         $data = $request->id_rajal ? Rajal::find($request->id_rajal) : new Rajal;

    //         if (!$request->id_rajal) {
    //             $last = Rajal::orderBy('id_rajal', 'desc')->first();
    //             $noRm = $last ? 'HW' . str_pad((int) substr($last->no_rm, 2) + 1, 3, '0', STR_PAD_LEFT) : 'HW001';
    //             $data->no_rm = $noRm;

    //             $today = Carbon::parse($request->tanggal_masuk)->format('Y-m-d');
    //             $lastToday = Rajal::whereDate('tanggal_masuk', $today)->orderBy('id_pendaftaran', 'desc')->first();
    //             $lastNumber = $lastToday ? (int) substr($lastToday->id_pendaftaran, 1) : 0;
    //             $idPendaftaran = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
    //             $data->id_pendaftaran = $idPendaftaran;
    //         }

    //         // Isi data umum (untuk tambah & edit)
    //         $data->status_pasien = $request->status_pasien;
    //         $data->nama_hewan = $request->nama_hewan;
    //         $data->jenis_hewan = $request->jenis_hewan;
    //         $data->nama_pemilik = $request->nama_pemilik;
    //         $data->jenis_kelamin = $request->jenis_kelamin;
    //         $data->no_telepon = $request->no_telepon;
    //         $data->tanggal_masuk = $request->tanggal_masuk;
    //         $data->alamat = $request->alamat;
    //         $data->keluhan = $request->keluhan;
    //         $data->jenis = $request->jenis;
    //         $data->tindakan = $request->tindakan;
    //         $data->kebijakan = $request->kebijakan;

    //         $data->save();

    //         return response()->json([
    //             'status' => 'success',
    //             'code' => 200,
    //             'message' => 'Berhasil menyimpan data',
    //             'data' => $data,
    //         ]);
    //     }
    // }

    // public function destroy(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data = Rajal::find($request->id); // Find data by ID
    //         if ($data) {
    //             $data->delete(); // Delete the data
    //             return response()->json([
    //                 'status' => 'success',
    //                 'code' => 200,
    //                 'message' => 'Berhasil menghapus data',
    //             ]);
    //         } else {
    //             return response()->json([
    //                 'status' => 'failed',
    //                 'code' => 400,
    //                 'message' => 'Data tidak ditemukan',
    //             ]);
    //         }
    //     }
    // }
}
