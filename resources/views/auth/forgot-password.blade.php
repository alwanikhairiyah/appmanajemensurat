<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<title>Lupa Password</title>

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(180deg,#24398d,#b7c2ff);

    padding:30px;

}

.forgot-container{

    width:100%;

    display:flex;

    justify-content:center;

    align-items:center;

}

.forgot-card{

    width:100%;

    max-width:430px;

    background:white;

    border-radius:28px;

    padding:30px;

    box-shadow:0 20px 45px rgba(0,0,0,.15);

    text-align:center;

    animation:fade .5s ease;

}

@keyframes fade{

    from{

        opacity:0;

        transform:translateY(25px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

.logo{
    width:65px;
    margin-bottom:12px;
}

.title{

    color:#23398d;

    font-size:24px;

    font-weight:700;

}

.subtitle{

    margin-top:8px;

    color:#5d6ab3;

    font-size:14px;

}

.divider{

    width:170px;

    height:2px;

    background:#ececec;

    margin:18px auto;

    position:relative;

}

.divider::after{

    content:"";

    width:12px;

    height:12px;

    border-radius:50%;

    background:#d9d9d9;

    position:absolute;

    left:50%;

    top:-5px;

    transform:translateX(-50%);

}

.icon-box{

    width:60px;

    height:60px;

    margin:auto;

    border-radius:50%;

    background:#eef2ff;

    display:flex;

    justify-content:center;

    align-items:center;

    margin-bottom:20px;

}

.icon-box i{

    color:#23398d;

    font-size:24px;

}

.heading{

    font-size:26px;

    color:#23398d;

    margin-bottom:15px;

}

.description{

    color:#666;

    line-height:24px;

    font-size:14px;

    margin-bottom:25px;

}

.form-group{

    text-align:left;

}

.form-group label{

    display:block;

    font-weight:600;

    color:#555;

    margin-bottom:10px;

}

.input-group{

    display:flex;

    align-items:center;

    border:1px solid #d9d9d9;

    border-radius:12px;

    padding:0 18px;

    height:58px;

    transition:.3s;

}

.input-group:hover{

    border-color:#23398d;

}

.input-group:focus-within{

    border-color:#23398d;

    box-shadow:0 0 10px rgba(35,57,141,.15);

}

.input-group i{

    color:#9da4c3;

    font-size:20px;

    margin-right:15px;

}

.input-group input{

    width:100%;

    border:none;

    outline:none;

    font-size:14px;

    background:none;

}

button{

    width:100%;

    height:58px;

    border:none;

    border-radius:12px;

    background:#23398d;

    color:white;

    font-size:17px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

    margin-top:28px;

}

button:hover{

    background:#162b77;

    transform:translateY(-2px);

    box-shadow:0 10px 20px rgba(35,57,141,.25);

}

button i{

    margin-right:8px;

}

.alert{

    padding:14px;

    border-radius:10px;

    margin-bottom:25px;

    font-size:15px;

    font-weight:500;

}

.success{

    background:#e9fff0;

    color:#198754;

}

.error{

    background:#ffeaea;

    color:#d90429;

}

.back-login{

    display:inline-block;

    margin-top:30px;

    text-decoration:none;

    color:#2f5eff;

    font-weight:600;

    transition:.3s;

}

.back-login:hover{

    color:#23398d;

}

@media(max-width:600px){

    .forgot-card{

        padding:35px 25px;

    }

    .title{

        font-size:28px;

    }

    .heading{

        font-size:30px;

    }

    .description{

        font-size:15px;

        line-height:28px;

    }

}

</style>

</head>

<body>

<div class="forgot-container">

<div class="forgot-card">

<img
src="{{ asset('/logo/logo.png') }}"
class="logo">

<h2 class="title">
Aplikasi Manajemen Surat
</h2>

<p class="subtitle">
Pengadilan Agama Bengkalis
</p>

<div class="divider"></div>

<div class="icon-box">

<i class="fa-solid fa-lock"></i>

</div>

<h2 class="heading">
Lupa Password
</h2>

<p class="description">

Masukkan alamat email yang terdaftar.

<br>

Kami akan mengirimkan kode OTP untuk

<br>

mengatur ulang password Anda.

</p>

@if(session('success'))

<div class="alert success">

{{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="alert error">

{{ session('error') }}

</div>

@endif

<form
action="{{ route('forgot.password.send') }}"
method="POST">

@csrf

<div class="form-group">

<label>

Alamat Email

</label>

<div class="input-group">

<i class="fa-regular fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Masukkan alamat email"
required>

</div>

</div>

<button type="submit">

<i class="fa-solid fa-paper-plane"></i>

Kirim Kode OTP

</button>

</form>

<a
href="/"
class="back-login">

← Kembali ke Login

</a>

</div>

</div>

</body>

</html>