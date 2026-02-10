<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa_model extends CI_Model {

    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    /* =========================
       WEBSITE
    ========================= */
    public function website(){
        $row = $this->db->get('tb_website')->row();
        return $row ? ($row->school_name ?? 'SIPS') : 'SIPS';
    }

    /* =========================
       SISWA BY NIS (UTAMA)
    ========================= */
    public function getOneSiswaByNis($nis){
        $this->db->select('
            s.id,
            s.nis,
            s.nisn,
            s.std_name,
            s.kelamin,
            k.id AS class_id,
            k.class_name
        ');
        $this->db->from('tb_siswa s');
        $this->db->join('tb_kelas k','k.id = s.class_id','left');
        $this->db->where('s.nis', $nis);
        return $this->db->get()->row();
    }

    /* =========================
       BACKWARD COMPAT (NISN)
    ========================= */
    public function getOneSiswa($nisn){
        $this->db->select('
            s.id,
            s.nis,
            s.nisn,
            s.std_name,
            s.kelamin,
            k.class_name
        ');
        $this->db->from('tb_siswa s');
        $this->db->join('tb_kelas k','k.id = s.class_id','left');
        $this->db->where('s.nisn', $nisn);
        return $this->db->get()->row();
    }

    /* =========================
       LIST PELANGGARAN (LOGIN SISWA)
    ========================= */
    public function getPelanggaranBySiswa($id_siswa)
    {
        $this->db->select('
            p.id AS id_pelanggaran,
            p.reported_on,
            tp.violation_name,
            tp.kategori,
            g.teacher_name,
            k.class_name
        ');
        $this->db->from('tb_pelanggaran p');
        $this->db->join('tb_tipe_pelanggaran tp','tp.id = p.type_id','left');
        $this->db->join('tb_guru g','g.id = p.teacher_id','left');
        $this->db->join('tb_kelas k','k.id = p.class_id','left');
        $this->db->where('p.student_id', (int)$id_siswa);
        $this->db->order_by('p.reported_on','DESC');
        return $this->db->get()->result();
    }

    /* =========================
       TOTAL PELANGGARAN
    ========================= */
    public function getCountPelanggaran($student_id){
        return $this->db
            ->select('COUNT(*) AS total_pelanggaran')
            ->from('tb_pelanggaran')
            ->where('student_id', (int)$student_id)
            ->get()
            ->row();
    }

    /* =========================
       DETAIL PELANGGARAN (BY ID)
       ⬅️ INI YANG MEMPERBAIKI SALAH DETAIL
    ========================= */
    public function getPelanggaranById($id_pelanggaran)
    {
        $this->db->select('
            p.id AS id_pelanggaran,
            p.reported_on,
            tp.violation_name,
            tp.kategori,
            g.teacher_name,
            k.class_name
        ');
        $this->db->from('tb_pelanggaran p');
        $this->db->join('tb_tipe_pelanggaran tp','tp.id = p.type_id','left');
        $this->db->join('tb_guru g','g.id = p.teacher_id','left');
        $this->db->join('tb_kelas k','k.id = p.class_id','left');
        $this->db->where('p.id', (int)$id_pelanggaran);
        return $this->db->get()->row();
    }

    public function getOneSiswaByNama($nama){
    $this->db->select('
        s.id,
        s.nis,
        s.nisn,
        s.std_name,
        s.kelamin,
        k.id AS class_id,
        k.class_name
    ');
    $this->db->from('tb_siswa s');
    $this->db->join('tb_kelas k','k.id = s.class_id','left');
    $this->db->where('s.std_name', $nama);
    return $this->db->get()->row();
    }

}
