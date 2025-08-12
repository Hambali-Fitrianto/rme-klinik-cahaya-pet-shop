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
                            <i class="mdi mdi-plus-circle-outline"></i> Tambah Tindakan
                        </button>
                    </div>
                    <table id="tabledata" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama tindakan</th>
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

    @include('data-master.tindakan.form', ['data' => $data])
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
                        url: "{{ route('tindakan') }}",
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

            // Handle submit form
            $('#formData').on('submit', function(e) {
                e.preventDefault();
                var data = $(this).serialize();
                $.ajax({
                    type: "post",
                    url: "{{ route('tindakan-store') }}",
                    data: data,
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
                            }).then(() => {
                                $('#modalFormtindakan').modal('hide');
                                table.ajax.reload(null, false);
                            });
                        } else {
                            var message = '';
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
            // $('#formData').on('submit', function(e) {
            //     e.preventDefault(); // Prevent form submission
            //     var data = $(this).serialize(); // Serialize form data

            //     $.ajax({
            //         type: "POST", // Sending data to the server with POST method
            //         url: "{{ route('tindakan-store') }}", // The route that handles store (create/edit)
            //         data: data, // Send the serialized data
            //         dataType: "json", // Expect a JSON response
            //         success: function(result) {
            //             // If the result is a success
            //             if (result.status == 'success') {
            //                 Swal.fire({
            //                     icon: "success",
            //                     title: "Berhasil",
            //                     text: result.message,
            //                     customClass: {
            //                         confirmButton: 'btn btn-primary waves-effect waves-light'
            //                     },
            //                     buttonsStyling: false
            //                 }).then(() => {
            //                     $('#modalFormtindakan').modal('hide'); // Hide the modal
            //                     table.ajax.reload(null,
            //                         false
            //                     ); // Reload the table without resetting pagination
            //                 });
            //             } else {
            //                 // If there are validation errors
            //                 var message = '';
            //                 $.each(result.message_validation, function(i, msg) {
            //                     message += msg[0] +
            //                         ', \n'; // Collect all validation errors
            //                 });
            //                 Swal.fire({
            //                     icon: "warning",
            //                     title: result.message,
            //                     text: message,
            //                     customClass: {
            //                         confirmButton: 'btn btn-primary waves-effect waves-light'
            //                     },
            //                     buttonsStyling: false
            //                 });
            //             }
            //         },
            //         error: function(xhr, status, error) {
            //             // If the AJAX request fails
            //             Swal.fire({
            //                 icon: "error",
            //                 title: "Terjadi Kesalahan",
            //                 text: "Data tidak tersimpan " + error,
            //                 customClass: {
            //                     confirmButton: 'btn btn-primary waves-effect waves-light'
            //                 },
            //                 buttonsStyling: false
            //             });
            //         }
            //     });
            // });

        });

        function form_content(id = '') {
            $('#formData')[0].reset();
            $('#id_tindakan').val(id);
            $('#modalFormtindakan').modal('show');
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
                        url: "{{ route('tindakan-destroy') }}",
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
