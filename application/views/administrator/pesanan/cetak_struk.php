<?php

/**
 * @var array $pesanan
 * @var array $items
 * @var array|null $pembayaran
 */
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Struk Pesanan #<?= html_escape($pesanan['id_pesanan']) ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <p><strong>Tanggal:</strong> <?= htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-') ?></p>
          <p><strong>Pelanggan:</strong> <?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-') ?></p>
          <p><strong>Alamat:</strong> <?= htmlspecialchars((isset($pesanan['alamat']) ? $pesanan['alamat'] : '-') . ', ' . (isset($pesanan['kota']) ? $pesanan['kota'] : '')) ?></p>
          <p><strong>Status:</strong> <?= htmlspecialchars(isset($pembayaran['status']) ? $pembayaran['status'] : 'Menunggu Pembayaran') ?></p>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $hitung = 0;
              foreach ($items as $item) :
                $sub = ((int) (isset($item['harga']) ? $item['harga'] : 0)) * ((int) (isset($item['jumlah']) ? $item['jumlah'] : 0));
                $hitung += $sub; ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars(isset($item['nama_produk']) ? $item['nama_produk'] : '-') ?></td>
                  <td>Rp. <?= number_format(isset($item['harga']) ? $item['harga'] : 0) ?></td>
                  <td><?= (int) (isset($item['jumlah']) ? $item['jumlah'] : 0) ?></td>
                  <td>Rp. <?= number_format($sub) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="4" class="text-right"><strong>Total</strong></td>
                <td><strong>Rp. <?= number_format(isset($pesanan['total_pesanan']) ? $pesanan['total_pesanan'] : $hitung) ?></strong></td>
              </tr>
            </tfoot>
          </table>

          <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
          <button onclick="window.print()" class="btn btn-success">Cetak</button>
        </div>
      </div>
    </div>
  </section>
</div>