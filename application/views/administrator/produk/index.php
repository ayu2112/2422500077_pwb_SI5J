<?php

/** @var array $list_produk */ ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Produk</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Produk</li>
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
                <h5 class="card-title font-weight-bold m-0 mr-3">Semua Produk</h5>
                <a href="<?= base_url('admin/produk/tambah') ?>" class="btn btn-primary btn-sm">
                  <i class="fa fa-plus"></i> Produk
                </a>
              </div>

              <?php if ($this->session->flashdata('message')): ?>
                <?= $this->session->flashdata('message') ?>
              <?php endif ?>

              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th width="22%">Nama Produk</th>
                    <th width="15%">Kategori</th>
                    <th width="15%">Harga</th>
                    <th width="8%">Stok</th>
                    <th width="22%">Deskripsi</th>
                    <th width="13%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($list_produk as $p): ?>
                    <tr>
                      <td class="text-center"><?= $no++ ?></td>
                      <td><?= isset($p['pd_nama']) ? $p['pd_nama'] : $p['nama'] ?></td>
                      <td><?= isset($p['kt_nama']) ? $p['kt_nama'] : (isset($p['kategori']) ? $p['kategori'] : '') ?></td>
                      <td class="text-nowrap">Rp. <?= number_format($p['harga']) ?></td>
                      <td class="text-center"><?= $p['stok'] ?></td>
                      <td><?= $p['deskripsi'] ?></td>
                      <td>
                        <a href="<?= base_url('admin/produk/ubah/' . $p['id_produk']) ?>" class="badge badge-success">Ubah</a>
                        <a href="<?= base_url('admin/produk/hapus/' . $p['id_produk']) ?>" class="badge badge-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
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