<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Buat Password Baru</title>

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

</style>

</head>

<body>

<div class="card">

<a
href="{{ route('forgot.password') }}"
class="back">

<i class="fa-solid fa-chevron-left"></i>

</a>

<img
src="{{ asset('/logo/logo.png') }}"
class="logo">

<div class="title">

Aplikasi Manajemen Surat

</div>

<div class="subtitle">

Pengadilan Agama Bengkalis

</div>

<div class="divider"></div>

<div class="icon">

<i class="fa-solid fa-key"></i>

</div>

<h2>

Buat Password Baru

</h2>

<p class="desc">

Buat password baru yang kuat dan mudah Anda ingat.

</p>

@if ($errors->any())

<div class="alert error">

{{ $errors->first() }}

</div>

@endif

<form
method="POST"
action="{{ route('password.reset') }}">

@csrf

<div class="form-group">

<label>

Password Baru

</label>

<div class="input-box">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="password"
name="password"
placeholder="Masukkan password baru"
required>

<i
class="fa-regular fa-eye eye"
onclick="togglePassword('password',this)">
</i>

</div>

</div>

<div class="form-group">

<label>

Konfirmasi Password

</label>

<div class="input-box">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="password_confirmation"
name="password_confirmation"
placeholder="Konfirmasi password baru"
required>

<i
class="fa-regular fa-eye eye"
onclick="togglePassword('password_confirmation',this)">
</i>

</div>

</div>

<button type="submit">

<i class="fa-solid fa-check"></i>

Simpan Password Baru

</button>

</form>

<a
href="/"
class="back-login">

Kembali ke halaman login

</a>

</div>

<script>

function togglePassword(id,icon){

const input=document.getElementById(id);

if(input.type==="password"){

input.type="text";

icon.classList.remove("fa-eye");

icon.classList.add("fa-eye-slash");

}else{

input.type="password";

icon.classList.remove("fa-eye-slash");

icon.classList.add("fa-eye");

}

}

</script>

</body>

</html>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(180deg,#24398d,#b8c3ff);

    padding:20px;

}

.card{

    width:430px;

    background:white;

    border-radius:18px;

    padding:35px;

    box-shadow:0 20px 45px rgba(0,0,0,.15);

    position:relative;

    text-align:center;

}

.back{

    position:absolute;

    top:20px;

    left:20px;

    width:38px;

    height:38px;

    border-radius:10px;

    border:1px solid #ececec;

    display:flex;

    justify-content:center;

    align-items:center;

    color:#777;

    text-decoration:none;

    transition:.3s;

}

.back:hover{

    background:#f7f7f7;

}

.logo{

    width:60px;

    margin-bottom:12px;

}

.title{

    color:#24398d;

    font-size:22px;

    font-weight:700;

}

.subtitle{

    margin-top:4px;

    color:#6878b3;

    font-size:13px;

}

.divider{

    width:170px;

    height:2px;

    background:#ececec;

    margin:22px auto;

    position:relative;

}

.divider::after{

    content:"";

    width:10px;

    height:10px;

    background:#d9d9d9;

    border-radius:50%;

    position:absolute;

    left:50%;

    top:-4px;

    transform:translateX(-50%);

}

.icon{

    width:60px;

    height:60px;

    border-radius:50%;

    background:#eef3ff;

    display:flex;

    justify-content:center;

    align-items:center;

    margin:auto;

    margin-bottom:18px;

}

.icon i{

    color:#24398d;

    font-size:22px;

}

h2{

    color:#24398d;

    font-size:28px;

    margin-bottom:8px;

}

.desc{

    color:#666;

    font-size:14px;

    line-height:24px;

    margin-bottom:28px;

}

.form-group{

    text-align:left;

    margin-bottom:18px;

}

.form-group label{

    display:block;

    font-size:13px;

    font-weight:600;

    color:#444;

    margin-bottom:8px;

}

.input-box{

    display:flex;

    align-items:center;

    height:52px;

    border:1px solid #dcdcdc;

    border-radius:10px;

    padding:0 15px;

    transition:.3s;

}

.input-box:hover{

    border-color:#3366ff;

}

.input-box:focus-within{

    border-color:#3366ff;

    box-shadow:0 0 10px rgba(51,102,255,.12);

}

.input-box i:first-child{

    color:#8b94ba;

    margin-right:12px;

}

.input-box input{

    flex:1;

    border:none;

    outline:none;

    font-size:14px;

    background:none;

}

.eye{

    cursor:pointer;

    color:#999;

    transition:.3s;

}

.eye:hover{

    color:#3366ff;

}

button{

    width:100%;

    height:50px;

    border:none;

    border-radius:10px;

    background:#24398d;

    color:white;

    font-size:15px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

    margin-top:8px;

}

button:hover{

    background:#162b77;

    transform:translateY(-2px);

    box-shadow:0 10px 18px rgba(36,57,141,.25);

}

button i{

    margin-right:8px;

}

.back-login{

    display:inline-block;

    margin-top:25px;

    color:#3366ff;

    text-decoration:none;

    font-size:14px;

    font-weight:500;

}

.back-login:hover{

    color:#24398d;

}

.alert{

    padding:12px;

    border-radius:10px;

    margin-bottom:20px;

    font-size:14px;

}

.error{

    background:#ffeaea;

    color:#d90429;

}

.success{

    background:#e8fff1;

    color:#198754;

}

@media(max-width:500px){

    .card{

        width:100%;

        padding:28px 22px;

    }

    .title{

        font-size:20px;

    }

    h2{

        font-size:24px;

    }

} 

<style>