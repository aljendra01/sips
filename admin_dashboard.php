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
            <li class="breadcrumb-item active">
              <small><?= $page; ?></small>
            </li>
          </ol>
        </div>
      </div>

      <?php if($this->session->flashdata('message')) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-info" role="alert">
              <h5><i class="fas fa-info"></i> Info:</h5>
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

      <!-- BOX COUNTER -->
      <div class="row">
        <!-- TOTAL SISWA -->
        <div class="col-lg-3 col-6">
          <a href="<?= base_url('Admin/dataMasterSiswa'); ?>"
            style="color: inherit; text-decoration: none;">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $ttlSiswa; ?></h3>
                <p>Total Siswa</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-graduate"></i>
              </div>
            </div>
          </a>
        </div>

        <!-- JENIS PELANGGARAN -->
        <div class="col-lg-3 col-6">
          <a href="<?= base_url('Admin/dataKategoriKategoriPelanggaran'); ?>"
            style="color: inherit; text-decoration: none;">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $ttlTipePelanggaran; ?></h3>
                <p>Jenis Pelanggaran</p>
              </div>
              <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
            </div>
          </a>
        </div>

        <!-- TOTAL GURU -->
        <div class="col-lg-3 col-6">
          <a href="<?= base_url('Admin/dataMasterGuru'); ?>"
            style="color: inherit; text-decoration: none;">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $ttlGuru; ?></h3>
                <p>Total Guru</p>
              </div>
              <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
              </div>
            </div>
          </a>
        </div>

        <!-- PENGGUNA SISTEM -->
        <div class="col-lg-3 col-6">
          <a href="<?= base_url('Admin/pengaturanPengguna'); ?>"
            style="color: inherit; text-decoration: none;">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?= $ttlUsers; ?></h3>
                <p>Pengguna Sistem</p>
              </div>
              <div class="icon">
                <i class="fas fa-users-cog"></i>
              </div>
            </div>
          </a>
        </div>
      </div>


      <!-- ROW TOP PELANGGARAN & TOP SISWA -->
      <div class="row">
        <!-- TOP PELANGGARAN -->
        <div class="col-md-6">
          <div class="card card-outline card-info">
            <div class="card-header">
              <h3 class="card-title"><strong>Top Pelanggaran</strong></h3>
            </div>
            <div class="card-body">

              <style>
                /* nama pelanggaran boleh multi-line */
                #topPelanggaranTable td:nth-child(2) {
                  white-space: normal !important;
                  word-wrap: break-word;
                }
              </style>

              <div class="table-responsive">
                <table id="topPelanggaranTable"
                       class="table table-bordered table-striped"
                       style="width:100%;">
                  <thead>
                    <tr>
                      <th style="width:50px;">No</th>
                      <th>Nama Pelanggaran</th>
                      <th style="width:120px;">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 1; foreach ($pelanggaran as $p): ?>
                      <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $p->violation_name; ?></td>
                        <td><?= $p->total_pelanggaran; ?></td>
                      </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pelanggaran)): ?>
                      <tr>
                        <td colspan="3" class="text-center">Belum ada data pelanggaran.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>
        <!-- TOP SISWA -->
        <div class="col-md-6">
          <div class="card card-outline card-info">
            <div class="card-header">
              <h3 class="card-title"><strong>Top Siswa</strong></h3>
            </div>
            <div class="card-body">

              <style>
                /* nama siswa boleh multi-line bila panjang */
                #topSiswaTable td:nth-child(2) {
                  white-space: normal !important;
                  word-wrap: break-word;
                }
              </style>

              <div class="table-responsive">
                <table id="topSiswaTable"
                       class="table table-bordered table-striped"
                       style="width:100%;">
                  <thead>
                    <tr>
                      <th style="width:50px;">No</th>
                      <th>Nama Siswa</th>
                      <th style="width:120px;">Kelas</th>
                      <th style="width:140px;">Jumlah Pelanggaran</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 1; foreach ($murid as $m): ?>
                      <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $m->std_name; ?></td>
                        <td><?= isset($m->class_name) ? $m->class_name : '-'; ?></td>
                        <td><?= $m->total_pelanggaran; ?></td>
                      </tr>
                    <?php endforeach; ?>
                    <?php if (empty($murid)): ?>
                      <tr>
                        <td colspan="4" class="text-center">Belum ada data pelanggaran siswa.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>


      </div> <!-- /row -->
      <!-- ================= GRAFIK ================= -->
<div class="row mt-4">

  <div class="col-md-6">
    <div class="card card-outline card-primary">
      <div class="card-header">
        <strong>Grafik Pelanggaran Per Bulan</strong>
      </div>
      <div class="card-body">
        <canvas id="chartBulanan" height="120"></canvas>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card card-outline card-primary">
      <div class="card-header">
        <strong>Grafik Pelanggaran 7 Hari Terakhir</strong>
      </div>
      <div class="card-body">
        <canvas id="chartMingguan" height="120"></canvas>
      </div>
    </div>
  </div>

</div>
<!-- ========================================== -->

    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// ===== BULANAN =====
let bulan = [];
let totalBulan = [];

<?php foreach ($grafikBulanan as $g): ?>
    bulan.push('Bulan <?= $g->bulan ?>');
    totalBulan.push(<?= $g->total ?>);
<?php endforeach; ?>

new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: bulan,
        datasets: [{
            label: 'Jumlah Pelanggaran',
            data: totalBulan
        }]
    }
});

// ===== MINGGUAN =====
let tanggal = [];
let totalHari = [];

<?php foreach ($grafikMingguan as $g): ?>
    tanggal.push('<?= $g->tanggal ?>');
    totalHari.push(<?= $g->total ?>);
<?php endforeach; ?>

new Chart(document.getElementById('chartMingguan'), {
    type: 'line',
    data: {
        labels: tanggal,
        datasets: [{
            label: 'Pelanggaran Harian',
            data: totalHari,
            fill: false
        }]
    }
});
</script>