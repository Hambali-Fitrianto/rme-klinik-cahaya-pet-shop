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
                            <input type="text" id="no_rm" name="no_rm" class="form-control" readonly
                                value="{{ isset($data['no_rm']) ? $data['no_rm'] : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label for="id_pendaftaran" class="form-label">ID Pendaftaran</label>
                            <input type="text" id="id_pendaftaran" name="id_pendaftaran" class="form-control"
                                readonly value="{{ isset($data['id_pendaftaran']) ? $data['id_pendaftaran'] : '' }}"
                                placeholder="Auto">
                        </div>

                        <div class="col-md-12">
                            <label for="status_pasien" class="form-label">Status Pasien</label>
                            <select id="status_pasien" name="status_pasien" class="form-select">
                                <option value="pasien_lama"
                                    {{ isset($data['status_pasien']) && $data['status_pasien'] == 'pasien_lama' ? 'selected' : '' }}>
                                    Pasien Lama
                                </option>
                                <option value="pasien_baru"
                                    {{ isset($data['status_pasien']) && $data['status_pasien'] == 'pasien_baru' ? 'selected' : '' }}>
                                    Pasien Baru
                                </option>
                            </select>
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
                                        {{ isset($data['jenis']) && in_array('operasi', $data['jenis']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="jenis_operasi">
                                        Operasi
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="rawat_inap"
                                        id="jenis_rawat_inap" name="jenis[]"
                                        {{ isset($data['jenis']) && in_array('rawat_inap', $data['jenis']) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="jenis_rawat_inap">
                                        Rawat Inap/Titip Sehat
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>


                    <hr class="my-4">
                    <div>
                        <select id="selectTindakan" class="form-select mb-5">
                            <option value="show">-- Pilih --</option>
                        </select>

                        <div id="tindakanTable" style="display: none; margin-top: 20px;">
                            <table class="table table-bordered mt-2">
                                <thead class="table-success">
                                    <tr>
                                        <th>No</th>
                                        <th>Tindakan</th>
                                        <th>Biaya</th>
                                    </tr>
                                </thead>
                                <tbody id="tindakanBody">

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="form-label">Kebijakan</label>
                        <textarea class="form-control" rows="4" readonly>
                        1. Lorem ipsum dolor sit amet, consectetur...
                        2. Proses dilakukan efisien dan konsisten.
                        3. Evaluasi berkala, persetujuan wajib.
                                    </textarea>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="setuju">
                            <label class="form-check-label" for="setuju">
                                Saya menyatakan telah membaca, memahami, dan menyetujui kebijakan serta tindakan.
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const dummyTindakan = [{
            nama: 'Vaksin',
            biaya: 'Rp. 300.000,00,-'
        },
        {
            nama: 'Sterilisasi',
            biaya: 'Rp. 750.000,00,-'
        },
        {
            nama: 'Pemeriksaan Umum',
            biaya: 'Rp. 150.000,00,-'
        },
        {
            nama: 'Operasi Minor',
            biaya: 'Rp. 1.200.000,00,-'
        },
        {
            nama: 'Perawatan Luka',
            biaya: 'Rp. 250.000,00,-'
        }
    ];

    $('#selectTindakan').on('click', function() {
        // Tampilkan tabel
        $('#tindakanTable').show();

        // Kosongkan isi sebelumnya jika ada
        $('#tindakanBody').empty();

        // Tambahkan data dummy ke tabel
        $.each(dummyTindakan, function(index, item) {
            const row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.nama}</td>
                    <td>${item.biaya}</td>
                </tr>
            `;
            $('#tindakanBody').append(row);
        });
    });
</script>
