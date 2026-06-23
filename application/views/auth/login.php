```php
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login - MediCare+</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
}

html,
body{
width:100%;
min-height:100%;
overflow-x:hidden;
overflow-y:auto;
}

body{
font-family:'Inter',sans-serif;
background:linear-gradient(
135deg,
#0f172a,
#1e3a8a,
#2563eb
);
}

/* CONTAINER */

.login-container{
min-height:100vh;
}

/* LEFT SIDE */

.left-side{
padding:60px;
color:white;
display:flex;
flex-direction:column;
justify-content:center;
}

/* LOGO */

.logo-rs{
width:100px;
height:100px;
border-radius:28px;
background:linear-gradient(135deg,#0ea5e9,#2563eb);
display:flex;
align-items:center;
justify-content:center;
margin-bottom:25px;
box-shadow:0 20px 40px rgba(37,99,235,.3);
}

.logo-inner{
width:58px;
height:58px;
background:white;
border-radius:16px;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
font-weight:800;
color:#2563eb;
}

.left-title{
font-size:60px;
font-weight:800;
line-height:1;
margin-bottom:10px;
}

.left-sub{
font-size:18px;
opacity:.9;
max-width:550px;
}

.hospital-image{
width:100%;
max-width:520px;
margin-top:40px;
}

/* LOGIN CARD */

.login-wrapper{
display:flex;
justify-content:center;
align-items:center;
padding:30px;
}

.login-card{
width:100%;
max-width:460px;
background:white;
padding:45px;
border-radius:30px;
box-shadow:0 20px 60px rgba(0,0,0,.15);
}

.login-title{
font-size:32px;
font-weight:800;
color:#0f172a;
}

.login-sub{
color:#64748b;
margin-top:8px;
}

.form-label{
font-weight:600;
}

.input-group-text{
background:#f8fafc;
border-right:none;
}

.form-control{
height:55px;
border-left:none;
}

.form-control:focus{
box-shadow:none;
}

.btn-login{
height:58px;
border:none;
font-weight:700;
border-radius:16px;
background:linear-gradient(
135deg,
#0ea5e9,
#2563eb
);
}

.btn-login:hover{
transform:translateY(-2px);
}

.register-link{
font-weight:700;
text-decoration:none;
color:#2563eb;
}

/* MOBILE */

@media(max-width:991px){

.left-side{
display:none;
}

.login-wrapper{
min-height:100vh;
padding:20px;
}

.login-card{
padding:35px 25px;
}

}

</style>

</head>
<body>

<div class="container-fluid">

<div class="row login-container">

<div class="col-lg-7 left-side">

<div class="logo-rs">

<div class="logo-inner">
<i class="bi bi-plus-lg"></i>
</div>

</div>

<h1 class="left-title">
MediCare+
</h1>

<h4 style="font-weight:600;">
Hospital Management System
</h4>

<p class="left-sub mt-3">
Sistem Informasi Pendaftaran Rumah Sakit modern yang memudahkan proses registrasi pasien, pengelolaan jadwal dokter, dan administrasi rumah sakit secara digital.
</p>

<img
src="https://cdn-icons-png.flaticon.com/512/4320/4320371.png"
class="hospital-image"
alt="Hospital">

</div>

<div class="col-lg-5 login-wrapper">

<div class="login-card">

<div class="text-center mb-4">

<h2 class="login-title">
Login Sistem
</h2>

<p class="login-sub">
Masukkan akun Anda untuk melanjutkan
</p>

</div>

<form method="post" action="<?= base_url('auth/proses_login'); ?>">

<div class="mb-3">

<label class="form-label">
Username
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-person-fill"></i>
</span>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan username"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">
Password
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-lock-fill"></i>
</span>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>

</div>

<button type="submit" class="btn btn-primary btn-login w-100">
<i class="bi bi-box-arrow-in-right me-2"></i>
Login
</button>

<div class="text-center mt-4">

Belum memiliki akun pasien?

<br>

<a href="<?= base_url('register'); ?>" class="register-link">
Daftar Sekarang
</a>

</div>

</form>

</div>

</div>

</div>

</div>

<?php if($this->session->flashdata('error')): ?>
<script>
Swal.fire({
icon:'error',
title:'Login Gagal',
text:'<?= $this->session->flashdata('error'); ?>'
});
</script>
<?php endif; ?>

</body>
</html>
```
