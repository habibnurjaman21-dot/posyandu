<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title">Data Suplementasi (Hasil Filter)</h4>
                    <p class="card-category">Menampilkan data suplementasi yang telah difilter</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <h5>Filter Tanggal: <?= format_indo($tanggal_awal) ?> - <?= format_indo($tanggal_akhir) ?></h5>
                        <h5>Kategori Vitamin: <?= $getKategori ?></h5>
                    </div>
                    <hr>

                    <!-- Tabel Data Vitamin -->
                    <div class="table-responsive">
                        <table class="table" id="table_id">
                            <thead class=" text-primary">
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Jenis Vitamin</th>
                                <th>Dosis</th>
                                <th>Tanggal Pemberian</th>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($dataVitamin_filter as $value) : ?>
                                    <tr>
                                        <td><?= $i ?></td>
                                        <td><?= $value['nik'] ?></td>
                                        <td><?= $value['nama'] ?></td>
                                        <td><?= $value['nama_vitamin'] ?></td>
                                        <td><?= $value['dosis'] ?></td>
                                        <td><?= format_indo($value['tanggal_pemberian']) ?></td>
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
    $(document).ready(function() {
        $('#table_id').DataTable();
    });
</script>
