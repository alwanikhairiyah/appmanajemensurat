@extends('auth.layouts.pemohon')

@section('content')

<div class="surat-card">

<div class="header-surat">
    <i class="bi bi-envelope-paper-fill"></i>
    <h2>Ajukan Surat</h2>
</div>

<form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-grid">

        <div class="form-group">
            <label>Asal Surat</label>
            <input type="text" name="asal_surat" required>
        </div>

        <div class="form-group">
            <label>Tanggal Surat</label>
            <input type="date" name="tgl_surat" required>
        </div>

        <div class="form-group">
            <label>Nomor Surat</label>
            <input type="text" name="no_surat" required>
        </div>

        <div class="form-group">
            <label>Sifat Surat</label>
            <select name="sifat" required>
                <option value="">Pilih Sifat</option>
                <option value="tidak_ada">Tidak Ada</option>
                <option value="biasa">Biasa</option>
                <option value="penting">Penting</option>
                <option value="rahasia">Rahasia</option>
            </select>
        </div>

        <div class="form-group">
            <label>Perihal</label>
            <textarea name="isi" required></textarea>
        </div>

        <div class="form-group">
    <label>Upload File</label>

    <div class="upload-box">
        <i class="bi bi-cloud-arrow-up-fill"></i>

       <p>Unggah file berformat PDF, PNG, JPG, atau JPEG dengan ukuran maksimal 2 MB.</p>

        <input
            type="file"
            name="file"
            accept=".pdf,.png,.jpg,.jpeg"
            required>
    </div>
</div>

    </div>

    <div class="button-group">

        <button type="submit" class="btn-ajukan">
            Ajukan
        </button>

        <button type="reset" class="btn-batal">
            Batal
        </button>

    </div>

</form>

</div>

<style>

.surat-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.header-surat{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:30px;
}

.header-surat i{
    font-size:28px;
    color:#2c2c88;
}

.header-surat h2{
    margin:0;
    color:#2c2c88;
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
    font-weight:600;
    margin-bottom:8px;
    color:#444;
}

.form-group input,
.form-group select,
.form-group textarea{
    width:100%;
    padding:12px;
    border:1px solid #d9d9d9;
    border-radius:10px;
    font-size:14px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    outline:none;
    border-color:#5d83d8;
}

.form-group textarea{
    height:90px;
    resize:none;
}

.upload-box{
    border:2px dashed #d0d7e2;
    border-radius:12px;
    padding:20px;
    text-align:center;
    background:#fafbff;
}

.upload-box i{
    font-size:35px;
    color:#5d83d8;
}

.upload-box p{
    margin:10px 0;
    color:#555;
}

.upload-box input{
    border:none;
    padding:0;
}

.form-group small{
    margin-top:8px;
    color:#777;
}

.button-group{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.btn-ajukan{
    background:#5d83d8;
    color:white;
    border:none;
    padding:12px 35px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.btn-ajukan:hover{
    background:#4c72c6;
}

.btn-batal{
    background:#ff5b5b;
    color:white;
    border:none;
    padding:12px 35px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.btn-batal:hover{
    background:#e54848;
}

@media(max-width:768px){

    .form-grid{
        grid-template-columns:1fr;
    }

}

@media (max-width:768px){

    .surat-card{
        padding:20px;
        border-radius:15px;
    }

    .header-surat{
        flex-direction:column;
        align-items:center;
        text-align:center;
        gap:8px;
        margin-bottom:25px;
    }

    .header-surat i{
        font-size:32px;
    }

    .header-surat h2{
        font-size:24px;
    }

    .form-grid{
        grid-template-columns:1fr;
        gap:18px;
    }

    .form-group label{
        font-size:14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea{
        padding:14px;
        font-size:15px;
    }

    .form-group textarea{
        height:120px;
    }

    .upload-box{
        padding:18px;
    }

    .upload-box i{
        font-size:32px;
    }

    .upload-box p{
        font-size:13px;
        line-height:1.5;
    }

    .button-group{
        flex-direction:column;
        gap:12px;
    }

    .btn-ajukan,
    .btn-batal{
        width:100%;
        padding:14px;
        font-size:15px;
    }

}

@media (max-width:480px){

    .surat-card{
        padding:15px;
    }

    .header-surat h2{
        font-size:20px;
    }

    .header-surat i{
        font-size:28px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea{
        padding:12px;
        font-size:14px;
    }

    .upload-box{
        padding:15px;
    }

    .upload-box p{
        font-size:12px;
    }

    .btn-ajukan,
    .btn-batal{
        font-size:14px;
    }

}

</style>

@endsection
