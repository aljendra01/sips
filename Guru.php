<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Guru extends CI_Controller {

    public function __construct(){

        parent::__construct();
        is_login();

        /*-- untuk mengatasi error confirm form resubmission  --*/
        header('Cache-Control: no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');

        $this->load->model('guru_model');
    }

	public function index()
	{
		$data['user'] = $this->db
			->get_where('tb_users', ['username' => $this->session->userdata('username')])
			->row();

		// TOP PELANGGARAN
		$data['pelanggaran'] = $this->guru_model->getTopPelanggaranDashboard();

		// TOP SISWA
		$data['murid'] = $this->guru_model->getTopSiswaDashboard();

		$data['title']  = $this->guru_model->website();
		$data['parent'] = "Dashboard";
		$data['page']   = "Dashboard";

		$this->template->load(
			'guru/layout/guru_template',
			'guru/guru_dashboard',
			$data
		);
	}



    public function dashboardDetail($id){

        if (count($this->uri->segment_array()) > 3) {
            redirect('guru');
        }
        if (!isset($id)) {
            $this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
            redirect('guru');
        }
        if (is_numeric($id)) {
            $this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
            redirect('guru');
        }

        $decodedId = $this->encrypt->decode($id);

        $data['user'] = $this->db
            ->get_where('tb_users',['username' => $this->session->userdata('username')])
            ->row();

        $data['onePelanggaranAll'] = $this->guru_model->getOnePelanggaranByID($decodedId);
        $data['oneSiswa']          = $this->guru_model->getOneSiswa($decodedId);
        $data['pelanggaranTotal']  = $this->guru_model->getCountPelanggaran($decodedId);
        $data['pelanggaran']       = $this->guru_model->getPelanggaranByID($decodedId);

        $data['title']  = $this->guru_model->website();
        $data['parent'] = "Data Kategori";
        $data['page']   = "Detail Pelanggaran";
        $this->template->load(
            'guru/layout/guru_template',
            'guru/guru_dashboardDetail',
            $data
        );
    }

    public function listPelanggaran(){

        $data['user'] = $this->db
            ->get_where('tb_users',['username' => $this->session->userdata('username')])
            ->row();

        $data['tipePelanggaran'] = $this->guru_model->getKategoriPelanggaran();

        $data['title']  = $this->guru_model->website();
        $data['parent'] = "List Pelangaran";
        $data['page']   = "List Pelangaran";
        $this->template->load(
            'guru/layout/guru_template',
            'guru/modul_listPelanggaran/guru_listPelanggaran',
            $data
        );
    }

  public function listPelanggaranAdd()
	{
		$data['user']    = $this->db
			->get_where('tb_users', ['username' => $this->session->userdata('username')])
			->row();
		$data['guruAll'] = $this->guru_model->getGuru();
		$data['pelanggaranAll'] = $this->guru_model->getKategoriPelanggaran();

		// VALIDASI FORM (tanpa catatan)
		$this->form_validation->set_rules('kelas', 'Kelas', 'required');
		$this->form_validation->set_rules('namaKelas', 'Nama Kelas', 'required');
		$this->form_validation->set_rules('namaSiswa', 'Nama Siswa', 'required');
		$this->form_validation->set_rules('pelapor', 'Pelapor', 'required');
		$this->form_validation->set_rules('pelanggaran', 'Kategori Pelanggaran', 'required');
		// TIDAK ADA: $this->form_validation->set_rules('catatan', ...);

		if ($this->form_validation->run() == false) {

			$data['title']  = $this->guru_model->website();
			$data['parent'] = "List Pelanggaran";
			$data['page']   = "List Pelanggaran Add";
			$this->template->load(
				'guru/layout/guru_template',
				'guru/modul_listPelanggaran/guru_listPelanggaranAdd',
				$data
			);

		} else {

			$idSiswa = $this->input->post('namaSiswa');

			$dataInsert = [
				'class_id'    => $this->input->post('namaKelas'),
				'teacher_id'  => $this->input->post('pelapor'),
				'student_id'  => $idSiswa,
				'nisn'        => $this->guru_model->getOneSiswa($idSiswa)->nisn,
				'type_id'     => $this->input->post('pelanggaran'),
				// kolom note tidak diisi (biarkan NULL / default di DB)
				// 'note'     => NULL,
				'reported_on' => date('Y-m-d H:i:s')
			];

			$this->db->insert('tb_pelanggaran', $dataInsert);

			$this->toastr->success(
				'Pelanggaran Siswa ' .
				$this->guru_model->getOneSiswa($idSiswa)->std_name .
				' Telah Ditambahkan!'
			);
			redirect('guru/listPelanggaran');
		}
	}


   public function listPelanggaranPrint($id)
	{
		// batasi segment URL
		if (count($this->uri->segment_array()) > 3) {
			redirect('Guru');
		}

		// ID wajib ada
		if (!isset($id)) {
			$this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
			redirect('Guru/listPelanggaran');
		}

		// ID harus terenkripsi (bukan angka polos)
		if (is_numeric($id)) {
			$this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
			redirect('Guru/listPelanggaran');
		}

		// decode ID pelanggaran
		$decodedId = $this->encrypt->decode($id);
		if (!$decodedId) {
			$this->toastr->error('ID pelanggaran tidak valid');
			redirect('Guru/listPelanggaran');
		}

		// ambil data untuk print
		$data['oneWeb'] = $this->guru_model->getOneWebsite($this->session->userdata('school_name'));
		$data['onepel'] = $this->guru_model->getOnePelanggaran($decodedId);

		// langsung load view print (nggak butuh template dan nggak butuh $user)
		$this->load->view('guru/modul_listPelanggaran/guru_listPelanggaranPrint', $data);
	}


  public function listPelanggaranDetail($id = null)
	{
		// batasi jumlah segment (optional, sama seperti fungsi lain)
		if (count($this->uri->segment_array()) > 3) {
			redirect('Guru/listPelanggaran');
		}

		// ID wajib ada
		if ($id === null) {
			$this->toastr->error('Data yang Anda inginkan tidak mempunyai ID');
			redirect('Guru/listPelanggaran');
		}

		// ID harus terenkripsi (bukan angka polos)
		if (is_numeric($id)) {
			$this->toastr->error('Hanya bisa menggunakan ID terenkripsi');
			redirect('Guru/listPelanggaran');
		}

		// Decode ID
		$decodedId = $this->encrypt->decode($id);
		if (!$decodedId) {
			$this->toastr->error('ID pelanggaran tidak valid');
			redirect('Guru/listPelanggaran');
		}

		// Ambil data pelanggaran
		$data['onepel'] = $this->guru_model->getOnePelanggaran($decodedId);
		if (!$data['onepel']) {
			$this->toastr->error('Data pelanggaran tidak ditemukan');
			redirect('Guru/listPelanggaran');
		}

		// Data umum
		$data['user']   = $this->db->get_where('tb_users', [
			'username' => $this->session->userdata('username')
		])->row();

		$data['title']  = $this->guru_model->website();
		$data['parent'] = 'List Pelanggaran';
		$data['page']   = 'List Pelanggaran Detail';

		// PAKAI TEMPLATE GURU (bukan header/footer manual)
		$this->template->load(
			'guru/layout/guru_template',
			'guru/modul_listPelanggaran/guru_listPelanggaranDetail',
			$data
		);
	}


  public function listPelanggaranEdit($id = null)
	{
		// Validasi URL
		if (count($this->uri->segment_array()) > 3) {
			redirect('Guru');
		}
		if (!isset($id)) {
			$this->toastr->error('Data yang Anda Inginkan Tidak Mempunyai ID');
			redirect('Guru/listPelanggaran');
		}
		if (is_numeric($id)) {
			$this->toastr->error('Hanya Bisa Menggunakan Enkripsi');
			redirect('Guru/listPelanggaran');
		}

		$decodedId = $this->encrypt->decode($id);
		if (!$decodedId) {
			$this->toastr->error('ID pelanggaran tidak valid');
			redirect('Guru/listPelanggaran');
		}

		$data['user']         = $this->db
			->get_where('tb_users', ['username' => $this->session->userdata('username')])
			->row();
		$data['onepel']       = $this->guru_model->getOnePelanggaran($decodedId);
		$data['pelanggaranAll'] = $this->guru_model->getKategoriPelanggaran();
		$data['guruAll']      = $this->guru_model->getGuru();

		// VALIDASI: sama seperti admin (tanpa catatan)
		$this->form_validation->set_rules('kelas',      'Kelas',              'required');
		$this->form_validation->set_rules('namaKelas',  'Nama Kelas',         'required');
		$this->form_validation->set_rules('namaSiswa',  'Nama Siswa',         'required');
		$this->form_validation->set_rules('pelapor',    'Pelapor',            'required');
		$this->form_validation->set_rules('pelanggaran','Kategori Pelanggaran','required');

		if ($this->form_validation->run() == FALSE) {

			$data['title']  = $this->guru_model->website();
			$data['parent'] = "List Pelanggaran";
			$data['page']   = "List Pelanggaran Edit";

			$this->template->load(
				'guru/layout/guru_template',
				'guru/modul_listPelanggaran/guru_listPelanggaranEdit',
				$data
			);

		} else {

			$idSiswa = $this->input->post('namaSiswa');

			$updateData = [
				'class_id'   => $this->input->post('namaKelas'),
				'teacher_id' => $this->input->post('pelapor'),
				'student_id' => $idSiswa,
				// update NISN sesuai siswa terpilih
				'nisn'       => $this->guru_model->getOneSiswa($idSiswa)->nisn,
				'type_id'    => $this->input->post('pelanggaran'),
				'reported_on'=> date('Y-m-d H:i:s')
			];

			$this->db->where('id', $this->input->post('z'));
			$this->db->update('tb_pelanggaran', $updateData);

			$this->toastr->success(
				'List Pelanggaran data siswa ' .
				$this->guru_model->getOneSiswa($idSiswa)->std_name .
				' telah diupdate!'
			);

			redirect('Guru/listPelanggaran');
		}
	}

    public function listPelanggaranDelete(){

        $id = $this->input->post("id");

        // tidak perlu lagi hitung pengurangan point kelas
        $this->db->delete('tb_pelanggaran',['id' => $id]);

        $sukses = "Deleted successfully.";
        echo json_encode($sukses);
    }

		// =====================
	// LIST SISWA (VIEW ONLY)
	// =====================

	public function listSiswa()
	{
		// user login
		$data['user'] = $this->db
			->get_where('tb_users', ['username' => $this->session->userdata('username')])
			->row();

		$data['title']  = $this->guru_model->website();
		$data['parent'] = "List Siswa";
		$data['page']   = "List Siswa";

		// view utama list siswa (hanya lihat)
		$this->template->load(
			'guru/layout/guru_template',
			'guru/modul_listSiswa/guru_listSiswa',
			$data
		);
	}

	/**
	 * Mulai dari sini: semua fitur CRUD siswa untuk GURU
	 * DI-NONAKTIFKAN. Kalau ada yang akses URL lama,
	 * langsung diarahkan balik ke List Siswa.
	 */

	// guru TIDAK boleh tambah siswa
	public function listSiswaAdd()
	{
		$this->toastr->error('Guru tidak memiliki akses untuk menambah data siswa. Silakan hubungi Admin.');
		redirect('Guru/listSiswa');
	}

	// guru TIDAK boleh lihat detail siswa (kalau mau boleh diaktifkan lagi nanti)
	public function listSiswaDetail($id = null)
	{
		$this->toastr->error('Guru tidak memiliki akses untuk melihat detail data siswa. Silakan hubungi Admin.');
		redirect('Guru/listSiswa');
	}

	// guru TIDAK boleh edit data siswa
	public function listSiswaEdit($id = null)
	{
		$this->toastr->error('Guru tidak memiliki akses untuk mengubah data siswa. Silakan hubungi Admin.');
		redirect('Guru/listSiswa');
	}

	// guru TIDAK boleh menghapus data siswa
	public function listSiswaDelete()
	{
		// kalau ada Ajax lama yang masih memanggil, kita balas JSON error
		$response = [
			'status'  => 'error',
			'message' => 'Guru tidak memiliki akses untuk menghapus data siswa. Silakan hubungi Admin.'
		];

		header('Content-Type: application/json');
		echo json_encode($response);
		// tidak perlu redirect karena kemungkinan besar ini dipanggil via Ajax
	}

	public function dataKategoriDataSiswa()
	{
		$kelas_id = $this->input->get('kelas');

		// data user login
		$data['user'] = $this->db
			->get_where('tb_users', ['username' => $this->session->userdata('username')])
			->row();

		// daftar kelas (boleh pakai admin_model atau guru_model, sesuaikan yang ada)
		$data['kelas'] = $this->admin_model->getKelas(); 
		// kalau di guru_model sudah ada getKelas(), boleh ganti ke:
		// $data['kelas'] = $this->guru_model->getKelas();

		// default kosong
		$data['siswaAll']         = [];
		$data['rekapPelanggaran'] = [];

		if ($kelas_id) {
			// ambil siswa per kelas
			$data['siswaAll'] = $this->admin_model->getSiswaByKelas($kelas_id);
			// atau $this->guru_model->getSiswaByKelas($kelas_id); kalau method-nya ada di guru_model

			// ambil rekap pelanggaran per siswa
			$rekap = $this->admin_model->getRekapPelanggaranByKelas($kelas_id);
			$map   = [];
			foreach ($rekap as $r) {
				$map[$r->student_id] = $r;
			}
			$data['rekapPelanggaran'] = $map;
		}

		$data['title']  = $this->guru_model->website();
		$data['parent'] = "Data Kategori";
		$data['page']   = "Data Siswa per Kelas";

		// *** PENTING: path view HARUS sama dengan yang di VS Code ***
		$this->template->load(
			'guru/layout/guru_template',
			'guru/modul_datasiswa/guru_dataSiswa',   // <== ini yang bikin error tadi
			$data
		);
	}

public function profile()
    {
        $data['user'] = $this->db
            ->get_where('tb_users',['username' => $this->session->userdata('username')])
            ->row();

        $data['title']  = $this->admin_model->website();
        $data['parent'] = "Profile";
        $data['page']   = "Profile";

        $this->template->load(
            'guru/layout/guru_template',
            'guru/guru_profile', // pastikan file ini ada di views/guru/guru_profile.php
            $data
        );
    }




    public function editProfile(){

        $data['user'] = $this->db
            ->get_where('tb_users',['username' => $this->session->userdata('username')])
            ->row();

        $this->form_validation->set_rules('fullname','Fullname','required');

        if($this->form_validation->run() == false){

            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Profile";
            $data['page']   = "Profile";
            $this->template->load(
                'guru/layout/guru_template',
                'guru/guru_profile',
                $data
            );

        }else{

            $filename = $this->session->userdata('username');

            $config['allowed_types'] = 'png';
            $config['max_size']      = '5120';
            $config['upload_path']   = './assets/sips/img/guru/';
            $config['overwrite']     = "TRUE";
            $config['file_name']     = $filename;

            $this->load->library('upload', $config);
            $this->upload->overwrite = true;

            if(!$this->upload->do_upload('photo')){

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger" role="alert">' .
                    $this->upload->display_errors() .
                    '</div>'
                );
                redirect('Guru/profile');

            }else{

                $dataUpdate = [
                    'full_name' => $this->input->post('fullname'),
                    'email'     => $this->input->post('email'),
                ];

                $this->db->where('id', $this->input->post('z'));
                $this->db->update('tb_users',$dataUpdate);
                $this->toastr->success('Profile Telah Di Update!');
                redirect('Guru/profile');
            }
        }
    }

    public function changePassword(){

        $data['user'] = $this->db
            ->get_where('tb_users',['username' => $this->session->userdata('username')])
            ->row();

        $this->form_validation->set_rules('bb', 'New Password','required|trim|min_length[4]|matches[cc]');
        $this->form_validation->set_rules('cc', 'Confirm New Password','required|trim|min_length[4]|matches[bb]');

        if($this->form_validation->run() == false){

            $data['title']  = $this->admin_model->website();
            $data['parent'] = "Profile";
            $data['page']   = "Profile";
            $this->template->load(
                'guru/layout/guru_template',
                'guru/guru_profile',
                $data
            );

        }else{

            $new_password = $this->input->post('bb');
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

            $this->db->set('password', $password_hash);
            $this->db->where('id', $this->input->post('dd'));
            $this->db->update('tb_users');

            $this->toastr->success('password Berahasil Di Ubah!');
            redirect('Guru/profile');
        }
    }

}
