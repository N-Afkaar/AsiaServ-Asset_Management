<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        @page {
            margin: 40px 30px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #2b2b2b;
            line-height: 1.4;
        }
        .header-container {
            border-bottom: 2px solid #0056b3;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }
        .company-name {
            font-size: 10px;
            text-transform: uppercase;
            font-weight: bold;
            color: #0056b3;
            letter-spacing: 1px;
            margin: 0 0 3px 0;
        }
        .report-title {
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            color: #1a1a1a;
            margin: 0 0 5px 0;
        }
        .print-date {
            font-size: 10px;
            color: #6c757d;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th {
            background-color: #f1f4f8;
            color: #333333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            border: 1px solid #dcdcdc;
            padding: 10px 6px;
            text-align: center;
        }
        td {
            padding: 8px 6px;
            border: 1px solid #e9ecef;
            vertical-align: middle;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            display: inline-block;
            width: 65px;
        }
        .badge-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .badge-danger  { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div class="header-container">
        <p class="company-name">Sistem Manajemen Aset — AsiaServ</p>
        <h1 class="report-title">Laporan Pengambilan ATK</h1>
        <p class="print-date">Dicetak pada: <?= date('d-m-Y H:i:s'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="20%">Nama Peminjam</th>
                <th width="14%">Divisi</th>
                <th width="14%">Lokasi Gudang</th>
                <th width="22%">Nama Produk</th>
                <th width="7%">Jumlah</th>
                <th width="10%">Tanggal</th>
                <th width="9%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pengambilan)): ?>
                <?php $no = 1; foreach ($pengambilan as $row): ?>
                    <?php 
                    // Trik Menerjemahkan ID Divisi menjadi Nama
                    $nama_divisi = 'Tidak Diketahui';
                    foreach ($all_divisi as $d) {
                        $id_field = isset($d->id_divisi) ? 'id_divisi' : (isset($d->id) ? 'id' : '');
                        $name_field = isset($d->divisi_nama) ? 'divisi_nama' : (isset($d->nama_divisi) ? 'nama_divisi' : (isset($d->divisi) ? 'divisi' : ''));
                        
                        if (!empty($id_field) && !empty($name_field) && $d->$id_field == $row->atk_pengambilan_divisi) {
                            $nama_divisi = $d->$name_field;
                            break;
                        }
                    }

                    // Trik Menerjemahkan ID Lokasi menjadi Nama
                    $nama_lokasi = 'Tidak Diketahui';
                    foreach ($all_lokasi as $l) {
                        $id_loc_field = isset($l->id_location) ? 'id_location' : (isset($l->id) ? 'id' : '');
                        $name_loc_field = isset($l->location_name) ? 'location_name' : (isset($l->nama_lokasi) ? 'nama_lokasi' : '');
                        
                        if (!empty($id_loc_field) && !empty($name_loc_field) && $l->$id_loc_field == $row->atk_pengambilan_lokasi) {
                            $nama_lokasi = $l->$name_loc_field;
                            break;
                        }
                    }
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $row->atk_pengambilan_peminjam; ?></td>
                        <td><?= $nama_divisi; ?></td>
                        <td><?= $nama_lokasi; ?></td>
                        <td><?= $row->atk_product_nama; ?></td>
                        <td class="text-center"><strong><?= $row->atk_pengambilan_jumlah; ?></strong></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($row->tanggal_pengambilan)); ?></td>
                        <td class="text-center">
                            <?php 
                            if ($row->atk_pengambilan_status == 1) {
                                echo '<span class="badge badge-success">Approved</span>';
                            } elseif ($row->atk_pengambilan_status == 2) {
                                echo '<span class="badge badge-warning">Pending</span>';
                            } else {
                                echo '<span class="badge badge-danger">Rejected</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #6c757d;">Tidak ada data pengambilan ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>