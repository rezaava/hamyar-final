<?php

namespace App\Http\Controllers;

use App\Models\Factory;
use App\Models\Driver;
use App\Models\FactoryUser;
use App\Models\Transaction;
use App\Models\ExportRequest;
use Illuminate\Http\Request;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Morilog\Jalali\Jalalian;
use App\Models\Country;
use App\Models\Packing;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PackingExport;
use App\Exports\StatisticsExport;
use App\Exports\wallet;
use Carbon\Carbon;

class WalletController extends Controller
{
    //
    public function factoryWallet($id)
    {

        $factory = Factory::where('id', $id)->firstOrFail();
        $transactions = $factory->transactions()->orderBy('created_at','asc')->paginate(20);

        return view('wallet.transactions_list', compact('transactions', 'factory'));
    }
    public function callback(Request $request, $price)
    {

        // $receipt = Payment::amount($price)
        //     ->transactionId($request->Authority)
        //     ->verify();
        // if ($request->Status  == 'OK')

        // return $price;

        if ($request->Status == 'OK') {
            $factoryuser = FactoryUser::where('user_id', Auth::id())->first();
            $factory = Factory::find($factoryuser->factory_id);
            // $factory->wallet = $factory->wallet + ((int)$price);
            // $factory->save();

            $transaction = new Transaction();
            $transaction->factory_id = $factory->id;
            $transaction->user_id = Auth::user()->id;
            $transaction->price = $price;
            $transaction->description = 'مبلغ ' . $price . ' توسط ' . Auth::user()->name . ' ' . Auth::user()->family . ' به کیف پول واریز شد.';
            $transaction->save();
            return redirect(route('wallet.charge'))->with('success', 'درخواست با موفقیت ثبت شد.');
        } else {
            return redirect(route('wallet.charge'))->with('danger', 'درخواست با خطا مواجه شد لطفا دوباره تلاش کنید.');
        }
    }
    public function getTransactions(Request $request)
    {

        $factory = null;

        if ($request->start) {
            $start = explode("/", $request->start);
            $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
            if (isset($request->end)) {
                $end = explode("/", $request->end);
                $end = (new Jalalian($end[0], $end[1], $end[2], 23, 59, 59))->toCarbon()->toDateTimeString();
            } else {
                $end = Carbon::now();
            }
        }
        // return $start.'-----'.$end;


        if (!Auth::user()->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', Auth::id())->first();
            $fid = Factory::find($factory->factory_id);
            if ($request->start) {
                $transactions = Transaction::where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->orderBy('created_at', 'Desc')->paginate(20)->appends(request()->query());
            } else
                $transactions = Transaction::where('factory_id', $fid->id)->orderBy('created_at', 'Desc')->paginate(20)->appends(request()->query());
        } else {
            if ($request->start)
                $transactions = Transaction::where('created_at', '>=', $start)->where('created_at', '<=', $end)->orderBy('created_at', 'Desc')->paginate(20)->appends(request()->query());

            else
                $transactions = Transaction::orderBy('created_at', 'Desc')->paginate(20)->appends(request()->query());
        }
        foreach ($transactions as $item) {
            $ff = Factory::where('id', $item->factory_id)->first();
            if ($ff)
                $item['factory'] = $ff->name;
            else
                $item['factory'] = "ناشناس";

            $jal = Jalalian::forge($item->created_at)->format('Y/m/d');
            $temp = strtotime($item->created_at);
            $time = date('G:i:s', $temp);
            $item['jalali_date'] = $jal;
            $item['jalali_time'] = $time;
        }

        return view('wallet.transactions_list', compact('transactions', 'factory'));
    }
    public function download(Request $request, $id)
    {
        // return $id;
        session()->put('f_id', $id);
        // return $request;
        if ($request->start) {
            $start = explode("/", $request->start);
            $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($end[0], $end[1], $end[2], 23, 59, 59))->toCarbon()->toDateTimeString();
            session()->put('end', $end);
            session()->put('start', $start);
        }
        // return session()->get('start').'-----'.session()->get('end');

        return Excel::download(new wallet(), "wallet" . '.xlsx');

