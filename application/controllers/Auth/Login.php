<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller { 

    public function __construct() 
    {
        parent::__construct();
        $this->load->model("Akun_model");
        $this->load->library('session');
        $this->load->helper('url'); // Memastikan helper URL aktif

        $current_method = $this->router->fetch_method();
        $excluded = ['index', 'ceklogin', 'logout'];

        if (!in_array($current_method, $excluded)) {
            if (!$this->session->userdata('logged_in')) {
                $this->session->set_flashdata('pesan_error', 'Sesi Anda telah habis, silakan login kembali.');
                redirect(site_url('login')); // DIUBAH: pakai site_url agar ada index.php
            }
            $this->check_timeout();
        }
    }

    private function check_timeout() {
        $inactive = 3600; 
        if ($this->session->userdata('last_activity')) {
            $session_life = time() - $this->session->userdata('last_activity');
            if ($session_life > $inactive) {
                $array_items = array('user_id', 'user_username', 'user_nama', 'user_role', 'logged_in', 'last_activity');
                $this->session->unset_userdata($array_items);
                $this->session->sess_destroy();
                
                $this->session->set_flashdata('pesan_error', 'Sesi habis karena tidak aktif, silakan login kembali.');
                redirect(site_url('login')); // DIUBAH: pakai site_url
            }
        }
        $this->session->set_userdata('last_activity', time());
    }

    public function index()
    {
        if ($this->session->userdata('logged_in') == TRUE) {
            $role_login = strtolower($this->session->userdata('user_role'));
            
            // PERBAIKAN: Jika Admin atau GA, arahkan langsung ke Admin_Dashboard_Controller
            if ($role_login == "admin" || $role_login == "ga") {
                redirect(site_url('Admin/Admin_Dashboard_Controller')); 
            } else {
                redirect(site_url('user/dashboard')); 
            }
        }
        $this->load->view('login');
    }

    public function ceklogin()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required|trim', [
            'required' => 'Kolom Account / Username tidak boleh kosong!'
        ]);
        $this->form_validation->set_rules('pass', 'Password', 'required', [
            'required' => 'Kolom Password tidak boleh kosong!'
        ]);

        if ($this->form_validation->run() == TRUE) {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('pass'); 
            
            $data = $this->Akun_model->getByUsernamePassword($username, $password);

            if ($data != null) {
                $newdata = array(
                    'user_id'       => $data->id_akun,
                    'user_username' => $data->username,
                    'user_nama'     => $data->nama_user,
                    'user_role'     => $data->role, 
                    'logged_in'     => TRUE,
                    'last_activity' => time()
                );
                $this->session->set_userdata($newdata);
                
                $role_login = strtolower($data->role);
                
                // PERBAIKAN: Jika Admin atau GA, lempar ke Controller Dashboard Utama yang ada grafiknya
                if ($role_login == "admin" || $role_login == "ga") {
                    redirect(site_url('Admin/Admin_Dashboard_Controller')); 
                } else {
                    redirect(site_url('user/dashboard')); 
                }
            } else {
                $this->session->set_flashdata('pesan_error', 'Username atau Password Salah / Akun tidak aktif!');
                redirect(site_url('login')); 
            }
        } else {
            $this->load->view('login');
        }
    }

    public function logout()
    {
        $array_items = array('user_id', 'user_username', 'user_nama', 'user_role', 'logged_in', 'last_activity');
        $this->session->unset_userdata($array_items);
        $this->session->sess_destroy();
        redirect(site_url('login')); 
    }
}