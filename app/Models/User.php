<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'petugas';
    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function loginOtps()
    {
        return $this->hasMany(LoginOtp::class, 'nip', 'nip');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'nip', 'nip');
    }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'nip', 'nip');
    }
}
