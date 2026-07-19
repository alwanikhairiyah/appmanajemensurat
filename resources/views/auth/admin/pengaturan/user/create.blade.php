@extends('auth.layouts.admin')

@section('content')

<style>

.form-card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.form-title{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:25px;
}

.form-title i{
    font-size:30px;
    color:#5b7fff;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
}

.form-control{
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
}

.btn-simpan{
    margin-top:25px;
    background:#5b7fff;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
}

.btn-kembali{
    margin-top:25px;
    background:#dc3545;
    color:white;
    padding:12px 25px;
    border-radius:10px;
    text-decoration:none;

}

    /* =========================
RESPONSIVE
========================= */

@media(max-width:768px){

    .form-card{
        padding:20px;
        border-radius:16px;
    }

    .form-title{
        margin-bottom:20px;
    }

    .form-title h2{
        font-size:22px;
    }

    .form-title i{
        font-size:26px;
    }

    .form-grid{
        grid-template-columns:1fr;
        gap:18px;
    }

    .form-control{
        padding:12px;
        font-size:14px;
    }

    .form-group label{
        font-size:14px;
    }

    .btn-simpan,
    .btn-kembali{
        width:100%;
        display:block;
        text-align:center;
        margin-top:15px;
    }

}

@media(max-width:480px){

    .form-card{
        padding:15px;
    }

    .form-title h2{
        font-size:20px;
    }

    .form-control{
        font-size:13px;
    }

}

.button-group{
    display:flex;
    gap:15px;
    margin-top:25px;
}

.btn-simpan,
.btn-kembali{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    flex:1;
    text-decoration:none;
}

.btn-kembali{
    text-align:center;
}

@media(max-width:768px){

    .button-group{
        flex-direction:column;
    }

}

</style>

<div class="form-card">

    <div class="form-title">

        <i class="bi bi-person-plus-fill"></i>

        <h2>Tambah User</h2>

    </div>

    <form action="{{ route('user.store') }}"
          method="POST">

        @csrf

        <div class="form-grid">

            <div class="form-group">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control">

            </div>

            <div class="form-group">

                <label>Nama</label>

                <input type="text"
                       name="nama"
                       class="form-control">

            </div>

            <div class="form-group">

                <label>NIP</label>

                <input type="text"
                       name="nip"
                       class="form-control">

            </div>

            <div class="form-group">

                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control">

            </div>

            <div class="form-group">

    <label>No HP</label>

    <input type="text"
           name="no_hp"
           class="form-control">

</div>

            <div class="form-group">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control">

            </div>

            <div class="form-group">

                <div class="form-group">

    <label>Role</label>

    <select name="role"
            id="role"
            class="form-control">

        <option value="pegawai">Pegawai</option>

        <option value="pejabat">Pejabat</option>

    </select>

</div>

<div class="form-group"
     id="jabatan-group"
     style="display:none;">

    <label>Jabatan</label>

    <select name="id_jabatan"
            class="form-control">

        <option value="">-- Pilih Jabatan --</option>

        @foreach($jabatan as $j)

            <option value="{{ $j->id_jabatan }}">
                {{ $j->nama_jabatan }}
            </option>

        @endforeach

    </select>

</div>
            </div>

        </div>

        <div class="button-group">

    <button type="submit"
            class="btn-simpan">
        <i class="bi bi-check-circle-fill"></i>
        Simpan
    </button>

    <a href="{{ route('user.index') }}"
       class="btn-kembali">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

</div>

<script>

const role = document.getElementById('role');
const jabatan = document.getElementById('jabatan-group');

function toggleJabatan(){

    if(role.value === 'pejabat'){
        jabatan.style.display = 'flex';
        jabatan.style.flexDirection = 'column';
    }else{
        jabatan.style.display = 'none';
    }

}

toggleJabatan();

role.addEventListener('change', toggleJabatan);

</script>

@endsection