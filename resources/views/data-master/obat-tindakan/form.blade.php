<style>
    .modal-xl {
        max-width: 90% !important;
    }

    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>
<div class="modal fade" id="modalFormObatTindakan" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFormLabel">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formData">
                <input type="hidden" name="id_obat_tindakan" id="id_obat_tindakan"
                    value="{{ isset($data['id_obat_tindakan']) ? $data['id_obat_tindakan'] : '' }}">

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="kode_obat_tindakan" class="form-label">Kode Obat/Tindakan</label>
                            <input type="text" id="kode_obat_tindakan" name="kode_obat_tindakan" class="form-control"
                                value="{{ isset($data['kode_obat_tindakan']) ? $data['kode_obat_tindakan'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="nama_obat_tindakan" class="form-label">Nama Obat/Tindakan</label>
                            <input type="text" id="nama_obat_tindakan" name="nama_obat_tindakan" class="form-control"
                                value="{{ isset($data['nama_obat_tindakan']) ? $data['nama_obat_tindakan'] : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label for="exp_date" class="form-label">EXP Date</label>
                            <input type="date" id="exp_date" name="exp_date" class="form-control"
                                value="{{ isset($data['exp_date']) ? $data['exp_date'] : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="text" id="harga" name="harga" class="form-control"
                                value="{{ isset($data['harga']) ? $data['harga'] : '' }}">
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
