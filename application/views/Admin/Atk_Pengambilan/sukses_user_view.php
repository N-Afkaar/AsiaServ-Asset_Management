<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Permintaan ATK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f3f5f9; font-family: 'Poppins', sans-serif; color: #333; }
        .main-card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        .badge-waiting { background-color: #ffc107; color: #000; font-weight: bold; }
        .badge-approved { background-color: #198754; color: #fff; font-weight: bold; }
        .badge-done { background-color: #0d6efd; color: #fff; font-weight: bold; }
        .badge-rejected { background-color: #dc3545; color: #fff; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=100&q=80" alt="Logo" height="40" class="d-inline-block align-text-top me-2 rounded">
            <span class="fw-bold text-primary">Stationery Supply System</span>
        </a>
    </div>
</nav>

<div class="container pb-5">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2 fa-lg"></i>
                <div><?= $this->session->flashdata('success'); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card bg-primary text-white p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="badge bg-white text-primary fw-bold mb-2 px-3 py-1 rounded-pill">Sesi Karyawan Aktif</span>
                <h3 class="fw-bold mb-1"><?= isset($karyawan['nama_peminjam']) ? $karyawan['nama_peminjam'] : 'Nama Tidak Ditemukan'; ?></h3>
                
                <?php 
                    // Mapping ID Divisi menjadi Huruf untuk Banner
                    $map_divisi = ['1' => 'IT', '2' => 'WI', '3' => 'HRD', '4' => 'FIN'];
                    $id_divisi = isset($karyawan['divisi_id']) ? $karyawan['divisi_id'] : '';
                    $nama_divisi = isset($map_divisi[$id_divisi]) ? $map_divisi[$id_divisi] : $id_divisi;
                ?>
                <p class="mb-0 opacity-90">
                    NIK: <strong><?= isset($karyawan['nik_peminjam']) ? $karyawan['nik_peminjam'] : '-'; ?></strong> 
                    <span class="mx-2">|</span> 
                    Divisi: <strong><?= !empty($nama_divisi) ? $nama_divisi : '-'; ?></strong>
                </p>
            </div>
            <div>
                <button type="button" class="btn btn-light btn-lg fw-bold shadow-sm px-4 rounded-pill text-primary" data-bs-toggle="modal" data-bs-target="#AddAtkModal">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Barang ATK
                </button>
                <a href="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/selesai_pengajuan'); ?>" class="btn btn-outline-light btn-lg ms-2 px-4 rounded-pill fw-semibold">
                    <i class="fas fa-sign-out-alt me-2"></i>Selesai
                </a>
            </div>
        </div> 
    </div>

    <div class="card main-card bg-white overflow-hidden">
        <div class="card-header bg-dark text-white fw-bold py-3">
            <i class="fas fa-list me-2"></i> List Permintaan ATK Anda (Menunggu ACC Admin)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="py-3">No</th>
                            <th width="25%" class="text-start py-3">Nama Barang</th>
                            <th width="10%" class="py-3">Jumlah</th>
                            <th width="15%" class="py-3">Lokasi</th>
                            <th width="20%" class="py-3">Keperluan</th>
                            <th width="25%" class="py-3">Status Tracker</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($riwayat_pengajuan)): ?>
                            <?php $no = 1; foreach ($riwayat_pengajuan as $row): ?>
                                <?php 
                                    // Pemisahan teks keperluan asli & alasan penolakan
                                    $notes_parts = explode(' (DITOLAK: ', $row->notes);
                                    $keperluan_murni = $notes_parts[0];
                                    $alasan_ditolak  = isset($notes_parts[1]) ? rtrim($notes_parts[1], ')') : '';
                                ?>
                                <tr>
                                    <td class="py-3"><?= $no++; ?></td>
                                    <td class="text-start fw-semibold py-3 text-dark"><?= $row->atk_product_nama; ?></td>
                                    <td class="py-3"><span class="badge bg-secondary px-3 py-2 fs-6"><?= $row->atk_pengambilan_jumlah; ?> Pcs</span></td>
                                    <td class="py-3 text-muted fw-semibold">
                                        <i class="fas fa-map-marker-alt me-1"></i> <?= isset($row->inventory_location_nama) ? $row->inventory_location_nama : 'Gudang'; ?>
                                    </td>
                                    <td class="py-3 text-muted">
                                        <small><?= !empty($keperluan_murni) ? $keperluan_murni : '-'; ?></small>
                                    </td>
                                    <td class="py-3">
                                        <?php if ($row->atk_pengambilan_status == 2): ?>
                                            <span class="badge badge-waiting px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> PENDING ACC</span>
                                        <?php elseif ($row->atk_pengambilan_status == 1): ?>
                                            <span class="badge badge-approved px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> APPROVED</span>
                                        <?php elseif ($row->atk_pengambilan_status == 0): ?>
                                            <span class="badge badge-done px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> SELESAI</span>
                                        <?php else: ?>
                                            <span class="badge badge-rejected px-3 py-2 rounded-pill"><i class="fas fa-times me-1"></i> REJECTED</span>
                                            <?php if (!empty($alasan_ditolak)): ?>
                                                <div class="small text-danger mt-1 fw-semibold">Alasan: <?= $alasan_ditolak; ?></div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-muted py-5">
                                    <i class="fas fa-box-open fa-3x d-block mb-3 text-secondary opacity-50"></i>
                                    Belum ada item ATK. Silakan klik tombol <b class="text-primary">"Tambah Barang ATK"</b>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="AddAtkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-box me-2"></i> Pilih Item ATK</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/tambah_user'); ?>" method="post" id="formTambahAtk">
                <input type="hidden" name="nama_peminjam" value="<?= isset($karyawan['nama_peminjam']) ? $karyawan['nama_peminjam'] : ''; ?>">
                <input type="hidden" name="atk_pengambilan_divisi" value="<?= isset($karyawan['divisi_id']) ? $karyawan['divisi_id'] : ''; ?>">
                <input type="hidden" name="atk_pengambilan_lokasi" id="hidden_lokasi_id" value="<?= isset($karyawan['lokasi_id']) ? $karyawan['lokasi_id'] : ''; ?>">
                <input type="hidden" name="notes" value="<?= isset($karyawan['notes']) ? $karyawan['notes'] : ''; ?>">
                <div class="modal-body p-4">
                    <table class="table table-bordered text-center align-middle mb-0" id="barangTable">
                        <thead class="table-light fw-bold text-secondary">
                            <tr>
                                <th width="40%">Kategori ATK</th>
                                <th width="40%">Nama Produk</th>
                                <th width="20%">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select class="form-select py-2 category-select" name="atk_product_categories[]" required>
                                        <option value="">-- Kategori --</option>
                                        <?php foreach ($kategori as $kat): ?>
                                            <option value="<?= $kat->atk_categories_id; ?>"><?= $kat->atk_categories_nama; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-select product-select py-2" name="produk_id[]" required>
                                        <option value="">-- Pilih Produk --</option>
                                    </select>
                                    <small class="text-muted d-block text-start mt-1 stok-info fw-semibold" style="display:none;"></small>
                                </td>
                                <td>
                                    <input type="number" name="atk_pengambilan_jumlah[]" class="form-control jumlah-input py-2 text-center" min="1" value="1" required>
                                    <div class="text-danger stok-error small text-start mt-1 fw-bold"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fas fa-save me-1"></i> Tambahkan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('change', '.category-select', function() {
        var categoryId = $(this).val();
        var row = $(this).closest("tr");
        var productSelect = row.find(".product-select");
        var lokasiId = $("#hidden_lokasi_id").val();
        productSelect.html('<option value="">-- Pilih Produk --</option>');
        row.find(".stok-info").text("").hide();
        if (categoryId !== "" && lokasiId !== "") {
            $.ajax({
                url: "<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/getProductsByCategory') ?>",
                type: "POST",
                data: { category_id: categoryId, location_id: lokasiId },
                dataType: "json",
                success: function(response) {
                    $.each(response, function(index, item) {
                        productSelect.append('<option value="'+item.atk_product_id+'" data-stock="'+item.atk_product_stok+'">'+item.atk_product_nama+'</option>');
                    });
                }
            });
        }
    });

    $(document).on('change', '.product-select', function() {
        var row = $(this).closest("tr");
        var selectedProduct = $(this).find("option:selected");
        var stok = parseInt(selectedProduct.data("stock")) || 0;
        if ($(this).val() !== "") {
            row.find(".stok-info").text("Stok gudang: " + stok + " Pcs").show();
        } else {
            row.find(".stok-info").text("").hide();
        }
        row.find(".jumlah-input").trigger("input");
    });

    $(document).on("input change", ".jumlah-input", function() {
        var row = $(this).closest("tr");
        var qtyInput = parseInt($(this).val()) || 0;
        var stokTersedia = parseInt(row.find(".product-select option:selected").data("stock")) || 0;
        if (row.find(".product-select").val() !== "" && qtyInput > stokTersedia) {
            row.find(".stok-error").text("Melebihi stok gudang!");
            $(this).addClass("is-invalid");
        } else {
            row.find(".stok-error").text("");
            $(this).removeClass("is-invalid");
        }
    });

    $("#formTambahAtk").submit(function(e) {
        if ($(this).find(".is-invalid").length > 0) {
            e.preventDefault();
            alert("Jumlah pengajuan item tidak boleh melebihi kapasitas stok gudang saat ini.");
        }
    });
});
</script>
</body>
</html>