<div class="container mt-4">
    <h3>Form Pengambilan ATK</h3>

    <form method="post" action="<?= site_url('Admin/ATK/ATK_Pengambilan_Controller/save') ?>">
        <div class="mb-3">
            <label>Peminjam</label>
            <input type="text" class="form-control" name="atk_pengambilan_peminjam" required>
        </div>
        <div class="mb-3">
            <label>Divisi</label>
            <input type="text" class="form-control" name="atk_pengambilan_divisi" required>
        </div>
        <div class="mb-3">
            <label>Produk</label>
            <input type="number" class="form-control" name="atk_pengambilan_product" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" class="form-control" name="atk_pengambilan_jumlah" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
