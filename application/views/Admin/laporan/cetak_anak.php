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
          <font size="5" class="besar"><b>Data Balita</b></font><br>
         <?php if(isset($kode) && $kode != '') { ?>
  <font size="5" class="besar"><b><?= $kode; ?></b></font>
<?php } ?>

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

    <table width="730" style="text-align: left;margin-top: 5px;">
      <tr style="margin-bottom: 5">
        <td width="50px"><b>No</b></td>
        <td width="250px"><b>Nik</b></td>
        <td><b>Nama</b></td>
        <td><b>Nama Posyandu</b></td>
        <td><b>Jenis Kelamin</b></td>
      </tr>
      <?php $no=1; foreach ($dataanak as $row): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nik']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['kode_posyandu']; ?></td>
        <td><?= $row['jk']; ?></td>
      </tr>
      <?php endforeach ?>
    </table>
  </center>
</body></html>