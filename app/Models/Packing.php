<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Packing extends Model
{
    protected $table = 'packing';

    protected $fillable = [
        'size','grade','export_request_id','pallet_count','carton_in_pallet_count','tile_in_carton_count','carton_weight','carton_sqmeter','carton_count','sqm_count','unit_price','total_price','net_weight','gross_weight','description','havale'
    ];

    public function ExportRequest()
    {
        return $this->belongsTo(ExportRequest::class,'export_request_id','id');
    }
}
