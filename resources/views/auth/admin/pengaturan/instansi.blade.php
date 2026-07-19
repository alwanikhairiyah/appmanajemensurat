@extends('auth.layouts.admin')

@section('content')

<style>

.instansi-card{
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.header-box{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:30px;
}

.header-box i{
    font-size:35px;
    color:#5b7fff;
}

.header-box h2{
    color:#333;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
    color:#333;
}

.form-control{
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
}

.logo-preview{
    margin-top:10px;
}

.logo-preview img{
    width:120px;
    border-radius:10px;
    border:1px solid #ddd;
}

.button-group{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.btn-simpan{
    background:#5b7fff;
    color:white;
    border:none;
    padding:12px 30px;
    border-radius:10px;
    cursor:pointer;
}

.btn-batal{
    background:#ff4d4f;
    color:white;
    border:none;
    padding:12px 30px;
    border-radius:10px;
    cursor:pointer;
}

.alert-success{
    background:#d4edda;
    color:#155724;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

@media(max-width:768px){
    .form-grid{
        grid-template-columns:1fr;
    }
}

</style>

<div class="instansi-card">

    <div class="header-box">
        <i class="bi bi-building"></i>
        <h2>Instansi</h2>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('instansi.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Institusi</label>
                <input type="text"
                       name="institusi"
                       class="form-control"
                       value="{{ $instansi->institusi ?? '' }}">
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $instansi->nama ?? '' }}">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text"
                       name="alamat"
                       class="form-control"
                       value="{{ $instansi->alamat ?? '' }}">
            </div>

            <div class="form-group">
                <label>Nama Ketua</label>
                <input type="text"
                       name="pemimpin"
                       class="form-control"
                       value="{{ $instansi->pemimpin ?? '' }}">
            </div>

            <div class="form-group">
                <label>Email Instansi</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ $instansi->email ?? '' }}">
            </div>

            <div class="form-group">
                <label>NIP Ketua</label>
                <input type="text"
                       name="nip"
                       class="form-control"
                       value="{{ $instansi->nip ?? '' }}">
            </div>

            <div class="form-group">
                <label>Upload Logo Instansi</label>
                <input type="file"
                       name="logo"
                       class="form-control">

                @if(!empty($instansi->logo))
                    <div class="logo-preview">
                        <img src="{{ asset('logo_instansi/'.$instansi->logo) }}">
                    </div>
                @endif
            </div>

        </div>

        <div class="button-group">

            <button type="submit"
                    class="btn-simpan">
                Simpan
            </button>

            <button type="reset"
                    class="btn-batal">
                Batal
            </button>

        </div>

    </form>

</div>

@endsection