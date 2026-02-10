<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        /*-- Check Session  --*/
        is_login();
        /*-- untuk mengatasi error confirm form resubmission  --*/
        header('Cache-Control: no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');

        $this->load->model('admin_model');
    }

    /* =========================
       DASHBOARD
       ========================= */

    public function index()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['ttlSiswa']           = $this->admin_model->getCountSiswa();
        $data['ttlTipePelanggaran'] = $this->admin_model->getCountTipePelanggaran();
        $data['ttlUsers']           = $this->admin_model->getCountUsers();
        $data['ttlGuru']            = $this->admin_model->getCountGuru();

        $data['murid']       = $this->admin_model->TopMurid();
        $data['pelanggaran'] = $this->admin_model->TopPelanggaran();

            // ===== DATA GRAFIK DASHBOARD =====
    $data['grafikBulanan'] = $this->db->query("
        SELECT MONTH(reported_on) AS bulan, COUNT(id) AS total
        FROM tb_pelanggaran
        WHERE YEAR(reported_on) = YEAR(CURDATE())
        GROUP BY MONTH(reported_on)
        ORDER BY bulan
    ")->result();

    $data['grafikMingguan'] = $this->db->query("
        SELECT DATE(reported_on) AS tanggal, COUNT(id) AS total
        FROM tb_pelanggaran
        WHERE reported_on >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(reported_on)
        ORDER BY tanggal
    ")->result();

        
        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Dashbord";
        $data['page']   = "Dashboard";
        $this->template->load('admin/layout/admin_template', 'admin/admin_dashboard', $data);
    }

    public function dashboardDetail($id)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin');
        }

        $decodedId = $this->encrypt->decode($id);

        $data['user']              = $this->db->get_where('tb_users', ['username' => $this->session->userdata('username')])->row();
        $data['onePelanggaranAll'] = $this->admin_model->getOnePelanggaranByID($decodedId);
        $data['oneSiswa']          = $this->admin_model->getOneSiswa($decodedId);
        $data['pelanggaranTotal']  = $this->admin_model->getCountPelanggaran($decodedId);
        $data['pelanggaran']       = $this->admin_model->getPelanggaranByID($decodedId);

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Dashboard";
        $data['page']   = "Detail Pelanggaran";
        $this->template->load('admin/layout/admin_template', 'admin/admin_dashboardDetail', $data);
    }

    /* =========================
       KATEGORI PELANGGARAN
       ========================= */

    public function dataKategoriKategoriPelanggaran()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['tipePelanggaran'] = $this->admin_model->getKategoriPelanggaran();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Kategori";
        $data['page']   = "Kategori Pelanggaran";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataKategori/admin_kategoriPelanggaran',
            $data
        );
    }

    public function dataKategoriKategoriPelanggaranAdd()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['tipePelanggaran'] = $this->admin_model->getKategoriPelanggaran();

        // Sekarang KATEGORI (ringan / sedang / berat), bukan point
        $this->form_validation->set_rules('nama', 'Nama Kategori Pelanggaran', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori Pelanggaran', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Kategori";
            $data['page']   = "Kategori Pelanggaran Add";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataKategori/admin_kategoriPelanggaran',
                $data
            );
        } else {
            $insert = [
                'violation_name' => htmlspecialchars($this->input->post('nama')),
                'kategori'       => $this->input->post('kategori') // 'ringan' / 'sedang' / 'berat'
            ];

            $this->db->insert('tb_tipe_pelanggaran', $insert);
            $this->toastr->success('Kategori Pelanggaran ' . $this->input->post('nama') . ' Telah Ditambahkan!');
            redirect('admin/dataKategoriKategoriPelanggaran');
        }
    }

    public function dataKategoriKategoriPelanggaranEdit()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['tipePelanggaran'] = $this->admin_model->getKategoriPelanggaran();

        $this->form_validation->set_rules('nama', 'Nama Kategori Pelanggaran', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori Pelanggaran', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Kategori";
            $data['page']   = "Kategori Pelanggaran Edit";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataKategori/admin_kategoriPelanggaran',
                $data
            );
        } else {
            $update = [
                'violation_name' => htmlspecialchars($this->input->post('nama')),
                'kategori'       => $this->input->post('kategori')
            ];

            $this->db->where('id', $this->input->post('z'));
            $this->db->update('tb_tipe_pelanggaran', $update);
            $this->toastr->success('Kategori Pelanggaran ' . $this->input->post('nama') . ' Telah Di Update!');
            redirect('admin/dataKategoriKategoriPelanggaran');
        }
    }

    public function dataKategoriKategoriPelanggaranDelete()
    {
        $id = $this->input->post("id");
        $this->db->delete('tb_tipe_pelanggaran', ['id' => $id]);
        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

    /* =========================
       LIST PELANGGARAN
       ========================= */

    public function dataKategoriListPelanggaran()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Kategori";
        $data['page']   = "List Pelanggaran";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataKategori/admin_listPelanggaran',
            $data
        );
    }

 public function getDataListPelanggaran()
{
    header('Content-Type: application/json'); // TAMBAH INI

    $query = $this->db->query("
        SELECT 
            tb_pelanggaran.id,
            tb_siswa.nis,
            tb_siswa.nisn,
            tb_siswa.std_name,
            tb_kelas.class_name,
            tb_siswa.kelamin,
            tb_tipe_pelanggaran.violation_name,
            tb_tipe_pelanggaran.kategori,
            tb_guru.teacher_name,
            tb_pelanggaran.reported_on
        FROM tb_pelanggaran
        JOIN tb_siswa ON tb_pelanggaran.student_id = tb_siswa.id
        JOIN tb_kelas ON tb_pelanggaran.class_id = tb_kelas.id
        JOIN tb_guru ON tb_pelanggaran.teacher_id = tb_guru.id
        JOIN tb_tipe_pelanggaran ON tb_pelanggaran.type_id = tb_tipe_pelanggaran.id
        ORDER BY tb_pelanggaran.id DESC
    ");

    echo json_encode([
        "data" => $query->result()
    ], JSON_UNESCAPED_UNICODE); // TAMBAH INI

    exit;
}


    public function dataKategoriListPelanggaranAdd()
	{
		$data['user'] = $this->db
			->get_where('tb_users', [
				'username' => $this->session->userdata('username')
			])->row();

		$data['guruAll']        = $this->admin_model->getGuru();
		$data['pelanggaranAll'] = $this->admin_model->getKategoriPelanggaran();

		$this->form_validation->set_rules('kelas','Kelas','required');
		$this->form_validation->set_rules('namaKelas','Nama Kelas','required');
		$this->form_validation->set_rules('namaSiswa','Nama Siswa','required');
		$this->form_validation->set_rules('pelapor','Pelapor','required');
		$this->form_validation->set_rules('pelanggaran','Kategori Pelanggaran','required');

		if ($this->form_validation->run() == false) {

			$data['title']  = $this->admin_model->website();
			$data['parent'] = "List Pelanggaran";
			$data['page']   = "List Pelanggaran Add";
			$this->template->load(
				'admin/layout/admin_template',
				'admin/modul_dataKategori/admin_listPelanggaranAdd',
				$data
			);

		} else {

			$idSiswa   = $this->input->post('namaSiswa');
			$idKelas   = $this->input->post('namaKelas');
			$idPelapor = $this->input->post('pelapor');
			$idTipe    = $this->input->post('pelanggaran');

			$oneSiswa           = $this->admin_model->getOneSiswa($idSiswa);
			$nisn               = $oneSiswa ? $oneSiswa->nisn      : null;
			$namaSiswaForToast  = $oneSiswa ? $oneSiswa->std_name : 'Siswa';

			$insertData = [
				'class_id'    => $idKelas,
				'teacher_id'  => $idPelapor,
				'student_id'  => $idSiswa,
				'nisn'        => $nisn,
				'type_id'     => $idTipe,
				'reported_on' => date('Y-m-d H:i:s')
			];

			$this->db->insert('tb_pelanggaran', $insertData);

			$this->toastr->success('Pelanggaran siswa '.$namaSiswaForToast.' telah ditambahkan!');
			redirect('admin/dataKategoriListPelanggaran');
		}
	}

    public function dataKategoriListPelanggaranPrint($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }

        if ($id === null) {
            $this->toastr->error('Data yang Anda inginkan tidak mempunyai ID');
            redirect('admin/dataKategoriListPelanggaran');
        }

        if (is_numeric($id)) {
            $this->toastr->error('Hanya bisa menggunakan ID yang sudah dienkripsi');
            redirect('admin/dataKategoriListPelanggaran');
        }

        $decodedId = $this->encrypt->decode($id);
        if (!$decodedId) {
            $this->toastr->error('ID tidak valid / gagal didekripsi');
            redirect('admin/dataKategoriListPelanggaran');
        }

        $onepel = $this->admin_model->getOnePelanggaran($decodedId);
        if (!$onepel) {
            $this->toastr->error('Data pelanggaran tidak ditemukan');
            redirect('admin/dataKategoriListPelanggaran');
        }

        $data['user']   = $this->db->get_where('tb_users', ['username' => $this->session->userdata('username')])->row();
        $data['oneWeb'] = $this->admin_model->getOneWebsite($this->session->userdata('school_name'));
        $data['onepel'] = $onepel;

        $data['title']  = "List Pelanggaran Detail";
        $data['parent'] = "List Pelanggaran";
        $data['page']   = "List Pelanggaran Detail";

        $this->load->view('admin/modul_dataKategori/admin_listPelanggaranPrint', $data);
    }

    public function dataKategoriListPelanggaranDetail($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataKategoriListPelanggaran');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataKategoriListPelanggaran');
        }

        $data['user']  = $this->db->get_where('tb_users', ['username' => $this->session->userdata('username')])->row();
        $data['onepel'] = $this->admin_model->getOnePelanggaran($this->encrypt->decode($id));

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "List Pelanggaran";
        $data['page']   = "List Pelanggaran Detail";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataKategori/admin_listPelanggaranDetail',
            $data
        );
    }

    public function dataKategoriListPelanggaranEdit($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataKategoriListPelanggaran');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataKategoriListPelanggaran');
        }

        $data['user']  = $this->db->get_where('tb_users', ['username' => $this->session->userdata('username')])->row();
        $data['onepel']          = $this->admin_model->getOnePelanggaran($this->encrypt->decode($id));
        $data['pelanggaranAll']  = $this->admin_model->getKategoriPelanggaran();
        $data['guruAll']         = $this->admin_model->getGuru();

        $this->form_validation->set_rules('kelas', 'Kelas', 'required');
        $this->form_validation->set_rules('namaKelas', 'Nama Kelas', 'required');
        $this->form_validation->set_rules('namaSiswa', 'Nama Siswa', 'required');
        $this->form_validation->set_rules('pelapor', 'Pelapor', 'required');
        $this->form_validation->set_rules('pelanggaran', 'Kategori Pelanggaran', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "List Pelanggaran";
            $data['page']   = "List Pelanggaran Edit";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataKategori/admin_listPelanggaranEdit',
                $data
            );
        } else {
            $idSiswa = $this->input->post('namaSiswa');
            $oneSiswa = $this->admin_model->getOneSiswa($idSiswa);

            $dataUpdate = [
                'class_id'    => $this->input->post('namaKelas'),
                'teacher_id'  => $this->input->post('pelapor'),
                'student_id'  => $idSiswa,
                'nisn'        => $oneSiswa ? $oneSiswa->nisn : null,
                'type_id'     => $this->input->post('pelanggaran'),
                'reported_on' => date('Y-m-d H:i:s')
            ];

            $this->db->where('id', $this->input->post('z'));
            $this->db->update('tb_pelanggaran', $dataUpdate);
            $this->toastr->success('List Pelanggarn Data Siswa  ' . $this->input->post('namaSiswa') . ' Telah Di Update!');
            redirect('admin/dataKategoriListPelanggaran');
        }
    }

    public function dataKategoriListPelanggaranDelete()
    {
        $id = $this->input->post("id");

        $this->db->delete('tb_pelanggaran', ['id' => $id]);

        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

    /* =========================
       DATA SISWA PER KELAS
       ========================= */

    public function dataKategoriDataSiswa()
    {
        $kelas_id = $this->input->get('kelas');

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['kelas'] = $this->admin_model->getKelas();

        $data['siswaAll']         = [];
        $data['rekapPelanggaran'] = [];

        if ($kelas_id) {
            $data['siswaAll'] = $this->admin_model->getSiswaByKelas($kelas_id);
            $rekap            = $this->admin_model->getRekapPelanggaranByKelas($kelas_id);

            $map = [];
            foreach ($rekap as $r) {
                $map[$r->student_id] = $r;
            }
            $data['rekapPelanggaran'] = $map;
        }

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Kategori";
        $data['page']   = "Data Siswa per Kelas";

        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataKategori/admin_dataSiswa',
            $data
        );
    }

    public function dataKategoriDataSiswaAdd()
    {
        $data['user'] = $this->db->get_where('tb_users', [
            'username' => $this->session->userdata('username')
        ])->row();

        $data['kelasAll'] = $this->admin_model->getKelas();

        $this->form_validation->set_rules('nis', 'NIS', 'required|is_natural');
        $this->form_validation->set_rules('nisn', 'NISN', 'required|is_natural|is_unique[tb_siswa.nisn]');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('kelamin', 'Kelamin', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Kategori";
            $data['page']   = "Tambah Data Siswa";

            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataKategori/admin_dataSiswaAdd',
                $data
            );
        } else {
            $insert = [
                'nis'      => $this->input->post('nis'),
                'nisn'     => $this->input->post('nisn'),
                'std_name' => $this->input->post('nama'),
                'kelamin'  => $this->input->post('kelamin'),
                'class_id' => $this->input->post('kelas'),
            ];

            $this->db->insert('tb_siswa', $insert);

            $this->toastr->success("Data siswa berhasil ditambahkan.");

            redirect('Admin/dataKategoriDataSiswa?kelas=' . $this->input->post('kelas'));
        }
    }

    public function dataKategoriDataSiswaDetail($id = null)
    {
        if (!$id) redirect('Admin/dataKategoriDataSiswa');

        $id = $this->encrypt->decode($id);

        $data['user'] = $this->db->get_where('tb_users', [
            'username' => $this->session->userdata('username')
        ])->row();

        $data['siswa'] = $this->admin_model->getOneSiswa($id);

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Kategori";
        $data['page']   = "Detail Data Siswa";

        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataKategori/admin_dataSiswaDetail',
            $data
        );
    }

    public function dataKategoriDataSiswaEdit($id = null)
    {
        if (!$id) redirect('Admin/dataKategoriDataSiswa');

        $id = $this->encrypt->decode($id);

        $data['user'] = $this->db->get_where('tb_users', [
            'username' => $this->session->userdata('username')
        ])->row();

        $data['kelasAll'] = $this->admin_model->getKelas();
        $data['siswa']    = $this->admin_model->getOneSiswa($id);

        $this->form_validation->set_rules('nis', 'NIS', 'required|is_natural');
        $this->form_validation->set_rules('nisn', 'NISN', 'required|is_natural');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('kelamin', 'Kelamin', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Kategori";
            $data['page']   = "Edit Data Siswa";

            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataKategori/admin_dataSiswaEdit',
                $data
            );
        } else {
            $update = [
                'nis'      => $this->input->post('nis'),
                'nisn'     => $this->input->post('nisn'),
                'std_name' => $this->input->post('nama'),
                'kelamin'  => $this->input->post('kelamin'),
                'class_id' => $this->input->post('kelas'),
            ];

            $this->db->where('id', $id);
            $this->db->update('tb_siswa', $update);

            $this->toastr->success("Data siswa berhasil diperbarui.");

            redirect('Admin/dataKategoriDataSiswa?kelas=' . $this->input->post('kelas'));
        }
    }

     public function printDataSiswa()
    {
        $id_kelas = $this->input->get('kelas');

        if (empty($id_kelas)) {
            redirect('Admin/dataKategoriDataSiswa');
        }

        // DATA KELAS
        $kelas = $this->db
            ->where('id', $id_kelas)
            ->get('tb_kelas')
            ->row();

        if (!$kelas) {
            redirect('Admin/dataKategoriDataSiswa');
        }

        // DATA SISWA + PELANGGARAN
      $this->db->select('
            s.nis,
            s.nisn,
            s.std_name,
            s.kelamin,
            tp.violation_name AS nama_pelanggaran,
            tp.kategori AS tingkat_kategori
        ');
        $this->db->from('tb_siswa s');
        $this->db->join(
            'tb_pelanggaran p',
            'p.student_id = s.id AND p.class_id = '.$this->db->escape($id_kelas),
            'left'
        );
        $this->db->join(
            'tb_tipe_pelanggaran tp',
            'tp.id = p.type_id',
            'left'
        );
        $this->db->where('s.class_id', $id_kelas);
        $this->db->order_by('s.std_name', 'ASC');

        $siswa = $this->db->get()->result();




        $data = [
            'kelas' => $kelas,
            'siswa' => $siswa
        ];

        $this->load->view(
            'admin/modul_dataKategori/admin_dataSiswaPrint',
            $data
        );
    }

    /* =========================
       DATA MASTER GURU
       ========================= */

    public function dataMasterGuru()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['guruAll'] = $this->admin_model->getGuru();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Master";
        $data['page']   = "Data Semua Guru";
        $this->template->load('admin/layout/admin_template', 'admin/modul_dataMaster/admin_guru', $data);
    }

  public function dataMasterGuruAdd()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['guruAll'] = $this->admin_model->getGuru();

        // ==============================
        // VALIDASI
        // ==============================

        // NIK sekarang TIDAK WAJIB, tapi kalau diisi harus angka dan unik
        $nik_rules = 'trim';
        if ($this->input->post('nik') !== '') {
            $nik_rules .= '|is_natural|is_unique[tb_guru.nik]';
        }

        $this->form_validation->set_rules('nik', 'NIK', $nik_rules, [
            'is_natural' => 'NIK Hanya Berisi Angka',
            'is_unique'  => 'NIK yang Anda masukkan sudah terpakai!',
        ]);

        // Nama guru tetap wajib
        $this->form_validation->set_rules('nama', 'Nama Guru', 'required');

        // Mata pelajaran tidak wajib
        $this->form_validation->set_rules('mapel', 'Mata Pelajaran', 'trim');

        if ($this->form_validation->run() == false) {

            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Guru";
            $data['page']   = "Add Data Guru";

            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataMaster/admin_guruAdd',
                $data
            );

        } else {

            $insert = [
                // kalau kosong, simpan string kosong
                'nik'          => $this->input->post('nik')   !== '' ? $this->input->post('nik')   : '',
                'teacher_name' => $this->input->post('nama'),
                'subject'      => $this->input->post('mapel') !== '' ? $this->input->post('mapel') : '',
            ];

            $this->db->insert('tb_guru', $insert);
            $this->toastr->success('Data Guru ' . $this->input->post('nama') . ' Telah Ditambahkan!');
            redirect('admin/dataMasterGuru');
        }
    }


    public function dataMasterGuruDetail($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataMasterGuru');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataMasterGuru');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['oneGuru'] = $this->admin_model->getOneGuru($this->encrypt->decode($id));

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Guru";
        $data['page']   = "Detail Data Guru";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataMaster/admin_guruDetail',
            $data
        );
    }

  public function dataMasterGuruEdit($id = null)
    {
        // Cek URL
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda inginkan tidak mempunyai ID');
            redirect('admin/dataMasterGuru');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya bisa menggunakan Enkripsi');
            redirect('admin/dataMasterGuru');
        }

        // Ambil user login
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        // Decode ID guru
        $decodedId = $this->encrypt->decode($id);
        $data['oneGuru'] = $this->admin_model->getOneGuru($decodedId);

        // ==============================
        // VALIDASI
        // ==============================

        // NIK TIDAK WAJIB, tapi kalau diisi harus angka
        $nik_rules = 'trim';
        if ($this->input->post('nik') !== '') {
            $nik_rules .= '|is_natural';
        }

        $this->form_validation->set_rules('nik', 'NIK', $nik_rules, [
            'is_natural' => 'NIK hanya berisi angka'
        ]);

        // Nama guru tetap wajib
        $this->form_validation->set_rules('nama', 'Nama Guru', 'required');

        // Mata pelajaran TIDAK WAJIB
        $this->form_validation->set_rules('mapel', 'Mata Pelajaran', 'trim');

        if ($this->form_validation->run() == false) {

            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Guru";
            $data['page']   = "Edit Data Guru";

            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataMaster/admin_guruEdit',
                $data
            );

        } else {

            // Kalau kosong, simpan string kosong
            $update = [
                'nik'          => $this->input->post('nik')   !== '' ? $this->input->post('nik')   : '',
                'teacher_name' => $this->input->post('nama'),
                'subject'      => $this->input->post('mapel') !== '' ? $this->input->post('mapel') : '',
            ];

            $this->db->where('id', $this->input->post('z'));
            $this->db->update('tb_guru', $update);

            $this->toastr->success('Data Guru ' . $this->input->post('nama') . ' telah di-update!');
            redirect('admin/dataMasterGuru');
        }
    }

    public function dataMasterGuruDelete()
    {
        $id = $this->input->post("id");
        $this->db->delete('tb_guru', ['id' => $id]);
        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

    /* =========================
       DATA MASTER KELAS
       ========================= */

    public function dataMasterKelas()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['kelasAll'] = $this->admin_model->getKelas();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Master";
        $data['page']   = "Data Semua Kelas";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataMaster/admin_kelas',
            $data
        );
    }

    public function dataMasterKelasAdd()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['kelasAll'] = $this->admin_model->getKelas();
        $data['guruAll']  = $this->admin_model->getGuru();

        $this->form_validation->set_rules('kelas', 'Kelas', 'trim|required');
        $this->form_validation->set_rules('nama', 'Nama Kelas', 'trim|required|is_unique[tb_kelas.class_name]', [
            'is_unique' => 'Nama Kelas Yang Anda Masukkan Sudah Ada!',
        ]);
        $this->form_validation->set_rules('jumlah', 'Jumlah Murid', 'required|trim|is_natural', [
            'is_natural' => 'Jumlah hanya berisi angka',
        ]);
        $this->form_validation->set_rules('wali', 'Wali Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Kelas";
            $data['page']   = "Add Data Kelas";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataMaster/admin_kelasAdd',
                $data
            );
        } else {
            $insert = [
                'sub_class'      => $this->input->post('kelas'),
                'class_name'     => $this->input->post('nama'),
                'total_students' => $this->input->post('jumlah'),
                'wali_name'      => $this->input->post('wali')
            ];

            $this->db->insert('tb_kelas', $insert);
            $this->toastr->success('Data Kelas ' . $this->input->post('nama') . ' Telah Ditambahkan!');
            redirect('admin/dataMasterKelas');
        }
    }

    public function dataMasterKelasDetail($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataMasterKelas');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataMasterKelas');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['oneKelas'] = $this->admin_model->getOneKelas($this->encrypt->decode($id));

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Kelas";
        $data['page']   = "Detail Data Kelas";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataMaster/admin_kelasDetail',
            $data
        );
    }

    public function dataMasterKelasEdit($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataMasterKelas');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataMasterKelas');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['guruAll']  = $this->admin_model->getGuru();
        $data['oneKelas'] = $this->admin_model->getOneKelas($this->encrypt->decode($id));

        $this->form_validation->set_rules('kelas', 'Kelas', 'trim|required');
        $this->form_validation->set_rules('nama', 'Nama Kelas', 'trim|required');
        $this->form_validation->set_rules('jumlah', 'Jumlah Murid', 'required|trim|is_natural', [
            'is_natural' => 'Jumlah hanya berisi angka',
        ]);
        $this->form_validation->set_rules('wali', 'Wali Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Kelas";
            $data['page']   = "Edit Data Kelas";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataMaster/admin_kelasEdit',
                $data
            );
        } else {
            $update = [
                'sub_class'      => $this->input->post('kelas'),
                'class_name'     => $this->input->post('nama'),
                'total_students' => $this->input->post('jumlah'),
                'wali_name'      => $this->input->post('wali')
            ];

            $this->db->where('id', $this->input->post('z'));
            $this->db->update('tb_kelas', $update);
            $this->toastr->success('Data Kelas  ' . $this->input->post('nama') . ' Telah Di Update!');
            redirect('admin/dataMasterKelas');
        }
    }

    public function dataMasterKelasDelete()
    {
        $id = $this->input->post("id");
        $this->db->delete('tb_kelas', ['id' => $id]);
        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

    /* =========================
       DATA MASTER SISWA (GLOBAL)
       ========================= */

    public function dataMasterSiswa()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Master";
        $data['page']   = "Data Semua Siswa";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataMaster/admin_siswa',
            $data
        );
    }

    public function dataMasterSiswaAdd()
    {
        $data['user'] = $this->db->get_where('tb_users', [
            'username' => $this->session->userdata('username')
        ])->row();

        $this->form_validation->set_rules('nis', 'NIS', 'trim|required|is_natural', [
            'is_natural' => 'NIS hanya berisi angka'
        ]);

        $this->form_validation->set_rules('nisn', 'NISN', 'trim|required|is_natural|is_unique[tb_siswa.nisn]', [
            'is_natural' => 'NISN hanya berisi angka',
            'is_unique'  => 'NISN yang Anda masukkan sudah terpakai!'
        ]);

        $this->form_validation->set_rules('nama', 'Nama Siswa', 'required');
        $this->form_validation->set_rules('kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('addnamaKelas', 'Kelas Siswa', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Siswa";
            $data['page']   = "Add Data Siswa";

            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataMaster/admin_siswaAdd',
                $data
            );
        } else {
            $dataSiswa = [
                'nis'      => $this->input->post('nis'),
                'nisn'     => $this->input->post('nisn'),
                'std_name' => htmlspecialchars($this->input->post('nama')),
                'class_id' => $this->input->post('addnamaKelas'),
                'kelamin'  => $this->input->post('kelamin')
            ];

            $this->db->insert('tb_siswa', $dataSiswa);

            $this->toastr->success(
                'Data Siswa ' . $this->input->post('nama') . ' berhasil ditambahkan!'
            );
            redirect('admin/dataMasterSiswa');
        }
    }

    public function dataMasterSiswaDetail($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataMasterSiswa');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataMasterSiswa');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $decodedId        = $this->encrypt->decode($id);
        $oneSiswa         = $this->admin_model->getOneSiswa($decodedId);
        $data['oneKelas'] = $this->admin_model->getOneKelas($oneSiswa->class_id);
        $data['oneSiswa'] = $oneSiswa;

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Siswa";
        $data['page']   = "Detail Data Siswa";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_dataMaster/admin_siswaDetail',
            $data
        );
    }

    public function dataMasterSiswaEdit($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/dataMasterSiswa');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/dataMasterSiswa');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $decodedId        = $this->encrypt->decode($id);
        $data['oneSiswa'] = $this->admin_model->getOneSiswa($decodedId);

        $this->form_validation->set_rules('nisn', 'NISN', 'trim|required|is_natural', [
            'is_natural' => 'NISN Hanya Berisi Angka',
        ]);
        $this->form_validation->set_rules('nama', 'Nama Siswa', 'required');
        $this->form_validation->set_rules('addnamaKelas', 'Kelas Siswa', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Siswa";
            $data['page']   = "Edit Data Siswa";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_dataMaster/admin_siswaEdit',
                $data
            );
        } else {
            $updateSiswa = [
                'nisn'     => $this->input->post('nisn'),
                'std_name' => htmlspecialchars($this->input->post('nama')),
                'class_id' => $this->input->post('addnamaKelas'),
            ];

            $this->db->where('id', $this->input->post('z'));
            $this->db->update('tb_siswa', $updateSiswa);

            $this->toastr->success('Data Siswa  ' . $this->input->post('nama') . ' Telah Di Update!');
            redirect('admin/dataMasterSiswa');
        }
    }

    public function dataMasterSiswaDelete()
    {
        $id = $this->input->post("id");
        $this->db->delete('tb_siswa', ['id' => $id]);
        // tidak lagi menghapus tb_wali karena sudah tidak digunakan
        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

    /* =========================
       PENGATURAN PENGGUNA
       ========================= */

    public function pengaturanPengguna()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Pengguna";
        $data['page']   = "Data Pengguna";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_pengaturan/admin_pengguna',
            $data
        );
    }

