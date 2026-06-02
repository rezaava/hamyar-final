<?php

namespace App\Http\Controllers;

use App\Border;
use App\Country;
use App\DashboardMessage;
use App\Device;
use App\Driver;
use App\Letter;
use App\ExportRequest;
use App\Morakhasi;
use App\Source;
use App\Transaction;
use App\Exports\Invoice;
use App\Exports\PackingExport;
use App\Exports\MorakhasiExport;
use App\Exports\StatisticsExport;
use App\Exports\TurnoverExport;
use App\Factory;
use App\FactoryApi;
use App\FactoryRole;
use App\FactoryUser;
use App\FCM;
use App\Packing;
use App\Payment;
use App\Role;
use App\User;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Response;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Morilog\Jalali\Jalalian;
use PhpOffice\PhpSpreadsheet\Calculation\Category;
use SoapClient;
use Validator;
use Illuminate\Support\Facades\Storage;
use function compact;
use function old;
use function rand;
use function redirect;
use function view;


class PanelController extends Controller
{
    function firetest()
    {

        $tokens = FCM::where('user_id', '9')->pluck('token');
        //  return $tokens;

        return $this->push_notification($tokens, "aaa", "bbb", "dsa", "data");

    }

    function sendSms($mobile, $message)
    {
        $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
        print_r($client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "aaa", "recipientNumber" => "09902551512", "senderNumber" => "10000000242564")]));
//        print_r( $client->ShowError(array("cErrorCode" => "-2", "cLanShow" =>"FA")));
    }

    function downloadExcel($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        if (!$eRequest->seen && (Auth::user()->roles()->first()->name == "admin" || Auth::user()->roles()->first()->name == "hamyar_admin")) {
            $eRequest->seen = 1;
            $eRequest->seener_id = Auth::user()->id;
            $eRequest->save();
        }
        session()->put('id', $id);
        $factory = Factory::find($eRequest->factory_id);
//        return view('panel.request.packing');
        return Excel::download(new PackingExport, $factory->name . "_$id" . '.xlsx');
    }

    function Baskol($id, $m)
    {
        $driver = Driver::findOrFail($id);
        if (!$driver->seen && (Auth::user()->roles()->first()->name == "admin" || Auth::user()->roles()->first()->name == "hamyar_admin")) {
            $driver->seen = 1;
            $driver->seener_id = Auth::user()->id;
            $driver->save();
//            return $driver;
        }
        $text = explode("_", $driver->ghabzebaskol_name);



        /*
                $filename = 'test23.txt';
        $tempfile = tempnam(sys_get_temp_dir(), $filename);
        copy('http://dl.hamyartarkhis.com/test.txt', $tempfile);
        return response()->download($tempfile, $filename);

        */

        if (isset($text[1]) && !isset($text[2])) {
            $filename = $text[1];
            $tempfile = tempnam(sys_get_temp_dir(), $filename);
            copy('http://dl.hamyartarkhis.com/file/requests/baskol/' . $driver->ghabzebaskol_name, $tempfile);
            return response()->download($tempfile, $filename);

            // return Response::download('file/requests/baskol/' . $driver->ghabzebaskol_name, $text[1], [], 'inline');


        } else {
            $filename = $driver->ghabzebaskol_name;
            $tempfile = tempnam(sys_get_temp_dir(), $filename);
            copy('http://dl.hamyartarkhis.com/file/requests/baskol/' . $driver->ghabzebaskol_name, $tempfile);
            return response()->download($tempfile, $filename);

            // return Response::download('file/requests/baskol/' . $driver->ghabzebaskol_name, $driver->ghabzebaskol_name, [], 'inline');
        }
    }

    function downloadInvoice($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $factory = Factory::findOrFail($eRequest->factory_id);
        session()->put('id', $id);
        return Excel::download(new Invoice, $factory->name . "_$id" . '.xlsx');
    }

    public function index()
    {
        $current_date_time = Carbon::now()->toDateTimeString(); // Produces something like "2019-03-11 12:25:00"
        $notifications = DashboardMessage::orderBy('id', 'Desc')->where('start', '<', $current_date_time)->where('end', '>', $current_date_time)->get();
        $engheza_vekalat=$engheza_parvane=$engheza_bazargani=1000;

        if (!Auth::user()->hasRole('admin|hamyar_admin|clearance')) {


            $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
            $factory=Factory::find($factory->factory_id);

            if (Carbon::parse($factory->vekalat_engheza_mil)>Carbon::now())
            {
                $engheza_vekalat=Carbon::now()->diffInDays(Carbon::parse($factory->vekalat_engheza_mil));

            }else
                $engheza_vekalat=-1;


            if (Carbon::parse($factory->parvane_engheza_mil)>Carbon::now())
            {
                $engheza_parvane=Carbon::now()->diffInDays(Carbon::parse($factory->parvane_engheza_mil));

            }else
                $engheza_parvane=-1;



            if (Carbon::parse($factory->engheza_bazargani_mil)>Carbon::now())
            {
                $engheza_bazargani=Carbon::now()->diffInDays(Carbon::parse($factory->engheza_bazargani_mil));

            }else
                $engheza_bazargani=-1;
        }


        return view('panel.index', compact('notifications','engheza_vekalat','engheza_parvane','engheza_bazargani'));
    }


    public function factoryList()
    {
        $factories = Factory::get();
        return view('panel.factory.list', compact('factories'));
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
                return response()->json(['success' => 'کارخانه با موفقیت بروزرسانی شد.']);
            } else
                return response()->json(['danger' => 'خطا!']);
        } else {
            return response()->json(['danger' => 'خطا!']);
        }
    }

    public function requestCreate()
    {
        $tarkhisLists = User::whereHas('Role', function ($role) {
            $role->where('name', 'clearance');
        })->where('active', 1)->get();
        $lastrequest = ExportRequest::orderBy('id', 'Desc')->first();
        if (!$lastrequest)
            $lastrequest = 0;
        else
            $lastrequest = $lastrequest->id;
        $requestid = $lastrequest + 1;
//        $borders = User::whereRoleIs('clearance')->pluck('marz');
        $countries = Country::all();
        $borders = Border::all();

        $factory_a = FactoryUser::where('user_id', Auth::user()->id)->first();
        $factory = $factory_a->factory_id;
        return view('new.request.create', compact('tarkhisLists', 'factory', 'requestid', 'borders', 'countries'));
//        return view('panel.request.create', compact('tarkhisLists', 'requestid', 'borders', 'countries'));
    }

    public function requestNotVerifiedList()
    {

        if (Auth::user()->hasRole('admin|hamyar_admin')) {
            $requests = ExportRequest::whereIn('status', [0])->orderBy('created_at', 'DESC')->get();
            foreach ($requests as $req) {
                $req->append(['seener_name'])->toArray();
            }
        } else {
            $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
            $requests = ExportRequest::whereIn('status', [0, 5, -1])->where('factory_id', $factory->factory_id)->orderBy('created_at', 'DESC')->get();
            foreach ($requests as $req) {
                $req->append(['seener_name'])->toArray();
            }
        }
        $myRole = Auth::user()->role()->first();
        return view('new.request.list_notverified', compact('requests', 'myRole'));
//        return view('panel.request.list_notverified', compact('requests', 'myRole'));
    }

    public function requestStore(Request $request)
    {
        $mes = 'درخواست با موفقیت ثبت شد.';
        $type = $request->input('type');
        $status = $request->status;
        $border = Border::where('name', $request->border)->where('country_id', Country::where('name', $request->country)->first()->id)->firstOrFail();
        $pack_count = $request->input('pack_count');
        $rider_count = $request->input('rider_count');
        if ($pack_count == 0)
            return redirect()->back()->with('danger', 'حداقل باید یک پکیج اضافه نمایید.');
        if ($rider_count == 0)
            return redirect()->back()->with('danger', 'حداقل باید یک راننده اضافه نمایید.');
        for ($i = 1; $i <= $pack_count; $i++) {
            if ($type == '1') {
                $rule = [
                    'requestheight' . $i => 'required',
                    'requestwidth' . $i => 'required',
                    'requestqtyofpallets' . $i => 'required|numeric',
                    'requestqtyofcartons' . $i => 'required|numeric',
                    'requestqtyoftile' . $i => 'required|numeric',
                    'requestweightofcarton' . $i => 'required|numeric',
                    'requestsqmeterincarton' . $i => 'required|numeric',
                    'requestcartons' . $i => 'required|numeric',
                    'requestqtysqm' . $i => 'required|numeric',
                    'requestunitprice' . $i => 'required',
                    'requesttotalprice' . $i => 'required',
                    'requestnetweight' . $i => 'required|numeric',
                    'requestgrossweight' . $i => 'required|numeric',
                ];
            } else {
                $rule = [
                    'requestheight' . $i => 'required',
                    'requestwidth' . $i => 'required',
                    'requestlength' . $i => 'required',
                    'requestqtyofpallets' . $i => 'required|numeric',
                    'requestqtyofcartons' . $i => 'required|numeric',
                    'requestweightofcarton' . $i => 'required|numeric',
                    'requestsqmeterincarton' . $i => 'required|numeric',
                    'requestcartons' . $i => 'required|numeric',
                    'requestqtysqm' . $i => 'required|numeric',
                    'requestunitprice' . $i => 'required',
                    'requesttotalprice' . $i => 'required',
                    'requestnetweight' . $i => 'required|numeric',
                    'requestgrossweight' . $i => 'required|numeric',
                ];
            }
            $message = [
                'requestheight' . $i . '.required' => 'اندازه پک ' . $i . ' باید وارد شود.',
                'requestwidth' . $i . '.required' => 'اندازه پک ' . $i . ' باید وارد شود.',
                'requestqtyofpallets' . $i . '.required' => 'تعداد پالت های پک ' . $i . ' باید وارد شود.',
                'requestqtyofpallets' . $i . '.numeric' => 'تعداد پالت های پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtyofcartons' . $i . '.required' => 'تعداد کارتن ها در هر پالت در پک ' . $i . ' باید وارد شود.',
                'requestqtyofcartons' . $i . '.numeric' => 'تعداد کارتن ها در هر پالت در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtyoftile' . $i . '.required' => 'تعداد کاشی در هر کارتن در پک ' . $i . ' باید وارد شود.',
                'requestqtyoftile' . $i . '.numeric' => 'تعداد کاشی در هر کارتن در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestweightofcarton' . $i . '.required' => 'وزن هر کارتن در پک ' . $i . ' باید وارد شود.',
                'requestweightofcarton' . $i . '.numeric' => 'وزن هر کارتن در پک ' . $i . ' باید به صورت عدد شود.',
                'requestsqmeterincarton' . $i . '.required' => ' sq. meter in a carton در پک ' . $i . ' باید وارد شود.',
                'requestsqmeterincarton' . $i . '.numeric' => ' sq. meter in a carton در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestcartons' . $i . '.required' => 'کارتن ها در پک ' . $i . ' باید وارد شود.',
                'requestcartons' . $i . '.numeric' => 'کارتن ها در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtysqm' . $i . '.required' => 'QTY. sqm در پک ' . $i . ' باید وارد شود.',
                'requestqtysqm' . $i . '.numeric' => 'QTY. sqm در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestunitprice' . $i . '.required' => 'قیمت واحد در پک ' . $i . ' باید وارد شود.',
                'requestunitprice' . $i . '.numeric' => 'قیمت واحد در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requesttotalprice' . $i . '.required' => 'قیمت مجموع در پک ' . $i . ' باید وارد شود.',
                'requesttotalprice' . $i . '.numeric' => 'قیمت مجموع در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestnetweight' . $i . '.required' => 'Net/Kg Weight در پک ' . $i . ' باید وارد شود.',
                'requestnetweight' . $i . '.numeric' => 'Net/Kg Weight در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestgrossweight' . $i . '.required' => 'Gross/Kg Weight در پک ' . $i . ' باید وارد شود.',
                'requestgrossweight' . $i . '.numeric' => 'Gross/Kg Weight در پک ' . $i . ' باید به صورت عدد وارد شود.',
            ];
            $valid = Validator::make($request->all(), $rule, $message);
            if ($valid->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($valid)
                    ->withInput();
            }
        }
        $rule = [];
        $message = [];
        for ($i = 1; $i <= $rider_count; $i++) {
            $temp = [
                'carnum1' . $i => 'required|numeric',
                'carnum2' . $i => 'required|persian_alpha',
                'carnum3' . $i => 'required|numeric',
                'carnum4' . $i => 'required|numeric',
                'ridercode' . $i => 'required',
                'ridername' . $i => 'required|persian_alpha',
                'ridermobile' . $i => 'required|iran_mobile',
                'ridertypecar' . $i => 'required',
                'riderqtyofpallet' . $i => 'required|numeric',
                'riderbaskolnullweight' . $i => 'required|numeric',
                'riderbaskolfullweight' . $i => 'required|numeric',
                'baskol_upload' . $i => 'required',
            ];
            array_merge($rule, $temp);
            $temp = [
                'carnum1' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum2' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum2' . $i . '.persian_alpha' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum3' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum4' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum1' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'carnum3' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'carnum4' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'ridercode' . $i . '.required' => 'کد ملی راننده ' . $i . ' باید وارد شود.',
                'ridercode' . $i . '.melli_code' => 'کد ملی راننده ' . $i . ' باید معتبر وارد شود.',
                'ridername' . $i . '.required' => 'نام راننده ' . $i . ' باید وارد شود.',
                'ridername' . $i . '.persian_alpha' => 'نام راننده ' . $i . ' باید فارسی وارد شود.',
                'ridermobile' . $i . '.required' => 'شماره موبایل راننده ' . $i . ' باید وارد شود.',
                'ridermobile' . $i . '.iran_mobile' => 'شماره موبایل راننده ' . $i . ' باید معتبر وارد شود.',
                'ridertypecar' . $i . '.required' => 'نوع تریلی راننده ' . $i . ' باید وارد شود.',
                'riderqtyofpallet' . $i . '.required' => 'تعداد پالت راننده ' . $i . ' باید وارد شود.',
                'riderqtyofpallet' . $i . '.numeric' => 'تعداد پالت راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'riderbaskolnullweight' . $i . '.required' => 'وزن خالی قبض باسکول راننده ' . $i . ' باید وارد شود.',
                'riderbaskolnullweight' . $i . '.numeric' => 'وزن خالی قبض باسکول راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'riderbaskolfullweight' . $i . '.required' => 'وزن پر قبض باسکول راننده ' . $i . ' باید وارد شود.',
                'riderbaskolfullweight' . $i . '.numeric' => 'وزن پر قبض باسکول راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'baskol_upload' . $i . '.required' => 'قبض باسکول راننده ' . $i . 'را ارسال کنید',
            ];
            array_merge($message, $temp);
            $valid = Validator::make($request->all(), $rule, $message);
            if ($valid->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($valid)
                    ->withInput();
            }
        }
        $valid = Validator::make($request->all(), [
            'tarkhis_id' => 'required|exists:users,id',
            'country' => 'required',
            'is_yazd' => 'required',
            'is_plomp' => 'required',
            'border' => 'required',
            'requester_rec_mobile' => 'required',
            'requester_rec_name' => 'required',
        ]);
        if ($valid->fails()) {
            return redirect()
                ->back()
                ->withErrors($valid)
                ->withInput();
        }
        $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
            $factoryuser->whereHas('User', function ($user) {
                $user->where('id', Auth::user()->id);
            });
        })->select('id', 'name', 'wallet')->get()->first();
        if ($status == 0) {
            if ($factory->wallet < ($rider_count * $border->price)) {
                $status = -1;
                $mes = 'متاسفانه بدلیل کمبود موجودی کیف پول درخواست شما ارسال نشد. شما می توانید پس از شارژ کیف پول خود از درخواست های تایید نشده مجددا برای ارسال درخواست خود اقدام کنید.';
//                return redirect()
//                    ->back()
//                    ->withErrors(['error' => 'موجودی کیف پول شما کافی نمی باشد'])
//                    ->withInput();
            } else {

                $factory->wallet = $factory->wallet - ($rider_count * $border->price);
            }
        }
        $eRequest = new ExportRequest();
        $eRequest->status = $status;
        $eRequest->type = $type;
        $eRequest->factory_id = $factory->id;
        $eRequest->is_yazd = $request->is_yazd;
        $eRequest->is_plomp = $request->is_plomp;
        $eRequest->user_id = Auth::user()->id;
        $eRequest->country = $request->country;
        $eRequest->border = $request->border;
        $eRequest->tarkhiskar_id = $request->tarkhis_id;
        $factor_upload = $request->file('factor_upload');
        if ($factor_upload != null) {
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $factor_upload->getClientOriginalExtension();
            $eRequest->factor_upload = $pathName;
        }
        if ($request->requester_receiver_name != null && $request->requester_receiver_mobile != null) {
            $eRequest->owner_name = $request->requester_receiver_name;
            // $eRequest->owner_family = $request->requester_receiver_family;
            $eRequest->owner_mobile = $request->requester_receiver_mobile;
        }
