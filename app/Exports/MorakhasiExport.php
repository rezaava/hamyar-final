<?php

namespace App\Exports;

use App\Driver;
use App\ExportRequest;
use App\Packing;
use App\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Morilog\Jalali\Jalalian;

class MorakhasiExport implements FromView,WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
//    public function collection()
//    {
//        return User::all();
//    }

    /**
     * @return View
     */
    public function view(): View
    {
        $morakhasiha = session()->get('morakhasiha');

        session()->forget('morakhasiha');
        return view('new.morakhasi.excell',compact('morakhasiha'));
    }


    /**
     * @return array
     */
    public function registerEvents(): array
    {
//        $styleArray = [
//            'Border' => [
////                'bold' => true,
//                'color' => array('rgb'=>'FF0000'),
//            ],
//        ];
//
        return [
            AfterSheet::class => function(AfterSheet $event) {

                $event->sheet->getStyle("A1:Z20")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                

            }
        ];
    }


    function convert($string) {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١','٠'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }
}
