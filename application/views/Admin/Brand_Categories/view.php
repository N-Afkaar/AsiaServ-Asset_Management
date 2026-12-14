<style>
/* * Ensures all table content is centered (vertical & horizontal) 
 * Made more specific to avoid interference from other global styles
 */
#datatables th, 
#datatables td {
    text-align: center;      /* horizontal center */
    vertical-align: middle;  /* vertical center */
}

/* Overrides the center style to keep the 8th column (if 'Notes' is present) left-aligned. 
 * Since there are only 3 columns currently, this style might not apply, but is kept in case the table expands. 
 */
#datatables td:nth-child(8) {
    text-align: left;
}
</style>

 
<div class="container-fluid pt-4 px-4">
    <div class="card shadow-lg border-0 mb-4">
        
        <div class="card-header bg-primary text-white py-4 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold">
                <i class="fas fa-tags me-2"></i> Master Brand
            </h5>
            <span style="float: right">
                <a href="<?php echo site_url('Admin/Option/Brand_Categories_Controller/input'); ?>" 
                   class="btn btn-warning fw-bold shadow-sm" 
                   data-bs-toggle="modal" 
                   data-bs-target="#TypeModal">
                    <i class="fas fa-plus me-1"></i> Add Data
                </a>
            </span>
        </div>

        <div class="card-body">
            <div id="flash" data-flash="<?= $this->session->flashdata('pesan_success'); ?>"></div>
            
            <?php if ($this->session->flashdata('pesan_success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $this->session->flashdata('pesan_success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('pesan_error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-times-circle me-2"></i>
                    <?= $this->session->flashdata('pesan_error'); ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" id="datatables" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 5%;">No.</th>
                            <th>Brand Name</th>
                            <th class="text-center" style="width: 15%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($brand as $k): ?>
                            <tr>
                                <td class="text-center fw-medium"><?= $i++; ?></td>
                                
                                <td class="text-center"><?= $k->brand_categories_nama; ?></td>

                                <td class="text-center">
                                    <a href="<?= site_url('Admin/Option/Brand_Categories_Controller/view_ubah/'.$k->brand_categories_id); ?>" 
                                       class="btn btn-warning btn-sm shadow-sm" title="Edit Data">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('Admin/Option/Brand_Categories_Controller/hapus/'.$k->brand_categories_id); ?>" 
                                       class="btn btn-danger btn-sm shadow-sm" 
                                       id="tombol-hapus" title="Delete Data">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div> 
        </div>
    </div>
</div>

<script>
    // Maintaining original JavaScript/jQuery for DataTables initialization
    $(document).ready(function() {
        $('#datatables').DataTable();
        
        // **NOTE:** Ensure the SweetAlert code for delete confirmation on '#tombol-hapus' 
        // is present in your main JavaScript file for the delete function to work.
    });
</script>