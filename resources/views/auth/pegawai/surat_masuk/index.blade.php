@extends('auth.layouts.pegawai')

@section('content')

<div class="surat-masuk-page">

<div class="page-header">
    <h1>Surat Masuk</h1>
    <p>Daftar surat masuk yang telah disetujui dan siap ditindaklanjuti.</p>
</div>

<div class="card">

    @if(session('success'))
        <div class="alert-success-custom">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>No Surat</th>
                    <th>Asal Surat</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

@forelse($suratMasuk as $surat)

<tr>

    <td data-label="No">
        {{ $loop->iteration }}
    </td>

    <td data-label="No Surat">
        {{ $surat->no_surat }}
    </td>

    <td data-label="Asal Surat" class="asal-surat">
    {{ $surat->asal_surat }}

    @if(!$surat->suratKeluar)
        <span class="badge-baru">Baru</span>
    @endif
</td>

    <td data-label="Tanggal">
        {{ date('d-m-Y',strtotime($surat->tgl_surat)) }}
    </td>

    <td data-label="Status">
        <span class="status">
            {{ ucfirst($surat->status) }}
        </span>
    </td>

    <td data-label="Aksi">

        <div class="aksi">

            @if($surat->file)

            <a href="{{ asset('uploads/surat_masuk/'.$surat->file) }}"
               target="_blank"
               class="btn-info-custom"
               title="Lihat File">

                <i class="bi bi-file-earmark-pdf-fill"></i>

            </a>

            @endif

            <a href="{{ route('pegawai.format',['id_surat_masuk'=>$surat->id_surat_masuk]) }}"
               class="btn-primary-custom"
               title="Buat Surat">

                <i class="bi bi-send-fill"></i>

            </a>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="6" class="kosong">

        Belum ada surat masuk.

    </td>

</tr>

@endforelse

</tbody>

        </table>

    </div>

</div>

</div>

<style>

.surat-masuk-page{
    padding:10px;
}

/* HEADER */

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:30px;
    font-weight:700;
    color:#243b7c;
    margin-bottom:5px;
}

.page-header p{
    color:#6b7280;
}

/* CARD */

.surat-masuk-page .card{
    background:#fff;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    padding:20px;
    overflow:hidden;
}

/* TABLE */

.surat-masuk-page table{
    width:100%;
    border-collapse:collapse;
}

.surat-masuk-page thead{
    background:#243b7c;
}

.surat-masuk-page th{
    padding:15px;
    color:#fff;
    text-align:center;
    font-weight:600;
}

.surat-masuk-page td{
    padding:16px;
    border-bottom:1px solid #ececec;
    text-align:center;
    white-space:normal;
    word-break:break-word;
}

.surat-masuk-page tbody tr{
    transition:.3s;
}

.surat-masuk-page tbody tr:hover{
    background:#f8fbff;
}

/* STATUS */

.status{
    background:#d1fae5;
    color:#166534;
    padding:6px 15px;
    border-radius:50px;
    font-size:13px;
    font-weight:600;
}

/* BUTTON */

.aksi{
    display:flex;
    justify-content:center;
    gap:8px;
}

.btn-info-custom,
.btn-primary-custom{

    width:42px;
    height:42px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:10px;
    text-decoration:none;
    color:#fff;

    transition:.3s;

}

.btn-info-custom{
    background:#06b6d4;
}

.btn-primary-custom{
    background:#2563eb;
}

.btn-info-custom:hover,
.btn-primary-custom:hover{

    transform:translateY(-2px);

    color:#fff;
}

/* ALERT */

.alert-success-custom{
    background:#dcfce7;
    color:#166534;
    border-radius:12px;
    padding:14px 18px;
    margin-bottom:20px;
}

/* EMPTY */

.kosong{
    text-align:center;
    padding:40px;
    color:#888;
}

/* ======================= */
/* RESPONSIVE MOBILE CARD  */
/* ======================= */

@media(max-width:768px){

.page-header h1{
    font-size:24px;
}

.surat-masuk-page .table-responsive{
    overflow:visible;
}

.surat-masuk-page table,
.surat-masuk-page thead,
.surat-masuk-page tbody,
.surat-masuk-page th,
.surat-masuk-page td,
.surat-masuk-page tr{
    display:block;
    width:100%;
}

.surat-masuk-page thead{
    display:none;
}

.surat-masuk-page tbody tr{

    background:#fff;

    border-radius:15px;

    margin-bottom:18px;

    padding:15px;

    box-shadow:0 5px 18px rgba(0,0,0,.08);

}

.surat-masuk-page td{

    display:flex;

    justify-content:space-between;

    align-items:center;

    border:none;

    border-bottom:1px solid #f0f0f0;

    text-align:right;

    padding:12px 0;

}

.surat-masuk-page td:last-child{

    border-bottom:none;

}

.surat-masuk-page td::before{

    content:attr(data-label);

    font-weight:700;

    color:#243b7c;

    text-align:left;

}

.aksi{

    justify-content:flex-end;

    gap:8px;

}

.btn-info-custom,
.btn-primary-custom{

    width:40px;

    height:40px;

}

.kosong{

    text-align:center !important;

}

}

.badge-baru{

    display:inline-block;

    margin-left:8px;

    padding:4px 10px;

    background:#ef4444;

    color:#fff;

    font-size:11px;

    border-radius:30px;

    font-weight:600;

    animation:pulse 1.5s infinite;

}

@keyframes pulse{

    0%{
        transform:scale(1);
        opacity:1;
    }

    50%{
        transform:scale(1.08);
        opacity:.8;
    }

    100%{
        transform:scale(1);
        opacity:1;
    }

    .asal-surat{
    max-width:260px;
    white-space:normal;
    word-break:break-word;
    line-height:1.5;
}

}



</style>

@endsection