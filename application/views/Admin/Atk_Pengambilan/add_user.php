<div class="container text-center mt-5 py-5">
    <div class="py-5">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6A7mR-3B6n85-6h9D_37pXzK9nL2A0N0MHg&s" alt="Logo" class="mb-4" style="max-height: 80px;">
        <h1 class="fw-bold text-dark">Stationery Supply System</h1>
        <p class="text-muted fs-5">Manage and record office stationery usage easily and quickly.</p>
        
        <button type="button" class="btn btn-primary btn-lg px-4 py-2 mt-3 shadow-lg" data-bs-toggle="modal" data-bs-target="#ModalNamaKaryawan">
            <i class="fas fa-user-edit me-2"></i> Submit ATK Requisition
        </button>
    </div>
</div> 

<div class="modal fade" id="ModalNamaKaryawan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-user me-2"></i> Identitas Karyawan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/tambah_user'); ?>" method="post">
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name (Nama Lengkap)</label>
                        <input type="text" name="nama_peminjam" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Division of Origin</label>
                        <select class="form-select" name="atk_pengambilan_divisi" required>
                            <option value="">-- Select Division --</option>
                            <?php foreach ($divisi as $div): ?>
                                <option value="<?= $div->divisi_categories_id; ?>"><?= $div->divisi_categories_nama; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Location</label>
                        <select class="form-select" name="atk_pengambilan_lokasi" required>
                            <option value="">-- Select Location --</option>
                            <?php foreach ($lokasi as $loc): ?>
                                <option value="<?= $loc->inventory_location_id; ?>"><?= $loc->inventory_location_nama; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes / Purpose (Alasan Pengambilan)</label>
                        <textarea class="form-control" name="notes" rows="2" placeholder="Contoh: Keperluan cetak laporan bulanan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Masuk ke Halaman Pengajuan <i class="fas fa-arrow-right ms-1"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>