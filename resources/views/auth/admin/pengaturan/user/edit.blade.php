@extends('auth.layouts.admin')

@section('content')

<style>

.form-card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.form-title{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:25px;
}

.form-title i{
    font-size:30px;
    color:#5b7fff;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
}

.form-control{
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
}

.form-text{
    font-size:12px;
    color:#666;
    margin-top:5px;
}

.button-group{
    margin-top:25px;
    display:flex;
    gap:10px;
}

.btn-update{
    background:#5b7fff;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
}

.btn-update:hover{
    background:#4a6df0;
}

.btn-kembali{
    background:#dc3545;
    color:white;
    padding:12px 25px;
    border-radius:10px;
    text-decoration:none;
}

.btn-kembali:hover{
    background:#c82333;
    color:white;
}

@media(max-width:768px){

    .form-grid{
        grid-template-columns:1fr;
    }

}

</style>

<div class="form-card">

    <div class="form-title">

        <i class="bi bi-pencil-square"></i>

        <h2>Update User</h2>

    </div>

    <form action="{{ route('user.update',$user->id_user) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       value="{{ old('username',$user->username) }}">

            </div>

            <div class="form-group">

                <label>Nama Lengkap</label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ old('nama',$user->nama) }}">

            </div>

            <div class="form-group">

                <label>NIP</label>

                <input type="text"
                       name="nip"
                       class="form-control"
                       value="{{ old('nip',$user->nip) }}">

            </div>

            <div class="form-group">

                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email',$user->email) }}">

            </div>

            <div class="form-group">

    <label>No HP</label>

    <input type="text"
           name="no_hp"
           class="form-control"
           value="{{ $user->jabatan->no_hp ?? '' }}">

</div>

            <div class="form-group">

                <label>Password Baru</label>

                <input type="password"
                       name="password"
                       class="form-control">

                <small class="form-text">
                    Kosongkan jika tidak ingin mengubah password.
                </small>

            </div>

            <div class="form-group">

                <label>Role</label>

                <select name="role"
                        class="form-control">

                    <option value="pegawai"
                        {{ $user->role == 'pegawai' ? 'selected' : '' }}>
                        Pegawai
                    </option>

                    <option value="pejabat"
                        {{ $user->role == 'pejabat' ? 'selected' : '' }}>
                        Pejabat
                    </option>

                </select>

            </div>

        </div>

        <div class="button-group">

            <button type="submit"
                    class="btn-update">

                Update User

            </button>

            <a href="{{ route('user.index') }}"
               class="btn-kembali">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection