@extends('auth.layouts.pegawai')

@section('content')

<div class="page-header">
    <h1>Surat Tugas</h1>
    <p>Ajukan Surat Tugas.</p>
</div>

<form action="{{ route('pegawai.surat-tugas.store') }}"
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
        value="Ketua"
        readonly>

    <input
        type="hidden"
        name="id_jabatan"
        value="1">
</div>

    <div class="form-group">

    <label>Klasifikasi</label>

    <input
        type="text"
        class="form-control"
        value="{{ $klasifikasiTugas->kode_klasifikasi }} - {{ $klasifikasiTugas->nama_klasifikasi }}"
        readonly>

    <input
        type="hidden"
        name="id_klasifikasi"
        value="{{ $klasifikasiTugas->id_klasifikasi }}">

</div>

</div> 

<div class="card">

<h3>Menimbang</h3>

<div class="form-group">

<label>Poin A</label>

<textarea
name="menimbang_a"
class="form-control"
rows="3">Sehubungan dengan akan dilaksanakan kegiatan yang memerlukan penugasan pegawai.</textarea>

</div>

<div class="form-group">

<label>Poin B</label>

<textarea
name="menimbang_b"
class="form-control"
rows="3">Bahwa nama yang tercantum dalam surat tugas ini dipandang mampu melaksanakan tugas tersebut.</textarea>

</div>

</div>

<div class="card">

<h3>Data Pegawai Yang Ditugaskan</h3>

<table class="table" id="pegawaiTable">

<thead>

<tr>

<th>Nama</th>
<th>NIP</th>
<th>Jabatan</th>
<th>Gol</th>
<th>Tanggal</th>
<th width="100">Aksi</th>

</tr>

</thead>

<tbody>

</tbody>

</table>

<button
type="button"
class="btn-add"
onclick="addPegawai()">

+ Tambah Pegawai

</button>

</div>

<div class="card">

<h3>Untuk</h3>

<table class="table" id="untukTable">

<thead>

<tr>

<th>Uraian Tugas</th>
<th width="100">Aksi</th>

</tr>

</thead>

<tbody>

</tbody>

</table>

<button
type="button"
class="btn-add"
onclick="addUntuk()">

+ Tambah Uraian

</button>

</div>

<button
type="submit"
class="btn-submit">

Ajukan Surat Tugas

</button>

</form>

<script>

function addPegawai(){

let row = `
<tr>

<td>

<select
    class="pegawai-select"
    name="id_user[]"
    required>

<option value="">Pilih Pegawai</option>

@foreach($pegawai as $p)

<option
value="{{ $p->id_user }}"
data-nama="{{ $p->nama }}"
data-nip="{{ $p->nip }}"
data-jabatan="{{ $p->jabatan->nama_jabatan ?? '' }}"
data-gol="{{ $p->golongan }}">

{{ $p->nama }}

</option>

@endforeach

</select>

</td>

<td>
<input
type="text"
name="nip[]"
class="nip"
readonly>
</td>

<td>
<input
type="text"
name="jabatan[]"
class="jabatan"
readonly>
</td>

<td>
<input
type="text"
name="gol[]"
class="gol"
readonly>
</td>

<td>
<input type="date" name="tanggal[]">
</td>

<td>

<button
type="button"
class="btn-delete"
onclick="this.closest('tr').remove()">

Hapus

</button>

</td>

</tr>
`;

document
.querySelector('#pegawaiTable tbody')
.insertAdjacentHTML(
'beforeend',
row
);

let tbody = document.querySelector('#pegawaiTable tbody');

let lastRow = tbody.lastElementChild;

let select = lastRow.querySelector('.pegawai-select');

select.addEventListener('change', function(){

    let option = this.options[this.selectedIndex];

    lastRow.querySelector('.nip').value =
        option.dataset.nip || '';

    lastRow.querySelector('.jabatan').value =
        option.dataset.jabatan || '';

    lastRow.querySelector('.gol').value =
        option.dataset.gol || '';

});

}

function addUntuk(){

let row = `

<tr>

<td>

<input
type="text"
name="untuk[]"
required>

</td>

<td>

<button
type="button"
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

addPegawai();
addUntuk();



</script>

@endsection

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

.table input,
.table textarea{
    width:100%;
    padding:8px;
    border:1px solid #ddd;
    border-radius:6px;
}

.btn-add{
    margin-top:10px;
    padding:10px 15px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.btn-submit{
    width:100%;
    padding:14px;
    background:#16a34a;
    color:#fff;
    border:none;
    border-radius:10px;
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