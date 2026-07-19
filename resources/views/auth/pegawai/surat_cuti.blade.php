@extends('auth.layouts.pegawai')

@section('content')

<div class="page-header">
    <h1>Surat Cuti</h1>
    <p>Ajukan Surat Cuti dan data pendukung lainnya.</p>
</div>

<form action="{{ route('pegawai.surat-cuti.store') }}"
      method="POST">

@csrf

<input type="hidden"
       name="id_surat_masuk"
       value="{{ $idSuratMasuk ?? '' }}">
       
<div class="card">

    <div class="form-group">
    <label>Penandatangan</label>

    <input type="text"
           class="form-control"
           value="Ketua"
           readonly>

    <input type="hidden"
           name="id_jabatan"
           value="1">
</div>

    <div class="form-group">
    <label>Klasifikasi</label>

    <input type="text"
           class="form-control"
           value="{{ $klasifikasiCuti->kode_klasifikasi }} - {{ $klasifikasiCuti->nama_klasifikasi }}"
           readonly>

    <input type="hidden"
           name="id_klasifikasi"
           value="{{ $klasifikasiCuti->id_klasifikasi }}">
</div>

    <div class="form-group">
    <label>Sifat</label>

    <input type="text"
           class="form-control"
           value="Biasa"
           readonly>

    <input type="hidden"
           name="sifat"
           value="Biasa">
</div>

    <div class="form-group">
        <label>Perihal</label>

        <input type="text"
               name="perihal"
               class="form-control">
    </div>

    <div class="form-group">
        <label>Kepada Yth</label>

        <textarea name="kepada"
                  rows="3"
                  class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label>Isi Keterangan</label>

        <textarea name="isi_keterangan"
                  rows="4"
                  class="form-control"></textarea>
    </div>

</div>

<div class="card">

<h3>Data Cuti</h3>

<table class="table" id="cutiTable">

<thead>
<tr>
    <th>Jenis Cuti</th>
    <th>Hak Cuti</th>
    <th>Diambil</th>
    <th>Sisa</th>
    <th></th>
</tr>
</thead>

<tbody>

</tbody>

</table>

<button type="button"
        class="btn-add"
        onclick="addCuti()">

    + Tambah Cuti

</button>

</div>

<div class="card">

<h3>Kenaikan Pangkat</h3>

<table class="table" id="pangkatTable">

<thead>
<tr>
    <th>Pangkat Lama</th>
    <th>Pangkat Baru</th>
    <th>TMT</th>
    <th>Keterangan</th>
    <th></th>
</tr>
</thead>

<tbody>

</tbody>

</table>

<button type="button"
        class="btn-add"
        onclick="addPangkat()">

    + Tambah Pangkat

</button>

</div>

<div class="card">

<h3>KGB</h3>

<table class="table" id="kgbTable">

<thead>
<tr>
    <th>Masa Kerja Lama</th>
    <th>Masa Kerja Baru</th>
    <th>TMT</th>
    <th>Keterangan</th>
    <th></th>
</tr>
</thead>

<tbody>

</tbody>

</table>

<button type="button"
        class="btn-add"
        onclick="addKgb()">

    + Tambah KGB

</button>

</div>

<div class="card">

<h3>Penghargaan</h3>

<table class="table" id="penghargaanTable">

<thead>
<tr>
    <th>Nama Penghargaan</th>
    <th>Masa Pengabdian</th>
    <th>TMT</th>
    <th>Keterangan</th>
    <th></th>
</tr>
</thead>

<tbody>

</tbody>

</table>

<button type="button"
        class="btn-add"
        onclick="addPenghargaan()">

    + Tambah Penghargaan

</button>

</div>

<button type="submit"
        class="btn-submit">

    Ajukan Surat

</button>

</form>

<script>

function addCuti(){

let row = `
<tr>

<td>
<input type="text" name="cuti_jenis[]">
</td>

<td>
<input type="text" name="cuti_hak[]">
</td>

<td>
<input type="text" name="cuti_diambil[]">
</td>

<td>
<input type="text" name="cuti_sisa[]">
</td>

<td>
<button type="button"
        class="btn-delete"
        onclick="this.closest('tr').remove()">
    Hapus
</button>
</td>

</tr>
`;

document
.querySelector('#cutiTable tbody')
.insertAdjacentHTML(
'beforeend',
row
);

}

</script>

<script>

function addPangkat(){

let row = `
<tr>

<td>
<input type="text"
       name="pangkat_lama[]">
</td>

<td>
<input type="text"
       name="pangkat_baru[]">
</td>

<td>
<input type="text"
       name="pangkat_tmt[]">
</td>

<td>
<input type="text"
       name="pangkat_keterangan[]">
</td>

<td>
<button type="button"
        class="btn-delete"
        onclick="this.closest('tr').remove()">
    Hapus
</button>
</td>

</tr>
`;

document
.querySelector('#pangkatTable tbody')
.insertAdjacentHTML(
'beforeend',
row
);

}

</script>

<script>

function addKgb(){

let row = `
<tr>

<td>
<input type="text"
       name="kgb_lama[]">
</td>

<td>
<input type="text"
       name="kgb_baru[]">
</td>

<td>
<input type="text"
       name="kgb_tmt[]">
</td>

<td>
<input type="text"
       name="kgb_keterangan[]">
</td>

<td>
<button type="button"
        class="btn-delete"
        onclick="this.closest('tr').remove()">
    Hapus
</button>
</td>

</tr>
`;

document
.querySelector('#kgbTable tbody')
.insertAdjacentHTML(
'beforeend',
row
);

}

</script>

<script>

function addPenghargaan(){

let row = `
<tr>

<td>
<input type="text"
       name="penghargaan_nama[]">
</td>

<td>
<input type="text"
       name="penghargaan_masa[]">
</td>

<td>
<input type="text"
       name="penghargaan_tmt[]">
</td>

<td>
<input type="text"
       name="penghargaan_keterangan[]">
</td>

<td>
<button type="button"
        class="btn-delete"
        onclick="this.closest('tr').remove()">
    Hapus
</button>
</td>

</tr>
`;

document
.querySelector('#penghargaanTable tbody')
.insertAdjacentHTML(
'beforeend',
row
);

}

</script>

@endsection

<style>

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:28px;
    margin-bottom:5px;
}

.page-header p{
    color:#666;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    font-weight:600;
    margin-bottom:8px;
}

.form-control{
    width:100%;
    padding:10px 12px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:14px;
}

.table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

.table th{
    background:#f5f6fa;
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

.table td{
    padding:8px;
    border:1px solid #ddd;
}

.table input{
    width:100%;
    padding:8px;
    border:1px solid #ddd;
    border-radius:6px;
}

.btn-add{
    margin-top:10px;
    padding:10px 16px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:#fff;
    cursor:pointer;
}

.btn-add:hover{
    background:#1d4ed8;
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

.btn-delete{
    background:red;
    color:#fff;
    border:none;
    border-radius:6px;
    padding:8px 10px;
    cursor:pointer;
}

h3{
    margin-bottom:15px;
}

</style>