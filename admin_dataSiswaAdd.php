<!-- application/views/admin/modul_dataKategori/admin_dataSiswaAdd.php -->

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
              <a href="<?= base_url('Admin/dataKategoriDataSiswa'); ?>">
                <small><?= $parent; ?></small>
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('Admin/dataKategoriDataSiswaAdd'); ?>">
                <small><?= $page; ?></small>
              </a>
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
             href="<?= base_url('Admin/dataKategoriDataSiswa'); ?>">
            <i class="fas fa-arrow-left"></i>&ensp;Back
          </a>
        </div>
        <div class="card-body">

          <form action="<?= base_url('Admin/dataKategoriDataSiswaAdd'); ?>" method="post">

            <div class="form-group">
              <label for="nis">NIS</label>
              <input type="text" name="nis" id="nis"
                     class="form-control"
                     value="<?= set_value('nis'); ?>">
              <?= form_error('nis', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <div class="form-group">
              <label for="nisn">NISN</label>
              <input type="text" name="nisn" id="nisn"
                     class="form-control"
                     value="<?= set_value('nisn'); ?>">
              <?= form_error('nisn', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <div class="form-group">
              <label for="nama">Nama Siswa</label>
              <input type="text" name="nama" id="nama"
                     class="form-control"
                     value="<?= set_value('nama'); ?>">
              <?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <div class="form-group">
              <label for="kelamin">Jenis Kelamin</label>
              <select name="kelamin" id="kelamin" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="laki-laki" <?= set_select('kelamin', 'laki-laki'); ?>>Laki-laki</option>
                <option value="perempuan" <?= set_select('kelamin', 'perempuan'); ?>>Perempuan</option>
              </select>
              <?= form_error('kelamin', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <div class="form-group">
              <label for="kelas">Kelas</label>
              <select name="kelas" id="kelas" class="form-control select2" style="width:100%;">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach ($kelasAll as $k) : ?>
                  <option value="<?= $k->id; ?>" <?= set_select('kelas', $k->id); ?>>
                    <?= $k->sub_class . ' ' . $k->class_name; ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= form_error('kelas', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            

            <div class="form-group text-right">
              <a class="btn btn-danger btn-sm"
                 href="<?= base_url('Admin/dataKategoriDataSiswaAdd'); ?>">
                <i class="fa fa-undo"></i>&ensp;Reset
              </a>
              <button type="submit" class="btn btn-primary btn-sm">
                Submit &ensp;<i class="fas fa-arrow-right"></i>
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </section>
</div>
