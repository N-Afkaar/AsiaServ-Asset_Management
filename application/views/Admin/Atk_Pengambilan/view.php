<style>
/* Memastikan semua isi tabel terpusat (vertical & horizontal) */
#datatables th, #datatables td {
    text-align: center !important; 
    vertical-align: middle; 
}

/* Mempertahankan kolom Nama Peminjam, Produk ATK, dan Notes rata kiri untuk keterbacaan */
#datatables td:nth-child(2), /* Nama Peminjam */
#datatables td:nth-child(5), /* Produk ATK */
#datatables td:nth-child(8)   /* Notes */
{
    text-align: left !important; 
}

/* Style tambahan untuk membuat tombol group lebih ringkas */
.btn-action-group {
    display: flex;
    gap: 8px;
}

/* Efek animasi halus khusus text pending agar interaktif */
.pulse-status {
    animation: statusPulse 2s infinite;
}
@keyframes statusPulse {
    0% { opacity: 1; }
    50% { opacity: 0.6; }
    100% { opacity: 1; }
}

/* ==========================================================================
   CSS KHUSUS UNTUK MEMPERBAGUS HASIL PRINT BROWSER (window.print)
   ========================================================================== */
@media print {
    /* 1. Sembunyikan semua elemen navigasi dan tombol interaktif */
    .btn-action-group,
    .card-body.border-bottom.bg-light, /* Area Form Filter */
    #datatables_filter,               /* Box Search DataTables */
    #datatables_length,               /* Dropdown Length DataTables */
    #datatables_paragraph,
    #datatables_paginate,             /* Tombol Navigasi Halaman */
    #datatables td:last-child,        /* Kolom Action (Tombol Edit/Hapus/Approve) */
    #datatables th:last-child {
        display: none !important;
    }

    /* 2. Reset Layout Utama agar penuh selembar kertas */
    body {
        background-color: #fff !important;
        color: #000 !important;
        font-family: Arial, sans-serif !important;
        font-size: 11px !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
        margin-bottom: 0 !important;
    }

    /* 3. Desain Ulang Header Laporan agar Resmi */
    .card-header {
        background-color: transparent !important;
        color: #000 !important;
        padding: 0 0 15px 0 !important;
        border-bottom: 3px double #333 !important; /* Garis pembatas tebal khas dokumen resmi */
        margin-bottom: 20px !important;
        display: block !important; /* Membatalkan d-flex bawaan bootstrap */
    }

    .card-header h5 {
        font-size: 18px !important;
        font-weight: bold !important;
        text-transform: uppercase !important;
        margin: 0 0 5px 0 !important;
    }

    /* Menambahkan teks sub-header otomatis saat di-print */
    .card-header h5::after {
        content: "\A AsiaServ Asset Management System\A Dicetak pada: <?= date('d-m-Y H:i:s'); ?>";
        display: block;
        white-space: pre-wrap;
        font-size: 10px !important;
        color: #555 !important;
        text-transform: none !important;
        font-weight: normal !important;
        margin-top: 5px;
    }

    .card-header i {
        display: none !important; /* Sembunyikan icon fontawesome saat diprint */
    }

    /* 4. Format Tabel agar Bersih & Hemat Tinta tapi Tetap Elegan */
    table {
        width: 100% !important;
        border-collapse: collapse !important;
        page-break-inside: auto;
    }
    
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    #datatables th {
        background-color: #f2f2f2 !important; /* Warna abu-abu terang formal */
        color: #000 !important;
        border: 1px solid #666 !important;
        font-weight: bold !important;
        font-size: 10px !important;
        text-transform: uppercase !important;
        padding: 8px 4px !important;
        -webkit-print-color-adjust: exact; /* Memaksa browser memunculkan warna background */
        print-color-adjust: exact;
    }

    #datatables td {
        border: 1px solid #999 !important; /* Garis pembatas tipis abu-abu */
        padding: 6px 4px !important;
        background-color: transparent !important;
    }

    /* Efek baris selang-seling saat diprint */
    #datatables tbody tr:nth-child(even) {
        background-color: #f9f9f9 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* 5. Standarisasi Tampilan Badge Status */
    .badge {
        border: 1px solid #333 !important;
        background-color: transparent !important;
        color: #000 !important;
        padding: 2px 4px !important;
        font-size: 9px !important;
        font-weight: bold !important;
        text-transform: uppercase !important;
        border-radius: 3px !important;
        display: inline-block !important;
    }
    
    /* Menghilangkan icon di dalam badge status saat diprint jika ada */
    .badge i {
        display: none !important;
    }
}
</style>

