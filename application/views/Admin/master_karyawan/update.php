<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="bg-light rounded p-4 text-start">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="mb-0 text-dark"><i class="fa fa-edit me-2 text-primary"></i>Update Data Karyawan</h5>
                    <a href="<?= site_url('Admin/Option/Master_Karyawan_Controller'); ?>" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                <form action="<?= site_url('Admin/Option/Master_Karyawan_Controller/update'); ?>" method="post">
                    <!-- Hidden ID untuk acuan query update -->
                    <input type="hidden" name="karyawan_id" value="<?= $karyawan->karyawan_id; ?>">

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nomor Induk Karyawan (N.I.K)</label>
                        <input type="text" name="nik" class="form-control" value="<?= $karyawan->nik; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_karyawan" class="form-control" value="<?= $karyawan->nama_karyawan; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Divisi Perusahaan</label>
                        <select name="divisi_id" class="form-select" required>
                            <option value="">-- Pilih Divisi --</option>
                            <?php foreach ($divisi as $d): ?>
                                <option value="<?= $d->divisi_categories_id; ?>" <?= ($d->divisi_categories_id == $karyawan->divisi_id) ? 'selected' : ''; ?>>
                                    <?= $d->divisi_categories_nama; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Status Karyawan</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif" <?= ($karyawan->status == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Nonaktif" <?= ($karyawan->status == 'Nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-info text-white"><i class="fa fa-save me-2"></i>Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>