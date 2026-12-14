<h3>Keranjang Pengambilan</h3>
<table>
<tr><th>Nama Barang</th><th>Qty</th><th>Stok</th></tr>
<?php foreach ($keranjang as $k): ?>
<tr>
  <td><?= $k->nama_barang ?></td>
  <td><?= $k->qty ?></td>
  <td><?= $k->stok ?></td>
</tr>
<?php endforeach; ?>
</table>

<form method="post" action="<?= base_url('Atk_Pengambilan_Controller/proses_pengambilan') ?>">
    <button type="submit">Proses Pengambilan Semua</button>
</form>
