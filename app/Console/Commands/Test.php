<?php

namespace App\Console\Commands;  // توجه: C بزرگ (Commands) نه commands

use App\Driver;
use App\ExportRequest;
use App\Factory;
use App\FactoryUser;
use App\Packing;
use App\User;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;
use SoapClient;

class test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:run';  // این خط را اضافه کنید

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test command';  // این خط را اضافه کنید (اختیاری)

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
        Log::info('aaaa');
    }
}