<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_Karyawan_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi login
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
        
        // Load model master karyawan
        $this->load->model('Master_Karyawan_model', 'master_karyawan');
        
        // Load model pengambilan bawaan untuk mengambil dropdown kategori divisi
        $this->load->model('Atk_Pengambilan_model', 'pengambilan'); 
        
        $this->load->helper(array('form', 'url'));
        $this->load->library(array('session'));
    }

    public function index() {
    // Pastikan model mengembalikan array atau object
    $data['karyawan'] = $this->master_karyawan->get_all_karyawan();
    
    $this->load->view('Admin/head'); 
    $this->load->view('Admin/master_karyawan/view', $data); 
    $this->load->view('Admin/footer'); 
}

    // 2. HALAMAN TAMBAH: Menampilkan Form Tambah Karyawan
    public function add_page() {
        $data['divisi'] = $this->pengambilan->getDivisi(); 
        
        // 🛠️ PERBAIKAN: Load layout template utama
        $this->load->view('Admin/head'); 
        $this->load->view('Admin/master_karyawan/add', $data); 
        $this->load->view('Admin/footer'); 
    }

    // 3. PROSES TAMBAH: Aksi Simpan Data Karyawan Baru ke Database
    public function tambah() {
        $data = [
            'nik'           => $this->input->post('nik', true),
            'nama_karyawan' => $this->input->post('nama_karyawan', true),
            'divisi_id'     => $this->input->post('divisi_id', true),
            'status'        => $this->input->post('status', true),
        ];

        $insert = $this->master_karyawan->insert_karyawan($data);
        if ($insert) {
            $this->session->set_flashdata('success', 'Data Karyawan Berhasil Ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data. NIK mungkin sudah terdaftar.');
        }
        redirect('Admin/Option/Master_Karyawan_Controller');
    }

    // 4. HALAMAN EDIT: Menampilkan Form Edit Karyawan Berdasarkan ID
    public function edit_page($id) {
        $this->db->where('karyawan_id', $id);
        $data['karyawan'] = $this->db->get('master_karyawan')->row();
        $data['divisi']   = $this->pengambilan->getDivisi();
        
        // 🛠️ PERBAIKAN: Load layout template utama
        $this->load->view('Admin/head'); 
        $this->load->view('Admin/master_karyawan/update', $data); 
        $this->load->view('Admin/footer'); 
    }

    // 5. PROSES UPDATE: Aksi Menyimpan Perubahan Data Karyawan
    public function update() {
        $id = $this->input->post('karyawan_id');
        $data = [
            'nik'           => $this->input->post('nik', true),
            'nama_karyawan' => $this->input->post('nama_karyawan', true),
            'divisi_id'     => $this->input->post('divisi_id', true),
            'status'        => $this->input->post('status', true),
        ];
        
        $update = $this->master_karyawan->update_karyawan($id, $data);
        if ($update) {
            $this->session->set_flashdata('success', 'Data Karyawan Berhasil Diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data.');
        }
        redirect('Admin/Option/Master_Karyawan_Controller');
    }

    // 6. UBAH STATUS: Mengubah Status Karyawan Aktif/Nonaktif dengan Cepat
    public function ubah_status($id, $status) {
        $new_status = ($status == 'Aktif') ? 'Nonaktif' : 'Aktif';
        $this->master_karyawan->update_karyawan($id, ['status' => $new_status]);
        $this->session->set_flashdata('success', 'Status Karyawan Berhasil Diperbarui!');
        redirect('Admin/Option/Master_Karyawan_Controller');
    }
}