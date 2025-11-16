<div class="container-fluid">
    <!-- Flash Message -->
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-filter"></i> Filter Data Suplementasi
        </div>
        <div class="card-body">
            <form action="<?= base_url('Petugas/getFilterVitamin') ?>" method="post">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Dari Tanggal</label>
                            <input type="date" class="form-control" name="tanggal_awal" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Sampai Tanggal</label>
                            <input type="date" class="form-control" name="tanggal_akhir" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Jenis Vitamin</label>
                            <select name="getKategori" class="form-control" required>
                                <option value="">Pilih Jenis Vitamin</option>
                                <option value="Semua">Semua Vitamin</option>
                                <option value="Vitamin A">Vitamin A</option>
                                <option value="Vitamin C">Vitamin C</option>
                                <option value="Vitamin D">Vitamin D</option>
                                <option value="Vitamin E">Vitamin E</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <button type="submit" class="btn btn-success"
                                formaction="<?= base_url('Petugas/cetak_vitamin') ?>">
                                <i class="fas fa-print"></i> Cetak
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Button Row -->
    <div class="row mb-3">
        <div class="col-md-6">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahVitamin">
                <i class="fas fa-plus"></i> Tambah Data Suplementasi
            </button>
        </div>
        <div class="col-md-6 text-right">
            <span class="badge badge-info">Total Data: <?= $countVitamin ?></span>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-table"></i> Data Suplementasi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK Balita</th>
                            <th>Nama Balita</th>
                            <th>Jenis Vitamin</th>
                            <th>Dosis</th>
                            <th>Tanggal Pemberian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($DataVitamin)): ?>
                            <?php $no = 1;
                            foreach ($DataVitamin as $v): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $v['nik_anak'] ?></td>
                                    <td><?= isset($v['nama_anak']) ? $v['nama_anak'] : $v['nama'] ?></td>
                                    <td><?= $v['nama_vitamin'] ?></td>
                                    <td><?= $v['dosis'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($v['tanggal_pemberian'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('petugas/DataVitamin_edit/' . base64_encode($v['id'])) ?>"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= base_url('petugas/hapusDataVitamin/' . base64_encode($v['id'])) ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data suplementasi ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data vitamin</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Data Vitamin -->
<div class="modal fade" id="modalTambahVitamin" tabindex="-1" role="dialog" aria-labelledby="modalTambahVitaminLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTambahVitaminLabel">Tambah Data Vitamin</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('Petugas/TambahDataVitamin') ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>NIK Balita</label>
                        <select class="form-control" name="nik" required>
                            <option value="">-- Pilih Balita --</option>
                            <?php if (!empty($dataAnak)): ?>
                                <?php foreach ($dataAnak as $anak): ?>
                                    <option value="<?= $anak['nik'] ?>"><?= $anak['nik'] ?> - <?= $anak['nama'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis Vitamin</label>
                        <select class="form-control" name="jenis_vitamin" required>
                            <option value="">-- Pilih Jenis Vitamin --</option>
                            <option value="Vitamin A">Vitamin A</option>
                            <option value="Vitamin C">Vitamin C</option>
                            <option value="Vitamin D">Vitamin D</option>
                            <option value="Vitamin E">Vitamin E</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pemberian</label>
                        <input type="date" class="form-control" name="tanggal_vitamin" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript untuk DataTable -->
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>