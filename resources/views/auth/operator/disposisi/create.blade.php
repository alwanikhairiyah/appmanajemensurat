@extends('auth.layouts.operator')

@section('content')

<div class="form-card">

<div class="page-header">
    <h1>Disposisi Surat Masuk</h1>
    <p>Tentukan tujuan disposisi surat.</p>
</div>

<form action="{{ route('disposisi.store') }}"
      method="POST">

    @csrf

    <input type="hidden"
           name="id_surat_masuk"
           value="{{ $surat->id_surat_masuk }}">

    <div class="form-group">
        <label>Nomor Surat</label>
        <input type="text"
               class="form-control"
               value="{{ $surat->no_surat }}"
               readonly>
    </div>

    <div class="form-group">
        <label>Asal Surat</label>
        <input type="text"
               class="form-control"
               value="{{ $surat->asal_surat }}"
               readonly>
    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label>Tujuan Disposisi 1</label>

                <select name="tujuan_1"
                        class="form-control">

                    <option value="">
                        Pilih Jabatan
                    </option>

                    @foreach($jabatan as $j)
                        <option value="{{ $j->nama_jabatan }}">
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Tujuan Disposisi 2</label>

                <select name="tujuan_2"
                        class="form-control">

                    <option value="">
                        Pilih Jabatan
                    </option>

                    @foreach($jabatan as $j)
                        <option value="{{ $j->nama_jabatan }}">
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Tujuan Disposisi 3</label>

                <select name="tujuan_3"
                        class="form-control">

                    <option value="">
                        Pilih Jabatan
                    </option>

                    @foreach($jabatan as $j)
                        <option value="{{ $j->nama_jabatan }}">
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Tujuan Disposisi 4</label>

                <select name="tujuan_4"
                        class="form-control">

                    <option value="">
                        Pilih Jabatan
                    </option>

                    @foreach($jabatan as $j)
                        <option value="{{ $j->nama_jabatan }}">
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

    </div>

    <div class="form-group">
    <label>Sifat Surat</label>

    <input type="text"
           class="form-control"
           value="{{ strtoupper($surat->sifat) }}"
           readonly>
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
            Simpan Disposisi
        </button>

    </div>

</form>

</div>

<style>

.form-card{
    max-width:1000px;
    margin:auto;
    background:#fff;
    padding:35px;
    border-radius:24px;
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}

.page-header{
    margin-bottom:30px;
    padding-bottom:15px;
    border-bottom:1px solid #edf2f7;
}

.page-header h1{
    font-size:30px;
    font-weight:700;
    color:#1e293b;
    margin-bottom:6px;
}

.page-header p{
    color:#64748b;
    margin:0;
}

.row{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.col-md-6{
    flex:1;
    min-width:300px;
}

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.form-control{
    width:100%;
    padding:12px 15px;
    border:1px solid #dbe2ea;
    border-radius:14px;
    font-size:14px;
    transition:.3s;
    background:#fff;
}

.form-control:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,.12);
}

textarea.form-control{
    resize:none;
}

.button-group{
    display:flex;
    justify-content:flex-end;
    gap:12px;
    margin-top:30px;
}

.btn-kembali{
    padding:12px 22px;
    border-radius:12px;
    background:#e2e8f0;
    color:#334155;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.btn-kembali:hover{
    background:#cbd5e1;
    color:#0f172a;
}

.btn-simpan{
    border:none;
    padding:12px 25px;
    border-radius:12px;
    background:linear-gradient(
        135deg,
        #2563eb,
        #3b82f6
    );
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    box-shadow:0 10px 20px rgba(37,99,235,.25);
}

.btn-simpan:hover{
    transform:translateY(-2px);
}

.form-control[readonly]{
    background:#f8fafc;
    color:#475569;
}

/* ==========================
   RESPONSIVE
========================== */

@media(max-width:768px){

    .form-card{
        padding:20px;
        border-radius:18px;
    }

    .page-header{
        margin-bottom:20px;
    }

    .page-header h1{
        font-size:24px;
    }

    .page-header p{
        font-size:14px;
    }

    .row{
        flex-direction:column;
        gap:0;
    }

    .col-md-6{
        min-width:100%;
    }

    .form-group{
        margin-bottom:18px;
    }

    .form-control{
        font-size:14px;
        padding:12px;
    }

    textarea.form-control{
        min-height:120px;
    }

    .button-group{
        flex-direction:column-reverse;
        gap:12px;
    }

    .btn-kembali,
    .btn-simpan{
        width:100%;
        text-align:center;
        justify-content:center;
    }

}

@media(max-width:480px){

    .form-card{
        padding:15px;
    }

    .page-header h1{
        font-size:22px;
    }

    .page-header p{
        font-size:13px;
    }

    .form-group label{
        font-size:14px;
    }

    .form-control{
        font-size:13px;
    }

}
</style>


@endsection
