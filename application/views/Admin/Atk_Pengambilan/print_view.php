<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengambilan ATK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            background-color: #fff;
            color: #000;
        }
        .header-laporan {
            border-bottom: 3px double #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .table-cetak {
            width: 100%;
            border-collapse: collapse;
        }
        .table-cetak th, .table-cetak td {
            border: 1px solid #444;
            padding: 6px 8px;
            font-size: 10pt;
        }
        .table-cetak th {
            background-color: #f2f2f2 !important;
            text-align: center;
            font-weight: bold;
        }
        @media print {
            .no-print { display: none !important; }
            @page { margin: 1cm; size: landscape; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="container-fluid mt-3">
    <!-- Tombol Kembali / Cetak Manual -->
    <div class="no-print mb-3 d-flex justify-content-between align-items-center">
        <button onclick="window.close()" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Tutup Halaman</button>
        <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Print Laporan</button>
    </div>

    <!-- Header Dokumen Resmi -->
    <div class="header-laporan text-center">
        <h4 class="fw-bold mb-1 text-uppercase">LAPORAN PENGAMBILAN & REQUEST ATK</h4>
        <p class="mb-0 text-muted small">AsiaServ Asset Management System</p>
        <p class="mb-0 text-muted small">Dicetak pada: <?= date('d-m-Y H:i:s'); ?></p>
    </div>

    <!-- Tabel Data Laporan -->
    <table class="table-cetak align-middle">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="15%">Nama Peminjam</th>
                <th width="12%">Divisi</th>
                <th width="12%">Lokasi</th>
                <th width="18%">Produk ATK</th>
                <th width="8%">Jumlah</th>
                <th width="11%">Tgl Pengambilan</th>
                <th width="12%">Notes</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pengambilan)): ?>
                <?php $no = 1; foreach ($pengambilan as $k): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($k->atk_pengambilan_peminjam); ?></td>
                        <td><?= htmlspecialchars($k->divisi_categories_nama); ?></td>
                        <td><?= htmlspecialchars($k->inventory_location_nama); ?></td>
                        <td><?= htmlspecialchars($k->atk_product_nama); ?></td>
                        <td class="text-center"><?= $k->atk_pengambilan_jumlah; ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($k->tanggal_pengambilan)); ?></td>
                        <td><?= htmlspecialchars($k->notes); ?></td>
                        <td class="text-center fw-bold">
                            <?php if ($k->atk_pengambilan_status == 2): ?>
                                Pending
                            <?php elseif ($k->atk_pengambilan_status == 1): ?>
                                Disetujui
                            <?php else: ?>
                                Ditolak
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center py-3">Tidak ada data pengambilan ATK.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>