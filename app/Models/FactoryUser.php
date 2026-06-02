<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactoryUser extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'factory_id',
    ];
        public function User()
    {
        return $this->belongsTo('App\Models\User','user_id','id');
    }

    public function Factory()
    {
        return $this->belongsTo('App\Models\Factory','factory_id','id');
    }

}
