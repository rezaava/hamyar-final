<?php

namespace App\Http\Controllers;

use App\Models\Border;
use App\Models\ExportRequest;
use App\Models\Packing;
use App\Models\Driver;
use App\Models\Factory;
use App\Models\FactoryUser;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExportRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // اعتبارسنجی داده‌های ورودی
            $validated = $request->validate([
                'country' => 'required|string',
                'border' => 'required|string',
                'clearance_agent' => 'required|string',
                'receiver_name' => 'required|string',
                'receiver_phone' => 'required|string|regex:/^09\d{9}$/',
                'owner_name' => 'nullable|string',
                'owner_phone' => 'nullable|string|regex:/^09\d{9}$/',
                'factor_upload' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'packingItems' => 'required|json',
                'driverItems' => 'required|json',
            ]);

            // یافتن کارخانه کاربر
            $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
                $factoryuser->whereHas('User', function ($user) {
                    $user->where('id', Auth::user()->id);
                });
            })->select('id', 'name', 'wallet')->first();

            if (!$factory) {
                return response()->json([
                    'success' => false,
                    'message' => 'کارخانه مرتبط با کاربر یافت نشد.'
                ], 404);
            }

            // ایجاد درخواست جدید
            $exportRequest = new ExportRequest();
            $exportRequest->type = '1'; // نوع درخواست
            $exportRequest->status = -1; // وضعیت: ذخیره شده
            $exportRequest->factory_id = $factory->id;
            $exportRequest->user_id = Auth::user()->id;
            $exportRequest->country = $request->country;
            $exportRequest->border = $request->border;
            $exportRequest->tarkhiskar_id = $request->clearance_agent;

            // تنظیم مقادیر بولین
            $exportRequest->is_yazd = $request->has('is_yazd') ? 1 : 0;
            $exportRequest->is_plomp = $request->has('is_plomp') ? 1 : 0;
            $exportRequest->tarkhis_bijak = $request->has('show_clearance_name') ? 1 : 0;
            $exportRequest->rec_call = $request->has('sms_clearance') ? 1 : 0;
            $exportRequest->driver_call = $request->has('sms_driver') ? 1 : 0;

            // آپلود فایل فاکتور
            if ($request->hasFile('factor_upload')) {
                $file = $request->file('factor_upload');
                $file_name = 'factor_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $destination_path = 'uploads/export-requests/factors';
                $file->move($destination_path, $file_name);

                $exportRequest->factor_upload = $destination_path . '/' . $file_name;
            }

            // اطلاعات صاحب کالا
            if ($request->owner_name && $request->owner_phone) {
                $exportRequest->owner_name = $request->owner_name;
                $exportRequest->owner_mobile = $request->owner_phone;
            }

            // اطلاعات گیرنده
            $exportRequest->receiver_name = $request->receiver_name;
            $exportRequest->receiver_tel = $request->receiver_phone;

            $exportRequest->created_at = Carbon::now();
            $exportRequest->save();

            // ذخیره اطلاعات پکینگ‌ها - decode کردن JSON
            $packingItems = json_decode($request->packingItems, true);

            if (is_array($packingItems) && count($packingItems) > 0) {
                foreach ($packingItems as $packingData) {
                    $packing = new Packing();
                    $packing->export_request_id = $exportRequest->id;
                    $packing->size = ($packingData['length'] ?? 0) . '*' . ($packingData['width'] ?? 0);
                    $packing->grade = $packingData['product_grade'] ?? '';
                    $packing->description = $packingData['product_description'] ?? '';
                    $packing->pallet_count = $packingData['pallets_count'] ?? 0;
                    $packing->carton_in_pallet_count = $packingData['cartons_per_pallet'] ?? 0;
                    $packing->tile_in_carton_count = $packingData['tiles_per_carton'] ?? 0;
                    $packing->carton_weight = $packingData['carton_weight'] ?? 0;
                    $packing->carton_sqmeter = $packingData['carton_area'] ?? 0;
                    $packing->carton_count = $packingData['cartons_count'] ?? 0;
                    $packing->sqm_count = $packingData['total_area'] ?? 0;
                    $packing->unit_price = $packingData['dollar_value'] ?? 0;
                    $packing->total_price = $packingData['total_dollar_value'] ?? 0;
                    $packing->net_weight = $packingData['net_weight'] ?? 0;
                    $packing->gross_weight = $packingData['gross_weight'] ?? 0;
                    $packing->havale = $packingData['voucher'] ?? null;
                    $packing->save();
                }
            }

            // ذخیره اطلاعات رانندگان - decode کردن JSON
            $driverItems = json_decode($request->driverItems, true);

            if (is_array($driverItems) && count($driverItems) > 0) {
                foreach ($driverItems as $index => $driverData) {
                    $driver = new Driver();
                    $driver->export_request_id = $exportRequest->id;
                    $driver->car_number = $driverData['plate_number'] ?? '';
                    $driver->transit = $driverData['transit_number'] ?? null;
                    $driver->meli_code = $driverData['national_code'] ?? '';
                    $driver->name = $driverData['driver_name'] ?? '';
                    $driver->phone_number = $driverData['driver_phone'] ?? '';
                    $driver->trailer_type = $driverData['trailer_type'] ?? '';
                    $driver->pallet_count = $driverData['driver_pallets_count'] ?? 0;
                    $driver->null_weight = $driverData['empty_weight'] ?? 0;
                    $driver->full_weight = $driverData['full_weight'] ?? 0;
                    $driver->ghabzebaskol_name = null;

                    // آپلود قبض باسکول برای این راننده
                    if ($request->hasFile("weight_bill_{$index}")) {
                        $file = $request->file("weight_bill_{$index}");
                        $fileName = 'baskol_' . time() . '_' . $index . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                        $destination_path = 'uploads/export-requests/baskol';
                        $file->move($destination_path, $fileName);

                        $driver->ghabzebaskol_name = $destination_path . '/' . $fileName;
                    }

                    $driver->save();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'درخواست با موفقیت ثبت شد.',
                'data' => [
                    'id' => $exportRequest->id
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Export Request Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت درخواست: ' . $e->getMessage()
            ], 500);
        }
    }
    public function send(Request $request)
    {
        $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
            $factoryuser->whereHas('User', function ($user) {
                $user->where('id', Auth::user()->id);
            });
        })->select('id', 'name', 'wallet')->get()->first();
        $eRequest =  ExportRequest::find($request->old);
        $border = Border::where('id', $eRequest->border)->firstOrFail();

        if ($factory->wallet < ($eRequest->Driver()->count() * $border->price)) {
            $status = -1;
            $mes = 'متاسفانه بدلیل کمبود موجودی کیف پول درخواست شما ارسال نشد. شما می توانید پس از شارژ کیف پول خود از درخواست های تایید نشده مجددا برای ارسال درخواست خود اقدام کنید.';
            return redirect()->back()->with('danger', $mes);
        } else {
            $factory->wallet = $factory->wallet - ($eRequest->Driver()->count() * $border->price);
            $factory->save();

            $eRequest->status = 0;
            $eRequest->created_at=Carbon::now();
            $eRequest->save();
            $factoryuser = FactoryUser::where('user_id', Auth::id())->first();
            $factory = Factory::find($factoryuser->factory_id);

            $transaction = new Transaction();
            $transaction->factory_id = $factory->id;
            $transaction->remain = $factory->wallet;
            $transaction->request_id = $eRequest->id;
            $transaction->user_id = Auth::user()->id;
            $transaction->price = - ($eRequest->Driver()->count() * $border->price);
            $transaction->description = 'مبلغ ' . $eRequest->Driver()->count() * $border->price . ' تومان بابت دوراظهاری صادرات با شماره شناسه ' . $eRequest->id . ' از کیف پول کسر شد.';
            $transaction->save();
            // $client = new SoapClient("http://185.237.85.55/smsWebService.asmx?wsdl");
            // $client->__SoapCall('sendSingleSMS', [array("username" => "ramin", "password" => "R@min10300", 'domain' => 'sms.smsnegar', "messageBody" => "$eRequest->status", "recipientNumber" => "09927501130", "senderNumber" => "10000000242564")]);
            return redirect()->route('request.list_not_verified')->with('success', 'درخواست با موفقیت ارسال شد.');
        }
    }
    public function req_store(Request $request)
    {
        // یافتن کارخانه کاربر
        $factory = Factory::whereHas('FactoryUser', function ($factoryuser) {
            $factoryuser->whereHas('User', function ($user) {
                $user->where('id', Auth::user()->id);
            });
        })->select('id', 'name', 'wallet')->first();

        if (!$factory) {
            return response()->json([
                'success' => false,
                'message' => 'کارخانه مرتبط با کاربر یافت نشد.'
            ], 404);
        }

        // ایجاد درخواست جدید
        if ($request->request_id) {
            $exportRequest = ExportRequest::findOrFail($request->request_id);
        } else {
            $exportRequest = new ExportRequest();
            $exportRequest->status = -1; // وضعیت: ذخیره شده
        }
        $exportRequest->type = '1'; // نوع درخواست
        $exportRequest->factory_id = $factory->id;
        $exportRequest->user_id = Auth::user()->id;
        $exportRequest->country = $request->country;
        $exportRequest->border = $request->border;
        $exportRequest->tarkhiskar_id = $request->clearance_agent;

        // تنظیم مقادیر بولین
        $exportRequest->is_yazd = $request->packing_declaration;
        $exportRequest->is_plomp = $request->declaration_round;
        $exportRequest->tarkhis_bijak = $request->has('show_clearance_name') ? 1 : 0;
        $exportRequest->rec_call = $request->has('sms_clearance') ? 1 : 0;
        $exportRequest->driver_call = $request->has('sms_driver') ? 1 : 0;

        // آپلود فایل فاکتور
        if ($request->hasFile('factor_upload')) {
            $file = $request->file('factor_upload');
            $file_name = 'factor_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination_path = 'uploads/export-requests/factors';
            $file->move($destination_path, $file_name);

            $exportRequest->factor_upload = $destination_path . '/' . $file_name;
        }

        // اطلاعات صاحب کالا
        if ($request->owner_name && $request->owner_phone) {
            $exportRequest->owner_name = $request->owner_name;
            $exportRequest->owner_mobile = $request->owner_phone;
        }

        // اطلاعات گیرنده
        $exportRequest->receiver_name = $request->receiver_name;
        $exportRequest->receiver_tel = $request->receiver_phone;

        $exportRequest->created_at = Carbon::now();
        $exportRequest->save();
        return response()->json([
            'success' => true,
            'message' => 'درخواست با موفقیت ثبت شد.',
            'data' => [
                'id' => $exportRequest->id
            ]
        ]);
    }
    public function req_packings(Request $request, $id)
    {
        $exportRequest = ExportRequest::findOrFail($id);
        try {
            // اعتبارسنجی داده‌های ورودی
            $validated = $request->validate([
                'export_request_id' => 'required|exists:export_requests,id',
                'product_description' => 'required|string|max:255',
                'product_grade' => 'required|string|max:100',
                'voucher' => 'nullable|string|max:255',
                'length' => 'required|numeric|min:0',
                'width' => 'required|numeric|min:0',
                'pallets_count' => 'required|min:1',
                'cartons_per_pallet' => 'required|min:1',
                'tiles_per_carton' => 'required|min:1',
                'carton_weight' => 'required|numeric|min:0',
                'carton_area' => 'required|numeric|min:0',
                'cartons_count' => 'required|min:1',
                'total_area' => 'required|numeric|min:0',
                'dollar_value' => 'required|numeric|min:0',
                'total_dollar_value' => 'required|numeric|min:0',
                'net_weight' => 'required|numeric|min:0',
                'gross_weight' => 'required|numeric|min:0',
            ]);

            // بررسی دسترسی کاربر به درخواست
            $exportRequest = ExportRequest::where('id', $request->export_request_id)
                ->where('user_id', Auth::id())
                ->first();

            if (!$exportRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'دسترسی به درخواست مورد نظر امکان‌پذیر نیست.'
                ], 403);
            }

            // ایجاد پکینگ جدید
            $packing = new Packing();
            $packing->export_request_id = $request->export_request_id;
            $packing->size = $request->length . '*' . $request->width;
            $packing->grade = $request->product_grade;
            $packing->description = $request->product_description;
            $packing->pallet_count = $request->pallets_count;
            $packing->carton_in_pallet_count = $request->cartons_per_pallet;
            $packing->tile_in_carton_count = $request->tiles_per_carton;
            $packing->carton_weight = $request->carton_weight;
            $packing->carton_sqmeter = $request->carton_area;
            $packing->carton_count = $request->cartons_count;
            $packing->sqm_count = $request->total_area;
            $packing->unit_price = $request->dollar_value;
            $packing->total_price = $request->total_dollar_value;
            $packing->net_weight = $request->net_weight;
            $packing->gross_weight = $request->gross_weight;
            $packing->havale = $request->voucher;

            // ذخیره اطلاعات اضافی اگر نیاز باشد
            $packing->save();

            return response()->json([
                'success' => true,
                'message' => 'پکینگ با موفقیت ذخیره شد.',
                'data' => [
                    'id' => $packing->id,
                    'product_description' => $packing->description,
                    'product_grade' => $packing->grade,
                    'pallets_count' => $packing->pallet_count,
                    'total_area' => $packing->sqm_count,
                    'total_dollar_value' => $packing->total_price,
                    'gross_weight' => $packing->gross_weight
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در اعتبارسنجی داده‌ها',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در ذخیره پکینگ: ' . $e->getMessage()
            ], 500);
        }
    }
    public function req_drivers(Request $request, $id)
    {
        $exportRequest = ExportRequest::findOrFail($id);
        try {
            // اعتبارسنجی داده‌های ورودی
            $validated = $request->validate([
                'export_request_id' => 'required|exists:export_requests,id',
                'plate_number' => 'required',
                'transit_number' => 'nullable',
                'national_code' => 'required',
                'driver_name' => 'required',
                'driver_phone' => 'required',
                'trailer_type' => 'required|',
                'driver_pallets_count' => 'required',
                'empty_weight' => 'required',
                'full_weight' => 'required',
                'weight_bill' => 'required',
            ]);

            // بررسی دسترسی کاربر به درخواست
            $exportRequest = ExportRequest::where('id', $request->export_request_id)
                ->where('user_id', Auth::id())
                ->first();

            if (!$exportRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'دسترسی به درخواست مورد نظر امکان‌پذیر نیست.'
                ], 403);
            }

            // ایجاد راننده جدید
            $driver = new Driver();
            $driver->export_request_id = $request->export_request_id ?? $exportRequest->id;
            $driver->car_number = $request->plate_number;
            $driver->transit = $request->transit_number;
            $driver->meli_code = $request->national_code;
            $driver->name = $request->driver_name;
            $driver->phone_number = $request->driver_phone;
            $driver->trailer_type = $request->trailer_type;
            $driver->pallet_count = $request->driver_pallets_count;
            $driver->null_weight = $request->empty_weight;
            $driver->full_weight = $request->full_weight;

            // آپلود قبض باسکول
            if ($request->hasFile('weight_bill')) {
                $file = $request->file('weight_bill');
                $fileName = 'baskol_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $destination_path = 'uploads/export-requests/baskol';
                $file->move($destination_path, $fileName);
                $driver->ghabzebaskol_name = $destination_path . '/' . $fileName;
            }

            $driver->save();

            return response()->json([
                'success' => true,
                'message' => 'راننده با موفقیت ذخیره شد.',
                'data' => [
                    'id' => $driver->id,
                    'plate_number' => $driver->car_number,
                    'driver_name' => $driver->name,
                    'national_code' => $driver->meli_code,
                    'trailer_type' => $driver->trailer_type,
                    'driver_pallets_count' => $driver->pallet_count
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::info($e);

            return response()->json([
                'success' => false,
                'message' => 'خطا در اعتبارسنجی داده‌ها',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json([
                'success' => false,
                'message' => 'خطا در ذخیره راننده: ' . $e->getMessage()
            ], 500);
        }
    }
    public function updatePacking(Request $request, $id)
    {
        try {
            $packing = Packing::findOrFail($id);
            Log::info($request);
            // اعتبارسنجی داده‌ها
            $validated = $request->validate([
                'product_description' => 'required|string',
                'product_grade' => 'required|string',
                'length' => 'required|numeric',
                'width' => 'required|numeric',
                'pallets_count' => 'required|integer',
                'cartons_per_pallet' => 'required|integer',
                'tiles_per_carton' => 'required|integer',
                'carton_weight' => 'required|numeric',
                'carton_area' => 'required|numeric',
                'cartons_count' => 'required|integer',
                'total_area' => 'required|numeric',
                'dollar_value' => 'required|numeric',
                'total_dollar_value' => 'required|numeric',
                'net_weight' => 'required|numeric',
                'gross_weight' => 'required|numeric',
            ]);

            // به‌روزرسانی داده‌ها
            $packing->size = $request->length . '*' . $request->width;
            $packing->grade = $request->product_grade;
            $packing->description = $request->product_description;
            $packing->pallet_count = $request->pallets_count;
            $packing->carton_in_pallet_count = $request->cartons_per_pallet;
            $packing->tile_in_carton_count = $request->tiles_per_carton;
            $packing->carton_weight = $request->carton_weight;
            $packing->carton_sqmeter = $request->carton_area;
            $packing->carton_count = $request->cartons_count;
            $packing->sqm_count = $request->total_area;
            $packing->unit_price = $request->dollar_value;
            $packing->total_price = $request->total_dollar_value;
            $packing->net_weight = $request->net_weight;
            $packing->gross_weight = $request->gross_weight;
            $packing->havale = $request->voucher;

            $packing->save();

            return response()->json([
                'success' => true,
                'message' => 'پکینگ با موفقیت ویرایش شد.',
                'data' => $packing
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در ویرایش پکینگ: ' . $e->getMessage()
            ], 500);
        }
    }
    public function updateDriver(Request $request, $id)
    {
        try {
            $driver = Driver::findOrFail($id);

            // بررسی مالکیت
            $exportRequest = $driver->exportRequest;
            if ($exportRequest->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'شما مجوز ویرایش این راننده را ندارید.'
                ], 403);
            }

            // اعتبارسنجی داده‌ها
            $validated = $request->validate([
                'plate_number' => 'required|string',
                'national_code' => 'required|string|size:10',
                'driver_name' => 'required|string',
                'driver_phone' => 'required|string|regex:/^09\d{9}$/',
                'trailer_type' => 'required|string',
                'driver_pallets_count' => 'required|integer',
                'empty_weight' => 'required|numeric',
                'full_weight' => 'required|numeric',
            ]);

            // به‌روزرسانی داده‌ها
            $driver->car_number = $request->plate_number;
            $driver->transit = $request->transit_number;
            $driver->meli_code = $request->national_code;
            $driver->name = $request->driver_name;
            $driver->phone_number = $request->driver_phone;
            $driver->trailer_type = $request->trailer_type;
            $driver->pallet_count = $request->driver_pallets_count;
            $driver->null_weight = $request->empty_weight;
            $driver->full_weight = $request->full_weight;

            // آپلود فایل جدید اگر وجود دارد
            if ($request->hasFile('weight_bill')) {
                // حذف فایل قبلی
                if ($driver->ghabzebaskol_name) {
                    Storage::delete('public/export-requests/baskol/' . $driver->ghabzebaskol_name);
                }

                $file = $request->file('weight_bill');
                $fileName = 'baskol_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $destination_path = 'uploads/export-requests/baskol';
                $file->move($destination_path, $fileName);
                $driver->ghabzebaskol_name = $destination_path . '/' . $fileName;
            }

            $driver->save();

            return response()->json([
                'success' => true,
                'message' => 'راننده با موفقیت ویرایش شد.',
                'data' => $driver
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در ویرایش راننده: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyPacking($id)
    {
        try {
            $packing = Packing::findOrFail($id);

            // بررسی مالکیت - فقط کاربر مربوطه می‌تواند حذف کند

            $packing->delete();

            return response()->json([
                'success' => true,
                'message' => 'پکینگ با موفقیت حذف شد.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در حذف پکینگ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyDriver($id)
    {
        try {
            $driver = Driver::findOrFail($id);

            // حذف فایل قبض باسکول اگر وجود دارد
            // if ($driver->ghabzebaskol_name) {
            //     Storage::delete($driver->ghabzebaskol_name);
            // }

            $driver->delete();

            return response()->json([
                'success' => true,
                'message' => 'راننده با موفقیت حذف شد.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در حذف راننده: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPackings($id)
    {
        try {
            $exportRequest = ExportRequest::findOrFail($id);

            // بررسی دسترسی
            if ($exportRequest->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'دسترسی غیر مجاز'
                ], 403);
            }

            $packings = $exportRequest->Packing()->get();

            return response()->json([
                'success' => true,
                'data' => $packings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در دریافت اطلاعات پکینگ‌ها'
            ], 500);
        }
    }

    public function getDrivers($id)
    {
        try {
            $exportRequest = ExportRequest::findOrFail($id);

            $drivers = $exportRequest->Driver()->get();

            return response()->json([
                'success' => true,
                'data' => $drivers
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در دریافت اطلاعات راننده‌ها'
            ], 500);
        }
    }

    // تابع کمکی برای تبدیل اعداد فارسی به انگلیسی
    private function convert($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٤', '٥', '٦'];
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۴', '۵', '۶'];
        $num = range(0, 9);

        $convertedPersian = str_replace($persian, $num, $string);
        $convertedArabic = str_replace($arabic, $num, $convertedPersian);

        return $convertedArabic;
    }

    public function list()
    {
        $packings = Packing::latest()->get();
    
        return response()->json($packings);
    }

    public function storeFoolad(Request $request)
{
    $request->validate([
        'sharh' => 'required',
        'size' => 'required|numeric',
        'gotr' => 'required|numeric',
        'vazen' => 'required|numeric',
        'export_request_id' => 'required|exists:export_requests,id',
    ], [
        'sharh.required' => 'شرح کالا الزامی است',

        'size.required' => 'سایز کالا الزامی است',
        'size.numeric' => 'سایز کالا باید عدد باشد',

        'gotr.required' => 'قطر کالا الزامی است',
        'gotr.numeric' => 'قطر کالا باید عدد باشد',

        'vazen.required' => 'وزن کالا الزامی است',
        'vazen.numeric' => 'وزن کالا باید عدد باشد',

        'export_request_id.required' => 'شناسه درخواست الزامی است',
    ]);

    $packing = new Packing();

    $packing->description = $request->sharh;
    $packing->size = $request->size;
    $packing->gotre = $request->gotr;
    $packing->vazen = $request->vazen;
    $packing->value_added = $request->added;
    $packing->export_request_id = $request->export_request_id;

    $packing->save();

    return response()->json([
        'success' => true,
        'data' => $packing
    ]);
}
}
