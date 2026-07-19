<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator - Manajemen Surat</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')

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

            .sidebar{
                width:80px;
            }

            .logo-section h3{
                display:none;
            }

            .menu span{
                display:none;
            }

            .main-content{
                margin-left:80px;
            }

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
}

@media(max-width:768px){

    .menu-toggle{
        display:block;
    }

    .sidebar{
        left:-260px;
        width:260px;
        transition:left .3s ease;
        z-index:1001;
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

    .logo-section h3,
    .menu span{
        display:block;
    }

    .overlay.show{
        display:block;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.35);
        z-index:1000;
    }

}

    </style>

</head>
<body>

<div class="sidebar">

    <div class="logo-section">
        <img src="{{ asset('logo/logo.png') }}" alt="Logo">
        <h3>PA Bengkalis</h3>
    </div>

    <div class="menu">

        <a href="/operator/dashboard"
           class="{{ request()->is('operator/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="/operator/surat-masuk"
           class="{{ request()->is('operator/surat-masuk*') ? 'active' : '' }}">
            <i class="bi bi-envelope-fill"></i>
            <span>Surat Masuk</span>
        </a>

        <a href="/operator/surat-keluar"
           class="{{ request()->is('operator/surat-keluar*') ? 'active' : '' }}">
            <i class="bi bi-send-fill"></i>
            <span>Surat Keluar</span>
        </a>

    <a href="{{ route('operator.disposisi') }}">
        <i class="bi bi-clipboard-check"></i>
        <span>Disposisi</span>
    </a>

        <a href="{{ route('operator.galeri') }}"
   class="{{ request()->is('operator/galeri-file*') ? 'active' : '' }}">
    <i class="bi bi-images"></i>
    <span>Galeri File</span>
</a>

<a href="/operator/laporan"
   class="{{ request()->is('operator/laporan*') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-fill"></i>
    <span>Laporan</span>
</a>

<a href="{{ route('logout') }}">
    <i class="bi bi-box-arrow-right"></i>
    <span>Logout</span>
</a>

    </div>

    </div> 

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="main-content">

    <div class="topbar">

    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>

    <div class="user-info">

        <i class="bi bi-person-circle"></i>

        <span>
            {{ Auth::user()->nama ?? 'Operator' }}
        </span>

    </div>

</div>

    <div class="content">

        @yield('content')

    </div>

</div>

@stack('scripts')


<script>

function toggleSidebar(){

    document.querySelector('.sidebar').classList.toggle('show');

    document.getElementById('overlay').classList.toggle('show');

}

</script>

</body>
</html>