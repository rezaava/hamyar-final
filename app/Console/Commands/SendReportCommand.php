<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Log;

class SendReportCommand extends Command
{
    // نامی که برای اجرا در artisan استفاده می‌کنیم
    protected $signature = 'report:send';

    // توضیح درباره عملکرد این دستور
    protected $description = 'Send daily reports via email and log execution.';

    public function handle()
    {
        // پیام لاگ برای تست
        Log::info("Cron Job Executed: " . now());

        // پیام در ترمینال برای تست دستی
        $this->info("Report sent successfully at " . now());
    }
}
