<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?= $page; ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><small>Admin</small></li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('admin/pengaturanPengguna'); ?>">
                <small><?= $parent; ?></small>
              </a>
            </li>
            <li class="breadcrumb-item active">
              <small><?= $page; ?></small>
            </li>
          </ol>
        </div>
      </div>

      <?php if (validation_errors()) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-danger">
              <h5><i class="fas fa-info"></i> Note:</h5>
              <?= validation_errors(); ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('message')) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-danger">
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
    <div class="container-fluid">
      <div class="row">

        <!-- FORM -->
        <div class="col-sm-8">

          <div class="callout callout-info">
            <h5><i class="fas fa-info"></i> Note:</h5>
            <span class="text-danger">
              <b>Silahkan Memilih Level Terlebih Dahulu, Nanti Akan Muncul Form Sesuai Level</b>
            </span>
          </div>

          <div class="card card-outline card-info">
            <div class="card-header">
              <h4 class="card-title"><strong><?= $page; ?></strong></h4>
              <a href="<?= base_url('admin/pengaturanPengguna'); ?>" class="btn btn-secondary btn-sm float-right">
                <i class="fas fa-arrow-left"></i> Back
              </a>
            </div>

            <div class="card-body">
              <form action="<?= base_url('admin/pengaturanPenggunaAdd'); ?>" method="post">

                <!-- LEVEL -->
                <div class="form-group">
                  <label>Level</label>
                  <select class="form-control" name="level" id="addPenggunaLevel">
                    <option value="">Silahkan Memilih Level</option>
                    <option value="Admin">Admin</option>
                    <option value="Guru">Guru</option>
                    <option value="Siswa">Siswa</option>
                  </select>
                </div>

                <!-- ADMIN -->
                <div id="addPenggunaAdmin" style="display:none">
                  <div class="form-group">
                    <label>Fullname</label>
                    <input type="text" name="fullnameAdmin" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="emailAdmin" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="usernameAdmin" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="passwordAdmin" class="form-control">
                  </div>
                </div>

                <!-- GURU -->
                <div id="addPenggunaGuru" style="display:none">
                  <div class="form-group">
                    <label>Cari NIK Guru</label>
                    <select class="form-control select2" name="addNIKGuru">
                      <option value="">Tulis NIK / Nama Guru</option>
                      <?php foreach ($guruAll as $guru) : ?>
                        <option value="<?= $guru->id; ?>">
                          <?= $guru->nik . ' / ' . $guru->teacher_name; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Nama Guru</label>
                    <input type="text" name="fullnameGuru" class="form-control" readonly>
                  </div>

                  <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="emailGuru" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="usernameGuru" class="form-control" readonly>
                  </div>

                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="passwordGuru" class="form-control">
                  </div>
                </div>

                <!-- SISWA -->
                <div id="addPenggunaSiswa" style="display:none">
                  <div class="form-group">
                    <label>Cari NIS Siswa</label>
                    <select class="form-control select2" name="addNISSiswa">
                      <option value="">Tulis NIS / Nama Siswa</option>
                      <?php foreach ($siswaAll as $siswa) : ?>
                        <option value="<?= $siswa->id; ?>">
                          <?= $siswa->nis . ' / ' . $siswa->std_name; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Nama Siswa</label>
                    <input type="text" name="fullnameSiswa" class="form-control" readonly>
                  </div>

                  <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="emailSiswa" class="form-control">
                  </div>

                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="usernameSiswa" class="form-control" readonly>
                  </div>

                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="passwordSiswa" class="form-control">
                  </div>
                </div>

                <div class="form-group text-right">
                  <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                </div>

              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<!-- ================= TAMBAHAN SCRIPT (WAJIB) ================= -->
<script>
$(document).ready(function () {

  $('#addPenggunaLevel').change(function () {
    let level = $(this).val();
    $('#addPenggunaAdmin, #addPenggunaGuru, #addPenggunaSiswa').hide();

    if (level === 'Admin') $('#addPenggunaAdmin').show();
    if (level === 'Guru') $('#addPenggunaGuru').show();
    if (level === 'Siswa') $('#addPenggunaSiswa').show();
  });

  $('select[name="addNISSiswa"]').change(function () {
    let id = $(this).val();
    if (id !== '') {
      $.post("<?= base_url('admin/getSiswaById'); ?>", {id: id}, function (res) {
        $('input[name="fullnameSiswa"]').val(res.std_name);
        $('input[name="usernameSiswa"]').val(res.std_name.replace(/\s+/g,'').toLowerCase());
        $('input[name="passwordSiswa"]').val(res.nis);
      }, 'json');
    }
  });

  $('select[name="addNIKGuru"]').change(function () {
    let id = $(this).val();
    if (id !== '') {
      $.post("<?= base_url('admin/getGuruById'); ?>", {id: id}, function (res) {
        $('input[name="fullnameGuru"]').val(res.teacher_name);
        $('input[name="usernameGuru"]').val(res.teacher_name.replace(/\s+/g,'').toLowerCase());
        $('input[name="passwordGuru"]').val(res.nik);
      }, 'json');
    }
  });

});
</script>
