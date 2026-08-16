<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;

class Pembeli extends Model
{
    use Authorizable, Notifiable;

    protected $table = 'pembelis';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'token',
        'expired_date',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'expired_date' => 'datetime',
    ];
}
