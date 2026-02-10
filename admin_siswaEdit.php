<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?= $page; ?></h1>
        </div><!-- /.col -->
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
        </div><!-- /.col -->
      </div><!-- /.row -->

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

    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content ">
    <div class="container-fluid col-sm-8">
      <!-- Default box -->
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title"><strong><?= $page; ?></strong></h4>
          <a class="btn btn-secondary btn-sm float-right"
             href="<?= base_url('Admin/dataMasterSiswa'); ?>">
            <i class="fas fa-arrow-left"></i>&ensp;Back
          </a>
        </div>

        <div class="card-body">

          <form action="<?= base_url('Admin/dataMasterSiswaEdit/'.$this->encrypt->encode($oneSiswa->id_siswa)); ?>" method="post">

            <input type="hidden" name="z" value="<?= $oneSiswa->id_siswa; ?>">

            <!-- NIS -->
            <div class="form-group">
              <label for="editSiswaNIS">NIS</label>
              <input name="nis" id="editSiswaNIS" type="text"
                     placeholder="NIS" class="form-control"
                     value="<?= set_value('nis', $oneSiswa->nis); ?>">
              <?= form_error('nis', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- NISN -->
            <div class="form-group">
              <label for="editSiswaNISN">NISN</label>
              <input name="nisn" id="editSiswaNISN" type="text"
                     placeholder="NISN" class="form-control"
                     value="<?= set_value('nisn', $oneSiswa->nisn); ?>">
              <?= form_error('nisn', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- Nama Siswa -->
            <div class="form-group">
              <label for="editSiswaNama">Nama Siswa</label>
              <input name="nama" id="editSiswaNama" type="text"
                     placeholder="Nama Siswa" class="form-control"
                     value="<?= set_value('nama', $oneSiswa->std_name); ?>">
              <?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- Jenis Kelamin -->
            <div class="form-group">
              <label for="editSiswaKelamin">Jenis Kelamin</label>
              <select name="kelamin" id="editSiswaKelamin" class="form-control">
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-Laki" <?= set_select('kelamin', 'Laki-Laki', $oneSiswa->kelamin == 'Laki-Laki'); ?>>Laki-Laki</option>
                <option value="Perempuan" <?= set_select('kelamin', 'Perempuan', $oneSiswa->kelamin == 'Perempuan'); ?>>Perempuan</option>
              </select>
              <?= form_error('kelamin', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <div class="row">

              <div class="col-sm-6">
                <!-- Kategori Kelas -->
                <div class="form-group">
                  <label for="addkelas">Kategori Kelas</label>
                  <select id="addkelas" name="addkelas" class="form-control select2" style="width: 100%;">
                    <?php
                      $output = ''; // penting: inisialisasi dulu
                      if ($oneSiswa->sub_class == 'XII') {
                        $output .= '
                          <option value="">Pilih Kategori Kelas</option>
                          <option value="X">10</option>
                          <option value="XI">11</option>
                          <option value="XII" selected>12</option>
                        ';
                      } elseif ($oneSiswa->sub_class == 'XI') {
                        $output .= '
                          <option value="">Pilih Kategori Kelas</option>
                          <option value="X">10</option>
                          <option value="XI" selected>11</option>
                          <option value="XII">12</option>
                        ';
                      } else {
                        $output .= '
                          <option value="">Pilih Kategori Kelas</option>
                          <option value="X" selected>10</option>
                          <option value="XI">11</option>
                          <option value="XII">12</option>
                        ';
                      }
                      echo $output;
                    ?>
                  </select>
                  <?= form_error('addkelas', '<small class="text-danger pl-3">', '</small>'); ?>
                </div>
              </div>

              <div class="col-sm-6">
                <!-- Nama Kelas -->
                <div class="form-group">
                  <label for="addnamaKelas">Nama Kelas</label>
                  <select id="addnamaKelas" name="addnamaKelas" class="form-control select2" style="width: 100%;">
                    <?php
                      if ($oneSiswa->class_id == $oneSiswa->id_kelas) {
                        echo '<option value="'.$oneSiswa->id_kelas.'" selected="selected">'.$oneSiswa->class_name.'</option>';
                      } else {
                        echo '<option value="" selected="selected">Pilih Kategori Kelas Terlebih Dahulu</option>';
                      }
                    ?>
                  </select>
                  <?= form_error('addnamaKelas', '<small class="text-danger pl-3">', '</small>'); ?>
                </div>
              </div>

            </div>

            <!-- TIDAK ADA lagi:
                 - Orang Tua / Wali
                 - Alamat
                 - Nomor HP -->

            <div class="form-group text-right">
              <button type="submit" class="btn btn-warning btn-sm">
                Update &ensp;<i class="fas fa-edit"></i>
              </button>
            </div>

          </form>

        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
    </div>
    <!-- /.Container Fluid -->
  </section>
  <!-- /.content -->
</div>
