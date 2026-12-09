<?php

/**
 * @var array $pesanan
 */
?>
<style>
  .product-img {
    width: 60px;
    height: auto;
  }
</style>

<div class="container mb-5 mt-4">
  <h2 class="mb-4">Data Pesanan</h2>

  <?php if ($this->session->flashdata('message')): ?>
    <?= $this->session->flashdata('message'); ?>
  <?php endif; ?>

  <?php foreach ($pesanan as $order): ?>
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <div>
          <strong>ID Pesanan: #<?= $order['id_pesanan'] ?></strong>
        </div>
        <small>
          Tanggal Pesanan: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
        </small>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col">Produk</th>
                <th scope="col">Harga</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($order['produk'] as $item): ?>
                <?php
                $harga = isset($item['harga']) ? $item['harga'] : 0;
                $subtotal = $harga * $item['jumlah'];
                ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="<?= $item['gambar'] ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                      <div>
                        <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                      </div>
                    </div>
                  </td>
                  <td>Rp <?= number_format($harga) ?></td>
                  <td><?= $item['jumlah'] ?></td>
                  <td>Rp <?= number_format($subtotal) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
              <tr>
                <td colspan="3" class="text-end"><strong>Total Pesanan (#<?= $order['id_pesanan'] ?>):</strong></td>
                <td><strong>Rp <?= number_format($order['total_pesanan']) ?></strong></td>
              </tr>
              <tr>
                <td colspan="4" class="text-end">
                  <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] == 'Bayar'): ?>
                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                      <i class="fas fa-check-circle"></i> Sudah Bayar
                    </button>
                  <?php else: ?>
                    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>" class="btn btn-success btn-sm">
                      <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>