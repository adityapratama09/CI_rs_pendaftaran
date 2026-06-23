<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth';
$route['logout'] = 'auth/logout';

$route['admin/dashboard'] = 'admin/dashboard';

$route['admin/pendaftaran'] = 'admin/pendaftaran';
$route['admin/pendaftaran/setujui/(:num)'] = 'admin/setujui/$1';
$route['admin/pendaftaran/tolak/(:num)'] = 'admin/tolak/$1';
$route['admin/jadwal'] = 'admin/jadwal';

$route['register'] = 'auth/register';
$route['auth/proses_register'] = 'auth/proses_register';

$route['pasien/dashboard'] = 'pasien/dashboard';
$route['pasien/daftar'] = 'pasien/daftar';
$route['pasien/simpan_pendaftaran'] = 'pasien/simpan_pendaftaran';

$route['admin/pasien'] = 'admin/pasien';
$route['admin/pasien/tambah'] = 'admin/tambah_pasien';
$route['admin/pasien/simpan'] = 'admin/simpan_pasien';
$route['admin/pasien/edit/(:num)'] = 'admin/edit_pasien/$1';
$route['admin/pasien/update/(:num)'] = 'admin/update_pasien/$1';
$route['admin/pasien/hapus/(:num)'] = 'admin/hapus_pasien/$1';

$route['admin/laporan'] = 'admin/laporan';
$route['admin/laporan/csv'] = 'admin/laporan_csv';
$route['admin/laporan/pdf'] = 'admin/laporan_pdf';

$route['admin/search'] = 'admin/search';

$route['pasien/profil'] = 'pasien/profil';
$route['pasien/update_profil'] = 'pasien/update_profil';
$route['pasien/ganti_password'] = 'pasien/ganti_password';