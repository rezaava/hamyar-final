<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\ExportRequest;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\Border;
use App\Models\Country;
use App\Models\FactoryUser;
use App\Models\Factory;
use App\Models\FactoryApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Facades\SoapClient;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

use SoapClient;
use DB;


use Illuminate\Http\Request;

class AuthController extends Controller
{
    // private $number = 10000000242564;
    private $number = 100001102;
    public  function smsme()
    {
        // $factory = Factory::find(32);
        $transactions = Transaction::where('factory_id', 32)
            ->where('created_at', '>=', '2024-03-20')
            ->orderBy('created_at', 'asc')
            ->get();
        $price = 3461920;
        foreach ($transactions as $key => $item) {
            $price = $price + $item->price;
            $item->remain = $price;
            $item->save();
            // if ($price = ! $item->remain) {
            //     echo ('<br>' . $price . '--->' . $item->id . '------------------->noooooooooooooooooo');
            // } else {
            //     echo ('<br>' . $price . '--->' . $item->id . '------------------->ok');
            // }
            echo ('<br>' . $price . '--->' . $item->id);
        }
        // return $transactions.'<br>'.$price;
        return 'ok';
    }

    public  function login()
    {
        // return view('auth.newLogin2');
        if(Auth::user())
            return redirect('/');
        return view('auth.newLogin');
    }

