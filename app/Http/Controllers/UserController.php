<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Country;
use App\Models\Border;
use App\Models\BorderUser;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    //  driver
    function driversExport()
    {
        $drivers = Driver::distinct('phone_number')->select('phone_number')->get();
        foreach ($drivers as $driver) {
            $driver_info = Driver::where('phone_number', $driver)->first();
            $driver['info'] = $driver_info;
        }
        return $drivers;

        return Excel::download(new PackingExport, $factory->name . "_$id" . '.xlsx');
    }
    public function searchForDriver(Request $request)
    {
        $driver = Driver::where("meli_code", $request->meli_code)->firstOrFail();
        return $driver;
        return redirect()->back($driver);
    }
    public function searchForBorder(Request $request)
    {
        $drivers = Border::where("country_id", $request->id)->get();
        return $drivers;
        return redirect()->back($driver);
    }
    public function searchFortarkhis(Request $request)
    {
        $tarkiskar = User::whereHasRole('clearance')->where('mobile', $request->mobile)->first();
        if (isset($tarkiskar)) {
            return [
                'status' => 'success',
                'name' => $tarkiskar->name,
                'family' => $tarkiskar->family,
            ];
        } else {
            return [
                'status' => 'fail',
                'message' => 'ترخیص کار پیدا نشد درصورت لزوم آن را اضافه کنید',
            ];
        }
    }
    public function searchFortarkhisSave(Request $request)
    {
        $tarkiskar = User::whereHasRole('clearance')->where('mobile', $request->mobile)->first();
        if (isset($tarkiskar)) {
            $boder_user = BorderUser::where([['user_id', $tarkiskar->id], ['border_id', $request->border]])->first();
            if (isset($boder_user)) {
                return [
                    'status' => 'success',
                    'name' => $tarkiskar->name,
                    'family' => $tarkiskar->family,
                ];
            } else {
                $border = Border::find($request->border);
                $tarkiskar->border()->attach($border);
                return [
                    'status' => 'success',
                    'name' => $tarkiskar->name,
                    'family' => $tarkiskar->family,
                ];
            }
        } else {
            try {
                $role = Role::where('name', 'clearance')->first();
                $border = Border::find($request->border);
                $user = new User;
                $user->name = $request->name;
                $user->family = $request->family;
                $user->mobile = $request->mobile;
                $user->active = 1;
                $role = Role::find($role->id);
                $result = $user->save();
                $user->addRole($role);
                $user->border()->attach($border);
                return [
                    'status' => 'success',
                    'name' => $user->name,
                    'family' => $user->family,
                ];
            } catch (\Exception $e) {
                return response()->json(['status' => 'failed', 'message' => $e->getMessage()]);
            }

            // if ($result) {
            //     return [
            //         'status' => 'success',
            //         'name' => $user->name,
            //         'family' => $user->family,
            //     ];
            // } else {
            //     return [
            //         'status' => 'fail',
            //         'message' => 'عملیات با خطا مواجه شد',
            //     ];
            // }
        }
    }
    function addTarkhiskar(Request $request)
    {
        $data = $request->all();
        $rule = [
            'name' => 'required',
            'family' => 'required',
            'email' => 'nullable|email',
            'mobile' => 'required',
            'meli_code' => 'nullable|numeric',
            'value' => 'required',
        ];
        $valid = \Illuminate\Support\Facades\Validator::make($data, $rule);
        if ($valid->fails())
            foreach ($valid->errors()->all() as $error) {
                return redirect()->back(['status' => 'failed', 'message' => $error]);
                break;
            }
        $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
        $unique = User::whereIn('id', $tarkhiskars)->where('mobile', $request->mobile)->first();
        if ($unique)
            return redirect()->back(['status' => 'failed', 'message' => 'موبایل وارد شده تکراری است']);
        $role = Role::where('name', 'clearance')->first();
        try {
            $user = new User;
            $user->name = $request->name;
            $user->family = $request->family;
            $user->mobile = $request->mobile;
            $user->meli_code = $request->meli_code;
            //        $user->marz = $request->marz;
            $user->active = 1;
            $role = Role::find($role->id);
            $user->save();
            $user->attachRole($role);
            foreach ($request->value as $temp) {
                $user->border()->attach($temp['id']);
            }
            $title = "ترخیص کار جدید";
            $body = "ترخیص کاری جدید از طرف شرکت درخواست دهنده ثبت شد. بررسی کنید.";
            $clickAction = "/user/list";
            $admins = User::whereRoleIs(['admin', 'hamyar_admin'])->pluck('id');
            $tokens = FCM::whereIn('user_id', $admins)->pluck('token');
            $this->push_notification($tokens, $title, $body, $clickAction, "data");
            return redirect()->back(['status' => 'ok', 'message' => 'ترخیض کار افزوده شد', 'tarkhiskar' => $user]);
        } catch (\Exception $e) {
            return redirect()->back(['status' => 'failed', 'message' => $e->getMessage()]);
        }
    }
    function updateTarkhiskar(Request $request)
    {
        $data = $request->all();
        $rule = [
            'mobile' => 'required',
            'value' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            foreach ($valid->errors()->all() as $error) {
                return redirect()->back(['status' => 'failed', 'message' => $error]);
                break;
            }

        $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
        $unique = User::whereIn('id', $tarkhiskars)->where('mobile', $request->mobile)->first();
        //        if ($unique) {
        //            $user = User::where("mobile", $request->mobile)->first();
        //
        //        }
        $user = $unique;

        $borders = $user->border->all();
        foreach ($request->value as $temp) {
            $user->border()->attach($temp['id']);
        }
        return redirect()->back(['status' => 'ok', 'message' => 'ترخیض کار ویرایش شد', 'tarkhiskar' => $user]);
    }
    function tarkhiskars($id)
    {
        // Log::info("tarkhiskars");
        // $tarkhiskars = User::hasRole('clearance')->pluck('id');
        // Log::info($id);
        $border = Border::where('id', $id)->first();
        // Log::info($border);
        $users = $border->user()->get();
        // Log::info($users);
        //        return response()->json(['status' => 'success', 'message' => 'ترخیص کار وجود دارد', 'tarkhiskar' => $users]);

        return $users;
        if ($users) {
            //            $user = $tarkhiskars->border()->where();
            Log::info("1");
            foreach ($users as $user)
                $borders = $user->border()->get();
            Log::info('2');

            return redirect()->back(['status' => 'success', 'message' => 'ترخیص کار وجود دارد', 'tarkhiskar' => $users]);
        }
        return redirect()->back(['status' => 'failed', 'message' => 'ترخیض کارپیدا نشد']);
    }
    public function userList()
    {
        $user = Auth::user();
        // if($user->hasRole('admin')){
        //     return 'ss';
        // }
        // return $user;
        if ($user->hasRole('manager')) {
            $factoryuser = FactoryUser::where('user_id', Auth::user()->id)->first();
            $factoryuser_factory_id = $factoryuser->factory_id;
            $users = User::where('id', '!=', Auth::user()->id)->whereHas('FactoryUser', function ($factory_user) use ($factoryuser_factory_id) {
                $factory_user->where('factory_id', $factoryuser_factory_id);
            })->paginate(20);
        } elseif ($user->hasRole('admin') || $user->hasRole('hamyar_admin')) {
            $users = User::whereHas('Role', function ($role) {
                $role->where('id', 6);
            })->with('border')->paginate(20);
        }
        return view('user.list', compact('users'));
    }
    function editUser(Request $request, $id)
    {
        Log::info('main');

        if ($request->isMethod('get')) {
            Log::info('get');

            $myRole = Auth::user()->roles()->first();
            if ($myRole->name == "manager") {
                $user = User::findOrFail($id);
                $role = $user->roles()->first();
                $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
                $own = FactoryUser::where('factory_id', $factory->factory_id)->pluck('user_id')->toArray();
                $search = array_search($user->id, $own);
                if ($search <= 0)
                    abort(404);
                return view('user.edit', compact('user', 'role'));
            } else {
                $user = User::findOrFail($id);
                $role = $user->roles()->first();
                $countries = Country::all();
                $borders = Border::all();
                $myborders = $user->border()->get();
                Log::info($myborders);

                return view('user.edit', compact('user', 'role', 'countries', 'borders', 'myborders'));
            }
        } elseif ($request->isMethod('post')) {
            Log::info('post');

            $myRole = Auth::user()->roles()->first();
            Log::info($myRole);

            if ($myRole->name == "manager") {
                $valid = Validator::make($request->all(), [
                    'user_name' => 'required',
                    'user_family' => 'required',
                    'user_email' => 'nullable|email',
                    'user_mobile' => ['required', 'iran_mobile', Rule::unique('users', 'mobile')->ignore($id, 'id')],
                    'user_meli_code' => ['required', Rule::unique('users', 'meli_code')->ignore($id, 'id')],
                    'user_birth_date' => 'required',
                ]);
                if ($valid->fails()) {
                    return redirect()
                        ->back()
                        ->withErrors($valid)
                        ->withInput();
                }
                $name = $request->input('user_name');
                $family = $request->input('user_family');
                $email = $request->input('user_email');
                $mobile = $request->input('user_mobile');
                $meli_code = $request->input('user_meli_code');
                $birthday_date = $request->input('user_birth_date');
                $user = User::findOrFail($id);
                $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
                $own = FactoryUser::where('factory_id', $factory->factory_id)->pluck('user_id')->toArray();
                $search = array_search($user->id, $own);
                if ($search < 0)
                    abort(404);
                $role = $user->roles()->first();
                $user->name = $name;
                $user->family = $family;
                $user->email = $email;
                $user->meli_code = $meli_code;
                $user->mobile = $mobile;
                $user->birthday_date = $birthday_date;
                if ($user->save()) {
                    return redirect()->route('dashboard.index')->with('success', $role->display_name . ' با موفقیت ویرایش شد.');
                }
            } else {

                $data = $request->all();
                Log::info('request:::::::::');
                Log::info($data);

                $rule = [
                    'name' => 'required',
                    'family' => 'required',
                    'email' => 'nullable|email',
                    'mobile' => ['required', 'iran_mobile', Rule::unique('users', 'mobile')->ignore($id, 'id')],
                    'meli_code' => ['nullable', Rule::unique('users', 'meli_code')->ignore($id, 'id')],
                    'value' => 'nullable',
                ];

                $valid = Validator::make($data, $rule);
                if ($valid->fails())
                    foreach ($valid->errors()->all() as $error) {
                        return redirect()->back(['status' => 'failed', 'message' => $error]);

                        break;
                    }


                $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
                $unique = User::whereIn('id', $tarkhiskars)->where('id', $id)->first();
                //                if ($unique) {
                ////                    $user = User::where("mobile", $request->mobile)->first();
                //                    Log::info('user found');
                //                }
                $user = $unique;
                $borders = $user->border->all();

                Log::info($request->value);
                foreach ($request->value as $temp) {
                    $user->border()->attach($temp['id']);
                }
                $user->name = $request->name;
                $user->family = $request->family;
                $user->email = $request->email;
                $user->meli_code = $request->meli_code;
                $user->mobile = $request->mobile;
                $user->birthday_date = $request->birthday_date;
                Log::info('borders ok');
                if ($user->save()) {
                    Log::info("saved");
                    return redirect()->back(['status' => 'success', 'message' => 'ترخیض کار ویرایش شد', 'tarkhiskar' => $user]);
                }
                Log::info(" not saved");
            }
        }
    }
    public function userStore(Request $request, $id = null)
    {
        if (isset($id)) {
            $valid = Validator::make($request->all(), [
                'user_name' => 'required',
                'user_family' => 'required',
                'user_email' => 'nullable|email',
                'user_mobile' => 'required',
                'user_meli_code' => 'required',
                //            'password' => 'required|min:6|confirmed',
            ]);
        } else {
            $valid = Validator::make($request->all(), [
                'user_name' => 'required',
                'user_family' => 'required',
                'user_email' => 'nullable|email',
                'user_mobile' => 'required|unique:users,mobile',
                'user_meli_code' => 'required|unique:users,meli_code',
                //            'password' => 'required|min:6|confirmed',
            ]);
        }

        if ($valid->fails()) {
            return redirect()
                ->back()
                ->withErrors($valid)
                ->withInput();
        }
        $name = $request->input('user_name');
        $family = $request->input('user_family');
        $email = $request->input('user_email');
        $mobile = $request->input('user_mobile');
        $meli_code = $request->input('user_meli_code');
        $birthday_date = $request->input('user_birth_date');
        //        $password = $request->input('password');
        // $role_id = $request->input('role');
        if (isset($id)) {
            $user = User::find($id);
        } else {
            $user = new User();
        }
        $user->name = $name;
        $user->family = $family;
        $user->email = $email;
        $user->meli_code = $meli_code;
        $user->mobile = $mobile;
        $user->birthday_date = $birthday_date;
        //        $user->password = bcrypt($password);
        if ($user->save()) {
            // $role = Role::findorFail($role_id);
            // $user->attachRole($role);
            $factory = Factory::whereHas('FactoryUser', function ($factory_user) {
                $factory_user->where('user_id', Auth::user()->id);
            })->get();
            if ($factory->count() == 0)
                return redirect()->back()->with('danger', 'خطا!');
            else
                $factory = $factory->first();
            $factory_user = new FactoryUser(['factory_id' => $factory->id, 'user_id' => $user->id]);
            if (
                $user->FactoryUser()->save($factory_user) &&
                $factory->FactoryUser()->save($factory_user)
            )
                return redirect()->route('dashboard.index')->with('success', $role->display_name . ' با موفقیت ثبت شد.');
        }
    }
    public function userCStatus(Request $request)
    {
        $user_id = $request->input('user_id');
        $status = $request->input('status');
        $user = User::where('id', $user_id)->get();
        if ($user->count() > 0) {
            $user = $user->first();
            $user->active = $status;
            $role = $user->roles()->first();
            if ($user->save()) {
                //                if ($user->active) {
                //                    if ($role->name == "admin") {
                //
                //                    }
                //                }
                $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
                if ($user->active) {
                    // must back
                    try {
            $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "کاربر گرامی $user->name $user->family حساب کاربری شما در hamyartarkhis.com فعال شد.", "recipientNumber" => "$user->mobile", "senderNumber" => "100001102")]);
        } catch (\Throwable $th) {
        }
                    
                } else
                    // must back
                    try {
            $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "کاربر گرامی $user->name $user->family حساب کاربری شما در hamyartarkhis.com غیرفعال شد.", "recipientNumber" => "$user->mobile", "senderNumber" => "100001102")]);
        } catch (\Throwable $th) {
        }
                    
                return redirect()->back(['success' => 'کاربر با موفقیت بروزرسانی شد.']);
            } else
                return redirect()->back(['danger' => 'خطا!']);
        } else {
            return redirect()->back(['danger' => 'خطا!']);
        }
    }
    public function userCreate()
    {
        $sroles = Role::whereIn('id', [1, 2, 3, 4])->get();
        return view('dashboard.user.create', compact('sroles'));
    }
}
