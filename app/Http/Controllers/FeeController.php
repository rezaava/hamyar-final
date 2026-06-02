<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factory;
use App\Models\Fee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class FeeController extends Controller
{
    //
    public function list($id) {
        $factory = Factory::findOrFail($id);
        $fees=$factory->fees()->get();
        foreach ($fees as $fee)
            $fee->append(["jalalistart","jalaliend"]);
        return view('fee.list',compact('fees','id'));
    }
    public function create(Request $request,$id)
    {

        $data = $request->all();
        $rule = [
            'start' => 'required',
            'end' => 'required',
            'price' => 'required'
        ];
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);

        $start = explode("/", $request->start);
        $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
        $end = explode("/", $request->end);
        $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();

        DB::beginTransaction();
        try {
            $fee=new Fee();
            $fee->start = $start;
            $fee->end = $end;
            $fee->price= $request->price;
            $fee->factory_id= $id;
            $fee->save();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("danger","خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success","درخواست با موفقیت ثبت شد");
    }

    public function delete($id)
    {
        $fee=Fee::findOrFail($id);
        DB::beginTransaction();
        try {
            $fee->delete();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("error","خطایی در سرور رخ داده دوباره تلاش کنید");
        }
        return redirect()->back()->with("success","فی با موفقیت حذف شد");

    }


}
