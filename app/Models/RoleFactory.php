<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleFactory extends Model
{
    protected $table = 'role_factory';

    protected $fillable = [
        'factory_role_id','factory_id'
    ];

    public function FactoryRole()
    {
        return $this->belongsTo('App\Models\FactoryRole','factory_role_id','id');
    }

    public function Factory()
    {
        return $this->belongsTo('App\Models\Factory','factory_id','id');
    }
}
