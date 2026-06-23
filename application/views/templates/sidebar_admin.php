<?php
$menu = $this->uri->segment(2);
?>

<style>

.sidebar-admin{
position:fixed;
left:0;
top:0;
width:280px;
height:100vh;

background:linear-gradient(
180deg,
#0f172a,
#1e293b
);

padding:25px;
z-index:1000;

display:flex;
flex-direction:column;

box-shadow:
8px 0 25px rgba(0,0,0,.08);
}

/* LOGO */

.logo-admin{
display:flex;
align-items:center;
gap:15px;

padding-bottom:25px;
margin-bottom:25px;

border-bottom:1px solid rgba(255,255,255,.08);
}

.logo-icon{

width:65px;
height:65px;

border-radius:20px;

background:linear-gradient(
135deg,
#0ea5e9,
#2563eb
);

display:flex;
align-items:center;
justify-content:center;

box-shadow:
0 10px 25px rgba(37,99,235,.35);
}

.logo-icon svg{
width:34px;
height:34px;
fill:white;
}

.logo-title{
color:white;
font-weight:800;
font-size:20px;
margin:0;
}

.logo-subtitle{
color:#94a3b8;
font-size:13px;
}

/* MENU */

.menu-admin{
display:flex;
flex-direction:column;
gap:10px;
}

.menu-admin a{
text-decoration:none;

padding:15px 18px;

border-radius:16px;

color:#cbd5e1;

font-weight:600;

display:flex;
align-items:center;
gap:14px;

transition:.3s;
}

.menu-admin a i{
font-size:18px;
}

.menu-admin a:hover{

background:rgba(255,255,255,.06);

color:white;

transform:translateX(4px);
}

.menu-admin a.active{

background:linear-gradient(
135deg,
#0ea5e9,
#2563eb
);

color:white;

box-shadow:
0 10px 25px rgba(37,99,235,.35);
}

/* LOGOUT */

.logout-admin{
margin-top:auto;
padding-top:20px;
}

.logout-admin a{

background:rgba(239,68,68,.12);

color:#f87171;
}

.logout-admin a:hover{

background:#ef4444;
color:white;
}

</style>

<aside class="sidebar-admin">

<div class="logo-admin">

<div class="logo-icon">

<svg viewBox="0 0 24 24">
<path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-4 10h-2v2h-2v-2H9v-2h2V9h2v2h2v2z"/>
</svg>

</div>

<div>
<h4 class="logo-title">
MediCare+
</h4>

<div class="logo-subtitle">
Hospital Management
</div>
</div>

</div>

<div class="menu-admin">

<a href="<?= base_url('admin/dashboard'); ?>" class="<?= $menu=='dashboard' ? 'active':''; ?>">
<i class="bi bi-grid-fill"></i>
Dashboard
</a>

<a href="<?= base_url('admin/pendaftaran'); ?>" class="<?= $menu=='pendaftaran' ? 'active':''; ?>">
<i class="bi bi-clipboard2-pulse-fill"></i>
Pendaftaran
</a>

<a href="<?= base_url('admin/jadwal'); ?>" class="<?= $menu=='jadwal' ? 'active':''; ?>">
<i class="bi bi-calendar2-week-fill"></i>
Jadwal Pasien
</a>

<a href="<?= base_url('admin/pasien'); ?>" class="<?= $menu=='pasien' ? 'active':''; ?>">
<i class="bi bi-people-fill"></i>
Data Pasien
</a>

<a href="<?= base_url('admin/laporan'); ?>" class="<?= $menu=='laporan' ? 'active':''; ?>">
<i class="bi bi-bar-chart-fill"></i>
Laporan
</a>

<div class="logout-admin">

<a href="<?= base_url('logout'); ?>">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

</div>

</aside>