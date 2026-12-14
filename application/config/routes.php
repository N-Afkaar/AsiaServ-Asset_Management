<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ==================== ROUTE LOGIN & LOGOUT ====================
$route['login'] = 'Auth/Login';                     // <--- Tambah Auth/
$route['login/ceklogin'] = 'Auth/Login/ceklogin';   // <--- Tambah Auth/
$route['logout'] = 'Auth/Login/logout';             // <--- Tambah Auth/

// ==================== ROUTE DASHBOARD ALL ROLES ====================
$route['admin/dashboard'] = 'Admin/Admin_Dashboard_Controller';
$route['ga/dashboard']    = 'GA/Ga_Dashboard_Controller';
$route['user/dashboard']  = 'User/User_Dashboard_Controller'; 

// ==================== ROUTE MASTER USER ====================
$route['admin/akun/masteruser']                    = 'Admin/Akun/MasterUser/index';
$route['admin/akun/masteruser/index']              = 'Admin/Akun/MasterUser/index';
$route['admin/akun/masteruser/input']              = 'Admin/Akun/MasterUser/input';
$route['admin/akun/masteruser/tambah']             = 'Admin/Akun/MasterUser/tambah';
$route['admin/akun/masteruser/hapus/(:any)']       = 'Admin/Akun/MasterUser/hapus/$1';
$route['admin/akun/masteruser/view_detail/(:any)'] = 'Admin/Akun/MasterUser/view_detail/$1';
$route['admin/akun/masteruser/view_ubah/(:any)']   = 'Admin/Akun/MasterUser/view_ubah/$1';
$route['admin/akun/masteruser/updateAkun']         = 'Admin/Akun/MasterUser/updateAkun';

// ==================== ROUTE LAINNYA ====================
$route['proses-barcode'] = 'Admin/ATK/Atk_Pengambilan_Controller/proses_barcode';
$route['pengambilan'] = 'Admin/ATK/Atk_Pengambilan_Controller/button';
$route['Admin/ATK/ATK_cart_controller/tambah_keranjang'] = 'Admin/ATK/ATK_cart_controller/tambah_keranjang';
$route['Admin/ATK/ATK_cart_controller/hapus_item/(:num)']= 'Admin/ATK/ATK_cart_controller/hapus_item/$1';
$route['Admin/ATK/ATK_cart_controller/checkout']         = 'Admin/ATK/ATK_cart_controller/checkout';
$route['Admin/ATK/Atk_Pengambilan_Controller/tambah'] = 'Admin/ATK/Atk_Pengambilan_Controller/tambah';
$route['Admin/ATK/Atk_Pengambilan_Controller/(:any)'] = 'Admin/ATK/Atk_Pengambilan_Controller/$1';
$route['admin/inventory'] = 'Admin/Inventory/Inventory_Controller/index';
$route['admin/inventory/produk/(:any)'] = 'Admin/Inventory/Inventory_Controller/produk/$1';
$route['admin/inventory/detail/(:num)'] = 'Admin/Inventory/Inventory_Controller/detail/$1';
$route['inventory-dashboard'] = 'Admin/Inventory/Inventory_Controller/dashboard';
$route['rekap/pdf'] = 'Admin/Admin_Dashboard_Controller/export_pdf';