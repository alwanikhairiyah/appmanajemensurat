@extends('auth.layouts.operator')

@section('content')

<div class="form-card">

<div class="page-header">
    <h1>Disposisi Surat Keluar</h1>
    <p>Tentukan pejabat yang akan memvalidasi surat keluar.</p>
</div>

<form action="{{ route('disposisi-keluar.store') }}"
      method="POST">

    @csrf

    <input type="hidden"
           name="id_surat_keluar"
           value="{{ $surat->id_surat_keluar }}">

    <div class="form-group">
        <label>Nomor Surat</label>

        <input type="text"
               class="form-control"
               value="{{ $surat->no_surat }}"
               readonly>
    </div>

    <div class="form-group">
        <label>Tujuan Surat</label>

        <input type="text"
               class="form-control"
               value="{{ $surat->tujuan }}"
               readonly>
    </div>

    <div class="form-group">
    <label>Tujuan 1</label>

    <select name="tujuan_1" class="form-control" required>
        <option value="">Pilih Pejabat</option>

        @foreach($jabatan as $j)
            <option value="{{ $j->nama_jabatan }}">
                {{ $j->nama_jabatan }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Tujuan 2</label>

    <select name="tujuan_2" class="form-control">
        <option value="">Pilih Pejabat</option>

        @foreach($jabatan as $j)
            <option value="{{ $j->nama_jabatan }}">
                {{ $j->nama_jabatan }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Tujuan 3</label>

    <select name="tujuan_3" class="form-control">
        <option value="">Pilih Pejabat</option>

        @foreach($jabatan as $j)
            <option value="{{ $j->nama_jabatan }}">
                {{ $j->nama_jabatan }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Tujuan 4</label>

    <select name="tujuan_4" class="form-control">
        <option value="">Pilih Pejabat</option>

        @foreach($jabatan as $j)
            <option value="{{ $j->nama_jabatan }}">
                {{ $j->nama_jabatan }}
            </option>
        @endforeach
    </select>
</div>

    <div class="form-group">
        <label>Keterangan</label>

        <textarea name="keterangan"
                  rows="5"
                  class="form-control"
                  placeholder="Masukkan catatan disposisi..."></textarea>
    </div>

    <div class="button-group">

        <a href="{{ url()->previous() }}"
           class="btn-kembali">

            Kembali

        </a>

        <button type="submit"
                class="btn-simpan">

            <i class="bi bi-send-fill"></i>
            Kirim Disposisi

        </button>

    </div>

</form>

</div>

<style>

.form-card{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:28px;
    font-weight:700;
    margin-bottom:5px;
}

.page-header p{
    color:#6b7280;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#374151;
}

.form-control{
    width:100%;
    padding:12px 15px;
    border:1px solid #d1d5db;
    border-radius:12px;
    font-size:14px;
}

.form-control:focus{
    outline:none;
    border-color:#2563eb;
}

.button-group{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
}

.btn-kembali{
    background:#ef4444;
    color:#fff;
    text-decoration:none;
    padding:12px 20px;
    border-radius:12px;
}

.btn-simpan{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:12px;
    cursor:pointer;
}

.btn-simpan:hover{
    opacity:.9;
}

</style>

@endsection
