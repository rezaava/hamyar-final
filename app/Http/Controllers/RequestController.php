<?php

namespace App\Http\Controllers;

use App\Models\Border;
use App\Models\Country;
use App\Models\ExportRequest;
use App\Models\FactoryUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RequestController extends Controller
{
    public function index()
    {
        Log::info('RequestController@index called', ['user_id' => Auth::id()]);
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
        $status = -1;
        Log::info('RequestController@index prepared view data', ['factory' => $factory, 'requestid' => $requestid]);
        return view('requests.OCR', compact('tarkhisLists', 'factory', 'requestid', 'borders', 'countries', 'status'));
    }
    public function output(Request $request)
    {
        // ✅ بررسی فایل آپلود شده
        Log::info('RequestController@output called', ['hasFile' => $request->hasFile('image'), 'type' => $request->input('type')]);
        if (!$request->hasFile('image')) {
            Log::warning('RequestController@output no file in request', ['request' => $request->all()]);
            return response()->json(['error' => 'هیچ فایلی ارسال نشده!'], 400);
        }
        log::info('start ocr operation');
        // $parsedData = $this->callDeepSeekAPI('برام ی داستان دو خطی بگو');

        // return $parsedData;
        // ✅ ذخیره فایل در مسیر public
        $file = $request->file('image');
        $file_name = time() . '.' . $file->getClientOriginalExtension();
        $destination_path = 'uploads/OCR';
        $file->move($destination_path, $file_name);
        $file_url = url('uploads/OCR/' . $file_name);

        Log::info('file uploaded to server: ' . $file_url);
    Log::info('RequestController@output file stored', ['file_name' => $file_name, 'file_url' => $file_url]);

        // ==========================================================ebbo.ir============================================================
        // ✅ تنظیم توکن API (از پنل eBoo)
        $api_token = 'oTCyAefN8ZrD4UK3GWlIS6dMCbOQmIxt';

        try {
            // 🔹 مرحله ۱: ثبت فایل در eBoo (addfile)
            Log::info('RequestController@output calling eBoo addfile', ['file_url' => $file_url]);
            $uploadResponse = Http::timeout(180)->asForm()->post('https://www.eboo.ir/api/ocr/getway', [
                'token' => $api_token,
                'command' => 'addfile',
                'filelink' => $file_url,
            ]);

            if ($uploadResponse->failed()) {
                Log::error('RequestController@output eBoo addfile failed', ['status' => $uploadResponse->status(), 'body' => $uploadResponse->body()]);
                return response()->json(['error' => 'خطا در ارسال فایل به eBoo'], 500);
            }

            $uploadData = $uploadResponse->json();
            Log::info('RequestController@output eBoo addfile response', ['response' => $uploadData]);
            if (empty($uploadData['FileToken'])) {
                Log::error('RequestController@output FileToken missing', ['uploadData' => $uploadData]);
                return response()->json(['error' => 'FileToken در پاسخ eBoo یافت نشد', 'response' => $uploadData, 'file_url' => $file_url]);
            }

            $fileToken = $uploadData['FileToken'];

            // 🔹 مرحله ۲: درخواست OCR (convert)
            Log::info('RequestController@output calling eBoo convert', ['fileToken' => $fileToken]);
            $convertResponse = Http::timeout(180)->asForm()->post('https://www.eboo.ir/api/ocr/getway', [
                'token' => $api_token,
                'command' => 'convert',
                'filetoken' => $fileToken,
                'method' => 4, // روش OCR
                'output' => 'txtraw', // فقط متن خام OCR
            ]);


            if ($convertResponse->failed()) {
                Log::error('RequestController@output eBoo convert failed', ['status' => $convertResponse->status(), 'body' => $convertResponse->body()]);
                return response()->json(['error' => 'خطا در تبدیل OCR توسط eBoo'], 500);
            }

            $ocrResult = $convertResponse->body();
            Log::info('RequestController@output eBoo convert succeeded', ['ocr_length' => strlen($ocrResult)]);
            // return $ocrResult;

            if ($request->type == 'driver') {
                Log::info('RequestController@output delegating to callDeepSeekAPIForDriver');
                $parsedData = $this->callDeepSeekAPIForDriver($ocrResult);
            }else{
                Log::info('RequestController@output delegating to callDeepSeekAPI');
                $parsedData = $this->callDeepSeekAPI($ocrResult);
            }

            Log::info('RequestController@output finished processing OCR', ['result' => is_array($parsedData) ? 'array' : gettype($parsedData)]);
            return $parsedData;
        } catch (\Exception $e) {
            Log::error('RequestController@output exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'خطا: ' . $e->getMessage(), 'file_url' => $file_url], 500);
        }
    }
    private function callDeepSeekAPI($ocrText)
    {
        try {
            Log::info('callDeepSeekAPI called', ['ocr_chars' => strlen($ocrText)]);

            $prompt = '
            شما یک مدل استخراج اطلاعات هستید که وظیفه دارید از متن‌های فارسی حاصل از OCR فاکتور یا حواله فروش، داده‌های ساختاریافته را استخراج کنید.

### هدف:
متن ورودی شامل مشخصات یک حواله فروش است. داده‌ها ممکن است به‌صورت نامنظم یا دارای اشتباه OCR باشند. خروجی باید دقیق، ساختاریافته و با فرمت JSON مطابق با نمونه زیر باشد.

### داده‌هایی که باید استخراج کنید:
{
  "delivery_date": "1404/06/31",
  "country": "افغانستان",
  "border": "ماهیرود بازارچه",
  "buyer_name": "نبی بارکزهی",
  "address": "افغانستان - ماهیرود بازارچه 60603 09156269538 یاری",
  "receiver_phone": "09156269538",
  "products": [
    {
      "row": 1,
      "product_code": "23661121842822",
      "description": "بدنه سفید (282) 61*121 درجه 2 A کاشی کف طرح هومان",
      "degree": "2",
      "size": "121*61",
      "sqm_count": "252.8",
      "carton_count": "44",
      "havale": "06094"
    },
    ...
  ],
  "transport_info": {
    "driver_name": "جمشید نارویی",
    "driver_phone": "09156631102",
    "plate_number": "28 ع 871 52",
    "transport_company": "شرکت حمل و نقل توسن بار"
  }
}
  ### متن نمونه:
    تاریخ تحویل : ۱۴۰۴/۰۶/۳۱ نام خریدار نبی بارکزهی آدرس: توضیحات حواله رديف کد کالا ۲۳۶۶۱۱۲۱۸۴۲۸۲۲ ۲۳۶۶۱۱۲۱۸۴۲۹۲۲ 1 ۲ شرکت کاشی صدرا سرام حواله خروج محصول از انبار انبار محصول افغانستان - ماهیرود بازارچه 0915626953860603 یاری نام کالا بدنه سفید (۲۸۲) ۶۱۱۲۱ درجه ۲ A کاشی کف طرح هومان بدنه سفید (۲۹۲) ۶۱۱۲۱ درجه ۲ B کاشی کف طرح هومان جمع كل مشخصات حمل : جمشید نارویی 09156631102 - 87152 ع 28 - 5207870 شرکت حمل: شرکت حمل و نقل توسن بار تاریخ بارنامه : 1404/06/31 تلفن: افغانستان - ماهیرود بازارچه 60603 09156269538 یاری شماره متراژ کارتن شماره تحویل حواله فروش 02430 06094 44 ۹۷/۲۴ 02430 06094 88 ۱۹۴/۴۸ 528 ۱,۱۶۶/۸۸ محل امضا

### دستورالعمل‌ها:
- اگر بعضی از مقادیر در متن موجود نیستند، مقدار آن را null قرار دهید.
- تمام اعداد فارسی را به اعداد انگلیسی تبدیل کنید (مثلاً ۰۶۰۹۴ → 06094).
- اندازه‌ها را به صورت "طول*عرض" (مثلاً 121*61) استخراج کنید.
- توضیحات کالا را دقیقاً با همین فرمت بده: «بدنه سفید (282) 61*121 درجه 2 A کاشی کف طرح هومان».
- تلفن گیرنده معمولاً بعد از کشور یا در بخش "تلفن" یا "آدرس" قرار دارد.
- بخش "مشخصات حمل" شامل نام راننده، شماره تماس، پلاک ماشین و نام شرکت حمل است.
- اگر چند ردیف کالا وجود دارد، هر کدام را در آرایه `products` با `row` جداگانه بنویس.
- دقت کن خروجی فقط JSON باشد و هیچ توضیح اضافی یا متن فارسی قبل یا بعد از JSON ننویس.

### متن ورودی:
' . $ocrText . '

### خروجی:
JSON فقط طبق فرمت بالا
خروجی رو بهم بده به صورت JSON و هیچ توضیح اضافی نده
';
            Log::info('callDeepSeekAPI sending request to openrouter.ai', ['model' => 'deepseek/deepseek-chat-v3.1:free']);
            $response = Http::timeout(600)->withHeaders([
                'Authorization' => 'Bearer ' . $api_token_free,
                'Content-Type' => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-chat-v3.1:free',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);
            // return $response->json();

            // پاسخ خام از مدل
            $result = $response->json();
            Log::info('callDeepSeekAPI received response', ['response' => $result]);

            // محتوای متنی داخل message
            $content = $result['choices'][0]['message']['content'] ?? '';

            // پاک کردن نویزهای احتمالی
            $clean = str_replace(
                ['```json', '```', '\u003C｜begin▁of▁sentence｜\u003E'],
                '',
                $content
            );

            $clean = trim($clean);

            // پیدا کردن اولین و آخرین آکولاد برای جدا کردن JSON
            $start = strpos($clean, '{');
            $end   = strrpos($clean, '}');

            if ($start === false || $end === false || $end <= $start) {
                Log::error('callDeepSeekAPI JSON extraction failed', ['clean' => $clean]);
                return response()->json([
                    'error' => 'JSON not found in model response.',
                    'raw' => $clean,
                ], 400);
            }

            // جدا کردن بخش JSON
            $jsonString = substr($clean, $start, $end - $start + 1);

            // تبدیل JSON به آرایه
            $data = json_decode($jsonString, true);

            // بررسی خطای JSON
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('callDeepSeekAPI json_decode error', ['error' => json_last_error_msg(), 'json' => $jsonString]);
                return response()->json([
                    'error' => 'Invalid JSON format',
                    'json_error' => json_last_error_msg(),
                    'raw' => $jsonString,
                ], 400);
            }

            // ✅ حالا JSON واقعی رو داری
            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('callDeepSeekAPI exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return response()->json(['success' => false, 'error' => 'DeepSeek API call exception', 'message' => $e->getMessage()], 500);
        }
    }
    private function callDeepSeekAPIForDriver($ocrText)
    {
        try {
            Log::info('callDeepSeekAPIForDriver called', ['ocr_chars' => strlen($ocrText)]);
        

            $prompt = '
        شما یک مدل استخراج اطلاعات هستید که وظیفه دارید از متن‌های فارسی حاصل از OCR مدارک راننده (گواهینامه، کارت شناسایی، بیمه نامه، بارنامه و ...)، داده‌های ساختاریافته را استخراج کنید.

### هدف:
متن ورودی شامل مشخصات راننده و وسیله نقلیه از مدارک مختلف است. داده‌ها ممکن است به‌صورت نامنظم یا دارای اشتباه OCR باشند. خروجی باید دقیق، ساختاریافته و با فرمت JSON مطابق با نمونه زیر باشد.

### داده‌هایی که باید استخراج کنید:
{
  "success": true,
  "data": {
    "driver_name": "جمشید نارویی",
    "driver_phone": "09156631102",
    "plate_number": "28 ع 871 52",
    "driver_national_code": "1234567890",
    "transport_company": "شرکت حمل و نقل توسن بار",
    "vehicle_type": "تریلی معمولی",
    "driver_address": "تهران، خیابان آزادی، کوچه 10",
    "license_number": "123456789",
    "insurance_number": "987654321",
    "empty_weight": "1000",
    "full_weight": "2000",
    "product_weight": "1000",
  }
}

### فیلدهای مورد نیاز:
- driver_name: نام و نام خانوادگی راننده
- driver_phone: شماره موبایل راننده (11 رقمی)
- plate_number: شماره پلاک به فرمت "XX XXX YY ZZ" (مثال: "28 ع 871 52")
- driver_national_code: کد ملی راننده (10 رقمی)
- transport_company: نام شرکت حمل و نقل (در صورت وجود)
- vehicle_type: نوع وسیله نقلیه (تریلی یخچال دار، تریلی معمولی، کامیونت، کامیون و ...)
- driver_address: آدرس راننده (در صورت وجود)
- license_number: شماره گواهینامه (در صورت وجود)
- insurance_number: شماره بیمه نامه (در صورت وجود)
- empty_weight: وزن خالی وسیله نقلیه (در صورت وجود)
- full_weight: وزن پر وسیله نقلیه (در صورت وجود)
- product_weight: وزن بار (در صورت وجود)

### متن نمونه مدارک راننده:
نام و نام خانوادگی: جمشید نارویی
کد ملی: 1234567890
شماره تلفن: 09156631102
شماره پلاک: 28 ع 871 52
شرکت حمل و نقل: شرکت حمل و نقل توسن بار
نوع وسیله: تریلی معمولی
آدرس: تهران، خیابان آزادی، کوچه 10
شماره گواهینامه: 123456789
شماره بیمه: 987654321
وزن پر: 42070
وزن خالی: 17120
وزن بار: 24950

یا نمونه بارنامه:
راننده: جمشید نارویی
تلفن همراه: 09156631102
پلاک وسیله: 28 ع 871 52
کد ملی: 1234567890
شرکت: توسن بار

### دستورالعمل‌ها:
- اگر بعضی از مقادیر در متن موجود نیستند، مقدار آن را null قرار دهید.
- تمام اعداد فارسی را به اعداد انگلیسی تبدیل کنید (مثلاً ۰۹۱۵ → 0915).
- شماره پلاک را به فرمت استاندارد "XX XXX YY ZZ" استخراج کنید (مثال: "28 ع 871 52").
- شماره موبایل باید 11 رقمی و با 09 شروع شود.
- کد ملی باید 10 رقمی باشد.
- نوع وسیله نقلیه را از بین گزینه‌های استاندارد انتخاب کنید: تریلی یخچال دار، تریلی معمولی، کامیونت، کامیون، کفی، لبه، چادری، ترانزیت، کانتینر 20 فوت، کانتینر 40 فوت، تریلیر تک، خاور، 10چرخ، وانت، نیسان، یخچالدر و کمپرسی، کشنده تیغه
- نام شرکت حمل و نقل را کامل و دقیق استخراج کنید.
- اگر اطلاعات آدرس، گواهینامه یا بیمه موجود است، استخراج شود.
- دقت کن خروجی فقط JSON باشد و هیچ توضیح اضافی یا متن فارسی قبل یا بعد از JSON ننویس.

### متن ورودی مدارک راننده:
' . $ocrText . '

### خروجی:
JSON فقط طبق فرمت بالا
خروجی رو بهم بده به صورت JSON و هیچ توضیح اضافی نده
';

            $response = Http::timeout(600)->withHeaders([
                'Authorization' => 'Bearer ' . $api_token_free,
                'Content-Type' => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-chat-v3.1:free',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

            // پاسخ خام از مدل
            $result = $response->json();
            Log::info('callDeepSeekAPIForDriver received response', ['has_choices' => isset($result['choices'])]);

            // محتوای متنی داخل message
            $content = $result['choices'][0]['message']['content'] ?? '';

            // پاک کردن نویزهای احتمالی
            $clean = str_replace(
                ['```json', '```', '\u003C｜begin▁of▁sentence｜\u003E'],
                '',
                $content
            );

            $clean = trim($clean);

            // پیدا کردن اولین و آخرین آکولاد برای جدا کردن JSON
            $start = strpos($clean, '{');
            $end   = strrpos($clean, '}');

            if ($start === false || $end === false || $end <= $start) {
                Log::error('callDeepSeekAPIForDriver JSON extraction failed', ['clean' => $clean]);
                return response()->json([
                    'success' => false,
                    'error' => 'JSON not found in model response.',
                    'raw' => $clean,
                ], 400);
            }

            // جدا کردن بخش JSON
            $jsonString = substr($clean, $start, $end - $start + 1);

            // تبدیل JSON به آرایه
            $data = json_decode($jsonString, true);

            // بررسی خطای JSON
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('callDeepSeekAPIForDriver json_decode error', ['error' => json_last_error_msg(), 'json' => $jsonString]);
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid JSON format',
                    'json_error' => json_last_error_msg(),
                    'raw' => $jsonString,
                ], 400);
            }

            // اعتبارسنجی داده‌های استخراج شده
            $validatedData = $this->validateDriverData($data);

            return response()->json([
                'success' => true,
                'data' => $validatedData,
            ]);
        } catch (\Exception $e) {
            Log::error('callDeepSeekAPIForDriver exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return response()->json([
                'success' => false,
                'error' => 'API call failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * اعتبارسنجی و فرمت‌دهی داده‌های راننده
     */
    private function validateDriverData($data)
    {
        $defaultData = [
            'driver_name' => null,
            'driver_phone' => null,
            'plate_number' => null,
            'driver_national_code' => null,
            'transport_company' => null,
            'vehicle_type' => null,
            'driver_address' => null,
            'license_number' => null,
            'insurance_number' => null,
            'empty_weight' => null,
            'full_weight' => null,
            'product_weight' => null,
        ];

        // ادغام داده‌های استخراج شده با مقادیر پیش‌فرض
        $validatedData = array_merge($defaultData, $data);

        // اعتبارسنجی و فرمت‌دهی شماره موبایل
        if ($validatedData['driver_phone']) {
            $validatedData['driver_phone'] = $this->normalizePhoneNumber($validatedData['driver_phone']);
        }

        // اعتبارسنجی و فرمت‌دهی کد ملی
        if ($validatedData['driver_national_code']) {
            $validatedData['driver_national_code'] = $this->normalizeNationalCode($validatedData['driver_national_code']);
        }

        // اعتبارسنجی و فرمت‌دهی شماره پلاک
        if ($validatedData['plate_number']) {
            $validatedData['plate_number'] = $this->normalizePlateNumber($validatedData['plate_number']);
        }

        // استانداردسازی نوع وسیله نقلیه
        if ($validatedData['vehicle_type']) {
            $validatedData['vehicle_type'] = $this->standardizeVehicleType($validatedData['vehicle_type']);
        }

        return $validatedData;
    }

    /**
     * نرمال‌سازی شماره تلفن
     */
    private function normalizePhoneNumber($phone)
    {
        // حذف کاراکترهای غیرعددی
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // اگر با 09 شروع می‌شود و 11 رقمی است
        if (preg_match('/^09[0-9]{9}$/', $phone)) {
            return $phone;
        }

        // اگر با 9 شروع می‌شود و 10 رقمی است
        if (preg_match('/^9[0-9]{9}$/', $phone)) {
            return '0' . $phone;
        }

        return $phone; // بازگشت شماره اصلی در صورت عدم تطابق
    }

    /**
     * نرمال‌سازی کد ملی
     */
    private function normalizeNationalCode($nationalCode)
    {
        // حذف کاراکترهای غیرعددی
        $nationalCode = preg_replace('/[^0-9]/', '', $nationalCode);

        // اگر 10 رقمی است
        if (strlen($nationalCode) === 10) {
            return $nationalCode;
        }

        return $nationalCode; // بازگشت کد اصلی در صورت عدم تطابق
    }

    /**
     * نرمال‌سازی شماره پلاک
     */
    private function normalizePlateNumber($plateNumber)
    {
        // حذف فاصله‌های اضافی
        $plateNumber = preg_replace('/\s+/', ' ', trim($plateNumber));

        // الگوی استاندارد پلاک ایرانی: XX XXX Y ZZ
        if (preg_match('/^(\d{1,2})\s*(\d{1,3})\s*([\x{600}-\x{6FF}])\s*(\d{1,2})$/u', $plateNumber, $matches)) {
            return $matches[1] . ' ' . $matches[2] . ' ' . $matches[3] . ' ' . $matches[4];
        }

        return $plateNumber; // بازگشت شماره اصلی در صورت عدم تطابق
    }

    /**
     * استانداردسازی نوع وسیله نقلیه
     */
    private function standardizeVehicleType($vehicleType)
    {
        $standardTypes = [
            'تریلی یخچال دار' => ['یخچال', 'یخچال دار', 'سردخانه'],
            'تریلی معمولی' => ['تریلی', 'تریلر', 'کامیون باری'],
            'کامیونت' => ['کامیونت', 'وانت', 'پیکان'],
            'کامیون' => ['کامیون', 'کامیون سنگین'],
            'کفی' => ['کفی', 'تخت'],
            'لبه' => ['لبه', 'بغل دار'],
            'چادری' => ['چادری', 'کانوپی'],
            'ترانزیت' => ['ترانزیت', 'ون'],
            'کانتینر 20 فوت' => ['20 فوت', 'کانتینر کوچک'],
            'کانتینر 40 فوت' => ['40 فوت', 'کانتینر بزرگ'],
            'تریلیر تک' => ['تریلیر', 'تک'],
            'خاور' => ['خاور'],
            '10چرخ' => ['10 چرخ', 'ده چرخ'],
            'وانت' => ['وانت', 'پیکاپ'],
            'نیسان' => ['نیسان'],
            'یخچالدر و کمپرسی' => ['یخچالدر', 'کمپرسی'],
            'کشنده تیغه' => ['کشنده', 'تیغه']
        ];

        $vehicleType = trim($vehicleType);

        foreach ($standardTypes as $standardType => $variations) {
            foreach ($variations as $variation) {
                if (strpos($vehicleType, $variation) !== false) {
                    return $standardType;
                }
            }
        }

        return $vehicleType; // بازگشت نوع اصلی در صورت عدم تطابق
    }
}
