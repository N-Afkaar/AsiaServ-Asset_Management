<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<style>
    /* Global Soft Styling */
    body {
        background-color: #f8f9fe;
    }
    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .shadow-smooth {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
    }
    
    /* Icon Styling */
    .icon-shape {
        width: 42px;
        height: 42px;
        background-color: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
    .text-muted-small {
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #adb5bd !important;
    }
    
    /* Avatar Layout */
    .avatar-container {
        position: relative;
        width: 130px;
        height: 130px;
        margin: 0 auto;
    }
    .avatar-wrapper {
        width: 100%;
        height: 100%;
        overflow: hidden;
        border: 4px solid #fff;
    }

    /* Form Customization */
    .form-control {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 0.6rem 0.75rem;
        height: auto;
        transition: all 0.2s ease;
    }
    .form-control:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 3px rgba(94, 114, 228, 0.15);
    }
    .input-group-text {
        border-radius: 8px 0 0 8px;
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #adb5bd;
    }
    .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }
    .modal-content {
        border-radius: 16px;
    }
    .rounded-pill {
        border-radius: 50px !important;
    }
</style>

<div id="flash" data-flash="<?=$this->session->flashdata('pesan_success'); ?>"></div> 

<?php if ($this->session->flashdata('pesan_error')) { ?>
    <div class="alert alert-danger alert-dismissible bg-danger text-white border-0 fade show m-3 shadow-smooth" role="alert">
        <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <i class="fa fa-exclamation-circle mr-2"></i> <?= $this->session->flashdata('pesan_error'); ?>
    </div>
<?php } ?>