public function pengaturanPenggunaAdd()
{
    $data['user'] = $this->db
        ->get_where('tb_users', ['username' => $this->session->userdata('username')])
        ->row();

    $data['guruAll']  = $this->admin_model->getGuru();
    $data['siswaAll'] = $this->admin_model->getSiswa();

    $level = $this->input->post('level');
    $this->form_validation->set_rules('level', 'Level', 'required');

    /* ================= ADMIN ================= */
    if ($level == 'Admin') {
        $this->form_validation->set_rules('fullnameAdmin', 'Fullname', 'required');
        $this->form_validation->set_rules(
            'usernameAdmin',
            'Username',
            'required|is_unique[tb_users.username]'
        );
        $this->form_validation->set_rules('passwordAdmin', 'Password', 'required');
    }

    /* ================= GURU ================= */
    elseif ($level == 'Guru') {
        $this->form_validation->set_rules('addNIKGuru', 'Guru', 'required');
    }

    /* ================= SISWA ================= */
    elseif ($level == 'Siswa') {
        $this->form_validation->set_rules('addNISSiswa', 'Siswa', 'required');
    }

    if ($this->form_validation->run() == false) {
        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Pengguna";
        $data['page']   = "Data Pengguna Add";

        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_pengaturan/admin_penggunaAdd',
            $data
        );
    } 
    else {

        /* ================= ADMIN ================= */
        if ($level == 'Admin') {
            $insert = [
                'full_name' => $this->input->post('fullnameAdmin'),
                'email'     => $this->input->post('emailAdmin'),
                'username'  => $this->input->post('usernameAdmin'),
                'password'  => password_hash($this->input->post('passwordAdmin'), PASSWORD_DEFAULT),
                'level'     => 'Admin'
            ];
        }

        /* ================= GURU ================= */
        elseif ($level == 'Guru') {
            $guru = $this->db->get_where(
                'tb_guru',
                ['id' => $this->input->post('addNIKGuru')]
            )->row();

            $insert = [
                'full_name' => $guru->teacher_name,
                'email'     => $this->input->post('emailGuru'),
                'username'  => $guru->teacher_name,
                'password'  => password_hash($guru->nik, PASSWORD_DEFAULT),
                'level'     => 'Guru'
            ];
        }

        /* ================= SISWA ================= */
        else {
            $siswa = $this->db->get_where(
                'tb_siswa',
                ['id' => $this->input->post('addNISSiswa')]
            )->row();

            $insert = [
                'full_name' => $siswa->std_name,
                'email'     => $this->input->post('emailSiswa'),
                'username'  => $siswa->std_name,
                'password'  => password_hash($siswa->nis, PASSWORD_DEFAULT),
                'level'     => 'Siswa'
            ];
        }

        $this->db->insert('tb_users', $insert);
        $this->toastr->success('Data User Telah Ditambahkan!');
        redirect('admin/pengaturanPengguna');
    }
}



       public function getSiswaById()
{
    $siswa = $this->db->get_where(
        'tb_siswa',
        ['id' => $this->input->post('id')]
    )->row();

    echo json_encode($siswa);
}