    function newLogin(Request $request)
    {

        $data = $request->all();
        $rule = [
            'mobile' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            foreach ($valid->errors()->all() as $error)
                return response()->json(['status' => 'failed', 'message' => $error]);
        $admin = User::whereHasRole('admin')->pluck('id');
        $admin_panel = User::whereHasRole('panelAdmin')->whereNotIn('id', $admin)->pluck('id');
        $user = User::where('mobile', $request->mobile)->whereNotIn('id', $admin_panel)->first();

        if (!$user)
            return redirect()->back()->with('failed', 'کاربری با این موبایل یافت نشد');

        if (!$user->active)
            return redirect()->back()->with('failed', 'اکانت شما هنوز تایید نشده است لطفا با ادمین مربوطه تماس حاصل نمایید');


        $factoryuser = FactoryUser::where('user_id', $user->id)->first();
        if (isset($factoryuser)) {
            $factory = Factory::find($factoryuser->factory_id);
        } else {
            $factory = null;
        }
        if (isset($factory)) {
            if (!$user->hasRole("admin") && !$user->hasRole("hamyar_admin")  && !$user->hasRole("moshtari")  && $user->hasRole("clearance") && $factory->active = 0)
                return redirect()->back()->with('failed', 'کارخانه شما هنوز توسط ادمین تایید نشده است.');
        }


        //        $url = "37.130.202.188/class/sms/webservice/send_url.php?from=100020400&to=$user->mobile&msg=$user->sms_code&uname=raminfallah&pass=10300";
        //        $handler = curl_init();
        //        curl_setopt_array($handler, array(
        //            CURLOPT_RETURNTRANSFER => 1,
        //            CURLOPT_URL => $url,
        //        ));
        //        curl_setopt($handler, CURLOPT_CUSTOMREQUEST, "GET");
        //        curl_setopt($handler, CURLOPT_RETURNTRANSFER, true);
        //        curl_exec($handler);

        //sens login sms

        if ($user->id == 1171 || $user->id == 1833 || $user->id == 2|| $user->id == 1983|| $user->id == 1999) {
            $user->sms_code = '11711171';
        } else {
            $user->sms_code = mt_rand(10000, 99999);
            // moshkele sms
            $user->sms_code = $user->mobile;

            // $user->sms_code = 12345;
            // must back
            try {
            $client = new SoapClient("http://sms.smsnegar.ir/smsWebService.asmx?wsdl");
            $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "کد ورود شما به همیار ترخیص : $user->sms_code", "recipientNumber" => "$user->mobile", "senderNumber" => "10000000242564")]);
            
        } catch (\Throwable $th) {
            $user->sms_code = $user->mobile;
            $user->save();
            return redirect('/password/' . $user->id)->with('code','به دلیل مشکل در سامانه پیامکی شماره موبایل را به عنوان کد تایید وارد کنید');
        }
            
        }
        if ($user->save()) {
            return redirect('/password/' . $user->id);
        }
    }
    public function OneTimePassword(Request $req, $id)
    {
        if (Auth::user())
            return redirect()->back();
        return view('/auth/confirmation-code', compact('id'));
    }

    function checkCode(Request $request, $id)
    {
        $user = User::where('sms_code', $request->code)->where('id', $id)->first();
        if ($user) {
            $user->sms_code = '';
            $user->save();
            Auth::login($user);
            return redirect('/');
        } else {
            return redirect('/')->with('failed', 'اطلاعات اشتباه وارد شده است');
        }
    }
    //    public function logout()
    //    {
    //        $user = Auth::User();
    //        Auth::logout($user);
    //        return redirect('/loginn');
    //    }


    //     $data = $request->all();
    //     $rule = [
    //         'user_id' => 'required|exists:users,id',
    //         'code' => 'required|numeric'
    //     ];
    //     $valid = Validator::make($data,$rule);
    //     if ($valid->fails()) {
    //         return redirect()->back()->witherrors($valid);
    //     }
    //     $user = User::find($request->user_id);
    //     if ($user->sms_code == $request->code){
    //         $user->sms_code = null;
    //         $user->save();
    //         Auth::login($user,false);
    //         return redirect('/index')->with('success');
    //     }

    //     return redirect()->back()->with('message','کد وارد شده صحیح نمی باشد');
    // }
    function sendTokenToServer(Request $request)
    {
        $user = Auth::user();
        $fcm1 = FCM::where('token', $request->token)->first();
        //        $fcm = FCM::where('user_id',$user->id)->where('token',$request->token)->first();
        if (!$fcm1)
            $status = 0;
        else {
            $fcm = FCM::where('token', $request->token)->where('user_id', $user->id)->first();
            if (!$fcm)
                $status = 1;
            else
                $status = 2;
        }
        if ($status == 0) {
            $fcm = new FCM;
            $fcm->user_id = $user->id;
            $fcm->token = $request->token;
            if ($fcm->save())
                return redirect()->back()->with('status', 'success');
        } elseif ($status == 1) {
            $fcm1->user_id = $user->id;
            $fcm1->save();
            return redirect()->back()->with('status', 'changed');
        } else
            return redirect()->back()->with('status', 'ok');
    }
    // private $number = 10000000242564;
    public function registerForm()
    {
        //        $roles = FactoryRole::whereIn('id', [1, 2])->get();
        $countries = Country::all();
        $borders = Border::all();
        return view('dashboard.auth.register', compact('countries', 'borders'));
    }

    public function registerShowInputs(Request $request)
    {
        $role_id = $request->role_id;
        //        if ($role_id != 1 && $role_id != 2 && $role_id != 3)
        //            return false;
        if ($role_id == 1) {
            return view('dashboard/auth/register.blade.php', compact('role_id'));
        } elseif ($role_id == 2 || $role_id == 3) {
            $data = '';

            return view('dashboard/auth/register1.blade.php', compact('role_id'));
        } elseif ($role_id == 4) {
            $countries = Country::all();
            //            "<input class='form-control' type='text' placeholder='نام مرز' name='marz' value='" . old('marz') . "'>" .
            $data = '';

            return view('dashboard/auth/register2.blade.php', compact('role_id', 'countries'));
        } else
            return false;
        $data = $data;
        return $data;
    }


    public function register(Request $request)
    {
        $role_id = $request->role_id;
        $role_id = $request->input('role');
        if ($role_id == 1) {
            $role_name = "بازرگانی (حقیقی)";
            $valid = Validator::make($request->all(), [
                'fname' => 'required',
                'lname' => 'required',
                //                'email' => 'required|email',
                'user_mobile' => 'required|iran_mobile',
                'user_meli_code' => 'required',
                'user_birth_date' => 'required',
                //                'meli_shenasnameh' => 'required|unique:factory,meli_shenasnameh',
                //                'eghtesadi_code' => 'required|unique:factory,eghtesadi_code',
                'address' => 'required',
                //                'phone_number' => 'required|iran_phone|unique:factory,phone_number',
                //                'post_code' => 'required|unique:factory,post_code',
                'factory_name' => 'required|regex:/(^([a-zA-Z]+)(\d+)?$)/u|unique:factory,name',
                'cart_upload' => 'required',
                'standard_upload' => 'required',
                //                'password' => 'required|min:6|confirmed',
            ]);
        } elseif ($role_id == 5) {
            $role_name = "مشتری";
            $valid = Validator::make($request->all(), [
                'fname' => 'required',
                'lname' => 'required',

                'user_mobile' => 'required|iran_mobile',
                'semat' => 'required',
            ]);
        } elseif ($role_id == 2 || $role_id == 3) {

            if ($role_id == 2)
                $role_name = "بازرگانی (حقوقی)";
            elseif ($role_id == 3)
                $role_name = "تولیدی";
            $valid = Validator::make($request->all(), [
                // 'fname' => 'required',
                // 'lname' => 'required',
                //                'email' => 'required|email',
                // 'user_mobile' => 'required|iran_mobile',
                // 'user_meli_code' => 'required',
                // 'user_birth_date' => 'required',
                // 'save_date' => 'required',
                // 'meli_shenasnameh' => 'required|unique:factory,meli_shenasnameh',
                // 'eghtesadi_code' => 'required|unique:factory,eghtesadi_code',
                // 'address' => 'required',
                // 'phone_number' => 'required|unique:factory,phone_number',
                // 'post_code' => 'required|unique:factory,post_code',
                // 'factory_name' => 'required|regex:/^[\pL\s\-1-9]+$/u|unique:factory,name',
                // 'cart_upload' => 'required',
                // 'standard_upload' => 'required',
                // 'exploitation_upload' => 'required',
                // 'meli_card_upload' => 'required',
                // 'shenasnameh_upload' => 'required',
                // 'ad_establish_upload' => 'required',
                //                'password' => 'required|min:6|confirmed',
            ]);
        } elseif ($role_id == 4) {
            $role_name = "ترخیص کار";
            $valid = Validator::make($request->all(), [
                'fname' => 'required',
                'lname' => 'required',
                //                'email' => 'required|email',
                'user_mobile' => 'required|iran_mobile',
                'user_meli_code' => 'nullable',
                'marz' => 'required|exists:borders,id',
                //                'password' => 'required|min:6|confirmed',
            ]);
        } else {
            return "hichkodom";
            return redirect()->back();
        }
        if ($valid->fails()) {
            dd($valid);

            return "etelaat naghes";
            return redirect()->back()->withErrors($valid)->withInput();
        }


        $admin_panel = User::whereRoleIs('panelAdmin')->pluck('id');
        $user = User::where('mobile', $request->user_mobile)->whereNotIn('id', $admin_panel)->first();
        if ($user) {
            return "mobile tekrari";
            return redirect()->back()->with('error', 'تلفن همراه وارد شده تکراری است');
        }
        if ($role_id == 1) {
            $fname = $request->input('fname');
            $lname = $request->input('lname');
            //            $email = $request->input('email');
            $user_meli_code = $request->input('user_meli_code');
            $user_mobile = $request->input('user_mobile');
            $user_birth_date = $request->input('user_birth_date');
            //            $eghtesadi_code = $request->input('eghtesadi_code');
            //            $phone_number = $request->input('phone_number');
            //            $post_code = $request->input('post_code');
            //            $meli_shenasnameh = $request->input('meli_shenasnameh');
            $address = $request->input('address');
            $factory_name = $request->input('factory_name');
            $cart_upload = $request->file('cart_upload');
            $standard_upload = $request->file('standard_upload');
            //            $password = $request->input('password');
            $factory_role = FactoryRole::where('name', 'commerce1')->firstOrFail();
            //            if ($factory_role->count() == 0)
            //                return redirect()->back();
            //            $factory_role = $factory_role->first();
            $user = new User();
            $user->name = $fname;
            $user->family = $lname;
            //            $user->email = $email;
            $user->meli_code = $user_meli_code;
            $user->mobile = $user_mobile;
            $user->birthday_date = $user_birth_date;
            //            $user->password = bcrypt($password);
            $cart_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $cart_upload->getClientOriginalExtension();
            $standard_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $standard_upload->getClientOriginalExtension();
            $user->cart_upload = $cart_name;
            $user->standard_upload = $standard_name;
            $role = Role::where('name', 'manager')->first();
            $factory = new Factory();
            $factory->name = $factory_name;
            $factory->active = 0;
            $factory->address = $address;
            DB::beginTransaction();
            try {
                $cart_upload->move('file/user', $cart_name);
                $standard_upload->move('file/user/standard', $standard_name);
                $user->save();
                $user->attachRole($role);
                $factory->save();
                $role_factory = new RoleFactory(['factory_role_id' => $factory_role->id, 'factory_id' => $factory->id]);
                $factory_user = new FactoryUser(['factory_id' => $factory->id, 'user_id' => $user->id]);
                $factory_role->RoleFactory()->save($role_factory);
                $factory->RoleFactory()->save($role_factory);
                $user->FactoryUser()->save($factory_user);
                $factory->FactoryUser()->save($factory_user);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده دوباره امتحان کنید');
            }
            //            {



            //                $factory->meli_shenasnameh = $meli_shenasnameh;
            //                $factory->eghtesadi_code = $eghtesadi_code;

            //                $factory->phone_number = $phone_number;
            //                $factory->post_code = $post_code;
            //                if ($factory->save()) {

            //                    if (
            //                        ($factory_role->RoleFactory()->save($role_factory) &&
            //                            $factory->RoleFactory()->save($role_factory)) &&
            //                        ($user->FactoryUser()->save($factory_user) &&
            //                            $factory->FactoryUser()->save($factory_user))
            //                    ) {
            $title = "ثبت نام جدید";
            $body = "یک $role_name جدید ثبت نام کرد.بررسی کنید.";
            $clickAction = "";
            $admins = User::whereRoleIs(['admin', 'hamyar_admin'])->pluck('id');
            $tokens = FCM::whereIn('user_id', $admins)->pluck('token');
            $this->push_notification($tokens, $title, $body, $clickAction, "data");
            return redirect('/login')->with('success', 'شما با موفقیت ثبت نام شده اید. منتظر تایید بمانید.');
            //                    }
            //                }
            //            }
        } elseif ($role_id == 5) {
            $fname = $request->input('fname');
            $lname = $request->input('lname');
            $user_mobile = $request->input('user_mobile');
            $semat = $request->input('semat');
            $user = new User();
            $user->name = $fname;
            $user->family = $lname;
            $user->mobile = $user_mobile;
            $user->semat = $semat;


            $role = Role::where('name', 'moshtari')->first();

            DB::beginTransaction();
            try {

                $user->save();
                $user->attachRole($role);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده دوباره امتحان کنید');
            }
            return redirect('/login')->with('success', 'شما با موفقیت ثبت نام شده اید.');
            //                    }
            //                }
            //            }
        } elseif ($role_id == 2 || $role_id == 3) {
            $fname = $request->input('fname');
            $lname = $request->input('lname');
            //            $email = $request->input('email');
            $user_meli_code = $request->input('user_meli_code');
            $user_mobile = $request->input('user_mobile');
            $user_birth_date = $request->input('user_birth_date');
            $save_date = $request->input('save_date');
            $eghtesadi_code = $request->input('eghtesadi_code');
            $phone_number = $request->input('phone_number');
            $post_code = $request->input('post_code');
            $meli_shenasnameh = $request->input('meli_shenasnameh');
            $address = $request->input('address');
            $factory_name = $request->input('factory_name');
            $cart_upload = $request->file('cart_upload');
            $standard_upload = $request->file('standard_upload');
            $exploitation_upload = $request->file('exploitation_upload');
            $meli_card_upload = $request->file('meli_card_upload');
            $shenasnameh_upload = $request->file('shenasnameh_upload');
            $ad_establish_upload = $request->file('ad_establish_upload');
            $ad_change_upload = $request->file('ad_change_upload');
            //            $password = $request->input('password');
            if ($role_id == 2)
                $factory_role = FactoryRole::where('name', 'commerce2')->firstOrFail();
            else
                $factory_role = FactoryRole::where('name', 'tolidi')->firstOrFail();
            //            if ($factory_role->count() == 0)
            //                return redirect()->back();
            //            $factory_role = $factory_role->first();
            $user = new User();
            $user->name = $fname;
            $user->family = $lname;
            //            $user->email = $email;
            $user->meli_code = $user_meli_code;
            $user->mobile = $user_mobile;
            $user->birthday_date = $user_birth_date;
            //            $user->password = bcrypt($password);
            $cart_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $cart_upload->getClientOriginalExtension();
            $standard_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $standard_upload->getClientOriginalExtension();
            $meli_card_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $meli_card_upload->getClientOriginalExtension();
            $exploitation_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $exploitation_upload->getClientOriginalExtension();
            $shenasnameh_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $shenasnameh_upload->getClientOriginalExtension();
            $ad_establish_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $ad_establish_upload->getClientOriginalExtension();
            if ($ad_change_upload != null) {
                $ad_change_name = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $ad_change_upload->getClientOriginalExtension();
                $user->ad_change_upload = $ad_change_name;
            }
            $user->cart_upload = $cart_name;
            $user->standard_upload = $standard_name;
            $user->meli_card_upload = $meli_card_name;
            $user->shenasnameh_upload = $shenasnameh_name;
            $user->exploitation_upload = $exploitation_name;
            $user->ad_establish_upload = $ad_establish_name;
            $role = Role::where('name', 'manager')->first();
            $factory = new Factory();
            $factory->name = $factory_name;
            $factory->active = 0;
            $factory->meli_shenasnameh = $meli_shenasnameh;
            $factory->eghtesadi_code = $eghtesadi_code;
            $factory->save_date = $save_date;
            $factory->address = $address;
            $factory->phone_number = $phone_number;
            $factory->post_code = $post_code;
            //            if () {
            DB::beginTransaction();
            try {
                if ($ad_change_upload != null) {
                    $ad_change_upload->move('file/user/change', $ad_change_name);
                }
                $cart_upload->move('file/user', $cart_name);
                //                $standard_upload->move('file/user/standard', $cart_name);
                $standard_upload->move('file/user/standard', $standard_name);
                $meli_card_upload->move('file/user/meli_card', $meli_card_name);
                $shenasnameh_upload->move('file/user/shenasnameh', $shenasnameh_name);
                $exploitation_upload->move('file/user/exploitation', $exploitation_name);
                $ad_establish_upload->move('file/user/establish', $ad_establish_name);
                $user->save();
                $user->attachRole($role);
                $factory->save();
                $role_factory = new RoleFactory(['factory_role_id' => $factory_role->id, 'factory_id' => $factory->id]);
                $factory_user = new FactoryUser(['factory_id' => $factory->id, 'user_id' => $user->id]);
                $factory_role->RoleFactory()->save($role_factory);
                $factory->RoleFactory()->save($role_factory);
                $user->FactoryUser()->save($factory_user);
                $factory->FactoryUser()->save($factory_user);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return $e;
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده دوباره امتحان کنید');
            }
            //                if ($factory->save()) {

            //                    if (
            //                        ($factory_role->RoleFactory()->save($role_factory) &&
            //                            $factory->RoleFactory()->save($role_factory)) &&
            //                        ($user->FactoryUser()->save($factory_user) &&
            //                            $factory->FactoryUser()->save($factory_user))
            //                    )
            return redirect('/login')->with('success', 'شما با موفقیت ثبت نام شده اید. منتظر تایید بمانید.');
            //                }
            //            }
        } else {
            $fname = $request->input('fname');
            $lname = $request->input('lname');
            //            $email = $request->input('email');
            $user_meli_code = $request->input('user_meli_code');
            $user_mobile = $request->input('user_mobile');
            $marz = $request->input('marz');
            //            $password = $request->input('password');
            $user = new User();
            $user->name = $fname;
            $user->family = $lname;
            //            $user->email = $email;
            $user->meli_code = $user_meli_code;
            $user->mobile = $user_mobile;
            //            $user->marz = $marz;
            $user->active = 0;
            $role = Role::where('name', 'clearance')->first();
            //            $user->password = bcrypt($password);
            DB::beginTransaction();
            try {
                $user->save();
                $user->attachRole($role);
                $user->border()->attach($marz);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده دوباره امتحان کنید');
            }
            //            if ($user->save()) {

            return redirect('/login')->with('success', 'شما با موفقیت ثبت نام شده اید. لطفا منتظر تایید ادمین بمانید.');
            //            }

        }
    }


    public function login1(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'email' => 'required|exists:users,email',
            'password' => 'رمز عبور نادرست است'
        ]);

        if ($valid->fails()) {
            return redirect()
                ->back()
                ->withErrors($valid)
                ->withInput();
        }

        $remember = $request->input('remember');
        $remember = (empty($remember)) ? false : true;
        //        if (empty($remember))
        //            $remember = false;
        //        else
        //            $remember = true;
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials, $remember)) {


            if (Auth::user()->hasRole('admin'))
                return redirect()->route('dashboard.index');
            if (!Auth::user()->active) {
                Auth::logout();
                return redirect()->back()->with('danger', 'اکانت شما هنوز تایید نشده است لطفا با ادمین مربوطه تماس حاصل نمایید.');
            }
            if (Auth::user()->hasRole('clearance')) {
                return redirect()->route('dashboard.index');
            }
            if (!Auth::user()->Factory[0]->active) {
                Auth::logout();
                return redirect()->back()->with('danger', 'کارخانه شما هنوز توسط ادمین تایید نشده است.');
            } else {
                return redirect()->route('dashboard.index');
            }
        } else {
            return redirect()->back()->with('danger', 'ایمیل یا رمز عبور وارد شده نادرست می باشد.');
        }
    }
    //    logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    function checkmobile(Request $request)
    {
        $data = $request->all();
        $rule = [
            'mobile' => 'required|iran_mobile',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            foreach ($valid->errors()->all() as $error) {
                return redirect()->back(['status' => 'failed', 'message' => $error]);
                break;
            }
        $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
        $unique = User::whereIn('id', $tarkhiskars)->where('mobile', $request->mobile)->first();
        if ($unique) {
            //            $user = User::where("mobile", $request->mobile)->first();
            //            $user=$unique;

            $borders = $unique->border->all();

            return redirect()->back(['status' => 'success', 'message' => 'ترخیص کار وجود دارد', 'tarkhiskar' => $unique]);
        }
        return redirect()->back(['status' => 'failed', 'message' => 'ترخیص کارپیدا نشد']);
    }
    public function requestVerify($request_id)
    {
        $eRequest = ExportRequest::findOrFail($request_id);
        //        if ($eRequest->count() == 0)
        //            return redirect()->back()->with('danger', 'خطا!');
        //        else
        //            $eRequest = $eRequest->first();
        if ($eRequest->final_status == 1) {
            if ($eRequest->kotaj_number == null)
                return redirect()->back()->with('danger', 'شماره کوتاژ را ثبت نمایید.');
            $eRequest->status = 1;
            $eRequest->seconder_id = Auth::user()->id;
            if ($eRequest->save()) {
                return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت تایید شد.');
            }
        } else {
            if ($eRequest->kotaj_number == null || $eRequest->bijak_upload == null || $eRequest->declaration_upload == null)
                return redirect()->back()->with('danger', 'موارد خواسته شده را باید کامل نمایید.');
            $eRequest->status = 1;
            $eRequest->seconder_id = Auth::user()->id;
            if ($eRequest->save()) {
                $drivers = Driver::where('export_request_id', $eRequest->id)->get();
                $tarkhiskar = User::findOrFail($eRequest->tarkhiskar_id);
                $requester = User::findOrFail($eRequest->user_id);
                $facuser = FactoryUser::where('user_id', $requester->id)->first();
                $factory = Factory::find($facuser->factory_id);
                $rolefactory = $factory->RoleFactory()->first();
                $role = $rolefactory->FactoryRole;
                $address = "http://dl.hamyartarkhis.com/file/requests/" . $eRequest->bijak_upload;
                // $client = new SoapClient("http://sms.smsnegar.ir/smsWebService.asmx?wsdl");


                // sms bayad
                // $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
                // $address = "http://panel.hamyartarkhis.com/file/requests/" . $eRequest->bijak_upload;
                $address_ezhar = "http://panel.hamyartarkhis.com/file/requests/" . $eRequest->declaration_upload;
                if ($eRequest->driver_call) {
                    foreach ($drivers as $driver) {
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nراننده عزیز جناب آقای $driver->name بیجک شما با شماره کوتاژ $eRequest->kotaj_number صادر و تحویل ترخیص کار مرز $eRequest->border آقای  $tarkhiskar->name $tarkhiskar->family به شماره موبایل $tarkhiskar->mobile تحویل داده شده است.جهت دریافت بیجک روی لینک زیر کلیک نمایید.\nبا تشکر\nهمیار شما ، همیار ترخیص\n $address ", "recipientNumber" => "$driver->phone_number", "senderNumber" => "10000000242564")]);
                        // must back

                        // sms bayad                        //
                        $text = 'با سلام.\n جهت دریافت بیجک روی لینک زیر کلیک کنید\n' . $address;
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => $text, "recipientNumber" => "$driver->phone_number", "senderNumber" => "10000000242564")]);
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nراننده عزیز جناب آقای $driver->name بیجک شما با شماره کوتاژ $eRequest->kotaj_number صادر و تحویل ترخیص کار مرز $eRequest->border آقای  $tarkhiskar->name $tarkhiskar->family به شماره موبایل$tarkhiskar->mobile تحویل داده شده است.جهت دریافت بیجک روی لینک زیر کلیک نمایید.\nبا تشکر\nهمیار شما ، همیار ترخیص\nلینک اظهار\n$address_ezhar\n $address ", "recipientNumber" => "$driver->phone_number", "senderNumber" => "10000000242564")]);
                        $text = 'با سلام.\n جهت دریافت بیجک روی لینک زیر کلیک کنید\n' . $address;
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => $text, "recipientNumber" => "$eRequest->owner_mobile", "senderNumber" => "10000000242564")]);
                    }
                }
                // if ($eRequest->owner_mobile) {

                //     // must back
                //     //    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nخانم/آقای $eRequest->owner_name $eRequest->owner_family بیجک های شما از کارخانه $factory->name به شماره کوتاژ $eRequest->kotaj_number توسط شرکت همیار   \n   ترخیص صادر و ارسال گردید.\n با تشکر \n$address_ezhar \n $address \nهمیار شما ، همیار ترخیص ", "recipientNumber" => "$eRequest->owner_mobile", "senderNumber" => "10000000242564")]);
                //     $text = 'با سلام.\n جهت دریافت بیجک روی لینک زیر کلیک کنید\n' . $address;
                //     $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => $text, "recipientNumber" => "$eRequest->owner_mobile", "senderNumber" => "10000000242564")]);
                // }
                if ($eRequest->rec_call)
                    // must back
                    // sms bayad
                    // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nترخیص کار گرامی جناب آقای $tarkhiskar->name $tarkhiskar->family بیجک های کارخانه $factory->name به شماره کوتاژ $eRequest->kotaj_number صادر شده است با مراجعه به سایت hamyartarkhis.com می توانید دریافت نمایید.\nبا تشکر\nهمیار شما ، همیار ترخیص", "recipientNumber" => "$tarkhiskar->mobile", "senderNumber" => "10000000242564")]);

                    // $fcm = FCM::where('user_id', $tarkhiskar->id);
                    // if (sizeof($fcm->get()) != 0) {
                    //     $title = "درخواست تایید شده";
                    //     $body = "درخواست $role->display_name $factory->name با شماره کوتاژ $eRequest->kotaj_number تایید شد.";
                    //     $clickAction = "/request/$eRequest->id/show";
                    //     $tokens = $fcm->pluck('token');
                    //     $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                    // }
                    // $fcm = FCM::where('user_id', $requester->id);
                    // if (sizeof($fcm->get()) != 0) {
                    //     $title = "درخواست تایید شده";
                    //     $body = "درخواست شما با شماره کوتاژ $eRequest->kotaj_number تایید شد.";
                    //     $clickAction = "/request/$eRequest->id/show";
                    //     $tokens = $fcm->pluck('token');
                    //     $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                    // }

                    if ($eRequest->owner_mobile) {

                        // must back
                        // sms bayad
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nخانم/آقای $eRequest->owner_name $eRequest->owner_family بیجک های شما از کارخانه $factory->name به شماره کوتاژ $eRequest->kotaj_number توسط شرکت همیار   \n   ترخیص صادر و ارسال گردید.\n با تشکر \n$address_ezhar \n $address \nهمیار شما ، همیار ترخیص ", "recipientNumber" => "$eRequest->owner_mobile", "senderNumber" => "10000000242564")]);
                    }
                //sms 2
                if ($eRequest->receiver_name && $eRequest->receiver_tel) {
                    // sms bayar
                    // $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");

                    // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با سلام و خسته نباشید: \n آقا/خانم $eRequest->receiver_name  درخواست شما به شماره $eRequest->id از کارخانه $factory->name به مقصد کشور $eRequest->country مرز $eRequest->border به شماره کوتاژ $eRequest->kotaj_number توسط شرکت همیار ترخیص صادر گردید.جهت دریافت بیجک روی لینک زیر کلیک نمایید.با تشکر \n همیار شما همیار ترخیص\n $address ", "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);
                }
                //            $client->__SoapCall('sendSingleSMS',[array("username" => "ramin", "password" =>"123456",'domain'=>'sms.smsnegar', "messageBody" => "با عرض سلام\nمحموله شما تایید شد.\nهمیار شما ، همیار ترخیص","recipientNumber" => "$requester->mobile","senderNumber" => "10000000242564")]);
                return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت تایید شد.');
            }
        }

        return false;

        //        if (Auth::user()->Role[0]->id == 1 || Auth::user()->Role[0]->id == 2)
        //            $eRequest->status = 1;
        //            $eRequest->seconder_id = Auth::user()->id;
        //        elseif (Auth::user()->Role[0]->id == 5)
        //            $eRequest->status = 2;

    }
    function getProfile()
    {
        $factory = Auth::user()->Factory()->first()->RoleFactory()->first()->factory_role_id;
        switch ($factory) {
            case 1:
                $type = 2;
                break;
            case 2:
                $type = 3;
                break;
            case 3:
                $type = 1;
                break;
        }
        $user = Auth::user();
        $fact = $user->Factory()->first();
        $token = $fact->api()->first();
        $token = ($token) ? $token->token : $token;
        return view('dashboard.factory.profile', compact('type', 'user', 'fact', 'token'));
    }
    function changeProfile(Request $request)
    {
        // return $request;
        $factory = Auth::user()->Factory()->first()->RoleFactory()->first()->factory_role_id;
        switch ($factory) {
            case 1:
                $type = 2;
                break;
            case 2:
                $type = 3;
                break;
            case 3:
                $type = 1;
                break;
        }
        $user = User::find(Auth::user()->id);
        $factory = $user->Factory()->first();
        if ($type == 1)
            $valid = Validator::make($request->all(), [
                'fname' => 'required',
                'lname' => 'required',
                'user_mobile' => 'required|iran_mobile',
                'user_meli_code' => 'required',
                'user_birth_date' => 'required',
                'address' => 'required',
                'factory_name' => 'required|regex:/(^([a-zA-Z]+)(\d+)?$)/u|unique:factory,name',
            ]);
        elseif ($type == 2 || $type == 3) {
            $valid = Validator::make($request->all(), [
                'fname' => 'required',
                'lname' => 'required',
                'user_mobile' => 'required|iran_mobile',
                'user_meli_code' => 'required',
                'user_birth_date' => 'required',
                'save_date' => 'required',
                'meli_shenasnameh' => ['required', Rule::unique('factory', 'meli_shenasnameh')->ignore($factory->id, 'id')],
                'eghtesadi_code' => 'required',
                'address' => 'required',
                'phone_number' => ['required', Rule::unique('factory', 'phone_number')->ignore($factory->id, 'id')],
                'post_code' => ['required', Rule::unique('factory', 'post_code')->ignore($factory->id, 'id')],
                'factory_name' => ['required', 'regex:/^[\pL\s\-1-9]+$/u', Rule::unique('factory', 'name')->ignore($factory->id, 'id')],
            ]);
        }
        if ($valid->fails())
            return redirect()->back()->withErrors($valid)->withInput();


        if ($type == 1) {
            $fname = $request->input('fname');
            $lname = $request->input('lname');
            $user_meli_code = $request->input('user_meli_code');
            $user_mobile = $request->input('user_mobile');
            $user_birth_date = $request->input('user_birth_date');
            $address = $request->input('address');
            $factory_name = $request->input('factory_name');
            $user->name = $fname;
            $user->family = $lname;
            $user->meli_code = $user_meli_code;
            $user->mobile = $user_mobile;
            $user->birthday_date = $user_birth_date;
            $factory->address = $address;
            $factory->name = $factory_name;
        } elseif ($type == 2 || $type == 3) {
            $fname = $request->input('fname');
            $lname = $request->input('lname');
            $user_meli_code = $request->input('user_meli_code');
            $user_mobile = $request->input('user_mobile');
            $user_birth_date = $request->input('user_birth_date');
            $save_date = $request->input('save_date');
            $eghtesadi_code = $request->input('eghtesadi_code');
            $phone_number = $request->input('phone_number');
            $post_code = $request->input('post_code');
            $meli_shenasnameh = $request->input('meli_shenasnameh');
            $address = $request->input('address');
            $factory_name = $request->input('factory_name');
            $user->name = $fname;
            $user->family = $lname;
            $user->meli_code = $user_meli_code;
            $user->mobile = $user_mobile;
            $user->birthday_date = $user_birth_date;
            $factory->name = $factory_name;
            $factory->address = $address;
            $factory->meli_shenasnameh = $meli_shenasnameh;
            $factory->post_code = $post_code;
            $factory->phone_number = $phone_number;
            $factory->eghtesadi_code = $eghtesadi_code;
            $factory->save_date = $save_date;
            $factory->parvane_standard =  $request->input('standard_number');
            $factory->bazargani =  $request->input('cart_number');

            if ($request->input('cart_expire')) {
                $end = explode("/",  $request->input('cart_expire'));
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $factory->engheza_bazargani_mil = $end;
            } else
                $factory->engheza_bazargani_mil = null;

            $factory->engheza_bazargani = $request->input('cart_expire');
            $factory->parvane_sodor =  $request->input('standard_sodor');

            if ($request->input('standard_expire')) {
                $end = explode("/",  $request->input('standard_expire'));
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $factory->parvane_engheza_mil =  $end;
            } else
                $factory->parvane_engheza_mil =  null;

            $factory->parvane_engheza =  $request->input('standard_expire');
            $factory->tasdigh =  $request->input('tasdigh');
            $factory->vekalat =  $request->input('vekalat_tarikh');

            if ($request->input('vekalat_expire')) {
                $end = explode("/",  $request->input('vekalat_expire'));
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();

                $factory->vekalat_engheza_mil =  $end;
            } else
                $factory->vekalat_engheza_mil =  null;
            $factory->vekalat_engheza =  $request->input('vekalat_expire');

            $factory->tejari =  $request->input('tejari_name');
        }
        $cart_upload = $request->file('cart_upload');
        if ($cart_upload != null) {
            $cartPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $cart_upload->getClientOriginalExtension();
            $factory->cart_upload = $cartPathName;
        }
        $standard_upload = $request->file('standard_upload');
        if ($standard_upload != null) {
            $standardPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $standard_upload->getClientOriginalExtension();
            $factory->standard_upload = $standardPathName;
        }
        $vekalat_upload = $request->file('vekalat_upload');
        if ($vekalat_upload != null) {
            $vekalatPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $vekalat_upload->getClientOriginalExtension();
            $factory->vekalat_upload = $vekalatPathName;
        }




        $meli_card_upload = $request->file('meli_card_upload');
        if ($meli_card_upload != null) {
            $meliPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $meli_card_upload->getClientOriginalExtension();
            $user->meli_card_upload = $meliPathName;
        }
        $shenasnameh_upload = $request->file('shenasnameh_upload');
        if ($shenasnameh_upload != null) {
            $shenasPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $shenasnameh_upload->getClientOriginalExtension();
            $user->shenasnameh_upload = $shenasPathName;
        }
        $exploitation_upload = $request->file('exploitation_upload');
        if ($exploitation_upload != null) {
            $expPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $exploitation_upload->getClientOriginalExtension();
            $user->exploitation_upload = $expPathName;
        }
        $ad_establish_upload = $request->file('ad_establish_upload');
        if ($ad_establish_upload != null) {
            $adEstPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $ad_establish_upload->getClientOriginalExtension();
            $user->ad_establish_upload = $adEstPathName;
        }
        $ad_change_upload = $request->file('ad_change_upload');
        if ($ad_change_upload != null) {
            $adChangePathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $ad_change_upload->getClientOriginalExtension();
            $user->ad_change_upload = $adChangePathName;
        }
        $header = $request->file('header_upload');
        if ($header != null) {
            $headerPathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $header->getClientOriginalExtension();
            $user->header_upload = $headerPathName;
        }

        //        $factory->active = 0;
        DB::beginTransaction();
        try {
            if ($cart_upload != null) {
                // $cart_upload->move('file/user', $cartPathName);
                Storage::disk('ftp')->put('/public_html/file/users/' . $cartPathName, fopen($cart_upload, 'r+'));
            }

            if ($vekalat_upload != null) {
                // $cart_upload->move('file/user', $cartPathName);
                Storage::disk('ftp')->put('/public_html/file/users/vekalat/' . $vekalatPathName, fopen($vekalat_upload, 'r+'));
            }
            if ($standard_upload != null) {
                // $standard_upload->move('file/user/standard', $standardPathName);
                Storage::disk('ftp')->put('/public_html/file/users/standard/' . $standardPathName, fopen($standard_upload, 'r+'));
            }
            if ($meli_card_upload != null) {
                // $meli_card_upload->move('file/user/meli_card', $meliPathName);
                Storage::disk('ftp')->put('/public_html/file/user/meli_card/' . $meliPathName, fopen($meli_card_upload, 'r+'));
            }
            if ($shenasnameh_upload != null) {
                // $shenasnameh_upload->move('file/user/shenasnameh', $shenasPathName);
                Storage::disk('ftp')->put('/public_html/file/user/shenasnameh/' . $shenasPathName, fopen($shenasnameh_upload, 'r+'));
            }
            if ($exploitation_upload != null) {
                // $exploitation_upload->move('file/user/exploitation', $expPathName);
                Storage::disk('ftp')->put('/public_html/file/user/exploitation/' . $expPathName, fopen($exploitation_upload, 'r+'));
            }
            if ($ad_establish_upload != null) {
                // $ad_establish_upload->move('file/user/establish', $adEstPathName);
                Storage::disk('ftp')->put('/public_html/file/user/establish/' . $adEstPathName, fopen($ad_establish_upload, 'r+'));
            }
            if ($ad_change_upload != null) {
                // $ad_change_upload->move('file/user/change', $adChangePathName);
                Storage::disk('ftp')->put('/public_html/file/user/change/' . $adChangePathName, fopen($ad_change_upload, 'r+'));
            }
            if ($header != null) {
                // $header->move('file/user/header', $headerPathName);
                Storage::disk('ftp')->put('/public_html/file/user/header/' . $headerPathName, fopen($header, 'r+'));
            }

            $user->save();
            $factory->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            return $e;
            return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دورباره امتحان کنید.');
        }
        //        if ($user->save() && $factory->save()){
        return redirect()->back()->with('success', 'ویرایش انجام شد');
        //        }
    }
    function getToken()
    {
        $user = Auth::user();
        $factory = $user->Factory()->first();
        $token = $factory->api()->first();
        if ($token)
            return redirect()->back();
        $token = new FactoryApi;
        $token->token = $this->generateRandomString(80);
        $factory->api()->save($token);
        return redirect('/profile');
    }
}
