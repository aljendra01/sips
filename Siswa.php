<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    private $siswa;

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('level') !== 'Siswa') {
            redirect('Home');
        }

        $this->load->model('Siswa_model');

        // LOGIN SISWA = USERNAME (NAMA)
        $nama = trim($this->session->userdata('username'));

        $this->siswa = $this->Siswa_model->getOneSiswaByNama($nama);

        if (!$this->siswa) {
            show_error('Data siswa tidak ditemukan (Nama tidak valid)');
        }
    }


    public function index()
    {
        $data['oneSiswa'] = $this->siswa;
        $data['title']   = $this->Siswa_model->website();
        $data['parent']  = 'Profile Siswa';
        $data['page']    = 'Profile Siswa';

        $this->template->load(
            'siswa/layout/siswa_template',
            'siswa/siswa_profile',
            $data
        );
    }

    public function listPelanggaran()
    {
        $id = $this->siswa->id;

        $data['oneSiswa'] = $this->siswa;
        $data['pelanggaran'] = $this->Siswa_model->getPelanggaranBySiswa($id);
        $data['pelanggaranTotal'] = $this->Siswa_model->getCountPelanggaran($id);

        $data['title']  = $this->Siswa_model->website();
        $data['parent'] = 'List Pelanggaran';
        $data['page']   = 'List Pelanggaran';

        $this->template->load(
            'siswa/layout/siswa_template',
            'siswa/siswa_listPelanggaran',
            $data
        );
    }

    /* ==================================================
       DETAIL PELANGGARAN
       🔥 PARAMETER OPSIONAL (FIX ERROR SEKALI UNTUK SEMUA)
    ================================================== */
    public function listPelanggaranDetail($id_pelanggaran = null)
    {
        // JIKA DIAKSES TANPA ID → BALIK KE LIST
        if ($id_pelanggaran === null) {
            redirect('Siswa/listPelanggaran');
        }

        $data['oneSiswa'] = $this->siswa;
        $data['onepel']   = $this->Siswa_model->getPelanggaranById($id_pelanggaran);

        if (!$data['onepel']) {
            show_404();
        }

        $data['title']  = $this->Siswa_model->website();
        $data['parent'] = 'List Pelanggaran';
        $data['page']   = 'List Pelanggaran Detail';

        $this->template->load(
            'siswa/layout/siswa_template',
            'siswa/siswa_listPelanggaranDetail',
            $data
        );
    }
}
