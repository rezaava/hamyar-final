<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    use HasFactory;
    public function Request()
    {
        return $this->hasMany('App\Models\ExportRequest');
    }

    public function FactoryUser()
    {
        return $this->hasMany('App\Models\FactoryUser');
    }

    public function imports() {
        return $this->hasMany("App\Models\Import");
    }

    public function RoleFactory()
    {
        return $this->hasMany('App\Models\RoleFactory');
    }

    public function api() {
        return $this->hasMany("App\Models\FactoryApi");
    }

    public function payments() {
        return $this->hasMany("App\Models\Payment");
    }
    public function fees() {
        return $this->hasMany("App\Models\Fee");
    }

    public function transactions() {
        return $this->hasMany("App\Models\Transaction");
    }

}
