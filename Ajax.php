<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Ajax extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        /*-- untuk mengatasi error confirm form resubmission  --*/
        header('Cache-Control: no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');

        $this->load->model('ajax_model');
        $this->load->model('admin_model');
    }

    /* ==========================================================
       SERVER-SIDE: LIST PENGGUNA (UNTUK MENU PENGATURAN → PENGGUNA)
       URL: ajax/penggunaData
       ========================================================== */
   public function penggunaData()
    {
        $list = $this->ajax_model->get_pengguna();

        $data = array();
        $no   = isset($_POST['start']) ? intval($_POST['start']) : 0;

        foreach ($list as $row) {

            $no++;
            $sub = array();

            // 1. No
            $sub[] = $no;

            // 2. FullName -> PAKAI full_name (ada underscore)
            $sub[] = $row->full_name;

            // 3. Username
            $sub[] = $row->username;

            // 4. Level
            $sub[] = ucfirst($row->level);

            // 5. Status badge
            $status = ($row->status == 1)
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>';
            $sub[] = $status;

            // 6. Tombol Aksi
            $sub[] = '
                <a class="btn btn-sm btn-warning" style="margin-right:5px; width:32px; height:32px;"
                href="' . base_url('Admin/pengaturanPenggunaEdit/' . $this->encrypt->encode($row->id)) . '"
                title="Edit">
                    <i class="fas fa-edit text-light"></i>
                </a>
                <a class="btn btn-sm btn-danger" style="width:32px; height:32px;"
                id="' . $row->id . '" onclick="deleteDataPengguna(' . $row->id . ')" title="Delete">
                    <i class="fas fa-trash text-white"></i>
                </a>
            ';

            $data[] = $sub;
        }

        $output = array(
            "draw"            => intval($this->input->post('draw')),
            "recordsTotal"    => $this->ajax_model->count_all_pengguna(),
            "recordsFiltered" => $this->ajax_model->count_filtered_pengguna(),
            "data"            => $data,
        );

        // kirim sebagai JSON murni
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($output));
    }       


    /* ==========================================================
       SERVER-SIDE: LIST PELANGGARAN (UNTUK MENU DATA KATEGORI → LIST PELANGGARAN)
       URL: ajax/pelanggaranData
       ========================================================== */
    public function pelanggaranData()
    {
        // Ambil data hasil server-side dari Ajax_model
        $list = $this->ajax_model->get_pelanggaran();

        $data = array();
        $no   = isset($_POST['start']) ? intval($_POST['start']) : 0;

        foreach ($list as $field) {

            $no++;
            $row = array();

            // 1. No
            $row[] = $no;

            // 2. NIS (alias nis_siswa dari query ajax_model)
            $row[] = $field->nis_siswa;

            // 3. NISN (alias nisn_siswa)
            $row[] = $field->nisn_siswa;

            // 4. Nama Siswa
            $row[] = $field->std_name;

            // 5. Kelas
            $row[] = $field->class_name;

            // 6. Kelamin
            $row[] = ucfirst($field->kelamin);

            // =========================
            //  TIPE PELANGGARAN
            // =========================
            $type = $this->db->get_where('tb_tipe_pelanggaran', [
                'id' => $field->type_id
            ])->row();

            $nama_pelanggaran = $type ? $type->violation_name : '-';
            $tingkat          = $type ? ucfirst(strtolower($type->kategori)) : '-';

            // 7. Nama Pelanggaran
            $row[] = $nama_pelanggaran;

            // 8. Tingkat Pelanggaran
            $row[] = $tingkat;

            // 9. Tombol Action
            if ($this->session->userdata('level') == 'Admin') {

                $row[] = '
                    <a class="btn btn-sm btn-primary" style="margin-right:10px; width:32px; height:32px;"
                       href="' . base_url('Admin/dataKategoriListPelanggaranPrint/' . $this->encrypt->encode($field->id)) . '"
                       target="_blank" title="Print">
                        <i class="fas fa-print"></i>
                    </a>
                    <a class="btn btn-sm btn-info" style="margin-right:10px; width:32px; height:32px;"
                       href="' . base_url('Admin/dataKategoriListPelanggaranDetail/' . $this->encrypt->encode($field->id)) . '"
                       title="Detail">
                        <i class="fas fa-info"></i>
                    </a>
                    <a class="btn btn-sm btn-warning" style="margin-right:10px; width:32px; height:32px;"
                       href="' . base_url('Admin/dataKategoriListPelanggaranEdit/' . $this->encrypt->encode($field->id)) . '"
                       title="Edit">
                        <i class="fas fa-edit text-light"></i>
                    </a>
                    <a class="btn btn-sm btn-danger" style="margin-right:10px; width:32px; height:32px;"
                       id="' . $field->id . '" onclick="deleteDataPel(' . $field->id . ')" title="Delete">
                        <i class="fas fa-trash text-white"></i>
                    </a>
                ';

            } elseif ($this->session->userdata('level') == 'Guru') {

                $row[] = '
                    <a class="btn btn-sm btn-primary" style="margin-right:10px; width:32px; height:32px;"
                       href="' . base_url('Guru/listPelanggaranPrint/' . $this->encrypt->encode($field->id)) . '"
                       target="_blank" title="Print">
                        <i class="fas fa-print"></i>
                    </a>
                    <a class="btn btn-sm btn-info" style="margin-right:10px; width:32px; height:32px;"
                       href="' . base_url('Guru/listPelanggaranDetail/' . $this->encrypt->encode($field->id)) . '"
                       title="Detail">
                        <i class="fas fa-info"></i>
                    </a>
                    <a class="btn btn-sm btn-warning" style="margin-right:10px; width:32px; height:32px;"
                       href="' . base_url('Guru/listPelanggaranEdit/' . $this->encrypt->encode($field->id)) . '"
                       title="Edit">
                        <i class="fas fa-edit text-light"></i>
                    </a>
                    <a class="btn btn-sm btn-danger" style="margin-right:10px; width:32px; height:32px;"
                       id="' . $field->id . '" onclick="deleteDataPel(' . $field->id . ')" title="Delete">
                        <i class="fas fa-trash text-white"></i>
                    </a>
                ';
            }

            $data[] = $row;
        }

        $output = array(
            "draw"            => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
            "recordsTotal"    => $this->ajax_model->count_all_pelanggaran(),
            "recordsFiltered" => $this->ajax_model->count_filtered_pelanggaran(),
            "data"            => $data,
        );

        echo json_encode($output);
    }

    /* ==========================================================
       AJAX LAIN
       ========================================================== */

    public function fetch_subNamakelas()
    {
        if ($this->input->post('kelas')) {
            echo $this->ajax_model->fetch_subNamakelas($this->input->post('kelas'));
        }
    }

    public function fetch_subNamaSiswa()
    {
        if ($this->input->post('namaKelas')) {
            echo $this->ajax_model->fetch_subNamaSiswa($this->input->post('namaKelas'));
        }
    }

    /*-- Server-side Data Siswa --*/
    public function siswaData()
    {
        $kelas = $this->admin_model->getKelas();
        $list  = $this->ajax_model->get_siswa();

        $data = array();
        $no   = isset($_POST['start']) ? intval($_POST['start']) : 0;

        foreach ($list as $field) {

            $no++;
            $row = array();

            // 1. No
            $row[] = $no;

            // 2. NIS
            $row[] = $field->nis;

            // 3. NISN
            $row[] = $field->nisn;

            // 4. Nama Siswa
            $row[] = $field->std_name;

            // 5. Kelamin
            $row[] = $field->kelamin;

            // 6. Kelas
            $nama_kelas = '-';
            foreach ($kelas as $kel) {
                if ($kel->id == $field->class_id) {
                    $nama_kelas = $kel->class_name;
                    break;
                }
            }
            $row[] = $nama_kelas;

            // 7. Action
            $row[] = '
                <a class="btn btn-sm btn-info" style="margin-right:5px; width:32px; height:32px;"
                   href="../Admin/dataMasterSiswaDetail/' . $this->encrypt->encode($field->id) . '"
                   title="Detail">
                    <i class="fas fa-info"></i>
                </a>
                <a class="btn btn-sm btn-warning" style="margin-right:5px; width:32px; height:32px;"
                   href="../Admin/dataMasterSiswaEdit/' . $this->encrypt->encode($field->id) . '"
                   title="Edit">
                    <i class="fas fa-edit text-light"></i>
                </a>
                <a class="btn btn-sm btn-danger" style="width:32px; height:32px;"
                   id="' . $field->id . '" onclick="deleteDataSiswa(' . $field->id . ')" title="Delete">
                    <i class="fas fa-trash text-white"></i>
                </a>
            ';

            $data[] = $row;
        }

        $output = array(
            "draw"            => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
            "recordsTotal"    => $this->ajax_model->count_all_siswa(),
            "recordsFiltered" => $this->ajax_model->count_filtered_siswa(),
            "data"            => $data,
        );

        echo json_encode($output);
    }

    public function fetch_nikGuru()
    {
        if ($this->input->post('idGuru')) {

            $dataGuru       = $this->db->get_where('tb_guru', ['id' => $this->input->post('idGuru')])->row();
            $data['nama']   = $dataGuru->teacher_name;
            $data['nik']    = "guru$dataGuru->nik";
            echo json_encode($data);
        }
    }

    public function fetch_nisnWali()
    {
        if ($this->input->post('nisnWali')) {

            $dataNISNWali = $this->db->get_where('tb_siswa', ['id' => $this->input->post('nisnWali')])->row();
            $dataWali     = $this->db->get_where('tb_wali', ['student_id' => $this->input->post('nisnWali')])->row();
            $data['nama'] = $dataWali->parent_name;
            $data['nisn'] = "wali$dataNISNWali->nisn";
            echo json_encode($data);
        }
    }

    public function fetch_nisnSiswa()
    {
        if ($this->input->post('nisnSiswa')) {

            $dataNISSiswa = $this->db->get_where('tb_siswa', ['id' => $this->input->post('nisnSiswa')])->row();
            $data['nama'] = $dataNISSiswa->std_name;
            $data['nisn'] = "siswa$dataNISSiswa->nisn";
            echo json_encode($data);
        }
    }
    public function getSiswaById()
{
    $id = $this->input->post('idSiswa');

    $siswa = $this->db->get_where('tb_siswa', ['id' => $id])->row();

    echo json_encode([
        'nama' => $siswa->std_name,
        'nis'  => $siswa->nis
    ]);
}

public function getGuruById()
{
    $id = $this->input->post('idGuru');

    $guru = $this->db->get_where('tb_guru', ['id' => $id])->row();

    echo json_encode([
        'nama' => $guru->teacher_name,
        'nik'  => $guru->nik
    ]);
}
}


