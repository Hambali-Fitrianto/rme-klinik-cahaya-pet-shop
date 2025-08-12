@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
<h4 class="py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('dashboard') }}">Dashboard</a> /</span> {{ $title }}</h4>
    <div class="main-page">
        <div class="card">
            <form id="formData">
                <input type="hidden" name="id" id="id" class="form-control" value="{{ $data ? $data->id : '' }}">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="nama">Nama</label>
                                <input type="text" name="nama" id="nama" class="form-control" placeholder="Tulis Nama di sini..." value="{{ $data ? $data->name : '' }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Tulis Email di sini..." value="{{ $data ? $data->email : '' }}">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label for="username">Username</label>
                                <input type="text" name="username" id="username" class="form-control" placeholder="Tulis Username di sini..." value="{{ $data ? $data->username : '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label for="password_baru">Password Baru</label>
                                <input type="password" name="password_baru" id="password_baru" class="form-control" placeholder="Tulis Password Baru di sini..." value="{{ $data ? $data->password_baru : '' }}" autocomplete="new-password">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label for="ulangi_password_baru">Ulangi Password Baru</label>
                                <input type="password" name="ulangi_password_baru" id="ulangi_password_baru" class="form-control" placeholder="Tulis Ulangi Password Baru di sini..." value="{{ $data ? $data->ulangi_password_baru : '' }}" autocomplete="new-password">
                                <span class="password_correct" style="color: red;">Password Tidak sesuai</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('addon-script')
    <script>
        $(document).ready(function () {
            $('.password_correct').hide()
        });

        $('#password_baru').change(function(){
            if($(this).val() != ''){
                $('.btn-save').prop('disabled',true)
                $('.password_correct').hide()
            }else{
                $('.btn-save').prop('disabled',false)
                $('.password_correct').hide()
            }
        })
        $('#ulangi_password_baru').keyup(function(){
            let password_baru = $('#password_baru').val();
            let ulangi_password_baru = $(this).val();
            if(ulangi_password_baru == password_baru){
                $('.password_correct').hide()
                $('.btn-save').prop('disabled',false)
            }else{
                $('.password_correct').show()
                $('.btn-save').prop('disabled',true)
            }
        })
    </script>
@endpush
