<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_Karyawan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function index() {
    $data['karyawan'] = $this->master_karyawan->get_all_karyawan();
    $data['divisi'] = $this->pengambilan->getDivisi(); 

    // Jalur pemanggilan view yang sudah dipindahkan langsung ke folder Admin
    $this->load->view('Admin/master_karyawan_view', $data);
}

    public function get_all_karyawan() {
    // Menambahkan "AS nama_divisi" agar bisa dipanggil dengan nama pendek di View
    $this->db->select('master_karyawan.*, divisi_categories.divisi_categories_nama AS nama_divisi');
    $this->db->from('master_karyawan');
    $this->db->join('divisi_categories', 'master_karyawan.divisi_id = divisi_categories.divisi_categories_id', 'left');
    $this->db->order_by('master_karyawan.karyawan_id', 'DESC');
    return $this->db->get()->result();
}

    // Cek NIK saat login/ajukan form ATK
    public function check_nik_valid($nik) {
        $this->db->select('master_karyawan.*, divisi_categories.divisi_categories_nama');
        $this->db->from('master_karyawan');
        $this->db->join('divisi_categories', 'master_karyawan.divisi_id = divisi_categories.divisi_categories_id', 'left');
        $this->db->where('master_karyawan.nik', $nik);
        $this->db->where('master_karyawan.status', 'Aktif');
        return $this->db->get()->row();
    }

    // Fungsi Tambah Karyawan Baru (Untuk Sisi Admin/GA)
    public function insert_karyawan($data) {
        return $this->db->insert('master_karyawan', $data);
    }

    // Fungsi Update Karyawan
    public function update_karyawan($id, $data) {
        $this->db->where('karyawan_id', $id);
        return $this->db->update('master_karyawan', $data);
    }
}