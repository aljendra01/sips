<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Print Data Siswa</title>
  <style>
    body {
      font-family: 'Times New Roman';
      margin: 10px 30px;
      font-size: 12px;
    }

    /* DEFAULT TABLE TANPA BORDER */
    table {
      width: 100%;
      border-collapse: collapse;
    }

    /* KHUSUS TABEL DATA */
    .table-data th,
    .table-data td {
      border: 1px solid #000;
      padding: 6px;
    }

    .table-data th {
      text-align: center;
      background: #f2f2f2;
    }
  </style>
</head>

<body onload="window.print()">

<!-- ================= KOP SURAT (TANPA KOTAK) ================= -->
<table cellpadding="0" cellspacing="0">
  <tr>
    <td width="90" align="center" valign="middle">
      <img src="<?= base_url('assets/sips/img/logo1.png'); ?>" style="width:95px;">
    </td>
    <td align="center">
      <div style="font-size:17px; line-height:1.4;">
        <strong>PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA</strong><br>
        <strong>DINAS PENDIDIKAN</strong><br>
        <strong style="font-size:18px;">SEKOLAH MENENGAH ATAS NEGERI 16 JAKARTA</strong><br>
        Jalan Belibis Terusan No.16, Telepon 021-5320137 Palmerah, Jakarta Barat<br>
        Website : www.sman16jakarta.sch.id &nbsp; Email : sman16jkt@gmail.com
      </div>
    </td>
  </tr>
  <tr>
    <td></td>
    <td align="right" style="font-size:12px;">
      Kode Pos : 11480
    </td>
  </tr>
</table>

<hr style="border:1px solid #000; margin:4px 0 3px;">
<hr style="border:2px solid #000; margin:0 0 15px;">

<!-- ================= JUDUL ================= -->
<div style="text-align:center; margin-bottom:15px;">
  <strong style="font-size:15px; text-decoration:underline;">
    DATA PELANGGARAN SISWA
  </strong>
</div>

<!-- ================= INFO KELAS ================= -->
<p>
  <strong>Kelas</strong> : <?= $kelas->class_name; ?><br>
  <strong>Wali Kelas</strong> : <?= $kelas->wali_name ?? '-'; ?>
</p>

<!-- ================= TABEL DATA (PAKAI BORDER) ================= -->
<table class="table-data">
  <thead>
    <tr>
      <th>No</th>
      <th>NIS</th>
      <th>NISN</th>
      <th>Nama Siswa</th>
      <th>Kelamin</th>
      <th>Nama Pelanggaran</th>
      <th>Tingkat Kategori</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($siswa)) : ?>
      <?php $no = 1; foreach ($siswa as $s) : ?>
        <tr>
          <td align="center"><?= $no++; ?></td>
          <td><?= $s->nis; ?></td>
          <td><?= $s->nisn; ?></td>
          <td><?= $s->std_name; ?></td>
          <td><?= ucfirst($s->kelamin); ?></td>
          <td><?= $s->nama_pelanggaran ?? '-'; ?></td>
          <td><?= $s->tingkat_kategori ?? '-'; ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else : ?>
      <tr>
        <td colspan="7" align="center">Tidak ada data</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<br><br>

<!-- ================= TANDA TANGAN (TANPA KOTAK) ================= -->
<table>
  <tr>
    <td width="60%"></td>
    <td width="40%" align="center">
      Jakarta, <?= date('d F Y'); ?><br><br>
      Mengetahui,<br>
      Wali Kelas<br><br><br><br>
      <strong><u><?= $kelas->wali_name ?? '-' ?></u></strong>
    </td>
  </tr>
</table>

</body>
</html>
