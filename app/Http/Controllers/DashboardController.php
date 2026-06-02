<?php

namespace App\Http\Controllers;

use App\Models\DashboardMessage;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Packing;
use App\Models\Driver;
use SoapClient;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PackingExport;
use App\Http\Requests\RequestStoreRequest;
use App\Models\Transaction;
use App\Models\Country;
use App\Models\Border;
use App\Models\ExportRequest;
use App\Models\Morakhasi;
use Carbon\Carbon;
use App\Exports\Invoice;
use App\Exports\PackingFooladExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Storage;

use DB;
use PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting\Wizard\Errors;

use function Laravel\Prompts\error;

class DashboardController extends Controller
{
    public function index()
    {

        // $user = Auth::user();
        // $amar = [];
        // $amar_c = [];
        // $amar_marz = [];
        // $role = Auth::user()->roles()->first()->name;
        // $matn = [];

        // if ($role != "admin" && $role != "clearance" && $role != "hamyar_admin") {
        //     $factory = FactoryUser::where('user_id', Auth::id())->first();
        //     $fid = Factory::find($factory->factory_id);
        //     for ($i = 9; $i >= 0; $i--) {
        //         $mashina = 0;
        //         $result = ExportRequest::where('status', 1)->where(function ($query) {
        //             $query->where('status', 1);
        //         })->where('created_at', 'like', '%' . Carbon::now()->subDays($i)->toDateString() . '%')->where('factory_id', $fid->id)->get();



        //         $t = Jalalian::fromDateTime(Carbon::now()->subDays($i));
        //         $t = explode(' ', $t)[0];
        //         $t = str_replace('-', '/', $t);
        //         $amar["$t"] = $result;
        //         $amar_c["$t"] = $result->count();
        //         $matn["$t"] = '';

        //         $text = '';


        //         foreach ($result as $item) {
        //             $cars = Driver::where('export_request_id', $item->id)->count();
        //             $mashina += $cars;
        //             $keshvar = Country::find($item->country);
        //             if ($keshvar)
        //                 $keshvar = Country::find($item->country)->name;
        //             else
        //                 $keshvar = $item->country;
        //             $marz = Border::find($item->border);
        //             if ($marz)
        //                 $marz = Border::find($item->border)->name;
        //             else
        //                 $marz = $item->border;
        //             if (isset($amar_marz["$t"]["$keshvar:$marz"])) {
        //                 $amar_marz["$t"]["$keshvar:$marz"] += $cars;
        //             } else {
        //                 $amar_marz["$t"]["$keshvar:$marz"] = $cars;
        //             }
        //             $text = '';
        //             foreach ($amar_marz["$t"] as $key => $item) {
        //                 $text .= $key . ':' . $item . '<br>';
        //             }


        //             $matn["$t"] = $text;
        //             $amar_c["$t"] = $mashina;
        //         }
        //     }
        // } else {
        //     for ($i = 0; $i < 10; $i++) {


        //         $mashina = 0;
        //         $result = ExportRequest::where('status', 1)->where(function ($query) {
        //             $query->where('status', 1);
        //         })->where('created_at', 'like', '%' . Carbon::now()->subDays($i)->toDateString() . '%')->get();



        //         $t = Jalalian::fromDateTime(Carbon::now()->subDays($i));
        //         $t = explode(' ', $t)[0];
        //         $t = str_replace('-', '/', $t);
        //         $amar["$t"] = $result;
        //         $amar_c["$t"] = $result->count();
        //         $matn["$t"] = '';

        //         $text = '';


        //         foreach ($result as $item) {
        //             $cars = Driver::where('export_request_id', $item->id)->count();
        //             $mashina += $cars;
        //             $keshvar = Country::find($item->country);
        //             if ($keshvar)
        //                 $keshvar = Country::find($item->country)->name;
        //             else
        //                 $keshvar = $item->country;
        //             $marz = Border::find($item->border);
        //             if ($marz)
        //                 $marz = Border::find($item->border)->name;
        //             else
        //                 $marz = $item->border;
        //             if (isset($amar_marz["$t"]["$keshvar:$marz"])) {
        //                 $amar_marz["$t"]["$keshvar:$marz"] += $cars;
        //             } else {
        //                 $amar_marz["$t"]["$keshvar:$marz"] = $cars;
        //             }
        //             $text = '';
        //             foreach ($amar_marz["$t"] as $key => $item) {
        //                 $text .= $key . ':' . $item . '<br>';
        //             }


        //             $matn["$t"] = $text;
        //             $amar_c["$t"] = $mashina;
        //         }
        //     }
        // }

        // return $matn;
        $current_date_time = Carbon::now()->toDateTimeString(); // Produces something like "2019-03-11 12:25:00"
        // return $current_date_time;
        $notifications = DashboardMessage::orderBy('id', 'Desc')->where('start', '<', $current_date_time)->where('end', '>', $current_date_time)->get();
        $engheza_vekalat = $engheza_parvane = $engheza_bazargani = 1000;
        // return $notifications;

        if (!Auth::user()->hasRole('admin|hamyar_admin|clearance')) {

            $factory = FactoryUser::where('user_id', Auth::id())->first();
            $factory = Factory::find($factory->factory_id);

            if (Carbon::createFromDate($factory->vekalat_engheza_mil)->greaterThan(Carbon::now())) {
                $engheza_vekalat = Carbon::now()->diffInDays(Carbon::createFromDate($factory->vekalat_engheza_mil));
            } else
                $engheza_vekalat = -1;


            if (Carbon::parse($factory->parvane_engheza_mil) > Carbon::now()) {
                $engheza_parvane = Carbon::now()->diffInDays(Carbon::parse($factory->parvane_engheza_mil));
            } else
                $engheza_parvane = -1;


            if (Carbon::parse($factory->engheza_bazargani_mil) > Carbon::now()) {
                $engheza_bazargani = Carbon::now()->diffInDays(Carbon::parse($factory->engheza_bazargani_mil));
            } else
                $engheza_bazargani = -1;
        }
        return view('index', compact('notifications', 'engheza_vekalat', 'engheza_parvane', 'engheza_bazargani'));
    }


