<!-- application/views/admin/modul_dataKategori/admin_dataSiswaDetail.php -->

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
            <li class="breadcrumb-item">
              <a href="#"><small><?= $page; ?></small></a>
            </li>
          </ol>
        </div>
      </div>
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

          <div class="form-group">
            <label>NIS</label>
            <input type="text" class="form-control" value="<?= $siswa->nis; ?>" disabled>
          </div>

          <div class="form-group">
            <label>NISN</label>
            <input type="text" class="form-control" value="<?= $siswa->nisn; ?>" disabled>
          </div>

          <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" class="form-control" value="<?= $siswa->std_name; ?>" disabled>
          </div>

          <div class="form-group">
            <label>Jenis Kelamin</label>
            <input type="text" class="form-control" value="<?= ucfirst($siswa->kelamin); ?>" disabled>
          </div>

          <div class="form-group">
            <label>Kelas</label>
            <input type="text" class="form-control"
                   value="<?=
                      isset($siswa->class_name)
                        ? $siswa->sub_class . ' ' . $siswa->class_name
                        : $siswa->class_id;
                   ?>"
                   disabled>
          </div>

          <?php if (!empty($siswa->address)) : ?>
          <div class="form-group">
            <label>Alamat</label>
            <textarea class="form-control" rows="2" disabled><?= $siswa->address; ?></textarea>
          </div>
          <?php endif; ?>

          <?php if (!empty($siswa->phone_number)) : ?>
          <div class="form-group">
            <label>No Telepon Siswa</label>
            <input type="text" class="form-control"
                   value="<?= $siswa->phone_number; ?>" disabled>
          </div>
          <?php endif; ?>

          <?php if (!empty($siswa->parent_name)) : ?>
          <div class="form-group">
            <label>Nama Wali</label>
            <input type="text" class="form-control"
                   value="<?= $siswa->parent_name; ?>" disabled>
          </div>
          <?php endif; ?>

          <?php if (!empty($siswa->phone_number_wali)) : ?>
          <div class="form-group">
            <label>No Telepon Wali</label>
            <input type="text" class="form-control"
                   value="<?= $siswa->phone_number_wali; ?>" disabled>
          </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>
</div>
