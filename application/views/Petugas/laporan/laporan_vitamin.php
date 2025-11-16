<div class="content">
  <div class="row">
    <div class="col-lg-12">
      <h2 class="text-center">Laporan Data Suplementasi</h2>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <!-- Form untuk Filter Tanggal dan Kategori Vitamin -->
      <form action="<?= base_url('petugas/filterVitamin') ?>" method="POST">
        <div class="row">
          <div class="col-4">
            <div class="form-group">
              <label class="bmd-label-floating"><b><u>Dari Tanggal</u></b></label>
              <input type="date" class="form-control" name="tanggal_awal" required>
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label class="bmd-label-floating"><b><u>Sampai Tanggal</u></b></label>
              <input type="date" class="form-control" name="tanggal_akhir" required>
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label class="bmd-label-floating"><b><u>Pilih Kategori Vitamin</u></b></label>
              <select class="custom-select" name="kategori_vitamin" required>
                <option selected>Pilih Kategori Vitamin...</option>
                <option value="Vitamin A">Vitamin A</option>
                <option value="Vitamin B">Vitamin B</option>
                <option value="Vitamin C">Vitamin C</option>
              </select>
            </div>
          </div>
          <button type="submit" class="btn btn-primary ml-3">Filter Data</button>
        </div>
      </form>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Data Suplementasi</h4>
          <p class="card-category">Laporan Data Suplementasi</p>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="table_vitamin">
              <thead class=" text-primary">
                <th>No</th>
                <th>NIK</th>
                <th>Nama Balita</th>
                <th>Nama Vitamin</th>
                <th>Dosis</th>
                <th>Tanggal Pemberian</th>
                <th>Status</th>
                <th>Aksi</th>
              </thead>
              <tbody>
                <?php $i = 1;
                foreach ($vitamin_data as $vitamin): ?>
                  <tr>
                    <td><?= $i ?></td>
                    <td><?= $vitamin['nik'] ?></td>
                    <td><?= $vitamin['nama_anak'] ?></td>
                    <td><?= $vitamin['nama_vitamin'] ?></td>
                    <td><?= $vitamin['dosis'] ?></td>
                    <td><?= format_indo($vitamin['tanggal_pemberian']) ?></td>
                    <td>
                      <?php if ($vitamin['status'] == '0'): ?>
                        <p class="badge badge-danger">Belum</p>
                      <?php else: ?>
                        <p class="badge badge-success">Sudah</p>
                      <?php endif; ?>
                    </td>
                    <td>
                      <a class="badge badge-warning btn-lg"
                        href="<?= base_url() ?>petugas/editVitamin/<?= base64_encode($vitamin['id_vitamin']); ?>"
                        role="button">Edit</a>
                      <a class="badge badge-danger btn-lg"
                        href="<?= base_url() ?>petugas/hapusVitamin/<?= base64_encode($vitamin['id_vitamin']); ?>"
                        onclick="return confirm('Apakah Anda ingin menghapus data ini?');">Delete</a>
                    </td>
                  </tr>
                  <?php $i++; endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function () {
    $('#table_vitamin').DataTable();
  });
</script>