<script type="text/javascript">
  // =========================================
  // KONFIGURASI GLOBAL
  // =========================================

  var baseUrl = "<?= base_url(); ?>";

  // Ganti label file input (custom-file-input)
  $('.custom-file-input').on('change', function () {
    let fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').addClass("selected").html(fileName);
  });

  // Toastr config
  toastr.options = {
    closeButton: false,
    debug: false,
    newestOnTop: false,
    progressBar: false,
    positionClass: "toast-top-center",
    preventDuplicates: false,
    onclick: null,
    showDuration: "300",
    hideDuration: "1000",
    timeOut: "5000",
    extendedTimeOut: "1000",
    showEasing: "swing",
    hideEasing: "linear",
    showMethod: "fadeIn",
    hideMethod: "fadeOut"
  };

  <?php if ($this->session->flashdata('success')) { ?>
    toastr.success("<?= $this->session->flashdata('success'); ?>");
  <?php } else if ($this->session->flashdata('error')) { ?>
    toastr.error("<?= $this->session->flashdata('error'); ?>");
  <?php } else if ($this->session->flashdata('warning')) { ?>
    toastr.warning("<?= $this->session->flashdata('warning'); ?>");
  <?php } else if ($this->session->flashdata('info')) { ?>
    toastr.info("<?= $this->session->flashdata('info'); ?>");
  <?php } ?>

  // Date range picker (awal & akhir)
  $('#reservation').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    timePicker: true,
    timePicker24Hour: true,
    timePickerSeconds: true,
    startDate: moment().startOf('second'),
    locale: { format: 'YYYY-MM-DD HH:mm:ss' }
  });

  $('#akhir').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    timePicker: true,
    timePicker24Hour: true,
    timePickerSeconds: true,
    startDate: moment().startOf('second'),
    locale: { format: 'YYYY-MM-DD HH:mm:ss' }
  });

  // =========================================
  // DOCUMENT READY 1
  // (tabel kecil, filter, dropdown kelas/siswa)
  // =========================================
  $(document).ready(function () {

    // Tabel "terakhir" (dashboard, tanpa server-side)
    if ($('#terakhir').length) {
      $('#terakhir').DataTable({
        rowReorder: { selector: 'td:nth-child(2)' },
        responsive: true,
        paging: false,
        lengthChange: false,
        searching: false,
        ordering: true,
        info: false,
        autoWidth: false
      });
    }

    // Tabel "terbanyak" (dashboard, tanpa server-side)
    if ($('#terbanyak').length) {
      $('#terbanyak').DataTable({
        rowReorder: { selector: 'td:nth-child(2)' },
        responsive: true,
        paging: false,
        lengthChange: false,
        searching: false,
        ordering: true,
        info: false,
        autoWidth: false
      });
    }

    // Tabel myTable (tanpa server-side, untuk kategori pelanggaran dll.)
    if ($('#myTable').length) {
      var oTable = $('#myTable').DataTable({
        sDom: 'lrtip',
        paging: true,
        responsive: true,
        autoWidth: false,
        info: false,
        ordering: true,
        lengthChange: false
      });

      $('#seachKategoriPelanggaran').on('keyup', function () {
        oTable.search(this.value).draw();
      });
    }

    // ===============================
    // AJAX dropdown Kelas & Siswa
    // ===============================

    // Pilih Kelas → load Nama Kelas
    $('#kelas').change(function () {
      var kelas = $('#kelas').val();
      if (kelas !== '') {
        $.ajax({
          url: baseUrl + 'ajax/fetch_subNamakelas',
          method: "POST",
          data: { kelas: kelas },
          success: function (data) {
            $('#namaKelas').html(data);

            if (kelas === 'I') {
              $('#namaSiswa').html('<option value="" selected="selected">Pilih Kategori Kelas Terlebih Dahulu</option>');
            } else {
              $('#namaSiswa').html('<option value="" selected="selected">Pilih Nama Kelas Terlebih Dahulu</option>');
            }
          }
        });
      }
    });

    // Pilih Nama Kelas → load Nama Siswa
    $('#namaKelas').change(function () {
      var namaKelas = $('#namaKelas').val();
      if (namaKelas !== '') {
        $.ajax({
          url: baseUrl + 'ajax/fetch_subNamaSiswa',
          method: "POST",
          data: { namaKelas: namaKelas },
          success: function (data) {
            $('#namaSiswa').html(data);
          }
        });
      }
    });

    // Kelas (versi form tambah pelanggaran)
    $('#addkelas').change(function () {
      var kelas = $('#addkelas').val();
      if (kelas !== '') {
        $.ajax({
          url: baseUrl + 'ajax/fetch_subNamakelas',
          method: "POST",
          data: { kelas: kelas },
          success: function (data) {
            $('#addnamaKelas').html(data);
          }
        });
      }
    });

    // Tipe Pencarian Laporan
    $('#tipePencarian').change(function () {
      var pencarian = $('#tipePencarian').val();

      if (pencarian === 'siswa') {
        $("#pencarianKelas").hide();
        $("#pencarianSiswa").show();
      } else if (pencarian === 'kelas') {
        $("#pencarianSiswa").hide();
        $("#pencarianKelas").show();
      } else {
        $("#pencarianKelas").hide();
        $("#pencarianSiswa").hide();
      }
    });
  });

