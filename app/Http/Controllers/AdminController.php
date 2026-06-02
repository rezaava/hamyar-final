<?php

namespace App\Http\Controllers;

use App\Models\Border;
use App\Models\User;
use App\Models\ExportRequest;
use App\Models\Country;
use App\Models\Source;
use App\Models\Letter;

use App\Models\Factory;
use App\Models\Driver;
use App\Models\Packing;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PackingExport;
use App\Exports\StatisticsExport;

use App\Models\FactoryUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Morilog\Jalali\Jalalian;

class AdminController extends Controller
{
    //
    function convert($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }

    function getStatistics()
    {
        $countries = Country::all();
        //        $borders = ExportRequest::groupBy('border')->pluck('border');
        $borders = Border::all();
        $role = User::find(Auth::user()->id)->roles()->first()->name;
        if ($role == "admin" || $role == "clearance" || $role == "hamyar_admin") {
            $factories = Factory::select('id', 'name')->where('active', 1)->get();
            return view('admin.statistics', compact('countries', 'borders', 'role', 'factories'));
        }
        return view('admin.statistics', compact('countries', 'borders', 'role'));
    }

    function statistics(Request $request)
    {
        $data = $request->all();
        $rule = [
            'start' => 'required',
            'end' => 'required',
        ];
        //        $type = 0;
        //        if ($requefst->type != null)

        if ($request->border) {
            $border = Border::find($request->border);
        }
        if ($request->country) {
            $country = Country::find($request->country);
        }

        $type = 1;
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);


