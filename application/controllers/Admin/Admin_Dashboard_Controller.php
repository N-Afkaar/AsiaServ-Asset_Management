<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Dompdf\Dompdf;

class Admin_Dashboard_Controller extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->model("akun_model");
        $this->load->model("Atk_Pengambilan_model", "pengambilan");
        $this->load->library('session');

        // Proteksi Login
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('login'));
        }

        // Cek Hak Akses
        $role = strtolower($this->session->userdata('user_role'));
        if ($role !== 'ga' && $role !== 'admin') {
            show_error('Akses Ditolak!', 403, 'Akses Terlarang');
        }

        $this->check_timeout();
    }

    // ---------------- EXPORT EXCEL ----------------
    public function export_excel() {
        $raw_bulan = $this->input->get('bulan');
        $bulan = ($raw_bulan === null || $raw_bulan === '') ? 'all' : $raw_bulan;
        $raw_tahun = $this->input->get('tahun');
        $tahun = ($raw_tahun === null || $raw_tahun === '') ? date('Y') : (int)$raw_tahun;

        $rekap = $this->pengambilan->rekapKaryawan($bulan, $tahun);
        $rekap_divisi = $this->pengambilan->rekapDivisi($bulan, $tahun);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $logoPath = FCPATH . 'assets/img/asiaserv-logo.png';
        if (file_exists($logoPath)) {
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Logo Perusahaan');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        $judul_bulan = ($bulan === 'all') ? 'Semua Bulan' : $this->bulan_nama((int)$bulan);
        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', "Rekap Pengambilan ATK - $judul_bulan Tahun $tahun");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $row = 4;
        $sheet->setCellValue('A'.$row, 'No');
        $sheet->setCellValue('B'.$row, 'Nama Peminjam');
        $sheet->setCellValue('C'.$row, 'Divisi');
        $sheet->setCellValue('D'.$row, 'Total Transaksi');
        $sheet->setCellValue('E'.$row, 'Total Item');

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4CAF50']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A'.$row.':E'.$row)->applyFromArray($headerStyle);

        $row++;
        $no = 1;
        $total_transaksi = 0;
        $total_item = 0;
        if (!empty($rekap)) {
            foreach ($rekap as $r) {
                $sheet->setCellValue('A'.$row, $no++);
                $sheet->setCellValue('B'.$row, isset($r->atk_pengambilan_peminjam) ? $r->atk_pengambilan_peminjam : '-');
                $sheet->setCellValue('C'.$row, isset($r->atk_pengambilan_divisi) ? $r->atk_pengambilan_divisi : '-');
                $sheet->setCellValue('D'.$row, isset($r->total_transaksi) ? $r->total_transaksi : 0);
                $sheet->setCellValue('E'.$row, isset($r->total_item) ? $r->total_item : 0);

                $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('C'.$row.':E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $total_transaksi += isset($r->total_transaksi) ? $r->total_transaksi : 0;
                $total_item += isset($r->total_item) ? $r->total_item : 0;
                $row++;
            }
        }

        $sheet->setCellValue('A'.$row, 'Total Keseluruhan');
        $sheet->mergeCells('A'.$row.':C'.$row);
        $sheet->setCellValue('D'.$row, $total_transaksi);
        $sheet->setCellValue('E'.$row, $total_item);
        $sheet->getStyle('A'.$row.':E'.$row)->getFont()->setBold(true);
        $sheet->getStyle('A'.$row.':E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $row += 3;
        $sheet->setCellValue('A'.$row, 'No');
        $sheet->setCellValue('B'.$row, 'Divisi');
        $sheet->setCellValue('C'.$row, 'Total Karyawan');
        $sheet->setCellValue('D'.$row, 'Total Transaksi');
        $sheet->setCellValue('E'.$row, 'Total Item');
        $sheet->getStyle('A'.$row.':E'.$row)->applyFromArray($headerStyle);

        $row++;
        $no = 1;
        $total_karyawan_div = 0;
        $total_transaksi_div = 0;
        $total_item_div = 0;

        if (!empty($rekap_divisi)) {
            foreach($rekap_divisi as $d) {
                $sheet->setCellValue('A'.$row, $no++);
                $sheet->setCellValue('B'.$row, isset($d->atk_pengambilan_divisi) ? $d->atk_pengambilan_divisi : '-');
                $sheet->setCellValue('C'.$row, isset($d->total_karyawan) ? $d->total_karyawan : 0);
                $sheet->setCellValue('D'.$row, isset($d->total_transaksi) ? $d->total_transaksi : 0);
                $sheet->setCellValue('E'.$row, isset($d->total_item) ? $d->total_item : 0);

                $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('C'.$row.':E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $total_karyawan_div += isset($d->total_karyawan) ? $d->total_karyawan : 0;
                $total_transaksi_div += isset($d->total_transaksi) ? $d->total_transaksi : 0;
                $total_item_div += isset($d->total_item) ? $d->total_item : 0;

                $row++;
            }
        }

        $sheet->setCellValue('A'.$row, 'Total Keseluruhan');
        $sheet->mergeCells('A'.$row.':B'.$row);
        $sheet->setCellValue('C'.$row, $total_karyawan_div);
        $sheet->setCellValue('D'.$row, $total_transaksi_div);
        $sheet->setCellValue('E'.$row, $total_item_div);
        $sheet->getStyle('A'.$row.':E'.$row)->getFont()->setBold(true);
        $sheet->getStyle('A'.$row.':E'.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("A4:E$row")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        foreach (range('A','E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $writer = new Xlsx($spreadsheet);
        $filename = 'Rekap_Pengambilan_'.($bulan === 'all' ? 'SemuaBulan' : $this->bulan_nama((int)$bulan)).'_'.$tahun.'.xlsx';

        if (ob_get_contents()) ob_end_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save("php://output");
        exit;
    }

    // ---------------- EXPORT PDF ----------------
    public function export_pdf() {
        $raw_bulan = $this->input->get('bulan');
        $bulan = ($raw_bulan === null || $raw_bulan === '' || !is_numeric($raw_bulan)) ? 'all' : (int)$raw_bulan;
        $raw_tahun = $this->input->get('tahun');
        $tahun = ($raw_tahun === null || $raw_tahun === '' || !is_numeric($raw_tahun)) ? (int)date('Y') : (int)$raw_tahun;

        $rekap = $this->pengambilan->rekapKaryawan($bulan, $tahun);
        $rekap_divisi = $this->pengambilan->rekapDivisi($bulan, $tahun);
        
        $judul_bulan = ($bulan === 'all') ? 'Semua Periode' : $this->bulan_nama($bulan);
        $judul_periode = "$judul_bulan Tahun $tahun";

        $this->load->library('Pdf');
        $pdf = new Pdf('L','mm','A4');
        $pdf->AddPage();
        
        $margin = 10;
        $lebar_area = 297 - (2 * $margin);

        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,8,"REKAPITULASI PENGAMBILAN ATK",0,1,'C');
        
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(0,6,"Periode: $judul_periode",0,1,'C');

        $pdf->SetY($pdf->GetY() - 15);
        $pdf->SetFont('Arial','I',8);
        $pdf->Cell(0,5,"Dicetak: ".date('d M Y H:i:s'),0,1,'R');
        $pdf->Ln(5);

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(0,8,'A. Rekap Per Karyawan',0,1,'L');

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetFont('Arial','B',9);
        $tinggi_baris = 7;
        
        $w_karyawan = [10, 95, 60, 45, 45];
        
        $pdf->Cell($w_karyawan[0],$tinggi_baris,'No',1,0,'C',true);
        $pdf->Cell($w_karyawan[1],$tinggi_baris,'Nama Karyawan',1,0,'C',true);
        $pdf->Cell($w_karyawan[2],$tinggi_baris,'Divisi',1,0,'C',true);
        $pdf->Cell($w_karyawan[3],$tinggi_baris,'Total Transaksi',1,0,'C',true);
        $pdf->Cell($w_karyawan[4],$tinggi_baris,'Total Item',1,1,'C',true);

        $pdf->SetFont('Arial','',9);
        $no=1; $total_trans_kar=0; $total_item_kar=0;
        if (!empty($rekap)) {
            foreach($rekap as $r){
                $nama = isset($r->atk_pengambilan_peminjam) ? $r->atk_pengambilan_peminjam : '-';
                $divisi = isset($r->atk_pengambilan_divisi) ? $r->atk_pengambilan_divisi : '-';
                $transaksi = isset($r->total_transaksi) ? (int)$r->total_transaksi : 0;
                $item = isset($r->total_item) ? (int)$r->total_item : 0;
                
                $pdf->Cell($w_karyawan[0],$tinggi_baris,$no++,1,0,'C');
                $pdf->Cell($w_karyawan[1],$tinggi_baris,$nama,1,0,'L');
                $pdf->Cell($w_karyawan[2],$tinggi_baris,$divisi,1,0,'L');
                $pdf->Cell($w_karyawan[3],$tinggi_baris,$transaksi,1,0,'R');
                $pdf->Cell($w_karyawan[4],$tinggi_baris,$item,1,1,'R');
                
                $total_trans_kar += $transaksi;
                $total_item_kar += $item;
            }
        } else {
            $pdf->Cell(array_sum($w_karyawan),$tinggi_baris,'Data tidak ditemukan.',1,1,'C');
        }

        $pdf->SetFont('Arial','B',9);
        $pdf->Cell($w_karyawan[0] + $w_karyawan[1] + $w_karyawan[2], $tinggi_baris, 'TOTAL PENGAMBILAN PER KARYAWAN',1,0,'C',true);
        $pdf->Cell($w_karyawan[3],$tinggi_baris,$total_trans_kar,1,0,'R',true);
        $pdf->Cell($w_karyawan[4],$tinggi_baris,$total_item_kar,1,1,'R',true);
        $pdf->Ln(10);

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(0,8,'B. Rekap Per Divisi',0,1,'L');

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetFont('Arial','B',9);
        
        $w_divisi = [10, 80, 50, 60, 60];
        
        $pdf->Cell($w_divisi[0],$tinggi_baris,'No',1,0,'C',true);
        $pdf->Cell($w_divisi[1],$tinggi_baris,'Divisi',1,0,'C',true);
        $pdf->Cell($w_divisi[2],$tinggi_baris,'Karyawan Aktif',1,0,'C',true);
        $pdf->Cell($w_divisi[3],$tinggi_baris,'Total Transaksi',1,0,'C',true);
        $pdf->Cell($w_divisi[4],$tinggi_baris,'Total Item',1,1,'C',true);

        $pdf->SetFont('Arial','',9);
        $no=1; $tk_div=0; $tt_div=0; $ti_div=0;
        if (!empty($rekap_divisi)) {
            foreach($rekap_divisi as $d){
                $divisi = isset($d->atk_pengambilan_divisi) ? $d->atk_pengambilan_divisi : '-';
                $karyawan = isset($d->total_karyawan) ? (int)$d->total_karyawan : 0;
                $transaksi = isset($d->total_transaksi) ? (int)$d->total_transaksi : 0;
                $item = isset($d->total_item) ? (int)$d->total_item : 0;

                $pdf->Cell($w_divisi[0],$tinggi_baris,$no++,1,0,'C');
                $pdf->Cell($w_divisi[1],$tinggi_baris,$divisi,1,0,'L');
                $pdf->Cell($w_divisi[2],$tinggi_baris,$karyawan,1,0,'R');
                $pdf->Cell($w_divisi[3],$tinggi_baris,$transaksi,1,0,'R');
                $pdf->Cell($w_divisi[4],$tinggi_baris,$item,1,1,'R');

                $tk_div += $karyawan;
                $tt_div += $transaksi;
                $ti_div += $item;
            }
        } else {
            $pdf->Cell(array_sum($w_divisi),$tinggi_baris,'Data tidak ditemukan.',1,1,'C');
        }

        $pdf->SetFont('Arial','B',9);
        $pdf->Cell($w_divisi[0] + $w_divisi[1], $tinggi_baris, 'TOTAL PENGAMBILAN PER DIVISI',1,0,'C',true);
        $pdf->Cell($w_divisi[2],$tinggi_baris,$tk_div,1,0,'R',true);
        $pdf->Cell($w_divisi[3],$tinggi_baris,$tt_div,1,0,'R',true);
        $pdf->Cell($w_divisi[4],$tinggi_baris,$ti_div,1,1,'R',true);

        $pdf->Output('D', "Rekap_ATK_".($bulan === 'all' ? 'SemuaPeriode' : $this->bulan_nama($bulan))."_$tahun.pdf");
    }

    // ---------------- DASHBOARD INDEX ----------------
    public function index()
    {
        $raw_bulan = $this->input->get('bulan');
        $raw_tahun = $this->input->get('tahun');

        $bulan_filter = ($raw_bulan === null || $raw_bulan === '') ? 'all' : $raw_bulan;
        $tahun_filter = ($raw_tahun === null || $raw_tahun === '') ? (int)date('Y') : (int)$raw_tahun;

        // Ambil data rekap dari model pengambilan
        $rekap_bulan = $this->pengambilan->getRekapPerBulan($bulan_filter, $tahun_filter);

        $labels = []; $jumlah = []; $atk_list = [];
        foreach ($rekap_bulan as $r) {
            $labels[] = ($bulan_filter === 'all') ? (isset($r->bulan_nama) ? $r->bulan_nama : 'Bulan N/A') : (isset($r->tanggal) ? date('j', strtotime($r->tanggal)) : 'Hari N/A');
            $jumlah[] = isset($r->total_pengambilan) ? (int)$r->total_pengambilan : 0;
            $atk_list[] = isset($r->atk_list) ? $r->atk_list : "-";
        }

        $data['bulan'] = $labels;
        $data['jumlah'] = $jumlah;
        $data['atk_list'] = $atk_list;

        // PERBAIKAN: Mengambil total stok dari tabel atk_product (karena tabel inventory tidak ada)
        $query_stok = $this->db->select_sum('atk_product_stok', 'total')->get('atk_product');
        $data['total_inventory'] = $query_stok->row()->total ?? 0;

        // Logika grafik mingguan
        $data['minggu'] = []; $data['jumlah_minggu'] = [];
        if ($bulan_filter !== 'all') {
            $start_date = date("Y-m-01", strtotime("$tahun_filter-$bulan_filter-01"));
            $end_date   = date("Y-m-t", strtotime($start_date));

            $this->db->select("WEEK(tanggal_pengambilan, 1) AS minggu_index, COUNT(*) AS total");
            $this->db->from("atk_pengambilan");
            $this->db->where("tanggal_pengambilan >=", $start_date);
            $this->db->where("tanggal_pengambilan <=", $end_date);
            $this->db->group_by("minggu_index");
            $result_minggu = $this->db->get()->result_array();

            foreach ($result_minggu as $idx => $row) {
                $data['minggu'][] = "Minggu ke-" . ($idx + 1);
                $data['jumlah_minggu'][] = (int)$row['total'];
            }
        }

        $data['bulan_filter'] = ($bulan_filter === 'all') ? '' : $bulan_filter;
        $data['tahun_filter'] = $tahun_filter;

        $this->load->view('Admin/head');
        $this->load->view('Admin/admin_dashboard', $data);
        $this->load->view('Admin/footer');
    }

    // ---------------- INVENTORY ----------------
    public function inventory_dashboard()
    {
        $this->load->model("Inventory_model");
        $data['produk_list'] = $this->Inventory_model->get_inventory_by_produk();

        $this->load->view('Admin/head');
        $this->load->view('Admin/inventory_dashboard', $data);
        $this->load->view('Admin/footer');
    }

    public function produk_detail($id_produk)
    {
        $this->load->model("Inventory_model");
        $data['produk'] = $this->Inventory_model->get_produk_detail($id_produk);

        $this->load->view('Admin/head');
        $this->load->view('Admin/produk_detail', $data);
        $this->load->view('Admin/footer');
    }

    public function rekap_pengambilan() {
        $this->load->model('Atk_Pengambilan_model', 'pengambilan');

        $raw_bulan = $this->input->get('bulan');
        $bulan = ($raw_bulan === null || $raw_bulan === '') ? 'all' : $raw_bulan;
        $raw_tahun = $this->input->get('tahun');
        $tahun = ($raw_tahun === null || $raw_tahun === '') ? date('Y') : (int)$raw_tahun;

        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['rekap'] = $this->pengambilan->rekapKaryawan($bulan, $tahun);
        $data['rekap_divisi'] = $this->pengambilan->rekapDivisi($bulan, $tahun);

        $this->load->view('Admin/head');
        $this->load->view('Admin/rekap_pengambilan', $data);
        $this->load->view('Admin/footer');
    }

    private function check_timeout() {
        $inactive = 1800;
        if ($this->session->userdata('last_activity')) {
            $session_life = time() - $this->session->userdata('last_activity');
            if ($session_life > $inactive) {
                $this->session->sess_destroy();
                redirect(base_url('login'));
            }
        }
        $this->session->set_userdata('last_activity', time());
    }

    private function bulan_nama($n) {
        $arr = [1=>"Januari",2=>"Februari",3=>"Maret",4=>"April",5=>"Mei",6=>"Juni",7=>"Juli",8=>"Agustus",9=>"September",10=>"Oktober",11=>"November",12=>"Desember"];
        return isset($arr[$n]) ? $arr[$n] : "Bulan-$n";
    }
}