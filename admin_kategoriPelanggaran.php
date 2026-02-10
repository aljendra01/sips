<div class="content-wrapper">
  <!-- Styling khusus untuk tabel kategori pelanggaran -->
  <style>
    /* Biar teks di kolom Nama Pelanggaran dan Tingkat bisa turun ke bawah */
    #myTable td:nth-child(2),
    #myTable td:nth-child(3) {
      white-space: normal !important;   /* boleh multi-line */
      word-wrap: break-word;
    }

    /* Supaya tombol action tetap rapi */
    #myTable td:nth-child(4) {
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
            <li class="breadcrumb-item"><small><?= $user->username ;?></small></li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('admin/dataKategoriKategoriPelanggaran')?>">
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
             href="#"
             data-toggle="modal"
             data-target="#kategoriPelanggaranAdd">
            <i class="fas fa-plus"></i> Add Data
          </a>
        </div>
        <div class="card-body">

          <div class="input-group">
            <input class="form-control col-sm-12"
                   name="seachKategoriPelanggaran"
                   id="seachKategoriPelanggaran"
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
            <table id="myTable"
                   class="table table-bordered table-striped"
                   style="width:100%">
              <thead>
                <tr>
                  <th scope="col" style="width: 40px;">No</th>
                  <th scope="col">Nama Pelanggaran</th>
                  <th scope="col" style="width: 140px;">Tingkat Pelanggaran</th>
                  <th scope="col" style="width: 160px;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i=0; foreach($tipePelanggaran as $pel) :  $i++;?>
                <tr id="<?= $pel->id; ?>">
                  <td><?= $i ;?></td>

                  <!-- NAMA PELANGGARAN: boleh panjang, akan turun ke baris berikutnya -->
                  <td><?= $pel->violation_name;?></td>

                  <!-- TINGKAT PELANGGARAN: Ringan / Sedang / Berat -->
                  <td><?= ucfirst($pel->kategori); ?></td>

                  <!-- ACTION: di kolom sendiri, selalu terlihat -->
                  <td>
                    <a class="btn btn-sm btn-info"
                       style="margin-right:5px; height: 30px; width: 30px;"
                       href="#"
                       data-toggle="modal"
                       data-target="#pelanggaranDetailModal<?= $pel->id;?>"
                       title="Detail">
                      <i class="fas fa-info"></i>
                    </a>
                    <a class="btn btn-sm btn-warning"
                       style="margin-right:5px; height: 30px; width: 30px;"
                       href="#"
                       data-toggle="modal"
                       data-target="#pelanggaranEditModal<?= $pel->id;?>"
                       title="Edit">
                      <i class="fas fa-edit text-white"></i>
                    </a>
                    <a class="btn btn-sm btn-danger"
                       style="height: 30px; width: 30px;"
                       onclick="deletePel(<?= $pel->id?>)"
                       id="<?= $pel->id ;?>"
                       title="Delete">
                      <i class="fas fa-trash text-white"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>

      <!-- Modal Add-->
      <div class="modal fade" id="kategoriPelanggaranAdd">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-primary">
              <h5 class="modal-title">Add Kategori Pelanggaran</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="<?= base_url('admin/dataKategoriKategoriPelanggaranAdd'); ?>" method="post">
              <div class="modal-body">

                <div class="form-group">
                  <label for="addNama">Nama Kategori Pelanggaran</label>
                  <input type="text"
                         name="nama"
                         class="form-control"
                         id="addNama"
                         placeholder="Nama Kategori Pelanggaran"
                         value="<?= set_value('nama'); ?>">
                  <?= form_error('nama', '<small class="text-danger pl-3">', '</small>');?>
                </div>

                <div class="form-group">
                  <label for="addKategori">Tingkat Pelanggaran</label>
                  <select name="kategori" class="form-control" id="addKategori">
                    <option value="">-- Pilih Tingkat Pelanggaran --</option>
                    <option value="ringan" <?= set_select('kategori','ringan'); ?>>Ringan</option>
                    <option value="sedang" <?= set_select('kategori','sedang'); ?>>Sedang</option>
                    <option value="berat"  <?= set_select('kategori','berat');  ?>>Berat</option>
                  </select>
                  <?= form_error('kategori', '<small class="text-danger pl-3">', '</small>');?>
                </div>

              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                  <i class="fas fa-times"></i>&ensp;Close
                </button>
                <button type="submit" class="btn btn-primary btn-sm">
                  <i class="fas fa-plus"></i>&ensp;Add
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Modal Detail-->
      <?php foreach($tipePelanggaran as $pel) : ?>
      <div class="modal fade" id="pelanggaranDetailModal<?= $pel->id;?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-info">
              <h5 class="modal-title">Detail Kategori Pelanggaran</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form>
              <div class="modal-body">

                <div class="form-group">
                  <label>Nama Kategori Pelanggaran</label>
                  <input type="text" readonly class="form-control"
                         value="<?= $pel->violation_name ;?>">
                </div>
                <div class="form-group">
                  <label>Tingkat Pelanggaran</label>
                  <input type="text" readonly class="form-control"
                         value="<?= ucfirst($pel->kategori);?>">
                </div>

              </div>
              <div class="modal-footer" style='clear:both'>
                <button type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="btn btn-secondary btn-sm">
                  <i class="fas fa-times"></i>&ensp;Close
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- Modal Edit-->
      <?php foreach($tipePelanggaran as $pel) : ?>
      <div class="modal fade" id="pelanggaranEditModal<?= $pel->id;?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header bg-warning">
              <h5 class="modal-title">Edit Kategori Pelanggaran </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="<?= base_url('admin/dataKategoriKategoriPelanggaranEdit'); ?>" method="post">
              <div class="modal-body">

                <input type="hidden" name="z" value="<?= $pel->id ;?>" class="form-control">

                <div class="form-group">
                  <label for="editNama">Nama Kategori Pelanggaran</label>
                  <input type="text"
                         name="nama"
                         class="form-control"
                         id="editNama"
                         value="<?= $pel->violation_name ;?>"
                         placeholder="Nama Kategori Pelanggaran">
                </div>

                <div class="form-group">
                  <label for="editKategori">Tingkat Pelanggaran</label>
                  <?php $lvl = strtolower($pel->kategori); ?>
                  <select name="kategori" class="form-control" id="editKategori">
                    <option value="ringan" <?= ($lvl == 'ringan') ? 'selected' : ''; ?>>Ringan</option>
                    <option value="sedang" <?= ($lvl == 'sedang') ? 'selected' : ''; ?>>Sedang</option>
                    <option value="berat"  <?= ($lvl == 'berat')  ? 'selected' : ''; ?>>Berat</option>
                  </select>
                </div>

              </div>
              <div class="modal-footer justify-content-between">
                <button type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="btn btn-secondary btn-sm">
                  <i class="fas fa-times"></i>&ensp;Close
                </button>
                <button type="submit" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i>&ensp;Update
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <!--End Modal -->

    </div>
  </section>
</div>
