<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?= $page; ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <small><?= $this->session->userdata('level'); ?></small>
            </li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('Admin/dataMasterSiswa'); ?>">
                <small><?= $parent; ?></small>
              </a>
            </li>
            <!-- breadcrumb terakhir cukup teks saja -->
            <li class="breadcrumb-item active">
              <small><?= $page; ?></small>
            </li>
          </ol>
        </div>
      </div>

      <?php if (validation_errors()) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-danger" role="alert">
              <h5><i class="fas fa-info"></i> Note:</h5>
              <?= validation_errors(); ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('message')) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-danger" role="alert">
              <h5><i class="fas fa-info"></i> Note:</h5>
              <?= $this->session->flashdata('message'); ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid col-sm-8">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title"><strong><?= $page; ?></strong></h4>
          <a class="btn btn-secondary btn-sm float-right"
             href="<?= base_url('Admin/dataMasterSiswa'); ?>">
            <i class="fas fa-arrow-left"></i>&ensp;Back
          </a>
        </div>

        <div class="card-body">

          <?php if (empty($oneSiswa)): ?>
            <div class="alert alert-danger">
              Data siswa tidak ditemukan.
            </div>
          <?php else: ?>

            <form action="#" method="post">
              <!-- NIS -->
              <div class="form-group">
                <label for="detailSiswaNIS">NIS</label>
                <input type="text" id="detailSiswaNIS" class="form-control"
                       value="<?= $oneSiswa->nis; ?>" readonly>
              </div>

              <!-- NISN -->
              <div class="form-group">
                <label for="detailSiswaNISN">NISN</label>
                <input name="nisn" id="detailSiswaNISN" type="text"
                       class="form-control"
                       value="<?= $oneSiswa->nisn; ?>" readonly>
              </div>

              <!-- Nama Siswa -->
              <div class="form-group">
                <label for="detailSiswaNama">Nama Siswa</label>
                <input name="nama" id="detailSiswaNama" type="text"
                       class="form-control"
                       value="<?= $oneSiswa->std_name; ?>" readonly>
              </div>

              <!-- Jenis Kelamin -->
              <div class="form-group">
                <label for="detailSiswaKelamin">Jenis Kelamin</label>
                <input type="text" id="detailSiswaKelamin" class="form-control"
                       value="<?= $oneSiswa->kelamin; ?>" readonly>
              </div>

              <div class="row">
                <div class="col-sm-6">
                  <!-- Kategori Kelas -->
                  <div class="form-group">
                    <label for="detailKategoriKelas">Kategori Kelas</label>
                    <?php
                      $subClass = isset($oneSiswa->sub_class) ? $oneSiswa->sub_class : '';
                      $kategori = '10';
                      if ($subClass === 'XII')      $kategori = '12';
                      elseif ($subClass === 'XI')   $kategori = '11';
                    ?>
                    <input type="text" id="detailKategoriKelas" class="form-control"
                           value="<?= $kategori; ?>" readonly>
                  </div>
                </div>

                <div class="col-sm-6">
                  <!-- Nama Kelas -->
                  <div class="form-group">
                    <label for="detailNamaKelas">Nama Kelas</label>
                    <input type="text" id="detailNamaKelas" class="form-control"
                           value="<?= $oneSiswa->class_name; ?>" readonly>
                  </div>
                </div>
              </div>

              <!-- TIDAK ADA lagi:
                   - Orang Tua / Wali
                   - Alamat
                   - Nomor HP -->

              <div class="form-group text-right">
                <a class="btn btn-warning btn-sm"
                   href="<?= base_url('Admin/dataMasterSiswaEdit/'.$this->encrypt->encode($oneSiswa->id_siswa)); ?>">
                  <i class="fa fa-edit"></i>&ensp;Edit
                </a>
              </div>

            </form>

          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>
</div>
