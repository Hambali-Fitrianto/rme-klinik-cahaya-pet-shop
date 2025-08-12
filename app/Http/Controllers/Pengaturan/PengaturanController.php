<?php

namespace App\Http\Controllers\Pengaturan;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class PengaturanController extends Controller
{
    private $title;
    private $menu;
    private $submenu;
    public function __construct()
    {
		$this->title = 'Pengaturan';
        $this->menu = '';
        $this->submenu = '';
        $this->middleware('auth');
    }

    public function main(Request $request)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;
        $data['data'] = User::find(Auth::user()->id);
        return view('pengaturan.main',$data);
    }

    public function store(Request $request)
    {
        if($request->ajax()){
            $rules = [
                'nama' => 'required',
                'username' => 'required',//|unique:users',
                'email' => 'required',
            ];
            $messages = [
                'required' => ':attribute harus diisi',
                'unique' => ':attribute sudah digunakan',
            ];
            $attributes = [
                'nama' => 'Nama',
                'username' => 'Pengaturanname',
                'email' => 'Email',
            ];
            $validator = Validator::make($request->all(), $rules, $messages, $attributes);

            if (!$validator->fails()) {

                if($request->id){
                    $data = User::find($request->id);
                }else{
                    $data = new User;
                }

                if($data->username != $request->username){
                    $data->username = $request->username;
                }

                $data->name = $request->nama;
                $data->email = $request->email;
                $data->password = Hash::make($request->password_baru);
                $data->save();

                return ['status' => 'success', 'code' => 200, 'message' => 'Berhasil menyimpan data','data' => $data];
            }else{
                return ['status' => 'failed', 'code' => 400, 'message' => 'Gagal menyimpan data', 'message_validation' => $validator->getMessageBag()];
            }
        }
    }
}
