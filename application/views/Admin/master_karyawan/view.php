<style>
    .dataTables_length select { padding: 5px 25px 5px 10px; border-radius: 8px; }
    .dataTables_filter input { padding: 5px 10px; border-radius: 8px; border: 1px solid #ced4da; }
    .paginate_button { cursor: pointer; }
</style>

<div class="card shadow-sm border-0 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0"><i class="fas fa-users text-primary me-2"></i>Data Master Karyawan</h4>
            <small class="text-muted">Manajemen daftar karyawan dan status aktif</small>
        </div>
        <a href="<?= base_url('Admin/Option/Master_Karyawan_Controller/add_page'); ?>" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="fas fa-user-plus me-1"></i> Tambah Karyawan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle" id="tableKaryawan">
            <thead class="table-light">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>NIK</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th> <th class="text-center">Status</th>
                    <th class="text-center" width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($karyawan as $row): ?>
                <tr>
                    <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                    <td class="fw-bold text-primary"><?= $row->nik; ?></td>
                    <td class="fw-semibold text-dark"><?= $row->nama_karyawan; ?></td>
                    <td><span class="text-secondary"><?= $row->nama_divisi; ?></span></td> <td class="text-center">
                        <?php if($row->status == 'Aktif'): ?>
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill border border-success-subtle">
                                <i class="fas fa-check-circle me-1"></i> Aktif
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill border border-danger-subtle">
                                <i class="fas fa-times-circle me-1"></i> Nonaktif
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="<?= base_url('Admin/Option/Master_Karyawan_Controller/ubah_status/'.$row->karyawan_id.'/'.$row->status); ?>" 
                           class="btn btn-sm <?= ($row->status == 'Aktif') ? 'btn-outline-warning' : 'btn-outline-success'; ?> rounded-pill px-3">
                           <i class="fas fa-toggle-on me-1"></i> Toggle
                        </a>
                        <a href="<?= base_url('Admin/Option/Master_Karyawan_Controller/edit_page/'.$row->karyawan_id); ?>" 
                           class="btn btn-sm btn-outline-info rounded-pill px-3 ms-1">
                           <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableKaryawan').DataTable({
            "pageLength": 10,
            "lengthMenu": [5, 10, 25, 50],
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data",
                "search": "Cari:",
                "paginate": {
                    "previous": "Sebelumnya",
                    "next": "Selanjutnya"
                },
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
            },
            "dom": '<"row mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row mt-3"<"col-md-6"i><"col-md-6"p>>'
        });
    });
</script>