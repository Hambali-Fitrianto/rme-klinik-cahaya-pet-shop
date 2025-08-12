<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    private $title;
    private $menu;
    private $submenu;

    public function __construct()
    {
        $this->title = 'Pengguna';
        $this->menu = '';
        $this->submenu = '';
        $this->middleware('auth');
    }

    public function main(Request $request)
    {
        if ($request->ajax()) {
            $data = User::with('roles')
                ->whereHas('roles', function ($query) {
                    // Gunakan huruf besar sesuai role di DB
                    $query->whereIn('name', ['RAJAL', 'RANAP']);
                })
                ->orderBy('created_at')
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('level', function ($row) {
                    // Jika user bisa punya lebih dari 1 role, ambil role pertama
                    return $row->roles->first() ? $row->roles->first()->name : '-';
                })
                ->addColumn('aksi', function ($row) {
                    return '
                        <button type="button" class="btn btn-info" onclick="form_content(' . $row->id . ')"><i class="mdi mdi-square-edit-outline"></i></button>
                        <button type="button" class="btn btn-danger" onclick="delete_data(' . $row->id . ')"><i class="mdi mdi-delete-outline"></i></button>
                    ';
                })
                ->rawColumns(['aksi']) // hanya kolom aksi yang berisi HTML
                ->toJson();
        }

        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        return view('user.main', $data);
    }

    public function form(Request $request)
    {
        $data['title'] = empty($request->id) ? 'Tambah ' . $this->title : 'Edit ' . $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;

        $data['data'] = $request->id ? User::with('roles')->find($request->id) : null;

        if ($request->id && !$data['data']) {
            return response()->json(['status' => 'failed', 'message' => 'User tidak ditemukan'], 404);
        }

        if ($data['data']) {
            $userRole = $data['data']->roles->first();
            $userRoleId = $userRole ? $userRole->id : null;

            if (!in_array($userRoleId, [2, 3])) {
                return response()->json(['status' => 'failed', 'message' => 'User tidak memiliki akses role yang diizinkan'], 403);
            }
        }

        $data['roles'] = Role::whereIn('id', [2, 3])->get();

        $data['content'] = view('user.form', $data)->render();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $userId = $request->id;

            $rules = [
                'nama' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username' . ($userId ? ",$userId" : ''),
                'email' => 'required|email|max:255|unique:users,email' . ($userId ? ",$userId" : ''),
                'role_id' => 'required|integer|in:2,3', // Ganti dari 'role' ke 'role_id'
            ];

            // Password wajib kalau tambah user, optional kalau edit
            if (!$userId) {
                $rules['password'] = 'required|string|min:6';
            } else if ($request->password) {
                $rules['password'] = 'string|min:6';
            }

            $messages = [
                'required' => ':attribute harus diisi',
                'unique' => ':attribute sudah digunakan',
                'in' => ':attribute harus bernilai salah satu role yang valid',
                'email' => ':attribute harus berupa email yang valid',
                'min' => ':attribute minimal :min karakter',
            ];

            $attributes = [
                'nama' => 'Nama',
                'username' => 'Username',
                'email' => 'Email',
                'role_id' => 'Level', // juga disesuaikan
                'password' => 'Password',
            ];

            $validator = Validator::make($request->all(), $rules, $messages, $attributes);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'failed',
                    'code' => 400,
                    'message' => 'Gagal menyimpan data',
                    'message_validation' => $validator->errors()
                ]);
            }

            $data = $userId ? User::find($userId) : new User;

            $data->username = $request->username;
            $data->name = $request->nama;
            $data->email = $request->email;
            $data->role_id = $request->role_id;

            if ($request->password) {
                $data->password = Hash::make($request->password);
            } elseif (!$userId) {
                return response()->json([
                    'status' => 'failed',
                    'code' => 400,
                    'message' => 'Password harus diisi'
                ]);
            }

            $data->save();

            // Sync roles berdasarkan role_id, ambil nama rolenya dulu
            $role = Role::find($request->role_id);
            if ($role) {
                $data->syncRoles([$role->name]);
            }

            return response()->json([
                'status' => 'success',
                'code' => 200,
                'message' => 'Berhasil menyimpan data',
                'data' => $data
            ]);
        }
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $data = User::find($request->id);
            if ($data) {
                $data->delete();
                return ['status' => 'success', 'code' => 200, 'message' => 'Berhasil menghapus data'];
            } else {
                return ['status' => 'failed', 'code' => 400, 'message' => 'Gagal menghapus data', 'data' => $data];
            }
        }
    }
}
