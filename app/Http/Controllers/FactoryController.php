<?php

namespace App\Http\Controllers;

use App\Http\Requests\FactoryStoreRequest;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\User;
use App\Models\Role;
use App\Models\FactoryRole;
use App\Models\RoleFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

class FactoryController extends Controller
{
    //
    public function factoryList()
    {
        $factories = Factory::get();
        return view('factory.list', compact('factories'));
    }
    public function factoryCStatus(Request $request)
    {
        $factory_id = $request->input('factory_id');
        $status = $request->input('status');
        $factory = Factory::where('id', $factory_id)->get();
        if ($factory->count() > 0) {
            $factory = $factory->first();
            $factory->active = $status;
            if ($factory->save()) {
                if ($factory->active) {
                    $users = FactoryUser::where('factory_id', $factory->id)->pluck('user_id');
                    $u = User::whereIn('id', $users)->whereRoleIs('manager')->first();
                    if ($u) {
                        // must back
                        // $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید
                        // همکار محترم جناب آقای $u->name $u->family عضویت شما در اتوماسیون اداری شرکت همیار ترخیص فعال گردید از این پس با وارد شدن به سایت : hamyartarkhis.com  و وارد کردن شماره موبایل خود به عنوان نام کاربری و دریافت رمز عبور از طریق پیامک می توانید اظهار و بیجک های صادر شده را دریافت نمایید .
                        // همیارشما ، همیار ترخیص", "recipientNumber" => "$u->mobile", "senderNumber" => "10000000242564")]);
                    }
                }
                return redirect()->back(['success' => 'کارخانه با موفقیت بروزرسانی شد.']);
            } else
                return redirect()->back(['danger' => 'خطا!']);
        } else {
            return redirect()->back(['danger' => 'خطا!']);
        }
    }
    function factory_profile($id)
    {
        $factory = Factory::findOrFail($id);
        $fact = $factory;
        $users = FactoryUser::where('factory_id', $factory->id)->pluck('user_id');
        $manager = User::whereHasRole('manager')->whereIn('id', $users)->first();
        $roleId = $factory->RoleFactory()->first();
        $role = FactoryRole::findOrFail($roleId->factory_role_id);
        $user = User::find(FactoryUser::where('factory_id', $factory->id)->first()->user_id);

        return view('factory.seeProfile', compact('fact', 'factory', 'manager', 'role', 'user'));
    }
    public function new()
    {
        return view('factory.new');
    }
    public function store(FactoryStoreRequest $request)
    {
        // return $request;

        $fname = $request->input('fname');
        $lname = $request->input('lname');
        // $email = $request->input('email');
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
        // $password = $request->input('password');

        $factory_role = FactoryRole::where('name', 'tolidi')->firstOrFail();
        // if ($factory_role->count() == 0)
        // return redirect()->back();
        // $factory_role = $factory_role->first();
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
        // DB::beginTransaction();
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
            $user->addRole($role);
            $factory->save();


            $role_factory = new RoleFactory(['factory_role_id' => $factory_role->id, 'factory_id' => $factory->id]);
            $factory_user = new FactoryUser(['factory_id' => $factory->id, 'user_id' => $user->id]);
            $role_factory->save();
            $factory_user->save();

            // $factory_role->RoleFactory()->save($role_factory);
            // $factory->RoleFactory()->save($role_factory);
            // $user->FactoryUser()->save($factory_user);
            // $factory->FactoryUser()->save($factory_user);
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
        return redirect('/factory/list')->with('success', 'شما با موفقیت ثبت نام شده اید. منتظر تایید بمانید.');
        //                }
        //            }
    }
}
