<div class="container mt-5" style="max-width: 500px;"> <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark d-flex align-items-center p-3">
            <i class="fas fa-tag fa-lg me-3"></i> <h5 class="m-0 fw-bold">Edit Data Brand</h5>
        </div>
        
        <div class="card-body p-4">
            <form action="<?php echo site_url('Admin/Option/Brand_Categories_Controller/update'); ?>" method="post">
                <input type="hidden" name="brand_categories_id" value="<?= $brand->brand_categories_id; ?>">

                <div class="mb-4">
                    <label for="brand_categories_nama" class="form-label fw-semibold">Nama Brand <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-trademark"></i></span> <input type="text" class="form-control" id="brand_categories_nama" name="brand_categories_nama" 
                            value="<?= set_value('brand_categories_nama', $brand->brand_categories_nama); ?>" 
                            placeholder="Masukkan nama Brand" required autofocus> </div>
                </div>

                <hr class="mt-4 mb-4">
                
                <div class="d-flex justify-content-end">
                    <a href="<?php echo site_url('Admin/Option/Brand_Categories_Controller/index'); ?>" class="btn btn-secondary me-3">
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