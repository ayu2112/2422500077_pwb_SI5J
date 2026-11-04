<?php

/** @var array $list_ekspedisi */ ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Master Ekspedisi</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Ekspedisi</li>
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
              <p class="card-text">
                <i class="card-title font-weight-bold d-block mb-3"></i>
                Master Ekspedisi
                <a href="<?= base_url('admin/ekspedisi/tambah') ?>" class="btn btn-primary ml-2">
                  <i class="fa fa-plus"></i> Ekspedisi
                </a>
              </p>

              <?php if ($this->session->flashdata('message')): ?>
                <?= $this->session->flashdata('message') ?>
              <?php endif ?>

              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Nama Ekspedisi</th>
                    <th>Jenis Layanan</th>
                    <th>Tarif per Kg</th>
                    <th>Status</th>
                    <th width="15%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  foreach ($list_ekspedisi as $ekspedisi): ?>
                    <tr>
                      <td><?= $no ?></td>
                      <td><?= $ekspedisi['nama_ekspedisi077'] ?></td>
                      <td><?= $ekspedisi['jenis_layanan077'] ?></td>
                      <td>Rp. <?= number_format($ekspedisi['tarif_per_kg077']) ?></td>
                      <td>
                        <span class="badge <?= $ekspedisi['status077'] == 'Aktif' ? 'badge-success' : 'badge-secondary' ?>">
                          <?= $ekspedisi['status077'] ?>
                        </span>
                      </td>
                      <td>
                        <a href="<?= base_url('admin/ekspedisi/ubah/' . $ekspedisi['id_ekspedisi077']) ?>" class="badge badge-success">Ubah</a>
                        <a href="<?= base_url('admin/ekspedisi/hapus/' . $ekspedisi['id_ekspedisi077']) ?>" class="badge badge-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                      </td>
                    </tr>
                  <?php $no++;
                  endforeach ?>
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>