//        if ($request->requester_rec_name != null && $request->requester_rec_mobile != null) {
        $eRequest->receiver_name = $request->requester_rec_name;
        $eRequest->receiver_tel = $request->requester_rec_mobile;
        // return($request);
        // if ($request->tarkhis_bijak)
        if (($request->has('tarkhis_bijak')))

            $eRequest->tarkhis_bijak = 1;
        if ($request->rec_call)
            $eRequest->rec_call = 1;
        else
            $eRequest->rec_call = 0;
        if ($request->driver_call)
            $eRequest->driver_call = 1;
        else
            $eRequest->driver_call = 0;
//        }
//        if (!empty($request->file('baskol_upload'))) {
//            $file = $request->file('baskol_upload');
//            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
//            $file->move('file/requests', $pathName);
//            $eRequest->ghabzebaskol_upload = $pathName;
//        }
        $transaction = new Transaction();
        $transaction->remain=$factory->wallet;
        $transaction->factory_id = $factory->id;
        $transaction->user_id = Auth::user()->id;
        $transaction->price = -($rider_count * $border->price);
        DB::beginTransaction();
        try {
            if ($factor_upload != null){
                // $factor_upload->move('file/requests/factor', $pathName);

                Storage::disk('ftp')->put('public_html/file/requests/factor/'.$pathName, fopen($factor_upload, 'r+'));
                // Storage::disk('ftp')->put('public_html/'.$pathName, fopen($factor_upload, 'r+'));




            }
            $eRequest->created_at = Carbon::now();

            $eRequest->save();
            $factory->save();
            if ($status == 0) {
                $transaction->description = "مبلغ " . ($rider_count * $border->price) . " تومان بابت دوراظهاری صادرات با شماره شناسه " . $eRequest->id . " از کیف پول کسر شد.";
                $transaction->request_id = $eRequest->id;

                if (($rider_count * $border->price) != 0) {
                    $transaction->save();
                }
            }
            for ($i = 1; $i <= $pack_count; $i++) {
                $total = str_replace("٫", ".", $request->input('requesttotalprice' . $i));
                $total = str_replace("٬", ",", $total);
                $total = $this->convert($total);
                if ($type == '1') {
                    $packs = new Packing([
                        'size' => $request->input('requestheight' . $i) . "*" . $request->input('requestwidth' . $i),
                        'pallet_count' => $request->input('requestqtyofpallets' . $i),
                        'carton_in_pallet_count' => $request->input('requestqtyofcartons' . $i),
                        'tile_in_carton_count' => $request->input('requestqtyoftile' . $i),
                        'carton_weight' => $request->input('requestweightofcarton' . $i),
                        'carton_sqmeter' => $request->input('requestsqmeterincarton' . $i),
                        'carton_count' => $request->input('requestcartons' . $i),
                        'sqm_count' => $request->input('requestqtysqm' . $i),
                        'unit_price' => $request->input('requestunitprice' . $i),
                        'total_price' => $total,
                        'net_weight' => $request->input('requestnetweight' . $i),
                        'gross_weight' => $request->input('requestgrossweight' . $i),
                        'description' => $request->input('requestdesc' . $i),
                        'havale' => $request->input('requesthavale' . $i),
                        'grade' => $request->input('requestgrade' . $i),

                    ]);
                } else {
                    $packs = new Packing([
                        'size' => $request->input('requestheight' . $i) . "*" . $request->input('requestwidth' . $i) . "*" . $request->input('requestlength' . $i),
                        'pallet_count' => $request->input('requestqtyofpallets' . $i),
                        'carton_in_pallet_count' => $request->input('requestqtyofcartons' . $i),
                        'tile_in_carton_count' => 1,
                        'carton_weight' => $request->input('requestweightofcarton' . $i),
                        'carton_sqmeter' => $request->input('requestsqmeterincarton' . $i),
                        'carton_count' => $request->input('requestcartons' . $i),
                        'sqm_count' => $request->input('requestqtysqm' . $i),
                        'unit_price' => $request->input('requestunitprice' . $i),
                        'total_price' => $total,
                        'net_weight' => $request->input('requestnetweight' . $i),
                        'gross_weight' => $request->input('requestgrossweight' . $i),
                        'description' => $request->input('requestdesc' . $i),
                        'havale' => $request->input('requesthavale' . $i),
                        'grade' => $request->input('requestgrade' . $i),

                    ]);
                }

// return $packs;
                $eRequest->Packing()->save($packs);
            }
            for ($i = 1; $i <= $rider_count; $i++) {
                $carnumber = $request->input('carnum4' . $i) . ' / ' . $request->input('carnum1' . $i) . ' ' . $request->input('carnum2' . $i) . ' ' . $request->input('carnum3' . $i);
                $file = $request->file('baskol_upload' . $i);
                $pathName = $eRequest->id . '_' . $i . '.' . $file->getClientOriginalExtension();
//                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                // $file->move('file/requests/baskol', $pathName);
                Storage::disk('ftp')->put('public_html/file/requests/baskol/'.$pathName, fopen($file, 'r+'));



                $driver = new Driver([
                    'car_number' => $carnumber,
                    'transit' => $request->input('ridertransit' . $i),
                    'meli_code' => $request->input('ridercode' . $i),
                    'name' => $request->input('ridername' . $i),
                    'ghabzebaskol_name' => $pathName,
                    'phone_number' => $request->input('ridermobile' . $i),
                    'trailer_type' => $request->input('ridertypecar' . $i),
                    'pallet_count' => $request->input('riderqtyofpallet' . $i),
                    'null_weight' => $request->input('riderbaskolnullweight' . $i),
                    'full_weight' => $request->input('riderbaskolfullweight' . $i),
                ]);
                $eRequest->Driver()->save($driver);
            }
            DB::commit();

            //send sms 1
            if ($eRequest->receiver_name && $eRequest->receiver_tel) {
                // must back
                $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
//                $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با سلام و خسته نباشید: \n آقا/خانم  $eRequest->receiver_name درخواست شما به شماره   $eRequest->id  از کارخانه  $factory->name به مقصد کشور $eRequest->country و مرز $eRequest->border   جهت صدور پروانه صادراتی به شرکت همیار ترخیص ارسال گردید.با تشکر \n همیار شما همیار ترخیص", "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);
                $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با سلام و خسته نباشید: \n آقا/خانم  $eRequest->receiver_name درخواست شما به شماره   $eRequest->id  از کارخانه  $factory->name به مقصد کشور $eRequest->country و مرز $eRequest->border   جهت صدور پروانه صادراتی به شرکت همیار ترخیص ارسال گردید.با تشکر \n همیار شما همیار ترخیص", "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);
            }
        } catch (\Exception $e) {
            return $e;
            DB::rollback();
            return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
        }
//        if ($eRequest->save()) {
//            for ($i = 1; $i <= $pack_count; $i++) {
//                $packs = new Packing([
//                    'size' => $request->input('requestheight' . $i)."*".$request->input('requestwidth' . $i),
//                    'pallet_count' => $request->input('requestqtyofpallets' . $i),
//                    'carton_in_pallet_count' => $request->input('requestqtyofcartons' . $i),
//                    'tile_in_carton_count' => $request->input('requestqtyoftile' . $i),
//                    'carton_weight' => $request->input('requestweightofcarton' . $i),
//                    'carton_sqmeter' => $request->input('requestsqmeterincarton' . $i),
//                    'carton_count' => $request->input('requestcartons' . $i),
//                    'sqm_count' => $request->input('requestqtysqm' . $i),
//                    'unit_price' => $request->input('requestunitprice' . $i),
//                    'total_price' => $request->input('requesttotalprice' . $i),
//                    'net_weight' => $request->input('requestnetweight' . $i),
//                    'gross_weight' => $request->input('requestgrossweight' . $i),
//                    'description' => $request->input('requestdesc' . $i),
//                ]);
//                $eRequest->Packing()->save($packs);
//            }
//            for ($i = 1; $i <= $rider_count; $i++) {
//                $carnumber = $request->input('carnum4' . $i).' / '.$request->input('carnum1' . $i) . ' ' . $request->input('carnum2' . $i) . ' ' . $request->input('carnum3' . $i);
//                $file = $request->file('baskol_upload'.$i);
//                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
//                $file->move('file/requests/baskol', $pathName);
////                $eRequest->ghabzebaskol_name = $pathName;
//                $driver = new Driver([
//                    'car_number' => $carnumber,
//                    'transit' => $request->input('ridertransit'.$i),
//                    'meli_code' => $request->input('ridercode' . $i),
//                    'name' => $request->input('ridername' . $i),
//                    'ghabzebaskol_name' => $pathName,
//                    'phone_number' => $request->input('ridermobile' . $i),
//                    'trailer_type' => $request->input('ridertypecar' . $i),
//                    'pallet_count' => $request->input('riderqtyofpallet' . $i),
//                    'null_weight' => $request->input('riderbaskolnullweight' . $i),
//                    'full_weight' => $request->input('riderbaskolfullweight' . $i),
//                ]);
//                $eRequest->Driver()->save($driver);
//            }
//        }
//        $hamyar_users = User::whereRoleIs('admin')->pluck('id');
//        $players = Device::whereIn('user_id',$hamyar_users)->pluck('player_id');
//        $message = "درخواست از طرف شرکت ==== ارسال شد صفحه را بروز کنید";
//        $content = array(
//            "en" => "aaaaaaaaaa"
//        );
//
//        $fields = array(
//            'app_id' => "2ec02b84-251e-46b0-b50b-e9184151ea72",
//            'included_segments' => array('All'),
//            'include_player_ids' => ['4dcc0904-369a-4c85-b729-34796190892c'],
//            'data' => array("foo" => "bar"),
//            'large_icon' =>"ic_launcher_round.png",
//            'contents' => $content
//        );
//
//        $fields = json_encode($fields);
//        print("\nJSON sent:\n");
//        print($fields);

