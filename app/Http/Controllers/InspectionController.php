<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Inspection;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\Factory;

class InspectionController extends Controller
{
    //
    public function notverifiedlist()
    {
        $user = Auth::user();
        if (!$user->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $letters = Inspection::where('status',0)->where('factory_id',$factory->factory_id)->get();
        } else {
            $letters = Inspection::where('status',0)->get();
        }
        foreach ($letters as $letter){
            $letter->append(["jalalicreatedat","jalaliupdatedat","factoryname"]);
            $seener=User::find($letter->seener_id);
            if($seener)
                $letter['seener']=$seener->name.' '.$seener->family;
            else
                $letter['seener']='';
        }
        return view('inspection.notverfiedList',compact('letters'));
    }
    public function verifiedlist()
    {
        $user = Auth::user();
        if (!$user->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $letters = Inspection::where('status',1)->where('factory_id',$factory->factory_id)->get();
        } else {
            $letters = Inspection::where('status',1)->get();
        }
        foreach ($letters as $letter){
            $seener=User::find($letter->seener_id);
            if($seener)
                $letter['seener']=$seener->name.' '.$seener->family;
            else
                $letter['seener']='';

            $letter->append(["jalalicreatedat","jalaliupdatedat","factoryname"]);
        }
        return view('inspection.verfiedList',compact('letters'));
    }
    public function show($id)
    {
        $inspect=Inspection::findOrFail($id);
        $inspect->append(["jalalicreatedat","jalaliupdatedat","factoryname","type_name"]);
//        $path=asset('file/inspection/answer');
        $user=Auth::user();
        if(!$inspect->seener_id)
        {
            $inspect->seener_id=$user->id;
            $inspect->save();
        }
        return view('inspection.show',compact('inspect'));
    }
    public function accept(Request $request,$id)
    {
        $data = $request->all();
        $rule = [
            'ic' => 'required',
            'factor' => 'required',
            'unit_price' => 'required',
            'tax_price' => 'required',
            'sum_price' => 'required',
            'certificate_upload' => 'required|file',
            'factor_upload' => 'required|file',
            'image_upload' => 'required|file',
        ];
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $letter=Inspection::findOrFail($id);
        DB::beginTransaction();
        try {
            $letter->ic = $request->ic;
            $letter->factor = $request->factor;
            $letter->tax_price= $request->tax_price;
            $letter->sum_price= $request->sum_price;
            $letter->unit_price= $request->unit_price;
            $letter->status = '1';

            $file = $request->file('certificate_upload');
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
            $file->move('file/inspection/certificate', $pathName . $file->getClientOriginalExtension());
            $letter->certificate_upload= "/" . $pathName . $file->getClientOriginalExtension();

            $file = $request->file('factor_upload');
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
            $file->move('file/inspection/factor', $pathName . $file->getClientOriginalExtension());
            $letter->factor_upload= "/" . $pathName . $file->getClientOriginalExtension();

            $file = $request->file('image_upload');
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
            $file->move('file/inspection/image', $pathName . $file->getClientOriginalExtension());
            $letter->image_upload= "/" . $pathName . $file->getClientOriginalExtension();
            $letter->save();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("danger","خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success","درخواست با موفقیت تائید شد");
    }
    public function create(Request $request)
    {
        if ($request->isMethod("get")) {
            return view('inspection.create');
        } elseif ($request->isMethod("post")) {
            $data = $request->all();
            $rule = [
                'type' => 'required',
                'description' => 'required',
                'order' => 'required',
                'fee' => 'required',
                'perform' => 'required',
                'packing_upload' => 'required|file',
                'order_upload' => 'required|file',
                'save_upload' => 'required|file',
                'source_upload' => 'required|file',
                'perform_upload' => 'required|file',
                'invoice_upload' => 'required|file',
                'load_upload' => 'required|file',
                'ins_upload' => 'required|file',
            ];
            $valid = Validator::make($data,$rule);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            DB::beginTransaction();
            try {
                $letter=new Inspection();
                $letter->type = $request->type;
                $letter->description = $request->description;
                $letter->order_num = $request->order;
                $letter->fee = $request->fee ;
                $letter->perform = $request->perform;
                $letter->status = '0';

                $file = $request->file('ins_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/ins', $pathName . $file->getClientOriginalExtension());
                $letter->ins_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('load_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/load', $pathName . $file->getClientOriginalExtension());
                $letter->load_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('invoice_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/invoice', $pathName . $file->getClientOriginalExtension());
                $letter->invoice_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('perform_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/perform', $pathName . $file->getClientOriginalExtension());
                $letter->perform_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('source_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/source', $pathName . $file->getClientOriginalExtension());
                $letter->source_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('save_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/save', $pathName . $file->getClientOriginalExtension());
                $letter->save_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('order_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/order', $pathName . $file->getClientOriginalExtension());
                $letter->order_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $file = $request->file('packing_upload');
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                $file->move('file/inspection/packing', $pathName . $file->getClientOriginalExtension());
                $letter->packing_upload = "/" . $pathName . $file->getClientOriginalExtension();

                $user=Auth::user();
                $factoryuser = FactoryUser::where('user_id',$user->id)->first();
                $factory= Factory::find($factoryuser->factory_id);

                $letter->factory_id=$factory->id;

                $letter->save();
                DB::commit();
            } catch (\Exception $exception) {
                DB::rollback();
                return $exception;
                return redirect()->back()->with("danger","خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
            }
            return redirect('/inspection/notverified_list')->with("success","درخواست با موفقیت ثبت شد");
        }
    }
}
