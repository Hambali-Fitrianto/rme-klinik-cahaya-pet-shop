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
                            <i class="mdi mdi-plus-circle-outline"></i> Tambah Obat
                        </button>
                    </div>
                    <table id="tabledata" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Obat/Tidakan</th>
                                <th>Nama Obat/Tindakan</th>
                                <th>EXP Date</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('data-master.obat-tindakan.form', ['data' => $data])
@endsection

@push('addon-script')
    <script src="{{ asset('assets/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        let table;

        // Format input harga secara realtime saat mengetik (tanpa Rp.)
        function formatRupiahInput(input) {
            let cursorPosition = input.selectionStart;
            let value = input.value;

            let originalLength = value.length;
            let angka = value.replace(/[^0-9]/g, '');

            if (angka === '') {
                input.value = '';
                return;
            }

            let sisa = angka.length % 3;
            let rupiah = angka.substr(0, sisa);
            let ribuan = angka.substr(sisa).match(/\d{3}/g);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            input.value = rupiah;
            let updatedLength = input.value.length;
            cursorPosition = cursorPosition + (updatedLength - originalLength);
            input.setSelectionRange(cursorPosition, cursorPosition);
        }

        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#tabledata')) {
                $('#tabledata thead tr').clone(true).addClass('filters').appendTo('#tabledata thead');

                table = $('#tabledata').DataTable({
                    orderCellsTop: true,
                    fixedHeader: true,
                    processing: true,
                    ajax: {
                        url: "{{ route('obat-tindakan') }}",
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
                            data: 'kode_obat_tindakan',
                            name: 'kode_obat_tindakan'
                        },
                        {
                            data: 'nama_obat_tindakan',
                            name: 'nama_obat_tindakan'
                        },
                        {
                            data: 'exp_date',
                            name: 'exp_date'
                        },
                        {
                            data: 'harga',
                            name: 'harga',
                            render: $.fn.dataTable.render.number('.', ',', 0, 'Rp. ')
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
                                    return 'Details of ' + data['nama_obat_tindakan'];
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

            // Format Rupiah saat input harga (tanpa Rp.)
            $('#harga').on('input', function() {
                formatRupiahInput(this);
            });

            // Submit form
            $('#formData').on('submit', function(e) {
                e.preventDefault();

                let hargaNumber = parseInt($('#harga').val().replace(/[^0-9]/g, '')) || 0;
                $('#harga').val(hargaNumber);

                $.ajax({
                    type: "post",
                    url: "{{ route('obat-tindakan-store') }}",
                    data: $(this).serialize(),
                    dataType: "json",
                    success: function(result) {
                        if (result.status == 'success') {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: result.message,
                                customClass: {
                                    confirmButton: 'btn btn-primary'
                                },
                                buttonsStyling: false
                            }).then(() => {
                                $('#modalFormObatTindakan').modal('hide');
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
                                    confirmButton: 'btn btn-primary'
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
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        });
                    }
                });
            });

        });

        // Form tambah/edit
        function form_content(id = '') {
            $('#formData')[0].reset();
            $('#id_obat_tindakan').val(id);

            $.ajax({
                url: "{{ route('obat-tindakan-form') }}",
                type: 'GET',
                data: {
                    id: id
                },
                success: function(response) {
                    const data = response.data;
                    $('#modalFormLabel').text(response.title);

                    $('#kode_obat_tindakan').val(data?.kode_obat_tindakan ?? '');
                    $('#nama_obat_tindakan').val(data?.nama_obat_tindakan ?? '');
                    $('#exp_date').val(data?.exp_date ?? '');
                    $('#harga').val(data?.harga?.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") ?? '');

                    $('#modalFormObatTindakan').modal('show');
                },
                error: function() {
                    Swal.fire("Error", "Gagal memuat data obat/tindakan", "error");
                }
            });
        }

        // Hapus data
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
                        url: "{{ route('obat-tindakan-destroy') }}",
                        data: {
                            id: id
                        },
                        dataType: "json",
                        success: function(result) {
                            Swal.fire({
                                icon: result.status == 'success' ? "success" : "error",
                                title: result.status == 'success' ? "Berhasil" : "Gagal",
                                text: result.message,
                                customClass: {
                                    confirmButton: 'btn btn-primary'
                                },
                                buttonsStyling: false
                            });
                            if (table) {
                                table.ajax.reload(null, false);
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: "error",
                                title: "Terjadi Kesalahan",
                                text: "Data tidak terhapus " + error,
                                customClass: {
                                    confirmButton: 'btn btn-primary'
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