    public function chart()
    {
        $user = Auth::user();
        $amar = [];
        $amar_c = [];
        $amar_marz = [];
        $role = Auth::user()->roles()->first()->name;
        $matn = [];

        if ($role != "admin" && $role != "clearance" && $role != "hamyar_admin") {
            $factory = FactoryUser::where('user_id', Auth::id())->first();
            $fid = Factory::find($factory->factory_id);
            for ($i = 9; $i >= 0; $i--) {
                $mashina = 0;
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('status', 1);
                })->where('created_at', 'like', '%' . Carbon::now()->subDays($i)->toDateString() . '%')->where('factory_id', $fid->id)->get();



                $t = Jalalian::fromDateTime(Carbon::now()->subDays($i));
                $t = explode(' ', $t)[0];
                $t = str_replace('-', '/', $t);
                $amar["$t"] = $result;
                $amar_c["$t"] = $result->count();
                $matn["$t"] = '';

                $text = '';


                foreach ($result as $item) {
                    $cars = Driver::where('export_request_id', $item->id)->count();
                    $mashina += $cars;
                    $keshvar = Country::find($item->country);
                    if ($keshvar)
                        $keshvar = Country::find($item->country)->name;
                    else
                        $keshvar = $item->country;
                    $marz = Border::find($item->border);
                    if ($marz)
                        $marz = Border::find($item->border)->name;
                    else
                        $marz = $item->border;
                    if (isset($amar_marz["$t"]["$keshvar:$marz"])) {
                        $amar_marz["$t"]["$keshvar:$marz"] += $cars;
                    } else {
                        $amar_marz["$t"]["$keshvar:$marz"] = $cars;
                    }
                    $text = '';
                    foreach ($amar_marz["$t"] as $key => $item) {
                        $text .= $key . ':' . $item . '<br>';
                    }


                    $matn["$t"] = $text;
                    $amar_c["$t"] = $mashina;
                }
            }
        } else {
            for ($i = 0; $i < 10; $i++) {


                $mashina = 0;
                $result = ExportRequest::where('status', 1)->where(function ($query) {
                    $query->where('status', 1);
                })->where('created_at', 'like', '%' . Carbon::now()->subDays($i)->toDateString() . '%')->get();



                $t = Jalalian::fromDateTime(Carbon::now()->subDays($i));
                $t = explode(' ', $t)[0];
                $t = str_replace('-', '/', $t);
                $amar["$t"] = $result;
                $amar_c["$t"] = $result->count();
                $matn["$t"] = '';

                $text = '';


                foreach ($result as $item) {
                    $cars = Driver::where('export_request_id', $item->id)->count();
                    $mashina += $cars;
                    $keshvar = Country::find($item->country);
                    if ($keshvar)
                        $keshvar = Country::find($item->country)->name;
                    else
                        $keshvar = $item->country;
                    $marz = Border::find($item->border);
                    if ($marz)
                        $marz = Border::find($item->border)->name;
                    else
                        $marz = $item->border;
                    if (isset($amar_marz["$t"]["$keshvar:$marz"])) {
                        $amar_marz["$t"]["$keshvar:$marz"] += $cars;
                    } else {
                        $amar_marz["$t"]["$keshvar:$marz"] = $cars;
                    }
                    $text = '';
                    foreach ($amar_marz["$t"] as $key => $item) {
                        $text .= $key . ':' . $item . '<br>';
                    }


                    $matn["$t"] = $text;
                    $amar_c["$t"] = $mashina;
                }
            }
        }
        return view('chart', compact('matn', 'amar', 'amar_c', 'amar_marz'));
    }
    public function cal()
    {


        return view('cal');
    }

    public function requestNotVerifiedList(Request $request)
    {
        if ($request->start) {
            $start = explode("/", $request->start);
            $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($end[0], $end[1], $end[2], 23, 59, 59))->toCarbon()->toDateTimeString();
        }
        if (Auth::user()->hasRole('admin|hamyar_admin')) {
            if (isset($request->start) && isset($request->req_num)) {
                $requests = ExportRequest::whereIn('status', [0])->where('created_at', '>=', $start)
                    ->where('created_at', '<=', $end)->orderBy('id', 'Desc')
                    ->where('id', $request->req_num)
                    ->paginate(20)->appends(request()->query());
            } elseif (!isset($request->start) && isset($request->req_num)) {
                $requests = ExportRequest::whereIn('status', [0])->orderBy('created_at', 'DESC')
                    ->where('id', $request->req_num)
                    ->paginate(20)->appends(request()->query());
            } elseif (isset($request->start) && !isset($request->req_num)) {
                $requests = ExportRequest::whereIn('status', [0])->where('created_at', '>=', $start)
                    ->where('created_at', '<=', $end)->orderBy('id', 'Desc')
                    ->paginate(20)->appends(request()->query());
            } else {
                $requests = ExportRequest::whereIn('status', [0])->orderBy('created_at', 'DESC')->paginate(20)->appends(request()->query());
            }
            foreach ($requests as $req) {
                $req->append(['seener_name'])->toArray();
                $req['keshvar'] = Country::find($req->country);
                $req['marz'] = Border::find($req->border);
            }
        } else {
            $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
            if (isset($request->start) && isset($request->req_num)) {
                $requests = ExportRequest::whereIn('status', [0, 3, -1])
                    ->where('factory_id', $factory->factory_id)
                    ->where('created_at', '>=', $start)
                    ->where('created_at', '<=', $end)
                    ->where('id', $request->req_num)
                    ->orderBy('id', 'Desc')
                    ->paginate(20)->appends(request()->query());
            } elseif (!isset($request->start) && isset($request->req_num)) {
                $requests = ExportRequest::whereIn('status', [0, 3, -1])
                    ->where('factory_id', $factory->factory_id)
                    ->where('id', $request->req_num)
                    ->orderBy('created_at', 'DESC')
                    ->paginate(20)->appends(request()->query());
            } elseif (isset($request->start) && !isset($request->req_num)) {
                $requests = ExportRequest::whereIn('status', [0, 3, -1])->where('factory_id', $factory->factory_id)
                    ->where('created_at', '>=', $start)->where('created_at', '<=', $end)->orderBy('id', 'Desc')
                    ->paginate(20)->appends(request()->query());
            } else {
                $requests = ExportRequest::whereIn('status', [0, 3, -1])->where('factory_id', $factory->factory_id)->orderBy('created_at', 'DESC')->paginate(20)->appends(request()->query());
            }

            foreach ($requests as $req) {
                $req->append(['seener_name'])->toArray();
                $req['keshvar'] = Country::find($req->country);
                $req['marz'] = Border::find($req->border);
            }
        }
        $myRole = Auth::user()->role()->first();
        return view('requests.list_notverified', compact('requests', 'myRole'));
        //        return view('panel.request.list_notverified', compact('requests', 'myRole'));
    }
    public function requestVerifiedList(Request $request, $new = null)
    {
        $chelShode = false;
        $user = Auth::user();
        $role = $user->role()->first();

        if ($request->start) {
            $start = explode("/", $request->start);
            $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
        } else {
            $start = Carbon::now()->subYears(200);
        }
        if ($request->end) {
            $end = explode("/", $request->end);
            $end = (new Jalalian($end[0], $end[1], $end[2], 23, 59, 59))->toCarbon()->toDateTimeString();
        } else {
            $end = Carbon::now();
        }


        if ($role->id != 5 && $role->id != 6 && $role->id != 9) {
            $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
            if (isset($request->kotaj_num)) {
                $requests = ExportRequest::whereIn('status', [1, 3])
                    ->where('factory_id', $factory->factory_id)
                    ->orderBy('updated_at', 'DESC')
                    ->where("created_at", ">=", $start)
                    ->where("created_at", "<=", $end)
                    ->where('kotaj_number', $request->kotaj_num)
                    ->paginate(20)->appends(request()->query());
            } else {
                if ($chelShode) {
                    $requests = ExportRequest::whereIn('status', [1, 3])
                        ->where('factory_id', $factory->factory_id)
                        ->orderBy('updated_at', 'DESC')
                        ->paginate(20)->appends(request()->query());
                } else {
                    if (isset($request->req_num)) {
                        $requests = ExportRequest::whereIn('status', [1, 3])
                            ->where('factory_id', $factory->factory_id)
                            ->orderBy('updated_at', 'DESC')
                            ->where("created_at", ">=", $start)
                            ->where("created_at", "<=", $end)
                            ->where('id', $request->req_num)
                            ->paginate(20)->appends(request()->query());
                    } else {
                        $requests = ExportRequest::whereIn('status', [1, 3])
                            ->where('factory_id', $factory->factory_id)
                            ->orderBy('updated_at', 'DESC')
                            ->where("created_at", ">=", $start)
                            ->where("created_at", "<=", $end)
                            ->paginate(20)->appends(request()->query());
                    }
                }
            }
        } elseif ($role->id == 5 || $role->id == 9) {
            if ($new) {
                if (isset($request->kotaj_num)) {
                    $requests = ExportRequest::where('status', 1)
                        ->where('created_at', '>', Carbon::now()->subDays(30))
                        ->where('kotaj_number', $request->kotaj_num)
                        ->where(function ($query) use ($chelShode, $start, $end) {
                            $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                        })->paginate(20)->appends(request()->query());
                } else {
                    if ($chelShode) {
                        $requests = ExportRequest::where('status', 1)
                            ->where('created_at', '>', Carbon::now()->subDays(30))
                            ->orderBy("id", "DESC")
                            ->paginate(20)->appends(request()->query());
                    } else {
                        if (isset($request->req_num)) {
                            $requests = ExportRequest::where('status', 1)
                                ->where('created_at', '>', Carbon::now()->subDays(30))
                                ->where('id', $request->req_num)
                                ->where(function ($query) use ($chelShode, $start, $end) {
                                    $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                                })->paginate(20)->appends(request()->query());
                        } else {
                            $requests = ExportRequest::where('status', 1)
                                ->where('created_at', '>', Carbon::now()->subDays(30))
                                ->where(function ($query) use ($chelShode, $start, $end) {
                                    $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                                })->paginate(20)->appends(request()->query());
                        }
                    }
                }
            } elseif ($chelShode) {
                $requests = ExportRequest::where('status', 1)
                    ->orderBy('updated_at', 'DESC')
                    ->orderBy("id", "DESC")
                    ->paginate(20)->appends(request()->query());
            } else {
                if (isset($request->kotaj_num)) {
                    $requests = ExportRequest::where('status', 1)
                        ->orderBy('updated_at', 'DESC')
                        ->where('kotaj_number', $request->kotaj_num)
                        ->where(function ($query) use ($chelShode, $start, $end) {
                            $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                        })->paginate(20)->appends(request()->query());
                } else {
                    if (isset($request->req_num)) {
                        $requests = ExportRequest::where('status', 1)
                            ->orderBy('updated_at', 'DESC')
                            ->where('id', $request->req_num)
                            ->where(function ($query) use ($chelShode, $start, $end) {
                                $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                            })->paginate(20)->appends(request()->query());
                    } else {
                        $requests = ExportRequest::where('status', 1)
                            ->orderBy('updated_at', 'DESC')
                            ->where(function ($query) use ($chelShode, $start, $end) {
                                $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                            })->paginate(20)->appends(request()->query());
                    }
                }
            }
        } else {
            if ($chelShode) {
                $requests = ExportRequest::whereIn('status', [0, 1])
                    ->where('tarkhiskar_id', $user->id)
                    ->orderBy('updated_at', 'DESC')
                    ->paginate(20)->appends(request()->query());
            } else {
                if (isset($request->kotaj_num)) {
                    $requests = ExportRequest::whereIn('status', [0, 1])
                        ->where('tarkhiskar_id', $user->id)
                        ->orderBy('updated_at', 'DESC')
                        ->where('kotaj_number', $request->kotaj_num)
                        ->where(function ($query) use ($chelShode, $start, $end) {
                            $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                        })->paginate(20)->appends(request()->query());
                } else {
                    if (isset($request->req_num)) {
                        $requests = ExportRequest::whereIn('status', [0, 1])
                            ->where('tarkhiskar_id', $user->id)
                            ->orderBy('updated_at', 'DESC')
                            ->where('id', $request->req_num)
                            ->where(function ($query) use ($chelShode, $start, $end) {
                                $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                            })->paginate(20)->appends(request()->query());
                    } else {
                        $requests = ExportRequest::whereIn('status', [0, 1])
                            ->where('tarkhiskar_id', $user->id)
                            ->orderBy('updated_at', 'DESC')
                            ->where(function ($query) use ($chelShode, $start, $end) {
                                $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                            })->paginate(20)->appends(request()->query());
                    }
                }
            }
            foreach ($requests as $req) {
                $req->append(['cars_count'])->toArray();
            }
        }
        foreach ($requests as $req) {
            $req['keshvar'] = Country::find($req->country);
            $req['marz'] = Border::find($req->border);
        }

        return view('requests.list_verified', compact('requests'));
    }

    public function requestShow($request_id)
    {

        $eRequest = ExportRequest::findOrFail($request_id);
        $factory = Factory::where('id' , $eRequest->factory_id)->first();
        //        if ($request->count() == 0)
        //            return redirect()->back()->with('danger', 'خطا!');
        //        $request = $request->first();
        $packs = Packing::where('export_request_id', $eRequest->id)->get();
        $drivers = Driver::where('export_request_id', $eRequest->id)->get();
        $role = Auth::user()->roles()->first();
        //        return $packs;
        if (!Auth::user()->hasRole("admin") && !Auth::user()->hasRole("hamyar_admin") && !Auth::user()->hasRole("clearance")) {
            if ($eRequest->status == 3)
                return view('requests.correction', compact('eRequest', 'packs', 'drivers', 'role' , 'factory'));
        }
        return view('requests.show_request', compact('eRequest', 'packs', 'drivers', 'role' , 'factory'));
    }
    public function requestCreate()
    {
        $tarkhisLists = User::whereHas('Role', function ($role) {
            $role->where('name', 'clearance');
        })->where('active', 1)->get();
        $lastrequest = ExportRequest::orderBy('id', 'Desc')->first();
        if (!$lastrequest)
            $lastrequest = 0;
        else
            $lastrequest = $lastrequest->id;
        $requestid = $lastrequest + 1;
        //        $borders = User::whereRoleIs('clearance')->pluck('marz');
        $countries = Country::all();
        $borders = Border::all();

        $factory_a = FactoryUser::where('user_id', Auth::user()->id)->first();
        $factory = $factory_a->factory_id;
        $status = -1;
        $factory_type = Factory::where('id' , $factory)->first();
        return view('requests.new.create', compact('tarkhisLists', 'factory', 'requestid', 'borders', 'countries', 'status' , 'factory_type'));
        //        return view('dashboard.request.create', compact('tarkhisLists', 'requestid', 'borders', 'countries'));
    }

    public function requestVerified($request_id)
    {
        $exportRequest = ExportRequest::where('id', $request_id)->firstOrFail();
        $factory = Factory::where('id' , $exportRequest->factory_id)->first();
        $factory_type = Factory::where('id' , $exportRequest->factory_id)->first();
        //        if ($exportRequest->count() > 0)
        //            $exportRequest = $exportRequest->first();
        //        else
        //            return redirect()->back()->with('danger', 'خطا!');
        //        if (Auth::user()->Role[0]->id == 5 && $exportRequest->status == 0)
        //            return redirect()->back()->with('danger', 'برای تایید کردن درخواست توسط ادمین ابتدا باید مدیرعامل یا واحد بازرگانی آنرا تایید نمایند.');

        $myRole = Auth::user()->role()->first();
        $status = 1;
        $countries = Country::all();
        $borders = Border::all();

        $keshvar = Country::find($exportRequest->country);
        $marz = Border::find($exportRequest->border);
        $tarkhis = User::find($exportRequest->tarkhiskar_id);
        // return $packs;
        // return $drivers;
        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('panelAdmin') || Auth::user()->hasRole('hamyar_admin')) {
            $eRequest = ExportRequest::where('id', $request_id)->firstOrFail();
            $packs = Packing::where('export_request_id', $exportRequest->id)->get();
            $drivers = Driver::where('export_request_id', $exportRequest->id)->get();

            foreach ($drivers as $driver) {
                $text = explode("_", $driver->ghabzebaskol_name);
                if (isset($text[1]) && !isset($text[2])) {
                    $text = explode(".", $text[1]);
                    $driver['file_name'] = $text[0];
                } else
                    $driver['file_name'] = $driver->ghabzebaskol_name;
            }
            return view('requests.verify', compact('eRequest', 'packs', 'drivers', 'myRole', 'status', 'countries', 'borders', 'keshvar', 'marz', 'tarkhis' , 'factory'));
        }
        return view('requests.new.create', compact('exportRequest',  'myRole', 'status', 'countries', 'borders', 'keshvar', 'marz', 'tarkhis' , 'factory_type'));
        return view('requests.verify', compact('exportRequest', 'packs', 'drivers', 'myRole'));
    }


    //
    function firetest()
    {

        $tokens = FCM::where('user_id', '9')->pluck('token');
        //  return $tokens;

        return $this->push_notification($tokens, "aaa", "bbb", "dsa", "data");
    }

    public function downloadFile(Request $request)
    {
        
        $filename = $request->name;
        $tempfile = tempnam(sys_get_temp_dir(), $filename);
        copy('http://dl.hamyartarkhis.com/file/' . $request->address, $tempfile);
        return redirect()->download($tempfile, $filename);
    }

    function cancel_request($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $user = Auth::user();
        $factory = $user->Factory()->first();
        $rolefactory = $factory->RoleFactory()->first();
        $role = $rolefactory->FactoryRole;
        // if ($eRequest->status == 0 && $eRequest->factory_id == $factory->id) {
        if ($eRequest->factory_id == $factory->id) {
            $eRequest->status = 2;
            $eRequest->save();
            $title = "حذف درخواست صادرات";
            $body = "درخواست صادر شده از طرف $role->display_name $factory->name کنسل شد.";
            $clickAction = "";
            $admins = User::whereRoleIs(['admin', 'hamyar_admin'])->pluck('id');
            $tokens = FCM::whereIn('user_id', $admins)->pluck('token');
            $this->push_notification($tokens, $title, $body, $clickAction, "data");
            return redirect('/request/list/NotVerified')->with('success', 'درخواست مورد نظر رد شد');
        }
        return redirect()->back()->with('danger', 'این درخواست مربوط به شرکت شما نمی باشد');
    }
    function accept_admin_decline($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $user = Auth::user();
        $factory = $user->Factory()->first();
        if ($eRequest->status == 3 && $eRequest->factory_id == $factory->id) {
            $eRequest->status = 4;
            $eRequest->save();
            return redirect('/request/list')->with('success', 'درخواست مورد نظر حذف شد');
        }
        return redirect()->back()->with('danger', 'این درخواست مربوط به شرکت شما نمی باشد');
    }

    function resendRequest(Request $request, $id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $pack_count = $request->input('pack_count');
        $rider_count = $request->input('rider_count');
        $eRequest->seener_id = null;
        //        if ($pack_count == 0)
        //            return redirect()->back()->with('danger', 'حداقل باید یک پکیج اضافه نمایید.');
        //        if ($rider_count == 0)
        //            return redirect()->back()->with('danger', 'حداقل باید یک راننده اضافه نمایید.');
        for ($i = 1; $i <= $pack_count; $i++) {
            $rule = [
                'requestid' . $i => 'required',
                'requestheight' . $i => 'required',
                'requestwidth' . $i => 'required',
                'requestqtyofpallets' . $i => 'required|numeric',
                'requestqtyofcartons' . $i => 'required|numeric',
                'requestqtyoftile' . $i => 'required|numeric',
                'requestweightofcarton' . $i => 'required|numeric',
                'requestsqmeterincarton' . $i => 'required|numeric',
                'requestcartons' . $i => 'required|numeric',
                'requestqtysqm' . $i => 'required|numeric',
                'requestunitprice' . $i => 'required',
                'requesttotalprice' . $i => 'required',
                'requestnetweight' . $i => 'required|numeric',
                'requestgrossweight' . $i => 'required|numeric',
            ];
            $message = [
                'requestheight' . $i . '.required' => 'اندازه پک ' . $i . ' باید وارد شود.',
                'requestwidth' . $i . '.required' => 'اندازه پک ' . $i . ' باید وارد شود.',
                'requestqtyofpallets' . $i . '.required' => 'تعداد پالت های پک ' . $i . ' باید وارد شود.',
                'requestqtyofpallets' . $i . '.numeric' => 'تعداد پالت های پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtyofcartons' . $i . '.required' => 'تعداد کارتن ها در هر پالت در پک ' . $i . ' باید وارد شود.',
                'requestqtyofcartons' . $i . '.numeric' => 'تعداد کارتن ها در هر پالت در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtyoftile' . $i . '.required' => 'تعداد کاشی در هر کارتن در پک ' . $i . ' باید وارد شود.',
                'requestqtyoftile' . $i . '.numeric' => 'تعداد کاشی در هر کارتن در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestweightofcarton' . $i . '.required' => 'وزن هر کارتن در پک ' . $i . ' باید وارد شود.',
                'requestweightofcarton' . $i . '.numeric' => 'وزن هر کارتن در پک ' . $i . ' باید به صورت عدد شود.',
                'requestsqmeterincarton' . $i . '.required' => ' sq. meter in a carton در پک ' . $i . ' باید وارد شود.',
                'requestsqmeterincarton' . $i . '.numeric' => ' sq. meter in a carton در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestcartons' . $i . '.required' => 'کارتن ها در پک ' . $i . ' باید وارد شود.',
                'requestcartons' . $i . '.numeric' => 'کارتن ها در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtysqm' . $i . '.required' => 'QTY. sqm در پک ' . $i . ' باید وارد شود.',
                'requestqtysqm' . $i . '.numeric' => 'QTY. sqm در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestunitprice' . $i . '.required' => 'قیمت واحد در پک ' . $i . ' باید وارد شود.',
                'requestunitprice' . $i . '.numeric' => 'قیمت واحد در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requesttotalprice' . $i . '.required' => 'قیمت مجموع در پک ' . $i . ' باید وارد شود.',
                'requesttotalprice' . $i . '.numeric' => 'قیمت مجموع در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestnetweight' . $i . '.required' => 'Net/Kg Weight در پک ' . $i . ' باید وارد شود.',
                'requestnetweight' . $i . '.numeric' => 'Net/Kg Weight در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestgrossweight' . $i . '.required' => 'Gross/Kg Weight در پک ' . $i . ' باید وارد شود.',
                'requestgrossweight' . $i . '.numeric' => 'Gross/Kg Weight در پک ' . $i . ' باید به صورت عدد وارد شود.',
            ];
            $valid = Validator::make($request->all(), $rule, $message);
            if ($valid->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($valid)
                    ->withInput();
            }
        }
        $rule = [];
        $message = [];
        for ($i = 1; $i <= $rider_count; $i++) {
            $temp = [
                'carid' . $i => 'required',
                'carnum1' . $i => 'required|numeric',
                'carnum2' . $i => 'required|persian_alpha',
                'carnum3' . $i => 'required|numeric',
                'carnum4' . $i => 'required|numeric',
                'ridercode' . $i => 'required',
                'ridername' . $i => 'required|persian_alpha',
                'ridermobile' . $i => 'required|iran_mobile',
                'ridertypecar' . $i => 'required',
                'riderqtyofpallet' . $i => 'required|numeric',
                'riderbaskolnullweight' . $i => 'required|numeric',
                'riderbaskolfullweight' . $i => 'required|numeric',
                'baskol_upload' . $i => 'required',
            ];
            array_merge($rule, $temp);
            $temp = [
                'carnum1' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum2' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum2' . $i . '.persian_alpha' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum3' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum4' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum1' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'carnum3' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'carnum4' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'ridercode' . $i . '.required' => 'کد ملی راننده ' . $i . ' باید وارد شود.',
                'ridercode' . $i . '.melli_code' => 'کد ملی راننده ' . $i . ' باید معتبر وارد شود.',
                'ridername' . $i . '.required' => 'نام راننده ' . $i . ' باید وارد شود.',
                'ridername' . $i . '.persian_alpha' => 'نام راننده ' . $i . ' باید فارسی وارد شود.',
                'ridermobile' . $i . '.required' => 'شماره موبایل راننده ' . $i . ' باید وارد شود.',
                'ridermobile' . $i . '.iran_mobile' => 'شماره موبایل راننده ' . $i . ' باید معتبر وارد شود.',
                'ridertypecar' . $i . '.required' => 'نوع تریلی راننده ' . $i . ' باید وارد شود.',
                'riderqtyofpallet' . $i . '.required' => 'تعداد پالت راننده ' . $i . ' باید وارد شود.',
                'riderqtyofpallet' . $i . '.numeric' => 'تعداد پالت راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'riderbaskolnullweight' . $i . '.required' => 'وزن خالی قبض باسکول راننده ' . $i . ' باید وارد شود.',
                'riderbaskolnullweight' . $i . '.numeric' => 'وزن خالی قبض باسکول راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'riderbaskolfullweight' . $i . '.required' => 'وزن پر قبض باسکول راننده ' . $i . ' باید وارد شود.',
                'riderbaskolfullweight' . $i . '.numeric' => 'وزن پر قبض باسکول راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'baskol_upload' . $i . '.required' => 'قبض باسکول راننده ' . $i . 'را ارسال کنید',
            ];
            array_merge($message, $temp);
            $valid = Validator::make($request->all(), $rule, $message);
            if ($valid->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($valid)
                    ->withInput();
            }
        }
        //        $valid = Validator::make($request->all(), [
        //            'tarkhis_id' => 'required|exists:users,id',
        //            'country' => 'required',
        //            'border' => 'required',
        //            'factor_upload' => 'required',
        //        ]);
        if ($valid->fails()) {
            return redirect()
                ->back()
                ->withErrors($valid)
                ->withInput();
        }
        $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
            $factoryuser->whereHas('User', function ($user) {
                $user->where('id', Auth::user()->id);
            });
        })->select('id', 'name')->get()->first();
        //        $eRequest = new ExportRequest();
        $eRequest->status = 0;
        //        $eRequest->factory_id = $factory->id;
        //        $eRequest->user_id = Auth::user()->id;
        //        $eRequest->country = $request->country;
        //        $eRequest->border = $request->border;
        //        $eRequest->tarkhiskar_id = $request->tarkhis_id;
        //        $factor_upload = $request->file('factor_upload');
        //        if ($factor_upload != null) {
        //            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $factor_upload->getClientOriginalExtension();
        //            $eRequest->factor_upload = $pathName;
        //        }
        //        if ($request->requester_receiver_name != null && $request->requester_receiver_family != null && $request->requester_receiver_mobile != null){
        //            $eRequest->owner_name = $request->requester_receiver_name;
        //            $eRequest->owner_family = $request->requester_receiver_family;
        //            $eRequest->owner_mobile = $request->requester_receiver_mobile;
        //        }
        DB::beginTransaction();
        try {
            //            if ($factor_upload != null)
            //                $factor_upload->move('file/requests/factor', $pathName);
            $eRequest->save();
            for ($i = 1; $i <= $pack_count; $i++) {
                $packId = $request->input('requestid' . $i);
                $pack = Packing::find($packId);
                $pack->size = $request->input('requestheight' . $i) . "*" . $request->input('requestwidth' . $i);
                $pack->pallet_count = $request->input('requestqtyofpallets' . $i);
                $pack->carton_in_pallet_count = $request->input('requestqtyofcartons' . $i);
                $pack->tile_in_carton_count = $request->input('requestqtyoftile' . $i);
                $pack->carton_weight = $request->input('requestweightofcarton' . $i);
                $pack->carton_sqmeter = $request->input('requestsqmeterincarton' . $i);
                $pack->carton_count = $request->input('requestcartons' . $i);
                $pack->sqm_count = $request->input('requestqtysqm' . $i);
                $pack->unit_price = $request->input('requestunitprice' . $i);
                $pack->total_price = $request->input('requesttotalprice' . $i);
                $pack->net_weight = $request->input('requestnetweight' . $i);
                $pack->gross_weight = $request->input('requestgrossweight' . $i);
                $pack->description = $request->input('requestdesc' . $i);
                $pack->save();
            }
            for ($i = 1; $i <= $rider_count; $i++) {
                $carId = $request->input('carid' . $i);
                $driver = Driver::find($carId);
                $carnumber = $request->input('carnum4' . $i) . ' / ' . $request->input('carnum1' . $i) . ' ' . $request->input('carnum2' . $i) . ' ' . $request->input('carnum3' . $i);
                //                $file = $request->file('baskol_upload'.$i);
                //                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                //                $file->move('file/requests/baskol', $pathName);
                $driver->car_number = $carnumber;
                $driver->transit = $request->input('ridertransit' . $i);
                $driver->meli_code = $request->input('ridercode' . $i);
                $driver->name = $request->input('ridername' . $i);
                //                $driver->ghabzebaskol_name = $pathName;
                $driver->phone_number = $request->input('ridermobile' . $i);
                $driver->trailer_type = $request->input('ridertypecar' . $i);
                $driver->pallet_count = $request->input('riderqtyofpallet' . $i);
                $driver->null_weight = $request->input('riderbaskolnullweight' . $i);
                $driver->full_weight = $request->input('riderbaskolfullweight' . $i);
                $driver->save();
                //                $driver = new Driver([
                //                    'car_number' => $carnumber,
                //                    'transit' => $request->input('ridertransit'.$i),
                //                    'meli_code' => $request->input('ridercode' . $i),
                //                    'name' => $request->input('ridername' . $i),
                //                    'ghabzebaskol_name' => $pathName,
                //                    'phone_number' => $request->input('ridermobile' . $i),
                //                    'trailer_type' => $request->input('ridertypecar' . $i),
                //                    'pallet_count' => $request->input('riderqtyofpallet' . $i),
                //                    'null_weight' => $request->input('riderbaskolnullweight' . $i),
                //                    'full_weight' => $request->input('riderbaskolfullweight' . $i),
                //                ]);
                //                $eRequest->Driver()->save($driver);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
        }
        //        $rolefactory = $factory->RoleFactory()->first();
        //        $role = $rolefactory->FactoryRole;
        //        $body = "یک درخواست از طرف $role->display_name $factory->name صادر شد.";
        //        $title = "درخواست صادرات جدید";
        //        $clickAction = "/request/$eRequest->id/verify";
        //        $admins = User::whereRoleIs(['admin','hamyar_admin'])->pluck('id');
        //        $tokens = FCM::whereIn('user_id',$admins)->pluck('token');
        //        $this->push_notification($tokens,$title,$body,$clickAction,'data');
        return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ثبت شد.');
    }

    function invoicePage()
    {
        return view('dashboard.request.invoice');
    }

    function searchForInvoice($id)
    {
        $user = Auth::user();
        $factory = $user->factory()->first();
        $packing = ExportRequest::where('kotaj_number', $id)->where('factory_id', $factory->id)->first();
        if (!$packing)
            return redirect()->back()->with('danger', 'پکینگی با این شماره کوتاژ برای شما وجود ندارد');
        return view('dashboard.request.invoice', ['address' => asset("invoice/$packing->id/excel")])->with('success', 'پکینگ یافت شد');
    }

    public function requestVerifiedStore(Request $request)
    {

        $eRequest = ExportRequest::where('id', $request->input('request_id'))->get();
        if ($eRequest->count() == 0)
            return redirect()->back()->with('danger', 'خطا!');
        else
            $eRequest = $eRequest->first();
        if ($eRequest->status == 1) {
            $data = $request->all();
            $rule = [
                'penalty_price' => 'required_with:penalty_reason',
                'penalty_reason' => 'required_with:penalty_price',
                'date' => 'required_with:date',
                'pay_id' => 'required_with:pay_id',
                //                    'esterdad_kotaj_number' => 'required_with:esterdad_date',
                //                    'esterdad_date' => 'required_with:esterdad_kotaj_number',
                'temp_kotaj_number' => 'required_with:temp_date',
                'temp_date' => 'required_with:temp_kotaj_number',
            ];
            $massage = [
                'penalty_price.required_with' => 'هزینه جریمه الزامی می‌باشد',
                'penalty_reason.required_with' => 'دلیل جریمه الزامی می‌باشد',
            ];
            $valid = Validator::make($data, $rule, $massage);
            if ($valid->fails()) {
                return redirect()->back()->withErrors($valid);
            }
            $coordinate = $request->file('coordinate_upload');
            if ($eRequest->coordinate_upload != null || !empty($coordinate)) {
                if ($request->shenase_nameh == null)
                    return redirect()->back()->with('error', 'شناسه نامه را وارد کنید');
            }
            if ($request->shenase_nameh != null) { {
                    if (empty($coordinate))
                        return redirect()->back()->with('error', 'نامه هماهنگی را آپلود کنید');
                }
            }
            if ($request->penalty_price != null) {
                $eRequest->penalty_price = $request->penalty_price;
                $eRequest->penalty_reason = $request->penalty_reason;
            }
            if ($request->penaltydate != null) {
                $eRequest->date = $request->penaltydate;
            }
            if ($request->penaltypayid != null) {
                $eRequest->pay_id = $request->penaltypayid;
            }
            if ($request->esterdad_kotaj_number != null) {
                $eRequest->esterdad_kotaj_number = $request->esterdad_kotaj_number;
                $eRequest->esterdad_date = $request->esterdad_date;
            }
            if ($request->temp_kotaj_number != null) {
                $eRequest->temp_kotaj_number = $request->temp_kotaj_number;
                $eRequest->temp_date = $request->temp_date;
            }
            $certification = $request->file('certification_upload');
            if (!empty($certification)) {
                $certification_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $certification->getClientOriginalExtension();
                $eRequest->certification_upload = $certification_pathName;
            }
            if (!empty($coordinate)) {
                $coordinate_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $coordinate->getClientOriginalExtension();
                $eRequest->coordinate_upload = $coordinate_pathName;
                $eRequest->shenase_nameh = $request->shenase_nameh;
            }
            $tranship = $request->file('tranship_upload');
            if (!empty($tranship)) {
                $tranship_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $tranship->getClientOriginalExtension();
                $eRequest->tranship_upload = $tranship_pathName;
            }
            if (!empty($request->status)) {
                $eRequest->final_status = $request->status;
            }
            DB::beginTransaction();
            try {
                if (!empty($certification))
                // $certification->move('file/requests/certification', $certification_pathName);
                {
                    Storage::disk('ftp')->put('/public_html/file/requests/certification/' . $certification_pathName, fopen($certification, 'r+'));
                }
                if (!empty($coordinate))
                // $coordinate->move('file/requests/coordinate', $coordinate_pathName);
                {
                    Storage::disk('ftp')->put('/public_html/file/requests/coordinate/' . $coordinate_pathName, fopen($coordinate, 'r+'));
                }
                if (!empty($tranship))
                // $tranship->move('file/requests/tranship', $tranship_pathName);
                {
                    Storage::disk('ftp')->put('/public_html/file/requests/tranship/' . $tranship_pathName, fopen($tranship, 'r+'));
                }
                $eRequest->save();
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
            }
            $tarkhiskar = User::find($eRequest->tarkhiskar_id);
            if ($tarkhiskar) {
                // $fcm = FCM::where('user_id', $tarkhiskar->id);
                // if (sizeof($fcm->get()) != 0) {
                //     $title = "بروز رسانی درخواست";
                //     $body = "درخواست با شماره کوتاژ $eRequest->kotaj_number بروز رسانی شد.";
                //     $clickAction = "/request/$eRequest->id/show";
                //     $tokens = $fcm->pluck('token');
                //     $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                // }
            }
            $requester = User::find($eRequest->user_id);
            if ($requester) {
                // $fcm = FCM::where('user_id', $requester->id);
                // if (sizeof($fcm->get()) != 0) {
                //     $title = "بروز رسانی درخواست";
                //     $body = "درخواست با شماره کوتاژ $eRequest->kotaj_number بروز رسانی شد.";
                //     $clickAction = "/request/$eRequest->id/show";
                //     $tokens = $fcm->pluck('token');
                //     $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                // }
            }
            return redirect()->back()->with('success', 'درخواست با موفقیت ذخیره شد.');
        }
        if ($request->submitName == null)
            return redirect()->back()->with('danger', 'خطا');
        $data = $request->all();
        $rule = [
            //            'kotaj_number' => 'nullable|unique:export_request,kotaj_number',
            'kotaj_number' => ['nullable', Rule::unique('export_requests', 'kotaj_number')->ignore($request->request_id, 'id')],
        ];
        $massage = [
            'kotaj_number.unique' => 'شماره کوتاژ تکراری است',
        ];
        if ($request->submitName == "cancel")
            $rule['dec_description'] = "required";
        $valid = Validator::make($data, $rule, $massage);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $kotaj = $request->input('kotaj_number');
        $bijak = $request->file('bijak_upload');
        if (!empty($request->status)) {
            $eRequest->final_status = $request->status;
        }
        if (!empty($bijak)) {
            $bijak_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $bijak->getClientOriginalExtension();
            // $bijak->move('file/requests', $bijak_pathName);
            // Storage::disk('ftp')->put('/public_html/file/requests/' . $bijak_pathName, fopen($bijak, 'r+'));
            $bijak->move('file/requests', $bijak_pathName);

            $eRequest->bijak_upload = $bijak_pathName;
        }
        $declaration = $request->file('declaration_upload');
        if (!empty($declaration)) {
            $declaration_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $declaration->getClientOriginalExtension();
            $eRequest->declaration_upload = $declaration_pathName;
        }
        $certification = $request->file('certification_upload');
        if (!empty($certification)) {
            $certification_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $certification->getClientOriginalExtension();
            $eRequest->certification_upload = $certification_pathName;
        }
        $coordinate = $request->file('coordinate_upload');
        if (!empty($coordinate)) {
            $coordinate_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $coordinate->getClientOriginalExtension();
            $eRequest->coordinate_upload = $coordinate_pathName;
        }
        $tranship = $request->file('tranship_upload');
        if (!empty($tranship)) {
            $tranship_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $tranship->getClientOriginalExtension();
            $eRequest->tranship_upload = $tranship_pathName;
        }
        //        $packinglist = $request->file('packinglist_upload');
        //        if (!empty($packinglist)) {
        //            $packinglist_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $packinglist->getClientOriginalExtension();
        //            $packinglist->move('file/requests', $packinglist_pathName);
        //            $eRequest->packinglist_upload = $packinglist_pathName;
        //        }
        if (!empty($kotaj))
            $eRequest->kotaj_number = $kotaj;


        $eRequest->gomrok_khoroji = $request->gomrok_khoroji;
        $eRequest->arz = $request->arz;
        $eRequest->arzesh_ghalam = $request->arzesh_ghalam;
        $eRequest->arzesh_gomroki = $request->arzesh_gomroki;
        $eRequest->mahmole = $request->mahmole;



        DB::beginTransaction();
        try {
            if (!empty($declaration))
            // $declaration->move('file/requests', $declaration_pathName);
            // {
            //     Storage::disk('ftp')->put('/public_html/file/requests/' . $declaration_pathName, fopen($declaration, 'r+'));
            // }
            $declaration->move('file/requests', $declaration_pathName);
            if (!empty($certification))
            // $certification->move('file/requests/certification', $certification_pathName);
            {
                Storage::disk('ftp')->put('/public_html/file/requests/certification/' . $certification_pathName, fopen($certification, 'r+'));
            }
            if (!empty($coordinate))
            // $coordinate->move('file/requests/coordinate', $coordinate_pathName);
            {
                Storage::disk('ftp')->put('/public_html/file/requests/coordinate/' . $coordinate_pathName, fopen($coordinate, 'r+'));
            }
            if (!empty($tranship))
            // $tranship->move('file/requests/tranship', $tranship_pathName);
            {
                Storage::disk('ftp')->put('/public_html/file/requests/tranship/' . $tranship_pathName, fopen($tranship, 'r+'));
            }
            $eRequest->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('danger', 'خطایی در سرور رخ داده است دوباره امتحان کنید');
        }
        //        if (!empty($request->status)){
        //            $eRequest->final_status = $request->status;
        //        }
        if ($request->submitName == "cancel") {
            $eRequest->dec_description = $request->dec_description;
            $eRequest->status = 3;
            //bargashte pol
            $factory = Factory::find($eRequest->factory_id);
            $rider_count = Driver::where('export_request_id', $eRequest->id)->count();

            $country = Country::where('name', $eRequest->country)->first();
            if ($country)
                $border = Border::where('country_id', $country->id)->where('name', $eRequest->border)->first();
            else {

                $country = Country::where('id', $eRequest->country)->first();
                $border = Border::where('country_id', $country->id)->where('id', $eRequest->border)->first();
            }
            $factory->wallet = $factory->wallet + ($rider_count * $border->price);
            $factory->save();
            $transaction = new Transaction();
            $transaction->remain = $factory->wallet;
            $transaction->factory_id = $factory->id;
            $transaction->user_id = Auth::user()->id;
            $transaction->price = ($rider_count * $border->price);
            $transaction->description = "مبلغ " . ($rider_count * $border->price) . " تومان بابت دوراظهاری صادرات با شماره شناسه " . $eRequest->id . " به کیف پول اضافه شد.";


            if (($rider_count * $border->price) != 0) {
                $transaction->save();
            }


            //end bargasht


            if ($eRequest->save()) {
                $requester = User::find($eRequest->user_id);
                if ($requester) {
                    // $fcm = FCM::where('user_id', $requester->id);
                    // if (sizeof($fcm->get()) != 0) {
                    //     $title = "رد درخواست";
                    //     $body = "درخواست شما رد شد";
                    //     $clickAction = "/request/$eRequest->id/show";
                    //     $tokens = $fcm->pluck('token');
                    //     $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                    // }
                }
                return redirect('/request/list/NotVerified')->with('success', 'درخواست با موفقیت رد شد.');
            }
        }
        //            if ($eRequest->save())
        return redirect()->back()->with('success', 'درخواست با موفقیت ذخیره شد.');
        //            else
        //                return redirect()->back()->with('danger', 'خطا!');
    }



    function convert($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }

    public function requestStore(RequestStoreRequest $request)
    {
        // return $request;
        // $valid = $request->validated();
        // return $request;
        $mes = 'درخواست با موفقیت ثبت شد.';
        $type = $request->input('type');
        $status = $request->status;
        $border = Border::where('id', $request->border)->firstOrFail();
        $pack_count = $request->input('pack_count');
        $rider_count = $request->input('rider_count');

        $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
            $factoryuser->whereHas('User', function ($user) {
                $user->where('id', Auth::user()->id);
            });
        })->select('id', 'name', 'wallet')->get()->first();
        // if ($status == 0) {
        //     if ($factory->wallet < ($rider_count * $border->price)) {
        //         $status = -1;
        //         $mes = 'متاسفانه بدلیل کمبود موجودی کیف پول درخواست شما ارسال نشد. شما می توانید پس از شارژ کیف پول خود از درخواست های تایید نشده مجددا برای ارسال درخواست خود اقدام کنید.';
        //         return redirect()
        //             ->back()->with('danger', $mes);
        //     } else {
        //         $factory->wallet = $factory->wallet - ($rider_count * $border->price);
        //     }
        // }
        if (isset($request->old)) {
            $eRequest =  ExportRequest::find($request->old);
            if (isset($request->action)){
                if ($factory->wallet < ($rider_count * $border->price)) {
                    $status = -1;
                    $mes = 'متاسفانه بدلیل کمبود موجودی کیف پول درخواست شما ارسال نشد. شما می توانید پس از شارژ کیف پول خود از درخواست های تایید نشده مجددا برای ارسال درخواست خود اقدام کنید.';
                    return redirect()->back()->with('danger', $mes);
                } else {
                    $factory->wallet = $factory->wallet - ($rider_count * $border->price);
                    $factory->save();

                    $eRequest->status = 0;
                    $factoryuser = FactoryUser::where('user_id', Auth::id())->first();
                    $factory = Factory::find($factoryuser->factory_id);
                    // $factory->wallet = $factory->wallet + ((int)$price);
                    // $factory->save();

                    $transaction = new Transaction();
                    $transaction->factory_id = $factory->id;
                    $transaction->remain = $factory->wallet;
                    $transaction->request_id = $eRequest->id;
                    $transaction->user_id = Auth::user()->id;
                    $transaction->price = -($rider_count * $border->price);
                    $transaction->description = 'مبلغ '.$rider_count * $border->price.' تومان بابت دوراظهاری صادرات با شماره شناسه '.$eRequest->id.' از کیف پول کسر شد.';
                    $transaction->save();
                    // $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
                    // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "$eRequest->status", "recipientNumber" => "09927501130", "senderNumber" => "10000000242564")]);
                }
            }
        } else {
            $eRequest = new ExportRequest();
            $eRequest->status = -1;
        }
        $eRequest->type = $type;
        $eRequest->factory_id = $factory->id;
        $eRequest->is_yazd = $request->is_yazd;
        $eRequest->is_plomp = $request->is_plomp;
        $eRequest->user_id = Auth::user()->id;
        $eRequest->country = $request->country;
        $eRequest->border = $request->border;
        $eRequest->tarkhiskar_id = $request->tarkhis_id;
        // $eRequest->mahmole = $request->mahmole;
        if (isset($request->factor_upload)) {
            $factor_upload = $request->file('factor_upload');
            if ($factor_upload != null) {
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $factor_upload->getClientOriginalExtension();
                $eRequest->factor_upload = $pathName;
            }
        }

        if ($request->requester_receiver_name != null && $request->requester_receiver_mobile != null) {
            $eRequest->owner_name = $request->requester_receiver_name;
            // $eRequest->owner_family = $request->requester_receiver_family;
            $eRequest->owner_mobile = $request->requester_receiver_mobile;
        }
        //        if ($request->requester_rec_name != null && $request->requester_rec_mobile != null) {
        $eRequest->receiver_name = $request->requester_rec_name;
        $eRequest->receiver_tel = $request->requester_rec_mobile;
        // return($request);
        // if ($request->tarkhis_bijak)
        if (($request->has('tarkhis_bijak')))

            $eRequest->tarkhis_bijak = 1;
        if ($request->rec_call)
            $eRequest->rec_call = 1;
        else
            $eRequest->rec_call = 0;
        if ($request->driver_call)
            $eRequest->driver_call = 1;
        else
            $eRequest->driver_call = 0;
        //        }
        //        if (!empty($request->file('baskol_upload'))) {
        //            $file = $request->file('baskol_upload');
        //            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
        //            $file->move('file/requests', $pathName);
        //            $eRequest->ghabzebaskol_upload = $pathName;
        //        }
        // $transaction = new Transaction();
        // $transaction->remain=$factory->wallet;
        // $transaction->factory_id = $factory->id;
        // $transaction->user_id = Auth::user()->id;
        // $transaction->price = -($rider_count * $border->price);

        // DB::beginTransaction();
        if (isset($request->factor_upload)) {
            if ($factor_upload != null) {
            //  save to local
                $factor_upload->move('file/requests/factor', $pathName);
// save to dl
                // Storage::disk('ftp')->put('public_html/file/requests/factor/' . $pathName, fopen($factor_upload, 'r+'));
            //   eshtebah bood
                // Storage::disk('ftp')->put('public_html/' . $pathName, fopen($factor_upload, 'r+'));
            }
        }
        $eRequest->created_at = Carbon::now();

        $eRequest->save();
        $factory->save();
        // if ($status == 0) {
        //     $transaction->description = "مبلغ " . ($rider_count * $border->price) . " تومان بابت دوراظهاری صادرات با شماره شناسه " . $eRequest->id . " از کیف پول کسر شد.";
        //     $transaction->request_id = $eRequest->id;

        //     if (($rider_count * $border->price) != 0) {
        //         $transaction->save();
        //     }
        // }

        if (isset($request->packing)) {
            if (isset($request->old)) {
                $packing = $request->input('packing');
                foreach ($packing as $key => $item) {
                    $total = str_replace("٫", ".", $item['totalprice']);
                    $total = str_replace("٬", ",", $total);
                    $total = $this->convert($total);
                    if (isset($item['id']) and $item['id']!=0) {
                        $pack = Packing::find($item['id']);
                        if ($pack) {
                            $pack->size = $item['height'] . "*" . $item['width'];
                            $pack->pallet_count = $item['qtyofpallet'];
                            $pack->carton_in_pallet_count = $item['qtyofcartons'];
                            $pack->tile_in_carton_count = $item['qtyoftiles'];
                            $pack->carton_weight = $item['weightofcarton'];
                            $pack->carton_sqmeter = $item['sqmeterincarton'];
                            $pack->carton_count = $item['cartons'];
                            $pack->sqm_count = $item['qtysqm'];
                            $pack->unit_price = $item['unitprice'];
                            $pack->total_price = $item['qtysqm'] * $item['unitprice'];
                            $pack->net_weight = $item['netweight'];
                            $pack->gross_weight = $item['grossweight'];
                            $pack->description = $item['desc'];
                            $pack->havale = $item['havale'];
                            $pack->grade = $item['grade'];
                            $eRequest->Packing()->save($pack);
                        }
                    } else {
                        if ($type == '1') {
                            $packs = new Packing([
                                'size' => $item['height'] . "*" . $item['width'],
                                'pallet_count' => $item['qtyofpallet'],
                                'carton_in_pallet_count' => $item['qtyofcartons'],
                                'tile_in_carton_count' => $item['qtyoftiles'],
                                'carton_weight' => $item['weightofcarton'],
                                'carton_sqmeter' => $item['sqmeterincarton'],
                                'carton_count' => $item['cartons'],
                                'sqm_count' => $item['qtysqm'],
                                'unit_price' => $item['unitprice'],
                                'total_price' => $item['qtysqm'] * $item['unitprice'],
                                'net_weight' => $item['netweight'],
                                'gross_weight' => $item['grossweight'],
                                'description' => $item['desc'],
                                'havale' => $item['havale'],
                                'grade' => $item['grade'],
                            ]);
                        }
                        $eRequest->Packing()->save($packs);
                    }
                }
            } else {
                $packing = $request->input('packing');
                foreach ($packing as $key => $item) {
                    $total = str_replace("٫", ".", $item['totalprice']);
                    $total = str_replace("٬", ",", $total);
                    $total = $this->convert($total);
                    if ($type == '1') {
                        $packs = new Packing([
                            'size' => $item['height'] . "*" . $item['width'],
                            'pallet_count' => $item['qtyofpallet'],
                            'carton_in_pallet_count' => $item['qtyofcartons'],
                            'tile_in_carton_count' => $item['qtyoftiles'],
                            'carton_weight' => $item['weightofcarton'],
                            'carton_sqmeter' => $item['sqmeterincarton'],
                            'carton_count' => $item['cartons'],
                            'sqm_count' => $item['qtysqm'],
                            'unit_price' => $item['unitprice'],
                            'total_price' => $item['qtysqm'] * $item['unitprice'],
                            'net_weight' => $item['netweight'],
                            'gross_weight' => $item['grossweight'],
                            'description' => $item['desc'],
                            'havale' => $item['havale'],
                            'grade' => $item['grade'],
                        ]);
                    }
                    $eRequest->Packing()->save($packs);
                }
            }
        }
        if (isset($request->rider)) {
            if (isset($request->old)) {
                foreach ($request->rider as $key => $item) {
                    if (isset($item['baskol_upload'])) {
                        $file_name = time().rand(1000,9999) . '.' . $item['baskol_upload']->getClientOriginalExtension();
                        $pathName = $eRequest->id . '_' . $file_name;
                        // $item['baskol_upload']->move($pathName, $file_name);
                        $url = $pathName . '/' . $file_name;
                        //
                        Storage::disk('ftp')->put('public_html/file/requests/baskol/' . $pathName, fopen($item['baskol_upload'], 'r+'));
                    }
                    if (isset($item['id'])) {
                        $rider = Driver::find($item['id']);
                        if ($rider) {
                            $rider->car_number = $item['carnumber'];
                            $rider->transit = $item['transit'];
                            $rider->meli_code = $item['code'];
                            $rider->name = $item['name'];
                            if (isset($pathName)) {
                                $rider->ghabzebaskol_name = $pathName;
                            }
                            $rider->phone_number = $item['mobile'];
                            $rider->trailer_type = $item['typecar'];
                            $rider->pallet_count = $item['qtyofpallet'];
                            $rider->null_weight = $item['baskolnullweight'];
                            $rider->full_weight = $item['baskolfullweight'];
                            $eRequest->Driver()->save($rider);
                        }
                    } else {
                        $driver = new Driver([
                            'car_number' => $item['carnum4'] . ' / ' . $item['carnum1'] . ' ' . $item['carnum2'] . ' ' . $item['carnum3'],
                            'transit' => $item['transit'],
                            'meli_code' => $item['code'],
                            'name' => $item['name'],
                            'ghabzebaskol_name' => $pathName,
                            'phone_number' => $item['mobile'],
                            'trailer_type' => $item['typecar'],
                            'pallet_count' => $item['qtyofpallet'],
                            'null_weight' => $item['baskolnullweight'],
                            'full_weight' => $item['baskolfullweight'],
                        ]);
                        $eRequest->Driver()->save($driver);
                    }
                }
            } else {

                foreach ($request->rider as $key => $item) {
                    $carnumber = $item['carnum4'] . ' / ' . $item['carnum1'] . ' ' . $item['carnum2'] . ' ' . $item['carnum3'];
                    // $file = $request->file($item['baskol_upload']);
                    if (isset($item['baskol_upload'])) {
                        $file_name = time().rand(1000,9999) . rand(1000, 9999) . '.' . $item['baskol_upload']->getClientOriginalExtension();
                        $pathName = $eRequest->id . '_' . $file_name;
                        // $item['baskol_upload']->move($pathName, $file_name);
                        $url = $pathName . '/' . $file_name;
                        //
                        Storage::disk('ftp')->put('public_html/file/requests/baskol/' . $pathName, fopen($item['baskol_upload'], 'r+'));
                    }

                    $driver = new Driver([
                        'car_number' => $carnumber,
                        'transit' => $item['transit'],
                        'meli_code' => $item['code'],
                        'name' => $item['name'],
                        'ghabzebaskol_name' => $pathName,
                        'phone_number' => $item['mobile'],
                        'trailer_type' => $item['typecar'],
                        'pallet_count' => $item['qtyofpallet'],
                        'null_weight' => $item['baskolnullweight'],
                        'full_weight' => $item['baskolfullweight'],
                    ]);
                    $eRequest->Driver()->save($driver);
                }
            }
        }
        // if (isset($request->requestheight)) {
        //     for ($i = 0; $i < count($request->requestheight); $i++) {
        //         $total = str_replace("٫", ".", $request->requesttotalprice[$i]);
        //         $total = str_replace("٬", ",", $total);
        //         $total = $this->convert($total);
        //         if ($type == '1') {
        //             // return $request;
        //             $packs = new Packing([
        //                 'size' => $request->requestheight[$i] . "*" . $request->requestwidth[$i],
        //                 'pallet_count' => $request->requestqtyofpallets[$i],
        //                 'carton_in_pallet_count' => $request->requestqtyofcartons[$i],
        //                 'tile_in_carton_count' => $request->requestqtyoftile[$i],
        //                 'carton_weight' => $request->requestweightofcarton[$i],
        //                 'carton_sqmeter' => $request->requestsqmeterincarton[$i],
        //                 'carton_count' => $request->requestcartons[$i],
        //                 'sqm_count' => $request->requestqtysqm[$i],
        //                 'unit_price' => $request->requestunitprice[$i],
        //                 'total_price' => $total,
        //                 'net_weight' => $request->requestnetweight[$i],
        //                 'gross_weight' => $request->requestgrossweight[$i],
        //                 'description' => $request->requestdesc[$i],
        //                 'havale' => $request->requesthavale[$i],
        //                 'grade' => $request->requestgrade[$i],

        //             ]);
        //         }
        //         // return $packs;
        //         // else {
        //         //     $packs = new Packing([
        //         //         'size' => $request->input('requestheight' . $i) . "*" . $request->input('requestwidth' . $i) . "*" . $request->input('requestlength' . $i),
        //         //         'pallet_count' => $request->input('requestqtyofpallets' . $i),
        //         //         'carton_in_pallet_count' => $request->input('requestqtyofcartons' . $i),
        //         //         'tile_in_carton_count' => 1,
        //         //         'carton_weight' => $request->input('requestweightofcarton' . $i),
        //         //         'carton_sqmeter' => $request->input('requestsqmeterincarton' . $i),
        //         //         'carton_count' => $request->input('requestcartons' . $i),
        //         //         'sqm_count' => $request->input('requestqtysqm' . $i),
        //         //         'unit_price' => $request->input('requestunitprice' . $i),
        //         //         'total_price' => $total,
        //         //         'net_weight' => $request->input('requestnetweight' . $i),
        //         //         'gross_weight' => $request->input('requestgrossweight' . $i),
        //         //         'description' => $request->input('requestdesc' . $i),
        //         //         'havale' => $request->input('requesthavale' . $i),
        //         //         'grade' => $request->input('requestgrade' . $i),

        //         //     ]);
        //         // }

        //         // return $packs;
        //         $eRequest->Packing()->save($packs);
        //     }
        // }
        // return $request;
        //   return $_FILES['baskol_upload']['name'][0];
        // if (isset($request->carnum4)) {
        //     for ($i = 0; $i < count($request->carnum4); $i++) {

        //         $carnumber = $request->carnum4[$i] . ' / ' . $request->carnum1[$i] . ' ' . $request->carnum2[$i] . ' ' . $request->carnum3[$i];

        //         // $file = $request->file('baskol_upload['.$i.']');
        //         $file = $_FILES['baskol_upload']['tmp_name'][$i];
        //         $pathName = $eRequest->id . '_' . $i . $_FILES['baskol_upload']['name'][$i];
        //         // $pathName = $eRequest->id . '_' . $i . '.' . $file->getClientOriginalExtension();

        //         Storage::disk('ftp')->put('public_html/file/requests/baskol/' . $pathName, fopen($file, 'r+'));


        //         $driver = new Driver([
        //             'car_number' => $carnumber,
        //             'transit' => $request->ridertransit[$i],
        //             'meli_code' => $request->ridercode[$i],
        //             'name' => $request->ridername[$i],
        //             'ghabzebaskol_name' => $pathName,
        //             'phone_number' => $request->ridermobile[$i],
        //             'trailer_type' => $request->ridertypecar[$i],
        //             'pallet_count' => $request->riderqtyofpallet[$i],
        //             'null_weight' => $request->riderbaskolnullweight[$i],
        //             'full_weight' => $request->riderbaskolfullweight[$i],
        //         ]);
        //         $eRequest->Driver()->save($driver);
        //     }
        // }
        // DB::commit();

        //send sms 1
        if ($eRequest->receiver_name && $eRequest->receiver_tel) {
            // must back
            // $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
            //                $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با سلام و خسته نباشید: \n آقا/خانم  $eRequest->receiver_name درخواست شما به شماره   $eRequest->id  از کارخانه  $factory->name به مقصد کشور $eRequest->country و مرز $eRequest->border   جهت صدور پروانه صادراتی به شرکت همیار ترخیص ارسال گردید.با تشکر \n همیار شما همیار ترخیص", "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);


            // bargard
            /*
                $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با سلام و خسته نباشید: \n آقا/خانم  $eRequest->receiver_name درخواست شما به شماره   $eRequest->id  از کارخانه  $factory->name به مقصد کشور $eRequest->country و مرز $eRequest->border   جهت صدور پروانه صادراتی به شرکت همیار ترخیص ارسال گردید.با تشکر \n همیار شما همیار ترخیص", "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);
                */
        }
        // DB::rollback();
        // return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
        //        if ($eRequest->save()) {
        //            for ($i = 1; $i <= $pack_count; $i++) {
        //                $packs = new Packing([
        //                    'size' => $request->input('requestheight' . $i)."*".$request->input('requestwidth' . $i),
        //                    'pallet_count' => $request->input('requestqtyofpallets' . $i),
        //                    'carton_in_pallet_count' => $request->input('requestqtyofcartons' . $i),
        //                    'tile_in_carton_count' => $request->input('requestqtyoftile' . $i),
        //                    'carton_weight' => $request->input('requestweightofcarton' . $i),
        //                    'carton_sqmeter' => $request->input('requestsqmeterincarton' . $i),
        //                    'carton_count' => $request->input('requestcartons' . $i),
        //                    'sqm_count' => $request->input('requestqtysqm' . $i),
        //                    'unit_price' => $request->input('requestunitprice' . $i),
        //                    'total_price' => $request->input('requesttotalprice' . $i),
        //                    'net_weight' => $request->input('requestnetweight' . $i),
        //                    'gross_weight' => $request->input('requestgrossweight' . $i),
        //                    'description' => $request->input('requestdesc' . $i),
        //                ]);
        //                $eRequest->Packing()->save($packs);
        //            }
        //            for ($i = 1; $i <= $rider_count; $i++) {
        //                $carnumber = $request->input('carnum4' . $i).' / '.$request->input('carnum1' . $i) . ' ' . $request->input('carnum2' . $i) . ' ' . $request->input('carnum3' . $i);
        //                $file = $request->file('baskol_upload'.$i);
        //                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
        //                $file->move('file/requests/baskol', $pathName);
        ////                $eRequest->ghabzebaskol_name = $pathName;
        //                $driver = new Driver([
        //                    'car_number' => $carnumber,
        //                    'transit' => $request->input('ridertransit'.$i),
        //                    'meli_code' => $request->input('ridercode' . $i),
        //                    'name' => $request->input('ridername' . $i),
        //                    'ghabzebaskol_name' => $pathName,
        //                    'phone_number' => $request->input('ridermobile' . $i),
        //                    'trailer_type' => $request->input('ridertypecar' . $i),
        //                    'pallet_count' => $request->input('riderqtyofpallet' . $i),
        //                    'null_weight' => $request->input('riderbaskolnullweight' . $i),
        //                    'full_weight' => $request->input('riderbaskolfullweight' . $i),
        //                ]);
        //                $eRequest->Driver()->save($driver);
        //            }
        //        }
        //        $hamyar_users = User::whereRoleIs('admin')->pluck('id');
        //        $players = Device::whereIn('user_id',$hamyar_users)->pluck('player_id');
        //        $message = "درخواست از طرف شرکت ==== ارسال شد صفحه را بروز کنید";
        //        $content = array(
        //            "en" => "aaaaaaaaaa"
        //        );
        //
        //        $fields = array(
        //            'app_id' => "2ec02b84-251e-46b0-b50b-e9184151ea72",
        //            'included_segments' => array('All'),
        //            'include_player_ids' => ['4dcc0904-369a-4c85-b729-34796190892c'],
        //            'data' => array("foo" => "bar"),
        //            'large_icon' =>"ic_launcher_round.png",
        //            'contents' => $content
        //        );
        //
        //        $fields = json_encode($fields);
        //        print("\nJSON sent:\n");
        //        print($fields);

        //        $ch = curl_init();
        //        curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
        //        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
        //            'Authorization: Basic YTNhOTIzYWYtODcxYi00ZGVmLWJiNDgtYjdmMjU3NmQ3MDhj'));
        //        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        //        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        //        curl_setopt($ch, CURLOPT_POST, TRUE);
        //        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        //        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        //
        //        $response = curl_exec($ch);
        //        curl_close($ch);
        $rolefactory = $factory->RoleFactory()->first();
        $role = $rolefactory->FactoryRole;
        $body = "یک درخواست از طرف $role->display_name $factory->name صادر شد.";
        $title = "درخواست صادرات جدید";
        $clickAction = "/request/$eRequest->id/verify";
        $admins = User::whereHasRole(['admin', 'hamyar_admin'])->pluck('id');
        // $tokens = FCM::whereIn('user_id', $admins)->pluck('token');
        // $this->push_notification($tokens, $title, $body, $clickAction, 'data');

        if (isset($request->old)) {
            return redirect()->back()->with('success', 'درخواست با موفقیت ذخیره شد.');
        } elseif (isset($request->action)) {
            return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ارسال شد.');
        } else {
            return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ذخیره شد.');
        }
    }

    public function packdelete($id)
    {
        $pack = Packing::find($id);
        $pack->delete();
        return redirect()->back();
    }
    public function riderdelete($id)
    {
        $pack = Driver::find($id);
        $pack->delete();
        return redirect()->back();
    }

    public function requestResend($request_id)
    {

        $eRequest = ExportRequest::findOrFail($request_id);
        $rider_count = Driver::where('export_request_id', $request_id)->count();
        $factory = Factory::where('id', $eRequest->factory_id)->firstOrFail();

        $country = Country::where('name', $eRequest->country)->firstOrFail();
        $border = Border::where('country_id', $country->id)->where('name', $eRequest->border)->firstOrFail();

        if ($factory->wallet < ($rider_count * $border->price)) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'موجودی کیف پول شما کافی نمی باشد'])
                ->withInput();
        } else {

            $factory->wallet = $factory->wallet - ($rider_count * $border->price);
        }

        $transaction = new Transaction();
        $transaction->remain = $factory->wallet;
        $transaction->factory_id = $factory->id;
        $transaction->user_id = Auth::user()->id;
        $transaction->price = - ($rider_count * $border->price);
        $transaction->description = "مبلغ " . ($rider_count * $border->price) . " تومان بابت دوراظهاری صادرات با شماره شناسه " . $eRequest->id . " از کیف پول کسر شد.";
        $transaction->request_id = $eRequest->id;

        $eRequest->status = 0;
        $eRequest->created_at = Carbon::now();

        if (($rider_count * $border->price) != 0) {
            $transaction->save();
        }
        $factory->save();
        $eRequest->save();

        return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ارسال شد.');
    }
    public function morakhasi(Request $request)
    {
        //update

        $morakhasis = Morakhasi::where('status', 4)->orderBy('id', 'asc')->get();
        foreach ($morakhasis as $item) {
            $me = User::find($item->user_id);

            $histories = Morakhasi::where('user_id', $me->id)->where('type', $item->type)->where('status', 4)->where('id', '<', $item->id)->get();


            $mande = 0;
            $mande_h = 0;

            foreach ($histories as $history) {
                if ($history->time_type == 1) {
                    $mande += $history->days;
                } elseif ($history->time_type == 2) {
                    $mande_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                }
            }
            if ($item->time_type == 1) {
                $mande += $item->days;
            } elseif ($item->time_type == 2) {
                $mande_h += substr($item->hours, 0, 1) * 60 + substr($item->hours, 2, 2);
            }
            $item->days_remain = $mande;
            $item->minutes_remain = $mande_h;
            //
            $item->save();
        }

        //endupdate

        $user = \Illuminate\Support\Facades\Auth::user();
        $janeshinan = User::whereHasRole('admin')->where('active', 1)->get();
        $typeFilter = $startFilter = $endFilter = $usered = null;


        if ($user->hasRole('hamyar_admin')) {
            if ($request->startDate) {
                $startFilter = $request->startDate;
                $endFilter = $request->endDate;
                $usered = $request->user_filter;
                $typeFilter = $request->type;

                $start = explode("/", $request->startDate);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->endDate);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                if ($request->type == 1) {
                    if ($request->user_filter == 'all') {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->where('start', '<=', $end)->orderBy('id', 'desc')->get();
                    } else {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->where('start', '<=', $end)->orderBy('id', 'desc')
                            ->where('user_id', $request->user_filter)->get();
                    }
                } elseif ($request->type == 2) {
                    if ($request->user_filter == 'all') {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->where('start', '<=', $end)->whereIn('status', [3, 5])->orderBy('id', 'desc')
                            ->get();
                    } else {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->where('start', '<=', $end)->whereIn('status', [3, 5])->orderBy('id', 'desc')
                            ->where('user_id', $request->user_filter)->get();
                    }
                } elseif ($request->type == 3) {
                    if ($request->user_filter == 'all') {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->where('start', '<=', $end)->whereIn('status', [4])->orderBy('id', 'desc')->get();
                    } else {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->where('start', '<=', $end)->whereIn('status', [4])->orderBy('id', 'desc')
                            ->where('user_id', $request->user_filter)->get();
                    }
                }
            } else
                $morakhasiha = Morakhasi::orderBy('id', 'desc')->get();
        } else {
            $morakhasiha = Morakhasi::where('user_id', $user->id)->orWhere('janeshin_id', $user->id)->orderBy('id', 'desc')->get();
        }

        foreach ($morakhasiha as $item) {

            $estelaji = $estehghaghi = $bedon = 0;
            $estelaji_h = $estehghaghi_h = $bedon_h = 0;
            $histories = Morakhasi::where('user_id', $item->user_id)->where('status', 4)
                ->where('id', '<=', $item->id)
                //                ->where('start_date', 'like', substr($item->start_date, 0, 4) . '%')
                ->get();
            foreach ($histories as $history) {
                if ($history->time_type == 1) {
                    if ($history->type == 1) {
                        $estehghaghi += $history->days;
                        //                        $estehghaghi_h += $history->hours;
                    } elseif ($history->type == 2) {
                        $estelaji += $history->days;
                        //                        $estelaji_h += $history->hours;
                    } elseif ($history->type == 3) {
                        $bedon += $history->days;
                        //                        $bedon_h += $history->hours;

                    }
                } elseif ($history->time_type == 2) {
                    if ($history->type == 1) {
                        $estehghaghi_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                    } elseif ($history->type == 2) {
                        $estelaji_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                    } elseif ($history->type == 3) {
                        $bedon_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                    }
                }
            }
        }

        //            foreach ($histories as $history) {
        //
        //                if ($history->start_time == null) {
        //                    if ($history->type == 1)
        //                        $estehghaghi++;
        //                    elseif ($history->type == 2)
        //                        $estelaji++;
        //                    elseif ($history->type == 3)
        //                        $bedon++;
        //                } else {
        //                    $start = substr($history->start_time, 0, 2) * 60 + substr($history->start_time, 3, 2);
        //                    $end = substr($history->end_time, 0, 2) * 60 + substr($history->end_time, 3, 2);
        //                    $spend = $end - $start;
        //                    if ($history->type == 1)
        //                        $estehghaghi_h+=$spend;
        //                    elseif ($history->type == 2)
        //                        $estelaji_h+=$spend;
        //                    elseif ($history->type == 3)
        //                        $bedon_h+=$spend;
        //
        //                }
        //            }


        $item['estehghaghi'] = $estehghaghi;
        $item['estehghaghi_h'] = $estehghaghi_h;
        $item['estelaji_h'] = $estelaji_h;
        $item['estelaji'] = $estelaji;
        $item['bedon'] = $bedon;
        $item['bedon_h'] = $bedon_h;

        $item['user'] = User::find($item->user_id)->name . " " . User::find($item->user_id)->family;
        $item['janeshin'] = User::find($item->janeshin_id)->name . " " . User::find($item->janeshin_id)->family;
        if ($item->status == 1)
            $item['vaziat'] = 'در انتظار تائید جانشین';
        elseif ($item->status == 2)
            $item['vaziat'] = 'در انتظار تائید مدیریت';
        elseif ($item->status == 3)
            $item['vaziat'] = 'رد شده توسط جانشین';
        elseif ($item->status == 4)
            $item['vaziat'] = 'تائید نهایی';
        elseif ($item->status == 5)
            $item['vaziat'] = 'رد توسط مدیریت';
        $operation = 0;
        if ($item->status == 1 && $user->id == $item->janeshin_id)
            $operation = 1;
        elseif ($item->status == 2 && $user->id == 1)
            $operation = 1;
        $item['operation'] = $operation;



        if (isset($request->excell)) {
            session()->put('morakhasiha', $morakhasiha);

            return Excel::download(new MorakhasiExport, $user->family  . '.xlsx');
        }

        return view('morakhasi.list', compact('typeFilter', 'usered', 'startFilter', 'endFilter', 'janeshinan', 'morakhasiha'));
    }



    public function turnover(Request $request, $id = null)
    {
        if ($request->submit == "turnover" || !$request->submit) {
            $user = Auth::user();
            $role = $user->roles()->first()->name;
            $factories = Factory::all();
            if ($user->hasRole('manager|financial')) {
                $factory = FactoryUser::where('user_id', $user->id)->first();
                $factory = Factory::findOrFail($factory->factory_id);
                if ($request->start && $request->end) {
                    $start = explode("/", $request->start);
                    $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                    $end = explode("/", $request->end);
                    $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                    $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                    foreach ($result as $res) {
                        $res->append("fee");
                    }
                    return view('panel.financial.turnover', compact('factories', 'role', 'result'));
                } else {

                    return view('panel.financial.turnover', compact('factories', 'role'));
                }
            }
            if ($id) {

                $factory = Factory::findOrFail($id);
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                foreach ($result as $item)
                    $item->append('cars_count')->toArray();
                return view('panel.financial.turnover', compact('factories', 'role', 'result'));
            } elseif (!$id && (Auth::user()->hasRole('admin|hamyar_admin'))) {
                if ($request->start && $request->end) {
                    $start = explode("/", $request->start);
                    $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                    $end = explode("/", $request->end);
                    $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                    $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();

                    foreach ($result as $res) {
                        $res->append("fee");
                    }
                    return view('panel.financial.turnover', compact('factories', 'role', 'result'));
                }
                return view('panel.financial.turnover', compact('factories', 'role'));
            } else {
                abort(500);
            }
        } elseif ($request->submit == "excel") {
            //            session()->put('turnoverRequest', $request->all());
            //            $exporter = app()->makeWith(TurnoverExport::class, compact('request'));
            if ($id)
                session()->put("turnoverId", $id);
            return Excel::download(new TurnoverExport($request), "turnover" . '.xlsx');
        } else
            abort(500);
    }

    //    ============= از خط 1054 تا 1056 برسی شود
    public function updateFee(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'factory_id' => 'required|exists:factory,id',
            'fee' => 'required|numeric',
        ]);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $factory = Factory::find($request->factory_id);
        $factory->fee = $request->fee;
        $factory->save();
        return redirect()->back()->with('success', 'فی تغییر کرد');
    }
    function downloadExcel($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        if (!$eRequest->seen && (Auth::user()->roles()->first()->name == "admin" || Auth::user()->roles()->first()->name == "hamyar_admin")) {
            $eRequest->seen = 1;
            $eRequest->seener_id = Auth::user()->id;
            $eRequest->save();
        }
        session()->put('id', $id);
        $factory = Factory::find($eRequest->factory_id);
        //        return view('panel.request.packing');
        if($factory->type == 2){
            return Excel::download(new PackingFooladExport, $factory->name . "_$id" . '.xlsx');
        }
        return Excel::download(new PackingExport, $factory->name . "_$id" . '.xlsx');
    }
    function Baskol($id, $m)
    {
        $driver = Driver::findOrFail($id);
        if (!$driver->seen && (Auth::user()->roles()->first()->name == "admin" || Auth::user()->roles()->first()->name == "hamyar_admin")) {
            $driver->seen = 1;
            $driver->seener_id = Auth::user()->id;
            $driver->save();
            //            return $driver;
        }
        $text = explode("_", $driver->ghabzebaskol_name);



        /*
                $filename = 'test23.txt';
        $tempfile = tempnam(sys_get_temp_dir(), $filename);
        copy('http://dl.hamyartarkhis.com/test.txt', $tempfile);
        return response()->download($tempfile, $filename);

        */

        if (isset($text[1]) && !isset($text[2])) {
            $filename = $text[1];
            $tempfile = tempnam(sys_get_temp_dir(), $filename);
            copy('http://dl.hamyartarkhis.com/file/requests/baskol/' . $driver->ghabzebaskol_name, $tempfile);
            return response()->download($tempfile, $filename);

            // return Response::download('file/requests/baskol/' . $driver->ghabzebaskol_name, $text[1], [], 'inline');


        } else {
            $filename = $driver->ghabzebaskol_name;
            $tempfile = tempnam(sys_get_temp_dir(), $filename);
            copy('http://dl.hamyartarkhis.com/file/requests/baskol/' . $driver->ghabzebaskol_name, $tempfile);
            return response()->download($tempfile, $filename);

            // return Response::download('file/requests/baskol/' . $driver->ghabzebaskol_name, $driver->ghabzebaskol_name, [], 'inline');
        }
    }
    function downloadInvoice($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $factory = Factory::findOrFail($eRequest->factory_id);
        session()->put('id', $id);
        return Excel::download(new Invoice, $factory->name . "_$id" . '.xlsx');
    }
}
