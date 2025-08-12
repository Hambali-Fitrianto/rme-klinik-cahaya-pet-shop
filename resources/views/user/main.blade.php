@extends('layouts.app')

@push('addon-style')
    <link rel="stylesheet" href="{{ asset('assets/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('assets/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <style>
        /* Custom style jika perlu */
    </style>
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">
                <a href="{{ route('dashboard') }}">Dashboard</a> /
            </span>
            {{ $title }}
        </h4>

        <div class="main-page">
            <div class="card">
                <div class="card-header sikado-header">
                    <h5>{{ $title }}</h5>
                </div>
                <div class="card-datatable table-responsive text-nowrap">
                    <div class="mx-3 mt-3">
                        <button type="button" class="btn btn-primary" id="btnTambah" onclick="form_content()">
                            <i class="mdi mdi-plus-circle-outline"></i> Tambah Pengguna
                        </button>
                    </div>
                    <table id="tabledata" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pengguna</th>
                                <th>Level</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="other-page"></div>
    </div>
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
                    serverSide: true,
                    ajax: {
                        url: "{{ route('user') }}",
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
                            className: 'text-center',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'level',
                            name: 'level'
                        },
                        {
                            data: 'username',
                            name: 'username'
                        },
                        {
                            data: 'email',
                            name: 'email'
                        },
                        {
                            data: 'aksi',
                            name: 'aksi',
                            orderable: false,
                            searchable: false
                        },
                    ],
                    responsive: {
                        details: {
                            display: $.fn.dataTable.Responsive.display.modal({
                                header: function(row) {
                                    var data = row.data();
                                    return 'Details of ' + data['name'];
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

            // Submit formData dengan FormData asli, bukan JSON.stringify
            $(document).on('submit', '#formData', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                Swal.fire({
                    title: 'Menyimpan data...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "{{ route('user-store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        Swal.close();
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message,
                                confirmButtonText: 'OK',
                                showCancelButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            }).then(() => {
                                hide_form_content();
                                if (table) {
                                    table.ajax.reload(null, false);
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Gagal menyimpan: ' + res.message,
                                confirmButtonText: 'OK',
                                showCancelButton: false,
                                allowOutsideClick: true,
                                allowEscapeKey: true,
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let errors = xhr.responseJSON?.message_validation;
                        let msg = '';

                        if (errors) {
                            $.each(errors, function(key, val) {
                                msg += val + '\n';
                            });
                        } else {
                            msg = xhr.responseJSON?.message || 'Terjadi kesalahan.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: msg,
                            confirmButtonText: 'OK',
                            showCancelButton: false,
                            allowOutsideClick: true,
                            allowEscapeKey: true,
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
        //     Swal.fire({
        //         title: 'Memuat Form...',
        //         didOpen: () => {
        //             Swal.showLoading();
        //             $.ajax({
        //                 url: "{{ route('user-form') }}",
        //                 type: "GET",
        //                 data: {
        //                     id: id
        //                 },
        //                 success: function(res) {
        //                     Swal.close();
        //                     $('.main-page').hide();
        //                     $('.other-page').html(res.content).fadeIn();
        //                 },
        //                 error: function() {
        //                     Swal.close();
        //                     Swal.fire({
        //                         icon: 'error',
        //                         title: 'Gagal',
        //                         text: 'Gagal memuat form. Pastikan data valid.',
        //                         confirmButtonText: 'OK',
        //                         showCancelButton: false,
        //                         allowOutsideClick: true,
        //                         allowEscapeKey: true,
        //                         customClass: {
        //                             confirmButton: 'btn btn-primary waves-effect waves-light'
        //                         },
        //                         buttonsStyling: false
        //                     });
        //                 }
        //             });
        //         },
        //         allowOutsideClick: false,
        //         allowEscapeKey: false,
        //         showConfirmButton: false
        //     });
        // }
        // function form_content(id = '') {
        //     $.ajax({
        //         url: "{{ route('user-form') }}",
        //         type: "GET",
        //         data: {
        //             id: id
        //         },
        //         success: function(res) {
        //             $('.main-page').hide();
        //             $('.other-page').html(res.content).fadeIn();
        //         },
        //         error: function() {
        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Gagal',
        //                 text: 'Gagal memuat form. Pastikan data valid.',
        //                 confirmButtonText: 'OK',
        //                 customClass: {
        //                     confirmButton: 'btn btn-primary waves-effect waves-light'
        //                 },
        //                 buttonsStyling: false
        //             });
        //         }
        //     });
        // }
        // function form_content(id = '') {
        //     // Tampilkan overlay loading
        //     if ($('#loadingOverlay').length === 0) {
        //         // Jika belum ada elemen loadingOverlay, tambahkan ke body
        //         $('body').append(`
    //     <div id="loadingOverlay" style="
    //         display: flex;
    //         position: fixed;
    //         top: 0; left: 0; right: 0; bottom: 0;
    //         background: rgba(255,255,255,0.8);
    //         z-index: 1050;
    //         align-items: center;
    //         justify-content: center;
    //         transition: opacity 0.3s ease;
    //     ">
    //         <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
    //             <span class="visually-hidden">Loading...</span>
    //         </div>
    //     </div>
    // `);
        //     }

        //     $('#loadingOverlay').show().css('opacity', 1);

        //     $.ajax({
        //         url: "{{ route('user-form') }}",
        //         type: "GET",
        //         data: {
        //             id: id
        //         },
        //         success: function(res) {
        //             $('.main-page').fadeOut(200, function() {
        //                 $('.other-page').html(res.content).fadeIn(300);

        //                 // Sembunyikan loading dengan transisi
        //                 $('#loadingOverlay').css('opacity', 0);
        //                 setTimeout(() => $('#loadingOverlay').hide(), 300);
        //             });
        //         },
        //         error: function() {
        //             $('#loadingOverlay').css('opacity', 0);
        //             setTimeout(() => $('#loadingOverlay').hide(), 300);

        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Gagal Memuat Form',
        //                 text: 'Terjadi kesalahan saat memuat form. Silakan coba lagi.',
        //                 confirmButtonText: 'OK',
        //                 customClass: {
        //                     confirmButton: 'btn btn-primary waves-effect waves-light'
        //                 },
        //                 buttonsStyling: false
        //             });
        //         }
        //     });
        // }
        function form_content(id = '') {
            // Tambahkan loading overlay kalau belum ada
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
                transition: opacity 0.3s ease;
            ">
                <img src="{{ asset('assets/assets/img/login/logo-rme-kc-ps.png') }}" 
                     alt="Logo" width="150" height="150" class="shake-logo">
            </div>

            <style>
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
        `);
            }

            $('#loadingOverlay').show().css('opacity', 1);

            $.ajax({
                url: "{{ route('user-form') }}",
                type: "GET",
                data: {
                    id: id
                },
                success: function(res) {
                    $('.main-page').fadeOut(200, function() {
                        $('.other-page').html(res.content).fadeIn(300);

                        $('#loadingOverlay').css('opacity', 0);
                        setTimeout(() => $('#loadingOverlay').hide(), 300);
                    });
                },
                error: function() {
                    $('#loadingOverlay').css('opacity', 0);
                    setTimeout(() => $('#loadingOverlay').hide(), 300);

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Form',
                        text: 'Terjadi kesalahan saat memuat form. Silakan coba lagi.',
                        confirmButtonText: 'OK',
                        customClass: {
                            confirmButton: 'btn btn-primary waves-effect waves-light'
                        },
                        buttonsStyling: false
                    });
                }
            });
        }

        function hide_form_content() {
            $('.other-page').hide().empty();
            $('.main-page').fadeIn();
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
                        type: "DELETE",
                        url: "{{ route('user-destroy') }}",
                        data: {
                            id: id
                        },
                        dataType: "json",
                        success: function(res) {
                            if (res.status === 'success') {
                                Swal.fire({
                                    icon: "success",
                                    title: "Berhasil",
                                    text: res.message,
                                    confirmButtonText: 'OK',
                                    showCancelButton: false,
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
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
                                    text: res.message,
                                    confirmButtonText: 'OK',
                                    showCancelButton: false,
                                    allowOutsideClick: true,
                                    allowEscapeKey: true,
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
                                text: "Data tidak terhapus: " + error,
                                confirmButtonText: 'OK',
                                showCancelButton: false,
                                allowOutsideClick: true,
                                allowEscapeKey: true,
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
