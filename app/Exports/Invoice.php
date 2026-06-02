<?php

namespace App\Exports;

use App\Models\ExportRequest;
use App\Models\Packing;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Morilog\Jalali\Jalalian;

class Invoice implements FromView,WithEvents
{
    /**
     * @return View
     */
    public function view(): View
    {
        $id = session()->get('id');
        $export = ExportRequest::select('id','country','factory_id','border','owner_name','owner_family','created_at')->with('Factory:id,name')->where('id',$id)->first();
        session()->forget('id');
        $date = Jalalian::forge($export->created_at)->format('Y/m/d');
        $packing_list = Packing::where('export_request_id',$export->id);
        $packing_count = $packing_list->count();
        $packing_list = $packing_list->get();
        session()->put('packing_count',$packing_count);
        $sum = [
            'sumCartons' => 0,
            'sumSQM' => 0,
            'totalPrice' => 0,
        ];
        foreach ($packing_list as $packing){
            $total = str_replace(",","",$packing->total_price);
            $total = str_replace("٫",".",$total);
            $total = str_replace("٬","",$total);
            $total = $this->convert($total);
            $sum['sumCartons'] += $packing->carton_count;
            $sum['sumSQM'] += $packing->sqm_count;
            $sum['totalPrice'] += (float)$total;
        }
        $sum['totalPrice'] = number_format($sum['totalPrice'],2);
        return view('invoice',compact('packing_list','export','date','sum'));
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {

//        Log::debug($packing_count);
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $packing_count = session()->get('packing_count');
                session()->forget('packing_count');
                $event->sheet->getStyle("A1")->getFont()->setSize(36);
                $event->sheet->getRowDimension("1")->setRowHeight(50);
                $event->sheet->getRowDimension("5")->setRowHeight(20);
                $event->sheet->getColumnDimension('A')->setWidth(12);
                $event->sheet->getColumnDimension('b')->setWidth(12);
                $event->sheet->getColumnDimension('c')->setWidth(12);
                $event->sheet->getColumnDimension('d')->setWidth(12);
                $event->sheet->getColumnDimension('e')->setWidth(12);
                $event->sheet->getColumnDimension('f')->setWidth(20);
                $event->sheet->getColumnDimension('g')->setWidth(15);
                $event->sheet->getColumnDimension('h')->setWidth(12);
                $event->sheet->getStyle("A1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A5:H8")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A9:H9")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A10:H".($packing_count + 11))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A1:Z1000')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle("A9:H9")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("B9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("C9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("D9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("E9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("F9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("G9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("H9")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("H9")->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A9:H9")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A10:A".($packing_count + 10))->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("H10:H".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A".($packing_count + 10).":H".($packing_count + 10))->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A".($packing_count + 10).":H".($packing_count + 10))->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("E".($packing_count + 10))->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("E".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("F".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("G".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("H".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A1:A".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("B1:B".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("C1:C".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("D1:D".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("E1:E".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("F1:F".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("G1:G".($packing_count + 10))->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
                $event->sheet->getStyle("A10:A".($packing_count + 11))->getFont()->setName("Arial");
            },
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
