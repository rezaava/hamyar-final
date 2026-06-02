<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DashboardMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Morilog\Jalali\Jalalian;


use Illuminate\Support\Facades\Input;


class DashboardMessageController extends Controller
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
    //
    public function create(Request $request)
    {

        if ($request->isMethod("get")) {

            return view("message.create");

        } elseif ($request->isMethod("post")) {

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'message' => 'required',
                'start' => 'required',
                'end' => 'required',

            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->errors())->withInput(Input::all());
            }

            DB::beginTransaction();

///////////////
            ///save message
            try {
                $message = new DashboardMessage();

                //link
                if ($request->hasFile('link')) {
                    $link = $request->file('link');
                    $link_name = $request->id . "_" . $request->name . "_" . time() . "." . $link->getClientOriginalExtension();
                    $destination_path = 'files/message';
                    $link->move($destination_path, $link_name);
                    $message->link = '/' . $link_name;
                }

                //image
                if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $image_name = $request->id . "_" . $request->name . "_" . time() . "." . $image->getClientOriginalExtension();
                    $destination_path = 'files/message';
                    $image->move($destination_path, $image_name);
                    $message->image = '/' . $image_name;
                }

                $message->title = $request->title;
                $message->message = $request->message;

                //start
                
                            $start = explode("/", $request->start);
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();

                
                
                // $miladi_start = explode('/', $request->start);
                // $miladi_start_ok = Verta::getGregorian($this->convert($miladi_start[0]), $this->convert($miladi_start[1]), $this->convert($miladi_start[2])); // [2015,12,25]
                // $start = $this->convert($miladi_start_ok[0]).'/'.
                //     $this->convert($miladi_start_ok[1]).'/'.
                //     $this->convert($miladi_start_ok[2]).
                //     ' 00:00:00';
                $message->start = $start;

                //end
                // $miladi_end = explode('/', $request->end);
                // $miladi_end_ok = Verta::getGregorian($this->convert($miladi_end[0]), $this->convert($miladi_end[1]), $this->convert($miladi_end[2])); // [2015,12,25]
                // $end = $this->convert($miladi_end_ok[0]).'/'.
                //     $this->convert($miladi_end_ok[1]).'/'.
                //     $this->convert($miladi_end_ok[2]).
                //     ' 23:59:59';
                $message->end = $end;

                $message->save();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return $e;
                return redirect()->back()->with("error", "خطایی در سرور رخ داده.")->withInput(Input::all());
            }
            return redirect('/message/list')->with("success", "پبام با موفقیت ثبت شد.");

        } else {
            abort(404);
        }
    }

    public function delete($id)
    {
        $msg = DashboardMessage::findOrFail($id);
        try {
            $msg->Delete();
        } catch (\Exception $e) {
            return redirect()->back()->with("error", "خطایی در سرور رخ داده.")->withInput(Input::all());
        }
        return redirect()->back()->with("success", "پبام با موفقیت حذف شد.");


    }
    public function all()
    {
        $notifications = DashboardMessage::orderBy('id','desc')->get();
        foreach ($notifications as $notification)
            $notification->append("jalali")->toArray();
        return view("message.list", compact('notifications'));
    }


}
