<h2>Detail Pengambilan</h2>
<table>
    <tr>
        <th>Nama Peminjam</th>
        <td><?= $pengambilan->atk_pengambilan_peminjam ?></td>
    </tr>
    <tr>
        <th>Divisi</th>
        <td><?= $pengambilan->divisi_categories_nama ?></td>
    </tr>
    <tr>
        <th>Nama Produk</th>
        <td><?= $pengambilan->atk_product_nama ?></td>
    </tr>
    <tr>
        <th>Jumlah</th>
        <td><?= $pengambilan->atk_pengambilan_jumlah ?></td>
    </tr>
    <tr>
        <th>Tanggal</th>
        <td><?= $pengambilan->created_at ?></td>
    </tr>
</table>
