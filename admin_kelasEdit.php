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
            <li class="breadcrumb-item"><small>Admin</small></li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('admin/dataMasterKelas'); ?>">
                <small><?= $parent; ?></small>
              </a>
            </li>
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
  <section class="content">
    <div class="container-fluid col-sm-8">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title" style="text-align:center;">
            <strong><?= $page; ?></strong>
          </h4>
          <a class="btn btn-secondary btn-sm float-right"
             href="<?= base_url('admin/dataMasterKelas'); ?>">
            <i class="fas fa-arrow-left"></i>&ensp;Back
          </a>
        </div>

        <div class="card-body">

          <form action="<?= base_url('admin/dataMasterKelasEdit/' . $this->encrypt->encode($oneKelas->id)); ?>"
                method="post">

            <input type="hidden" name="z" value="<?= $oneKelas->id; ?>">

            <!-- KELAS -->
            <div class="form-group">
              <label for="kelas">Kelas</label>
              <select id="kelas" name="kelas" class="form-control select2" style="width:100%;">
                <option value="">Pilih Kategori Kelas</option>
                <option value="X"   <?= ($oneKelas->sub_class == 'X')   ? 'selected' : ''; ?>>X</option>
                <option value="XI"  <?= ($oneKelas->sub_class == 'XI')  ? 'selected' : ''; ?>>XI</option>
                <option value="XII" <?= ($oneKelas->sub_class == 'XII') ? 'selected' : ''; ?>>XII</option>
              </select>
              <?= form_error('kelas', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- NAMA KELAS -->
            <div class="form-group">
              <label for="addKelasNama">Nama Kelas</label>
              <input type="text"
                     name="nama"
                     id="addKelasNama"
                     class="form-control"
                     placeholder="Contoh Nama Kelas : XII-RPL-1"
                     value="<?= $oneKelas->class_name; ?>">
              <?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- JUMLAH MURID -->
            <div class="form-group">
              <label for="addKelasMurid">Jumlah Murid</label>
              <input type="text"
                     name="jumlah"
                     id="addKelasMurid"
                     class="form-control"
                     placeholder="Jumlah Murid"
                     value="<?= $oneKelas->total_students; ?>">
              <?= form_error('jumlah', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- WALI KELAS -->
            <div class="form-group">
              <label for="addKelasWali">Wali Kelas</label>
              <select class="form-control select2" id="addKelasWali" name="wali" style="width:100%;">
                <option value="">-- Pilih Wali Kelas --</option>
                <?php foreach ($guruAll as $guru): ?>
                  <option value="<?= $guru->teacher_name; ?>"
                          <?= ($oneKelas->wali_name == $guru->teacher_name) ? 'selected' : ''; ?>>
                    <?= $guru->teacher_name; ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?= form_error('wali', '<small class="text-danger pl-3">', '</small>'); ?>
            </div>

            <!-- SUBMIT -->
            <div class="form-group text-right">
              <button type="submit" class="btn btn-warning btn-sm">
                Update &ensp;<i class="fas fa-edit"></i>
              </button>
            </div>

          </form>

        </div><!-- /.card-body -->
      </div><!-- /.card -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
