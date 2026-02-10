<html>
<head>
  <title></title>
  <style>
    body {
      font-family: 'Times New Roman';
      margin-top: 10px;
      margin-bottom: 10px;
      margin-right: 30px;
      margin-left: 30px;
    }
    img.hidden {
      visibility: hidden;
    }
  </style>
</head>
<body onload="window.print()">

  <?php
    // Cek apakah wali ada atau tidak (parent_name diisi?)
    $hasWali = !empty($onepel->parent_name);
  ?>

  <!-- KOP SURAT -->
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <!-- LOGO -->
      <td width="90" align="center" valign="middle">
        <img src="<?= base_url('assets/sips/img/logo1.png'); ?>"
            style="width:95px; height:auto;">
      </td>

      <!-- TEKS KOP -->
      <td align="center">
        <div style="font-family:'Times New Roman', serif; font-size:17px; line-height:1.4;">
          <strong>PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA</strong><br>
          <strong>DINAS PENDIDIKAN</strong><br>
          <strong style="font-size:18px;">
            SEKOLAH MENENGAH ATAS NEGERI 16 JAKARTA
          </strong><br>
          Jalan Belibis Terusan No.16, Telepon 021-5320137 Palmerah, Jakarta Barat<br>
          Website : www.sman16jakarta.sch.id  
          Email : sman16jkt@gmail.com
        </div>
      </td>
    </tr>

    <!-- KODE POS -->
    <tr>
      <td></td>
      <td align="right" style="font-size:12px; font-family:'Times New Roman', serif;">
        Kode Pos : 11480
      </td>
    </tr>
  </table>

<hr style="border:1px solid #000; margin-top:4px; margin-bottom:8px;">


  <hr style="border:1px groove #000000; margin-top:-10px;" />
  <hr style="border:2px groove #000000; margin-top:-5px;" />

  <div style="padding-left:15px; padding-right:20px;">

    <p style="text-align:center">
      <span style="font-size:18px">
        <span style="font-family:Times New Roman,Times,serif">
          <strong>SURAT PERNYATAAN</strong>
        </span>
      </span>
    </p>

    <p>&nbsp;</p>

    <p>
      <span style="font-size:16px">
        <span style="font-family:Times New Roman,Times,serif">
          Yang bertanda tangan di bawah ini:
        </span>
      </span>
    </p>

    <!-- DATA SISWA -->
    <table border="0" cellpadding="0" cellspacing="0" style="width:100%">
      <tbody>
        <tr>
          <td style="width:170px"><span style="font-size:16px">NIS</span></td>
          <td style="width:10px"><span style="font-size:16px">:</span></td>
          <td><span style="font-size:16px"><?= $onepel->nis; ?></span></td>
        </tr>

        <tr>
          <td><span style="font-size:16px">NISN</span></td>
          <td><span style="font-size:16px">:</span></td>
          <td><span style="font-size:16px"><?= $onepel->nisn; ?></span></td>
        </tr>

        <tr>
          <td><span style="font-size:16px">Nama Siswa</span></td>
          <td><span style="font-size:16px">:</span></td>
          <td><span style="font-size:16px"><?= $onepel->std_name; ?></span></td>
        </tr>

        <tr>
          <td><span style="font-size:16px">Kelas</span></td>
          <td><span style="font-size:16px">:</span></td>
          <td><span style="font-size:16px"><?= $onepel->class_name; ?></span></td>
        </tr>

        <tr>
          <td><span style="font-size:16px">Kelamin</span></td>
          <td><span style="font-size:16px">:</span></td>
          <td><span style="font-size:16px"><?= ucfirst($onepel->kelamin); ?></span></td>
        </tr>
      </tbody>
    </table>

    <!-- ISI PERNYATAAN -->
    <p style="text-align:justify">
      <span style="font-size:16px">
        <span style="font-family:Times New Roman,Times,serif">
          Setelah membaca dengan cermat tentang tata tertib yang berlaku di <?= $oneWeb->school_name ;?> dengan ini menyatakan:
        </span>
      </span>
    </p>

    <ol>
      <li style="text-align:justify">
        <span style="font-size:16px">
          Saya memahami serta menerima sepenuhnya ketentuan tata tertib yang berlaku di <?= $oneWeb->school_name ;?>.
        </span>
      </li>
      <li style="text-align:justify">
        <span style="font-size:16px">
          Saya menaati dan melaksanakan tata tertib yang berlaku di <?= $oneWeb->school_name ;?> dengan sebaik-baiknya dan penuh tanggung jawab.
        </span>
      </li>
      <li style="text-align:justify">
        <span style="font-size:16px">
          Saya bersedia menerima dan melaksanakan sanksi-sanksi yang berlaku di <?= $oneWeb->school_name ;?>, bila saya melakukan pelanggaran tata tertib sekolah.
        </span>
      </li>
      <li style="text-align:justify">
        <span style="font-size:16px">
          Saya berjanji untuk menghormati dan menjunjung tinggi peraturan dan tata tertib yang berlaku di <?= $oneWeb->school_name ;?> dan tidak akan mengulangi kesalahan berupa
          <strong><?= $onepel->violation_name ?></strong> demi menjaga kehormatan, nama baik sekolah, dan demi kepentingan diri saya sebagai siswa.
        </span>
      </li>
      <li style="text-align:justify">
        <span style="font-size:16px">
          Saya akan menghormati semua saran, teguran, maupun peringatan terhadap diri saya, baik yang berasal dari guru, karyawan maupun dari pihak sekolah, baik lisan maupun tertulis.
        </span>
      </li>
    </ol>

    <div style="text-align:justify">
      <span style="font-size:16px">
        Demikian pernyataan ini saya buat dengan sebenar-benarnya. Semoga dapat dipergunakan sebagaimana mestinya. Terima kasih.
      </span>
    </div>

    <br /><br />

   <!-- TANDA TANGAN -->
    <table border="0" cellpadding="0" cellspacing="0" style="width:100%; margin-top:40px;">
      <tbody>
        <tr>
          <!-- KOLOM KIRI KOSONG -->
          <td width="60%"></td>

          <!-- KOLOM KANAN -->
          <td width="40%" style="text-align:center;">
            <span style="font-size:16px;">
              Jakarta Barat, <?= date('d F Y'); ?><br>
              Yang Membuat
            </span>

            <br><br><br><br>

            <span style="font-size:16px; font-weight:bold;">
              <?= $onepel->std_name; ?>
            </span>
          </td>
        </tr>
      </tbody>
    </table>


  </div>

  <!-- jQuery (kalau memang mau dipakai, sebenarnya untuk print tidak wajib) -->
  <script src="<?= base_url('assets/AdminLTE-3.0.5/');?>plugins/jquery/jquery.min.js"></script>

</body>
</html>
