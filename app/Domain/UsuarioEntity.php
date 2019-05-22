<?php

namespace App\Domain;

use App\Notifications\MailPasswordResetNotification;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class UsuarioEntity
 * @package App\Domain
 */
class UsuarioEntity extends Authenticatable
{
    use Notifiable;
    use HasRoles;

    /**
     * @var string
     */
    protected $table = 'tb_usuario';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new MailPasswordResetNotification($token));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profissional()
    {
        return $this->hasOne('App\Domain\ProfissionalEntity', 'id_usuario', 'id');
    }
}
