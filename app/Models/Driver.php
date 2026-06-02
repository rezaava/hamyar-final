<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'seen',
        'seener_id',
        'car_number',
        'transit',
        'meli_code',
        'phone_number',
        'trailer_type',
        'pallet_count',
        'null_weight',
        'full_weight',
        'ghabzebaskol_name',
        'export_request_id',
        'created_at',
        'updated_at'
    ];
    public function exportRequest()
    {
        return $this->belongsTo(ExportRequest::class);
    }
    protected $guarded = [];
}
