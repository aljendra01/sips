<div class="content-wrapper">
  <!-- Styling khusus untuk tabel List Pelanggaran -->
  <style>
    /* Biar teks Nama Pelanggaran & Tingkat bisa turun ke bawah */
    #pelanggaranData td:nth-child(7),
    #pelanggaranData td:nth-child(8) {
      white-space: normal !important;
      word-wrap: break-word;
    }

    /* Action tetap satu baris di kolom paling kanan */
    #pelanggaranData td:nth-child(9) {
      white-space: nowrap;
    }
  </style>

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?= $page ;?></h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <small><?= $this->session->userdata('level') ;?></small>
            </li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('admin/dataKategoriListPelanggaran')?>">
                <small><?= $page ;?></small>
              </a>
            </li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->

      <?php if(validation_errors()) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-danger" role="alert">
              <h5><i class="fas fa-info"></i> Note:</h5>
              <?= validation_errors(); ?>
            </div>
          </div>
        </div>
      <?php endif ;?>

      <?php if($this->session->flashdata('message') == TRUE) : ?>
        <div class="row">
          <div class="col-12">
            <div class="alert callout callout-info bg-danger" role="alert">
              <h5><i class="fas fa-info"></i> Note:</h5>
              <?= $this->session->flashdata('message'); ?>
            </div>
          </div>
        </div>
      <?php endif ;?>

    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->


  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Default box -->
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title" text-align="center">
            <strong><?= $page; ?></strong>
          </h4>
          <a class="btn btn-sm btn-outline-info float-right"
             href="<?= base_url('admin/dataKategoriListPelanggaranAdd')?>">
            <i class="fas fa-plus"></i> Add Data
          </a>
        </div>
        <div class="card-body">
          <!-- SEARCH FORM -->
          <div class="input-group mb-3">
            <input class="form-control col-sm-12"
                   name="seachListPelanggaran"
                   id="seachListPelanggaran"
                   type="text"
                   placeholder="Search"
                   aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-primary">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>

          <div class="table-responsive">
            <table id="pelanggaranData"
                   class="table table-bordered table-striped"
                   style="width:100%">
              <thead>
                <tr>
                  <th scope="col" style="width:50px;">No</th>
                  <th scope="col">NIS</th>
                  <th scope="col">NISN</th>
                  <th scope="col">Nama Siswa</th>
                  <th scope="col">Kelas</th>
                  <th scope="col">Kelamin</th>
                  <th scope="col">Nama Pelanggaran</th>
                  <th scope="col">Tingkat Pelanggaran</th>
                  <th scope="col" style="width:150px;">Action</th>
                </tr>
              </thead>
              <!-- tbody diisi DataTables via Ajax -->
            </table>
          </div>

        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
    </div>
    <!-- /.Container Fluid -->
  </section>
  <!-- /.content -->

</div>
<script>
$(document).ready(function () {

  var table = $('#pelanggaranData').DataTable({

    processing: true,
    serverSide: false,
    searching: true, // AKTIFKAN SEARCH

    ajax: {
      url: "<?= base_url('admin/getDataListPelanggaran'); ?>",
      type: "GET",
      dataSrc: "data"
    },

    columns: [
      { data: null },
      { data: "nis" },
      { data: "nisn" },
      { data: "std_name" },
      { data: "class_name" },
      { data: "kelamin" },
      { data: "violation_name" },
      { data: "kategori" },
      {
        data: "id",
        render: function (data) {
          return `
            <a href="<?= base_url('admin/dataKategoriListPelanggaranEdit/'); ?>${data}"
               class="btn btn-sm btn-warning">Edit</a>

            <a href="<?= base_url('admin/dataKategoriListPelanggaranDelete/'); ?>${data}"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Yakin hapus?')">Hapus</a>
          `;
        }
      }
    ],

    order: [],

    rowCallback: function (row, data, index) {
      $('td:eq(0)', row).html(index + 1);
    }

  });


  // SEARCH MANUAL
  $('#seachListPelanggaran').on('keyup', function () {
    table.search(this.value).draw();
  });

});
</script>

