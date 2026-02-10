<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /* =========================
       DATA WEBSITE & COUNTER
       ========================= */

    public function website()
    {
        $query = "SELECT * FROM tb_website";
        return $this->db->query($query)->row()->school_name;
    }

    public function getCountSiswa()
    {
        $query = "SELECT COUNT(std_name) as siswa FROM tb_siswa";
        return $this->db->query($query)->row()->siswa;
    }

    public function getCountTipePelanggaran()
    {
        $query = "SELECT COUNT(violation_name) as nmPelanggaran FROM tb_tipe_pelanggaran";
        return $this->db->query($query)->row()->nmPelanggaran;
    }

    public function getCountUsers()
    {
        $query = "SELECT COUNT(username) as username FROM tb_users";
        return $this->db->query($query)->row()->username;
    }

    public function getCountGuru()
    {
        $query = "SELECT COUNT(nik) as nik FROM tb_guru";
        return $this->db->query($query)->row()->nik;
    }

    /* =========================
       TOP 5 MURID & PELANGGARAN
       ========================= */

	public function TopMurid()
	{
		$this->db->select('
			COUNT(p.id) AS total_pelanggaran,
			s.id        AS id_siswa,
			s.std_name,
			k.class_name
		');
		$this->db->from('tb_pelanggaran p');
		$this->db->join('tb_siswa s', 'p.student_id = s.id', 'inner');
		$this->db->join('tb_kelas k', 's.class_id = k.id', 'left');
		$this->db->group_by('p.student_id');
		$this->db->order_by('total_pelanggaran', 'DESC');
		$this->db->limit(5);

		return $this->db->get()->result();
	}

    public function TopPelanggaran()
    {
        $this->db->select('
            tb_pelanggaran.id,
            COUNT(tb_pelanggaran.id) AS total_pelanggaran,
            tb_pelanggaran.type_id,
            tb_tipe_pelanggaran.violation_name
        ');
        $this->db->from('tb_pelanggaran');
        $this->db->join('tb_tipe_pelanggaran', 'tb_pelanggaran.type_id = tb_tipe_pelanggaran.id');
        $this->db->group_by('tb_pelanggaran.type_id');
        $this->db->order_by('total_pelanggaran', 'DESC');
        $this->db->limit(5);
        return $this->db->get()->result();
    }

    /* =========================
       DATA PELANGGARAN
       ========================= */

    public function getPelanggaranByID($id)
    {
        $this->db->select('*');
        $this->db->select('tb_pelanggaran.id AS id_pelanggaran');
        $this->db->select('tb_siswa.id       AS id_siswa');
        $this->db->select('tb_kelas.id       AS id_kelas');
        $this->db->select('tb_guru.id        AS id_guru');
        $this->db->select('tb_tipe_pelanggaran.id AS id_tipe_pelanggaran');
        $this->db->from('tb_pelanggaran');
        $this->db->join('tb_siswa', 'tb_pelanggaran.student_id = tb_siswa.id');
        $this->db->join('tb_kelas', 'tb_pelanggaran.class_id = tb_kelas.id');
        $this->db->join('tb_guru',  'tb_pelanggaran.teacher_id = tb_guru.id');
        // tb_wali DIHAPUS
        $this->db->join('tb_tipe_pelanggaran', 'tb_pelanggaran.type_id = tb_tipe_pelanggaran.id');
        $this->db->where('tb_siswa.id', $id);

        return $this->db->get()->result();
    }

    // supaya dashboardDetail tidak error (panggil method ini)
    public function getOnePelanggaranByID($id)
    {
        // kalau butuh satu record saja, ambil yang terbaru
        $this->db->from('tb_pelanggaran');
        $this->db->where('student_id', $id);
        $this->db->order_by('reported_on', 'DESC');
        return $this->db->get()->row();
    }

    public function getOnePelanggaran($id)
    {
        $this->db->select('
            tb_pelanggaran.*,
            tb_siswa.*,
            tb_kelas.*,
            tb_guru.*,
            tb_tipe_pelanggaran.*,
            tb_pelanggaran.id      AS id_pelanggaran,
            tb_siswa.id            AS id_siswa,
            tb_kelas.id            AS id_kelas,
            tb_guru.id             AS id_guru,
            tb_tipe_pelanggaran.id AS id_tipe_pelanggaran
        ');
        $this->db->from('tb_pelanggaran');
        $this->db->join('tb_siswa',            'tb_pelanggaran.student_id = tb_siswa.id');
        $this->db->join('tb_kelas',            'tb_pelanggaran.class_id   = tb_kelas.id');
        $this->db->join('tb_guru',             'tb_pelanggaran.teacher_id = tb_guru.id');
        // tb_wali DIHAPUS
        $this->db->join('tb_tipe_pelanggaran', 'tb_pelanggaran.type_id    = tb_tipe_pelanggaran.id');
        $this->db->where('tb_pelanggaran.id', $id);

        return $this->db->get()->row();
    }

    /**
     * Total pelanggaran per siswa (tanpa total_point)
     */
    public function getCountPelanggaran($id)
    {
        $sql = "SELECT COUNT(type_id) AS total_pelanggaran 
                FROM tb_pelanggaran 
                WHERE student_id = ?";
        return $this->db->query($sql, [$id])->row();
    }

    /* =========================
       TIPE / KATEGORI PELANGGARAN
       ========================= */

    public function getKategoriPelanggaran()
    {
        $query = "SELECT * FROM tb_tipe_pelanggaran";
        return $this->db->query($query)->result();
    }

    public function getOneKategoriPelanggaran($id)
    {
        $query = "SELECT * FROM tb_tipe_pelanggaran WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }

    /* =========================
       DATA KELAS & REKAP
       ========================= */

    public function getKelas()
    {
        $query = "SELECT * FROM tb_kelas";
        return $this->db->query($query)->result();
    }

    public function getOneKelas($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('tb_kelas')
            ->row();
    }

    // Semua siswa dalam 1 kelas
    public function getSiswaByKelas($class_id)
    {
        return $this->db
            ->where('class_id', $class_id)
            ->order_by('std_name', 'ASC')
            ->get('tb_siswa')
            ->result();
    }

    /**
     * Rekap pelanggaran per siswa dalam 1 kelas
     */
   public function getRekapPelanggaranByKelas($class_id)
    {
        $sql = "
            SELECT 
                p.student_id,
                t.violation_name,
                t.kategori,
                COUNT(*) AS cnt
            FROM tb_pelanggaran p
            JOIN tb_tipe_pelanggaran t ON p.type_id = t.id
            JOIN tb_siswa s            ON p.student_id = s.id
            WHERE s.class_id = ?
            GROUP BY p.student_id, p.type_id
            ORDER BY t.violation_name
        ";

        $rows = $this->db->query($sql, [$class_id])->result();

        $rekap = [];

        foreach ($rows as $r) {

            if (!isset($rekap[$r->student_id])) {
                $rekap[$r->student_id] = (object)[
                    'student_id'          => $r->student_id,
                    'nama_pelanggaran'    => '',
                    'levels'              => []   // simpan hitungan per level dulu
                ];
            }

            // --------- NAMA PELANGGARAN + JUMLAH (Bolos 2x, dsb) ----------
            $labelNama = ($r->cnt > 1)
                ? $r->violation_name . ' (' . $r->cnt . 'x)'
                : $r->violation_name;

            if ($rekap[$r->student_id]->nama_pelanggaran !== '') {
                $rekap[$r->student_id]->nama_pelanggaran .= ', ';
            }
            $rekap[$r->student_id]->nama_pelanggaran .= $labelNama;

            // --------- LEVEL / TINGKAT PELANGGARAN + JUMLAH ----------
            // kategori di tabel: ringan / sedang / berat
            $level = ucfirst(strtolower($r->kategori)); // jadi "Ringan", "Sedang", "Berat"

            if (!isset($rekap[$r->student_id]->levels[$level])) {
                $rekap[$r->student_id]->levels[$level] = 0;
            }
            $rekap[$r->student_id]->levels[$level] += $r->cnt;
        }

        // Setelah looping, format string "Ringan 2x, Sedang 2x, Berat"
        foreach ($rekap as $sid => $obj) {
            $parts = [];
            foreach ($obj->levels as $lvl => $cnt) {
                if ($cnt > 1) {
                    $parts[] = $lvl . ' ' . $cnt . 'x';
                } else {
                    $parts[] = $lvl; // kalau cuma 1x, cukup tulis nama level
                }
            }
            $obj->tingkat_pelanggaran = implode(', ', $parts);
            unset($obj->levels); // biar tidak ikut ke view
        }

        return array_values($rekap);
    }


    /* =========================
       DATA SISWA & GURU & USERS
       ========================= */

    public function getSiswa()
    {
        // dipakai di pengaturanPenggunaAdd, laporanAll, laporanPdf
        return $this->db
            ->order_by('std_name', 'ASC')
            ->get('tb_siswa')
            ->result();
    }

    public function getOneSiswa($id)
    {
        $this->db->select('*');
        $this->db->select('tb_siswa.id AS id_siswa');
        $this->db->select('tb_kelas.id AS id_kelas');
        $this->db->from('tb_siswa');
        $this->db->join('tb_kelas', 'tb_siswa.class_id = tb_kelas.id', 'left');
        $this->db->where('tb_siswa.id', $id);

        return $this->db->get()->row();
    }

    public function getGuru()
    {
        $query = "SELECT * FROM tb_guru";
        return $this->db->query($query)->result();
    }

    public function getOneGuru($id)
    {
        $query = "SELECT * FROM tb_guru WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }

    public function getUsers()
    {
        $query = "SELECT * FROM tb_users";
        return $this->db->query($query)->result();
    }

    public function getOneUsers($id)
    {
        $query = "SELECT * FROM tb_users WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }

    public function getOneWebsite($id)
    {
        $query = "SELECT * FROM tb_website WHERE id = '$id' ";
        return $this->db->query($query)->row();
    }
}
