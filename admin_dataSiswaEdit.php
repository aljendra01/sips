<!-- application/views/admin/modul_dataKategori/admin_dataSiswaEdit.php -->

<div class="content-wrapper">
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
              <a href="<?= base_url('Admin/dataKategoriDataSiswa'); ?>">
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

  <section class="content">
    <div class="container-fluid col-sm-8">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title"><strong><?= $page; ?></strong></h4>
          <a class="btn btn-secondary btn-sm float-right"
             href="<?= base_url('Admin/dataKategoriDataSiswa'); ?>">
            <i class="fas fa-arrow-left"></i>&ensp;Back
          </a>
        </div>

        <div class="card-body">

          <form action="<?= base_url('Admin/dataKategoriDataSiswaEdit/'.$this->encrypt->encode($siswa->id_siswa)); ?>"
                method="post">

            <!-- NIS -->
            <div class="form-group">
              <label for="nis">NIS</label>
              <input type="text" name="nis" id="nis"
                     class="form-control"
                     value="<?= set_value('nis', $siswa->nis); ?>">
              <?= form_error('nis', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- NISN -->
            <div class="form-group">
              <label for="nisn">NISN</label>
              <input type="text" name="nisn" id="nisn"
                     class="form-control"
                     value="<?= set_value('nisn', $siswa->nisn); ?>">
              <?= form_error('nisn', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- Nama Siswa -->
            <div class="form-group">
              <label for="nama">Nama Siswa</label>
              <input type="text" name="nama" id="nama"
                     class="form-control"
                     value="<?= set_value('nama', $siswa->std_name); ?>">
              <?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- Jenis Kelamin -->
            <div class="form-group">
              <label for="kelamin">Jenis Kelamin</label>
              <select name="kelamin" id="kelamin" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="laki-laki"
                  <?= set_select('kelamin', 'laki-laki', $siswa->kelamin == 'laki-laki'); ?>>
                  Laki-laki
                </option>
                <option value="perempuan"
                  <?= set_select('kelamin', 'perempuan', $siswa->kelamin == 'perempuan'); ?>>
                  Perempuan
                </option>
              </select>
              <?= form_error('kelamin', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- Kelas -->
            <div class="form-group">
              <label for="kelas">Kelas</label>
              <select name="kelas" id="kelas" class="form-control select2" style="width:100%;">
                <?php foreach ($kelasAll as $k) : ?>
                  <option value="<?= $k->id; ?>"
                    <?= set_select('kelas', $k->id, $k->id == $siswa->class_id); ?>>
                    <?= $k->sub_class . ' ' . $k->class_name; ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= form_error('kelas', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- TIDAK ADA lagi:
                 - Alamat
                 - No Telepon
                 - Orang Tua / Wali -->

            <div class="form-group text-right">
              <button type="submit" class="btn btn-warning btn-sm">
                Update &ensp;<i class="fas fa-edit"></i>
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </section>
</div>
