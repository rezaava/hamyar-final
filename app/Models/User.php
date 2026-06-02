<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;

class User extends Authenticatable implements LaratrustUser
{
    use HasRolesAndPermissions;
    use HasApiTokens, HasFactory, Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function Role()
    {
        return $this->belongsToMany('App\Models\Role');
    }

    public function ExportRequest()
    {
        return $this->hasMany('App\Models\ExportRequest');
    }

    public function FactoryUser()
    {
        return $this->hasMany('App\Models\FactoryUser');
    }

    public function Factory()
    {
        return $this->belongsToMany('App\Models\Factory','factory_users');
    }

    public function getFullNameAttribute()
    {
        return $this->name.' '.$this->family;
    }

    public function getConfirmNumberAttribute()
    {
        $cn = ExportRequest::where('seconder_id',$this->id)->count();
        return $this->attributes['confirm_number'] = $cn;
    }

    public function getSeenNumberAttribute()
    {
        $sn = ExportRequest::where('seener_id',$this->id)->count();
        return $this->attributes['seen_number'] = $sn;
    }

    public function border() {
        return $this->belongsToMany("App\Models\Border")->using("App\Models\BorderUser");
    }
    public function getBorderNameAttribute() {
        $border = $this->border()->first();
        return $this->attributes['border_name'] = $border->name;
    }
}
