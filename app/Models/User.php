<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'tbl_user';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'id_jabatan',
        'username',
        'email',
        'no_hp',
        'password',
        'nama',
        'nip',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    public function jabatan()
{
    return $this->belongsTo(
        Jabatan::class,
        'id_jabatan',
        'id_jabatan'
    );
}
}