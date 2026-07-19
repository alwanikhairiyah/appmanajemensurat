@extends('auth.layouts.pegawai')

@section('content')

<div class="page-header">
    <h1>Surat Keterangan</h1>
    <p>Lengkapi data surat dan lihat preview sebelum diajukan.</p>
</div>

<div class="surat-wrapper">

<!-- FORM -->
<div class="form-card">

    <form action="{{ route('pegawai.surat-keterangan.store') }}"
      method="POST">

    @csrf

    <input type="hidden"
       name="id_surat_masuk"
       value="{{ $idSuratMasuk ?? '' }}">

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

    <input type="text"
           class="form-control"
           value="{{ $klasifikasiKeterangan->kode_klasifikasi }} - {{ $klasifikasiKeterangan->nama_klasifikasi }}"
           readonly>

    <input type="hidden"
           name="id_klasifikasi"
           value="{{ $klasifikasiKeterangan->id_klasifikasi }}">
</div>

    <hr>

    <div class="form-group">

<label>Pegawai</label>

<div class="form-group">
    <label>Nama Pegawai</label>

    <input
        type="text"
        name="nama"
        class="form-control"
        placeholder="Masukkan nama pegawai"
        required>
</div>

<div class="form-group">
    <label>NIP</label>

    <input
        type="text"
        name="nip"
        class="form-control"
        placeholder="Masukkan NIP"
        required>
</div>

<div class="form-group">
    <label>Pangkat / Golongan</label>

    <input
        type="text"
        name="golongan"
        class="form-control"
        placeholder="Contoh: Penata Tingkat I / III.d">
</div>

<div class="form-group">
    <label>Jabatan</label>

    <input
        type="text"
        name="jabatan"
        class="form-control"
        placeholder="Masukkan jabatan"
        required>
</div>

<div class="form-group">
    <label>Unit / Satuan Kerja</label>

    <input
        type="text"
        name="unit_satker"
        class="form-control"
        value="{{ old('unit_satker') }}"
        placeholder="Masukkan Unit / Satuan Kerja"
        required>
</div>

<div class="form-group">

    <label>Keterangan</label>

    <div id="daftar-poin">

        <div class="input-group mb-2">

            <input
                type="text"
                name="poin[]"
                class="form-control"
                placeholder="Masukkan keterangan">

            <button
                type="button"
                class="btn btn-danger hapus-poin">

                <i class="bi bi-trash"></i>

            </button>

        </div>

    </div>

    <button
        type="button"
        class="btn btn-success mt-2"
        id="tambahPoin">

        <i class="bi bi-plus-circle"></i>

        Tambah Poin

    </button>

</div>

    <button type="submit"
            class="btn-submit">

        Ajukan Surat

    </button>

</form>

</div>

</div>

<script>

document.querySelectorAll('.leaf-item')
.forEach(item => {

    item.addEventListener('click', function(){

        document.getElementById('id_klasifikasi').value =
            this.dataset.id;

        document.getElementById('kode_klasifikasi').value =
            this.dataset.kode;

    });

});

document.addEventListener('DOMContentLoaded', function () {

    const tombol = document.getElementById('tambahPoin');
    const container = document.getElementById('daftar-poin');

    tombol.addEventListener('click', function () {

        container.insertAdjacentHTML('beforeend', `
            <div class="input-group mb-2">

                <input
                    type="text"
                    name="poin[]"
                    class="form-control"
                    placeholder="Masukkan keterangan">

                <button
                    type="button"
                    class="btn btn-danger hapus-poin">

                    <i class="bi bi-trash"></i>

                </button>

            </div>
        `);

    });

    container.addEventListener('click', function(e){

        if(e.target.closest('.hapus-poin')){
            e.target.closest('.input-group').remove();
        }

    });

});

</script>

<style>

.page-header{
    margin-bottom:20px;
}

.page-header h1{
    font-size:28px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:5px;
}

.page-header p{
    color:#64748b;
    font-size:14px;
}

/* ======================
   WRAPPER FORM
====================== */

.surat-wrapper{
    max-width:900px;
    margin:0 auto;
}

/* ======================
   CARD
====================== */

.form-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 4px 15px rgba(15,23,42,.08);
}

/* ======================
   FORM
====================== */

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
    color:#334155;
}

.form-control{
    width:100%;
    border:1px solid #dbe2ea;
    border-radius:12px;
    padding:12px 14px;
    font-size:14px;
    background:#fff;
    transition:.2s;
    box-sizing:border-box;
}

.form-control:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.12);
}

/* ======================
   TREE KLASIFIKASI
====================== */

.tree-box{
    margin-top:10px;
    border:1px solid #dbe2ea;
    border-radius:12px;
    background:#f8fafc;
    padding:10px;
    max-height:220px;
    overflow-y:auto;
}

.tree-box details{
    margin-bottom:4px;
}

.tree-box summary{
    list-style:none;
    cursor:pointer;
    padding:8px;
    border-radius:8px;
    transition:.2s;
    font-size:13px;
    font-weight:500;
}

.tree-box summary:hover{
    background:#e2e8f0;
}

.tree-box summary::-webkit-details-marker{
    display:none;
}

.tree-box summary::before{
    content:"▶";
    margin-right:8px;
    color:#2563eb;
    font-size:11px;
}

.tree-box details[open] > summary::before{
    content:"▼";
}

.leaf-item{
    margin-left:20px;
    padding:8px 10px;
    border-radius:8px;
    cursor:pointer;
    transition:.2s;
    font-size:13px;
}

.leaf-item:hover{
    background:#dbeafe;
    color:#1d4ed8;
}

/* ======================
   TABLE
====================== */

.table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.table th{
    background:#f8fafc;
    border:1px solid #dbe2ea;
    padding:12px;
    text-align:center;
    font-size:13px;
}

.table td{
    border:1px solid #dbe2ea;
    padding:8px;
}

.table input,
.table textarea,
.table select{
    width:100%;
    padding:8px;
    border:1px solid #dbe2ea;
    border-radius:8px;
    box-sizing:border-box;
}

/* ======================
   BUTTON
====================== */

.btn-add{
    margin-top:10px;
    padding:10px 15px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:#fff;
    cursor:pointer;
    font-size:14px;
}

.btn-add:hover{
    background:#1d4ed8;
}

.btn-delete{
    background:#dc2626;
    color:#fff;
    border:none;
    border-radius:8px;
    padding:8px 12px;
    cursor:pointer;
}

.btn-delete:hover{
    background:#b91c1c;
}

.btn-submit{
    width:100%;
    border:none;
    border-radius:12px;
    padding:13px;
    background:linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );
    color:white;
    font-weight:600;
    cursor:pointer;
    margin-top:15px;
}

.btn-submit:hover{
    transform:translateY(-2px);
}

/* ======================
   CARD TITLE
====================== */

.form-card h3{
    margin-bottom:15px;
    color:#0f172a;
}

/* ======================
   MOBILE
====================== */

@media(max-width:768px){

    .surat-wrapper{
        max-width:100%;
    }

    .form-card{
        padding:18px;
    }

    .table{
        display:block;
        overflow-x:auto;
    }

}

</style>


@endsection
