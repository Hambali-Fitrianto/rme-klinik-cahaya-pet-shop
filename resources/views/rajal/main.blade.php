@extends('layouts.app')

@push('addon-style')
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('assets/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">
                <a href="{{ route('dashboard') }}">Dashboard</a> /
            </span>
            <!-- {{ $title }} --> Ranap
        </h4>

        <div class="main-page">
            <div class="card">
                <div class="card-header sikado-header">
                    <h5>Ranap</h5>
                    <!-- <h5>{{ $title }}</h5> -->
                </div>
                <div class="card-datatable table-responsive text-nowrap">
                    <div class="mx-3 mt-3">
                        <button type="button" class="btn btn-primary" id="btnTambah" onclick="form_content()">
                            <i class="mdi mdi-plus-circle-outline"></i> Tambah Pasien (RI)
                        </button>
                    </div>
                    <table id="tabledata" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pasien</th>
                                <th>Jenis Hewan</th>
                                <th>Nama Pemilik</th>
                                <th>No Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('rajal.form', [
        'data' => $data,
        'obat_tindakan' => $obat_tindakan,
        'tindakan' => $tindakanList ?? collect(),
        'jenisArray' => $jenisArray ?? [],
    ])
@endsection

@push('addon-script')
    <script src="{{ asset('assets/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        let table;

        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#tabledata')) {
                $('#tabledata thead tr').clone(true).addClass('filters').appendTo('#tabledata thead');

                table = $('#tabledata').DataTable({
                    orderCellsTop: true,
                    fixedHeader: true,
                    processing: true,
                    ajax: {
                        url: "{{ route('rajal') }}",
                        error: function(xhr, status, error) {
                            console.warn('AJAX Error:', status, error);
                        }
                    },
                    initComplete: function() {
                        var api = this.api();
                        api.columns().eq(0).each(function(colIdx) {
                            var cell = $('.filters th').eq($(api.column(colIdx).header())
                                .index());
                            var title = $(cell).text();

                            if ([1, 2, 3, 4].includes(colIdx)) {
                                $(cell).html(
                                    `<input type="text" placeholder="Cari ${title}" 
                                    style="border: 0; width: 100%; height: 100%; padding-left:5px; padding-right: 5px;" />`
                                );

                                $('input', cell).off('keyup change').on('keyup change',
                                    function(e) {
                                        e.stopPropagation();
                                        api.column(colIdx).search(this.value ? this.value :
                                            '', true, false).draw();
                                    });
                            } else {
                                $(cell).html('');
                            }
                        });
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>' +
                        '<"table-responsive"t>' +
                        '<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            class: 'text-center',
                            orderable: true,
                            searchable: false
                        },
                        {
                            data: 'nama_hewan',
                            name: 'nama_hewan'
                        },
                        {
                            data: 'jenis_hewan',
                            name: 'jenis_hewan'
                        },
                        {
                            data: 'nama_pemilik',
                            name: 'nama_pemilik'
                        },
                        {
                            data: 'no_telepon',
                            name: 'no_telepon'
                        },
                        {
                            data: 'aksi',
                            name: 'aksi',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function(row) {
                                    var data = row.data();
                                    return 'Details of ' + data['nama_hewan'];
                                }
                            }),
                            type: 'column',
                            renderer: function(api, rowIdx, columns) {
                                var data = $.map(columns, function(col) {
                                    return col.title !== '' ?
                                        `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                                            <td>${col.title}:</td><td>${col.data}</td>
                                        </tr>` : '';
                                }).join('');
                                return data ? $('<table class="table"/><tbody />').append(data) : false;
                            }
                        }
                    }
                });
            }

            $('#formData').on('submit', function(e) {
                e.preventDefault();

                // Kumpulkan data form selain tindakan
                const formData = {
                    id_rajal: $('#id_rajal').val(),
                    nama_hewan: $('#nama_hewan').val(),
                    jenis_hewan: $('#jenis_hewan').val(),
                    nama_pemilik: $('#nama_pemilik').val(),
                    no_telepon: $('#no_telepon').val(),
                    tanggal_masuk: $('#tanggal_masuk').val(),
                    alamat: $('#alamat').val(),
                    keluhan: $('#keluhan').val(),
                    jenis: JSON.stringify([
                        $('#jenis_operasi').prop('checked') ? 'operasi' : null,
                        $('#jenis_rawat_inap').prop('checked') ? 'rawat_inap' : null
                    ].filter(Boolean)),
                    status_pasien: $('#status_pasien').prop('checked') ? 'pasien_lama' : 'pasien_baru',
                    kebijakan: $('#setuju').is(':checked') ? 'setuju' : null,
                    // kebijakan: $('#kebijakan').val(),

                    // Kirim tindakan lengkap dari obatTindakanList
                    tindakan: obatTindakanList
                };

                $.ajax({
                    type: "POST",
                    url: "{{ route('rajal-store') }}",
                    data: JSON.stringify(formData),
                    contentType: "application/json",
                    dataType: "json",
                    success: function(result) {
                        if (result.status === 'success') {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: result.message,
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            }).then(() => {
                                obatTindakanList = [];
                                renderTable();
                                $('#formData')[0].reset();
                                $('#modalFormPasien').modal('hide');
                                table.ajax.reload(null, false);
                            });
                        } else {
                            let message = '';
                            $.each(result.message_validation, function(i, msg) {
                                message += msg[0] + ', \n';
                            });
                            Swal.fire({
                                icon: "warning",
                                title: result.message,
                                text: message,
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: "error",
                            title: "Terjadi Kesalahan",
                            text: "Data tidak tersimpan " + error,
                            customClass: {
                                confirmButton: 'btn btn-primary waves-effect waves-light'
                            },
                            buttonsStyling: false
                        });
                    }
                });
            });

        });

        // function form_content(id = '') {
        //     $('#formData')[0].reset();
        //     $('#id_rajal').val(id);

        //     obatTindakanList = [];
        //     renderTable();

        //     $.ajax({
        //         url: "{{ route('rajal-form') }}",
        //         type: 'GET',
        //         data: {
        //             id: id
        //         },
        //         success: function(response) {
        //             console.log('Response dari server:', response);
        //             const data = response.data;

        //             $('#modalFormLabel').text(response.title);

        //             if (id === '') {
        //                 // Mode tambah, kosongkan fields dan disable beberapa
        //                 $('#no_rm').prop('readonly', true).val('');
        //                 $('#id_pendaftaran').val('').prop('readonly', true);
        //                 $('#btnCariPasien').prop('disabled', true);
        //                 $('#status_pasien').prop('checked', false).prop('disabled', false);
        //                 $('#jenis_operasi').prop('checked', false);
        //                 $('#jenis_rawat_inap').prop('checked', false);
        //             } else {
        //                 // Mode edit, isi field dengan data dari server
        //                 $('#id_rajal').val(data.id_rajal ?? '');
        //                 $('#no_rm').val(data.no_rm ?? '').prop('readonly', true); // pastikan lowercase 'no_rm'
        //                 $('#id_pendaftaran').val(data.id_pendaftaran ?? '').prop('readonly', true);
        //                 $('#nama_hewan').val(data.nama_hewan ?? '');
        //                 $('#nama_pemilik').val(data.nama_pemilik ?? '');
        //                 $('#jenis_hewan').val(data.jenis_hewan ?? '');
        //                 $('#jenis_kelamin').val(data.jenis_kelamin ?? '');
        //                 $('#no_telepon').val(data.no_telepon ?? '');
        //                 $('#tanggal_masuk').val(data.tanggal_masuk ?? '');
        //                 $('#alamat').val(data.alamat ?? '');
        //                 $('#keluhan').val(data.keluhan ?? '');

        //                 // Jika data.jenis berupa string JSON, parsing dulu ke array
        //                 let jenisArr = [];
        //                 if (typeof data.jenis === 'string') {
        //                     try {
        //                         jenisArr = JSON.parse(data.jenis);
        //                     } catch {
        //                         jenisArr = [];
        //                     }
        //                 } else if (Array.isArray(data.jenis)) {
        //                     jenisArr = data.jenis;
        //                 }
        //                 $('#jenis_operasi').prop('checked', jenisArr.includes('operasi'));
        //                 $('#jenis_rawat_inap').prop('checked', jenisArr.includes('rawat_inap'));

        //                 $('#status_pasien').prop('checked', data.status_pasien === 'pasien_lama').prop(
        //                     'disabled', false);
        //                 $('#btnCariPasien').prop('disabled', true);

        //                 // Load tindakan lengkap dari response dan isi ke obatTindakanList
        //                 if (Array.isArray(response.tindakan)) {
        //                     obatTindakanList = response.tindakan.map(item => ({
        //                         id_obat_tindakan: item.id_obat_tindakan,
        //                         kode_obat_tindakan: item.kode_obat_tindakan,
        //                         nama_obat_tindakan: item.nama_obat_tindakan,
        //                         exp_date: item.exp_date,
        //                         harga: item.harga,
        //                     }));
        //                     renderTable();
        //                 }
        //             }

        //             $('#modalFormPasien').modal('show');
        //         },
        //         error: function() {
        //             Swal.fire("Error", "Gagal memuat data pasien", "error");
        //         }
        //     });
        // }

        function form_content(id = '') {
            $('#formData')[0]?.reset();
            $('#id_rajal').val(id);

            obatTindakanList = [];
            renderTable();

            // Tambahkan loading overlay hanya jika belum ada
            if ($('#loadingOverlay').length === 0) {
                $('body').append(`
            <div id="loadingOverlay" style="
                display: flex;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(255, 255, 255, 0.8);
                z-index: 1050;
                align-items: center;
                justify-content: center;
            ">
                <img src="{{ asset('assets/assets/img/login/logo-rme-kc-ps.png') }}" 
                     alt="Logo" width="150" height="150" class="shake-logo">
            </div>
        `);

                // Tambahkan style shake hanya sekali
                const shakeStyle = `
            <style id="shake-style">
                @keyframes shake {
                    0% { transform: translateX(0); }
                    25% { transform: translateX(-8px); }
                    50% { transform: translateX(8px); }
                    75% { transform: translateX(-8px); }
                    100% { transform: translateX(0); }
                }
                .shake-logo {
                    animation: shake 0.6s infinite;
                }
            </style>
        `;
                if (!$('#shake-style').length) {
                    $('head').append(shakeStyle);
                }
            } else {
                $('#loadingOverlay').show();
            }

            // $.ajax({
            //     url: "{{ route('rajal-form') }}",
            //     type: 'GET',
            //     data: {
            //         id
            //     },
            //     success: function(response) {
            //         const data = response.data;

            //         $('#modalFormLabel').text(response.title);

            //         if (id === '') {
            //             $('#no_rm').prop('readonly', true).val('');
            //             $('#id_pendaftaran').val('').prop('readonly', true);
            //             $('#btnCariPasien').prop('disabled', true);
            //             $('#status_pasien').prop('checked', false).prop('disabled', false);
            //             $('#jenis_operasi').prop('checked', false);
            //             $('#jenis_rawat_inap').prop('checked', false);
            //         } else {
            //             $('#id_rajal').val(data.id_rajal ?? '');
            //             $('#no_rm').val(data.no_rm ?? '').prop('readonly', true);
            //             $('#id_pendaftaran').val(data.id_pendaftaran ?? '').prop('readonly', true);
            //             $('#nama_hewan').val(data.nama_hewan ?? '');
            //             $('#nama_pemilik').val(data.nama_pemilik ?? '');
            //             $('#jenis_hewan').val(data.jenis_hewan ?? '');
            //             $('#jenis_kelamin').val(data.jenis_kelamin ?? '');
            //             $('#no_telepon').val(data.no_telepon ?? '');
            //             $('#tanggal_masuk').val(data.tanggal_masuk ?? '');
            //             $('#alamat').val(data.alamat ?? '');
            //             $('#keluhan').val(data.keluhan ?? '');

            //             let jenisArr = [];
            //             if (typeof data.jenis === 'string') {
            //                 try {
            //                     jenisArr = JSON.parse(data.jenis);
            //                 } catch {
            //                     jenisArr = [];
            //                 }
            //             } else if (Array.isArray(data.jenis)) {
            //                 jenisArr = data.jenis;
            //             }
            //             $('#jenis_operasi').prop('checked', jenisArr.includes('operasi'));
            //             $('#jenis_rawat_inap').prop('checked', jenisArr.includes('rawat_inap'));

            //             $('#status_pasien').prop('checked', data.status_pasien === 'pasien_lama').prop(
            //                 'disabled', false);
            //             $('#btnCariPasien').prop('disabled', true);

            //             if (Array.isArray(response.tindakan)) {
            //                 obatTindakanList = response.tindakan.map(item => ({
            //                     id_obat_tindakan: item.id_obat_tindakan,
            //                     kode_obat_tindakan: item.kode_obat_tindakan,
            //                     nama_obat_tindakan: item.nama_obat_tindakan,
            //                     exp_date: item.exp_date,
            //                     harga: item.harga,
            //                 }));
            //                 renderTable();
            //             }
            //         }

            //         // Sembunyikan overlay loading
            //         $('#loadingOverlay').fadeOut(300, function() {
            //             $(this).hide();
            //         });

            //         $('#modalFormPasien').modal('show');
            //     },
            //     error: function() {
            //         $('#loadingOverlay').fadeOut(300);
            //         Swal.fire("Error", "Gagal memuat data pasien", "error");
            //     }
            // });
            $.ajax({
                url: "{{ route('rajal-form') }}",
                type: 'GET',
                data: {
                    id
                },
                success: function(response) {
                    const data = response.data;

                    $('#modalFormLabel').text(response.title);

                    if (id === '') {
                        $('#no_rm').prop('readonly', true).val('');
                        $('#id_pendaftaran').val('').prop('readonly', true);
                        $('#btnCariPasien').prop('disabled', true);
                        $('#status_pasien').prop('checked', false).prop('disabled', false);
                        $('#jenis_operasi').prop('checked', false);
                        $('#jenis_rawat_inap').prop('checked', false);
                        $('#setuju').prop('checked', false);
                    } else {
                        $('#id_rajal').val(data.id_rajal ?? '');
                        $('#no_rm').val(data.no_rm ?? '').prop('readonly', true);
                        $('#id_pendaftaran').val(data.id_pendaftaran ?? '').prop('readonly', true);
                        $('#nama_hewan').val(data.nama_hewan ?? '');
                        $('#nama_pemilik').val(data.nama_pemilik ?? '');
                        $('#jenis_hewan').val(data.jenis_hewan ?? '');
                        $('#jenis_kelamin').val(data.jenis_kelamin ?? '');
                        $('#no_telepon').val(data.no_telepon ?? '');
                        $('#tanggal_masuk').val(data.tanggal_masuk ?? '');
                        $('#alamat').val(data.alamat ?? '');
                        $('#keluhan').val(data.keluhan ?? '');

                        let jenisArr = [];
                        if (typeof data.jenis === 'string') {
                            try {
                                jenisArr = JSON.parse(data.jenis);
                            } catch {
                                jenisArr = [];
                            }
                        } else if (Array.isArray(data.jenis)) {
                            jenisArr = data.jenis;
                        }
                        $('#jenis_operasi').prop('checked', jenisArr.includes('operasi'));
                        $('#jenis_rawat_inap').prop('checked', jenisArr.includes('rawat_inap'));

                        $('#status_pasien').prop('checked', data.status_pasien === 'pasien_lama').prop(
                            'disabled', false);
                        $('#btnCariPasien').prop('disabled', true);

                        $('#setuju').prop('checked', data.kebijakan ===
                            'setuju');

                        if (Array.isArray(response.tindakan)) {
                            obatTindakanList = response.tindakan.map(item => ({
                                id_obat_tindakan: item.id_obat_tindakan,
                                kode_obat_tindakan: item.kode_obat_tindakan,
                                nama_obat_tindakan: item.nama_obat_tindakan,
                                exp_date: item.exp_date,
                                harga: item.harga,
                            }));
                            renderTable();
                        }
                    }

                    // Sembunyikan overlay loading
                    $('#loadingOverlay').fadeOut(300, function() {
                        $(this).hide();
                    });

                    $('#modalFormPasien').modal('show');
                },
                error: function() {
                    $('#loadingOverlay').fadeOut(300);
                    Swal.fire("Error", "Gagal memuat data pasien", "error");
                }
            });

        }

        function delete_data(id) {
            Swal.fire({
                title: "Data akan dihapus!",
                text: "Apakah Anda yakin?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Tidak',
                customClass: {
                    confirmButton: 'btn btn-danger mr-2',
                    cancelButton: 'btn btn-secondary'
                },
                buttonsStyling: false
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "delete",
                        url: "{{ route('rajal-destroy') }}",
                        data: {
                            id: id
                        },
                        dataType: "json",
                        success: function(result) {
                            if (result.status == 'success') {
                                Swal.fire({
                                    icon: "success",
                                    title: "Berhasil",
                                    text: result.message,
                                    customClass: {
                                        confirmButton: 'btn btn-primary waves-effect waves-light'
                                    },
                                    buttonsStyling: false
                                });
                                if (table) {
                                    table.ajax.reload(null, false);
                                }
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Gagal",
                                    text: result.message,
                                    customClass: {
                                        confirmButton: 'btn btn-primary waves-effect waves-light'
                                    },
                                    buttonsStyling: false
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: "error",
                                title: "Terjadi Kesalahan",
                                text: "Data tidak terhapus " + error,
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            });
                        }
                    });
                }
            });
        }
    </script>
@endpush