        //  return Excel::download(new wallet, "wallet" . '.xlsx');
    }
    public function getTransactionsInput(Request $request)
    {
        $factory = null;

        if (isset($request->start)) {
            $start = explode("/", $request->start);
            $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
        } else {
            $start = Carbon::now()->subYears(1);
        }
        if (isset($request->end)) {
            $end = explode("/", $request->end);
            $end = (new Jalalian($end[0], $end[1], $end[2], 23, 59, 59))->toCarbon()->toDateTimeString();
        } else {
            $end = Carbon::now();
        }
        if (!Auth::user()->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', Auth::id())->first();
            $fid = Factory::find($factory->factory_id);
            if ($request->start) {
                $transactions = Transaction::where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('price', '>', 0)
                    ->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
            } else {
                $transactions = Transaction::where('factory_id', $fid->id)->where('price', '>', 0)->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
            }
        } else
        if ($request->start) {
            $transactions = Transaction::where('price', '>', 0)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('price', '>', 0)
                ->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
        } else {
            $transactions = Transaction::where('price', '>', 0)->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
        }
        foreach ($transactions as $item) {
            $ff = Factory::where('id', $item->factory_id)->first();
            if ($ff)
                $item['factory'] = $ff->name;
            else
                $item['factory'] = "ناشناس";

            $jal = Jalalian::forge($item->created_at)->format('%B %d، %Y');
            $temp = strtotime($item->created_at);
            $time = date('G:i:s', $temp);
            $item['jalali'] = $jal . " - " . $time;
        }
        return view('wallet.transactions_list_input', compact('transactions', 'factory'));
    }
    public function getTransactionsOutput(Request $request)
    {
        // return $request;
        $factory = null;

        // if ($request->start) {
        //     $start = explode("/", $request->start);
        //     $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
        if (isset($request->start)) {
            $start = explode("/", $request->start);
            $start = (new Jalalian($start[0], $start[1], $start[2], 0, 0, 0))->toCarbon()->toDateTimeString();
        } else {
            $start = Carbon::now()->subYears(1);
        }
        if (isset($request->end)) {
            $end = explode("/", $request->end);
            $end = (new Jalalian($end[0], $end[1], $end[2], 23, 59, 59))->toCarbon()->toDateTimeString();
        } else {
            $end = Carbon::now();
        }
        // }
        // return $start;
        if (!Auth::user()->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', Auth::id())->first();
            $factory = Factory::find($factory->factory_id);
            if ($request->start) {
                $transactions = Transaction::where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('price', '<', 0)
                    ->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
            } else {
                $transactions = Transaction::where('factory_id', $factory->id)->where('price', '<', 0)->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
            }
        } else {
            if ($request->start) {
                $transactions = Transaction::where('price', '<', 0)->where('created_at', '>=', $start)->where('created_at', '<=', $end)
                    ->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
            } else {
                $transactions = Transaction::where('price', '<', 0)->orderBy('created_at', 'asc')->paginate(20)->appends(request()->query());
            }
        }
        foreach ($transactions as $item) {
            //  $shenase=explode('شماره شناسه ',$item->description);
            // $shenase=explode(' از کیف پول کسر شد.',$shenase[1]);
            $req = ExportRequest::where('id', $item->request_id)->first();
            if (isset($req)) {
                $mashinha = Driver::where('export_request_id', $req->id)->count();
                $item['cars'] = $mashinha;
                $item['kotaj'] = $req->kotaj_number;
            } else {
                $item['cars'] = '--';
                $item['kotaj'] = 0;
            }



            $ff = Factory::where('id', $item->factory_id)->first();
            if ($ff)
                $item['factory'] = $ff->name;
            else
                $item['factory'] = "ناشناس";

            $jal = Jalalian::forge($item->created_at)->format('%B %d، %Y');
            $temp = strtotime($item->created_at);
            $time = date('G:i:s', $temp);
            $item['jalali'] = $jal . " - " . $time;
        }
        return view('wallet.transactions_out_list', compact('transactions', 'factory'));
    }
    public function getTransactionsFactories()
    {
        $factories = Factory::all();
        foreach ($factories as $factory) {
            $sumIn = $sumOut = 0;

            $transIn = Transaction::where('factory_id', $factory->id)->where('price', '>', 0)->get();
            foreach ($transIn as $item) {
                $sumIn += $item->price;
            }
            $transOut = Transaction::where('factory_id', $factory->id)->where('price', '<', 0)->get();
            foreach ($transOut as $item) {
                $sumOut += $item->price;
            }
            $factory['in'] = $sumIn;
            $factory['out'] = $sumOut;
        }
        return view('wallet.transactions_factories_list', compact('factories'));
    }
    public function getChargeWallet()
    {



        $factory = FactoryUser::where('user_id', Auth::id())->first();
        $factory = Factory::find($factory->factory_id);

        return view('wallet.charge', compact('factory'));
    }
    public function postChargeWallet(Request $request)
    {

        $invoice = new Invoice();  //create invoice
        $invoice->amount($request->price);
        $payment = Payment::callbackUrl(route('payment.callback', [$request->price]));
        $payment->purchase($invoice, function ($driver, $transactionId) {
            // we can store $transactionId in database
        });
        # you can specify callbackUrl
        // Payment::callbackUrl('http://yoursite.com/verify')->purchase(
        //     $invoice,
        //     function ($driver, $transactionId) {
        //         // we can store $transactionId in database
        //     }
        // );

        return $payment->pay()->render();

        //        try {

        //            DB::beginTransaction();


        //            $factory = Auth::user()->Factory->first();
        //            $factory->wallet = $factory->wallet + ((int) $request->input('price'));
        //            $factory->save();
        //
        //            $transaction = new Transaction();
        //            $transaction->factory_id = $factory->id;
        //            $transaction->user_id = Auth::user()->id;
        //            $transaction->price = $request->input('price');
        //            $transaction->description = 'مبلغ '.$request->input('price').' توسط '.Auth::user()->name.' '.Auth::user()->family.' به کیف پول واریز شد.';
        //            $transaction->save();

        //            DB::commit();

        //        } catch (Exception $exception){
        //            DB::rollback();
        //            return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
        //        }

        return redirect()->route('wallet.list')->with('success', 'پرداخت با موفقیت انجام شد.');
    }
    public function code(Request $request)
    {

        if (!$request->code) {
            return back()->with('warning', 'کد وارد نشده.');
        }

        $trans = Transaction::find($request->id);
        $trans->code = $request->code;
        $trans->save();

        $factoryuser = FactoryUser::where('user_id', Auth::user()->id)->first();
        $factory = Factory::find($factoryuser->factory_id);
        $factory->wallet = $factory->wallet + ((int)$trans->price);
        $factory->save();


        $trans = Transaction::find($request->id);
        $trans->remain = $factory->wallet;
        $trans->save();


        return back()->with('success', 'کد با موفقیت ثبت و پول به حساب واریز شد.');
    }
    public function payment(Request $request)
    {
        if ($request->isMethod("get")) {
            return view('panel.financial.payment');
        } elseif ($request->isMethod("post")) {
            $valid = Validator::make($request->all(), [
                'price' => 'required|numeric|min:1',
                'date' => ['required'],
                //                'regex:/^1[34][0-9][0-9]\/((1[0-2])|([1-9]))\/(([12][0-9])|(3[01])|[1-9])$/'
                'image' => 'required|image',
            ]);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            $user = Auth::user();
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $factory = Factory::findOrFail($factory->factory_id);
            $payment = new Payment;
            $payment->price = $request->price;
            $date = explode("/", $request->date);
            $date = (new Jalalian($this->convert($date[0]), $this->convert($date[1]), $this->convert($date[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
            $payment->date = $date;
            $file = $request->file('image');
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $payment->image = 'file/financial/payment' . $pathName;
            $payment->factory_id = $factory->id;
            DB::beginTransaction();
            try {
                // $file->move('file/financial/payment', $pathName);
                Storage::disk('ftp')->put('/public_html/file/financial/payment/' . $pathName, fopen($file, 'r+'));


                $payment->save();
                DB::commit();
            } catch (\Exception $exception) {
                DB::rollBack();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده است');
            }
            return redirect()->back()->with('success', 'پرداخت با موفقیت ارسال شد.');
        } else
            abort(404);
    }
    public function financialReport(Request $request)
    {
        $user = Auth::user();
        $role = $user->roles()->first()->name;
        if ($role == "admin" || $role == "hamyar_admin") {
            $factories = Factory::all();
            if ($request->start && $request->end) {
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $payments = Payment::where(function ($query) use ($request) {
                    if ($request->id) {
                        $factory = Factory::findOrFail($request->id);
                        $query->where('factory_id', $factory->id);
                    }
                })->where('date', '>=', $start)->where('date', '<=', $end)->get();
                $result = ExportRequest::where(function ($query) use ($request) {
                    if ($request->id) {
                        $factory = Factory::findOrFail($request->id);
                        $query->where('factory_id', $factory->id);
                    }
                })->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                return view('dashboard.financial.report', compact('payments', 'result', 'role', 'factories'));
            } else {

                return view('dashboard.financial.report', compact('role', 'factories'));
            }
        } else {
            if ($request->start && $request->end) {
                $user = Auth::user();
                $factory = FactoryUser::where('user_id', $user->id)->first();
                $factory = Factory::findOrFail($factory->factory_id);
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $payments = $factory->payments()->where('date', '>=', $start)->where('date', '<=', $end)->get();
                $result = ExportRequest::where('factory_id', $factory->id)->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                return view('dashboard.financial.report', compact('payments', 'result', 'role'));
            } else {
                return view('dashboard.financial.report', compact('role'));
            }
        }
    }
}