//        $ch = curl_init();
//        curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
//        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
//            'Authorization: Basic YTNhOTIzYWYtODcxYi00ZGVmLWJiNDgtYjdmMjU3NmQ3MDhj'));
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
//        curl_setopt($ch, CURLOPT_HEADER, FALSE);
//        curl_setopt($ch, CURLOPT_POST, TRUE);
//        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
//        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
//
//        $response = curl_exec($ch);
//        curl_close($ch);
        $rolefactory = $factory->RoleFactory()->first();
        $role = $rolefactory->FactoryRole;
        $body = "یک درخواست از طرف $role->display_name $factory->name صادر شد.";
        $title = "درخواست صادرات جدید";
        $clickAction = "/request/$eRequest->id/verify";
        $admins = User::whereRoleIs(['admin', 'hamyar_admin'])->pluck('id');
        $tokens = FCM::whereIn('user_id', $admins)->pluck('token');
        $this->push_notification($tokens, $title, $body, $clickAction, 'data');

        return redirect()->route('request.list_not_verified')->with('success', $mes);
    }

    public function requestResend($request_id)
    {

        $eRequest = ExportRequest::findOrFail($request_id);
        $rider_count = Driver::where('export_request_id', $request_id)->count();
        $factory = Factory::where('id', $eRequest->factory_id)->firstOrFail();

        $country = Country::where('name', $eRequest->country)->firstOrFail();
        $border = Border::where('country_id', $country->id)->where('name', $eRequest->border)->firstOrFail();

        if ($factory->wallet < ($rider_count * $border->price)) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'موجودی کیف پول شما کافی نمی باشد'])
                ->withInput();
        } else {

            $factory->wallet = $factory->wallet - ($rider_count * $border->price);
        }

        $transaction = new Transaction();
        $transaction->remain=$factory->wallet;
        $transaction->factory_id = $factory->id;
        $transaction->user_id = Auth::user()->id;
        $transaction->price = -($rider_count * $border->price);
        $transaction->description = "مبلغ " . ($rider_count * $border->price) . " تومان بابت دوراظهاری صادرات با شماره شناسه " . $eRequest->id . " از کیف پول کسر شد.";
        $transaction->request_id = $eRequest->id;

        $eRequest->status = 0;
        $eRequest->created_at = Carbon::now();

        if (($rider_count * $border->price) != 0) {
            $transaction->save();
        }
        $factory->save();
        $eRequest->save();

        return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ارسال شد.');
    }

    public function requestVerified($request_id)
    {
        $eRequest = ExportRequest::where('id', $request_id)->firstOrFail();
//        if ($eRequest->count() > 0)
//            $eRequest = $eRequest->first();
//        else
//            return redirect()->back()->with('danger', 'خطا!');
//        if (Auth::user()->Role[0]->id == 5 && $eRequest->status == 0)
//            return redirect()->back()->with('danger', 'برای تایید کردن درخواست توسط ادمین ابتدا باید مدیرعامل یا واحد بازرگانی آنرا تایید نمایند.');
        $packs = Packing::where('export_request_id', $request_id)->get();
        $drivers = Driver::where('export_request_id', $request_id)->get();

        foreach ($drivers as $driver) {
            $text = explode("_", $driver->ghabzebaskol_name);
            if (isset($text[1]) && !isset($text[2])) {
                $text = explode(".", $text[1]);
                $driver['file_name'] = $text[0];
            } else
                $driver['file_name'] = $driver->ghabzebaskol_name;

        }
        $myRole = Auth::user()->role()->first();
        return view('panel.request.verify', compact('eRequest', 'packs', 'drivers', 'myRole'));
    }

    public function requestVerifiedList(Request $request, $new = null)
    {
        $chelShode = false;
        $user = Auth::user();
        $role = $user->role()->first();
        $start = explode("/", $request->start);

        if (isset($start[0]) && isset($start[1]) && isset($start[2]))
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
        else {
            $start = Carbon::now()->toDateTimeString();
            $chelShode = true;
        }
        $end = explode("/", $request->end);
        if (isset($end[0]) && isset($end[1]) && isset($end[2]))
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
        else {

            $end = Carbon::now()->toDateTimeString();
            $chelShode = true;
        }

        if ($role->id != 5 && $role->id != 6 && $role->id != 9) {
            $factory = FactoryUser::where('user_id', Auth::user()->id)->first();
            if ($chelShode) {
                $requests = ExportRequest::whereIn('status', [1, 3])->where('factory_id', $factory->factory_id)->orderBy('updated_at', 'DESC')->take(40)->get();
            } else {
                $requests = ExportRequest::whereIn('status', [1, 3])->where('factory_id', $factory->factory_id)->orderBy('updated_at', 'DESC')->where(function ($query) use ($chelShode, $start, $end) {
                    $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                })->get();
            }
        } elseif ($role->id == 5 || $role->id == 9) {
            if ($new) {
                if ($chelShode) {
                    $requests = ExportRequest::where('status', 1)->where('created_at', '>', Carbon::now()->subDays(30))->orderBy("id", "DESC")->take(40)->get();
                } else {

                    $requests = ExportRequest::where('status', 1)->where('created_at', '>', Carbon::now()->subDays(30))->where(function ($query) use ($chelShode, $start, $end) {
                        $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                    })->get();
                }
            } else
                if ($chelShode) {
                    $requests = ExportRequest::where('status', 1)->orderBy('updated_at', 'DESC')->orderBy("id", "DESC")->take(40)->get();
                } else {
                    $requests = ExportRequest::where('status', 1)->orderBy('updated_at', 'DESC')->where(function ($query) use ($chelShode, $start, $end) {
                        $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                    })->get();

                }
        } else {
            if ($chelShode) {
                $requests = ExportRequest::whereIn('status', [0, 1])->where('tarkhiskar_id', $user->id)->orderBy('updated_at', 'DESC')->take(40)->get();
            } else {
                $requests = ExportRequest::whereIn('status', [0, 1])->where('tarkhiskar_id', $user->id)->orderBy('updated_at', 'DESC')->where(function ($query) use ($chelShode, $start, $end) {
                    $query->where("created_at", ">=", $start)->where("created_at", "<=", $end);
                })->get();
            }
            foreach ($requests as $req) {
                $req->append(['cars_count'])->toArray();
            }
        }
//        return view('panel.request.list_verified', compact('requests'));
        return view('new.request.list_verified', compact('requests'));
    }

    public function requestVerifiedStore(Request $request)
    {
        $eRequest = ExportRequest::where('id', $request->input('request_id'))->get();
        if ($eRequest->count() == 0)
            return redirect()->back()->with('danger', 'خطا!');
        else
            $eRequest = $eRequest->first();
        if ($eRequest->status == 1) {
            $data = $request->all();
            $rule = [
                'penalty_price' => 'required_with:penalty_reason',
                'penalty_reason' => 'required_with:penalty_price',
                'date' => 'required_with:date',
                'pay_id' => 'required_with:pay_id',
//                    'esterdad_kotaj_number' => 'required_with:esterdad_date',
//                    'esterdad_date' => 'required_with:esterdad_kotaj_number',
                'temp_kotaj_number' => 'required_with:temp_date',
                'temp_date' => 'required_with:temp_kotaj_number',
            ];
            $valid = Validator::make($data, $rule);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            $coordinate = $request->file('coordinate_upload');
            if ($eRequest->coordinate_upload != null || !empty($coordinate))
                if ($request->shenase_nameh == null)
                    return redirect()->back()->with('error', 'شناسه نامه را وارد کنید');
            if ($request->shenase_nameh != null) {
                if (empty($coordinate))
                    return redirect()->back()->with('error', 'نامه هماهنگی را آپلود کنید');
            }
            if ($request->penalty_price != null) {
                $eRequest->penalty_price = $request->penalty_price;
                $eRequest->penalty_reason = $request->penalty_reason;
            }
            if ($request->penaltydate != null) {
                $eRequest->date = $request->penaltydate;
            }
            if ($request->penaltypayid != null) {
                $eRequest->pay_id = $request->penaltypayid;
            }
            if ($request->esterdad_kotaj_number != null) {
                $eRequest->esterdad_kotaj_number = $request->esterdad_kotaj_number;
                $eRequest->esterdad_date = $request->esterdad_date;
            }
            if ($request->temp_kotaj_number != null) {
                $eRequest->temp_kotaj_number = $request->temp_kotaj_number;
                $eRequest->temp_date = $request->temp_date;
            }
            $certification = $request->file('certification_upload');
            if (!empty($certification)) {
                $certification_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $certification->getClientOriginalExtension();
                $eRequest->certification_upload = $certification_pathName;
            }
            if (!empty($coordinate)) {
                $coordinate_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $coordinate->getClientOriginalExtension();
                $eRequest->coordinate_upload = $coordinate_pathName;
                $eRequest->shenase_nameh = $request->shenase_nameh;
            }
            $tranship = $request->file('tranship_upload');
            if (!empty($tranship)) {
                $tranship_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $tranship->getClientOriginalExtension();
                $eRequest->tranship_upload = $tranship_pathName;
            }
            if (!empty($request->status)) {
                $eRequest->final_status = $request->status;
            }
            DB::beginTransaction();
            try {
                if (!empty($certification))
                    // $certification->move('file/requests/certification', $certification_pathName);
                {
                    Storage::disk('ftp')->put( '/public_html/file/requests/certification/'.$certification_pathName, fopen($certification, 'r+'));

                }
                if (!empty($coordinate))
                    // $coordinate->move('file/requests/coordinate', $coordinate_pathName);
                {
                    Storage::disk('ftp')->put('/public_html/file/requests/coordinate/'.$coordinate_pathName, fopen($coordinate, 'r+'));


                }
                if (!empty($tranship))
                    // $tranship->move('file/requests/tranship', $tranship_pathName);
                {
                    Storage::disk('ftp')->put('/public_html/file/requests/tranship/'.$tranship_pathName, fopen($tranship, 'r+'));

                }
                $eRequest->save();
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
            }
            $tarkhiskar = User::find($eRequest->tarkhiskar_id);
            if ($tarkhiskar) {
                $fcm = FCM::where('user_id', $tarkhiskar->id);
                if (sizeof($fcm->get()) != 0) {
                    $title = "بروز رسانی درخواست";
                    $body = "درخواست با شماره کوتاژ $eRequest->kotaj_number بروز رسانی شد.";
                    $clickAction = "/request/$eRequest->id/show";
                    $tokens = $fcm->pluck('token');
                    $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                }
            }
            $requester = User::find($eRequest->user_id);
            if ($requester) {
                $fcm = FCM::where('user_id', $requester->id);
                if (sizeof($fcm->get()) != 0) {
                    $title = "بروز رسانی درخواست";
                    $body = "درخواست با شماره کوتاژ $eRequest->kotaj_number بروز رسانی شد.";
                    $clickAction = "/request/$eRequest->id/show";
                    $tokens = $fcm->pluck('token');
                    $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                }
            }
            return redirect()->back()->with('success', 'درخواست با موفقیت ذخیره شد.');
        }
        if ($request->submitName == null)
            return redirect()->back()->with('danger', 'خطا');
        $data = $request->all();
        $rule = [
//            'kotaj_number' => 'nullable|unique:export_request,kotaj_number',
            'kotaj_number' => ['nullable', Rule::unique('export_request', 'kotaj_number')->ignore($request->request_id, 'id')],
        ];
        if ($request->submitName == "cancel")
            $rule['dec_description'] = "required";
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $kotaj = $request->input('kotaj_number');
        $bijak = $request->file('bijak_upload');
        if (!empty($request->status)) {
            $eRequest->final_status = $request->status;
        }
        if (!empty($bijak)) {
            $bijak_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $bijak->getClientOriginalExtension();
            // $bijak->move('file/requests', $bijak_pathName);
            Storage::disk('ftp')->put('/public_html/file/requests/'.$bijak_pathName, fopen($bijak, 'r+'));

            $eRequest->bijak_upload = $bijak_pathName;
        }
        $declaration = $request->file('declaration_upload');
        if (!empty($declaration)) {
            $declaration_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $declaration->getClientOriginalExtension();
            $eRequest->declaration_upload = $declaration_pathName;
        }
        $certification = $request->file('certification_upload');
        if (!empty($certification)) {
            $certification_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $certification->getClientOriginalExtension();
            $eRequest->certification_upload = $certification_pathName;
        }
        $coordinate = $request->file('coordinate_upload');
        if (!empty($coordinate)) {
            $coordinate_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $coordinate->getClientOriginalExtension();
            $eRequest->coordinate_upload = $coordinate_pathName;
        }
        $tranship = $request->file('tranship_upload');
        if (!empty($tranship)) {
            $tranship_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $tranship->getClientOriginalExtension();
            $eRequest->tranship_upload = $tranship_pathName;
        }
//        $packinglist = $request->file('packinglist_upload');
//        if (!empty($packinglist)) {
//            $packinglist_pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $packinglist->getClientOriginalExtension();
//            $packinglist->move('file/requests', $packinglist_pathName);
//            $eRequest->packinglist_upload = $packinglist_pathName;
//        }
        if (!empty($kotaj))
            $eRequest->kotaj_number = $kotaj;


        $eRequest->gomrok_khoroji = $request->gomrok_khoroji;
        $eRequest->arz = $request->arz;
        $eRequest->arzesh_ghalam = $request->arzesh_ghalam;
        $eRequest->arzesh_gomroki = $request->arzesh_gomroki;



        DB::beginTransaction();
        try {
            if (!empty($declaration))
                // $declaration->move('file/requests', $declaration_pathName);
            {
                Storage::disk('ftp')->put('/public_html/file/requests/'.$declaration_pathName, fopen($declaration, 'r+'));

            }
            if (!empty($certification))
                // $certification->move('file/requests/certification', $certification_pathName);
            {
                Storage::disk('ftp')->put('/public_html/file/requests/certification/'.$certification_pathName, fopen($certification, 'r+'));

            }
            if (!empty($coordinate))
                // $coordinate->move('file/requests/coordinate', $coordinate_pathName);
            {
                Storage::disk('ftp')->put('/public_html/file/requests/coordinate/'.$coordinate_pathName, fopen($coordinate, 'r+'));

            }
            if (!empty($tranship))
                // $tranship->move('file/requests/tranship', $tranship_pathName);
            {
                Storage::disk('ftp')->put( '/public_html/file/requests/tranship/'.$tranship_pathName, fopen($tranship, 'r+'));

            }
            $eRequest->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('danger', 'خطایی در سرور رخ داده است دوباره امتحان کنید');
        }
//        if (!empty($request->status)){
//            $eRequest->final_status = $request->status;
//        }
        if ($request->submitName == "cancel") {
            $eRequest->dec_description = $request->dec_description;
            $eRequest->status = 3;

            //bargashte pol
            $factory = Factory::find($eRequest->factory_id);
            $rider_count = Driver::where('export_request_id', $eRequest->id)->count();

            $country = Country::where('name', $eRequest->country)->first();
            $border = Border::where('country_id', $country->id)->where('name', $eRequest->border)->first();
            $factory->wallet = $factory->wallet + ($rider_count * $border->price);
            $factory->save();
            $transaction = new Transaction();
            $transaction->remain=$factory->wallet;
            $transaction->factory_id = $factory->id;
            $transaction->user_id = Auth::user()->id;
            $transaction->price = ($rider_count * $border->price);
            $transaction->description = "مبلغ " . ($rider_count * $border->price) . " تومان بابت دوراظهاری صادرات با شماره شناسه " . $eRequest->id . " به کیف پول اضافه شد.";


            if (($rider_count * $border->price) != 0) {
                $transaction->save();
            }


            //end bargasht


            if ($eRequest->save()) {
                $requester = User::find($eRequest->user_id);
                if ($requester) {
                    $fcm = FCM::where('user_id', $requester->id);
                    if (sizeof($fcm->get()) != 0) {
                        $title = "رد درخواست";
                        $body = "درخواست شما رد شد";
                        $clickAction = "/request/$eRequest->id/show";
                        $tokens = $fcm->pluck('token');
                        $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                    }
                }
                return redirect('/request/list/NotVerified')->with('success', 'درخواست با موفقیت رد شد.');
            }
        }
//            if ($eRequest->save())
        return redirect()->back()->with('success', 'درخواست با موفقیت ذخیره شد.');
//            else
//                return redirect()->back()->with('danger', 'خطا!');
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
                $factory = $requester->Factory()->first();
                $rolefactory = $factory->RoleFactory()->first();
                $role = $rolefactory->FactoryRole;

                $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
                $address = "http://panel.hamyartarkhis.com/file/requests/" . $eRequest->bijak_upload;
                $address_ezhar = "http://panel.hamyartarkhis.com/file/requests/" . $eRequest->declaration_upload;
                if ($eRequest->driver_call) {
                    foreach ($drivers as $driver)
                        // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nراننده عزیز جناب آقای $driver->name بیجک شما با شماره کوتاژ $eRequest->kotaj_number صادر و تحویل ترخیص کار مرز $eRequest->border آقای  $tarkhiskar->name $tarkhiskar->family به شماره موبایل $tarkhiskar->mobile تحویل داده شده است.جهت دریافت بیجک روی لینک زیر کلیک نمایید.\nبا تشکر\nهمیار شما ، همیار ترخیص\n $address ", "recipientNumber" => "$driver->phone_number", "senderNumber" => "10000000242564")]);
                        // must back
                        $text='با سلام.\n جهت دریافت بیجک روی لینک زیر کلیک کنید\n'.$address;
                        $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => $text, "recipientNumber" => "$driver->phone_number", "senderNumber" => "10000000242564")]);
