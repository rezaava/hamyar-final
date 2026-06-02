<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carbon;
use App\Models\DashboardMessage;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Packing;
use App\Models\Driver;
use App\Models\Transaction;
use App\Models\Country;
use App\Models\Source;
use App\Models\Room;
use App\Models\Storage;
use App\Models\ExportRequest;
use \Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class SourceController extends Controller
{
    //
    public function create(Request $request)
    {
        $factories = Factory::where('active', 1)->get();
        $user = Auth::user();
        $factoryuser = FactoryUser::where('user_id', $user->id)->first();
        if (isset($factoryuser)) {
            $factory = Factory::find($factoryuser->factory_id);
        } else {
            $factory = null;
        }

        $rooms = Room::all();

        return view('source.create', compact('factories', 'user', 'factory', 'rooms'));
    }

    public function show(Request $request, $id)
    {
        $rooms = Room::all();
        $source = Source::find($id);
        if (Auth::user()->hasRole('admin|hamyar_admin')) {
            if (!$source->seener_id) {
                $source->seener_id = Auth::user()->id;
                $source->save();
            }
        }
        return view('source.show', compact('source', 'rooms'));
    }

    public function notverifiedList(Request $request)
    {

        if (Auth::user()->hasRole('admin|hamyar_admin')) {
            $sources = Source::where('status', '!=', 10)->orderBy('Id', 'desc')->get();
        } elseif (Auth::user()->hasRole('moshtari')) {
            $sources = Source::where('status', '!=', 10)->where('user_id', Auth::user()->id)->orderBy('Id', 'desc')->get();
        } else {
            $factory = Auth::user()->factory()->first();
            $sources = Source::where('status', '!=', 10)->where('factory_id', $factory->id)->orderBy('Id', 'desc')->get();
        }
        foreach ($sources as $source) {
            $source['user'] = User::where('id', $source->user_id)->first()->name . ' ' . User::where('id', $source->user_id)->first()->family;
            $source['factory'] = Factory::where('id', $source->factory_id)->first()->name;

            $jal = Jalalian::forge($source->created_at)->format('%B %d، %Y');
            $temp = strtotime($source->created_at);
            $time = date('G:i:s', $temp);
            $source['jalalicreatedat'] = $jal . " - " . $time;

            $seener = User::find($source->seener_id);
            if ($seener)
                $source['seener'] = $seener->name . ' ' . $seener->family;
            else
                $source['seener'] = '';
            if ($source->status == 1)
                $source['st'] = 'ایجاد شده';
            elseif ($source->status == 11)
                $source['st'] = 'بازگشت به کارخانه جهت اصلاح';
            elseif ($source->status == 2)
                $source['st'] = 'درفت ارسال شده';
            elseif ($source->status == 3)
                $source['st'] = 'بازگشت به شرکت جهت اصلاح';
            elseif ($source->status == 4)
                $source['st'] = 'منتظر فایل اصلی';

            elseif ($source->status == 10)
                $source['st'] = 'رد شده';
        }
        return view('source.list', compact('sources'));
    }

    public function verifiedList(Request $request)
    {
        if (Auth::user()->hasRole('admin|hamyar_admin')) {
            $sources = Source::where('status', '=', 10)->orderBy('Id', 'desc')->get();
        } elseif (Auth::user()->hasRole('moshtari')) {
            $sources = Source::where('status', '=', 10)->where('user_id', Auth::user()->id)->orderBy('Id', 'desc')->get();
        } else {
            $factory = Auth::user()->factory()->first();
            $sources = Source::where('status', '=', 10)->where('factory_id', $factory->id)->orderBy('Id', 'desc')->get();
        }
        foreach ($sources as $source) {
            $source['user'] = User::where('id', $source->user_id)->first()->name . ' ' . User::where('id', $source->user_id)->first()->family;
            $source['factory'] = Factory::where('id', $source->factory_id)->first()->name;

            $jal = Jalalian::forge($source->created_at)->format('%B %d، %Y');
            $temp = strtotime($source->created_at);
            $time = date('G:i:s', $temp);
            $source['jalalicreatedat'] = $jal . " - " . $time;
            $source['st'] = "دریافت از اتاق بازرگانی";


            $seener = User::find($source->seener_id);
            if ($seener)
                $source['seener'] = $seener->name . ' ' . $seener->family;
            else
                $source['seener'] = '';
        }
        return view('source.list', compact('sources'));
    }

    public function createPost(Request $request)
    {
        $user = Auth::user();
        $factoryuser = FactoryUser::where('user_id', $user->id)->first();
        if (isset($factoryuser)) {
            $factory = Factory::find($factoryuser->factory_id);
        } else {
            $factory = null;
        }

        $source = new Source();
        $source->room = $request->room;
        $source->kotaj = $request->kotaj;
        $source->user_id = $user->id;
        $source->factory_id = $request->factory_id;
        $source->description = $request->tozih;
        $ezhar = $request->file('ezhar');
        if ($ezhar != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $ezhar->getClientOriginalExtension();
            // $ezhar->move('file/mabda/ezhar', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/ezhar/' . $addr, fopen($ezhar, 'r+'));

            $source->ezhar = $addr;
        }
        $packing = $request->file('packing');
        if ($packing != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $packing->getClientOriginalExtension();
            // $packing->move('file/mabda/packing', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/packing/' . $addr, fopen($packing, 'r+'));

            $source->packing = $addr;
        }
        $invoice = $request->file('invoice');
        if ($invoice != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $invoice->getClientOriginalExtension();
            // $invoice->move('file/mabda/invoice', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/invoice/' . $addr, fopen($packing, 'r+'));

            $source->invoice = $addr;
        }

        $introd = $request->file('introd');
        if ($introd != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $introd->getClientOriginalExtension();
            // $introd->move('file/mabda/introd', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/introd/' . $addr, fopen($introd, 'r+'));

            $source->introd = $addr;
        }
        $barname = $request->file('barname');
        if ($barname != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $barname->getClientOriginalExtension();
            // $barname->move('file/mabda/barname', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/barname/' . $addr, fopen($barname, 'r+'));

            $source->barname = $addr;
        }
        $source->save();
        return redirect('/source/notverified_list')->with("success", "درخواست با موفقیت ثبت شد");
    }

    public function recreatePost(Request $request, $id)
    {
        $user = Auth::user();
        $factory = Auth::user()->factory()->first();

        $source = Source::find($id);
        $source->room = $request->room;
        $source->kotaj = $request->kotaj;
        $source->user_id = $user->id;
        $source->status = 1;
        $source->description = $request->tozih;
        $ezhar = $request->file('ezhar');
        if ($ezhar != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $ezhar->getClientOriginalExtension();
            // $ezhar->move('file/mabda/ezhar', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/ezhar/' . $addr, fopen($ezhar, 'r+'));

            $source->ezhar = $addr;
        }
        $packing = $request->file('packing');
        if ($packing != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $packing->getClientOriginalExtension();
            // $packing->move('file/mabda/packing', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/packing/' . $addr, fopen($packing, 'r+'));

            $source->packing = $addr;
        }
        $invoice = $request->file('invoice');
        if ($invoice != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $invoice->getClientOriginalExtension();
            // $invoice->move('file/mabda/invoice', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/invoice/' . $addr, fopen($invoice, 'r+'));

            $source->invoice = $addr;
        }

        $introd = $request->file('introd');
        if ($introd != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $introd->getClientOriginalExtension();
            // $introd->move('file/mabda/introd', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/introd/' . $addr, fopen($introd, 'r+'));

            $source->introd = $addr;
        }
        $barname = $request->file('barname');
        if ($barname != null) {
            $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $barname->getClientOriginalExtension();
            // $barname->move('file/mabda/barname', $addr);
            Storage::disk('ftp')->put('public_html/file/mabda/barname/' . $addr, fopen($barname, 'r+'));

            $source->barname = $addr;
        }
        $source->save();
        return redirect('/source/notverified_list')->with("success", "درخواست با موفقیت ثبت شد");
    }

    public function accept(Request $request, $id, $status)
    {
        $source = Source::find($id);

        if ($status == 2) {
            $source = Source::find($id);
            $draft = $request->file('draft');
            if ($draft != null) {
                $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $draft->getClientOriginalExtension();
                // $draft->move('file/mabda/draft', $addr);
                Storage::disk('ftp')->put('public_html/file/mabda/draft/' . $addr, fopen($draft, 'r+'));

                $source->draft = $addr;
            }
            if (!$source->secondary_id)
                $source->secondary_id = Auth::user()->id;
            $source->status = 2;
            $source->save();
            return redirect()->back()->with("success", "درفت با موفقیت ثبت شد");
        } elseif ($status == 3) {
            $source->status = 3;
            $source->dalil .= 'نظر کارخانه:' . $request->dalil . '<br>';
            $source->save();
            return redirect()->back()->with("success", " با موفقیت رد شد");
        } elseif ($status == 11) {
            $source->status = 11;
            $source->dalil .= 'نظر شرکت:' . $request->dalil . '<br>';
            $source->save();
            return redirect()->back()->with("success", " با موفقیت رد شد");
        } elseif ($status == 4) {
            $source->status = 4;
            $source->save();
            return redirect()->back()->with("success", " با موفقیت تائید شد");
        } elseif ($status == 10) {
            $source->status = 10;
            $orginal = $request->file('orginal');
            if ($orginal != null) {
                $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $orginal->getClientOriginalExtension();
                $orginal->move('file/mabda/orginal', $addr);
                $source->orginal = $addr;
            }
            $source->save();
            return redirect()->back()->with("success", " با موفقیت تائید نهایی شد");
        }
    }
}