public function getGuruById()
{
    $guru = $this->db->get_where(
        'tb_guru',
        ['id' => $this->input->post('id')]
    )->row();

    echo json_encode($guru);
}


    public function pengaturanPenggunaDetail($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/pengaturanPengguna');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/pengaturanPengguna');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['oneUsers'] = $this->admin_model->getOneUsers($this->encrypt->decode($id));

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Data Pengguna";
        $data['page']   = "Data Pengguna Detail";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/modul_pengaturan/admin_penggunaDetail',
            $data
        );
    }

    public function pengaturanPenggunaEdit($id = null)
    {
        if (count($this->uri->segment_array()) > 3) {
            redirect('admin');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('admin/pengaturanPengguna');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('admin/pengaturanPengguna');
        }

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['oneUsers'] = $this->admin_model->getOneUsers($this->encrypt->decode($id));

        $this->form_validation->set_rules('fullname', 'FullName', 'required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('username', 'Userame', 'required');
        $this->form_validation->set_rules('level', 'Level', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Pengguna";
            $data['page']   = "Data Pengguna Edit";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_pengaturan/admin_penggunaEdit',
                $data
            );
        } else {
            $update = [
                'full_name' => $this->db->escape_str($this->input->post('fullname', true)),
                'email'     => $this->db->escape_str($this->input->post('email', true)),
                'username'  => $this->db->escape_str($this->input->post('username', true)),
                'password'  => $this->db->escape_str(password_hash($this->input->post('password', true), PASSWORD_DEFAULT)),
                'level'     => $this->db->escape_str($this->input->post('level', true))
            ];

            $this->db->where('id', $this->input->post('z'));
            $this->db->update('tb_users', $update);
            $this->toastr->success('Data Users  ' . $this->input->post('fullname') . ' Telah Di Update!');
            redirect('admin/pengaturanPengguna');
        }
    }



    public function pengaturanPenggunaDelete()
    {
        $id = $this->input->post("id");
        $this->db->delete('tb_users', ['id' => $id]);
        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

    

    /* =========================
       LAPORAN
       ========================= */

    public function laporanAll()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['siswaAll'] = $this->admin_model->getSiswa();
        $data['kelasAll'] = $this->admin_model->getKelas();

        if ($this->input->post('pencarian') == 'siswa') {
            $this->form_validation->set_rules('siswa', 'Nama Siswa', 'required');
        } elseif ($this->input->post('pencarian') == 'kelas') {
            $this->form_validation->set_rules('kelas', 'Nama Kelas', 'required');
        }

        $this->form_validation->set_rules('pencarian', 'Tipe Pencarian', 'required');
        $this->form_validation->set_rules('awal', 'Awal Periode', 'required');
        $this->form_validation->set_rules('akhir', 'Akhir Periode', 'required');

        if ($this->form_validation->run() == false) {
            $data['tipe']   = NULL;
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Laporan";
            $data['page']   = "Laporan";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_laporan/admin_laporan',
                $data
            );
        } else {
            $pencarian = $this->input->post('pencarian');
            $siswa     = $this->input->post('siswa');
            $kelas     = $this->input->post('kelas');
            $awal      = $this->input->post('awal');
            $akhir     = $this->input->post('akhir');

            if ($pencarian == 'siswa') {

                $query = "SELECT *,
                    tb_pelanggaran.id AS id_pelanggaran,
                    tb_siswa.id AS id_siswa,
                    tb_guru.id AS id_guru,
                    tb_tipe_pelanggaran.id AS id_tipe_pelanggaran
                    FROM tb_pelanggaran 
                    JOIN tb_siswa ON tb_pelanggaran.student_id = tb_siswa.id
                    JOIN tb_kelas ON tb_pelanggaran.class_id = tb_kelas.id 
                    JOIN tb_guru ON tb_pelanggaran.teacher_id = tb_guru.id
                    JOIN tb_tipe_pelanggaran ON tb_pelanggaran.type_id = tb_tipe_pelanggaran.id
                    WHERE (tb_pelanggaran.reported_on BETWEEN '$awal' AND '$akhir') AND tb_siswa.id = $siswa";

                $queryTotal = "SELECT COUNT(type_id) AS total_pelanggaran 
                               FROM tb_pelanggaran WHERE student_id = $siswa";

            } elseif ($pencarian == 'kelas') {

                $query = "SELECT *,
                    tb_pelanggaran.id AS id_pelanggaran,
                    tb_siswa.id AS id_siswa,
                    tb_guru.id AS id_guru,
                    tb_tipe_pelanggaran.id AS id_tipe_pelanggaran
                    FROM tb_pelanggaran
                    JOIN tb_siswa ON tb_pelanggaran.student_id = tb_siswa.id 
                    JOIN tb_kelas ON tb_pelanggaran.class_id = tb_kelas.id 
                    JOIN tb_guru ON tb_pelanggaran.teacher_id = tb_guru.id
                    JOIN tb_tipe_pelanggaran ON tb_pelanggaran.type_id = tb_tipe_pelanggaran.id
                    WHERE (tb_pelanggaran.reported_on BETWEEN '$awal' AND '$akhir') 
                      AND tb_kelas.id = '$kelas'";

                $queryTotal = "SELECT COUNT(type_id) AS total_pelanggaran 
                               FROM tb_pelanggaran WHERE class_id = $kelas";
            }

            $data['hasilOne']   = $this->db->query($query)->row();
            $data['hasilAll']   = $this->db->query($query)->result();
            $data['hasilTotal'] = $this->db->query($queryTotal)->row();

            $data['tipe']   = $pencarian;
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Laporan";
            $data['page']   = "Laporan Data Surat";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_laporan/admin_laporan',
                $data
            );
        }
    }

    public function laporanPdf()
    {
        $this->load->library('mypdf');

        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['siswaAll'] = $this->admin_model->getSiswa();
        $data['kelasAll'] = $this->admin_model->getKelas();
        $data['oneWeb']   = $this->admin_model->getOneWebsite($this->session->userdata('school_name'));

        if ($this->input->post('pencarianPdf') == 'siswa') {
            $this->form_validation->set_rules('siswaPdf', 'Nama Siswa', 'required');
        } elseif ($this->input->post('pencarianPdf') == 'kelas') {
            $this->form_validation->set_rules('kelasPdf', 'Nama Kelas', 'required');
        }

        $this->form_validation->set_rules('pencarianPdf', 'Tipe Pencarian', 'required');
        $this->form_validation->set_rules('awalPdf', 'Awal Periode', 'required');
        $this->form_validation->set_rules('akhirPdf', 'Akhir Periode', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Laporan";
            $data['page']   = "Laporan";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/modul_laporan/admin_laporan',
                $data
            );
        } else {
            $pencarian = $this->input->post('pencarianPdf');
            $siswa     = $this->input->post('siswaPdf');
            $kelas     = $this->input->post('kelasPdf');
            $awal      = $this->input->post('awalPdf');
            $akhir     = $this->input->post('akhirPdf');

            if ($pencarian == 'siswa') {

                $query = "SELECT *,
                    tb_pelanggaran.id AS id_pelanggaran,
                    tb_siswa.id AS id_siswa,
                    tb_guru.id AS id_guru,
                    tb_tipe_pelanggaran.id AS id_tipe_pelanggaran
                    FROM tb_pelanggaran 
                    JOIN tb_siswa ON tb_pelanggaran.student_id = tb_siswa.id
                    JOIN tb_kelas ON tb_pelanggaran.class_id = tb_kelas.id 
                    JOIN tb_guru ON tb_pelanggaran.teacher_id = tb_guru.id
                    JOIN tb_tipe_pelanggaran ON tb_pelanggaran.type_id = tb_tipe_pelanggaran.id
                    WHERE (tb_pelanggaran.reported_on BETWEEN '$awal' AND '$akhir') 
                      AND tb_siswa.id = $siswa";

                $queryTotal = "SELECT COUNT(type_id) AS total_pelanggaran 
                               FROM tb_pelanggaran WHERE student_id = $siswa";

            } elseif ($pencarian == 'kelas') {

                $query = "SELECT *,
                    tb_pelanggaran.id AS id_pelanggaran,
                    tb_siswa.id AS id_siswa,
                    tb_guru.id AS id_guru,
                    tb_tipe_pelanggaran.id AS id_tipe_pelanggaran
                    FROM tb_pelanggaran
                    JOIN tb_siswa ON tb_pelanggaran.student_id = tb_siswa.id 
                    JOIN tb_kelas ON tb_pelanggaran.class_id = tb_kelas.id 
                    JOIN tb_guru ON tb_pelanggaran.teacher_id = tb_guru.id
                    JOIN tb_tipe_pelanggaran ON tb_pelanggaran.type_id = tb_tipe_pelanggaran.id
                    WHERE (tb_pelanggaran.reported_on BETWEEN '$awal' AND '$akhir') 
                      AND tb_kelas.id = '$kelas'";

                $queryTotal = "SELECT COUNT(type_id) AS total_pelanggaran 
                               FROM tb_pelanggaran WHERE class_id = $kelas";
            }

            $data['hasilOne']   = $this->db->query($query)->row();
            $data['hasilAll']   = $this->db->query($query)->result();
            $data['hasilTotal'] = $this->db->query($queryTotal)->row();

            $data['tipe']   = $pencarian;
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Data Laporan";
            $data['page']   = "Laporan Pelanggaran Siswa ";
            $this->load->view('admin/modul_laporan/admin_laporanPdf', $data);
        }
    }

    /* =========================
       PROFILE & PASSWORD
       ========================= */

    public function Profile()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Profile";
        $data['page']   = "Profile";
        $this->template->load(
            'admin/layout/admin_template',
            'admin/admin_profile',
            $data
        );
    }

    public function editProfile()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $this->form_validation->set_rules('fullname', 'Fullname', 'required');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Profile";
            $data['page']   = "Profile";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/admin_profile',
                $data
            );
        } else {
            $filename = $this->session->userdata('username');

            $config['allowed_types'] = 'png';
            $config['max_size']      = '5120';
            $config['upload_path']   = './assets/sips/img/admin/';
            $config['overwrite']     = "TRUE";
            $config['file_name']     = $filename;

            $this->load->library('upload', $config);
            $this->upload->overwrite = true;
            if (!$this->upload->do_upload('photo')) {

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger" role="alert">' . $this->upload->display_errors() . '</div>'
                );
                redirect('Admin/profile');
            } else {
                $update = [
                    'full_name' => $this->input->post('fullname'),
                    'email'     => $this->input->post('email'),
                ];

                $this->db->where('id', $this->input->post('z'));
                $this->db->update('tb_users', $update);
                $this->toastr->success('Profile Telah Di Update!');
                redirect('Admin/profile');
            }
        }
    }

    public function changePassword()
    {
        $data['user'] = $this->db
            ->get_where('tb_users', ['username' => $this->session->userdata('username')])
            ->row();

        $this->form_validation->set_rules('bb', 'New Password', 'required|trim|min_length[4]|matches[cc]');
        $this->form_validation->set_rules('cc', 'Confirm New Password', 'required|trim|min_length[4]|matches[bb]');

        if ($this->form_validation->run() == false) {
            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Profile";
            $data['page']   = "Profile";
            $this->template->load(
                'admin/layout/admin_template',
                'admin/admin_profile',
                $data
            );
        } else {
            $new_password  = $this->input->post('bb');
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

            $this->db->set('password', $password_hash);
            $this->db->where('id', $this->input->post('dd'));
            $this->db->update('tb_users');

            $this->toastr->success('password Berahasil Di Ubah!');
            redirect('Admin/profile');
        }
    }
}