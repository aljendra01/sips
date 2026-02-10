<!-- application/views/admin/modul_dataKategori/admin_dataSiswa.php -->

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
            <li class="breadcrumb-item">
              <small><?= $this->session->userdata('level'); ?></small>
            </li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('Admin/dataKategoriDataSiswa'); ?>">
                <small><?= $page; ?></small>
              </a>
            </li>
          </ol>
        </div>
      </div>

      <?php if (validation_errors()) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-danger">
              <h5><i class="fas fa-info"></i> Note:</h5>
              <?= validation_errors(); ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('message')) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-danger">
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
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title"><strong><?= $page; ?></strong></h4>

          <!-- FILTER + PRINT -->
          <form class="form-inline float-right" method="get"
                action="<?= base_url('Admin/dataKategoriDataSiswa'); ?>">

            <div class="input-group mr-2">
              <select class="form-control" name="kelas">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach ($kelas as $k) : ?>
                  <option value="<?= $k->id; ?>"
                    <?= (isset($_GET['kelas']) && $_GET['kelas'] == $k->id) ? 'selected' : ''; ?>>
                    <?= $k->sub_class . ' ' . $k->class_name; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <button class="btn btn-sm btn-primary mr-2" type="submit">
              <i class="fas fa-filter"></i> Filter
            </button>

           <?php if (!empty($_GET['kelas'])) : ?>

              <!-- PRINT -->
              <a href="<?= base_url('Admin/printDataSiswa?kelas=' . $_GET['kelas']); ?>"
                target="_blank"
                class="btn btn-sm btn-success mr-2">
                <i class="fas fa-print"></i> Print
              </a>

              

            <?php endif; ?>

            <!-- ADD DATA -->
            <a class="btn btn-sm btn-outline-info"
              href="<?= base_url('Admin/dataKategoriDataSiswaAdd'); ?>">
              <i class="fas fa-plus"></i> Add Data
            </a>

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
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($siswaAll)) :
                $no = 1;
                foreach ($siswaAll as $s) :
                  $pel = isset($rekapPelanggaran[$s->id]) ? $rekapPelanggaran[$s->id] : null;
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $s->nis; ?></td>
                  <td><?= $s->nisn; ?></td>
                  <td><?= $s->std_name; ?></td>
                  <td><?= ucfirst($s->kelamin); ?></td>
                  <td><?= $pel ? $pel->nama_pelanggaran : '-'; ?></td>
                  <td><?= $pel ? $pel->tingkat_pelanggaran : '-'; ?></td>
                  <td>
                    <a href="<?= base_url('Admin/dataKategoriDataSiswaDetail/' . $this->encrypt->encode($s->id)); ?>"
                       class="btn btn-info btn-sm">
                      <i class="fas fa-info-circle"></i>
                    </a>
                    <a href="<?= base_url('Admin/dataKategoriDataSiswaEdit/' . $this->encrypt->encode($s->id)); ?>"
                       class="btn btn-warning btn-sm">
                      <i class="fas fa-edit"></i>
                    </a>
                    <button type="button"
                            class="btn btn-danger btn-sm"
                            onclick="deleteSiswa(<?= $s->id; ?>)">
                      <i class="fas fa-trash"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
function deleteSiswa(id) {
  if (confirm('Yakin ingin menghapus data siswa ini?')) {
    $.ajax({
      url: "<?= base_url('Admin/dataKategoriDataSiswaDelete'); ?>",
      type: "POST",
      data: {id: id},
      success: function () {
        location.reload();
      },
      error: function () {
        alert('Gagal menghapus data.');
      }
    });
  }
}
</script>
