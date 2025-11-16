<html><head>
<title><?= $judul; ?></title>

  <style type="text/css">
 table {
    border-collapse: collapse;
    width: 100%;
    page-break-inside: auto;
  }
  thead {
    display: table-header-group;
  }
  tr, td, th {
    border: 1px solid #000;
    padding: 5px;
    font-size: 14px;
    page-break-inside: avoid;
    page-break-after: auto;
    text-align: left;
  }
  th {
    background: #f2f2f2;
    font-weight: bold;
  }
  .text2 {
    text-align: right;
    font-size: 14px;
  }
  .besar {
    text-transform: uppercase;
    font-size: 16px;
  }
  h2.judul-utama {
    text-align: center;
    margin: 10px 0;
    text-transform: uppercase;
    font-size: 16px;
  }
  </style>
</head><body>

  <center>
    <table width="730">
      <tr>
        <td width="60"><img src="<?= $gambar; ?>" width="70" height="70"></td>
        <td width="400">
        <center>
          <font size="5" class="besar"><b><?= $dataposyandu['nama_posyandu']; ?></b></font><br>
          <font size="2"><i><?= $dataposyandu['alamat']; ?></i></font>
        </center>
        </td>
      </tr>
      <tr>
        <td colspan="2"><hr></td>
      </tr>
    <table width="730">
      <tr>
        <td class="text2">Pekanbaru, <?= format_indo(date('Y-m-d')); ?></td>
      </tr>
    </table>
    </table>
      <h2 class="judul-utama">Laporan Perkembangan Balita</h2>
    <table width="730" style="text-align: left;margin-top: 5px;">
      <tr style="margin-bottom: 5">
        <td width="50px"><b>No</b></td>
        <td width="100px"><b>Id KMS</b></td>
        <td width="150px"><b>Nama Anak</b></td>
        <td width="180px"><b>Tanggal Periksa</b></td>
        <td width="100px"><b>Jenis Kelamin</b></td>
        <td width="100px"><b>Umur</b></td>
        <td width="100px"><b>Berat Badan</b></td>
        <td><b>Status Gizi</b></td>
      </tr>
      <?php $no=1; foreach ($datakms as $row): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['id_kms']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['tanggal_periksa']; ?></td>
        <td><?= $row['jk']; ?></td>
        <td><?= $row['umur']; ?> bln</td>
        <td><?= $row['berat_badan']; ?> kg</td>
        <td><?= $row['status_gizi']; ?></td>
      </tr>
      <?php endforeach ?>
    </table>
    <br><br>
    <table width="730">
      <tr>
        <td width="600"></td>
        <td width="300" class="text-align: right;">
          <p>Petugas Posyandu</p>
          <br><br><br>
          <p><b><?= $user['nama']; ?></b></p>
          <p>NIK: <?= $user['nik']; ?></p>
        </td>
      </tr>
    </table>
  </center>
</body></html>