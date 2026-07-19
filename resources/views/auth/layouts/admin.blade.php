<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Surat</title>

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
            background:#2d2c8d;
            color:white;
            overflow-y:auto;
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
            font-size:18px;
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
            padding:14px 16px;
            margin-bottom:8px;
            border-radius:10px;
            transition:.3s;
            font-size:15px;
        }

        .menu a:hover,
        .menu a.active{
            background:rgba(255,255,255,.15);
        }

        .menu i{
            font-size:18px;
        }

        /* DROPDOWN */

        .dropdown-btn{
            display:flex;
            align-items:center;
            gap:12px;
            color:white;
            padding:14px 16px;
            border-radius:10px;
            cursor:pointer;
            margin-bottom:8px;
            transition:.3s;
        }

        .dropdown-btn:hover{
            background:rgba(255,255,255,.15);
        }

        .arrow{
            margin-left:auto;
            transition:.3s;
        }

        .arrow.rotate{
            transform:rotate(180deg);
        }

        .dropdown-container{
            display:none;
            margin-left:15px;
        }

        .dropdown-container a{
            font-size:14px;
            padding:12px 14px;
        }

        /* CONTENT */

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

      @media(max-width:768px){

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
        transition:left .35s ease;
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

        <a href="/admin/dashboard"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="/admin/surat-masuk"
           class="{{ request()->is('admin/surat-masuk*') ? 'active' : '' }}">
            <i class="bi bi-envelope-fill"></i>
            <span>Surat Masuk</span>
        </a>

        <a href="/admin/surat-keluar"
           class="{{ request()->is('admin/surat-keluar*') ? 'active' : '' }}">
            <i class="bi bi-send-fill"></i>
            <span>Surat Keluar</span>
        </a>

        <a href="/admin/disposisi/index"
   class="{{ request()->is('admin/disposisi*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-arrow-up-fill"></i>
    <span>Disposisi</span>
</a>

        <a href="/admin/galeri-file"
           class="{{ request()->is('admin/galeri-file*') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            <span>Galeri File</span>
        </a>

        <a href="/admin/laporan"
           class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Laporan</span>
        </a>

        <!-- PENGATURAN -->

        <div class="dropdown-btn" id="settingMenu">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
            <i class="bi bi-chevron-down arrow" id="arrow"></i>
        </div>

       <div class="dropdown-container" id="dropdownPengaturan">

    <a href="/admin/instansi"
       class="{{ request()->is('admin/instansi*') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Instansi</span>
    </a>

    <a href="/admin/user"
       class="{{ request()->is('admin/user*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i>
        <span>User</span>
    </a>

    <a href="/admin/backup-database"
       class="{{ request()->is('admin/backup-database*') ? 'active' : '' }}">
        <i class="bi bi-database-down"></i>
        <span>Backup Database</span>
    </a>

    <a href="/admin/restore-database"
       class="{{ request()->is('admin/restore-database*') ? 'active' : '' }}">
        <i class="bi bi-database-up"></i>
        <span>Restore Database</span>
    </a>

</div>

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
            <span>{{ Auth::user()->nama ?? 'Admin' }}</span>
        </div>

    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

<script>

// ================= DROPDOWN =================

document.getElementById('settingMenu').addEventListener('click', function(){

    let dropdown = document.getElementById('dropdownPengaturan');
    let arrow = document.getElementById('arrow');

    if(dropdown.style.display === 'block'){
        dropdown.style.display = 'none';
        arrow.classList.remove('rotate');
    }else{
        dropdown.style.display = 'block';
        arrow.classList.add('rotate');
    }

});

// ================= HAMBURGER =================

const menuToggle = document.getElementById('menuToggle');
const sidebar = document.querySelector('.sidebar');
const overlay = document.getElementById('overlay');

menuToggle.addEventListener('click', function(){

    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');

});

overlay.addEventListener('click', function(){

    sidebar.classList.remove('show');
    overlay.classList.remove('show');

});

</script>

</body>
</html>