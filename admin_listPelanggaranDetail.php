<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?= $page ;?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <small><?= $this->session->userdata('level');?></small>
            </li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('Admin/dataKategoriListPelanggaran');?>">
                <small><?= $parent ;?></small>
              </a>
            </li>
            <li class="breadcrumb-item active">
              <small><?= $page ;?></small>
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

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid col-sm-8">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title"><strong><?= $page; ?></strong></h4>
          <a class="btn btn-secondary btn-sm float-right"
             href="<?= base_url('Admin/dataKategoriListPelanggaran');?>">
            <i class="fas fa-arrow-left"></i>&ensp;Back
          </a>
        </div>

        <div class="card-body">

          <?php if (empty($onepel)): ?>
            <div class="alert alert-danger">
              Data pelanggaran tidak ditemukan.
            </div>
          <?php else: ?>

            <?php
              // Kategori kelas (10 / 11 / 12) berdasarkan sub_class
              $subClass = isset($onepel->sub_class) ? $onepel->sub_class : '';
              $kategoriKelas = '10';
              if ($subClass === 'XII')      $kategoriKelas = '12';
              elseif ($subClass === 'XI')   $kategoriKelas = '11';
            ?>

            <form>
              <div class="row">
                <div class="col-md-6">
                  <!-- Kategori Kelas -->
                  <div class="form-group">
                    <label for="kelas">Kategori Kelas</label>
                    <input type="text"
                           class="form-control"
                           id="kelas"
                           value="<?= $kategoriKelas; ?>"
                           readonly>
                  </div>
                </div>

                <div class="col-md-6">
                  <!-- Nama Kelas -->
                  <div class="form-group">
                    <label for="namaKelas">Nama Kelas</label>
                    <input type="text"
                           class="form-control"
                           id="namaKelas"
                           value="<?= isset($onepel->class_name) ? $onepel->class_name : ''; ?>"
                           readonly>
                  </div>
                </div>
              </div>

              <!-- Nama Siswa -->
              <div class="form-group">
                <label for="namaSiswa">Nama Siswa</label>
                <input type="text"
                       class="form-control"
                       id="namaSiswa"
                       value="<?= isset($onepel->std_name) ? $onepel->std_name : ''; ?>"
                       readonly>
              </div>

              <!-- Pelapor -->
              <div class="form-group">
                <label for="pelapor" class="col-form-label">Pelapor</label>
                <input type="text"
                       class="form-control"
                       id="pelapor"
                       value="<?= isset($onepel->teacher_name) ? $onepel->teacher_name : ''; ?>"
                       readonly>
              </div>

              <!-- Nama Pelanggaran -->
              <div class="form-group">
                <label for="pelanggaran" class="col-form-label">Nama Pelanggaran</label>
                <input type="text"
                       class="form-control"
                       id="pelanggaran"
                       value="<?= isset($onepel->violation_name) ? $onepel->violation_name : ''; ?>"
                       readonly>
              </div>

              <!-- Tingkat Pelanggaran (pakai kolom kategori) -->
              <div class="form-group">
                <label for="tingkat" class="col-form-label">Tingkat Pelanggaran</label>
                <input type="text"
                       class="form-control"
                       id="tingkat"
                       value="<?= isset($onepel->kategori) ? ucfirst(strtolower($onepel->kategori)) : ''; ?>"
                       readonly>
              </div>

              <!-- Dilaporkan Pada -->
              <div class="form-group">
                <label for="laporkanPada" class="col-form-label">Dilaporkan Pada</label>
                <input type="text"
                       class="form-control"
                       id="laporkanPada"
                       value="<?php
                         if (!empty($onepel->reported_on)) {
                           echo date('d F Y H:i:s', strtotime($onepel->reported_on));
                         }
                       ?>"
                       readonly>
              </div>

              <div class="form-group text-right">
                <a class="btn btn-warning btn-sm"
                   href="<?= base_url('Admin/dataKategoriListPelanggaranEdit/'.$this->encrypt->encode($onepel->id_pelanggaran));?>">
                  <i class="fas fa-edit"></i>&ensp;Edit
                </a>
              </div>
            </form>

          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>
</div>
