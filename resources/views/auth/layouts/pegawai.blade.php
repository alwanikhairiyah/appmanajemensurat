<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Manajemen Surat - Pegawai</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
      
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
        background:#f4f6fb;
    }

    /* SIDEBAR */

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
        padding:20px;
        border-bottom:1px solid rgba(255,255,255,.15);
    }

    .logo-section img{
        width:50px;
        height:50px;
        object-fit:contain;
    }

    .logo-section h3{
        font-size:26px;
        font-weight:600;
    }

    .menu{
        padding:20px 15px;
    }

    .menu a{
        display:flex;
        align-items:center;
        gap:12px;
        text-decoration:none;
        color:white;
        padding:14px 16px;
        margin-bottom:10px;
        border-radius:12px;
        transition:.3s;
        font-size:15px;
    }

    .menu a:hover{
        background:rgba(255,255,255,.12);
    }

    .menu a.active{
        background:rgba(255,255,255,.18);
    }

    .menu i{
        font-size:18px;
    }

    /* MAIN */

    .main-content{
        margin-left:260px;
        min-height:100vh;
    }

    .topbar{
        background:white;
        height:75px;
        padding:0 30px;
        display:flex;
        justify-content:flex-end;
        align-items:center;
        box-shadow:0 2px 12px rgba(0,0,0,.05);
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

    .menu-toggle{
    display:none;
    background:none;
    border:none;
    font-size:28px;
    color:#2c2c88;
    cursor:pointer;
}

.overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.4);
    z-index:998;
}

.overlay.show{
    display:block;
}

    @media(max-width:768px){

    .menu-toggle{
        display:block;
    }

    .sidebar{
        left:-260px;
        transition:left .3s;
        z-index:999;
    }

    .sidebar.show{
        left:0;
    }

    .main-content{
        margin-left:0;
    }

    .topbar{
        justify-content:space-between;
        padding:0 20px;
    }

}

</style>


</head>

<body>

    <div class="overlay" id="overlay"></div>

<div class="sidebar">


<div class="logo-section">

    <img src="{{ asset('logo/logo.png') }}" alt="Logo">

    <h3>PA Bengkalis</h3>

</div>

<div class="menu">

    <a href="/pegawai/dashboard"
       class="{{ request()->is('pegawai/dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('pegawai.surat-masuk') }}"
   class="{{ request()->routeIs('pegawai.surat-masuk') ? 'active' : '' }}">
    <i class="bi bi-envelope-fill"></i>
    <span>Surat Masuk</span>
</a>

    <a href="/pegawai/format-surat"
       class="{{ request()->is('pegawai/format-surat') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text-fill"></i>
        <span>Format Surat</span>
    </a>

    <a href="{{ route('logout') }}">
    <i class="bi bi-box-arrow-right"></i>
    <span>Logout</span>
</a>

</div>

</div>

<div class="main-content">


<div class="topbar">

    <button class="menu-toggle" id="menuToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="user-info">
        <i class="bi bi-person-circle"></i>
        <span>{{ Auth::user()->nama ?? 'Pegawai' }}</span>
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

menuToggle.onclick=function(){

    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');

}

overlay.onclick=function(){

    sidebar.classList.remove('show');
    overlay.classList.remove('show');

}

</script>

</body>
</html>
