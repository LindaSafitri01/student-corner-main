<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\WilayahBps;

class Admin extends Authenticatable
{
    use Notifiable, HasRoles, HasFactory;

    protected $guard_name = 'admin';

    protected $fillable = [
        'username',
        'password',
    ];

    public function wilayah()
    {
        return $this->belongsTo(WilayahBps::class);
    }
}
