<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <link rel="apple-touch-icon" sizes="76x76" href="<?= base_url(); ?>assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="https://img.icons8.com/windows/96/000000/children-faces.png" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>
    LOGIN
  </title>
  <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css'">
  <!-- CSS Files -->
  <link href="<?= base_url(); ?>assets/css/material-dashboard.css" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="<?= base_url() ?>assets/demo/demo.css" rel="stylesheet" />
  <link href="<?= base_url() ?>assets/style.css" rel="stylesheet" />
</head>

<body style="background-image: url('<?= base_url(); ?>assets/img/kegiatan_posyandu.jpg'); background-size: cover; background-position: center center; background-attachment: fixed; height: 100vh;">
  <div class="container">
    <img src="<?= base_url() ?>assets/img/uaspos.png" height="150" style="padding-top: 15px" class="rounded mx-auto d-block mb-10" />
    <h3 class="text-center" style="color: #FFFFFF"><strong>Posyandu Pinggan Emas Lingkar Permata</strong></h3> <!-- Change color to black -->
  </div>

  <div class="container">
    <div class="row d-flex justify-content-center">
      <div class="col-md-5">
        <div class="card" style="background-color: rgba(255, 255, 255, 0.8);">
          <div class="card-header card-header-primary">
            <h4 class="card-title text-center">LOGIN ADMIN</h4>
            <?= $this->session->tempdata('err'); ?>
            <?= $this->session->tempdata('message'); ?>
            <p class="card-category"></p>
          </div>
          <div class="card-body">
            <form action="<?= base_url() ?>auth/postLogin" method="POST">
              <div class="form-group">
                <label class="bmd-label-floating" name="username" style="color:black;">Username</label>
                <input type="text" class="form-control" name="username" required>
              </div>
              <div class="form-group">
                <label class="bmd-label-floating" name="password" style="color:black;">Password</label>
                <input type="password" class="form-control" name="password" required>
              </div>
              <button type="submit" class="btn btn-success btn-block pull-right">Masuk</button>
            </form>
            <div class="container">
               <center><a href="<?= base_url() ?>auth/forgotPassword" style="color: black;">Lupa Password?</a></center> 
              <div class="row">
                <div style="text-align:center">
                  <a href="<?= base_url() ?>auth" class="btn btn-primary ml-2">Login Admin</a>
                  <a href="<?= base_url() ?>auth/loginKader" class="btn btn-primary ml-2">Login Kader</a>
                  <a href="<?= base_url() ?>auth/loginUser" class="btn btn-primary ml-2">Login Orang Tua</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
