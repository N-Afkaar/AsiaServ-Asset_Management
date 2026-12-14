<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ga_Dashboard_Controller extends CI_Controller {

    public function __construct() 
{
    parent::__construct();
    $this->load->library('session');
    $this->load->helper('url');

    if (!$this->session->userdata('logged_in')) {
        redirect(site_url('login')); 
    }

    // Proteksi: Hanya GA yang boleh masuk ke Dashboard Utama ini
    $role = strtolower($this->session->userdata('user_role'));
    if ($role !== 'ga') {
        show_error('Akses Ditolak! Halaman Utama GA hanya untuk General Affairs.', 403, '403 Forbidden');
    }
}

    public function index()
    {
        // Memanggil template header bawaan Admin
        $this->load->view('Admin/head'); 
        
        // PERBAIKAN: Diubah jadi huruf kecil 'ga' agar sinkron saat kamu buat foldernya nanti
        $this->load->view('ga/dashboard_index'); 
        
        // Memanggil template footer bawaan Admin
        $this->load->view('Admin/footer');
    }
}