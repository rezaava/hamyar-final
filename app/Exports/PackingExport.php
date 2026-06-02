<?php

namespace App\Exports;

use App\Models\Driver;
use App\Models\ExportRequest;
use App\Models\Packing;
use App\Models\User;
use App\Models\Border;
use App\Models\Country;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Morilog\Jalali\Jalalian;

class PackingExport implements FromView,WithEvents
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
        $id = session()->get('id');
        $export = ExportRequest::select('id','type','tarkhis_bijak','tarkhiskar_id','country','factory_id','border','owner_name','owner_family','created_at','is_yazd','is_plomp','mahmole')->with('Factory:id,name')->where('id',$id)->first();
        session()->forget('id');
        $tarkhiskar=User::find($export->tarkhiskar_id);
        $date = Jalalian::forge($export->created_at)->format('Y/m/d');
        $packing_list = Packing::where('export_request_id',$export->id);
        $packing_count = $packing_list->count();
        $packing_list = $packing_list->get();
        $drivers = Driver::where('export_request_id',$export->id)->get();
        session()->put('packing_count',$packing_count);
        $sum = [
            'sumQTY' => 0,
            'sumCOP' => 0,
            'sumTIP' => 0,
            'sumWEC' => 0,
            'sumSQ' => 0,
            'sumCartons' => 0,
            'sumSQM' => 0,
            'totalPrice' => 0,
            'net' => 0,
            'gross' => 0
        ];
        foreach ($packing_list as $packing){
            $total = str_replace(",","",$packing->total_price);
            $total = str_replace("٫",".",$total);
            $total = str_replace("٬","",$total);
            $total = $this->convert($total);
            $sum['sumQTY'] += $packing->pallet_count;
            $sum['sumCOP'] += $packing->carton_in_pallet_count;
            $sum['sumTIP'] += $packing->tile_in_carton_count;
            $sum['sumWEC'] += $packing->carton_weight;
            $sum['sumSQ'] += $packing->carton_sqmeter;
            $sum['sumCartons'] += $packing->carton_count;
            $sum['sumSQM'] += $packing->sqm_count;
            $sum['totalPrice'] += (float)$total;
            $sum['net'] += $packing->net_weight;
            $sum['gross'] += $packing->gross_weight;
       }
       $sum['totalPrice'] = number_format($sum['totalPrice'],2);
        Log::info("excel");
        Log::info($export);
        $border=Border::find($export->border);
        if($border)
            $bordername=$border->name;
        else
            $bordername=$export->border;

        $country=Country::find($export->country);
        if($country)
            $countryname=$country->name;
        else
            $countryname=$export->country;
        return view('requests.packing',compact('export','tarkhiskar','date','packing_list','drivers','sum','countryname','bordername'));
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
                $event->sheet->getRowDimension("1")->setRowHeight(50);
                $event->sheet->getRowDimension("2")->setRowHeight(25);
                $event->sheet->getRowDimension("3")->setRowHeight(25);
                $event->sheet->getRowDimension("4")->setRowHeight(25);
                $event->sheet->getRowDimension("5")->setRowHeight(20);
                $event->sheet->getColumnDimension('A')->setWidth(12);
                $event->sheet->getColumnDimension('b')->setWidth(12);
                $event->sheet->getColumnDimension('c')->setWidth(12);
                $event->sheet->getColumnDimension('d')->setWidth(12);
                $event->sheet->getColumnDimension('e')->setWidth(12);
                $event->sheet->getColumnDimension('f')->setWidth(12);
                $event->sheet->getColumnDimension('g')->setWidth(12);
                $event->sheet->getColumnDimension('h')->setWidth(12);
                $event->sheet->getColumnDimension('i')->setWidth(12);
                $event->sheet->getColumnDimension('j')->setWidth(12);
                $event->sheet->getColumnDimension('k')->setWidth(12);
                $event->sheet->getColumnDimension('l')->setWidth(12);
                $event->sheet->getColumnDimension('m')->setWidth(12);
                $event->sheet->getColumnDimension('n')->setWidth(12);
                $event->sheet->getStyle("A1")->getFont()->setName("Ventilate");
                $event->sheet->getStyle("A2")->getFont()->setName("CG Times");
                $event->sheet->getStyle("A2")->getFont()->setSize(28);
                $event->sheet->getStyle("A1:N1")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A1:N1")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);;
                $event->sheet->getStyle("A1")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A1")->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A2:A3")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("I2")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("N2")->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("I3")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("N3")->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("N1")->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A4")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("C4")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("F4")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A4:B4")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("A4:B4")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("C4:E4")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("C4:E4")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("F4:H4")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("F4:H4")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("I4")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("I4")->getBorders()->getLeft()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("I4")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("J4")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("J4")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("K4:N4")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("K4:N4")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $event->sheet->getStyle("N4")->getBorders()->getRight()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
                $yellow = 6 + session()->get('packing_count') + 1;
                session()->forget('packing_count');
                $event->sheet->getStyle("A6:N".($yellow-1))->getFont()->setName("Arial");
                $event->sheet->getStyle("A6:N6")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle("A6:N6")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFFFCC00');
                $event->sheet->getStyle("A$yellow:N$yellow")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFFFCC00');
                $event->sheet->getStyle("A".($yellow+2).":N".($yellow+2))->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFFFCC00');
                $event->sheet->getStyle("A1")->getFont()->setSize(36);
                $event->sheet->getStyle("A6:N".($yellow-1))->getFont()->setSize(9);
                $event->sheet->getStyle("A2")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A5")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A6:N9")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A11:N100")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle('A1:Z1000')->getAlignment()->setWrapText(true);
                $event->sheet->getStyle("A2")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle("I2")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle("I3")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle("A4:N4")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $event->sheet->getStyle("A6:N6")->getFont()->setBold(true);
                $event->sheet->getStyle("A1:z5")->getFont()->setBold(true);
                $event->sheet->getStyle("A".($yellow+2).":N".($yellow+2))->getFont()->setBold(true);
                $event->sheet->getStyle("A".($yellow).":N".($yellow))->getFont()->setBold(true);

                //sum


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
