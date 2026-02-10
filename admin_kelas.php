<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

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
              <small><?= html_escape($user->username); ?></small>
            </li>
            <li class="breadcrumb-item">
              <a href="<?= base_url('admin/dataMasterKelas'); ?>">
                <small><?= $page; ?></small>
              </a>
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
    <div class="container-fluid">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h4 class="card-title"><strong><?= $page; ?></strong></h4>
          <a class="btn btn-sm btn-outline-info float-right"
             href="<?= base_url('admin/dataMasterKelasAdd'); ?>">
            <i class="fas fa-plus"></i> Add Data
          </a>
        </div>

        <div class="card-body">

          <!-- SEARCH FORM (dipakai oleh admin_js lewat id seachKategoriPelanggaran) -->
          <div class="input-group mb-3">
            <input class="form-control col-sm-12"
                   name="seachKategoriPelanggaran"
                   id="seachKategoriPelanggaran"
                   type="text"
                   placeholder="Search"
                   aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-primary" type="button">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>

          <table id="myTable"
                 class="table table-bordered table-striped display nowrap"
                 style="width:100%">
            <thead>
              <tr>
                <th scope="col">No</th>
                <th scope="col">Kelas</th>
                <th scope="col">Nama Kelas</th>
                <th scope="col">Total Murid</th>
                <th scope="col">Wali Kelas</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($kelasAll)) : ?>
                <?php $i = 1; foreach ($kelasAll as $kelas) : ?>
                  <tr>
                    <td><?= $i++; ?></td>
                    <td><?= html_escape($kelas->sub_class); ?></td>
                    <td><?= html_escape($kelas->class_name); ?></td>
                    <td><?= (int) $kelas->total_students; ?></td>
                    <td>
                      <?php
                      // Aman dari Notice: jika kolom wali_name tidak ada / null
                      echo (isset($kelas->wali_name) && $kelas->wali_name !== '')
                        ? html_escape($kelas->wali_name)
                        : '-';
                      ?>
                    </td>
                    <td>
                      <a class="btn btn-sm btn-info"
                         style="margin-right:10px; height:30px; width:30px;"
                         href="<?= base_url('admin/dataMasterKelasDetail/' . $this->encrypt->encode($kelas->id)); ?>"
                         title="Detail">
                        <i class="fas fa-info"></i>
                      </a>

                      <a class="btn btn-sm btn-warning"
                         style="margin-right:10px; height:30px; width:30px;"
                         href="<?= base_url('admin/dataMasterKelasEdit/' . $this->encrypt->encode($kelas->id)); ?>"
                         title="Edit">
                        <i class="fas fa-edit text-white"></i>
                      </a>

                      <a class="btn btn-sm btn-danger"
                         style="margin-right:10px; height:30px; width:30px;"
                         onclick="deleteDataKelas(<?= (int)$kelas->id; ?>)"
                         id="<?= (int)$kelas->id; ?>"
                         title="Delete">
                        <i class="fas fa-trash text-white"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

        </div><!-- /.card-body -->
      </div><!-- /.card -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
