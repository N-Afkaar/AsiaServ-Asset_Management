<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pengambilan ATK</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #007bff;
            --dark-blue: #0056b3; 
            --secondary-bg: #f3f5f9;
            --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        body {
            background-color: var(--secondary-bg);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: var(--shadow-light);
            padding: 10px 20px;
        }

        .navbar-brand img {
            height: 60px;
        }
        
        .hero-section {
            height: 85vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: linear-gradient(rgba(0, 40, 80, 0.75), rgba(0, 40, 80, 0.75)),
                url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
            color: white;
            padding: 50px 20px;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-top: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-section p {
            font-size: 1.3rem;
            font-weight: 300;
            margin: 15px 0 35px;
        }

        .btn-custom {
            font-size: 1.1rem;
            padding: 12px 30px;
            border-radius: 50px;
            background: linear-gradient(45deg, var(--primary-color), var(--dark-blue));
            border: none;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            font-weight: 600;
            color: white !important;
            cursor: pointer;
        }

        .btn-custom:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
        }

        .contact-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            max-width: 1000px;
            margin: 80px auto;
            box-shadow: var(--shadow-medium);
            border: 1px solid #ddd;
        }

        .contact-title {
            font-size: 2.2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
            color: var(--primary-color);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .contact-item {
            padding: 25px;
            background: var(--secondary-bg);
            border-radius: 10px;
            text-align: left;
            transition: 0.4s;
            border-left: 5px solid var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .contact-item:hover {
            transform: translateY(-5px);
            background: #ffffff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .contact-item h4 {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark-blue);
        }
        
        .contact-item p {
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .whatsapp-link {
            display: inline-flex;
            align-items: center;
            color: #25D366;
            font-weight: 600;
            text-decoration: none;
            margin-top: 15px;
            transition: 0.3s;
        }

        .whatsapp-link:hover {
            color: #128C7E;
        }

        .whatsapp-link i {
            font-size: 1.6rem;
            margin-right: 10px;
        }

        .alert {
            margin: 20px auto;
            max-width: 90%;
            border-radius: 8px;
            font-weight: 500;
        }

        .hero-section img {
        
    height: 150px;
    margin-bottom: 25px;
    padding: 20px;
    background: rgba(255, 255, 255, 0.1); /* Transparan putih */
    backdrop-filter: blur(10px);          /* Efek buram */
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
}
    </style>
</head>

<body>

    <nav class="navbar navbar-light">
        <div class="container-fluid container">
            <a class="navbar-brand">
                <img src="<?= base_url('/assets/img/asiaserv-logo.png'); ?>" alt="AsiaServ Logo">
            </a>
        </div>
    </nav>

    <div class="container">
        <div id="flash" data-flash="<?= $this->session->flashdata('pesan_success'); ?>"></div>

        <?php if ($this->session->flashdata('pesan_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                 <i class="fas fa-times-circle me-2"></i>
                <?= $this->session->flashdata('pesan_error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <section class="hero-section">
        <div>
            <img src="<?= base_url('assets/img/logo-asiaserv.png'); ?>" alt="Logo White" style="height: 200px; margin-bottom: 20px;">
            <h1>Stationery Supply System</h1>
            <p>Manage and record office stationery usage easily and quickly.</p>
            
            <button type="button" id="btnBukaModal" class="btn btn-custom btn-lg">
                <i class="fas fa-hand-paper me-2"></i> Submit ATK Requisition
            </button>
        </div>
    </section>

    <div class="modal fade" id="InventoryModal1" tabindex="-1" aria-labelledby="InventoryModal1Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="InventoryModal1Label"><i class="fas fa-user-edit me-2"></i> Identitas Karyawan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/button'); ?>" method="post" id="formIdentitas">
                    <div class="modal-body text-start">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">N.I.K (Nomor Induk Karyawan)</label>
                            <input type="text" name="nik_peminjam" id="nik_peminjam" class="form-control" placeholder="Masukkan N.I.K Anda (Contoh: 20261023)" required autocomplete="off">
                            <small id="nik_loading" class="text-muted" style="display:none;"><i class="fas fa-spinner fa-spin me-1"></i> Memeriksa data master hrd...</small>
                            <div id="nik_status" class="mt-1 small fw-bold" style="display:none;"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name (Nama Lengkap)</label>
                            <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control bg-light" placeholder="Akan terisi otomatis setelah NIK dimasukkan" required readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Division of Origin (Divisi)</label>
                            <select class="form-select bg-light" name="atk_pengambilan_divisi" id="atk_pengambilan_divisi" required>
                                <option value="">-- Terisi Otomatis --</option>
                                <?php if(isset($divisi) && !empty($divisi)): ?>
                                    <?php foreach ($divisi as $div): ?>
                                        <option value="<?= $div->divisi_categories_id; ?>"><?= $div->divisi_categories_nama; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Location (Lokasi Gudang)</label>
                            <select class="form-select" name="atk_pengambilan_lokasi" required>
                                <option value="">-- Select Location --</option>
                                <?php if(isset($lokasi) && !empty($lokasi)): ?>
                                    <?php foreach ($lokasi as $loc): ?>
                                        <option value="<?= $loc->inventory_location_id; ?>"><?= $loc->inventory_location_nama; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Notes / Purpose (Alasan Pengambilan)</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Contoh: Keperluan operasional pekerjaan harian" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btnSubmitPengajuan" class="btn btn-primary w-100 fw-bold">
                            Masuk ke Halaman Pengajuan <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="contact-container">
        <div class="contact-title"><i class="fas fa-headset me-2"></i> Need Assistance? Contact Us</div>
        <div class="contact-grid">
            <div class="contact-item">
                <h4><i class="fas fa-user-tie me-2"></i> General Affairs (GA) PIC</h4>
                <p><strong>Name:</strong> Oki Awaludin</p>
                <p><strong>Role:</strong> General Affairs Manager</p>
                <p><strong>Email:</strong> <a href="mailto:oki.awaludin@gmail.com" class="text-decoration-none text-primary">oki.awaludin@gmail.com</a></p>
                <p>
                    <a href="https://wa.me/6285718101532" target="_blank" class="whatsapp-link">
                        <i class="fa-brands fa-whatsapp"></i> Chat Oki via WhatsApp
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script>
    var $j = jQuery.noConflict(true);
    var myModal;

    window.addEventListener('DOMContentLoaded', function() {
        if (typeof bootstrap !== 'undefined') {
            var modalElement = document.getElementById('InventoryModal1');
            myModal = new bootstrap.Modal(modalElement);
        } else {
            console.error("Bootstrap JS lokal tidak terbaca. Pastikan path base_url benar.");
        }
    });

    document.getElementById('btnBukaModal').addEventListener('click', function(e) {
        e.preventDefault();
        if (myModal) {
            myModal.show();
        } else if (typeof bootstrap !== 'undefined') {
            myModal = new bootstrap.Modal(document.getElementById('InventoryModal1'));
            myModal.show();
        } else {
            alert("Sistem Bootstrap tidak terdeteksi. Harap periksa folder assets/js Anda.");
        }
    });

    $j(document).ready(function() {
        let isNikValid = false; 

        // Menggunakan event 'input' agar pencarian terasa responsif dan realtime
        $j('#nik_peminjam').on('input propertychange', function() {
            let nik = $j(this).val().trim();
            
            if (nik.length >= 3) {
                $j('#nik_loading').show();
                $j('#nik_status').hide();

                $j.ajax({
                    url: "<?= site_url('Admin/ATK/Atk_Pengambilan_Controller/get_karyawan_by_nik') ?>",
                    type: "POST",
                    data: { nik_peminjam: nik },
                    dataType: "json",
                    success: function(res) {
                        $j('#nik_loading').hide();
                        
                        // PERBAIKAN UTAMA: Menyesuaikan properti objek dengan yang dikirim Controller
                        if (res.found) {
                            $j('#nama_peminjam').val(res.nama_karyawan); // disesuaikan dari res.nama_peminjam -> res.nama_karyawan
                            $j('#atk_pengambilan_divisi').val(res.divisi_id);
                            
                            $j('#nik_status').html('<i class="fas fa-check-circle"></i> Karyawan Terdaftar: ' + res.nama_karyawan)
                                             .removeClass('text-danger').addClass('text-success').show();
                            
                            isNikValid = true; 
                        } else {
                            clearFormIdentitas();
                        }
                    },
                    error: function() {
                        $j('#nik_loading').hide();
                    }
                });
            } else {
                clearFormIdentitas();
                $j('#nik_status').hide();
            }
        });

        function clearFormIdentitas() {
            $j('#nama_peminjam').val('').attr('placeholder', 'NIK Tidak Terdaftar!');
            $j('#atk_pengambilan_divisi').val('');
            $j('#nik_status').html('<i class="fas fa-times-circle"></i> NIK tidak terdaftar di sistem Master Karyawan.')
                             .removeClass('text-success').addClass('text-danger').show();
            isNikValid = false;
        }

        $j('#formIdentitas').on('submit', function(e) {
            if (!isNikValid) {
                e.preventDefault(); 
                alert('Mohon masukkan NIK yang terdaftar dan valid terlebih dahulu!');
                $j('#nik_peminjam').focus();
                return false;
            }
        });
    });
    </script>
</body>
</html>