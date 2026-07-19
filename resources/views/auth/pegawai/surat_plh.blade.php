@extends('auth.layouts.pegawai')

@section('content')

<div class="page-header">
    <h1><h1>Surat PLH</h1></h1>
    <p>Ajukan Surat Perintah Pelaksanaan Harian.</p>
</div>

<form action="{{ route('pegawai.surat-plh.store') }}"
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
        class="form-control"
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
        value="{{ $klasifikasiPlh->kode_klasifikasi }} - {{ $klasifikasiPlh->nama_klasifikasi }}"
        readonly>

    <input
        type="hidden"
        name="id_klasifikasi"
        value="{{ $klasifikasiPlh->id_klasifikasi }}">
</div>

</div>

<div class="card">

<h3>Data Pegawai</h3>

<div class="form-group">

<label>Pilih Pegawai</label>

<select
    name="id_user"
    class="form-control"
    required>

    <option value="">
        Pilih Pegawai
    </option>

    @foreach($pegawai as $p)

    <option value="{{ $p->id_user }}">

        {{ $p->nama }}
        - {{ $p->jabatan->nama_jabatan }}

    </option>

    @endforeach

</select>

</div>

</div>

<div class="card">

<h3>Untuk</h3>

<table class="table" id="untukTable">

    <thead>

    <tr>
        <th>Uraian Tugas</th>
        <th width="120">Aksi</th>
    </tr>

    </thead>

    <tbody>

    </tbody>

</table>

<button type="button"
        class="btn-add"
        onclick="addUntuk()">

    + Tambah Uraian

</button>

</div>

<button type="submit"
     class="btn-submit">

Ajukan Surat

</button>

</form>

<script>

function addUntuk(){

let row = `

<tr>

<td>

<input type="text"
       name="untuk[]"
       class="form-control"
       required>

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
.querySelector('#untukTable tbody')
.insertAdjacentHTML(
'beforeend',
row
);

}

addUntuk();

</script>

<style>

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    margin-bottom:5px;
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

.table{
    width:100%;
    border-collapse:collapse;
}

.table th,
.table td{
    border:1px solid #ddd;
    padding:10px;
}

.table th{
    background:#f8f9fa;
}

.btn-add{
    margin-top:10px;
    padding:10px 15px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:#fff;
    cursor:pointer;
}

.btn-submit{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#16a34a;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
}

.btn-delete{
    background:#dc2626;
    color:#fff;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    cursor:pointer;
}

</style>

@endsection
