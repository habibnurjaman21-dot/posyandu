<html><head>
<title><?= $judul; ?></title>

  <style type="text/css">
    table {
      border-style: double;
      border-width: 3px;
      border-color: white;
    }
    table tr .text2 {
      text-align: right;
      font-size: 14px;
    }
    table tr .text {
      text-align: center;
      font-size: 14px;
    }
    table tr td {
      font-size: 14px;
    }

    .besar{
        text-transform: uppercase;
      }

  </style>
</head><body>

  <center>
    <table width="730">
      <tr>
        <td width="60"><img src="<?= $gambar; ?>" width="70" height="70"></td>
        <td width="400">
        <center>
          <font size="5" class="besar"><b>LAPORAN DATA VITAMIN</b></font><br>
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
        <td class="text2">Pekanbaru, <?= date('d F Y'); ?></td>
      </tr>
    </table>
    </table>

    <table width="900" style="text-align: left;margin-top: 5px;">
      <tr style="margin-bottom: 5">
        <td width="30px"><b>No</b></td>
        <td width="120px"><b>NIK Anak</b></td>
        <td width="150px"><b>Nama</b></td>
        <td width="120px"><b>Vitamin</b></td>
        <td width="100px"><b>Dosis</b></td>
        <td><b>Tanggal</b></td>
      </tr>
      <?php $no=1; foreach ($dataVitamin as $row): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nik_anak']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['nama_vitamin']; ?></td>
        <td><?= $row['dosis']; ?></td>
        <td><?= date('d-m-Y', strtotime($row['tanggal_pemberian'])); ?></td>
      </tr>
      <?php endforeach ?>
    </table>

    <br><br>
    <table width="900">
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