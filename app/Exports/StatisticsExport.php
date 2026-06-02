<?php

namespace App\Exports;

use App\Models\Border;
use App\Models\Country;
use App\Models\Driver;
use App\Models\ExportRequest;
use App\Models\Packing;
use App\Models\Factory;
use App\Models\FactoryUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Morilog\Jalali\Jalalian;

class StatisticsExport implements FromView, WithEvents
{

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
        $json = session()->get('packingExport');
        session()->forget('packingExport');

        if ($json['border']) {
            $border = Border::find($json['border']);
        }
        if ($json['country']) {
            $country = Country::find($json['country']);
        }
        //        $type = 0;
        //        if (isset($json['type']) && $json['type'] != null)
        $type = 1;
        $start = explode("/", $json['start']);
        $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
        $end = explode("/", $json['end']);
        $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
        $role = Auth::user()->roles()->first()->name;
        if ($role != "admin" && $role != "clearance" && $role != "hamyar_admin") {
            $factory = FactoryUser::where('user_id', Auth::id())->first();
            $fid = Factory::find($factory->factory_id);
            if (isset($json['country']) && !isset($json['border'])) {
                $result = ExportRequest::where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $json['country']);
            } elseif (isset($json['border']) && !isset($json['country'])) {
                $result = $json::where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('border', $json['border']);
            } elseif (isset($json['country']) && isset($json['border'])) {
                $result = ExportRequest::where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $json['country'])->where('border', $json['border']);
            } else {
                $result = ExportRequest::where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end);
            }
        } else {
            $user = Auth::user();
            if (isset($json['factory']) && !isset($json['country']) && !isset($json['border'])) {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $json['factory'])
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            } elseif (isset($json['country']) && !isset($json['factory']) && !isset($json['border'])) {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $json['country'])
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            } elseif (isset($json['border']) && !isset($json['factory']) && !isset($json['country'])) {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('border', $json['border'])
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            } elseif (isset($json['factory']) && isset($json['country']) && !isset($json['border'])) {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $json['factory'])->where('country', $json['country'])
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            } elseif (isset($json['factory']) && !isset($json['country']) && $json['border']) {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $json['factory'])->where('border', $json['border'])
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            } elseif (isset($json['country']) && isset($json['border'])) {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $json['country'])->where('border', $json['border'])
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            } else {
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)
                    ->where(function ($query) use ($role, $user) {
                        if ($role == "clearance") {
                            $query->where('tarkhiskar_id', $user->id);
                        }
                    });
            }
        }
        if ($type == 1) {
            if (isset($json['type']) && $json['type'] != null)
                $typee = $json['type'];
            else
                $typee = "7";
            //            $typee = $json->type;
            switch ($json['type']) {
                case "1":
                    $rows = $result->where('final_status', 2)->get();
                    break;
                case "2":
                    $rows = $result->where('final_status', 3)->get();
                    break;
                case "3":
                    $rows = $result->where('penalty_price', '!=', null)->get();
                    break;
                case "4":
                    $rows = $result->where('final_status', 1)->get();
                    break;
                case "5":
                    $rows = $result->where('esterdad_kotaj_number', '!=', null)->get();
                    break;
                case "6":
                    $rows = $result->where('temp_kotaj_number', '!=', null)->get();
                    break;
                default:
                    $rows = $result->get();
            }
        } else
            $rows = $result->get();

        foreach ($rows as $row) {
            $packings = Packing::where('export_request_id', $row->id)->get();

            $border_row = Border::find($row->border);
            if (isset($border_row)) {
                $row['boder_name'] = $border_row->name;
            }else{
                $row['boder_name'] = $row->border;
            }
            $country_row = Country::find($row->country);
            if (isset($border_row)) {
                $row['country_name'] = $country_row->name;
            }else{
                $row['country_name'] = $row->country;
            }

            $haval = null;
            foreach ($packings as $packing) {
                if ($packing->havale)
                    $haval = $haval . ',' . $packing->havale;
            }
            $row['havale'] = $haval;
        }


        return view('admin.statistics_template', compact('rows'));
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        // TODO: Implement registerEvents() method.
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getColumnDimension('a')->setAutoSize(true);
                $event->sheet->getColumnDimension('b')->setAutoSize(true);
                $event->sheet->getColumnDimension('c')->setAutoSize(true);
                $event->sheet->getColumnDimension('d')->setAutoSize(true);
                $event->sheet->getColumnDimension('e')->setAutoSize(true);
                $event->sheet->getColumnDimension('f')->setAutoSize(true);
                $event->sheet->getColumnDimension('g')->setAutoSize(true);
                $event->sheet->getColumnDimension('h')->setAutoSize(true);
                $event->sheet->getColumnDimension('i')->setAutoSize(true);
                $event->sheet->getStyle("A1:K300")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getStyle("A1:K300")->getFont()->setName("B Nazanin");
            }
        ];
    }
}
