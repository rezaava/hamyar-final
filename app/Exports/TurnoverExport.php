<?php

namespace App\Exports;

use App\ExportRequest;
use App\Factory;
use App\FactoryUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Morilog\Jalali\Jalalian;

class TurnoverExport implements FromView,WithEvents
{

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * @param $string
     * @return mixed
     */
    function convert($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }

    /**
     * @return View
     */
    public function view(): View
    {
        if(session()->has("f_id")) {
            $type=1;
            $id = session()->get('f_id');
            $factory=null;

            $factory = Factory::find($id);
            $transactions = $factory->transactions()->orderBy('id','Desc')->get();

            foreach ($transactions as $item){
                $ff = Factory::where('id', $item->factory_id)->first();
                if ($ff)
                    $item['factory'] = $ff->name;
                else
                    $item['factory'] = "ناشناس";

                $jal = Jalalian::forge($item->created_at)->format('%B %d، %Y');
                $temp = strtotime($item->created_at);
                $time = date('G:i:s', $temp);
                $item['jalali']= $jal." - ".$time;
            }
            return view('panel.financial.turnoverExcel', compact('transactions', 'factory','type'));

            
        }    
        
        
        
        $request = $this->request;
        if (session()->has("turnoverId"))
            $id = session()->get("turnoverId");
        $user = Auth::user();
        $type=2;
        $role = $user->roles()->first()->name;
        $factories = Factory::all();
        if ($user->hasRole('manager|financial')){
            $factory = FactoryUser::where('user_id',$user->id)->first();
            $factory = Factory::findOrFail($factory->factory_id);
            if ($request->start && $request->end) {
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                foreach ($result as $res)
                {
                    $res->append("fee");
                }
                return view('panel.financial.turnoverExcel',compact('factories','role','result'));
            } else {
                return view('panel.financial.turnoverExcel',compact('factories','role'));
            }
        }
        if (isset($id)) {
            $factory = Factory::findOrFail($id);
            $start = explode("/", $request->start);
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
            $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                $query->where('final_status', '!=', 1)->orWhere('final_status', null);
            })->where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
            foreach ($result as $res)
            {
                $res->append("fee");
            }
            foreach ($result as $item)
                $item->append('cars_count')->toArray();
//            return $result;
            return view('panel.financial.turnoverExcel', compact('factories', 'role', 'result'));
        } elseif (!isset($id) && (Auth::user()->hasRole('admin') || Auth::user()->hasRole('hamyar_admin'))) {
            if ($request->start && $request->end) {
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                foreach ($result as $res)
                {
                    $res->append("fee");
                }
                return view('panel.financial.turnoverExcel', compact('factories', 'role','type', 'result'));
            }
            return view('panel.financial.turnoverExcel', compact('factories', 'role','type'));
        } else {
            abort(500);
        }
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        // TODO: Implement registerEvents() method.
        return [
            AfterSheet::class => function(AfterSheet $event) {

            }
        ];
    }
}
