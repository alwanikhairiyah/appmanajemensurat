<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pejabat - Manajemen Surat</title>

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
            top:0;
            left:0;
            width:250px;
            height:100vh;
            background:#2f2b8f;
            color:#fff;
            display:flex;
            flex-direction:column;
            box-shadow:4px 0 20px rgba(0,0,0,.08);
            z-index:1000;
        }

        .logo-section{
            display:flex;
            align-items:center;
            gap:12px;
            padding:22px 18px;
            border-bottom:1px solid rgba(255,255,255,.15);
        }

        .logo-section img{
            width:45px;
            height:45px;
            object-fit:contain;
        }

        .logo-section h3{
            font-size:24px;
            font-weight:700;
            color:white;
        }

        .menu{
            padding:15px;
            display:flex;
            flex-direction:column;
            height:100%;
        }

        .menu a{
            display:flex;
            align-items:center;
            gap:14px;
            text-decoration:none;
            color:white;
            padding:14px 16px;
            border-radius:12px;
            margin-bottom:8px;
            transition:.3s;
            font-size:15px;
            font-weight:500;
        }

        .menu a:hover{
            background:rgba(255,255,255,.12);
            transform:translateX(4px);
        }

        .menu a.active{
            background:rgba(255,255,255,.12);
        }

        .menu i{
            font-size:18px;
        }

        .logout-btn{
            margin-top:auto;
        }

        .logout-btn a{
            color:#ffdede;
        }

        /* MAIN */

        .main-content{
            margin-left:250px;
            min-height:100vh;
        }

        .topbar{
            height:75px;
            background:#fff;
            display:flex;
            justify-content:flex-end;
            align-items:center;
            padding:0 30px;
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

        /* RESPONSIVE */

        @media(max-width:768px){

            .sidebar{
                width:80px;
            }

            .logo-section{
                justify-content:center;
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
    color:#2f2b8f;
    cursor:pointer;
}

.overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.35);
    z-index:999;
}

.overlay.show{
    display:block;
}

@media(max-width:768px){

    .menu-toggle{
        display:block;
    }

    .sidebar{
        left:-250px;
        width:250px;
        transition:left .35s ease;
        z-index:1000;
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

    .logo-section h3{
        display:block;
    }

    .menu span{
        display:inline;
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

        <a href="{{ url('/pejabat/dashboard') }}"
           class="{{ request()->is('pejabat/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/pejabat/surat-masuk') }}"
           class="{{ request()->is('pejabat/surat-masuk*') ? 'active' : '' }}">
            <i class="bi bi-envelope-fill"></i>
            <span>Surat Masuk</span>
        </a>

        <a href="{{ url('/pejabat/laporan') }}"
           class="{{ request()->is('pejabat/laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Laporan</span>
        </a>

        <div class="logout-btn">

            <a href="{{ route('logout') }}">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>

        </div>

    </div>

</div>

<div class="main-content">

    <div class="topbar">

    <button class="menu-toggle" id="menuToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="user-info">
        <i class="bi bi-person-circle"></i>
        <span>{{ Auth::user()->nama ?? 'Pejabat' }}</span>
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