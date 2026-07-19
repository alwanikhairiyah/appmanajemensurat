@if(auth()->user()->role == 'admin')
    @extends('auth.layouts.admin')
@else
    @extends('auth.layouts.operator')
@endif

@section('content')


<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">
                <i class="bi bi-plus-circle"></i>
                Tambah Surat Masuk
            </h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('operator.surat-masuk.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>No Surat</label>
                        <input
                            type="text"
                            name="no_surat"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Asal Surat</label>
                        <input
                            type="text"
                            name="asal_surat"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tanggal Surat</label>
                        <input
                            type="date"
                            name="tgl_surat"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tanggal Diterima</label>
                        <input
                            type="date"
                            name="tgl_diterima"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Sifat Surat</label>

                        <select
                            name="sifat"
                            class="form-select"
                            required>

                            <option value="">Pilih</option>
                            <option value="biasa">Biasa</option>
                            <option value="penting">Penting</option>
                            <option value="rahasia">Rahasia</option>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Jenis Surat</label>

                        <input
                            type="text"
                            name="jenis_surat"
                            class="form-control"
                            value="Umum">
                    </div>

                    <div class="col-12 mb-3">
                        <label>Isi Surat</label>

                        <textarea
                            name="isi"
                            rows="5"
                            class="form-control"
                            required></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label>Upload File</label>

                        <input
                            type="file"
                            name="file"
                            class="form-control">
                    </div>

                </div>

                <div class="d-flex justify-content-end">

                    <a href="{{ route('operator.surat-masuk') }}"
                       class="btn btn-secondary me-2">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-save"></i>
                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

<style>

.container{
    max-width: 1000px;
    margin: 30px auto;
}

.card{
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

.card-header{
    background: linear-gradient(135deg,#198754,#157347);
    color: white;
    padding: 18px 25px;
}

.card-header h4{
    margin: 0;
    font-size: 22px;
    font-weight: 600;
}

.card-body{
    padding: 25px;
}

.row{
    display: flex;
    flex-wrap: wrap;
    margin: -10px;
}

.col-md-6,
.col-12{
    padding: 10px;
    box-sizing: border-box;
}

.col-md-6{
    width: 50%;
}

.col-12{
    width: 100%;
}

label{
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-control,
.form-select{
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dcdcdc;
    border-radius: 10px;
    font-size: 15px;
    transition: .3s;
    outline: none;
    box-sizing: border-box;
}

.form-control:focus,
.form-select:focus{
    border-color: #198754;
    box-shadow: 0 0 0 3px rgba(25,135,84,.15);
}

textarea.form-control{
    resize: vertical;
}

.d-flex{
    display: flex;
}

.justify-content-end{
    justify-content: flex-end;
}

.me-2{
    margin-right: 10px;
}

.btn{
    padding: 11px 22px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    font-weight: 600;
    transition: .3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-success{
    background: #198754;
    color: white;
}

.btn-success:hover{
    background: #157347;
}

.btn-secondary{
    background: #6c757d;
    color: white;
}

.btn-secondary:hover{
    background: #5c636a;
}

.alert{
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger{
    background: #fde8e8;
    color: #b42318;
    border: 1px solid #f5c2c7;
}

@media(max-width:768px){

    .col-md-6{
        width:100%;
    }

    .d-flex{
        flex-direction:column;
    }

    .btn{
        width:100%;
        justify-content:center;
        margin-top:10px;
    }

}

.container{
    max-width:1000px;
    width:95%;
    margin:30px auto;
}

.card{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(135deg,#198754,#157347);
    color:#fff;
    padding:18px 25px;
}

.card-body{
    padding:25px;
}

.row{
    display:flex;
    flex-wrap:wrap;
    margin:-10px;
}

.col-md-6,
.col-12{
    padding:10px;
    box-sizing:border-box;
}

.col-md-6{
    width:50%;
}

.col-12{
    width:100%;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.form-control,
.form-select{
    width:100%;
    padding:12px;
    border:1px solid #d8d8d8;
    border-radius:10px;
    font-size:15px;
    box-sizing:border-box;
    transition:.3s;
}

.form-control:focus,
.form-select:focus{
    border-color:#198754;
    outline:none;
    box-shadow:0 0 0 3px rgba(25,135,84,.15);
}

textarea{
    resize:vertical;
    min-height:120px;
}

input[type=file]{
    padding:10px;
    background:#fafafa;
}

.text-muted{
    display:block;
    margin-top:6px;
    color:#6c757d;
    font-size:13px;
}

.d-flex{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:15px;
}

.btn{
    padding:11px 22px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    text-decoration:none;
    font-weight:600;
}

.btn-success{
    background:#198754;
    color:#fff;
}

.btn-success:hover{
    background:#157347;
}

.btn-secondary{
    background:#6c757d;
    color:#fff;
}

.btn-secondary:hover{
    background:#545b62;
}

.alert-danger{
    background:#fdecec;
    color:#842029;
    border:1px solid #f5c2c7;
    border-radius:10px;
    padding:15px;
    margin-bottom:20px;
}

/* Tablet */
@media (max-width:768px){

    .col-md-6{
        width:100%;
    }

    .container{
        width:95%;
    }

    .card-body{
        padding:18px;
    }

    .d-flex{
        flex-direction:column;
    }

    .btn{
        width:100%;
        text-align:center;
    }

}

/* HP */
@media (max-width:480px){

    .card-header h4{
        font-size:18px;
    }

    .form-control,
    .form-select{
        font-size:14px;
    }

    label{
        font-size:14px;
    }

}

</style>