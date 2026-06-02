<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardMessage extends Model
{
    use HasFactory;
    
    public function getJalaliAttribute() {
        $jal = \Morilog\Jalali\Jalalian::forge($this->start)->format('%B %d، %Y');
        $temp = strtotime($this->start);
        $time = date('G:i:s', $temp);
        // return $this->attributes['jalalicreatedat'] = $jal." - ".$time;
 
 
        $jalend = \Morilog\Jalali\Jalalian::forge($this->end)->format('%B %d، %Y');
        $tempend = strtotime($this->end);
        $timeend = date('G:i:s', $tempend);
        // $v = Verta($this->start);
        // $t = $v->format('Y/n/j');
        // $start = $t;
        // $v = Verta($this->end);
        // $t = $v->format('Y/n/j');
        // $end = $t;
        return $this->attributes['jalali'] = [
            'start' => $jal." - ".$time,
            'end' => $jalend." - ".$timeend
        ];
    }
}