//                        $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nراننده عزیز جناب آقای $driver->name بیجک شما با شماره کوتاژ $eRequest->kotaj_number صادر و تحویل ترخیص کار مرز $eRequest->border آقای  $tarkhiskar->name $tarkhiskar->family به شماره موبایل$tarkhiskar->mobile تحویل داده شده است.جهت دریافت بیجک روی لینک زیر کلیک نمایید.\nبا تشکر\nهمیار شما ، همیار ترخیص\nلینک اظهار\n$address_ezhar\n $address ", "recipientNumber" => "$driver->phone_number", "senderNumber" => "10000000242564")]);

                }
                if ($eRequest->rec_call)
                    // must back
                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nترخیص کار گرامی جناب آقای $tarkhiskar->name $tarkhiskar->family بیجک های کارخانه $factory->name به شماره کوتاژ $eRequest->kotaj_number صادر شده است با مراجعه به سایت hamyartarkhis.com می توانید دریافت نمایید.\nبا تشکر\nهمیار شما ، همیار ترخیص", "recipientNumber" => "$tarkhiskar->mobile", "senderNumber" => "10000000242564")]);

                $fcm = FCM::where('user_id', $tarkhiskar->id);
                if (sizeof($fcm->get()) != 0) {
                    $title = "درخواست تایید شده";
                    $body = "درخواست $role->display_name $factory->name با شماره کوتاژ $eRequest->kotaj_number تایید شد.";
                    $clickAction = "/request/$eRequest->id/show";
                    $tokens = $fcm->pluck('token');
                    $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                }
                $fcm = FCM::where('user_id', $requester->id);
                if (sizeof($fcm->get()) != 0) {
                    $title = "درخواست تایید شده";
                    $body = "درخواست شما با شماره کوتاژ $eRequest->kotaj_number تایید شد.";
                    $clickAction = "/request/$eRequest->id/show";
                    $tokens = $fcm->pluck('token');
                    $this->push_notification($tokens, $title, $body, $clickAction, 'data');
                }

                if ($eRequest->owner_mobile) {

                    // must back
//                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با عرض سلام و خسته نباشید\nخانم/آقای $eRequest->owner_name $eRequest->owner_family بیجک های شما از کارخانه $factory->name به شماره کوتاژ $eRequest->kotaj_number توسط شرکت همیار   \n   ترخیص صادر و ارسال گردید.\n با تشکر \n$address_ezhar \n $address \nهمیار شما ، همیار ترخیص ", "recipientNumber" => "$eRequest->owner_mobile", "senderNumber" => "10000000242564")]);
                    $text='با سلام.\n جهت دریافت بیجک روی لینک زیر کلیک کنید\n'.$address;
                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => $text, "recipientNumber" => "$eRequest->owner_mobile", "senderNumber" => "10000000242564")]);


                }
                //sms 2
                if ($eRequest->receiver_name && $eRequest->receiver_tel) {
                    $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
                    //   must back
//                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "با سلام و خسته نباشید: \n آقا/خانم $eRequest->receiver_name  درخواست شما به شماره $eRequest->id از کارخانه $factory->name به مقصد کشور $eRequest->country مرز $eRequest->border به شماره کوتاژ $eRequest->kotaj_number توسط شرکت همیار ترخیص صادر گردید.جهت دریافت بیجک روی لینک زیر کلیک نمایید.با تشکر \n همیار شما همیار ترخیص\n $address ", "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);
                    $text='با سلام.\n جهت دریافت بیجک روی لینک زیر کلیک کنید\n'.$address;

                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => $text, "recipientNumber" => "$eRequest->receiver_tel", "senderNumber" => "10000000242564")]);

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

    public function requestShow($request_id)
    {

        $eRequest = ExportRequest::findOrFail($request_id);
//        if ($request->count() == 0)
//            return redirect()->back()->with('danger', 'خطا!');
//        $request = $request->first();
        $packs = Packing::where('export_request_id', $eRequest->id)->get();
        $drivers = Driver::where('export_request_id', $eRequest->id)->get();
        $role = Auth::user()->roles()->first();
//        return $packs;
        if ($role->name != "admin" && $role->name != "hamyar_admin" && $role->name != "clearance") {
            if ($eRequest->status == 3)
                return view('panel.request.correction', compact('eRequest', 'packs', 'drivers', 'role'));
        }
        return view('panel.request.show_request', compact('eRequest', 'packs', 'drivers', 'role'));
    }

    public function userCreate()
    {
        $sroles = Role::whereIn('id', [1, 2, 3, 4])->get();
        return view('panel.user.create', compact('sroles'));
    }

    public function userSelectInputs(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'role_id' => 'required|exists:roles,id'
        ]);
        if ($valid->fails()) {
            return false;
        }
        $role_id = $request->input('role_id');
        if ($role_id == 1 || $role_id == 2 || $role_id == 3 || $role_id == 4) {
            if ($role_id == 2)
                $header = 'اطلاعات کارمند خود را وارد نمایید. (بازرگانی)';
            elseif ($role_id == 3)
                $header = 'اطلاعات کارمند خود را وارد نمایید. (مالی)';
            elseif ($role_id == 4)
                $header = 'اطلاعات کارمند خود را وارد نمایید. (صادرات)';
            elseif ($role_id == 1)
                $header = 'اطلاعات کارمند خود را وارد نمایید. (مدیریت)';
            $data =
                "<div class='col-12 col-md-3'>" .
                "<div class='form-group'>" .
                "<label for='' class='form-control-label'>نام کارمند<span class='text-danger'>*</span></label>" .
                "<input type='text' name='user_name' class='form-control' value='" . old('user_name') . "'>" .
                "</div>" .
                "</div>" .
                "<div class='col-12 col-md-3'>" .
                "<div class='form-group'>" .
                "<label for='' class='form-control-label'>نام خانوادگی کارمند<span class='text-danger'>*</span></label>" .
                "<input type='text' name='user_family' class='form-control' value='" . old('user_family') . "'>" .
                "</div>" .
                "</div>" .
                "<div class='col-12 col-md-3'>" .
                "<div class='form-group'>" .
                "<label for='' class='form-control-label'>موبایل کارمند<span class='text-danger'>*</span></label>" .
                "<input type='text' name='user_mobile' class='form-control' value='" . old('user_mobile') . "'>" .
                "</div>" .
                "</div>" .
                "<div class='col-12 col-md-3'>" .
                "<div class='form-group'>" .
                "<label for='' class='form-control-label'>ایمیل کارمند</label>" .
                "<input type='text' name='user_email' class='form-control' value='" . old('user_email') . "'>" .
                "</div>" .
                "</div>" .
                "<div class='col-12 col-md-3'>" .
                "<div class='form-group'>" .
                "<label for='' class='form-control-label'>کد ملی کارمند<span class='text-danger'>*</span></label>" .
                "<input type='text' name='user_meli_code' class='form-control' value='" . old('user_meli_code') . "'>" .
                "</div>" .
                "</div>" .
                "<div class='col-12 col-md-3'>" .
                "<div class='form-group'>" .
                "<label for='' class='form-control-label'>تاریخ تولد کارمند<span class='text-danger'>*</span></label>" .
                "<input type='text' name='user_birth_date' class='form-control' value='" . old('user_birth_date') . "'>" .
                "</div>";
        } else
            return false;
        $data = $data .
            "<div class='col-12'>" .
            "<button type='submit' class='btn btn-success'><i class='fas fa-save ml-1'></i>ثبت کارمند</button>" .
            "</div>";
        return response()->json(['sheader' => $header, 'sdata' => $data]);
    }

    public function userStore(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'user_name' => 'required',
            'user_family' => 'required',
            'user_email' => 'nullable|email',
            'user_mobile' => 'required|iran_mobile|unique:users,mobile',
            'user_meli_code' => 'required|unique:users,meli_code',
            'user_birth_date' => 'required',
//            'password' => 'required|min:6|confirmed',
            'role' => 'required|exists:roles,id'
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
//        $password = $request->input('password');
        $role_id = $request->input('role');
        $user = new User();
        $user->name = $name;
        $user->family = $family;
        $user->email = $email;
        $user->meli_code = $meli_code;
        $user->mobile = $mobile;
        $user->birthday_date = $birthday_date;
//        $user->password = bcrypt($password);
        if ($user->save()) {
            $role = Role::findorFail($role_id);
            $user->attachRole($role);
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
                $factory->FactoryUser()->save($factory_user))
                return redirect()->route('panel.index')->with('success', $role->display_name . ' با موفقیت ثبت شد.');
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
                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "کاربر گرامی $user->name $user->family حساب کاربری شما در hamyartarkhis.com فعال شد.", "recipientNumber" => "$user->mobile", "senderNumber" => "10000000242564")]);
                } else
                    // must back
                    $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "کاربر گرامی $user->name $user->family حساب کاربری شما در hamyartarkhis.com غیرفعال شد.", "recipientNumber" => "$user->mobile", "senderNumber" => "10000000242564")]);
                return response()->json(['success' => 'کاربر با موفقیت بروزرسانی شد.']);
            } else
                return response()->json(['danger' => 'خطا!']);
        } else {
            return response()->json(['danger' => 'خطا!']);
        }
    }

    public function userList()
    {
        if (Auth::user()->hasRole('manager')) {
            $factoryuser = FactoryUser::where('user_id', Auth::user()->id)->first();
            $factoryuser_factory_id = $factoryuser->factory_id;
            $users = User::where('id', '!=', Auth::user()->id)->whereHas('FactoryUser', function ($factory_user) use ($factoryuser_factory_id) {
                $factory_user->where('factory_id', $factoryuser_factory_id);
            })->get();
        } elseif (Auth::user()->hasRole('admin') || Auth::user()->hasRole('hamyar_admin')) {
            $users = User::whereHas('Role', function ($role) {
                $role->where('id', 6);
            })->with('border')->get();
        }
        return view('panel.user.list', compact('users'));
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
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            foreach ($valid->errors()->all() as $error) {
                return response()->json(['status' => 'failed', 'message' => $error]);
                break;
            }
        $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
        $unique = User::whereIn('id', $tarkhiskars)->where('mobile', $request->mobile)->first();
        if ($unique)
            return response()->json(['status' => 'failed', 'message' => 'موبایل وارد شده تکراری است']);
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
            return response()->json(['status' => 'ok', 'message' => 'ترخیض کار افزوده شد', 'tarkhiskar' => $user]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'failed', 'message' => $e->getMessage()]);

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
                return response()->json(['status' => 'failed', 'message' => $error]);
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
        return response()->json(['status' => 'ok', 'message' => 'ترخیض کار ویرایش شد', 'tarkhiskar' => $user]);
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
                return response()->json(['status' => 'failed', 'message' => $error]);
                break;
            }
        $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
        $unique = User::whereIn('id', $tarkhiskars)->where('mobile', $request->mobile)->first();
        if ($unique) {
//            $user = User::where("mobile", $request->mobile)->first();
//            $user=$unique;

            $borders = $unique->border->all();

            return response()->json(['status' => 'success', 'message' => 'ترخیص کار وجود دارد', 'tarkhiskar' => $unique]);
        }
        return response()->json(['status' => 'failed', 'message' => 'ترخیص کارپیدا نشد']);
    }


    function tarkhiskars($id)
    {
        Log::info("tarkhiskars");
        $tarkhiskars = User::whereRoleIs('clearance')->pluck('id');
        Log::info($id);
        $border = Border::where('id', $id)->first();
        Log::info($border);
        $users = $border->user()->get();
        Log::info($users);
//        return response()->json(['status' => 'success', 'message' => 'ترخیص کار وجود دارد', 'tarkhiskar' => $users]);

        if ($users) {
//            $user = $tarkhiskars->border()->where();
            Log::info("1");
            foreach ($users as $user)
                $borders = $user->border()->get();
            Log::info('2');

            return response()->json(['status' => 'success', 'message' => 'ترخیص کار وجود دارد', 'tarkhiskar' => $users]);
        }
        return response()->json(['status' => 'failed', 'message' => 'ترخیض کارپیدا نشد']);
    }


    function getStatistics()
    {
        $countries = Country::all();
//        $borders = ExportRequest::groupBy('border')->pluck('border');
        $borders = Border::all();
        $role = Auth::user()->roles()->first()->name;
        if ($role == "admin" || $role == "clearance" || $role == "hamyar_admin") {
            $factories = Factory::select('id', 'name')->where('active', 1)->get();
            return view('panel.statistics', compact('countries', 'borders', 'role', 'factories'));
        }
        return view('panel.statistics', compact('countries', 'borders', 'role'));
    }


    function convert($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }

    function Statistics(Request $request)
    {
        $data = $request->all();
        $rule = [
            'start' => 'required',
            'end' => 'required',
        ];
//        $type = 0;
//        if ($requefst->type != null)
        $type = 1;
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);


        if ($request->subject['0'] == "get") {
            $start = explode("/", $request->start);
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
            $role = Auth::user()->roles()->first()->name;
            if ($role != "admin" && $role != "clearance" && $role != "hamyar_admin") {
                $fid = Auth::user()->Factory()->first();
                if ($request->country && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $request->country);
                    $title = "آمار در کشور $request->country از تاریخ $request->start تا $request->end";
                } elseif ($request->border && $request->country == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('border', $request->border);
                    $title = "آمار از مرز $request->border از تاریخ $request->start تا $request->end";
                } elseif ($request->country && $request->border) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $request->country)->where('border', $request->border);
                    $title = "آمار از کشور $request->country و از مرز $request->border از تاریخ $request->start تا $request->end";
                } else {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $fid->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end);

                    $title = "آمار از تاریخ $request->start تا $request->end";
                }
            } else {
                $user = Auth::user();
                $factories = Factory::select('id', 'name')->where('active', 1)->get();
                if ($request->factory && $request->country == null && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $request->factory)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $factory = Factory::findOrFail($request->factory);
                    $title = "آمار از شرکت $factory->name از تاریخ $request->start تا $request->end";
                } elseif ($request->country && $request->factory == null && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $request->country)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار در کشور $request->country از تاریخ $request->start تا $request->end";
                } elseif ($request->border && $request->factory == null && $request->country == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('border', $request->border)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار از مرز $request->border از تاریخ $request->start تا $request->end";
                } elseif ($request->factory && $request->country && $request->border == null) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $request->factory)->where('country', $request->country)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $factory = Factory::findOrFail($request->factory);
                    $title = "آمار از شرکت $factory->name و از  کشور $request->country از تاریخ $request->start تا $request->end";
                } elseif ($request->factory && $request->country == null && $request->border) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('factory_id', $request->factory)->where('border', $request->border)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $factory = Factory::findOrFail($request->factory);
                    $title = "آمار از شرکت $factory->name و از مرز $request->border از تاریخ $request->start تا $request->$request->end";
                } elseif ($request->country && $request->border) {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->where('country', $request->country)->where('border', $request->border)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار از کشور $request->country و از مرز $request->border از تاریخ $request->start تا $request->end";
                } else {
                    $result = ExportRequest::where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)
                        ->where(function ($query) use ($role, $user) {
                            if ($role == "clearance") {
                                $query->where('tarkhiskar_id', $user->id);
                            }
                        });
                    $title = "آمار از تاریخ $request->start تا $request->end";
                }
            }
            if ($type == 1) {
                if ($request->type)
                    $typee = $request->type;
                else
                    $typee = "7";
                switch ($request->type) {
                    case "1":
                        $rows = $result->where('final_status', 2)->get();
                        break;
                    case "2":
                        $rows = $result->where('final_status', 3)->get();
                        break;
                    case "3":
                        $rows = $result->where('penalty_price', '!=', null)->get();
                        break;
                    case "4":
                        $rows = $result->where('final_status', 1)->get();
                        break;
                    case "5":
                        $rows = $result->where('esterdad_kotaj_number', '!=', null)->get();
                        break;
                    case "6":
                        $rows = $result->where('temp_kotaj_number', '!=', null)->get();
                        break;
                    default :
                        $rows = $result->get();
                }
            }
            $count_cars = 0;
            $price = 0;
            $area = 0;
            $result = $result->pluck('id');
            foreach ($result as $id) {
                $cars = Driver::where('export_request_id', $id)->count();
                $count_cars += $cars;
                $packing = Packing::where('export_request_id', $id)->pluck('total_price');
                $id_price = 0;
                foreach ($packing as $pack) {
                    $pr = str_replace(",", "", $pack);
                    $pr = (float)$pr;
                    $id_price += $pr;
                }
                $areaa = Packing::where('export_request_id', $id)->sum('sqm_count');
                $area += $areaa;
                $price += $id_price;
            }
            $result = [
                'cars_count' => $count_cars,
                'price' => $price,
                'area' => $area,
            ];
            $old = [
                'country' => $request->country,
                'border' => $request->border,
                'start' => $start,
                'end' => $end,
                'type' => $request->type,
                'factory' => $request->factory
            ];
            $countries = Country::all();
