<?php

namespace App\Http\Controllers\Rajal;

use App\Models\Rajal;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

use App\Models\ObatTindakan;

class RajalController extends Controller
{
    private $title;
    private $menu;
    private $submenu;

    public function __construct()
    {
        $this->title = 'Rajal';
        $this->menu = '';
        $this->submenu = '';
        $this->middleware('auth');
    }

    public function main(Request $request)
    {
        if ($request->ajax()) {
            $data = Rajal::orderBy('created_at', 'desc')->get();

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
                        <button type="button" class="btn btn-info" onclick="form_content(' . $row->id_rajal . ')"><i class="mdi mdi-square-edit-outline"></i></button>
                        <button type="button" class="btn btn-danger" onclick="delete_data(' . $row->id_rajal . ')"><i class="mdi mdi-delete-outline"></i></button>
                    ';
                })
                ->rawColumns(['aksi'])
                ->toJson();
        }

        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        $data['data'] = $data;
        $data['obat_tindakan'] = ObatTindakan::all();
        return view('rajal.main', $data);
    }

    public function form(Request $request)
    {
        $rajal = $request->id ? Rajal::find($request->id) : null;

        $data['title'] = empty($request->id) ? 'Tambah ' . $this->title : 'Edit ' . $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        $data['data'] = $rajal;
        $data['obat_tindakan'] = ObatTindakan::all();

        // Ambil langsung tindakanData dari kolom JSON
        $tindakanData = $rajal && $rajal->tindakan ? json_decode($rajal->tindakan, true) : [];

        // Kirim langsung sebagai data ke JS
        $data['tindakanList'] = $tindakanData;

        // Ambil jenis
        $data['jenisArray'] = $rajal && $rajal->jenis ? json_decode($rajal->jenis, true) : [];

        $content = view('rajal.form', $data)->render();

        return response()->json([
            'title' => $data['title'],
            'menu' => $data['menu'],
            'submenu' => $data['submenu'],
            'data' => $rajal,
            'content' => $content,
            'obat_tindakan' => $data['obat_tindakan'],
            'tindakan' => $data['tindakanList'],
            'jenisArray' => $data['jenisArray'],
        ]);
    }

    public function findByNorm(Request $request)
    {
        $data = Rajal::where('no_rm', $request->no_rm)->first();

        if ($data) {
            // Decode tindakan dan jenis
            $tindakanData = $data->tindakan ? json_decode($data->tindakan, true) : [];
            $jenisArray = $data->jenis ? json_decode($data->jenis, true) : [];

            // Ambil list ID dari tindakan
            $tindakanIds = collect($tindakanData)->pluck('id_obat_tindakan')->all();

            // Ambil data lengkap tindakan dari tabel
            $tindakanList = ObatTindakan::whereIn('id_obat_tindakan', $tindakanIds)->get();

            return response()->json([
                'status' => 'success',
                'data' => $data,
                'tindakan' => $tindakanList,
                'jenisArray' => $jenisArray,
            ]);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }


    public function store(Request $request)
    {
        if ($request->ajax()) {
            $rules = [
                'nama_hewan' => 'nullable|string',
                'jenis_hewan' => 'nullable|string',
                'nama_pemilik' => 'nullable|string',
                'no_telepon' => 'nullable|numeric',
                'tanggal_masuk' => 'nullable|date',
                'tindakan' => 'nullable|array',
                'tindakan.*.id_obat_tindakan' => 'required|integer',
                'tindakan.*.kode_obat_tindakan' => 'required|string',
                'tindakan.*.nama_obat_tindakan' => 'required|string',
                'tindakan.*.harga' => 'required|numeric',
                'status_pasien' => 'nullable|string',
                'jenis_kelamin' => 'nullable|string',
                'alamat' => 'nullable|string',
                'keluhan' => 'nullable|string',
                'jenis' => 'nullable|string',
                'kebijakan' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'failed',
                    'code' => 400,
                    'message' => 'Gagal menyimpan data',
                    'message_validation' => $validator->getMessageBag(),
                ]);
            }

            $data = $request->id_rajal ? Rajal::find($request->id_rajal) : new Rajal;

            if (!$request->id_rajal) {
                if ($request->status_pasien === 'pasien_lama') {
                    $existing = Rajal::where('no_rm', $request->no_rm)->first();
                    if ($existing) {
                        $data = $existing;
                    } else {
                        return response()->json([
                            'status' => 'failed',
                            'message' => 'Pasien lama tidak ditemukan!'
                        ]);
                    }
                } else {
                    $last = Rajal::orderBy('id_rajal', 'desc')->first();
                    $noRm = $last ? 'HW' . str_pad((int) substr($last->no_rm, 2) + 1, 3, '0', STR_PAD_LEFT) : 'HW001';
                    $data->no_rm = $noRm;

                    $today = Carbon::parse($request->tanggal_masuk)->format('Y-m-d');
                    $lastToday = Rajal::whereDate('tanggal_masuk', $today)->orderBy('id_pendaftaran', 'desc')->first();
                    $lastNumber = $lastToday ? (int) substr($lastToday->id_pendaftaran, 1) : 0;
                    $idPendaftaran = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                    $data->id_pendaftaran = $idPendaftaran;
                }
            }

            // Isi field lain
            $data->status_pasien = $request->status_pasien;
            $data->nama_hewan = $request->nama_hewan;
            $data->jenis_hewan = $request->jenis_hewan;
            $data->nama_pemilik = $request->nama_pemilik;
            $data->jenis_kelamin = $request->jenis_kelamin;
            $data->no_telepon = $request->no_telepon;
            $data->tanggal_masuk = $request->tanggal_masuk;
            $data->alamat = $request->alamat;
            $data->keluhan = $request->keluhan;
            $data->jenis = $request->jenis;

            // Simpan tindakan sebagai JSON string
            if (is_array($request->tindakan)) {
                $data->tindakan = json_encode($request->tindakan);
            } else {
                $data->tindakan = null;
            }

            $data->kebijakan = $request->kebijakan;

            $data->save();

            return response()->json([
                'status' => 'success',
                'code' => 200,
                'message' => 'Berhasil menyimpan data',
                'data' => $data,
            ]);
        }
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $data = Rajal::find($request->id);
            if ($data) {
                $data->delete();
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
