<?php
$role = $this->session->userdata('role');
$menu = $this->uri->segment(2);
$title = isset($title) ? $title : 'Dashboard';
$nama = $this->session->userdata('nama_lengkap');
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= html_escape($title); ?> - RS Online</title>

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
background:#0b1220;
overflow-x:hidden;
color:#e2e8f0;
}

/* ================= SIDEBAR ================= */

.sidebar{
position:fixed;
left:0;
top:0;
width:280px;
height:100vh;
background:linear-gradient(180deg,#0f172a,#1e293b);
padding:25px;
z-index:1000;
border-right:1px solid rgba(255,255,255,.05);
}

.sidebar-brand{
display:flex;
align-items:center;
gap:15px;
padding-bottom:25px;
border-bottom:1px solid rgba(255,255,255,.08);
margin-bottom:25px;
}

.brand-icon{
width:65px;
height:65px;
border-radius:20px;
background:linear-gradient(135deg,#0ea5e9,#2563eb);
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:30px;
box-shadow:0 10px 25px rgba(37,99,235,.35);
}

.sidebar-brand h5{
margin:0;
font-weight:800;
font-size:20px;
color:#fff;
}

.sidebar-brand small{
color:#94a3b8;
}

.sidebar-menu{
display:flex;
flex-direction:column;
gap:8px;
}

.sidebar-menu a{
text-decoration:none;
display:flex;
align-items:center;
gap:14px;
padding:15px 18px;
border-radius:16px;
font-weight:600;
color:#cbd5e1;
transition:.3s;
}

.sidebar-menu a:hover{
background:rgba(255,255,255,.06);
color:#fff;
}

.sidebar-menu a.active{
background:linear-gradient(135deg,#0ea5e9,#2563eb);
color:white;
box-shadow:0 10px 25px rgba(37,99,235,.35);
}

/* ================= MAIN AREA ================= */

.main-area{
margin-left:280px;
width:calc(100% - 280px);
background:#0b1220;
min-height:100vh;
}

/* ================= HEADER ================= */

.top-header{
margin:20px;
padding:28px 35px;
background:linear-gradient(180deg,#0f172a,#1e293b);
border-radius:28px;
display:flex;
justify-content:space-between;
align-items:center;
position:relative;
overflow:visible;
box-shadow:0 10px 30px rgba(0,0,0,.35);
border:1px solid rgba(255,255,255,.05);
}

.top-header::after{
content:'';
position:absolute;
right:0;
bottom:0;
width:350px;
height:100%;
background:url('https://cdn-icons-png.flaticon.com/512/4320/4320371.png');
background-repeat:no-repeat;
background-position:right bottom;
background-size:contain;
opacity:.08;
pointer-events:none;
}

.page-title{
position:relative;
z-index:2;
}

.page-title h4{
font-size:36px;
font-weight:800;
margin-bottom:5px;
color:#fff;
}

.page-title small{
font-size:14px;
color:#94a3b8;
}

/* ================= PROFILE DROPDOWN (MANUAL) ================= */

.profile-box{
position:relative;
z-index:9999;
}

.profile-btn{
display:flex;
align-items:center;
gap:15px;
background:transparent;
border:none;
padding:0;
cursor:pointer;
}

.profile-btn:hover .user-avatar{
transform:scale(1.05);
}

.profile-info{
text-align:right;
}

.profile-info .name{
font-weight:700;
font-size:15px;
color:#fff;
}

.profile-info .role{
font-size:12px;
color:#94a3b8;
}

.user-avatar{
width:58px;
height:58px;
border-radius:18px;
background:linear-gradient(135deg,#0ea5e9,#2563eb);
display:flex;
align-items:center;
justify-content:center;
color:white;
font-weight:800;
font-size:20px;
box-shadow:0 12px 25px rgba(37,99,235,.35);
transition:transform 0.3s ease;
cursor:pointer;
}

/* ===== DROPDOWN MENU MANUAL ===== */
.profile-dropdown{
position:absolute;
top:calc(100% + 12px);
right:0;
background:#1e293b;
border:1px solid rgba(255,255,255,.06);
border-radius:16px;
padding:8px;
min-width:200px;
box-shadow:0 20px 60px rgba(0,0,0,.6);
opacity:0;
visibility:hidden;
transform:translateY(-10px) scale(0.95);
transition:all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
z-index:99999;
}

.profile-dropdown.show{
opacity:1;
visibility:visible;
transform:translateY(0) scale(1);
}

.profile-dropdown .dropdown-item{
display:flex;
align-items:center;
gap:10px;
padding:10px 16px;
border-radius:12px;
color:#e2e8f0;
font-weight:500;
font-size:14px;
text-decoration:none;
transition:all 0.3s ease;
}

.profile-dropdown .dropdown-item i{
font-size:18px;
color:#94a3b8;
}

.profile-dropdown .dropdown-item:hover{
background:rgba(14,165,233,0.1);
color:#0ea5e9;
}

.profile-dropdown .dropdown-item:hover i{
color:#0ea5e9;
}

.profile-dropdown .dropdown-item.text-danger:hover{
background:rgba(239,68,68,0.1);
color:#ef4444;
}

.profile-dropdown .dropdown-item.text-danger:hover i{
color:#ef4444;
}

.profile-dropdown .dropdown-divider{
border-color:rgba(255,255,255,.06);
margin:6px 0;
}

/* ================= CONTENT ================= */

.content-area{
padding:0 20px 30px;
position:relative;
z-index:1;
}

/* CARD */

.card{
border:none;
border-radius:24px;
background:#111827;
box-shadow:0 10px 30px rgba(0,0,0,.3);
color:#e2e8f0;
}

/* BUTTON */

.btn-primary{
background:linear-gradient(135deg,#0ea5e9,#2563eb);
border:none;
}

.btn-primary:hover{
background:#2563eb;
}

/* ================= RESPONSIVE ================= */

@media(max-width:991px){
.sidebar{display:none;}
.main-area{margin-left:0;width:100%;}
.top-header{
margin:15px;
padding:25px;
flex-direction:column;
gap:20px;
}
.page-title h4{font-size:28px;}
.top-header::after{display:none;}
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="sidebar">

<div class="sidebar-brand">
<div class="brand-icon">
<i class="bi bi-heart-pulse-fill"></i>
</div>

<div>
<h5>MediCare+</h5>
<small>Portal Pasien</small>
</div>
</div>

<div class="sidebar-menu">

<a href="<?= base_url('pasien/dashboard'); ?>" class="<?= ($menu=='dashboard') ? 'active' : ''; ?>">
<i class="bi bi-grid"></i> Dashboard
</a>

<a href="<?= base_url('pasien/daftar'); ?>" class="<?= ($menu=='pendaftaran' || $menu=='daftar') ? 'active' : ''; ?>">
<i class="bi bi-clipboard2-pulse"></i> Daftar Berobat
</a>

</div>

</div>

<div class="main-area">

<header class="top-header">

<div class="page-title">
<h4><?= html_escape($title); ?></h4>
<small>Pelayanan Rumah Sakit Online</small>
</div>

<!-- ===== PROFILE DROPDOWN (PAKAI JS MANUAL) ===== -->
<div class="profile-box">
    <button class="profile-btn" id="profileBtn" type="button">
        <div class="profile-info">
            <div class="name"><?= html_escape($nama); ?></div>
            <div class="role">Pasien</div>
        </div>
        <div class="user-avatar">
            <?= $inisial ?>
        </div>
    </button>

    <div class="profile-dropdown" id="profileDropdown">
        <a class="dropdown-item" href="<?= base_url('pasien/profil'); ?>">
            <i class="bi bi-person"></i> Profile
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item text-danger" href="<?= base_url('logout'); ?>">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

</header>

<main class="content-area">

<!-- ===== JAVASCRIPT UNTUK DROPDOWN ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');
    let isOpen = false;

    // Toggle dropdown saat tombol diklik
    profileBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        isOpen = !isOpen;
        if (isOpen) {
            profileDropdown.classList.add('show');
        } else {
            profileDropdown.classList.remove('show');
        }
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
            profileDropdown.classList.remove('show');
            isOpen = false;
        }
    });

    // Tutup dropdown saat scroll
    window.addEventListener('scroll', function() {
        if (isOpen) {
            profileDropdown.classList.remove('show');
            isOpen = false;
        }
    });
});
</script>