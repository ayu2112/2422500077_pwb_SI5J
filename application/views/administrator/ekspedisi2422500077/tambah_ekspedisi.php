<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Tambah Ekspedisi</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Tambah Ekspedisi</li>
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
              <p class="card-text font-weight-bold">Tambah Data Ekspedisi</p>

              <form method="post">
                <div class="form-group mb-3">
                  <label for="nama_ekspedisi">Nama Ekspedisi (JNE, JNT, dll)</label>
                  <input type="text" class="form-control" name="nama_ekspedisi" id="nama_ekspedisi" required>
                </div>

                <div class="form-group mb-3">
                  <label for="jenis_layanan">Jenis Layanan (Reguler, Express, dll)</label>
                  <input type="text" class="form-control" name="jenis_layanan" id="jenis_layanan" required>
                </div>

                <div class="form-group mb-3">
                  <label for="tarif_per_kg">Tarif per Kg</label>
                  <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                    <input type="number" class="form-control" name="tarif_per_kg" id="tarif_per_kg" required>
                  </div>
                </div>

                <div class="form-group mb-3">
                  <label for="status">Status</label>
                  <select class="form-control" name="status" id="status" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                  </select>
                </div>

                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="<?= base_url('admin/ekspedisi') ?>" class="btn btn-danger">Kembali</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>