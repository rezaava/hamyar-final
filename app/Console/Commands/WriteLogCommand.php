<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// use Illuminate\Support\Facades\Log;
use SoapClient;

class WriteLogCommand extends Command
{
    // نام کامند برای اجرا در ترمینال
    protected $signature = 'log:write';

    // توضیحی برای این کامند
    protected $description = 'testing cron job!';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $message = 'test cronjob';
        $client = new SoapClient("http://185.50.39.7/smsWebService.asmx?wsdl");
        $client->__SoapCall('sendSingleSMS',[array("username" => "ramin", "password" =>"123456",'domain'=>'sms.smsnegar', "messageBody" => $message,"recipientNumber" => "09927501130","senderNumber" => "10000000242564")]);

        // پیام نمونه‌ای که در لاگ ذخیره می‌شود
        // Log::info('test cron job executed!');

        // $this->info('test cron job executed!.');
    }
}
