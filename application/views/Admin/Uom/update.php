<div class="container mt-5" style="max-width: 500px;"> <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark d-flex align-items-center p-3">
            <i class="fas fa-ruler-combined fa-lg me-3"></i> <h5 class="m-0 fw-bold">Edit Data UoM (Unit of Measure)</h5>
        </div>
        
        <div class="card-body p-4">
            <form action="<?php echo site_url('Admin/Option/Uom_Categories_Controller/update'); ?>" method="post">
                <input type="hidden" name="uom_categories_id" value="<?= $uom->uom_categories_id; ?>">

                <div class="mb-4">
                    <label for="uom_categories_nama" class="form-label fw-semibold">Nama Satuan (UoM) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-balance-scale"></i></span> <input type="text" class="form-control" id="uom_categories_nama" name="uom_categories_nama" 
                            value="<?= set_value('uom_categories_nama', $uom->uom_categories_nama); ?>" 
                            placeholder="Contoh: Pcs, Unit, Box, Meter" required autofocus>
                    </div>
                    <small class="form-text text-muted mt-2">UoM: Unit of Measure (Satuan Ukuran)</small>
                </div>

                <hr class="mt-4 mb-4">
                
                <div class="d-flex justify-content-end">
                    <a href="<?php echo site_url('Admin/Option/Uom_Categories_Controller/index'); ?>" class="btn btn-secondary me-3">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning fw-bold text-dark">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>