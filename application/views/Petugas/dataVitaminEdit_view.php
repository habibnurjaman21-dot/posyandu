<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-edit"></i> Edit Data Suplementasi
        </div>
        <div class="card-body">
            <form method="post" action="<?= base_url('petugas/UbahDataVitamin/' . $dataVitamin[0]['id']) ?>">
                <div class="form-group row">
                    <label for="nik_anak" class="col-sm-3 col-form-label">NIK Balita</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nik_anak" name="nik_anak"
                            value="<?= $dataVitamin[0]['nik_anak'] ?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="nama_vitamin" class="col-sm-3 col-form-label">Jenis Vitamin</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="nama_vitamin" name="nama_vitamin" required>
                            <option value="">-- Pilih Jenis Vitamin --</option>
                            <option value="Vitamin A" <?= ($dataVitamin[0]['nama_vitamin'] == 'Vitamin A') ? 'selected' : '' ?>>Vitamin A</option>
                            <option value="Vitamin C" <?= ($dataVitamin[0]['nama_vitamin'] == 'Vitamin C') ? 'selected' : '' ?>>Vitamin C</option>
                            <option value="Vitamin D" <?= ($dataVitamin[0]['nama_vitamin'] == 'Vitamin D') ? 'selected' : '' ?>>Vitamin D</option>
                            <option value="Vitamin E" <?= ($dataVitamin[0]['nama_vitamin'] == 'Vitamin E') ? 'selected' : '' ?>>Vitamin E</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="dosis" class="col-sm-3 col-form-label">Dosis</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="dosis" name="dosis" required>
                            <option value="">-- Pilih Dosis --</option>
                            <option value="1x Sehari" <?= ($dataVitamin[0]['dosis'] == '1x Sehari') ? 'selected' : '' ?>>1x
                                Sehari</option>
                            <option value="2x Sehari" <?= ($dataVitamin[0]['dosis'] == '2x Sehari') ? 'selected' : '' ?>>2x
                                Sehari</option>
                            <option value="3x Sehari" <?= ($dataVitamin[0]['dosis'] == '3x Sehari') ? 'selected' : '' ?>>3x
                                Sehari</option>
                            <option value="Sesuai aturan" <?= ($dataVitamin[0]['dosis'] == 'Sesuai aturan') ? 'selected' : '' ?>>Sesuai aturan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="tanggal_pemberian" class="col-sm-3 col-form-label">Tanggal Pemberian</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" id="tanggal_pemberian" name="tanggal_pemberian"
                            value="<?= $dataVitamin[0]['tanggal_pemberian'] ?>" required>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-9 offset-sm-3">
                        <a href="<?= base_url('petugas/DataVitamin') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>