<div class="main-content" id="panel">
    <div class="container-fluid mt-4">
        <?php foreach($user as $u) { ?>
            <div class="card mb-4 border-0 shadow-smooth">
                <div class="card-body py-3">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-sm-auto text-center text-sm-left mb-2 mb-sm-0">
                            <h4 class="mb-0 font-weight-bold text-dark">Profil Akun</h4>
                            <p class="text-muted small mb-0">Kelola dan lihat informasi detail akun Anda</p>
                        </div>
                        <div class="col-sm-auto text-center text-sm-right">
                            <a href="<?php echo base_url('Admin/Admin_Dashboard_Controller') ?>" class="btn btn-white btn-sm rounded-pill px-3 shadow-sm border text-dark font-weight-bold">
                                <i class="fa fa-arrow-left mr-2 text-muted"></i> Kembali
                            </a>
                        </div>
                    </div> 
                </div>
            </div>

            <div class="row">
                <div class="col-xl-8 col-lg-7 mb-4">
                    <div class="card shadow-smooth border-0 h-100">
                        <div class="card-header bg-white py-3 border-bottom-0">
                            <h5 class="mb-0 font-weight-bold text-dark">
                                <i class="fa fa-id-card-o mr-2 text-primary"></i>Detail Informasi Utama
                            </h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <p class="mb-2 text-muted-small font-weight-bold">Nama Akun</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3 bg-light-primary text-primary" style="background-color: rgba(94,114,228,0.1); color: #5e72e4;"><i class="fa fa-user"></i></div>
                                        <div><h6 class="mb-0 text-dark font-weight-bold"><?php echo $u->nama_user ?></h6></div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <p class="mb-2 text-muted-small font-weight-bold">Role Hak Akses</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3" style="background-color: rgba(0,123,255,0.1); color: #007bff;"><i class="fa fa-shield"></i></div>
                                        <div>
                                            <?php if(strtolower($u->role) == "user") { 
                                                echo '<span class="badge badge-success px-3 py-2 rounded-pill font-weight-bold">User</span>';
                                            } else if(strtolower($u->role) == "admin") { 
                                                echo '<span class="badge badge-primary px-3 py-2 rounded-pill font-weight-bold">Admin</span>';
                                            } ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <p class="mb-2 text-muted-small font-weight-bold">Jenis Kelamin</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3" style="background-color: rgba(230,38,124,0.1); color: #e6267c;"><i class="fa fa-venus-mars"></i></div>
                                        <div>
                                            <h6 class="mb-0 text-dark font-weight-bold">
                                                <?php 
                                                    if ($u->jenis_kelamin == 'L') { echo 'Laki-Laki'; }
                                                    else if ($u->jenis_kelamin == 'P') { echo 'Perempuan'; } 
                                                ?>
                                            </h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <p class="mb-2 text-muted-small font-weight-bold">Email Sistem</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3" style="background-color: rgba(255,193,7,0.1); color: #ffc107;"><i class="fa fa-envelope-o"></i></div>
                                        <div class="text-truncate"><h6 class="mb-0 text-dark font-weight-bold text-break"><?= $u->email ?></h6></div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4 mb-md-0">
                                    <p class="mb-2 text-muted-small font-weight-bold">Pekerjaan</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3" style="background-color: rgba(111,66,193,0.1); color: #6f42c1;"><i class="fa fa-briefcase"></i></div>
                                        <div><h6 class="mb-0 text-dark font-weight-bold"><?php echo $u->pekerjaan ?></h6></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <p class="mb-2 text-muted-small font-weight-bold">Tanggal Lahir</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3" style="background-color: rgba(23,162,184,0.1); color: #17a2b8;"><i class="fa fa-calendar"></i></div>
                                        <div><h6 class="mb-0 text-dark font-weight-bold"><?= date('d F Y', strtotime($u->tgl_lahir)) ?></h6></div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-4" style="border-top: 1px dashed #e9ecef;">
                            
                            <div class="row">
                                <div class="col-12">
                                    <p class="mb-2 text-muted-small font-weight-bold">Username Akses</p>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-shape mr-3" style="background-color: rgba(74,85,104,0.1); color: #4a5568;"><i class="fa fa-at"></i></div>
                                        <div><h6 class="mb-0 text-dark font-weight-bolder">@<?= $u->username ?></h6></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>     
                </div>

                <div class="col-xl-4 col-lg-5 mb-4">
                    <div class="card shadow-smooth border-0 text-center h-100 bg-white">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center py-5">
                            <div class="avatar-container mb-3">
                                <div class="avatar-wrapper rounded-circle shadow-sm">
                                    <img src="<?php 
                                        if(empty($u->foto_profile)){
                                            echo base_url('assets/template/admin/images/app/avatar_default.svg');
                                        } else {
                                            echo base_url('assets/image/profile/'.$u->foto_profile);
                                        }
                                    ?>" id="gambar_load" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </div>
                            
                            <h5 class="font-weight-bold mb-1 text-dark"><?= $u->nama_user ?></h5>
                            <p class="text-muted small mb-4"><i class="fa fa-circle text-success mr-1"></i> Aktif Sebagai <?= ucfirst($u->role) ?></p>
                            
                            <div class="w-100 px-3">
                                <button type="button" class="btn btn-primary btn-block btn-sm mb-2 rounded-pill shadow-sm py-2 font-weight-bold" data-toggle="modal" data-target="#exampleModal2">
                                    <i class="fa fa-edit mr-2"></i> Edit Data Profil
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-block btn-sm rounded-pill py-2 font-weight-bold" data-toggle="modal" data-target="#exampleModalCenter">
                                    <i class="fa fa-camera mr-2"></i> Ubah Foto Profil
                                </button>
                            </div>
                       </div>
                    </div>
                </div>
            </div>
        <?php } ?> 
    </div>
</div>

