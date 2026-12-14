<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Atk_Pengambilan_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Master_Karyawan_model', 'master_karyawan');
        $this->load->model('Atk_Pengambilan_model', 'pengambilan');
        $this->load->model('ATK_Product_model');
        $this->load->model('Divisi_Categories_model');
        $this->load->model('Atk_Categories_model');
        $this->load->model('Brand_Categories_model');
        $this->load->model('UOM_Categories_model');
        $this->load->model('Inventory_Location_model');
        $this->load->model('ATK_model');
        $this->load->model('Divisi_model');
        $this->load->database();

        $this->load->helper(array('form', 'url'));
        $this->load->library(array('session', 'cart', 'form_validation'));
    }

    // 🌟 [HALAMAN ADMIN & GA]
    public function index() {
        $filter_produk = $this->input->get('filter_produk');
        $filter_divisi = $this->input->get('filter_divisi');
        $filter_lokasi = $this->input->get('filter_lokasi');

        $data = [
            "pengambilan"   => $this->pengambilan->get_filtered_pengambilan($filter_produk, $filter_divisi, $filter_lokasi),
            "product"       => $this->ATK_Product_model->getAll(),
            "divisi"        => $this->Divisi_Categories_model->getAll(),
            "kategori"      => $this->Atk_Categories_model->getAll(),
            
            "divisi_list"   => $this->pengambilan->getDivisi(),
            "kategori_list" => $this->pengambilan->getKategori(),
            "produk"        => $this->pengambilan->get_all_produk(),
            
            "lokasi"        => $this->Inventory_Location_model->getAll(),
            "filter_produk" => $filter_produk,
            "filter_divisi" => $filter_divisi,
            "filter_lokasi" => $filter_lokasi,
        ];

        $this->load->view('Admin/head');
        $this->load->view('admin/atk_pengambilan/view', $data);  
        $this->load->view('Admin/Atk_Pengambilan/add', $data);  
        $this->load->view('Admin/footer');
    }

    public function input(){
        $this->load->view('Admin/head');
        $this->load->view('Admin/Atk_Pengambilan/add'); 
        $this->load->view('Admin/footer');
    }

    public function button() {
        $karyawan = $this->session->userdata('current_karyawan_atk');

        $nama_peminjam = $this->input->post('nama_peminjam', true);
        $nik_peminjam  = $this->input->post('nik_peminjam', true);
        $divisi_id     = $this->input->post('atk_pengambilan_divisi', true);
        $lokasi_id     = $this->input->post('atk_pengambilan_lokasi', true);
        $notes         = $this->input->post('notes', true);

        if ($nama_peminjam && $nik_peminjam) {
            $karyawan_session = [
                'nik_peminjam'   => $nik_peminjam,
                'nama_peminjam'  => $nama_peminjam,
                'divisi_id'      => $divisi_id,
                'lokasi_id'      => $lokasi_id,
                'notes'          => $notes
            ];
            $this->session->set_userdata('current_karyawan_atk', $karyawan_session);
            $karyawan = $karyawan_session; 
        }

        if (!$karyawan) {
            $data['divisi'] = $this->pengambilan->getDivisi();
            $data['lokasi'] = $this->Inventory_Location_model->getAll(); 
            
            $this->load->view('Admin/Atk_Pengambilan/button', $data); 
        } else {
            $data['karyawan'] = $karyawan;
            $data['kategori'] = $this->pengambilan->getKategori();
            $data['lokasi']   = $this->Inventory_Location_model->getAll(); 
            
            // ✅ PERBAIKAN: Tambahkan JOIN lokasi agar nama lokasi riwayat pengajuan terbawa ke View User
            $this->db->select('atk_pengambilan.*, atk_product.atk_product_nama, inventory_location.inventory_location_nama');
            $this->db->from('atk_pengambilan');
            $this->db->join('atk_product', 'atk_pengambilan.atk_pengambilan_product = atk_product.atk_product_id', 'left');
            $this->db->join('inventory_location', 'atk_pengambilan.atk_pengambilan_lokasi = inventory_location.inventory_location_id', 'left');
            $this->db->where('atk_pengambilan.atk_pengambilan_peminjam', $karyawan['nama_peminjam']);
            $this->db->order_by('atk_pengambilan.id', 'DESC');
            $data['riwayat_pengajuan'] = $this->db->get()->result();

            $this->load->view('Admin/Atk_Pengambilan/sukses_user_view', $data);
        }
    }

    public function selesai_pengajuan($id)
{
    // Cek apakah data pengajuan ada
    $pengajuan = $this->db->get_where('atk_pengambilan', ['id' => $id])->row();

    if ($pengajuan) {
        // Update status menjadi 0 (Selesai)
        $this->db->where('id', $id);
        $this->db->update('atk_pengambilan', ['atk_pengambilan_status' => 0]);

        $this->session->set_flashdata('success', 'Status pengajuan berhasil diubah menjadi Selesai!');
    } else {
        $this->session->set_flashdata('pesan_error', 'Data pengajuan tidak ditemukan.');
    }

    // Arahkan kembali ke halaman index (tabel admin)
    redirect('Admin/ATK/Atk_Pengambilan_Controller/index');
}

    public function tambah()
    {
        date_default_timezone_set('Asia/Jakarta'); 

        $produk_id = $this->input->post('atk_pengambilan_product');
        $jumlah    = (int)$this->input->post('atk_pengambilan_jumlah');
        $notes     = $this->input->post('notes');
        
        $stok_sekarang = $this->pengambilan->getStock($produk_id);
        if ($stok_sekarang <= 0) {
            $this->session->set_flashdata('pesan_error', 'Gagal menambahkan! Stok barang ini sudah habis (0).');
            redirect('Admin/ATK/Atk_Pengambilan_Controller');
            return;
        } elseif ($jumlah > $stok_sekarang) {
            $this->session->set_flashdata('pesan_error', 'Gagal menambahkan! Jumlah yang diminta melebihi stok tersedia (Sisa: ' . $stok_sekarang . ').');
            redirect('Admin/ATK/Atk_Pengambilan_Controller');
            return;
        }

        $data = [
            'atk_pengambilan_peminjam' => $this->input->post('atk_pengambilan_peminjam'),
            'atk_pengambilan_divisi'   => $this->input->post('atk_pengambilan_divisi'),
            'atk_pengambilan_lokasi'   => $this->input->post('atk_pengambilan_lokasi'), 
            'atk_pengambilan_product'  => $produk_id,
            'atk_pengambilan_jumlah'   => $jumlah,
            'atk_pengambilan_status'   => 1,
            'notes'                    => $notes, 
            'tanggal_pengambilan'      => date('Y-m-d H:i:s'),
            'created_at'               => date('Y-m-d H:i:s')
        ];

        $this->db->insert('atk_pengambilan', $data);

        $this->db->set('atk_product_stok', 'atk_product_stok - ' . $jumlah, FALSE);
        $this->db->where('atk_product_id', $produk_id);
        $this->db->update('atk_product');

        $this->session->set_flashdata('pesan_success', 'Barang berhasil ditambahkan ke pengambilan dan stok diperbarui.');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function tambah_user() {
        date_default_timezone_set('Asia/Jakarta');
        $karyawan = $this->session->userdata('current_karyawan_atk');
        
        if (!$karyawan) {
            redirect('Admin/ATK/Atk_Pengambilan_Controller/button');
            return;
        }

        $produk_ids = $this->input->post('produk_id');
        $jumlahs    = $this->input->post('atk_pengambilan_jumlah');

        $ada_barang_kosong = false;

        if (!empty($produk_ids)) {
            foreach ($produk_ids as $index => $product_id) {
                if (!empty($product_id)) {
                    $jumlah_minta = (int)$jumlahs[$index];

                    $stok_sekarang = $this->pengambilan->getStock($product_id);
                    if ($stok_sekarang <= 0 || $jumlah_minta > $stok_sekarang) {
                        $ada_barang_kosong = true;
                        continue; 
                    }

                    $data = array(
                        'nik_peminjam'             => $karyawan['nik_peminjam'], 
                        'atk_pengambilan_peminjam' => $karyawan['nama_peminjam'],
                        'atk_pengambilan_divisi'   => $karyawan['divisi_id'], 
                        'atk_pengambilan_lokasi'   => $karyawan['lokasi_id'], 
                        'atk_pengambilan_product'  => $product_id,
                        'atk_pengambilan_jumlah'   => $jumlah_minta,
                        'tanggal_pengambilan'      => date('Y-m-d H:i:s'), // Disamakan format jamnya
                        'notes'                    => $karyawan['notes'],
                        'atk_pengambilan_status'   => 2,
                        'created_at'               => date('Y-m-d H:i:s')
                    );
                    
                    $this->db->insert('atk_pengambilan', $data);
                }
            }

            if ($ada_barang_kosong) {
                $this->session->set_flashdata('error', 'Beberapa barang gagal ditambahkan karena stok kosong atau tidak mencukupi!');
            } else {
                $this->session->set_flashdata('success', 'Barang ATK berhasil ditambahkan ke list!');
            }
        }

        redirect('Admin/ATK/Atk_Pengambilan_Controller/button'); 
    }

    public function sukses_user(){
        $karyawan = $this->session->userdata('karyawan_aktif');
        
        if (!$karyawan) {
            redirect('Admin/ATK/Atk_Pengambilan_Controller/button');
            return;
        }

        // ✅ PERBAIKAN: Tambahkan JOIN lokasi
        $this->db->select('atk_pengambilan.*, atk_product.atk_product_nama, inventory_location.inventory_location_nama');
        $this->db->from('atk_pengambilan');
        $this->db->join('atk_product', 'atk_product.atk_product_id = atk_pengambilan.atk_pengambilan_product', 'left');
        $this->db->join('inventory_location', 'inventory_location.inventory_location_id = atk_pengambilan.atk_pengambilan_lokasi', 'left');
        $this->db->where('atk_pengambilan_peminjam', $karyawan['nama_peminjam']);
        $this->db->order_by('tanggal_pengambilan', 'DESC');
        $data['riwayat_pengajuan'] = $this->db->get()->result();

        $data['karyawan'] = $karyawan;
        $data['kategori'] = $this->Atk_Categories_model->getAll();
        $data['lokasi']   = $this->Inventory_Location_model->getAll();

        $this->load->view('Admin/head_user');
        $this->load->view('Admin/Atk_Pengambilan/sukses_user_view', $data); 
        $this->load->view('Admin/footer_user');
    }

    public function getProductsByCategory()
    {
        $category_id = $this->input->post('category_id');
        $location_id = $this->input->post('location_id'); 

        $this->db->from('atk_product');
        $this->db->where('atk_product_categories', $category_id);

        if (!empty($location_id)) {
            $this->db->where('atk_product_location', $location_id); 
        }

        $products = $this->db->get()->result();
        echo json_encode($products);
    }

    public function sukses(){
        $this->session->set_flashdata('pesan_success', 'Data Pengambilan ATK berhasil dibuat');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function gagal(){
        $this->session->set_flashdata('pesan_error', 'Data Pengambilan tidak berhasil dibuat');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function view_ubah($id) {
        $pengambilan = $this->pengambilan->getById($id);
        if (!$pengambilan) {
            show_404();
            return;
        }

        $product_id = $pengambilan->atk_pengambilan_product;
        $product = $this->ATK_Product_model->getById($product_id);

        $data['pengambilan'] = $pengambilan;
        $data['product']     = $product;
        $data["lokasi"]      = $this->Inventory_Location_model->getAll();
        $data["produk"]      = $this->ATK_Product_model->getAll(); 
        $data["divisi"]      = $this->Divisi_Categories_model->getAll();
        $data["kategori"]    = $this->Atk_Categories_model->getAll();
        $data["brand"]       = $this->Brand_Categories_model->getAll();
        $data["uom"]         = $this->UOM_Categories_model->getAll();

        $this->load->view('Admin/head');
        $this->load->view('Admin/Atk_Pengambilan/update', $data); 
        $this->load->view('Admin/footer');
    }

    public function update(){
        date_default_timezone_set("Asia/Jakarta");
        
        $id = $this->input->post('id');
        $atk_pengambilan_peminjam = $this->input->post('atk_pengambilan_peminjam');
        $atk_pengambilan_divisi   = $this->input->post('atk_pengambilan_divisi');
        $atk_pengambilan_lokasi   = $this->input->post('atk_pengambilan_lokasi'); 
        $atk_pengambilan_product  = $this->input->post('atk_pengambilan_product');
        $jumlah = $this->input->post('atk_pengambilan_jumlah');  
        $status = $this->input->post('atk_pengambilan_status'); 
        $notes  = $this->input->post('notes'); 

        $data = array(
            'atk_pengambilan_peminjam' => $atk_pengambilan_peminjam,
            'atk_pengambilan_divisi'   => $atk_pengambilan_divisi,
            'atk_pengambilan_lokasi'   => $atk_pengambilan_lokasi, 
            'atk_pengambilan_product'  => $atk_pengambilan_product,
            'atk_pengambilan_jumlah'   => $jumlah,
            'atk_pengambilan_status'   => $status,
            'notes'                    => $notes, 
        );

        $where = array('id' => $id);
        $this->pengambilan->update($where, $data, 'atk_pengambilan');
        $this->session->set_flashdata('pesan_success', 'Data Pengambilan ATK berhasil diubah');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function hapus($id){
        $where = array('id' => $id);
        $this->pengambilan->delete($where, 'atk_pengambilan');
        
        $this->session->set_flashdata('pesan_success', 'Data Pengambilan ATK berhasil dihapus');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function add_user_by_id($id) {
        $data['barang'] = $this->ATK_model->get_barang_by_id($id);
        $this->load->view('Admin/Atk_Pengambilan/add_user', $data);
        return $this->db->get_where('atk_barang', ['id_barang' => $id])->row();
    }

    public function get_produk_by_kategori() {
        $id_kategori = $this->input->post('id_kategori');
        $produk = $this->ATK_model->getProdukByKategori($id_kategori);
        echo json_encode($produk);
    }

    public function add_user() {
        $data['product']  = $this->ATK_model->getAllProduk();
        $data['kategori'] = $this->ATK_model->get_all_kategori();
        $data['divisi']   = $this->ATK_model->get_all_divisi();
        $this->load->view('Admin/Atk_Pengambilan/add_user', $data);
    }

    public function form_pengambilan()
    {
        $data['produk'] = $this->ATK_model->getAllProduk();
        $this->load->view('Admin/Atk_Pengambilan/add_user', $data);
    }

    public function detail($id)
    {
        $data['pengambilan'] = $this->pengambilan->getById($id);
        $this->load->view('Admin/Atk_Pengambilan/detail', $data);
    }

    public function view_data_pengambilan()
    {
        $data['pengambilan'] = $this->pengambilan->get_pengambilan_with_product();
        $this->load->view('Admin/Atk_Pengambilan/view_pengambilan', $data);
    }

    public function add(){
        $data['produk']   = $this->ATK_Product_model->getAll();
        $data['divisi']   = $this->Divisi_Categories_model->getAll();
        $data['kategori'] = $this->Atk_Categories_model->getAll();

        $this->load->view('Admin/head');
        $this->load->view('Admin/Atk_Pengambilan/add', $data); 
        $this->load->view('Admin/footer');
    }

    public function insert() {
        $data = [
            'atk_pengambilan_peminjam' => $this->input->post('peminjam'),
            'atk_pengambilan_divisi'   => $this->input->post('divisi'),
            'atk_pengambilan_product'  => $this->input->post('product'),
            'atk_pengambilan_jumlah'   => $this->input->post('jumlah'),
            'atk_pengambilan_status'   => 1,
            'tanggal_pengambilan'      => date('Y-m-d H:i:s')
        ];

        $this->pengambilan->insert($data);
        $this->session->set_flashdata('pesan_success', 'Data berhasil ditambahkan!');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }
    
    public function approve_pengajuan($id)
    {
        $pengajuan = $this->db->get_where('atk_pengambilan', ['id' => $id])->row();
        
        if ($pengajuan && $pengajuan->atk_pengambilan_status == 2) {
            $product_id   = $pengajuan->atk_pengambilan_product;
            $jumlah_minta = (int)$pengajuan->atk_pengambilan_jumlah;

            $stok_sekarang = $this->pengambilan->getStock($product_id);
            if ($jumlah_minta > $stok_sekarang) {
                $this->session->set_flashdata('pesan_error', 'Gagal menyetujui. Stok gudang saat ini tidak mencukupi!');
                redirect('Admin/ATK/Atk_Pengambilan_Controller');
                return;
            }

            $this->ATK_Product_model->reduceStock($product_id, $jumlah_minta);

            $this->db->where('id', $id);
            $this->db->update('atk_pengambilan', ['atk_pengambilan_status' => 1]);

            $this->session->set_flashdata('pesan_success', 'Pengajuan berhasil disetujui, stok produk otomatis terpotong.');
        } else {
            $this->session->set_flashdata('pesan_error', 'Data pengajuan tidak ditemukan atau sudah diproses.');
        }
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function get_karyawan_by_nik() {
        $nik = $this->input->post('nik_peminjam', true);
        $karyawan = $this->master_karyawan->check_nik_valid($nik);

        if ($karyawan) {
            $response = [
                'found'         => true,
                'nama_karyawan' => $karyawan->nama_karyawan, 
                'divisi_id'     => $karyawan->divisi_id      
            ];
        } else {
            $response = [
                'found'         => false
            ];
        }
        echo json_encode($response);
    }

    public function check_nik_history() {
        $nik = $this->input->post('nik_peminjam', true);
        $karyawan = $this->master_karyawan->check_nik_valid($nik);

        if ($karyawan) {
            echo json_encode([
                'found'         => true,
                'nama_peminjam' => $karyawan->nama_karyawan,
                'divisi_id'     => $karyawan->divisi_id 
            ]);
        } else {
            echo json_encode([
                'found'         => false
            ]);
        }
    }

    public function reject_pengajuan($id)
    {
        $alasan = $this->input->post('keterangan_status');
        
        $this->db->where('id', $id);
        $this->db->update('atk_pengambilan', [
            'atk_pengambilan_status' => 0,
            'notes' => $this->input->post('notes') . ' (DITOLAK: ' . $alasan . ')'
        ]);

        $this->session->set_flashdata('pesan_success', 'Pengajuan berhasil ditolak.');
        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    public function cetak_pdf() {
        $filter_produk = $this->input->get('filter_produk');
        $filter_divisi = $this->input->get('filter_divisi');
        $filter_lokasi = $this->input->get('filter_lokasi');

        $data['all_divisi'] = $this->Divisi_Categories_model->getAll();
        $data['all_lokasi'] = $this->Inventory_Location_model->getAll();

        $this->db->select('atk_pengambilan.*, atk_product.atk_product_nama, divisi_categories.divisi_categories_nama, inventory_location.inventory_location_nama');
        $this->db->from('atk_pengambilan');
        $this->db->join('atk_product', 'atk_pengambilan.atk_pengambilan_product = atk_product.atk_product_id', 'left');
        $this->db->join('divisi_categories', 'atk_pengambilan.atk_pengambilan_divisi = divisi_categories.divisi_categories_id', 'left');
        $this->db->join('inventory_location', 'atk_pengambilan.atk_pengambilan_lokasi = inventory_location.inventory_location_id', 'left');

        if (!empty($filter_produk)) {
            $this->db->where('atk_pengambilan.atk_pengambilan_product', $filter_produk);
        }
        if (!empty($filter_divisi)) {
            $this->db->where('atk_pengambilan.atk_pengambilan_divisi', $filter_divisi);
        }
        if (!empty($filter_lokasi)) {
            $this->db->where('atk_pengambilan.atk_pengambilan_lokasi', $filter_lokasi);
        }

        $this->db->order_by('atk_pengambilan.id', 'DESC');
        $data['pengambilan'] = $this->db->get()->result();
        $data['title'] = 'Laporan Pengambilan ATK';

        $html = $this->load->view('admin/atk_pengambilan/pdf_view', $data, TRUE);

        if (file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
        }

        try {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("Laporan_Pengambilan_ATK_".date('YmdHis').".pdf", array("Attachment" => 1));
        } catch (\Error $e) {
            show_error('Gagal memproses PDF: ' . $e->getMessage());
        }
    }
   
    public function filter() {
        $filter_produk = $this->input->post('filter_produk');
        $filter_divisi = $this->input->post('filter_divisi');
        $filter_lokasi = $this->input->post('filter_lokasi');

        redirect('Admin/ATK/Atk_Pengambilan_Controller?filter_produk='.$filter_produk.'&filter_divisi='.$filter_divisi.'&filter_lokasi='.$filter_lokasi);
    }

    public function diagram_perbulan() {
        $this->db->select("DATE_FORMAT(tanggal_pengambilan, '%M') as bulan, SUM(atk_pengambilan_jumlah) as total");
        $this->db->from('atk_pengambilan');
        $this->db->where('atk_pengambilan_status', 1); 
        $this->db->group_by("MONTH(tanggal_pengambilan)");
        $data = $this->db->get()->result();

        echo json_encode($data);
    }

    public function dashboard() {
        $data['total_pending']  = $this->db->get_where('atk_pengambilan', ['atk_pengambilan_status' => 2])->num_rows();
        $data['total_approved'] = $this->db->get_where('atk_pengambilan', ['atk_pengambilan_status' => 1])->num_rows();
        $data['total_rejected'] = $this->db->get_where('atk_pengambilan', ['atk_pengambilan_status' => 0])->num_rows();
        
        $this->load->view('Admin/head');
        $this->load->view('admin/atk_pengambilan/dashboard', $data);
        $this->load->view('Admin/footer');
    }

    public function cetak_print() {
        $filter_produk = $this->input->get('filter_produk');
        $filter_divisi = $this->input->get('filter_divisi');
        $filter_lokasi = $this->input->get('filter_lokasi');

        $data['all_divisi'] = $this->Divisi_Categories_model->getAll();
        $data['all_lokasi'] = $this->Inventory_Location_model->getAll();

        // ✅ PERBAIKAN: Tambahkan JOIN divisi dan lokasi untuk fungsi cetak
        $this->db->select('atk_pengambilan.*, atk_product.atk_product_nama, divisi_categories.divisi_categories_nama, inventory_location.inventory_location_nama');
        $this->db->from('atk_pengambilan');
        $this->db->join('atk_product', 'atk_pengambilan.atk_pengambilan_product = atk_product.atk_product_id', 'left');
        $this->db->join('divisi_categories', 'atk_pengambilan.atk_pengambilan_divisi = divisi_categories.divisi_categories_id', 'left');
        $this->db->join('inventory_location', 'atk_pengambilan.atk_pengambilan_lokasi = inventory_location.inventory_location_id', 'left');

        if (!empty($filter_produk)) {
            $this->db->where('atk_pengambilan.atk_pengambilan_product', $filter_produk);
        }
        if (!empty($filter_divisi)) {
            $this->db->where('atk_pengambilan.atk_pengambilan_divisi', $filter_divisi);
        }
        if (!empty($filter_lokasi)) {
            $this->db->where('atk_pengambilan.atk_pengambilan_lokasi', $filter_lokasi);
        }

        $this->db->order_by('atk_pengambilan.id', 'DESC');
        $data['pengambilan'] = $this->db->get()->result();
        $data['title'] = 'Print Laporan Pengambilan ATK';

        $this->load->view('admin/atk_pengambilan/print_view', $data);
    }
    public function konfirmasi_diambil($id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('atk_pengambilan', [
            'atk_pengambilan_status' => 3
        ]);

        if ($update) {
            $this->session->set_flashdata('pesan_success', 'Status berhasil diperbarui! Barang telah diambil.');
        } else {
            $this->session->set_flashdata('pesan_error', 'Gagal memperbarui status pengambilan.');
        }

        redirect('Admin/ATK/Atk_Pengambilan_Controller');
    }

    
}