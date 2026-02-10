<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Guru_model extends CI_Model {

    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    public function website(){
        $query = "SELECT * FROM tb_website";
        return $this->db->query($query)->row()->school_name;
    }

    /**
     * TOP MURID BERDASARKAN JUMLAH PELANGGARAN
     * (sudah tidak pakai poin, hanya hitung jumlah pelanggaran)
     */
	public function getTopPelanggaranDashboard()
	{
		return $this->db->select('t.violation_name, COUNT(p.id) AS total_pelanggaran')
			->from('tb_pelanggaran p')
			->join('tb_tipe_pelanggaran t', 't.id = p.type_id', 'left')
			->group_by(['t.id', 't.violation_name'])
			->order_by('total_pelanggaran', 'DESC')
			->limit(5)
			->get()
			->result();
	}


	public function getTopSiswaDashboard()
	{
		$this->db->select("
			s.id AS id_siswa,
			s.std_name,
			k.sub_class,
			k.class_name,
			COUNT(p.id) AS total_pelanggaran
		");
		$this->db->from("tb_siswa s");
		$this->db->join("tb_pelanggaran p", "p.student_id = s.id", "left");
		$this->db->join("tb_kelas k", "k.id = s.class_id", "left");
		$this->db->group_by("s.id, s.std_name, k.sub_class, k.class_name");
		$this->db->having("COUNT(p.id) >", 0);  // ⬅️ HANYA SISWA YG PUNYA PELANGGARAN
		$this->db->order_by("total_pelanggaran", "DESC");
		$this->db->limit(5);

		return $this->db->get()->result();
	}





    public function getKategoriPelanggaran(){
        $query = "SELECT * FROM tb_tipe_pelanggaran";
        return $this->db->query($query)->result();
    }

    public function getOneKategoriPelanggaran($id){
        $query = "SELECT * FROM tb_tipe_pelanggaran WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }

    public function getGuru(){
        $query = "SELECT * FROM tb_guru";
        return $this->db->query($query)->result();
    }

    public function getOneGuru($id){
        $query = "SELECT * FROM tb_guru WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }

    public function getSiswa(){
        $query = "SELECT * FROM tb_siswa";
        return $this->db->query($query)->result();
    }

    /**
     * Detail siswa untuk halaman guru (edit / lihat)
     * HANYA join ke tb_kelas (wali sudah dihapus)
     */
    public function getOneSiswa($id){

        $this->db->select('
            tb_siswa.*,
            tb_siswa.id AS id_siswa,
            tb_kelas.id AS id_kelas
        ');
        $this->db->from('tb_siswa');
        $this->db->join('tb_kelas','tb_siswa.class_id = tb_kelas.id','left');
        $this->db->where('tb_siswa.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Karena fitur wali sudah dihapus dan tabel tb_wali tidak ada,
     * method ini dikosongkan agar tidak memicu error database.
     * Kalau sudah tidak dipakai di controller, boleh dihapus.
     */
    public function getOneWali($id){
        return null;
    }

    public function getKelas(){
        $query = "SELECT * FROM tb_kelas ";
        return $this->db->query($query)->result();
    }

    public function getOneKelas($id){
        $query = "SELECT * FROM tb_kelas WHERE id = $id";
        return $this->db->query($query)->row();
    }

    /**
     * Detail satu pelanggaran (untuk view / edit)
     * Sudah tidak join ke tb_wali dan tidak pakai wali_id.
     */
    public function getOnePelanggaran($id){

        $this->db->select('*');
        $this->db->select('tb_pelanggaran.id AS id_pelanggaran');
        $this->db->select('tb_siswa.id AS id_siswa');
        $this->db->select('tb_kelas.id AS id_kelas');
        $this->db->select('tb_guru.id AS id_guru');
        $this->db->select('tb_tipe_pelanggaran.id AS id_tipe_pelanggaran');
        $this->db->from('tb_pelanggaran');
        $this->db->join('tb_siswa', 'tb_pelanggaran.student_id = tb_siswa.id');
        $this->db->join('tb_kelas', 'tb_pelanggaran.class_id = tb_kelas.id');
        $this->db->join('tb_guru', 'tb_pelanggaran.teacher_id = tb_guru.id');
        $this->db->join('tb_tipe_pelanggaran', 'tb_pelanggaran.type_id = tb_tipe_pelanggaran.id');
        $this->db->where('tb_pelanggaran.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function getOneWebsite($id){
        $query = "SELECT * FROM tb_website WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }

    /**
     * Semua pelanggaran milik siswa tertentu (berdasarkan id siswa)
     * Sudah tidak join ke tb_wali.
     */
    public function getPelanggaranByID($id){

        $this->db->select('*');
        $this->db->select('tb_pelanggaran.id AS id_pelanggaran');
        $this->db->select('tb_siswa.id AS id_siswa');
        $this->db->select('tb_kelas.id AS id_kelas');
        $this->db->select('tb_guru.id AS id_guru');
        $this->db->select('tb_tipe_pelanggaran.id AS id_tipe_pelanggaran');
        $this->db->from('tb_pelanggaran');
        $this->db->join('tb_siswa','tb_pelanggaran.student_id = tb_siswa.id');
        $this->db->join('tb_kelas','tb_pelanggaran.class_id = tb_kelas.id');
        $this->db->join('tb_guru','tb_pelanggaran.teacher_id = tb_guru.id');
        $this->db->join('tb_tipe_pelanggaran','tb_pelanggaran.type_id = tb_tipe_pelanggaran.id');
        $this->db->where('tb_siswa.id', $id);
        $query = $this->db->get();
        return $query->result();
    }

    public function getOnePelanggaranByID($id){

        $this->db->select('*');
        $this->db->select('tb_pelanggaran.id AS id_pelanggaran');
        $this->db->select('tb_siswa.id AS id_siswa');
        $this->db->select('tb_kelas.id AS id_kelas');
        $this->db->select('tb_guru.id AS id_guru');
        $this->db->select('tb_tipe_pelanggaran.id AS id_tipe_pelanggaran');
        $this->db->from('tb_pelanggaran');
        $this->db->join('tb_siswa','tb_pelanggaran.student_id = tb_siswa.id');
        $this->db->join('tb_kelas','tb_pelanggaran.class_id = tb_kelas.id');
        $this->db->join('tb_guru','tb_pelanggaran.teacher_id = tb_guru.id');
        $this->db->join('tb_tipe_pelanggaran','tb_pelanggaran.type_id = tb_tipe_pelanggaran.id');
        $this->db->where('tb_siswa.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Rekap jumlah pelanggaran per siswa.
     * total_point dibuat sama dengan total_pelanggaran
     * supaya kalau masih ada view yang memanggil total_point tidak error.
     */
    public function getCountPelanggaran($id){

        $query = "
            SELECT 
                COUNT(type_id) AS total_pelanggaran,
                COUNT(type_id) AS total_point
            FROM tb_pelanggaran 
            WHERE student_id = $id
        ";
        return $this->db->query($query)->row();
    }

}
