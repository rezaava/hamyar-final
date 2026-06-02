<?php

namespace App\Http\Controllers;

use App\Models\Factory;
use App\Models\Transaction;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function charge()
    {
        if (Auth::user()->id != 1731 && Auth::user()->id != 1767) {
            abort(403);
        }

        $factories = Factory::where('active', 1)->orderBy('name','asc')->get();
        return view('charge', compact('factories'));
    }
    public function charge_post(Request $request)
    {
        if (Auth::user()->id != 1731 && Auth::user()->id != 1767) {
            abort(403);
        }

        $factory = Factory::findOrFail($request->factory_id);

        $factory->wallet += $request->price;

        $factory->save();

        $transaction = new Transaction();
        $transaction->factory_id = $factory->id;
        $transaction->remain = $factory->wallet;
        $transaction->user_id = Auth::user()->id;
        $transaction->price = $request->price;
        $transaction->description = 'مبلغ ' . $request->price . ' تومان توسط آقای گرجی شارژ شد ';
        $transaction->save();


        return redirect()->back()->with('success','کیف پول با موفقیت شارژ شد.');
    }
}
