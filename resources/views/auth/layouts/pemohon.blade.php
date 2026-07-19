<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Aplikasi Manajemen Surat</title>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI',sans-serif;
    }

    body{
        background:#f5f7fb;
    }

    .sidebar{
        position:fixed;
        left:0;
        top:0;
        width:260px;
        height:100vh;
        background:#2c2c88;
        color:white;
    }

    .logo-section{
        display:flex;
        align-items:center;
        gap:12px;
        padding:18px;
        border-bottom:1px solid rgba(255,255,255,.2);
    }

    .logo-section img{
        width:50px;
        height:50px;
        object-fit:contain;
    }

    .logo-section h3{
        font-size:28px;
        font-weight:600;
    }

    .menu{
        padding:15px;
    }

    .menu a{
        display:flex;
        align-items:center;
        gap:12px;
        text-decoration:none;
        color:white;
        padding:14px 15px;
        margin-bottom:10px;
        border-radius:10px;
        transition:.3s;
        font-size:15px;
    }

    .menu a:hover{
        background:rgba(255,255,255,.15);
    }

    .menu i{
        font-size:18px;
    }

    /* ================= CONTENT ================= */

    .main-content{
        margin-left:260px;
        min-height:100vh;
    }

    .topbar{
        background:white;
        height:70px;
        padding:0 30px;
        display:flex;
        justify-content:flex-end;
        align-items:center;
        box-shadow:0 2px 10px rgba(0,0,0,.05);
    }

    .user-info{
        display:flex;
        align-items:center;
        gap:10px;
        font-weight:600;
        color:#222;
    }

    .user-info i{
        font-size:34px;
        color:#666;
    }

    .content{
        padding:30px;
    }

    .card{
        background:white;
        border-radius:15px;
        padding:25px;
        box-shadow:0 5px 15px rgba(0,0,0,.05);
    }

    h2{
        color:#222;
        margin-bottom:15px;
    }

    .menu-toggle{
    display:none;
    background:none;
    border:none;
    font-size:30px;
    color:#2d2c8d;
    cursor:pointer;
}

.overlay{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.4);
    z-index:999;
}

.overlay.show{
    display:block;
}

    @media (max-width:768px){

    .menu-toggle{
        display:block;
    }

    .sidebar{
        position:fixed;
        left:-260px;
        top:0;
        width:260px;
        height:100vh;
        transition:left .3s ease;
        z-index:1000;
    }

    .sidebar.show{
        left:0;
    }

    .main-content{
        margin-left:0;
    }

    .topbar{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:0 20px;
    }

}

    @media (max-width:480px){

    .surat-card{
        padding:15px;
    }

    .header-surat h2{
        font-size:20px;
    }

    .header-surat i{
        font-size:28px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea{
        padding:12px;
        font-size:14px;
    }

    .upload-box{
        padding:15px;
    }

    .upload-box p{
        font-size:12px;
    }

    .btn-ajukan,
    .btn-batal{
        font-size:14px;
    }

}


</style>

</head>
<body>

<div class="overlay" id="overlay"></div>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo-section">
        <img src="{{ asset('logo/logo.png') }}" alt="Logo">
        <h3>PA Bengkalis</h3>
    </div>

    <div class="menu">

        <a href="/auth/pemohon/dashboard">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="/auth/pemohon/ajukan_surat">
            <i class="bi bi-envelope-paper-fill"></i>
            <span>Ajukan Surat</span>
        </a>

        <a href="{{ route('logout') }}">
    <i class="bi bi-box-arrow-right"></i>
    <span>Logout</span>
</a>

    </div>

</div>

<!-- Main Content -->

<div class="main-content">

    <div class="topbar">

    <button class="menu-toggle" id="menuToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="user-info">
        <i class="bi bi-person-circle"></i>
        <span>{{ Auth::user()->nama ?? 'Pemohon' }}</span>
    </div>

</div>

    <div class="content">
        @yield('content')
    </div>

</div>

<script>

const menuToggle=document.getElementById('menuToggle');
const sidebar=document.querySelector('.sidebar');
const overlay=document.getElementById('overlay');

menuToggle.addEventListener('click',function(){

    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');

});

overlay.addEventListener('click',function(){

    sidebar.classList.remove('show');
    overlay.classList.remove('show');

});

</script>

</body>
</html>
