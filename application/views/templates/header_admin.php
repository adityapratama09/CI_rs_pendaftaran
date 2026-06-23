<?php
$nama = $this->session->userdata('nama_lengkap');
$inisial = strtoupper(substr($nama,0,1));
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= $title ?? 'Dashboard'; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:'Inter',sans-serif;
background:#f4f7fc;
}

/* ================= MAIN ================= */

.main-content{
margin-left:280px;
min-height:100vh;
}

/* ================= HEADER ================= */

.topbar{

margin:20px;
padding:30px 35px;

background:white;

border-radius:28px;

display:flex;
justify-content:space-between;
align-items:flex-start;

position:relative;
overflow:hidden;

box-shadow:
0 10px 30px rgba(15,23,42,.06);
}

/* Background Gedung */

.topbar::after{

content:'';

position:absolute;

right:0;
bottom:0;

width:430px;
height:100%;

background:url('https://cdn-icons-png.flaticon.com/512/4320/4320371.png');

background-repeat:no-repeat;
background-position:right bottom;
background-size:contain;

opacity:.15;
}

/* LEFT */

.header-left{
position:relative;
z-index:2;
}

.menu-toggle{

width:42px;
height:42px;

border-radius:12px;

background:#f1f5f9;

display:flex;
align-items:center;
justify-content:center;

margin-bottom:20px;

font-size:20px;
color:#475569;
}

.header-title{

font-size:18px;
color:#64748b;
margin-bottom:5px;
}

.header-main{

font-size:42px;
font-weight:800;

color:#1e293b;

line-height:1.1;
}

.header-sub{

margin-top:8px;

font-size:15px;

color:#64748b;
}

.header-line{

width:70px;
height:4px;

background:#2563eb;

border-radius:30px;

margin-top:18px;
}

/* RIGHT */

.header-right{

display:flex;
align-items:center;
gap:15px;

position:relative;
z-index:2;
}

/* SEARCH */

.search-box{

width:260px;

background:#f8fafc;

border-radius:16px;

padding:12px 15px;

display:flex;
align-items:center;
gap:10px;
}

.search-box i{
color:#94a3b8;
}

.search-box input{

border:none;
background:none;

outline:none;

width:100%;

font-size:14px;
}

/* NOTIF */

.notif-btn{

width:48px;
height:48px;

border:none;

border-radius:15px;

background:#f8fafc;

position:relative;
}

.notif-btn i{
color:#64748b;
}

.notif-btn::after{

content:'';

width:10px;
height:10px;

background:#2563eb;

border-radius:50%;

position:absolute;

right:12px;
top:10px;
}

/* PROFILE */

.profile-admin{

display:flex;
align-items:center;
gap:12px;
}

.profile-info{
text-align:right;
}

.profile-name{

font-size:15px;
font-weight:700;

color:#1e293b;
}

.profile-role{

font-size:12px;
color:#94a3b8;
}

/* AVATAR */

.avatar-admin{

width:52px;
height:52px;

border-radius:50%;

background:linear-gradient(
135deg,
#3b82f6,
#2563eb
);

display:flex;
align-items:center;
justify-content:center;

color:white;

font-weight:800;
font-size:18px;

box-shadow:
0 10px 20px rgba(37,99,235,.25);
}

/* CONTENT */

.content-wrapper{
padding:0 20px 30px;
}

/* CARD */

.card{

border:none;

border-radius:24px;

box-shadow:
0 8px 25px rgba(15,23,42,.05);
}

/* RESPONSIVE */

@media(max-width:991px){

.main-content{
margin-left:0;
}

.topbar{

flex-direction:column;
gap:25px;

padding:25px;
}

.header-main{
font-size:30px;
}

.search-box{
width:100%;
}

.header-right{
width:100%;
flex-wrap:wrap;
}

.topbar::after{
display:none;
}

}

</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

<?php $this->load->view('templates/sidebar_admin'); ?>

<div class="main-content">

<header class="topbar">

<div class="header-left">

<div class="menu-toggle">
<i class="bi bi-list"></i>
</div>

<div class="header-title">
<?= $title ?? 'Dashboard'; ?>
</div>

<div class="header-main">
Selamat Datang, Administrator
</div>

<div class="header-sub">
Sistem Informasi Pendaftaran Rumah Sakit
</div>

<div class="header-line"></div>

</div>

<div class="header-right">

<form action="<?= base_url('admin/search'); ?>" method="get" class="search-box">

    <i class="bi bi-search"></i>

    <input
        type="text"
        name="keyword"
        placeholder="Cari pasien, dokter, jadwal..."
        required
    >

</form>

<button class="notif-btn">
<i class="bi bi-bell-fill"></i>
</button>

<div class="profile-admin">

<div class="profile-info">

<div class="profile-name">
<?= html_escape($nama); ?>
</div>

<div class="profile-role">
Administrator
</div>

</div>

<div class="avatar-admin">
<?= $inisial ?>
</div>

</div>

</div>

</header>

<div class="content-wrapper">