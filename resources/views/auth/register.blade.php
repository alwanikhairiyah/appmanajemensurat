<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Manajemen Surat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    :root {
        --primary-color: #2c2c88;
        --primary-gradient: linear-gradient(to bottom, #2c2c88, #a6a6d6);
    }

    * {
        box-sizing: border-box;
    }

    body {
    background: var(--primary-gradient);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

    .register-box {
        background: #fff;
        padding: 40px 35px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 450px;
        text-align: center;
    }

    .register-box img {
        height: 80px;
        margin-bottom: 15px;
    }

    h2 {
        color: #2c2c88;
        margin-bottom: 5px;
    }

    h3 {
        color: #555;
        font-weight: normal;
        margin-bottom: 20px;
    }

    input {
        width: 100%;
        padding: 14px;
        margin-bottom: 12px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 15px;
    }

    button {
        width: 100%;
        padding: 14px;
        background: #2c2c88;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background: #1d1d6b;
    }

    .login-link {
        margin-top: 15px;
    }

    .login-link a {
        color: #2c2c88;
        text-decoration: none;
        font-weight: bold;
    }

    .error {
        background: #ffe6e6;
        color: #cc0000;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
    }

    /* ===========================
   TABLET
=========================== */

@media (max-width:768px){

.register-box{
    width:100%;
    max-width:450px;
    padding:30px 25px;
}

.register-box img{
    height:70px;
}

h2{
    font-size:28px;
}

h3{
    font-size:16px;
}

input{
    padding:13px;
    font-size:14px;
}

button{
    padding:13px;
    font-size:15px;
}

.login-link{
    font-size:14px;
}

}

/* ===========================
   MOBILE
=========================== */

@media (max-width:480px){

body{
    padding:15px;
}

.register-box{
    padding:25px 18px;
    border-radius:16px;
}

.register-box img{
    height:60px;
}

h2{
    font-size:22px;
}

h3{
    font-size:14px;
    margin-bottom:18px;
}

input{
    padding:12px;
    font-size:14px;
}

button{
    padding:12px;
    font-size:14px;
}

.login-link{
    font-size:13px;
}

.error{
    font-size:13px;
}

}

/* ===========================
   HP KECIL (iPhone SE)
=========================== */

@media (max-width:360px){

.register-box{
    padding:20px 15px;
}

.register-box img{
    height:55px;
}

h2{
    font-size:20px;
}

h3{
    font-size:13px;
}

input{
    padding:11px;
}

button{
    padding:11px;
}

}
</style>

</head>
<body>

<div class="register-box">

<h2>Aplikasi Manajemen Surat</h2>
<h3>Registrasi Pemohon</h3>

<img src="{{ asset('/logo/logo.png') }}" alt="Logo">

@if ($errors->any())
    <div class="error">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="/register">
    @csrf

    <input type="text"
           name="nama"
           placeholder="Nama Lengkap"
           required>

    <input type="text"
           name="username"
           placeholder="Username"
           required>

    <input type="email"
           name="email"
           placeholder="Email"
           required>

    <input type="password"
           name="password"
           placeholder="Password"
           required>

    <input type="password"
           name="password_confirmation"
           placeholder="Konfirmasi Password"
           required>

    <button type="submit">
        Daftar
    </button>
</form>

<div class="login-link">
    Sudah punya akun?
    <a href="/">Login</a>
</div>

</div>

</body>
</html>
