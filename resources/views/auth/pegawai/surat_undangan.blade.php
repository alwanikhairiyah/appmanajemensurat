@extends('auth.layouts.pegawai')

@section('content')

<div class="page-header">
    <h1>Surat Undangan</h1>
    <p>Ajukan Surat Undangan.</p>
</div>

<form action="{{ route('pegawai.surat-undangan.store') }}"
      method="POST">

@csrf

<input type="hidden"
       name="id_surat_masuk"
       value="{{ $idSuratMasuk ?? '' }}">

<div class="card">

    <div class="form-group">
    <label>Penandatangan</label>

    <input
    type="text"
    value="{{ $ketua->nama }} - {{ $ketua->jabatan->nama_jabatan }}"
    readonly>

<input
    type="hidden"
    name="id_jabatan"
    value="{{ $ketua->id_jabatan }}">
</div>

    <div class="form-group">
    <label>Klasifikasi</label>

    <input
        type="text"
        class="form-control"
        value="{{ $klasifikasiUndangan->kode_klasifikasi }} - {{ $klasifikasiUndangan->nama_klasifikasi }}"
        readonly>

    <input
        type="hidden"
        name="id_klasifikasi"
        value="{{ $klasifikasiUndangan->id_klasifikasi }}">
</div>

<div class="card">

    <div class="form-group">

        <label>Perihal</label>

        <input type="text"
               name="perihal"
               class="form-control"
               required>

    </div>

    <div class="form-group">

        <label>Kepada Yth</label>

        <textarea name="kepada"
                  rows="3"
                  class="form-control"
                  required></textarea>

    </div>

    <div class="form-group">

        <label>Isi Undangan</label>

        <textarea name="isi_undangan"
                  rows="6"
                  class="form-control"
                  required></textarea>

    </div>

</div>

<div class="card">

<h3>Detail Acara</h3>

<div class="form-group">

<label>Hari / Tanggal</label>

<input type="date"
       name="hari"
       class="form-control">

</div>

<div class="form-group">

<label>Pukul</label>

<input type="text"
       name="pukul"
       class="form-control">

</div>

<div class="form-group">

<label>Tempat</label>

<input type="text"
       name="tempat"
       class="form-control">

</div>

<div class="form-group">

<label>Pakaian</label>

<textarea name="pakaian"
          rows="3"
          class="form-control"></textarea>

</div>

</div>

<button type="submit"
        class="btn-submit">

    Ajukan Surat Undangan

</button>

</form>

@endsection

<style>

.page-header{
    margin-bottom:25px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
}

.form-control{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:8px;
}

.btn-submit{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#16a34a;
    color:#fff;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
}

.btn-submit:hover{
    background:#15803d;
}

</style>