        if ($request->subject['0'] == "get") {
            $start = explode("/", $request->start);
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
            $role = User::find(Auth::user()->id)->roles()->first()->name;
            if ($role != "admin" && $role != "clearance" && $role != "hamyar_admin") {
                $factory = FactoryUser::where('user_id', Auth::id())->first();
                $fid = Factory::find($factory->factory_id);
                if ($request->country && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $country->id);
                    $title = "آمار در کشور $country->name از تاریخ $request->start تا $request->end";
                } elseif ($request->border && $request->country == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('border', $border->id);
                    $title = "آمار از مرز $border->name از تاریخ $request->start تا $request->end";
                } elseif ($request->country && $request->border) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $country->id)->where('border', $border->id);
                    $title = "آمار از کشور $country->name و از مرز $border->name از تاریخ $request->start تا $request->end";
                } else {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end);

                    $title = "آمار از تاریخ $request->start تا $request->end";
                }
            } else {
                $user = Auth::user();
                $factories = Factory::select('id', 'name')->where('active', 1)->get();
                if ($request->factory && $request->country == null && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $request->factory)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $factory = Factory::findOrFail($request->factory);
                    $title = "آمار از شرکت $factory->name از تاریخ $request->start تا $request->end";
                } elseif ($request->country && $request->factory == null && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $country->id)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار در کشور $country->name از تاریخ $request->start تا $request->end";
                } elseif ($request->border && $request->factory == null && $request->country == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('border', $border->id)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار از مرز $border->name از تاریخ $request->start تا $request->end";
                } elseif ($request->factory && $request->country && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $request->factory)->where('country', $country->id)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $factory = Factory::findOrFail($request->factory);
                    $title = "آمار از شرکت $factory->name و از  کشور $country->name از تاریخ $request->start تا $request->end";
                } elseif ($request->factory && $request->country == null && $request->border) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $request->factory)->where('border', $border->id)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $factory = Factory::findOrFail($request->factory);
                    $title = "آمار از شرکت $factory->name و از مرز $border->name از تاریخ $request->start تا $request->$request->end";
                } elseif ($request->country && $request->border) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $country->id)->where('border', $request->border)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار از کشور $country->name و از مرز $border->name از تاریخ $request->start تا $request->end";
                } else {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار از تاریخ $request->start تا $request->end";
                }
            }
            if ($type == 1) {
                if ($request->type)
                    $typee = $request->type;
                else
                    $typee = "7";
                switch ($request->type) {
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
            }

            $count_cars = 0;
            $price = 0;
            $area = 0;
            foreach ($rows as $key => $row) {
                $id = $row->id;

                $border_row = Border::find($row->border);
                if (isset($border_row)) {
                    $row['boder_name'] = $border_row->name;
                } else {
                    $row['boder_name'] = $row->border;
                }
                $country_row = Country::find($row->country);
                if (isset($border_row)) {
                    $row['country_name'] = $country_row->name;
                } else {
                    $row['country_name'] = $row->country;
                }

            }


            $result = $result->pluck('id');
            $count_cars = Driver::whereIn('export_request_id', $result)->count();
            $packing = Packing::whereIn('export_request_id', $result)->pluck('total_price');
            $id_price = 0;
            foreach ($packing as $pack) {
                $pr = str_replace(",", "", $pack);
                $pr = (float)$pr;
                $id_price += $pr;
            }
            $areaa = Packing::whereIn('export_request_id', $result)->sum('sqm_count');

            $area += $areaa;
            $price += $id_price;


            // بهینه سازی آمار
            // foreach ($rows as $key => $row) {
            //     $border_row = Border::find($row->border);
            //     if (isset($border_row)) {
            //         $row['boder_name'] = $border_row->name;
            //     } else {
            //         $row['boder_name'] = $row->border;
            //     }
            //     $country_row = Country::find($row->country);
            //     if (isset($border_row)) {
            //         $row['country_name'] = $country_row->name;
            //     } else {
            //         $row['country_name'] = $row->country;
            //     }
            // }

            // // getting packing num
            // $count_cars = 0;
            // $price = 0;
            // $area = 0;
            // $result = $result->pluck('id');
            // foreach ($result as $id) {
            //     $cars = Driver::where('export_request_id', $id)->count();
            //     $count_cars += $cars;
            //     $packing = Packing::where('export_request_id', $id)->pluck('total_price');
            //     $id_price = 0;
            //     foreach ($packing as $pack) {
            //         $pr = str_replace(",", "", $pack);
            //         $pr = (float)$pr;
            //         $id_price += $pr;
            //     }
            //     $areaa = Packing::where('export_request_id', $id)->sum('sqm_count');
            //     $area += $areaa;
            //     $price += $id_price;
            // }
            // return $count_cars;

            $result = [
                'cars_count' => $count_cars,
                'price' => $price,
                'area' => $area,
            ];
            $old = [
                'country' => $request->country,
                'border' => $request->border,
                'start' => $start,
                'end' => $end,
                'type' => $request->type,
                'factory' => $request->factory
            ];
            $countries = Country::all();
            //            $borders = ExportRequest::groupBy('border')->pluck('border');
            $borders = Border::all();
            if ($role == "admin" || $role == "clearance" || $role == "hamyar_admin")
                return view('admin.statistics', compact('result', 'countries', 'borders', 'title', 'role', 'factories', 'rows', 'typee', 'old'));
            return view('admin.statistics', compact('result', 'countries', 'borders', 'title', 'role', 'typee', 'rows', 'typee', 'old'));
        } elseif ($request->subject['0'] == "excel") {
            session()->put('packingExport', $request->all());
            //            return session()->get('packingExport');
            return Excel::download(new StatisticsExport, "statistics" . '.xlsx');
        } else {
            abort(500);
        }
    }
    function hamyarStatisticsPage(Request $request)
    {
        $admins = User::where('active', '1')->whereHasRole('admin')->get();

        $start_set = $end_set = null;
        if ($request->start) {
            $start_set = $request->start;
            $end_set = $request->end;

            $start = explode("/", $request->start);
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
        }

        foreach ($admins as $admin) {

            if ($request->start) {
                $admin['export_seener'] = ExportRequest::where('created_at', '<', $end)->where('created_at', '>', $start)->where('seener_id', $admin->id)->count();
                $admin['export_seconder'] = ExportRequest::where('created_at', '<', $end)->where('created_at', '>', $start)->where('seconder_id', $admin->id)->count();

                $admin['source_seener'] = Source::where('created_at', '<', $end)->where('created_at', '>', $start)->where('seener_id', $admin->id)->count();
                $admin['source_seconder'] = Source::where('created_at', '<', $end)->where('created_at', '>', $start)->where('secondary_id', $admin->id)->count();

                $admin['letter_seener'] = Letter::where('created_at', '<', $end)->where('created_at', '>', $start)->where('seener_id', $admin->id)->count();
                $admin['letter_seconder'] = Letter::where('created_at', '<', $end)->where('created_at', '>', $start)->where('secondary_id', $admin->id)->count();
            } else {
                $admin['export_seener'] = ExportRequest::where('seener_id', $admin->id)->count();
                $admin['export_seconder'] = ExportRequest::where('seconder_id', $admin->id)->count();

                $admin['source_seener'] = Source::where('seener_id', $admin->id)->count();
                $admin['source_seconder'] = Source::where('secondary_id', $admin->id)->count();

                $admin['letter_seener'] = Letter::where('seener_id', $admin->id)->count();
                $admin['letter_seconder'] = Letter::where('secondary_id', $admin->id)->count();
            }
        }
        return view('hamyarStatistics', compact('admins', 'start_set', 'end_set'));
    }

    function hamyarStatisticsResult($id)
    {
        $admin = User::findOrFail($id);
        if ($admin->roles()->first()->name != "admin")
            abort(404);
        $confirms = ExportRequest::where('seconder_id', $admin->id)->get();
        $seens = ExportRequest::where('seener_id', $admin->id)->where('seconder_id', $admin->id)->get();
        return view('dashboard.hamyarStatisticsResult', compact('confirms', 'admin', 'seens'));
    }
}
