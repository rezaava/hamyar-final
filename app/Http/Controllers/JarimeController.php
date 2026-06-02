<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Source;
use App\Models\Transaction;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Driver;
use App\Models\Jarime;
use App\Models\Border;
use App\Models\ExportRequest;
use Illuminate\Support\Facades\Auth;
use Shetabit\Payment\Facade\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;


class JarimeController extends Controller
{
    //
    public function all(Request $request)
    {
        if (Auth::user()->hasRole('admin|hamyar_admin')) {
            $jarimes = Jarime::orderBy('Id', 'desc')->paginate(20);
        } else {
            $factoryuser = FactoryUser::where('user_id', Auth::user()->id)->first();
            if (isset($factoryuser)) {
                $factory = Factory::find($factoryuser->factory_id);
            } else {
                $factory = null;
            }
            // $factory = Auth::user()->factory()->first();
            if (isset($factory)) {
                $jarimes = Jarime::where('factory_id', $factory->id)->orderBy('Id', 'desc')->paginate(20);
            } else {
                $jarimes = null;
            }
        }
        foreach ($jarimes as $source) {
            $source['user'] = User::where('id', $source->user_id)->first()->name . ' ' . User::where('id', $source->user_id)->first()->family;
            $source['factory'] = Factory::where('id', $source->factory_id)->first()->name;
            $source['shenas'] = Str::limit($source->shenase, 7);
            $source['shenasee'] = $source->shenase . ".";
            if ($source->type == 1)
                $source['shive'] = "تنخواه";
            elseif ($source->type == 2)
                $source['shive'] = "شرکت";
            elseif ($source->type == 3)
                $source['shive'] = "کارمند";

            if ($source->pardakht == 1)
                $source['pard'] = "کارخانه";
            elseif ($source->pardakht == 2)
                $source['pard'] = "شرکت";
        }
        return view('jarime.list', compact('jarimes'));
    }
    public function create(Request $request)
    {
        $user = Auth::user();
        $factory = ExportRequest::where('id', $request->request_id)->first();

        $jarime = new Jarime();
        $jarime->request_id = $request->request_id;
        $jarime->kotaj = $request->kotaj;
        $jarime->date = $request->date;
        $jarime->shenase = $request->jarime_id;
        $jarime->letter = $request->letter;
        $jarime->desc = $request->desc;
        $jarime->pardakht = $request->pardakht;
        $jarime->price = $request->price;
        $jarime->type = $request->pay;
        $jarime->user_id = $user->id;
        $jarime->factory_id = $factory->factory_id;

        $jarime->save();
        return redirect()->back()->with("success", "جریمه با موفقیت ثبت شد");
    }
}