// =========================================
// DOCUMENT READY 2
// (Form ADD Pengguna: Level & isi otomatis nama+username)
// =========================================
$(document).ready(function () {

  // Pilih level pengguna (Admin / Guru / Siswa)
  $('#addPenggunaLevel').change(function () {
    var penggunaLevel = $('#addPenggunaLevel').val();

    $("#addPenggunaAdmin").hide();
    $("#addPenggunaGuru").hide();
    $("#addPenggunaSiswa").hide();

    if (penggunaLevel === 'Admin') {
      $("#addPenggunaAdmin").show();
    } else if (penggunaLevel === 'Guru') {
      $("#addPenggunaGuru").show();
    } else if (penggunaLevel === 'Siswa') {
      $("#addPenggunaSiswa").show();
    }
  });

  // ================= GURU =================
  $('#addNIKGuru').change(function () {
    var idGuru = $(this).val();
    if (idGuru !== '') {
      $.ajax({
        url: baseUrl + 'ajax/fetch_nikGuru',
        method: "POST",
        dataType: 'json',
        data: { idGuru: idGuru },
        success: function (data) {
          $('#addPenggunaFullnameGuru').val(data.nama);
          $('#addPenggunaUsernameGuru').val(data.nik);
          $('#addPenggunaPasswordGuru').val(data.nik);
        }
      });
    }
  });

  // ================= SISWA (PAKAI NIS) =================
  $('#addNISSiswa').change(function () {
    var nisSiswa = $(this).val();
    if (nisSiswa !== '') {
      $.ajax({
        url: baseUrl + 'ajax/fetch_nisSiswa',
        method: "POST",
        dataType: 'json',
        data: { nisSiswa: nisSiswa },
        success: function (data) {
          $('#addPenggunaFullnameSiswa').val(data.nama);
          $('#addPenggunaUsernameSiswa').val(data.nama); // sesuai permintaan kamu
          $('#addPenggunaPasswordSiswa').val(data.nis);  // password = NIS
        }
      });
    }
  });

});


  // =========================================
  // PLUGIN LAIN (sortable, select2, inputmask, datepicker)
  // =========================================
  $(function () {
    'use strict';

    // Sortable dashboard widgets
    $('.connectedSortable').sortable({
      placeholder: 'sort-highlight',
      connectWith: '.connectedSortable',
      handle: '.card-header, .nav-tabs',
      forcePlaceholderSize: true,
      zIndex: 999999
    });

    $('.connectedSortable .card-header, .connectedSortable .nav-tabs-custom')
      .css('cursor', 'move');

    // Select2
    $('.select2').select2();

    // Auto hide alert form_validation setelah 5 detik
    var timeout = 5000;
    $('.alert').delay(timeout).fadeOut(500);

    // Inputmask
    $('[data-mask]').inputmask();

    // DatePicker no conflict
    var datepicker = $.fn.datepicker.noConflict();
    $.fn.bootstrapDP = datepicker;
    $('#tglLhr .input-group.date').datepicker({});
  });

  // =========================================
  // FUNGSI DELETE VIA AJAX (swal)
  // =========================================

  function swalReloadSuccess(msg) {
    swal({
      title: "Deleted!",
      text: msg,
      type: "success",
      showConfirmButton: false,
      timer: 1500
    });
    setTimeout(function () { location.reload(); }, 2000);
  }

  function swalReloadError(msg) {
    swal({
      title: "Canceled!",
      text: msg,
      type: "error",
      showConfirmButton: false,
      timer: 1500
    });
    setTimeout(function () { location.reload(); }, 2000);
  }

  function deletePel(id) {
    swal({
      title: "Apakah Anda Yakin Ingin Menghapus?",
      text: "Anda tidak akan dapat memulihkan data ini!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: "<?= base_url('admin/dataKategoriKategoriPelanggaranDelete') ?>",
        method: "post",
        data: { id: id },
        dataType: 'json',
        success: function () { swalReloadSuccess("Data Berhasil Di Hapus."); },
        error: function () { swalReloadError("Data Tidak Dapat Di Hapus."); }
      });
    });
  }

  function deleteDataPel(id) {
    swal({
      title: "Apakah Anda Yakin Ingin Menghapus?",
      text: "Anda tidak akan dapat memulihkan data ini!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: "<?= base_url('admin/dataKategoriListPelanggaranDelete') ?>",
        method: "post",
        data: { id: id },
        dataType: 'json',
        success: function () { swalReloadSuccess("Data Berhasil Di Hapus."); },
        error: function () { swalReloadError("Data Tidak Dapat Di Hapus."); }
      });
    });
  }

  function deleteDataGuru(id) {
    swal({
      title: "Apakah Anda Yakin Ingin Menghapus?",
      text: "Anda tidak akan dapat memulihkan data ini!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: "<?= base_url('admin/dataMasterGuruDelete') ?>",
        method: "post",
        data: { id: id },
        dataType: 'json',
        success: function () { swalReloadSuccess("Data Berhasil Di Hapus."); },
        error: function () { swalReloadError("Data Tidak Dapat Di Hapus."); }
      });
    });
  }

  function deleteDataKelas(id) {
    swal({
      title: "Apakah Anda Yakin Ingin Menghapus?",
      text: "Anda tidak akan dapat memulihkan data ini!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: "<?= base_url('admin/dataMasterKelasDelete') ?>",
        method: "post",
        data: { id: id },
        dataType: 'json',
        success: function () { swalReloadSuccess("Data Berhasil Di Hapus."); },
        error: function () { swalReloadError("Data Tidak Dapat Di Hapus."); }
      });
    });
  }

  function deleteDataSiswa(id) {
    swal({
      title: "Apakah Anda Yakin Ingin Menghapus?",
      text: "Anda tidak akan dapat memulihkan data ini!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: "<?= base_url('admin/dataMasterSiswaDelete') ?>",
        method: "post",
        data: { id: id },
        dataType: 'json',
        success: function () { swalReloadSuccess("Data Berhasil Di Hapus."); },
        error: function () { swalReloadError("Data Tidak Dapat Di Hapus."); }
      });
    });
  }

  function deleteDataPengguna(id) {
    swal({
      title: "Apakah Anda Yakin Ingin Menghapus?",
      text: "Anda tidak akan dapat memulihkan data ini!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it!",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: "<?= base_url('admin/pengaturanPenggunaDelete') ?>",
        method: "post",
        data: { id: id },
        dataType: 'json',
        success: function () { swalReloadSuccess("Data Berhasil Di Hapus."); },
        error: function () { swalReloadError("Data Tidak Dapat Di Hapus."); }
      });
    });
  }

  // =========================================
  // DATATABLES SERVER-SIDE (PELANGGARAN & SISWA & PENGGUNA)
  // =========================================

  // Pelanggaran
  if ($('#pelanggaranData').length) {
    var pelanggaranData = $('#pelanggaranData').DataTable({
      sDom: 'lrtip',
      lengthChange: false,
      processing: true,
      serverSide: true,
      order: [],
      ajax: {
        url: baseUrl + 'ajax/pelanggaranData',
        type: "POST"
      },
      columnDefs: [{
        targets: [0],
        orderable: false
      }],
      responsive: true
    });

    $('#seachListPelanggaran').on('keyup', function () {
      pelanggaranData.search(this.value).draw();
    });
  }

  // Siswa
  if ($('#siswaData').length) {
    var siswaData = $('#siswaData').DataTable({
      sDom: 'lrtip',
      lengthChange: false,
      processing: true,
      serverSide: true,
      order: [],
      ajax: {
        url: baseUrl + 'ajax/siswaData',
        type: "POST"
      },
      columnDefs: [{
        targets: [0],
        orderable: false
      }],
      responsive: true
    });

    $('#seachSiswa').on('keyup', function () {
      siswaData.search(this.value).draw();
    });
  }

  // PENGGUNA (INI BAGIAN PENTING)
  $(document).ready(function () {
    if ($('#penggunaData').length && !$.fn.dataTable.isDataTable('#penggunaData')) {
      var penggunaData = $('#penggunaData').DataTable({
        sDom: 'lrtip',
        lengthChange: false,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
          url: baseUrl + 'ajax/penggunaData',
          type: "POST"
        },
        columnDefs: [
          { targets: [0], orderable: false },   // kolom NO
          { targets: [-1], orderable: false }   // kolom ACTION
        ],
        responsive: true
      });

      $('#seachPengguna').on('keyup', function () {
        penggunaData.search(this.value).draw();
      });
    }
  });
</script> 