//            $borders = ExportRequest::groupBy('border')->pluck('border');
            $borders = Border::all();
            if ($role == "admin" || $role == "clearance" || $role == "hamyar_admin")
                return view('panel.statistics', compact('result', 'countries', 'borders', 'title', 'role', 'factories', 'rows', 'typee', 'old'));
            return view('panel.statistics', compact('result', 'countries', 'borders', 'title', 'role', 'typee', 'rows', 'typee', 'old'));
        } elseif ($request->subject['0'] == "excel") {
            session()->put('packingExport', $request->all());
//            return session()->get('packingExport');
            return Excel::download(new StatisticsExport, "statistics" . '.xlsx');
        } else {
            abort(500);
        }
    }

    function location(Request $request)
    {
        $country = Country::where(function ($query) use ($request) {
            if ($request->name)
                $query->where("name", $request->name);
            else
                $query->where("id", $request->id);
        })->firstOrFail();
        $borders = $country->borders()->get();
        return response()->json($borders);
    }

    function sendMessage($title, $message, $icon, $url)
    {
        ;
        $apiKey = "98a43b45db7eee1104b3dcf4d8c9f941";

        $curlUrl = "https://api.pushalert.co/rest/v1/send";

        //POST variables
        $post_vars = array(
            "icon" => $icon,
            "title" => $title,
            "message" => $message,
            "url" => $url,
        );
        $headers = array();
        $headers[] = "Authorization: api_key=" . $apiKey;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $curlUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_vars));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        $output = json_decode($result, true);
        if ($output["success"]) {
            return $output["id"]; //Sent Notification ID
        }
    }

    function checkPlayerId(Request $request)
    {
        $data = $request->all();
        $rule = [
            'player_id' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            foreach ($valid->errors()->all() as $error)
                return response()->json(['error' => $error]);
        $player = Device::where('user_id', Auth::user()->id)->where('player_id', $request->player_id)->first();
        if (!$player) {
            $player = new Device;
            $player->user_id = Auth::user()->id;
            $player->player_id = $request->player_id;
            $player->save();
            return response()->json(['status' => 'ok']);
        }
        return response()->json(['status' => 'repeated']);
    }

    function cancel_request($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $user = Auth::user();
        $factory = $user->Factory()->first();
        $rolefactory = $factory->RoleFactory()->first();
        $role = $rolefactory->FactoryRole;
        // if ($eRequest->status == 0 && $eRequest->factory_id == $factory->id) {
        if ($eRequest->factory_id == $factory->id) {
            $eRequest->status = 2;
            $eRequest->save();
            $title = "حذف درخواست صادرات";
            $body = "درخواست صادر شده از طرف $role->display_name $factory->name کنسل شد.";
            $clickAction = "";
            $admins = User::whereRoleIs(['admin', 'hamyar_admin'])->pluck('id');
            $tokens = FCM::whereIn('user_id', $admins)->pluck('token');
            $this->push_notification($tokens, $title, $body, $clickAction, "data");
            return redirect('/request/list/NotVerified')->with('success', 'درخواست مورد نظر رد شد');
        }
        return redirect()->back()->with('danger', 'این درخواست مربوط به شرکت شما نمی باشد');
    }

    function accept_admin_decline($id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $user = Auth::user();
        $factory = $user->Factory()->first();
        if ($eRequest->status == 3 && $eRequest->factory_id == $factory->id) {
            $eRequest->status = 4;
            $eRequest->save();
            return redirect('/request/list')->with('success', 'درخواست مورد نظر حذف شد');
        }
        return redirect()->back()->with('danger', 'این درخواست مربوط به شرکت شما نمی باشد');
    }

    function hamyarStatisticsPage(Request $request)
    {
        $admins = User::whereRoleIs('admin')->where('active','1')->get();

        $start_set=$end_set=null;
        if($request->start) {
            $start_set=$request->start;
            $end_set=$request->end;

            $start = explode("/", $request->start);
            $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
            $end = explode("/", $request->end);
            $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
        }

        foreach ($admins as $admin) {

            if($request->start){
                $admin['export_seener'] = ExportRequest::where('created_at','<',$end)->where('created_at','>',$start)->where('seener_id', $admin->id)->count();
                $admin['export_seconder'] = ExportRequest::where('created_at','<',$end)->where('created_at','>',$start)->where('seconder_id', $admin->id)->count();

                $admin['source_seener'] = Source::where('created_at','<',$end)->where('created_at','>',$start)->where('seener_id', $admin->id)->count();
                $admin['source_seconder'] = Source::where('created_at','<',$end)->where('created_at','>',$start)->where('secondary_id', $admin->id)->count();

                $admin['letter_seener'] = Letter::where('created_at','<',$end)->where('created_at','>',$start)->where('seener_id', $admin->id)->count();
                $admin['letter_seconder'] = Letter::where('created_at','<',$end)->where('created_at','>',$start)->where('secondary_id', $admin->id)->count();
            }else {
                $admin['export_seener'] = ExportRequest::where('seener_id', $admin->id)->count();
                $admin['export_seconder'] = ExportRequest::where('seconder_id', $admin->id)->count();

                $admin['source_seener'] = Source::where('seener_id', $admin->id)->count();
                $admin['source_seconder'] = Source::where('secondary_id', $admin->id)->count();

                $admin['letter_seener'] = Letter::where('seener_id', $admin->id)->count();
                $admin['letter_seconder'] = Letter::where('secondary_id', $admin->id)->count();
            }

        }
        return view('panel.hamyarStatistics', compact('admins','start_set','end_set'));
    }

    function hamyarStatisticsResult($id)
    {
        $admin = User::findOrFail($id);
        if ($admin->roles()->first()->name != "admin")
            abort(404);
        $confirms = ExportRequest::where('seconder_id', $admin->id)->get();
        $seens = ExportRequest::where('seener_id', $admin->id)->where('seconder_id', $admin->id)->get();
        return view('panel.hamyarStatisticsResult', compact('confirms', 'admin', 'seens'));
    }

    function getProfile()
    {
        $factory = Auth::user()->Factory()->first()->RoleFactory()->first()->factory_role_id;
        switch ($factory) {
            case 1 :
                $type = 2;
                break;
            case 2 :
                $type = 3;
                break;
            case 3 :
                $type = 1;
                break;
        }
        $user = Auth::user();
        $fact = $user->Factory()->first();
        $token = $fact->api()->first();
        $token = ($token) ? $token->token : $token;
        return view('panel.factory.profile', compact('type', 'user', 'fact', 'token'));
    }

    function changeProfile(Request $request)
    {
        // return $request;
        $factory = Auth::user()->Factory()->first()->RoleFactory()->first()->factory_role_id;
        switch ($factory) {
            case 1 :
                $type = 2;
                break;
            case 2 :
                $type = 3;
                break;
            case 3 :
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

            if($request->input('cart_expire')){
                $end = explode("/",  $request->input('cart_expire'));
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $factory->engheza_bazargani_mil =$end ;
            }
            else
                $factory->engheza_bazargani_mil =null;

            $factory->engheza_bazargani =$request->input('cart_expire') ;
            $factory->parvane_sodor =  $request->input('standard_sodor');

            if($request->input('standard_expire')){
                $end = explode("/",  $request->input('standard_expire'));
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $factory->parvane_engheza_mil =  $end;
            }
            else
                $factory->parvane_engheza_mil =  null;

            $factory->parvane_engheza =  $request->input('standard_expire');
            $factory->tasdigh =  $request->input('tasdigh');
            $factory->vekalat =  $request->input('vekalat_tarikh');

            if($request->input('vekalat_expire')){
                $end = explode("/",  $request->input('vekalat_expire'));
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();

                $factory->vekalat_engheza_mil =  $end;
            }
            else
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
                Storage::disk('ftp')->put( '/public_html/file/users/'.$cartPathName, fopen($cart_upload, 'r+'));


            }

            if ($vekalat_upload != null) {
                // $cart_upload->move('file/user', $cartPathName);
                Storage::disk('ftp')->put( '/public_html/file/users/vekalat/'.$vekalatPathName, fopen($vekalat_upload, 'r+'));


            }
            if ($standard_upload != null) {
                // $standard_upload->move('file/user/standard', $standardPathName);
                Storage::disk('ftp')->put('/public_html/file/users/standard/'.$standardPathName, fopen($standard_upload, 'r+'));


            }
            if ($meli_card_upload != null) {
                // $meli_card_upload->move('file/user/meli_card', $meliPathName);
                Storage::disk('ftp')->put('/public_html/file/user/meli_card/'.$meliPathName, fopen($meli_card_upload, 'r+'));


            }
            if ($shenasnameh_upload != null) {
                // $shenasnameh_upload->move('file/user/shenasnameh', $shenasPathName);
                Storage::disk('ftp')->put('/public_html/file/user/shenasnameh/'.$shenasPathName, fopen($shenasnameh_upload, 'r+'));

            }
            if ($exploitation_upload != null) {
                // $exploitation_upload->move('file/user/exploitation', $expPathName);
                Storage::disk('ftp')->put( '/public_html/file/user/exploitation/'.$expPathName, fopen($exploitation_upload, 'r+'));

            }
            if ($ad_establish_upload != null) {
                // $ad_establish_upload->move('file/user/establish', $adEstPathName);
                Storage::disk('ftp')->put('/public_html/file/user/establish/'.$adEstPathName, fopen($ad_establish_upload, 'r+'));

            }
            if ($ad_change_upload != null) {
                // $ad_change_upload->move('file/user/change', $adChangePathName);
                Storage::disk('ftp')->put('/public_html/file/user/change/'.$adChangePathName, fopen($ad_change_upload, 'r+'));


            }
            if ($header != null) {
                // $header->move('file/user/header', $headerPathName);
                Storage::disk('ftp')->put('/public_html/file/user/header/'.$headerPathName, fopen($header, 'r+'));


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

    function factory_profile($id)
    {

        $factory = Factory::findOrFail($id);
        $fact=$factory;
        $users = FactoryUser::where('factory_id', $factory->id)->pluck('user_id');
        $manager = User::whereRoleIs('manager')->whereIn('id', $users)->first();
        $roleId = $factory->RoleFactory()->first();
        $role = FactoryRole::findOrFail($roleId->factory_role_id);
        $user =User::find(FactoryUser::where('factory_id', $factory->id)->first()->user_id);

        return view('panel.factory.seeProfile', compact('fact','factory', 'manager', 'role','user'));
    }

    function resendRequest(Request $request, $id)
    {
        $eRequest = ExportRequest::findOrFail($id);
        $pack_count = $request->input('pack_count');
        $rider_count = $request->input('rider_count');
        $eRequest->seener_id = null;
//        if ($pack_count == 0)
//            return redirect()->back()->with('danger', 'حداقل باید یک پکیج اضافه نمایید.');
//        if ($rider_count == 0)
//            return redirect()->back()->with('danger', 'حداقل باید یک راننده اضافه نمایید.');
        for ($i = 1; $i <= $pack_count; $i++) {
            $rule = [
                'requestid' . $i => 'required',
                'requestheight' . $i => 'required',
                'requestwidth' . $i => 'required',
                'requestqtyofpallets' . $i => 'required|numeric',
                'requestqtyofcartons' . $i => 'required|numeric',
                'requestqtyoftile' . $i => 'required|numeric',
                'requestweightofcarton' . $i => 'required|numeric',
                'requestsqmeterincarton' . $i => 'required|numeric',
                'requestcartons' . $i => 'required|numeric',
                'requestqtysqm' . $i => 'required|numeric',
                'requestunitprice' . $i => 'required',
                'requesttotalprice' . $i => 'required',
                'requestnetweight' . $i => 'required|numeric',
                'requestgrossweight' . $i => 'required|numeric',
            ];
            $message = [
                'requestheight' . $i . '.required' => 'اندازه پک ' . $i . ' باید وارد شود.',
                'requestwidth' . $i . '.required' => 'اندازه پک ' . $i . ' باید وارد شود.',
                'requestqtyofpallets' . $i . '.required' => 'تعداد پالت های پک ' . $i . ' باید وارد شود.',
                'requestqtyofpallets' . $i . '.numeric' => 'تعداد پالت های پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtyofcartons' . $i . '.required' => 'تعداد کارتن ها در هر پالت در پک ' . $i . ' باید وارد شود.',
                'requestqtyofcartons' . $i . '.numeric' => 'تعداد کارتن ها در هر پالت در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtyoftile' . $i . '.required' => 'تعداد کاشی در هر کارتن در پک ' . $i . ' باید وارد شود.',
                'requestqtyoftile' . $i . '.numeric' => 'تعداد کاشی در هر کارتن در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestweightofcarton' . $i . '.required' => 'وزن هر کارتن در پک ' . $i . ' باید وارد شود.',
                'requestweightofcarton' . $i . '.numeric' => 'وزن هر کارتن در پک ' . $i . ' باید به صورت عدد شود.',
                'requestsqmeterincarton' . $i . '.required' => ' sq. meter in a carton در پک ' . $i . ' باید وارد شود.',
                'requestsqmeterincarton' . $i . '.numeric' => ' sq. meter in a carton در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestcartons' . $i . '.required' => 'کارتن ها در پک ' . $i . ' باید وارد شود.',
                'requestcartons' . $i . '.numeric' => 'کارتن ها در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestqtysqm' . $i . '.required' => 'QTY. sqm در پک ' . $i . ' باید وارد شود.',
                'requestqtysqm' . $i . '.numeric' => 'QTY. sqm در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestunitprice' . $i . '.required' => 'قیمت واحد در پک ' . $i . ' باید وارد شود.',
                'requestunitprice' . $i . '.numeric' => 'قیمت واحد در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requesttotalprice' . $i . '.required' => 'قیمت مجموع در پک ' . $i . ' باید وارد شود.',
                'requesttotalprice' . $i . '.numeric' => 'قیمت مجموع در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestnetweight' . $i . '.required' => 'Net/Kg Weight در پک ' . $i . ' باید وارد شود.',
                'requestnetweight' . $i . '.numeric' => 'Net/Kg Weight در پک ' . $i . ' باید به صورت عدد وارد شود.',
                'requestgrossweight' . $i . '.required' => 'Gross/Kg Weight در پک ' . $i . ' باید وارد شود.',
                'requestgrossweight' . $i . '.numeric' => 'Gross/Kg Weight در پک ' . $i . ' باید به صورت عدد وارد شود.',
            ];
            $valid = Validator::make($request->all(), $rule, $message);
            if ($valid->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($valid)
                    ->withInput();
            }
        }
        $rule = [];
        $message = [];
        for ($i = 1; $i <= $rider_count; $i++) {
            $temp = [
                'carid' . $i => 'required',
                'carnum1' . $i => 'required|numeric',
                'carnum2' . $i => 'required|persian_alpha',
                'carnum3' . $i => 'required|numeric',
                'carnum4' . $i => 'required|numeric',
                'ridercode' . $i => 'required',
                'ridername' . $i => 'required|persian_alpha',
                'ridermobile' . $i => 'required|iran_mobile',
                'ridertypecar' . $i => 'required',
                'riderqtyofpallet' . $i => 'required|numeric',
                'riderbaskolnullweight' . $i => 'required|numeric',
                'riderbaskolfullweight' . $i => 'required|numeric',
                'baskol_upload' . $i => 'required',
            ];
            array_merge($rule, $temp);
            $temp = [
                'carnum1' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum2' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum2' . $i . '.persian_alpha' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum3' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum4' . $i . '.required' => 'شماره ماشین راننده ' . $i . ' باید درست وارد شود.',
                'carnum1' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'carnum3' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'carnum4' . $i . '.numeric' => 'شماره ماشین راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'ridercode' . $i . '.required' => 'کد ملی راننده ' . $i . ' باید وارد شود.',
                'ridercode' . $i . '.melli_code' => 'کد ملی راننده ' . $i . ' باید معتبر وارد شود.',
                'ridername' . $i . '.required' => 'نام راننده ' . $i . ' باید وارد شود.',
                'ridername' . $i . '.persian_alpha' => 'نام راننده ' . $i . ' باید فارسی وارد شود.',
                'ridermobile' . $i . '.required' => 'شماره موبایل راننده ' . $i . ' باید وارد شود.',
                'ridermobile' . $i . '.iran_mobile' => 'شماره موبایل راننده ' . $i . ' باید معتبر وارد شود.',
                'ridertypecar' . $i . '.required' => 'نوع تریلی راننده ' . $i . ' باید وارد شود.',
                'riderqtyofpallet' . $i . '.required' => 'تعداد پالت راننده ' . $i . ' باید وارد شود.',
                'riderqtyofpallet' . $i . '.numeric' => 'تعداد پالت راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'riderbaskolnullweight' . $i . '.required' => 'وزن خالی قبض باسکول راننده ' . $i . ' باید وارد شود.',
                'riderbaskolnullweight' . $i . '.numeric' => 'وزن خالی قبض باسکول راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'riderbaskolfullweight' . $i . '.required' => 'وزن پر قبض باسکول راننده ' . $i . ' باید وارد شود.',
                'riderbaskolfullweight' . $i . '.numeric' => 'وزن پر قبض باسکول راننده ' . $i . ' باید به صورت عدد وارد شود.',
                'baskol_upload' . $i . '.required' => 'قبض باسکول راننده ' . $i . 'را ارسال کنید',
            ];
            array_merge($message, $temp);
            $valid = Validator::make($request->all(), $rule, $message);
            if ($valid->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($valid)
                    ->withInput();
            }
        }
//        $valid = Validator::make($request->all(), [
//            'tarkhis_id' => 'required|exists:users,id',
//            'country' => 'required',
//            'border' => 'required',
//            'factor_upload' => 'required',
//        ]);
        if ($valid->fails()) {
            return redirect()
                ->back()
                ->withErrors($valid)
                ->withInput();
        }
        $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
            $factoryuser->whereHas('User', function ($user) {
                $user->where('id', Auth::user()->id);
            });
        })->select('id', 'name')->get()->first();
//        $eRequest = new ExportRequest();
        $eRequest->status = 0;
//        $eRequest->factory_id = $factory->id;
//        $eRequest->user_id = Auth::user()->id;
//        $eRequest->country = $request->country;
//        $eRequest->border = $request->border;
//        $eRequest->tarkhiskar_id = $request->tarkhis_id;
//        $factor_upload = $request->file('factor_upload');
//        if ($factor_upload != null) {
//            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $factor_upload->getClientOriginalExtension();
//            $eRequest->factor_upload = $pathName;
//        }
//        if ($request->requester_receiver_name != null && $request->requester_receiver_family != null && $request->requester_receiver_mobile != null){
//            $eRequest->owner_name = $request->requester_receiver_name;
//            $eRequest->owner_family = $request->requester_receiver_family;
//            $eRequest->owner_mobile = $request->requester_receiver_mobile;
//        }
        DB::beginTransaction();
        try {
//            if ($factor_upload != null)
//                $factor_upload->move('file/requests/factor', $pathName);
            $eRequest->save();
            for ($i = 1; $i <= $pack_count; $i++) {
                $packId = $request->input('requestid' . $i);
                $pack = Packing::find($packId);
                $pack->size = $request->input('requestheight' . $i) . "*" . $request->input('requestwidth' . $i);
                $pack->pallet_count = $request->input('requestqtyofpallets' . $i);
                $pack->carton_in_pallet_count = $request->input('requestqtyofcartons' . $i);
                $pack->tile_in_carton_count = $request->input('requestqtyoftile' . $i);
                $pack->carton_weight = $request->input('requestweightofcarton' . $i);
                $pack->carton_sqmeter = $request->input('requestsqmeterincarton' . $i);
                $pack->carton_count = $request->input('requestcartons' . $i);
                $pack->sqm_count = $request->input('requestqtysqm' . $i);
                $pack->unit_price = $request->input('requestunitprice' . $i);
                $pack->total_price = $request->input('requesttotalprice' . $i);
                $pack->net_weight = $request->input('requestnetweight' . $i);
                $pack->gross_weight = $request->input('requestgrossweight' . $i);
                $pack->description = $request->input('requestdesc' . $i);
                $pack->save();
            }
            for ($i = 1; $i <= $rider_count; $i++) {
                $carId = $request->input('carid' . $i);
                $driver = Driver::find($carId);
                $carnumber = $request->input('carnum4' . $i) . ' / ' . $request->input('carnum1' . $i) . ' ' . $request->input('carnum2' . $i) . ' ' . $request->input('carnum3' . $i);
//                $file = $request->file('baskol_upload'.$i);
//                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
//                $file->move('file/requests/baskol', $pathName);
                $driver->car_number = $carnumber;
                $driver->transit = $request->input('ridertransit' . $i);
                $driver->meli_code = $request->input('ridercode' . $i);
                $driver->name = $request->input('ridername' . $i);
//                $driver->ghabzebaskol_name = $pathName;
                $driver->phone_number = $request->input('ridermobile' . $i);
                $driver->trailer_type = $request->input('ridertypecar' . $i);
                $driver->pallet_count = $request->input('riderqtyofpallet' . $i);
                $driver->null_weight = $request->input('riderbaskolnullweight' . $i);
                $driver->full_weight = $request->input('riderbaskolfullweight' . $i);
                $driver->save();
//                $driver = new Driver([
//                    'car_number' => $carnumber,
//                    'transit' => $request->input('ridertransit'.$i),
//                    'meli_code' => $request->input('ridercode' . $i),
//                    'name' => $request->input('ridername' . $i),
//                    'ghabzebaskol_name' => $pathName,
//                    'phone_number' => $request->input('ridermobile' . $i),
//                    'trailer_type' => $request->input('ridertypecar' . $i),
//                    'pallet_count' => $request->input('riderqtyofpallet' . $i),
//                    'null_weight' => $request->input('riderbaskolnullweight' . $i),
//                    'full_weight' => $request->input('riderbaskolfullweight' . $i),
//                ]);
//                $eRequest->Driver()->save($driver);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'خطایی در سرور رخ داده است دوباره امتحان کنید.');
        }
//        $rolefactory = $factory->RoleFactory()->first();
//        $role = $rolefactory->FactoryRole;
//        $body = "یک درخواست از طرف $role->display_name $factory->name صادر شد.";
//        $title = "درخواست صادرات جدید";
//        $clickAction = "/request/$eRequest->id/verify";
//        $admins = User::whereRoleIs(['admin','hamyar_admin'])->pluck('id');
//        $tokens = FCM::whereIn('user_id',$admins)->pluck('token');
//        $this->push_notification($tokens,$title,$body,$clickAction,'data');
        return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ثبت شد.');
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

    function generateRandomString($length)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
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
                return view('panel.user.edit', compact('user', 'role'));
            } else {
                $user = User::findOrFail($id);
                $role = $user->roles()->first();
                $countries = Country::all();
                $borders = Border::all();
                $myborders = $user->border()->get();
                Log::info($myborders);

                return view('panel.user.tedit', compact('user', 'role', 'countries', 'borders', 'myborders'));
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
                    return redirect()->route('panel.index')->with('success', $role->display_name . ' با موفقیت ویرایش شد.');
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
                        return response()->json(['status' => 'failed', 'message' => $error]);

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
                    return response()->json(['status' => 'success', 'message' => 'ترخیض کار ویرایش شد', 'tarkhiskar' => $user]);
                }
                Log::info(" not saved");


                /////////////////////////


            }
        }
    }

    function invoicePage()
    {
        return view('panel.request.invoice');
    }

    function searchForInvoice($id)
    {
        $user = Auth::user();
        $factory = $user->factory()->first();
        $packing = ExportRequest::where('kotaj_number', $id)->where('factory_id', $factory->id)->first();
        if (!$packing)
            return redirect()->back()->with('danger', 'پکینگی با این شماره کوتاژ برای شما وجود ندارد');
        return view('panel.request.invoice', ['address' => asset("invoice/$packing->id/excel")])->with('success', 'پکینگ یافت شد');
    }

    function push()
    {
        $tokens = FCM::all()->pluck('token')->toArray();
        return "" . $this->push_notification($tokens, "aaaaa", "bbbb", "/", 'data');
    }

    function push_notification($tokens, $title, $body, $clickAction, $type)
    {
        $serverKey = env('FCM_SERVER_KEY');
        $header = [
            'Authorization: key=' . $serverKey,
            'Content-Type: application/json',
        ];
        $msg = [
            'title' => $title,
            'body' => $body,
            'click_action' => $clickAction,
        ];
        $payload = [
            'registration_ids' => $tokens,
            "$type" => $msg,
        ];
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://fcm.googleapis.com/fcm/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => $header,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            return false;
        } else {
            return $response;
        }
    }

