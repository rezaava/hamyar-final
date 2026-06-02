<?php

namespace App\Console\Commands;

use App\Models\Driver;
use App\Models\ExportRequest;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\Packing;
use App\Models\User;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;
use SoapClient;

class Statistics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     protected $signature = 'statistics:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'get statistics and send as sms';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        Log::info('shoro');
        $managers = User::whereHas('Role', function ($role) {
            $role->where('name', 'manager');
        })->where('active',1)->get();
                Log::info($managers);



//        $managers = User::whereIn('id',[9])->get();
        $current_date_time = Carbon::now();
        $jDate = CalendarUtils::strftime('Y-m-d', strtotime($current_date_time->toDateTimeString()));
        $today = $current_date_time->format('Y-m-d');
        foreach ($managers as $manager){

            try {
                $this->send($manager , $today , $jDate);
            } catch (\Exception $e) {

            }

        }
    }

    public function send($manager , $today , $jDate){
        $fu = FactoryUser::where('user_id',$manager->id)->first();
                Log::info('shoro222222');

        $factory = Factory::find($fu->factory_id);
        if (!$factory || $factory->active == 0)
            return;
            
                    Log::info('shoro3333');
                    Log::info($manager);

//            $result = ExportRequest::WhereDate('created_at',Carbon::today())->where('status',1)->where(function ($query) {
//                $query->where('final_status', '!=', 1)->orWhere('final_status', null);
//            })->whereDate('created_at',$today)->where('factory_id', $factory->id)->get();
        $result = ExportRequest::whereDate('created_at',$today)->where('factory_id', $factory->id)->get();
        $count_cars = 0;
        $price = 0;
        $area = floatval(0);
        $result = $result->pluck('id');
                                    Log::info('shoro444');

        foreach ($result as $id) {
            $cars = Driver::where('export_request_id', $id)->count();
            $count_cars += $cars;
            $packing = Packing::where('export_request_id', $id)->pluck('total_price');
            $id_price = 0;
            foreach ($packing as $pack) {
                $pr = str_replace(",", "", $pack);
                $pr = (int)$pr;
                $id_price += $pr;
            }
            $areaa = Packing::where('export_request_id', $id)->sum('sqm_count');
            $area += floatval($areaa);
            $price += $id_price;
        }
        $message = "با عرض سلام و خسته نباشید\nمدیریت محترم شرکت $factory->name\nبار های صادراتی آن شرکت مورخ $jDate بشرح ذیل می باشد.\nتعداد ماشین : $count_cars\nمتراژ : $area\nارزش دلاری : $price\nجهت دریافت آمار تکمیلی می توانید به پنل همیار ترخیص مراجعه فرمایید.\nهمیار شما همیار ترخیص";
                            Log::info('shoro555');
                            try {
            $client = new SoapClient("http://sms.smsnegar.ir/smsWebService.asmx?wsdl");
        $client->__SoapCall('sendSingleSMS',[array("username" => "ramin", "password" =>"R@min10300",'domain'=>'sms.smsnegar', "messageBody" => $message,"recipientNumber" => "$manager->mobile","senderNumber" => "10000000242564")]);
        } catch (\Throwable $th) {
        }

          
        
        
                             Log::info('shoro666');

         

    }
}
