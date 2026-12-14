<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Akun_model extends CI_Model
{
    private $_table = "akun";

    public function view_akun()
    {
        $query = $this->db->query("SELECT * FROM akun WHERE status = '1' ORDER BY id_akun ASC");
        return $query->result();
    }

    public function jumlah_akun()
    {
        $query = $this->db->query("SELECT COUNT(id_akun) AS JumlahAkun FROM akun WHERE status = '1'");
        return $query->result();
    }
    
    public function autoId(){
        $cd = $this->db->query("SELECT MAX(RIGHT(id_akun,3)) AS kd_max FROM akun");
        $kd = "";
        if($cd->num_rows() > 0){
            foreach($cd->result() as $k){
                $tmp = ((int)$k->kd_max) + 1;
                $kd = sprintf("%03s", $tmp);
            }
        } else {
            $kd = "001";
        }
        return "USR".$kd;
    }

    // FIXED: Mengembalikan md5() agar cocok dengan data terenkripsi di database akun
    public function getByUsernamePassword($username, $password)
    {
        $array = array(
            'username' => $username, 
            'password' => md5($password), 
            'status'   => 1
        );
        
        $query = $this->db->get_where('akun', $array);
        return $query->row();
    }

    public function save()
    {
        $post = $this->input->post();
        $this->id_akun = $post["id"];
        $this->role = $post["role"];
        $this->nama_user = $post["nama"];
        $this->jenis_kelamin = $post["jenis_kelamin"];
        $this->tgl_lahir = $post["tglLahir"];
        $this->pekerjaan = $post["pekerjaan"];
        $this->email = $post["email"];
        $this->username = $post["username"];
        $password = $post["pass"];
        $this->password = md5($password); 
        $this->foto_profile = $post["foto_profile"];
        $this->status = "1";
        return $this->db->insert($this->_table, $this);
    }

    public function view_mdetail($where, $table){
        return $this->db->get_where($table, $where);
    }

    public function view_update($where, $table){
        return $this->db->get_where($table, $where);
    }

    public function update($data)
    {
        $this->db->where('id_akun', $data['id_akun']);
        $this->db->update('akun', $data);
    }

    public function delete($data)
    {
        $this->db->where('id_akun', $data['id_akun']);
        $this->db->update('akun', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('pesan_success', 'Anda Berhasil Logout');
        redirect('login');
    }

    public function updateFoto($data)
    {
        $this->db->where('id_akun', $data['id_akun']);
        $this->db->update('akun', $data);
    }
}