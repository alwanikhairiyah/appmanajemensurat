<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Manajemen Surat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

:root{
    --primary-color:#2c2c88;
    --primary-gradient:linear-gradient(to bottom,#2c2c88,#a6a6d6);
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:var(--primary-gradient);
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

.login-box{
    width:100%;
    max-width:430px;
    background:#fff;
    border-radius:20px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    text-align:center;
}

.login-box img{
    height:90px;
    margin:20px 0;
}

.login-box h2{
    color:#2c2c88;
    margin-bottom:10px;
}

.login-box h3{
    color:#2c2c88;
    font-weight:500;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:14px;
    margin-top:15px;
    border:1px solid #d9d9d9;
    border-radius:10px;
    outline:none;
    font-size:15px;
    transition:.3s;
}

input:focus{
    border-color:#2c2c88;
    box-shadow:0 0 8px rgba(44,44,136,.2);
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#2c2c88;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
    margin-top:15px;
}

button:hover{
    background:#1d1d6b;
}

.register-btn{
    display:block;
    margin-top:15px;
    width:100%;
    background:#28a745;
    color:white;
    text-decoration:none;
    padding:14px;
    border-radius:10px;
    font-weight:bold;
    transition:.3s;
}

.register-btn:hover{
    background:#218838;
}

.forgot-password{
    text-align:right;
    margin-top:10px;
}

.forgot-password a{
    color:#2563eb;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}

.forgot-password a:hover{
    text-decoration:underline;
}

.success-message{
    background:#e8fff0;
    color:#198754;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}

.error-message{
    background:#ffe6e6;
    color:#cc0000;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}

/* ==========================
   RESPONSIVE LOGIN
========================== */

@media (max-width:768px){

body{
    padding:20px;
    align-items:center;
}

.login-box{
    max-width:100%;
    padding:30px 25px;
    border-radius:18px;
}

.login-box img{
    height:75px;
    margin:15px 0;
}

.login-box h2{
    font-size:24px;
}

.login-box h3{
    font-size:16px;
    margin-bottom:15px;
}

input{
    padding:13px;
    font-size:14px;
}

button,
.register-btn{
    padding:13px;
    font-size:15px;
}

.forgot-password a{
    font-size:13px;
}

}

/* ==========================
   MOBILE KECIL
========================== */

@media (max-width:480px){

body{
    padding:15px;
}

.login-box{
    padding:25px 18px;
}

.login-box img{
    height:65px;
}

.login-box h2{
    font-size:20px;
}

.login-box h3{
    font-size:14px;
}

input{
    padding:12px;
    font-size:14px;
}

button,
.register-btn{
    padding:12px;
    font-size:14px;
}

}

</style>

</head>

<body>

<div class="login-box">

    <h2>Aplikasi Manajemen Surat</h2>
    <h3>Silakan melakukan pengajuan surat</h3>

    <img src="{{ asset('/logo/logo.png') }}" alt="Logo">

    <h3>Pengadilan Agama Bengkalis</h3>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <input
            type="text"
            name="username"
            placeholder="Masukkan Username"
            required>

        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required>

        <div class="forgot-password">
            <a href="{{ route('forgot.password') }}">
                Lupa Password?
            </a>
        </div>

        <button type="submit">
            Login
        </button>

    </form>

    <a href="/register" class="register-btn">
        Buat Akun Pemohon
    </a>

</div>

</body>
</html>