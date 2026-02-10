<!-- application/views/guru/modul_dataKategori/guru_dataSiswa.php -->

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
              <a href="<?= base_url('Guru/dataKategoriDataSiswa'); ?>">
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
    <div class="container-fluid">
      <!-- Default box -->
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title">
            <strong><?= $page; ?></strong>
          </h4>

          <!-- FILTER KELAS (tanpa Add Data) -->
          <form class="form-inline float-right" method="get"
                action="<?= base_url('Guru/dataKategoriDataSiswa'); ?>">
            <div class="input-group mr-2">
              <select class="form-control" id="kelas" name="kelas">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach ($kelas as $k) : ?>
                  <option value="<?= $k->id; ?>"
                    <?= ($this->input->get('kelas') == $k->id) ? 'selected' : ''; ?>>
                    <?= $k->sub_class . ' ' . $k->class_name; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <button class="btn btn-sm btn-primary mr-2" type="submit">
              <i class="fas fa-filter"></i> Filter
            </button>
          </form>
        </div>

        <div class="card-body">

          <table class="table table-bordered table-striped display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>No</th>
                <th>NIS</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelamin</th>
                <th>Nama Pelanggaran</th>
                <th>Tingkat Pelanggaran</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (!empty($siswaAll)) :
                $no = 1;
                foreach ($siswaAll as $s) :

                  // ambil rekap pelanggaran per siswa (kalau ada)
                  $pel = isset($rekapPelanggaran[$s->id]) ? $rekapPelanggaran[$s->id] : null;
              ?>
                <tr>
                  <!-- No -->
                  <td><?= $no++; ?></td>

                  <!-- NIS -->
                  <td><?= $s->nis; ?></td>

                  <!-- NISN -->
                  <td><?= $s->nisn; ?></td>

                  <!-- Nama Siswa -->
                  <td><?= $s->std_name; ?></td>

                  <!-- Kelamin -->
                  <td><?= ucfirst($s->kelamin); ?></td>

                  <!-- Nama Pelanggaran -->
                  <td><?= $pel ? $pel->nama_pelanggaran : '-'; ?></td>

                  <!-- Tingkat Pelanggaran -->
                  <td><?= $pel ? $pel->tingkat_pelanggaran : '-'; ?></td>
                </tr>
              <?php
                endforeach;
              else :
              ?>
                <tr>
                  <td colspan="7" class="text-center">
                    Silakan pilih kelas terlebih dahulu.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </section>
</div>