//    public function insertoldborder() {
//        $users=User::whereNotNull('marz')->where('marz','<','99')->get();
//        foreach ($users as $user) {
//            $user->border()->attach($user->marz);
//        }
//    }

    public function turnover(Request $request, $id = null)
    {
        if ($request->submit == "turnover" || !$request->submit) {
            $user = Auth::user();
            $role = $user->roles()->first()->name;
            $factories = Factory::all();
            if ($user->hasRole('manager|financial')) {
                $factory = FactoryUser::where('user_id', $user->id)->first();
                $factory = Factory::findOrFail($factory->factory_id);
                if ($request->start && $request->end) {
                    $start = explode("/", $request->start);
                    $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                    $end = explode("/", $request->end);
                    $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                    $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                    foreach ($result as $res) {
                        $res->append("fee");
                    }
                    return view('panel.financial.turnover', compact('factories', 'role', 'result'));
                } else {

                    return view('panel.financial.turnover', compact('factories', 'role'));
                }
            }
            if ($id) {

                $factory = Factory::findOrFail($id);
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('factory_id', $factory->id)->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                foreach ($result as $item)
                    $item->append('cars_count')->toArray();
                return view('panel.financial.turnover', compact('factories', 'role', 'result'));
            } elseif (!$id && (Auth::user()->hasRole('admin|hamyar_admin'))) {
                if ($request->start && $request->end) {
                    $start = explode("/", $request->start);
                    $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                    $end = explode("/", $request->end);
                    $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                    $result = ExportRequest::with('Factory:id,name')->where('status', 1)->where(function ($query) {
                        $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                    })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();

                    foreach ($result as $res) {
                        $res->append("fee");
                    }
                    return view('panel.financial.turnover', compact('factories', 'role', 'result'));
                }
                return view('panel.financial.turnover', compact('factories', 'role'));
            } else {
                abort(500);
            }
        } elseif ($request->submit == "excel") {
//            session()->put('turnoverRequest', $request->all());
//            $exporter = app()->makeWith(TurnoverExport::class, compact('request'));
            if ($id)
                session()->put("turnoverId", $id);
            return Excel::download(new TurnoverExport($request), "turnover" . '.xlsx');
        } else
            abort(500);
    }