<div class="container-fluid pt-4 px-4">

    <div class="card shadow-lg border-0 mb-4"> 
        
        <div class="card-header bg-primary text-white py-4 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold">
                <i class="fas fa-history me-2"></i> Retrieval Data (Data Pengambilan ATK & Request Perizinan)
            </h5>
            
            <div class="btn-action-group">
                <button type="button" class="btn btn-warning fw-bold shadow-sm"
                    data-bs-toggle="modal" 
                    data-bs-target="#InventoryModal1">
                    <i class="fas fa-plus me-1"></i> Add Data
                </button>
                
                <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/cetak_print?filter_produk=' . urlencode($filter_produk) . '&filter_divisi=' . urlencode($filter_divisi) . '&filter_lokasi=' . urlencode($filter_lokasi)) ?>" 
                   target="_blank" class="btn btn-success shadow-sm" title="Print Laporan Bersih">
                    <i class="fas fa-print me-1"></i> Print
                </a>

                <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/cetak_pdf?filter_produk=' . urlencode($filter_produk) . '&filter_divisi=' . urlencode($filter_divisi) . '&filter_lokasi=' . urlencode($filter_lokasi)) ?>" 
                    id="btn-cetak-pdf" class="btn btn-danger shadow-sm" title="Print/Export to PDF">
                    <i class="fas fa-file-pdf me-1"></i> PDF
                </a>
            </div>
        </div>
        
        <div class="card-body border-bottom bg-light p-4">
            <h6 class="text-primary mb-3"><i class="fas fa-filter me-2"></i> Data Filter</h6>
            <form action="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/index'); ?>" method="get">
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md-6 col-lg-4">
                        <label for="filterProduk" class="form-label text-muted fw-bold small">Filter by Produk:</label>
                        <select class="form-select" id="filterProduk" name="filter_produk">
                            <option value="">-- All Produk --</option>
                            <?php foreach ($produk as $p): ?>
                                <option value="<?= $p->atk_product_id ?>" <?= ($filter_produk == $p->atk_product_id ? 'selected' : '') ?>>
                                    <?= $p->atk_product_nama ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="filterDivisi" class="form-label text-muted fw-bold small">Filter by Divisi:</label>
                        <select class="form-select" id="filterDivisi" name="filter_divisi">
                            <option value="">-- All Divisi --</option>
                            <?php foreach ($divisi as $d): ?>
                                <option value="<?= $d->divisi_categories_id ?>" <?= ($filter_divisi == $d->divisi_categories_id ? 'selected' : '') ?>>
                                    <?= $d->divisi_categories_nama ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <label for="filterLokasi" class="form-label text-muted fw-bold small">Filter by Location:</label>
                        <select class="form-select" id="filterLokasi" name="filter_lokasi">
                            <option value="">-- All Location --</option>
                            <?php foreach ($lokasi as $l): ?>
                                <option value="<?= $l->inventory_location_id ?>" <?= ($filter_lokasi == $l->inventory_location_id ? 'selected' : '') ?>>
                                    <?= $l->inventory_location_nama ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary fw-bold shadow-sm mt-2">
                    <i class="fas fa-search me-1"></i> Apply Filter
                </button>
            </form>
        </div>

        <div class="card-body"> 
            <div id="flash" data-flash="<?= $this->session->flashdata('pesan_success'); ?>"></div>
            
            <?php if ($this->session->flashdata('pesan_error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-times-circle me-2"></i>
                    <?= $this->session->flashdata('pesan_error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" id="datatables" style="width:100%">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Name</th>
                            <th>Division</th>
                            <th>Location</th>
                            <th>Product ATK</th> 
                            <th>Count</th>
                            <th>Pickup Date</th>
                            <th class="text-center">Notes</th>
                            <th class="text-center">Status</th> 
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($pengambilan as $k): ?>
                            <tr>
                                <td class="text-center fw-medium"><?= $i++; ?></td>
                                <td class="text-start"><?= $k->atk_pengambilan_peminjam; ?></td>
                                <td><?= $k->divisi_categories_nama; ?></td>
                                <td><?= $k->inventory_location_nama; ?></td>
                                <td class="text-start"><?= $k->atk_product_nama; ?></td>
                                <td>
                                    <?php if ($k->atk_pengambilan_status == 2): ?>
                                        <span class="badge bg-warning text-dark fw-bold"><?= $k->atk_pengambilan_jumlah; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-primary fw-bold"><?= $k->atk_pengambilan_jumlah; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($k->tanggal_pengambilan)); ?></td>
                                <td><?= htmlspecialchars($k->notes); ?></td> 
                                
                                <td>
                                    <?php if ($k->atk_pengambilan_status == 2): ?>
                                        <span class="badge bg-warning text-dark fw-bold pulse-status py-2 px-3">
                                            <i class="fas fa-clock me-1"></i> Pending (Menunggu GA/Admin)
                                        </span>
                                    <?php elseif ($k->atk_pengambilan_status == 1): ?>
                                        <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/selesai_pengajuan/' . $k->id); ?>" 
                                           class="badge bg-success fw-bold py-2 px-3 text-white text-decoration-none shadow-sm"
                                           onclick="return confirm('Apakah Anda yakin ingin mengubah status menjadi Selesai?');"
                                           title="Klik untuk mengubah status menjadi Selesai">
                                            <i class="fas fa-check-circle me-1"></i> Sudah Disetujui
                                        </a>
                                    <?php elseif ($k->atk_pengambilan_status == 0): ?>
                                        <span class="badge bg-info fw-bold py-2 px-3">
                                            <i class="fas fa-check-double me-1"></i> Selesai
                                        </span>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm fw-bold py-1 px-3 shadow-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailRejectModal<?= $k->id; ?>"
                                                title="Klik untuk melihat alasan penolakan">
                                            <i class="fas fa-times-circle me-1"></i> Ditolak
                                        </button>

                                        <!-- Modal Detail Alasan Penolakan -->
                                        <div class="modal fade" id="detailRejectModal<?= $k->id; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title fw-bold">
                                                            <i class="fas fa-exclamation-circle me-2"></i> Alasan Penolakan
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        <p class="mb-1 text-muted small">Peminta: <strong><?= $k->atk_pengambilan_peminjam; ?></strong></p>
                                                        <p class="mb-3 text-muted small">Produk: <strong><?= $k->atk_product_nama; ?></strong></p>
                                                        <hr class="my-2">
                                                        <label class="form-label fw-bold text-dark small">Catatan Penolakan:</label>
                                                        <div class="p-3 bg-light rounded border border-danger text-danger fw-semibold">
                                                            <?= !empty($k->keterangan_status) ? htmlspecialchars($k->keterangan_status) : 'Tidak ada catatan alasan penolakan.'; ?>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" data-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <?php if ($k->atk_pengambilan_status == 2): ?>
                                            <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/approve_pengajuan/' . $k->id); ?>" 
                                               class="btn btn-success btn-sm fw-bold shadow-sm" 
                                               onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pengajuan ini? Stok gudang asli akan langsung dipotong secara otomatis.')" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm fw-bold shadow-sm" 
                                                    data-bs-toggle="modal" data-bs-target="#rejectModalInTable<?= $k->id; ?>" 
                                                    data-toggle="modal" data-target="#rejectModalInTable<?= $k->id; ?>" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/view_ubah/'.$k->id); ?>" 
                                                class="btn btn-warning btn-sm shadow-sm" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/hapus/'.$k->id); ?>" 
                                                class="btn btn-danger btn-sm shadow-sm" 
                                                title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data riwayat ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Konfirmasi Tolak Pengajuan -->
                            <div class="modal fade" id="rejectModalInTable<?= $k->id; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/reject_pengajuan/' . $k->id); ?>" method="post">
                                        <div class="modal-content border-0 shadow-lg">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-circle me-2"></i> Alasan Penolakan Pengajuan</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <input type="hidden" name="notes" value="<?= htmlspecialchars($k->notes); ?>">
                                                <div class="mb-3">
                                                    <p class="text-muted small">Menerangkan penolakan kepada peminta: <strong><?= $k->atk_pengambilan_peminjam; ?></strong> untuk item <strong><?= $k->atk_product_nama; ?></strong>.</p>
                                                    <label class="form-label fw-semibold">Tulis alasan penolakan:</label>
                                                    <textarea class="form-control" name="keterangan_status" rows="3" placeholder="Contoh: Stok di gudang sedang kosong / Kuantitas yang diminta terlalu banyak" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="submit" class="btn btn-danger fw-bold"><i class="fas fa-paper-plane me-1"></i> Tolak Pengajuan</button>
                                                <button type="button" class="btn btn-secondary text-white" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>  
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#datatables')) {
        $('#datatables').DataTable().clear().destroy();
    }

    $('#datatables').DataTable({
        ordering: true,
        searching: true,
        paging: true,
        columnDefs: [
            { orderable: false, targets: -1 }, // Kolom Action tidak bisa di-sort
            { orderable: false, targets: 8 }    // Kolom Status tidak bisa di-sort
        ],
        order: [[6, "desc"]] // Urut default dari data terbaru berdasarkan tanggal pengambilan
    });
});
</script>