<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-0 py-3 align-items-center">
                <h5 class="modal-title font-weight-bold text-dark" id="exampleModalLongTitle"><i class="fa fa-camera mr-2 text-muted"></i>Ubah Foto Profil</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php foreach($user as $u) { ?>
                <form action="<?php echo base_url('Profile/update_foto')?>" method="post" enctype="multipart/form-data">
                    <div class="modal-body py-4">
                        <input type="text" name="id_akun" value="<?php echo $u->id_akun ?>" hidden> 
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark mb-1">Pilih File Foto Baru</label>
                            <p class="text-muted small mb-3">Maksimal file berukuran 2MB dengan format JPEG, JPG, atau PNG.</p>
                            <div class="custom-file">
                                <input type="file" class="form-control p-2 border rounded" name="foto_profile" accept=".jpg,.jpeg,.png" required style="height:auto;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-link text-muted font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm font-weight-bold">Simpan Foto</button>
                    </div> 
                </form>
            <?php } ?>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered shadow-lg" role="document">
        <div class="modal-content border-0">
            <div class="modal-header bg-light border-0 py-3 align-items-center">
                <h5 class="modal-title font-weight-bold text-dark" id="exampleModalLabel"><i class="fa fa-edit mr-2 text-muted"></i>Edit Formulir Data Profil</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php foreach($user as $u) { ?>
                <form role="form" action="<?php echo site_url('Profile/UpdateAkun') ?>" method="post">
                    <div class="modal-body px-4 py-4">
                        <input type="text" name="id_akun" value="<?php echo $u->id_akun ?>" hidden> 
                        <input type="hidden" name="role" value="<?php echo $u->role ?>">

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-user"></i></span></div>
                                <input type="text" class="form-control" name="nama_user" value="<?php echo $u->nama_user ?>" required>
                            </div>
                        </div>

                        <div class="row">    
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Username <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-at"></i></span></div>
                                        <input type="text" class="form-control" name="username" value="<?php echo $u->username ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Password Baru <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                        <input type="password" class="form-control" name="password" id="password" value="<?php echo md5($u->password) ?>" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <div class="mt-2">
                                        <div class="custom-control custom-radio custom-control-inline mr-4">
                                            <input type="radio" id="jk_l" name="jenis_kelamin" value="L" <?php if($u->jenis_kelamin=='L') echo 'checked'?> class="custom-control-input">
                                            <label class="custom-control-label text-dark font-weight-normal" for="jk_l">Laki-Laki</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="jk_p" name="jenis_kelamin" value="P" <?php if($u->jenis_kelamin=='P') echo 'checked'?> class="custom-control-input">
                                            <label class="custom-control-label text-dark font-weight-normal" for="jk_p">Perempuan</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Ketik Ulang Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-key"></i></span></div>
                                        <input type="password" class="form-control" name="repass" id="repass" onkeyup="validate()" required>
                                    </div>
                                    <div id="confirm-message2" class="mt-2 small font-weight-bold"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Pekerjaan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-briefcase"></i></span></div>
                                        <input type="text" class="form-control" name="pekerjaan" value="<?php echo $u->pekerjaan ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                                        <input class="form-control" id="tanggal_lahir" type="date" name="tanggal_lahir" value="<?php echo $u->tgl_lahir ?>" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark">Email Sistem <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-envelope"></i></span></div>
                                <input type="email" class="form-control" name="email" value="<?php echo $u->email ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-link text-muted font-weight-bold" data-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm font-weight-bold" id="btn-submit" name="tambah" value="Simpan Perubahan">
                    </div>
                </form>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    function validate(){
        var password = document.getElementById('password');
        var confirm  = document.getElementById('repass');
        const btnsubmit = document.getElementById("btn-submit"); 
        var message = document.getElementById('confirm-message2');
        
        var good_color = "#28a745";
        var bad_color  = "#dc3545";
        
        if(password.value == confirm.value){
            confirm.style.borderColor = good_color;
            message.style.color = good_color;
            message.innerHTML = "<i class='fa fa-check-circle mr-1'></i> Kata sandi sesuai!";
            btnsubmit.removeAttribute("disabled");
        } else {
            confirm.style.borderColor = bad_color;
            message.style.color = bad_color;
            message.innerHTML = "<i class='fa fa-times-circle mr-1'></i> Kata sandi tidak cocok!";
            btnsubmit.setAttribute("disabled", "disabled");
        }
    }  
</script>

<script>
    document.getElementsByName('tanggal_lahir')[0].addEventListener('change', function() {
        var today = new Date();
        var minimumAge = 17;
        var inputDate = new Date(this.value);
        var age = (today.getFullYear() - inputDate.getFullYear()) - (today.getMonth() < inputDate.getMonth() || (today.getMonth() == inputDate.getMonth() && today.getDate() < inputDate.getDate()) ? 1 : 0);

        if (age < minimumAge) {
            alert('Pendaftaran gagal: Usia minimum pengguna adalah 17 tahun.');
            this.value = '';
        }
    });   
</script>