//    public function updateFee(Request $request)
//    {
//        $valid = Validator::make($request->all(), [
//            'factory_id' => 'required|exists:factory,id',
//            'fee' => 'required|numeric',
//        ]);
//        if ($valid->fails())
//            return redirect()->back()->withErrors($valid);
//        $factory = Factory::find($request->factory_id);
//        $factory->fee = $request->fee;
//        $factory->save();
//        return redirect()->back()->with('success', 'فی تغییر کرد');
//    }

    public function payment(Request $request)
    {
        if ($request->isMethod("get")) {
            return view('panel.financial.payment');
        } elseif ($request->isMethod("post")) {
            $valid = Validator::make($request->all(), [
                'price' => 'required|numeric|min:1',
                'date' => ['required'],
//                'regex:/^1[34][0-9][0-9]\/((1[0-2])|([1-9]))\/(([12][0-9])|(3[01])|[1-9])$/'
                'image' => 'required|image',
            ]);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            $user = Auth::user();
            $factory = FactoryUser::where('user_id', $user->id)->first();
            $factory = Factory::findOrFail($factory->factory_id);
            $payment = new Payment;
            $payment->price = $request->price;
            $date = explode("/", $request->date);
            $date = (new Jalalian($this->convert($date[0]), $this->convert($date[1]), $this->convert($date[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
            $payment->date = $date;
            $file = $request->file('image');
            $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $payment->image = 'file/financial/payment' . $pathName;
            $payment->factory_id = $factory->id;
            DB::beginTransaction();
            try {
                // $file->move('file/financial/payment', $pathName);
                Storage::disk('ftp')->put('/public_html/file/financial/payment/'.$pathName, fopen($file, 'r+'));


                $payment->save();
                DB::commit();
            } catch (\Exception $exception) {
                DB::rollBack();
                return redirect()->back()->with('error', 'خطایی در سرور رخ داده است');
            }
            return redirect()->back()->with('success', 'پرداخت با موفقیت ارسال شد.');
        } else
            abort(404);
    }

    public function financialReport(Request $request)
    {
        $user = Auth::user();
        $role = $user->roles()->first()->name;
        if ($role == "admin" || $role == "hamyar_admin") {
            $factories = Factory::all();
            if ($request->start && $request->end) {
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $payments = Payment::where(function ($query) use ($request) {
                    if ($request->id) {
                        $factory = Factory::findOrFail($request->id);
                        $query->where('factory_id', $factory->id);
                    }
                })->where('date', '>=', $start)->where('date', '<=', $end)->get();
                $result = ExportRequest::where(function ($query) use ($request) {
                    if ($request->id) {
                        $factory = Factory::findOrFail($request->id);
                        $query->where('factory_id', $factory->id);
                    }
                })->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                return view('panel.financial.report', compact('payments', 'result', 'role', 'factories'));
            } else {

                return view('panel.financial.report', compact('role', 'factories'));
            }
        } else {
            if ($request->start && $request->end) {
                $user = Auth::user();
                $factory = FactoryUser::where('user_id', $user->id)->first();
                $factory = Factory::findOrFail($factory->factory_id);
                $start = explode("/", $request->start);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->end);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 23, 59, 59))->toCarbon()->toDateTimeString();
                $payments = $factory->payments()->where('date', '>=', $start)->where('date', '<=', $end)->get();
                $result = ExportRequest::where('factory_id', $factory->id)->where('status', 1)->where(function ($query) {
                    $query->where('final_status', '!=', 1)->orWhere('final_status', null);
                })->where('created_at', '>=', $start)->where('created_at', '<=', $end)->get();
                return view('panel.financial.report', compact('payments', 'result', 'role'));
            } else {
                return view('panel.financial.report', compact('role'));
            }
        }
    }

    public function searchForDriver(Request $request)
    {
        $driver = Driver::where("meli_code", $request->meli_code)->firstOrFail();
        return response()->json($driver);
    }

    public function test()
    {
//        return "fdsafas";
        $user = User::where("mobile", '09902551513')->first();

        $borders = $user->border->all();

        return $borders;
//$user=$user->push($borders);
//        return $user.'';

    }

//    function test()
//    {
//        $eRequest = ExportRequest::findOrFail(31);
//        $factory = Factory::findOrFail($eRequest->factory_id);
//        session()->put('id',31);
//        return Excel::download(new Invoice,$factory->name."_31".'.xlsx');
//    }


    public function morakhasi(Request $request)
    {
        //update

        $morakhasis = Morakhasi::where('status',4)->orderBy('id','asc')->get();
        foreach($morakhasis as $item){
            $me=User::find($item->user_id);

            $histories = Morakhasi::where('user_id', $me->id)->where('type', $item->type)->where('status', 4)->where('id','<',$item->id)->get();


            $mande = 0;
            $mande_h = 0;

            foreach ($histories as $history) {
                if ($history->time_type == 1) {
                    $mande += $history->days;

                } elseif ($history->time_type == 2) {
                    $mande_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                }
            }
            if ($item->time_type == 1) {
                $mande += $item->days;

            } elseif ($item->time_type == 2) {
                $mande_h += substr($item->hours, 0, 1) * 60 + substr($item->hours, 2, 2);
            }
            $item->days_remain = $mande;
            $item->minutes_remain = $mande_h;
//
            $item->save();


        }



        //endupdate



        $user = \Illuminate\Support\Facades\Auth::user();
        $janeshinan = User::whereRoleIs('admin')->where('active', 1)->get();
        $typeFilter=$startFilter=$endFilter=$usered=null;


        if ($user->hasRole('hamyar_admin')) {
            if ($request->startDate) {
                $startFilter=$request->startDate;
                $endFilter=$request->endDate;
                $usered=$request->user_filter;
                $typeFilter=$request->type;

                $start = explode("/", $request->startDate);
                $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                $end = explode("/", $request->endDate);
                $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
                if ($request->type == 1) {
                    if ($request->user_filter == 'all') {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->
                        where('start', '<=', $end)->
                        orderBy('id', 'desc')->get();
                    } else {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->
                        where('start', '<=', $end)->
                        orderBy('id', 'desc')
                            ->where('user_id', $request->user_filter)->get();
                    }
                } elseif ($request->type == 2) {
                    if ($request->user_filter == 'all') {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->
                        where('start', '<=', $end)->
                        whereIn('status', [3, 5])->
                        orderBy('id', 'desc')
                            ->get();
                    } else {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->
                        where('start', '<=', $end)->
                        whereIn('status', [3, 5])->
                        orderBy('id', 'desc')
                            ->where('user_id', $request->user_filter)->get();
                    }
                } elseif ($request->type == 3) {
                    if ($request->user_filter == 'all') {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->
                        where('start', '<=', $end)->
                        whereIn('status', [4])->
                        orderBy('id', 'desc')->get();
                    } else {
                        $morakhasiha = Morakhasi::where('start', '>=', $start)->
                        where('start', '<=', $end)->
                        whereIn('status', [4])->
                        orderBy('id', 'desc')
                            ->where('user_id', $request->user_filter)->get();
                    }
                }
            } else
                $morakhasiha = Morakhasi::orderBy('id', 'desc')->get();
        } else {
            $morakhasiha = Morakhasi::where('user_id', $user->id)->orWhere('janeshin_id', $user->id)->orderBy('id', 'desc')->get();
        }

        foreach ($morakhasiha as $item) {

            $estelaji = $estehghaghi = $bedon = 0;
            $estelaji_h = $estehghaghi_h = $bedon_h = 0;
            $histories = Morakhasi::where('user_id', $item->user_id)->where('status', 4)
                ->where('id','<=',$item->id)
//                ->where('start_date', 'like', substr($item->start_date, 0, 4) . '%')
                ->get();
            foreach ($histories as $history) {
                if ($history->time_type == 1) {
                    if ($history->type == 1) {
                        $estehghaghi += $history->days;
//                        $estehghaghi_h += $history->hours;
                    } elseif ($history->type == 2) {
                        $estelaji += $history->days;
//                        $estelaji_h += $history->hours;
                    } elseif ($history->type == 3) {
                        $bedon += $history->days;
//                        $bedon_h += $history->hours;

                    }
                } elseif ($history->time_type == 2) {
                    if ($history->type == 1) {
                        $estehghaghi_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                    } elseif ($history->type == 2) {
                        $estelaji_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                    } elseif ($history->type == 3) {
                        $bedon_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);

                    }
                }
            }
//            foreach ($histories as $history) {
//
//                if ($history->start_time == null) {
//                    if ($history->type == 1)
//                        $estehghaghi++;
//                    elseif ($history->type == 2)
//                        $estelaji++;
//                    elseif ($history->type == 3)
//                        $bedon++;
//                } else {
//                    $start = substr($history->start_time, 0, 2) * 60 + substr($history->start_time, 3, 2);
//                    $end = substr($history->end_time, 0, 2) * 60 + substr($history->end_time, 3, 2);
//                    $spend = $end - $start;
//                    if ($history->type == 1)
//                        $estehghaghi_h+=$spend;
//                    elseif ($history->type == 2)
//                        $estelaji_h+=$spend;
//                    elseif ($history->type == 3)
//                        $bedon_h+=$spend;
//
//                }
//            }


            $item['estehghaghi'] = $estehghaghi;
            $item['estehghaghi_h'] = $estehghaghi_h;
            $item['estelaji_h'] = $estelaji_h;
            $item['estelaji'] = $estelaji;
            $item['bedon'] = $bedon;
            $item['bedon_h'] = $bedon_h;

            $item['user'] = User::find($item->user_id)->name . " " . User::find($item->user_id)->family;
            $item['janeshin'] = User::find($item->janeshin_id)->name . " " . User::find($item->janeshin_id)->family;
            if ($item->status == 1)
                $item['vaziat'] = 'در انتظار تائید جانشین';
            elseif ($item->status == 2)
                $item['vaziat'] = 'در انتظار تائید مدیریت';
            elseif ($item->status == 3)
                $item['vaziat'] = 'رد شده توسط جانشین';
            elseif ($item->status == 4)
                $item['vaziat'] = 'تائید نهایی';
            elseif ($item->status == 5)
                $item['vaziat'] = 'رد توسط مدیریت';
            $operation = 0;
            if ($item->status == 1 && $user->id == $item->janeshin_id)
                $operation = 1;
            elseif ($item->status == 2 && $user->id == 1)
                $operation = 1;
            $item['operation'] = $operation;
        }


        if(isset($request->excell)){
            session()->put('morakhasiha', $morakhasiha);

            return Excel::download(new MorakhasiExport, $user->family  . '.xlsx');
        }

        return view('new.morakhasi.list', compact('typeFilter','usered','startFilter','endFilter','janeshinan', 'morakhasiha'));
    }

    public
    function morakhasiPost(Request $request)
    {
        $me=\Illuminate\Support\Facades\Auth::user();
        $me_name=$me->name." ".$me->family;
        $janeshin=User::find($request->janeshin);
        $janeshin_name=$janeshin->name." ".$janeshin->family;
        $morakhasi = new Morakhasi();
        // $morakhasi->days = $request->days;
//        $morakhasi->hours = $request->hours;
        $morakhasi->start_date = $request->startDate;
        $morakhasi->end_date = $request->endDate;
        $morakhasi->start_time = $request->startTime;
        $morakhasi->end_time = $request->endTime;
        $morakhasi->type = $request->type;
        $morakhasi->janeshin_id = $request->janeshin;
        $morakhasi->user_id = \Illuminate\Support\Facades\Auth::user()->id;
        $morakhasi->status = 1;
        $morakhasi->time_type = $request->timeType;
        $start = explode("/", $request->startDate);
        $start = (new Jalalian($this->convert($start[0]), $this->convert($start[1]), $this->convert($start[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
        $end = explode("/", $request->endDate);
        $end = (new Jalalian($this->convert($end[0]), $this->convert($end[1]), $this->convert($end[2]), 0, 0, 0))->toCarbon()->toDateTimeString();
        $morakhasi->start = $start;


        $morakhasi->end = $end;
        $morakhasi->days = Carbon::parse($end)->diffInDays(Carbon::parse($start));
        $minutes = Carbon::parse($request->endTime)->diffInMinutes(Carbon::parse($request->startTime)); // 226
        $morakhasi->hours = floor($minutes / 60) . ":" . $minutes % 60;


        if ($request->timeType == 1) {


            $morakhasi->hours = 0;
            $morakhasi->days = Carbon::parse($end)->diffInDays(Carbon::parse($start))+1 ;

        } elseif ($request->timeType == 2) {
            if ($minutes > 180) {

                return redirect()->back()->with('danger', 'مرخصی شما بیش از 3 ساعت میباشد ، لطفا بصورت روزانه ثبت کنید');

            }
            $morakhasi->days = 0;
        }
//        return $request->startTime."      ".$request->endTime;
//        return floor($minutes/60).":".$minutes%60;

        $morakhasi->save();



        $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
        $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar',
            "messageBody" => "با سلام \n همکار محترم $janeshin_name خواهشمند است در صورت امکان بعنوان جانشین اینجانب $me_name مرخصی درخواستی را در پنل تائید نمایید. \n با تشکر ", "recipientNumber" => "$janeshin->mobile", "senderNumber" => "10000000242564")]);


        return redirect()->back();
    }

    public
    function morakhasiAccept(Request $request, $id)
    {
        $morakhasi = Morakhasi::find($id);
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($morakhasi->status == 1 && $user->id == $morakhasi->janeshin_id) {
            $morakhasi->status = 2;


            $me=User::find($morakhasi->user_id);
            $me_name=$me->name." ".$me->family;
            $janeshin=User::find($morakhasi->janeshin_id);
            $janeshin_name=$janeshin->name." ".$janeshin->family;

            $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
            $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar',
                "messageBody" => "با سلام \n درخواست مرخصی  $me_name توسط $janeshin_name بعنوان جانشین تائید و منتظر تائید مدیریت میباشد. \n با تشکر", "recipientNumber" => "09131520334", "senderNumber" => "10000000242564")]);

        } elseif ($morakhasi->status == 2 || $user->id == 1) {


//            mande change
            $item = $morakhasi;
            $histories = Morakhasi::where('user_id', $user->id)->where('type', $morakhasi->type)->where('status', 4)->get();


            $mande = 0;
            $mande_h = 0;

            foreach ($histories as $history) {
                if ($history->time_type == 1) {
                    $mande += $history->days;

                } elseif ($history->time_type == 2) {
                    $mande_h += substr($history->hours, 0, 1) * 60 + substr($history->hours, 2, 2);
                }
            }
            if ($morakhasi->time_type == 1) {
                $mande += $morakhasi->days;

            } elseif ($morakhasi->time_type == 2) {
                $mande_h += substr($morakhasi->hours, 0, 1) * 60 + substr($morakhasi->hours, 2, 2);
            }
            $morakhasi->days_remain = $mande;
            $morakhasi->minutes_remain = $mande_h;
//
            $morakhasi->status = 4;

        } else {
            return redirect()->back()->with('danger', ' با خطا روبرو شد');
        }
        $morakhasi->save();
        return redirect()->back()->with('success', ' با موفقیت ثبت شد');
    }

    public
    function morakhasiReject(Request $request, $id)
    {
        $morakhasi = Morakhasi::find($id);
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($morakhasi->status == 1 && $user->id == $morakhasi->janeshin_id) {
            $morakhasi->status = 3;
        } elseif ($morakhasi->status == 2 && $user->id == 1) {
            $morakhasi->status = 5;
        } else {
            return redirect()->back()->with('danger', ' با خطا روبرو شد');
        }
        $morakhasi->save();
        return redirect()->back()->with('success', ' با موفقیت ثبت شد');
    }

    public function downloadWallet(Request $request,$id)
    {
        session()->put('f_id', $id);
        return Excel::download(new TurnoverExport($request), "wallet" . '.xlsx');

//        return Excel::download(new wallet, "wallet" . '.xlsx');


    }
    public function downloadFile(Request $request){
        $filename = $request->name;
        $tempfile = tempnam(sys_get_temp_dir(), $filename);
        copy('http://dl.hamyartarkhis.com/file/'.$request->address, $tempfile);
        return response()->download($tempfile, $filename);
    }

    function driversExport()
    {
        $drivers=Driver::distinct('phone_number')->select('phone_number')->get();
        foreach ($drivers as $driver){
            $driver_info=Driver::where('phone_number',$driver)->first();
            $driver['info']=$driver_info;


        }
        return $drivers;

        return Excel::download(new PackingExport, $factory->name . "_$id" . '.xlsx');
    }
}
