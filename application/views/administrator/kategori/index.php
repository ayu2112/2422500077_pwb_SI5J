<?php

/** @var array $list_kategori */ ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Kategori</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Kategori</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <h5 class="card-title font-weight-bold m-0 mr-3">Daftar Kategori</h5>
                <a href="<?= base_url('admin/kategori/tambah') ?>" class="btn btn-primary btn-sm">
                  <i class="fa fa-plus"></i> Kategori
                </a>
              </div>

              <?php if ($this->session->flashdata('message')): ?>
                <?= $this->session->flashdata('message') ?>
              <?php endif ?>

              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="15%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($list_kategori as $kat): ?>
                    <tr>
                      <td><?= $no++ ?></td>
                      <td><?= $kat['nama'] ?></td>
                      <td><?= $kat['deskripsi'] ?></td>
                      <td>
                        <a href="<?= base_url('admin/kategori/ubah/' . $kat['id_kategori']) ?>" class="badge badge-success">Ubah</a>
                        <a href="<?= base_url('admin/kategori/hapus/' . $kat['id_kategori']) ?>" class="badge badge-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                      </td>
                    </tr>
                  <?php endforeach ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>