<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Carbon;
use App\Models\DashboardMessage;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Packing;
use App\Models\Import;
use App\Models\Transaction;
use App\Models\Country;
use App\Models\Border;
use App\Models\ExportRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class ImportController extends Controller
{
    //
    public function importCreate(Request $request) {
        if ($request->country_id != null) {
            $country = Country::findOrFail($request->country_id);
            $borders = $country->borders()->get();
            return redirect()->back()->with([
                'status' => 'success',
                'borders' => $borders,
            ],200);
        }
        $countries = Country::all();
        $countries = json_encode($countries);
        return view('dashboard.import.create',compact('countries'));
    }
    public function importStore(Request $request) {
        $data = $request->all();
        $rule = [
            'packing.*.description' => 'required',
            'packing.*.rate' => 'required',
            'packing.*.count' => 'required',
            'packing.*.price' => 'required',
            'packing.*.net_weight' => 'required',
            'packing.*.gross_weight' => 'required',
            'seller' => 'required',
            'invoice_number' => 'required',
            'invoice_file' => 'required|file',
            'packing_number' => 'required',
            'packing_file' => 'required|file',
            'order_number' => 'required',
            'order_file' => 'required|file',
            'lading_number' => 'required',
            'lading_file' => 'required|file',
            'perform_number' => 'required',
            'perform_file' => 'required|file',
            'policy_number' => 'required',
            'policy_file' => 'required|file',
            'inspection_number' => 'required',
            'inspection_file' => 'required|file',
//            'manifest' => 'required|file',
//            'integration_file' => 'required|file',
//            'bill_file' => 'required|file',
            'origin_file' => 'required|file',
//            'description' => 'required',
//            'weight' => 'required',
            'country' => 'required|exists:countries,id',
            'border' => 'required|exists:borders,id',
//            'order_registration_number' => 'required|numeric',
        ];
        if ($request->optional && count($request->optional) > 0) {
            $optional_rule = [
                'optional.*.title' => 'required',
                'optional.*.file' => 'nullable|file',
            ];
            $rule = array_merge($rule,$optional_rule);
        }
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $user = Auth::user();
        $factory = FactoryUser::where('user_id',$user->id)->first();
        $factory = Factory::findOrFail($factory->factory_id);
        DB::beginTransaction();
        try {
            $import = new Import;
            $import->invoice_number = $request->invoice_number;
            $import->packing_number = $request->packing_number;
            $import->order_number = $request->order_number;
            $import->seller = $request->seller;
//            $import->order_registration_number = $request->order_registration_number;
            $import->lading_number = $request->lading_number;
            $import->perform_number = $request->perform_number;
            $import->policy_number = $request->policy_number;
            $import->inspection_number = $request->inspection_number;
//            $import->description = $request->description;
//            $import->weight = $request->weight;
            $import->country_id = $request->country;
            $import->border_id = $request->border;
            $file = $request->file('invoice_file');
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
            $file->move('file/import/invoice', $pathName . $file->getClientOriginalExtension());
            $import->invoice_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('packing_file');
            $file->move('file/import/packing', $pathName . $file->getClientOriginalExtension());
            $import->packing_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('order_file');
            $file->move('file/import/order', $pathName . $file->getClientOriginalExtension());
            $import->order_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('lading_file');
            $file->move('file/import/lading', $pathName . $file->getClientOriginalExtension());
            $import->lading_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('perform_file');
            $file->move('file/import/perform', $pathName . $file->getClientOriginalExtension());
            $import->perform_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('policy_file');
            $file->move('file/import/policy', $pathName . $file->getClientOriginalExtension());
            $import->policy_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('inspection_file');
            $file->move('file/import/inspection', $pathName . $file->getClientOriginalExtension());
            $import->inspection_file = "/" . $pathName . $file->getClientOriginalExtension();
            $file = $request->file('origin_file');
            $file->move('file/import/origin', $pathName . $file->getClientOriginalExtension());
            $import->origin_file = "/" . $pathName . $file->getClientOriginalExtension();
            $factory->imports()->save($import);
            if ($request->optional != null && is_array($request->optional) && sizeof($request->optional) != 0) {
                foreach ($request->optional as $key => $optional) {
                    $opt = new ImportOptional;
                    $opt->title = $optional['title'];
                    $opt->description = $optional['description'];
                    $file = null;
                    if (isset($optional["file"]))
                        $file = $optional["file"];
                    if ($file != null) {
                        $temp = $pathName . "_$key";
                        $file->move('file/import/optional', $temp . $file->getClientOriginalExtension());
                        $opt->file = $pathName . $file->getClientOriginalExtension();
                    }
                    $import->optionals()->save($opt);
                }
            }
            foreach ($request->packing as $packing) {
                $pack = new ImportPacking;
                $pack->description = $packing['description'];
                $pack->rate = $packing['rate'];
                $pack->count = $packing['count'];
                $pack->price = $packing['price'];
                $pack->net_weight = $packing['net_weight'];
                $pack->gross_weight = $packing['gross_weight'];
                $import->packings()->save($pack);
            }
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("danger","خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success","درخواست با موفقیت ثبت شد");
    }
    public function importsList() {
        $user = Auth::user();
        if (!$user->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $imports = Import::whereIn('status',[0,-1])->where('factory_id',$factory->factory_id)->get();
        } else {
            $imports = Import::where('status',0)->get();
        }
        foreach ($imports as $import)
            $import->append("jalalicreatedat");
        return view('dashboard.import.list',compact('imports'));
    }
    public function importsVrtifiedList() {
        $user = Auth::user();
        if (!$user->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $imports = Import::where('status',1)->where('factory_id',$factory->factory_id)->get();
        } else {
            $imports = Import::where('status',1)->get();
        }
        foreach ($imports as $import)
            $import->append(["jalalicreatedat","last_message"]);
        return view('dashboard.import.verfiedList',compact('imports'));
    }
    public function importShow($id) {
        $user = Auth::user();
        $import = Import::findOrFail($id);
        if (!$user->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $factory = Factory::findOrFail($factory->factory_id);
            if ($import->factory_id != $factory->id)
                abort(404);
        }
        $messages = $import->messages()->get();
        foreach ($messages as $message)
            $message->append(["jalalicreatedat","sender"])->toArray();
        $optionals = $import->optionals()->get();
        $packings = $import->packings()->get();
        $drivers = $import->drivers()->get();
        return view('dashboard.import.show',compact('import','messages','id','optionals','packings','drivers'));
    }
    public function importEdit($id,Request $request) {
        $import = Import::findOrFail($id);
        if ($import->status != -1)
            abort(403);
        if ($request->isMethod("get")) {
            $user = Auth::user();
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $factory = Factory::findOrFail($factory->factory_id);
            if ($import->factory_id != $factory->id)
                abort(404);
            $optionals = $import->optionals()->get();
            $packings = $import->packings()->get();
            $countries = Country::all();
            $countries = json_encode($countries);
            $optionals = json_decode($optionals);
            $country = Country::findOrFail($import->country_id);
            $borders = $country->borders()->get();
            return view('panel.import.edit',compact('import','id','optionals','packings','countries','borders'));
        } elseif ($request->isMethod("post")) {
            $data = $request->all();
            $rule = [
                'packing.*.description' => 'required',
                'packing.*.rate' => 'required',
                'packing.*.count' => 'required',
                'packing.*.price' => 'required',
                'packing.*.net_weight' => 'required',
                'packing.*.gross_weight' => 'required',
                'seller' => 'required',
                'invoice_number' => 'required',
                // 'invoice_file' => 'required|file',
                'packing_number' => 'required',
                // 'packing_file' => 'required|file',
                'order_number' => 'required',
                // 'order_file' => 'required|file',
                'lading_number' => 'required',
                // 'lading_file' => 'required|file',
                'perform_number' => 'required',
                // 'perform_file' => 'required|file',
                'policy_number' => 'required',
                // 'policy_file' => 'required|file',
                'inspection_number' => 'required',
                // 'inspection_file' => 'required|file',
                // 'origin_file' => 'required|file',
                'description' => 'required',
                'weight' => 'required',
                'country' => 'required|exists:countries,id',
                'border' => 'required|exists:borders,id',
            ];
            if ($request->optional && count($request->optional) > 0) {
                $optional_rule = [
                    'optional.*.title' => 'required',
                    'optional.*.file' => 'nullable|file',
                ];
                $rule = array_merge($rule,$optional_rule);
            }
            $valid = Validator::make($data,$rule);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            $import->status = 0;
            $import->invoice_number = $request->invoice_number;
            $import->packing_number = $request->packing_number;
            $import->order_number = $request->order_number;
            $import->seller = $request->seller;
            $import->lading_number = $request->lading_number;
            $import->perform_number = $request->perform_number;
            $import->policy_number = $request->policy_number;
            $import->inspection_number = $request->inspection_number;
            $import->description = $request->description;
            $import->weight = $request->weight;
            $import->country_id = $request->country;
            $import->border_id = $request->border;
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
            $file = $request->file('invoice_file');
            if ($file) {
                $file->move('file/import/invoice', $pathName . $file->getClientOriginalExtension());
                $import->invoice_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('packing_file');
            if ($file) {
                $file->move('file/import/packing', $pathName . $file->getClientOriginalExtension());
                $import->packing_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('order_file');
            if ($file) {
                $file->move('file/import/order', $pathName . $file->getClientOriginalExtension());
                $import->order_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('lading_file');
            if ($file) {
                $file->move('file/import/lading', $pathName . $file->getClientOriginalExtension());
                $import->lading_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('perform_file');
            if ($file) {
                $file->move('file/import/perform', $pathName . $file->getClientOriginalExtension());
                $import->perform_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('policy_file');
            if ($file) {
                $file->move('file/import/policy', $pathName . $file->getClientOriginalExtension());
                $import->policy_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('inspection_file');
            if ($file) {
                $file->move('file/import/inspection', $pathName . $file->getClientOriginalExtension());
                $import->inspection_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('origin_file');
            if ($file) {
                $file->move('file/import/origin', $pathName . $file->getClientOriginalExtension());
                $import->origin_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $import->save();
            $import->optionals()->delete();
            if ($request->optional != null && is_array($request->optional) && sizeof($request->optional) != 0) {
                foreach ($request->optional as $key => $optional) {
                    $opt = new ImportOptional;
                    $opt->title = $optional['title'];
                    $opt->description = $optional['description'];
                    $file = null;
                    if (isset($optional["file"]))
                        $file = $optional["file"];
                    if ($file != null) {
                        $temp = $pathName . "_$key";
                        $file->move('file/import/optional', $temp . $file->getClientOriginalExtension());
                        $opt->file = $pathName . $file->getClientOriginalExtension();
                    }
                    $import->optionals()->save($opt);
                }
            }
            $import->packings()->delete();
            foreach ($request->packing as $packing) {
                $pack = new ImportPacking;
                $pack->description = $packing['description'];
                $pack->rate = $packing['rate'];
                $pack->count = $packing['count'];
                $pack->price = $packing['price'];
                $pack->net_weight = $packing['net_weight'];
                $pack->gross_weight = $packing['gross_weight'];
                $import->packings()->save($pack);
            }
            return redirect('/import/list')->with("success","درخواست با موفقیت ثبت شد");
        } else
            abort(404);
    }
    public function importDriver(Request $request,$id) {
        $import = Import::findOrFail($id);
        if($request->edit) {
            $driver = ImportDriver::findOrFail($request->driver_id);
            $driver->bill_empty_number = $request->empty;
            $driver->bill_full_number = $request->full;
            $driver->bill_net_number = $request->full - $request->empty;
            $driver->save();
            return redirect()->back()->with("success","عملیات انجام شد");
        }
        $user = Auth::user();
        $data = $request->all();
        $rule = [
            'driver.*.full_name' => 'required',
            'driver.*.mobile' => 'required',
            'driver.*.tag.part1' => 'required',
            'driver.*.tag.part2' => 'required',
            'driver.*.tag.part3' => 'required',
            'driver.*.tag.part4' => 'required',
            // 'driver.*.bill.empty.date' => 'required',
            // 'driver.*.bill.empty.number' => 'required',
            // 'driver.*.bill.full.date' => 'required',
            // 'driver.*.bill.full.number' => 'required',
            // 'driver.*.bill.net.date' => 'required',
            // 'driver.*.bill.net.number' => 'required',
        ];
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        DB::beginTransaction();
        try {
            foreach ($request->driver as $driv) {
                $driver = new ImportDriver;
                $driver->full_name = $driv['full_name'];
                $driver->mobile = $driv['mobile'];
                $driver->tag = $driv['tag']['part4'] . ' / ' . $driv['tag']['part1'] . ' ' . $driv['tag']['part2'] . ' ' . $driv['tag']['part3'];
                $driver->bill_empty_date = (isset($driv['bill']['empty']['date']))?$driv['bill']['empty']['date']:null;
                $driver->bill_empty_number = (isset($driv['bill']['empty']['number']))?$driv['bill']['empty']['number']:null;
                $driver->bill_full_date = (isset($driv['bill']['full']['date']))?$driv['bill']['full']['date']:null;
                $driver->bill_full_number = (isset($driv['bill']['full']['number']))?$driv['bill']['full']['number']:null;
                $driver->bill_net_date = (isset($driv['bill']['net']['date']))?$driv['bill']['net']['date']:null;
                $driver->bill_net_number = (isset($driv['bill']['net']['number']))?$driv['bill']['net']['number']:null;
                $driver->user_id = $user->id;
                $import->drivers()->save($driver);
            }
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            return redirect()->back()->with("danger","خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success","عملیات با موفقیت انجام شد.");
    }
    public function sendMessage(Request $request,$id) {
        $user = Auth::user();
//        $factory = FactoryUser::where('user_id', $user->id)->first();
//        $factory = Factory::findOrFail($factory->factory_id);
        $import = Import::findOrFail($id);
        $data = $request->all();
        $rule = [
            'message' => 'required',
        ];
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $message = new ImportMessage;
        $message->message = $request->message;
        $message->user_id = $user->id;
        $import->messages()->save($message);
        return redirect('/import/show/'.$id)->with("success","پیام با موفقیت ثبت شد");
    }
    public function sendOptional(Request $request,$id) {
        $user = Auth::user();
        $factory = FactoryUser::where('user_id', $user->id)->first();
        $factory = Factory::findOrFail($factory->factory_id);
        $import = $factory->imports()->where('id',$id)->firstOrFail();
        $data = $request->all();
        $rule = [
            'optional.*.title' => 'required',
            'optional.*.file' => 'nullable|file',
        ];
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        DB::beginTransaction();
        try {
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
            foreach ($request->optional as $key => $optional) {
                if ($optional['title'] == null)
                    return redirect()->back()->with("danger","عنوان را وارد کنید");
                $opt = new ImportOptional;
                $opt->title = $optional['title'];
                $opt->description = $optional['description'];
                $file = null;
                if (isset($optional["file"]))
                    $file = $optional["file"];
                if ($file != null) {
                    $temp = $pathName . "_$key";
                    $file->move('file/import/optional', $temp . $file->getClientOriginalExtension());
                    $opt->file = $pathName . $file->getClientOriginalExtension();
                }
                $import->optionals()->save($opt);
            }
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            return redirect()->back()->with("danger","خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success","مدرک با موفقیت ثبت شد");
    }
    public function confirm(Request $request,$id) {
        $import = Import::findOrFail($id);
        if ($import->status == 1)
            abort(403);

        if ($request->type == 'decline') {
            $data = $request->all();
            $rule = [
                "decline_description" => "required",
            ];
            $valid = Validator::make($data,$rule);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            $import->status = -1;
            $import->decline_description = $request->decline_description;
            $import->save();
            return redirect('/import/list')->with("success", "واردات مورد نظر رد شد.");
        } elseif ($request->type == 'confirm') {
            if ($import->bijak != null && $import->kotaj != null && $import->manifest != null && $import->integration_file != null && $import->bill_file != null && $import->bills != null && $import->bills_final != null)
                $import->status = 1;
            else
                return redirect()->back()->with("danger", "فرم را بررسی کنید");
            $import->save();
            return redirect('/import/list')->with("success", "واردات مورد نظر تایید شد.");
        } elseif ($request->type == 'save') {
            $import = Import::findOrFail($id);
            if ($import->status == 1)
                abort(403);

            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';

            $file = $request->file('manifest');
            if ($file != null) {
                $file->move('file/import/manifest', $pathName . $file->getClientOriginalExtension());
                $import->manifest = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('bijak');
            if ($file != null) {
                $file->move('file/import/bijak', $pathName . $file->getClientOriginalExtension());
                $import->bijak = "/" .$pathName . $file->getClientOriginalExtension();
            }

            $file = $request->file('integration_file');
            if ($file != null) {
                $file->move('file/import/integration', $pathName . $file->getClientOriginalExtension());
                $import->integration_file = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('declaration_file');
            if ($file != null) {
//                try {
                $file->move('file/import/declaration', $pathName . $file->getClientOriginalExtension());
                $import->declaration_file = "/" . $pathName . $file->getClientOriginalExtension();
//                }catch (\Exception $e)
//                {
//                    return $e->getMessage();
//                }
            }
            $file = $request->file('bill_file');
            if ($file != null) {
                $file->move('file/import/bill', $pathName . $file->getClientOriginalExtension());
                $import->bill_file = "/" . $pathName . $file->getClientOriginalExtension();
            }

            if ($request->kotaj)
                $import->kotaj = $request->kotaj;

            $file = $request->file('bills');
            if ($file != null) {
                $file->move('file/import/bills', $pathName . $file->getClientOriginalExtension());
                $import->bills = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file = $request->file('bills_final');
            if ($file != null) {
                $file->move('file/import/bills_final', $pathName . $file->getClientOriginalExtension());
                $import->bills_final = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $import->save();
            return redirect()->back()->with("success","اطلاعات با موفقیت ذخیره شد.");
        } else
            abort(404);
    }

}
