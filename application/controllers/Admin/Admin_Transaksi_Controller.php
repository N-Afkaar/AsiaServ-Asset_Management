<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_Transaksi_Controller extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->library('session');

        // 1. Cek Login Utama
        if (!$this->session->userdata('logged_in')) { redirect('Login'); }

        // 2. Kunci Hak Akses: KHUSUS ADMIN
        if (strtolower($this->session->userdata('user_role')) !== 'admin') {
            show_error('Akses Ditolak! Halaman ini khusus untuk Admin Pengelola Transaksi.', 403, 'Akses Terlarang (403)');
        }
    }

    public function index() {
        // Tampilkan halaman khusus Admin untuk melihat & menyetujui permintaan ATK
        $this->load->view('Admin/head');
        $this->load->view('Admin/kelola_transaksi'); // Sesuaikan dengan nama view transaksi kamu
        $this->load->view('Admin/footer');
    }
}