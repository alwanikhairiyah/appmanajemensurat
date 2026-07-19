@extends('auth.layouts.admin')

@section('content')

<style>

.user-card{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.user-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.user-title{
    display:flex;
    align-items:center;
    gap:12px;
}

.user-title i{
    font-size:30px;
    color:#5b7fff;
}

.search-box{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.search-input{
    width:300px;
    padding:10px 15px;
    border:1px solid #ddd;
    border-radius:10px;
}

.btn-add{
    background:#6c8cff;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:20px;
    text-decoration:none;
}

.table{
    width:100%;
    border-collapse:collapse;
}

.table th{
    background:#3465e1;
    color:white;
    padding:12px;
}

.table td{
    padding:12px;
    border:1px solid #eee;
}

.btn-edit{
    background:#4d8bff;
    color:white;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
}

.btn-delete{
    background:#ff4d4f;
    color:white;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
}

.mobile-user-list{
    display:none;
}

.mobile-user-card{
    background:#fff;
    border-radius:18px;
    padding:18px;
    margin-bottom:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.mobile-user-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.mobile-user-header h3{
    margin:0;
    color:#3465e1;
    font-size:18px;
}

.mobile-user-header small{
    color:#777;
}

.mobile-user-header i{
    font-size:36px;
    color:#3465e1;
}

.mobile-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
    gap:10px;
}

.mobile-item strong{
    color:#555;
}

.mobile-item span{
    text-align:right;
    word-break:break-word;
}

.mobile-action{
    display:flex;
    gap:10px;
    margin-top:18px;
}

.mobile-action form{
    margin:0;
}

.mobile-action .btn-edit,
.mobile-action .btn-delete{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:6px;
    border:none;
    cursor:pointer;
}

@media(max-width:768px){

    .table{
        display:none;
    }

    .mobile-user-list{
        display:block;
    }

    .user-header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .btn-add{
        width:100%;
        text-align:center;
    }

    .search-box{
        flex-direction:column;
    }

    .search-input{
        width:100%;
    }

}

</style>

<div class="user-card">

    <div class="user-header">

        <div class="user-title">

            <i class="bi bi-people"></i>

            <h2>Manajemen User</h2>

        </div>

        <a href="{{ route('user.create') }}"
   class="btn-add">

            + Tambah User

        </a>

    </div>

    <form method="GET">

        <div class="search-box">

            <input type="text"
                   name="search"
                   placeholder="Search..."
                   class="search-input"
                   value="{{ request('search') }}">

        </div>

    </form>

    <table class="table">

        <thead>

            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Level</th>
                <th>Tindakan</th>
            </tr>

        </thead>

        <tbody>

        @forelse($users as $user)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $user->username }}
                </td>

                <td>
                    {{ $user->nama }}
                </td>

                <td>
                    {{ $user->nip }}
                </td>

                <td>
                    {{ ucfirst($user->role) }}
                </td>

                <td>
<a href="{{ route('user.edit',$user->id_user) }}"
   class="btn-edit">
    Edit
</a>

<form action="{{ route('user.destroy',$user->id_user) }}"
      method="POST"
      style="display:inline-block;">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="btn-delete"
            onclick="return confirm('Yakin ingin menghapus user ini?')">

        Hapus

    </button>

</form>

        @empty

            <tr>

                <td colspan="6"
                    align="center">

                    Tidak ada data user

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    <div class="mobile-user-list">

@forelse($users as $user)

<div class="mobile-user-card">

    <div class="mobile-user-header">

        <div>
            <h3>{{ $user->nama }}</h3>
            <small>{{ ucfirst($user->role) }}</small>
        </div>

        <i class="bi bi-person-circle"></i>

    </div>

    <div class="mobile-item">
        <strong>Username</strong>
        <span>{{ $user->username }}</span>
    </div>

    <div class="mobile-item">
        <strong>NIP</strong>
        <span>{{ $user->nip }}</span>
    </div>

    <div class="mobile-item">
        <strong>Role</strong>
        <span>{{ ucfirst($user->role) }}</span>
    </div>

    <div class="mobile-action">

        <a href="{{ route('user.edit',$user->id_user) }}"
           class="btn-edit">

            <i class="bi bi-pencil-fill"></i>
            Edit

        </a>

        <form action="{{ route('user.destroy',$user->id_user) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button class="btn-delete"
                    onclick="return confirm('Yakin ingin menghapus user ini?')">

                <i class="bi bi-trash-fill"></i>
                Hapus

            </button>

        </form>

    </div>

</div>

@empty

<div class="mobile-empty">

    Tidak ada data user

</div>

@endforelse

</div>

</div>

@endsection