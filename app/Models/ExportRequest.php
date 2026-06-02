<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ExportRequest extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'type', 'status', 'gomrok_khoroji', 'arz', 'arzesh_ghalam', 'arzesh_gomroki',
        'factory_id', 'user_id', 'country', 'border', 'tarkhiskar_id', 'tarkhis_bijak',
        'ghabzebaskol_upload', 'kotaj_number', 'bijak_upload', 'declaration_upload',
        'packinglist_upload', 'owner_name', 'owner_family', 'owner_mobile', 'seen',
        'seener_id', 'seconder_id', 'factor_upload', 'certification_upload',
        'coordinate_upload', 'shenase_nameh', 'tranship_upload', 'final_status',
        'penalty_price', 'penalty_reason', 'date', 'pay_id', 'esterdad_kotaj_number',
        'esterdad_date', 'temp_kotaj_number', 'temp_date', 'dec_description',
        'receiver_name', 'receiver_tel', 'rec_call', 'driver_call', 'is_yazd',
        'is_plomp', 'mahmole', 'created_at', 'updated_at', 'deleted_at'
    ];

    protected $appends = ['jalalicreatedat','jalaliupdatedat'];

    public function Factory() {
        return $this->belongsTo('App\Models\Factory','factory_id','id');
    }

    public function User()
    {
        return $this->belongsTo('App\Models\User','user_id','id');
    }

    public function Driver()
    {
        return $this->hasMany('App\Models\Driver');
    }

    public function Packing()
    {
        return $this->hasMany('App\Models\Packing');
    }

    public function getCreateDateAttribute()
    {
        $date = Jalalian::now()->format('Y/m/d');
        return $date;
    }

    public function getJalaliCreatedAtAttribute()
    {
        $jal = \Morilog\Jalali\Jalalian::forge($this->created_at)->format('%B %d، %Y');
        $temp = strtotime($this->created_at);
        $time = date('G:i:s', $temp);
        return $this->attributes['jalalicreatedat'] = $jal." - ".$time;
    }

    public function getJalaliUpdatedAtAttribute()
    {
        $jal = \Morilog\Jalali\Jalalian::forge($this->updated_at)->format('%B %d، %Y');
        $temp = strtotime($this->updated_at);
        $time = date('G:i:s', $temp);
        return $this->attributes['jalaliupdatedat'] = $jal." - ".$time;
    }

    public function getCarsCountAttribute()
    {
        $drivers = Driver::where('export_request_id',$this->id)->count();
        return $this->attributes['cars_count'] = $drivers;
    }

    public function getSeenerNameAttribute()
    {
        if ($this->seener_id){
            $user = User::find($this->seener_id);
            return $this->attributes['seener_name'] = $user->name." ".$user->family;
        }
        return $this->attributes['seener_name'] = null;
    }

    public function getFeeAttribute()
    {
        $fee=Fee::where('start','<',$this->created_at)->where('end','>',$this->created_at)->first();
        if($fee)
            return $this->attributes['fee'] = $fee->price;
        else
            return $this->attributes['fee'] = '0';
    }

}
