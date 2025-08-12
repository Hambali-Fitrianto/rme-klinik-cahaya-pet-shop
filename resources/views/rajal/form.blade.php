<style>
    .modal-xl {
        max-width: 90% !important;
    }

    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>
<div class="modal fade" id="modalFormPasien" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFormLabel">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formData">
                <input type="hidden" name="id_rajal" id="id_rajal"
                    value="{{ isset($data['id_rajal']) ? $data['id_rajal'] : '' }}">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="no_rm" class="form-label">No RM</label>
                            <div class="input-group">
                                <input type="text" id="no_rm" name="no_rm" class="form-control"
                                    value="{{ isset($data['no_rm']) ? $data['no_rm'] : '' }}" readonly
                                    placeholder="{{ isset($data['status_pasien']) && $data['status_pasien'] == 'pasien_lama' ? '' : ' No RM Ter-generate otomatis jika pasien baru' }}">
                                <button type="button" class="btn btn-outline-primary" id="btnCariPasien"
                                    disabled>Cari</button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="id_pendaftaran" class="form-label">ID Pendaftaran</label>
                            <input type="text" id="id_pendaftaran" name="id_pendaftaran" class="form-control"
                                readonly value="{{ isset($data['id_pendaftaran']) ? $data['id_pendaftaran'] : '' }}"
                                placeholder="{{ isset($data['status_pasien']) && $data['status_pasien'] == 'pasien_lama' ? '' : 'ID Pendaftaran Ter-generate otomatis jika pasien baru' }}">
                        </div>

                        <div class="col-md-12">
                            <input type="hidden" id="status_pasien_hidden" name="status_pasien" value="pasien_baru">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="status_pasien"
                                    {{ isset($data['status_pasien']) && $data['status_pasien'] == 'pasien_lama' ? 'checked' : '' }}
                                    disabled>
                                <label class="form-check-label" for="status_pasien">
                                    Pasien Lama (Centang jika pasien lama & masukkan no RM)
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="nama_hewan" class="form-label">Nama Hewan Peliharaan</label>
                            <input type="text" id="nama_hewan" name="nama_hewan" class="form-control"
                                value="{{ isset($data['nama_hewan']) ? $data['nama_hewan'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="nama_pemilik" class="form-label">Nama Pemilik</label>
                            <input type="text" id="nama_pemilik" name="nama_pemilik" class="form-control"
                                value="{{ isset($data['nama_pemilik']) ? $data['nama_pemilik'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="jenis_hewan" class="form-label">Jenis Hewan</label>
                            <input type="text" id="jenis_hewan" name="jenis_hewan" class="form-control"
                                value="{{ isset($data['jenis_hewan']) ? $data['jenis_hewan'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <input type="text" id="jenis_kelamin" name="jenis_kelamin" class="form-control"
                                value="{{ isset($data['jenis_kelamin']) ? $data['jenis_kelamin'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="no_telepon" class="form-label">No Telepon</label>
                            <input type="text" id="no_telepon" name="no_telepon" class="form-control"
                                value="{{ isset($data['no_telepon']) ? $data['no_telepon'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                            <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control"
                                value="{{ isset($data['tanggal_masuk']) ? $data['tanggal_masuk'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea id="alamat" name="alamat" class="form-control" rows="2">{{ isset($data['alamat']) ? $data['alamat'] : '' }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="keluhan" class="form-label">Keluhan</label>
                            <textarea id="keluhan" name="keluhan" class="form-control" rows="2">{{ isset($data['keluhan']) ? $data['keluhan'] : '' }}</textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="operasi"
                                        id="jenis_operasi" name="jenis[]"
                                        {{ in_array('operasi', $jenisArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="jenis_operasi">
                                        Operasi
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="rawat_inap"
                                        id="jenis_rawat_inap" name="jenis[]"
                                        {{ in_array('rawat_inap', $jenisArray) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="jenis_rawat_inap">
                                        Rawat Inap/Titip Sehat
                                    </label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <div>
                            <label for="selectObatTindakan" class="form-label">Obat Tindakan</label>
                            <div class="input-group mb-3">

                                <select id="selectObatTindakan" class="form-select" name="tindakan">
                                    <option value="">-- Pilih Obat Tindakan --</option>
                                    @foreach ($obat_tindakan as $obat)
                                        <option value="{{ $obat->id_obat_tindakan }}"
                                            data-kode="{{ $obat->kode_obat_tindakan }}"
                                            data-nama="{{ $obat->nama_obat_tindakan }}"
                                            data-exp-date="{{ $obat->exp_date }}" data-harga="{{ $obat->harga }}">
                                            {{ $obat->nama_obat_tindakan }} - Rp.
                                            {{ number_format($obat->harga, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="button" class="btn btn-outline-success"
                                    id="btnTambahObat">Tambah</button>
                            </div>

                            <table class="table table-bordered mt-3" id="tableObatTindakan">
                                <thead class="table-warning">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Obat/Tindakan</th>
                                        <th>Nama Obat/Tindakan</th>
                                        <th>EXP Date</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyObatTindakan"></tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <label class="form-label"><strong>Kebijakan</strong></label>
                            <textarea class="form-control" rows="7" readonly>Kebijakan Umum:
    1. Setiap tindakan medis dilakukan sesuai dengan prosedur dan standar operasional yang berlaku.
    2. Seluruh proses pelayanan harus berjalan secara efisien, konsisten, dan profesional.
    3. Evaluasi terhadap tindakan dilakukan secara berkala. Persetujuan tertulis diperlukan sebelum pelaksanaan tindakan medis.
    4. Pasien berhak mendapatkan informasi lengkap dan jelas terkait tindakan yang akan dilakukan.
    5. Privasi dan kerahasiaan data pasien dijaga dengan ketat sesuai regulasi yang berlaku.</textarea>
                            <div class="form-check mt-3">
                                <input class="form-check-input" name="kebijakan" value="setuju" type="checkbox"
                                    id="setuju">

                                <label class="form-check-label" for="setuju">
                                    <strong>Saya telah membaca, memahami, dan menyetujui kebijakan serta tindakan yang
                                        akan diambil.</strong>
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="submit" class="btn btn-warning" data-bs-dismiss="modal">Simpan</button>
                    <button type="button" class="btn btn-secondary">Kembali</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Status pasien toggle
    $('#status_pasien').on('change', function() {
        const isPasienLama = $(this).is(':checked');
        $('#no_rm').prop('readonly', !isPasienLama).val('');
        $('#btnCariPasien').prop('disabled', !isPasienLama);
        $('#id_pendaftaran').val('');

        if (!isPasienLama) {
            // Reset semua field jika bukan pasien lama
            $('#formData')[0].reset();
            $('#no_rm').prop('readonly', true);
            $('#btnCariPasien').prop('disabled', true);

            // Kosongkan tindakan list dan render ulang
            obatTindakanList = [];
            renderTable();

            // Reset jenis checkbox
            $('#jenis_operasi').prop('checked', false);
            $('#jenis_rawat_inap').prop('checked', false);
        }
    });

    // Tombol Cari Pasien berdasarkan No RM
    $('#btnCariPasien').on('click', function() {
        const noRm = $('#no_rm').val().trim();

        if (noRm === '') {
            alert('Silakan isi No RM terlebih dahulu.');
            return;
        }

        $.ajax({
            url: "{{ route('rajal-findByNorm') }}",
            type: 'GET',
            data: {
                no_rm: noRm
            },
            success: function(res) {
                if (res.status === 'success') {
                    const data = res.data;

                    $('#id_rajal').val(data.id_rajal);
                    $('#id_pendaftaran').val(data.id_pendaftaran);
                    $('#nama_hewan').val(data.nama_hewan);
                    $('#nama_pemilik').val(data.nama_pemilik);
                    $('#jenis_hewan').val(data.jenis_hewan);
                    $('#jenis_kelamin').val(data.jenis_kelamin);
                    $('#no_telepon').val(data.no_telepon);
                    $('#tanggal_masuk').val(data.tanggal_masuk);
                    $('#alamat').val(data.alamat);
                    $('#keluhan').val(data.keluhan);

                    // Set jenis checkbox dari array jenisArray
                    const jenisArr = res.jenisArray || [];
                    $('#jenis_operasi').prop('checked', jenisArr.includes('operasi'));
                    $('#jenis_rawat_inap').prop('checked', jenisArr.includes('rawat_inap'));

                    // Set tindakan list dari response dan render tabel
                    if (Array.isArray(res.tindakan)) {
                        obatTindakanList = res.tindakan.map(item => ({
                            id_obat_tindakan: item.id_obat_tindakan,
                            kode_obat_tindakan: item.kode_obat_tindakan,
                            nama_obat_tindakan: item.nama_obat_tindakan,
                            exp_date: item.exp_date,
                            harga: item.harga,
                        }));
                        renderTable();
                    } else {
                        // Jika tindakan kosong, reset juga tabel
                        obatTindakanList = [];
                        renderTable();
                    }
                } else {
                    alert('Data tidak ditemukan!');
                }
            },
            error: function() {
                alert('Gagal mengambil data pasien!');
            }
        });
    });
</script>

<script>
    let obatTindakanList = [];

    // Fungsi load data tindakan dari server saat edit
    function loadTindakanForEdit(tindakanData) {
        obatTindakanList = tindakanData.map(item => ({
            id_obat_tindakan: item.id_obat_tindakan,
            kode_obat_tindakan: item.kode_obat_tindakan,
            nama_obat_tindakan: item.nama_obat_tindakan,
            exp_date: item.exp_date,
            harga: item.harga,
        }));
        renderTable();
    }

    // Tambah obat tindakan dari dropdown
    $('#btnTambahObat').on('click', function() {
        const selectedOption = $('#selectObatTindakan option:selected');
        const id = selectedOption.val();
        if (!id) return alert('Pilih obat tindakan dulu');

        // Cek duplikat berdasarkan id_obat_tindakan
        if (obatTindakanList.some(item => item.id_obat_tindakan == id)) {
            return alert('Obat/Tindakan sudah ditambahkan');
        }

        obatTindakanList.push({
            id_obat_tindakan: id,
            kode_obat_tindakan: selectedOption.data('kode'),
            nama_obat_tindakan: selectedOption.data('nama'),
            exp_date: selectedOption.data('exp-date'),
            harga: selectedOption.data('harga'),
        });

        renderTable();
    });

    // Render tabel tindakan
    function renderTable() {
        const tbody = $('#bodyObatTindakan');
        tbody.empty();

        obatTindakanList.forEach((item, index) => {
            tbody.append(`
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.kode_obat_tindakan}</td>
                    <td>${item.nama_obat_tindakan}</td>
                    <td>${item.exp_date}</td>
                    <td>Rp. ${Number(item.harga).toLocaleString('id-ID')}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm btnHapus" data-id="${item.id_obat_tindakan}">Hapus</button>
                    </td>
                </tr>
            `);
        });

        updateHiddenTindakanInput();
    }

    // Hapus tindakan dari list
    $(document).on('click', '.btnHapus', function() {
        const id = $(this).data('id');
        obatTindakanList = obatTindakanList.filter(item => item.id_obat_tindakan != id);
        renderTable();
    });

    // Update input hidden untuk form submit
    function updateHiddenTindakanInput() {
        $('.hidden-tindakan').remove();

        obatTindakanList.forEach((item, index) => {
            $('<input>').attr({
                type: 'hidden',
                name: `tindakan[${index}][id_obat_tindakan]`,
                value: item.id_obat_tindakan,
                class: 'hidden-tindakan'
            }).appendTo('#formData');

            $('<input>').attr({
                type: 'hidden',
                name: `tindakan[${index}][kode_obat_tindakan]`,
                value: item.kode_obat_tindakan,
                class: 'hidden-tindakan'
            }).appendTo('#formData');

            $('<input>').attr({
                type: 'hidden',
                name: `tindakan[${index}][nama_obat_tindakan]`,
                value: item.nama_obat_tindakan,
                class: 'hidden-tindakan'
            }).appendTo('#formData');

            $('<input>').attr({
                type: 'hidden',
                name: `tindakan[${index}][harga]`,
                value: item.harga,
                class: 'hidden-tindakan'
            }).appendTo('#formData');
        });
    }
</script>
