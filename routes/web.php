<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorderController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardMessageController;
use App\Http\Controllers\FactoryController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\JarimeController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportRequestController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/login2', [AuthController::class, 'login'])->name('login');
Route::get('/test', [AuthController::class, 'smsme'])->name('smsme');
Route::get('/getfactory', function () {
    return Auth::user()->Factory()->first()->id;
});

Route::get('/login', [AuthController::class, 'login2']);
Route::post('/login-post', [AuthController::class, 'newLogin']);
Route::get('/password/{id}', [AuthController::class, 'OneTimePassword']);
Route::post('/check-code/{id}', [AuthController::class, 'checkCode']);
Route::group(['middleware' => ['role:admin|manager|commerce|financial|export|tolidi|hamyar_admin']], function () {
    Route::middleware('badge')->group(function () {
        Route::group(['middleware' => 'auth'], function () {
            Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index')->middleware('badge');
            Route::get('/chart', [DashboardController::class, 'chart'])->name('dashboard.chart')->middleware('badge');
            Route::get('/cal', [DashboardController::class, 'cal'])->name('dashboard.cal')->middleware('badge');
            Route::get('/download', [DashboardController::class, 'downloadFile']);

            Route::get('/request/list/NotVerified', [DashboardController::class, 'requestNotVerifiedList'])->name('request.list_not_verified')->middleware('auth');
            Route::get('/request/list/{new?}', [DashboardController::class, 'requestVerifiedList'])->name('request.list_verified')->middleware('badge');
            Route::get('/request/show/{id}', [DashboardController::class, 'requestShow'])->name('request.show');


            Route::get('/request/{id}/verify', [DashboardController::class, 'requestVerified'])->name('request.verified_req')->middleware('badge');
            Route::post('/request/verify/store', [DashboardController::class, 'requestVerifiedStore'])->name('request.verified_reqstore');
            Route::get('/request/pack/delete/{id}', [DashboardController::class, 'packdelete']);
            Route::get('/request/rider/delete/{id}', [DashboardController::class, 'riderdelete']);
            Route::get('/request/{id}/verified', [AuthController::class, 'requestVerify'])->name('request.verify')->middleware('badge');
            Route::get('/request/{id}/resend', [DashboardController::class, 'requestResend'])->name('request.resend')->middleware('badge');
            Route::post('/request/add/tarkhis', [UserController::class, 'addTarkhiskar']);
            Route::post('/request/add/tarkhisupdate', [userController::class, 'updateTarkhiskar']);
            Route::post('/request/add/checkmobile', [AuthController::class, 'checkmobile']);
            Route::post('/request/tarkhiskars/{id}', [UserController::class, 'tarkhiskars']);
            
            Route::get('/charge/organ', [Controller::class , 'charge'])->name('charge');
            Route::post('/charge/organ', [Controller::class , 'charge_post'])->name('charge_post');
        });
    });
});
/*Request Pages*/
//Route::group(['middleware' => ['role:manager|commerce|export']], function () {
Route::get('/request/create', [DashboardController::class, 'requestCreate'])->name('request.create')->middleware('badge');
Route::post('/request/store', [DashboardController::class, 'requestStore'])->name('request.store');
Route::get('/request/driver/search', [UserController::class, 'searchForDriver']);
Route::get('/request/borders', [UserController::class, 'searchForBorder']);
Route::get('/request/searchFortarkhis', [UserController::class, 'searchFortarkhis'])->name('searchFortarkhis');
Route::post('/request/searchFortarkhis', [UserController::class, 'searchFortarkhisSave']);
Route::get('/request/tarkhiskarha/{id}', [UserController::class, 'tarkhiskars']);
Route::get('/request/cancel/{id}', [DashboardController::class, 'cancel_request']);
Route::get('/request/accept/cancel/{id}', [DashboardController::class, 'accept_admin_decline']);
Route::post('/request/resend/{id}', [DashboardController::class, 'resendRequest']);
Route::get('/invoice', [DashboardController::class, 'invoicePage'])->name('invoice.page')->middleware('badge');
Route::get('/invoice/{id}', [DashboardController::class, 'searchForInvoice'])->name('invoice')->middleware('badge');


Route::post('/packing/store', [ExportRequestController::class , 'storeFoolad'])->name('packing.store');
Route::get('/packing/list', [ExportRequestController::class , 'list']);
Route::post('/export-requests', [ExportRequestController::class, 'store'])->name('export-requests.store');
Route::post('/export-requests/store', [ExportRequestController::class, 'req_store'])->name('export-requests.store.one');
Route::delete('/export-requests/packings/delete/{id}', [ExportRequestController::class, 'destroyPacking'])->name('packings.destroy');
Route::delete('/export-requests/drivers/delete/{id}', [ExportRequestController::class, 'destroyDriver'])->name('drivers.destroy');
// Route::post('/export-requests/packings/{id}', [ExportRequestController::class, 'req_packings'])->name('export-requests.packings');
// Route::post('/export-requests/drivers/{id}', [ExportRequestController::class, 'req_drivers'])->name('export-requests.drivers');
// Route‌های جدید
Route::post('/export-requests/packings/{id}', [ExportRequestController::class, 'req_packings']);
Route::put('/export-requests/packings/{id}', [ExportRequestController::class, 'updatePacking']);
Route::post('/export-requests/drivers/{id}', [ExportRequestController::class, 'req_drivers']);
Route::put('/export-requests/drivers/{id}', [ExportRequestController::class, 'updateDriver']);
Route::get('/export-requests/{id}/packings', [ExportRequestController::class, 'getPackings'])->name('export-requests.packings');
Route::get('/export-requests/{id}/drivers', [ExportRequestController::class, 'getDrivers'])->name('export-requests.drivers');
Route::post('/export-requests/send', [ExportRequestController::class, 'send'])->name('export-requests.send');





// OCR request store
Route::get('/request/OCR/index', [RequestController::class, 'index'])->name('request.OCR.index')->middleware('badge');
Route::post('/request/OCR/output',[RequestController::class,'output'])->name('request.OCR.output');
//});



Route::get('/firetest', [DashboardController::class, 'firetest']);
Route::post('/sendTokenToServer', [AuthController::class, 'sendTokenToServer']);
// login
// Route::group(['middleware' => 'checklogin'], function () {
Route::get('/register', [AuthController::class, 'registerForm'])->name('registerForm');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/last-login', [AuthController::class, 'loginPage']);
Route::post('/register/show/inputs', [AuthController::class, '+'])->name('register.showinputs');
Route::post('/last-login', [AuthController::class, 'login']);

// });


//CHAT
Route::get('/chat', [ChatController::class, 'index']);
Route::get('/get-chats', [ChatController::class, 'getChats']);
Route::post('/send-message', [ChatController::class, 'sendMessage']);
Route::get('/get-messages/{chat_id?}', [ChatController::class, 'getMessages']);
Route::get('/contacts', [ChatController::class, 'getContacts']);
Route::post("/start-chat", [ChatController::class, 'startChat']);
Route::post('/remove-message', [ChatController::class, 'removeMessage']);
//

Route::get('/statistics', [AdminController::class, 'getStatistics'])->middleware('badge');
Route::post('/statistics', [AdminController::class, 'statistics'])->middleware('badge');

//    Route::post('/checkPlayerId','PanelController@checkPlayerId');
Route::group(['middleware' => ['role:hamyar_admin']], function () {
    Route::get('/drivers-export', [UserController::class, 'driversExport'])->name('drivers')->middleware('badge');
});
/*Factory Pages*/
Route::group(['middleware' => ['role:admin|hamyar_admin']], function () {
    Route::get('/factory/list', [FactoryController::class, 'factoryList'])->name('factory.list')->middleware('badge');
    Route::post('/factory/status', [FactoryController::class, 'factoryCStatus'])->name('factory.cstatus');
    Route::get('/profile/{id}', [FactoryController::class, 'factory_profile'])->middleware('badge');
    Route::get('/profile/{id}/wallet', [WalletController::class, 'factoryWallet'])->middleware('badge');
    Route::get('/factory/new',[FactoryController::class,'new'])->middleware('badge')->name('factory.new');
    Route::post('/factory/store', [FactoryController::class, 'store'])->name('factory.store');
    Route::get('/factory/edit/{id}', [FactoryController::class, 'edit'])->middleware('badge');
    Route::post('/factory/edit/{id}', [FactoryController::class, 'postEdit'])->middleware('badge');
    Route::get('/factory/delete/{id}', [FactoryController::class, 'delete'])->middleware('badge');
});


Route::group(['middleware' => ['role:hamyar_admin', 'auth']], function () {
    Route::get('/hamyar/statistics', [AdminController::class, 'hamyarStatisticsPage'])->name('hamyar.statistics')->middleware('badge');
    Route::get('/hamyar/statistics/{id}', [AdminController::class, 'hamyarStatisticsResult'])->middleware('auth');
});
Route::group(['middleware' => ['role:hamyar_admin|admin', 'auth']], function () {
    Route::get('/morakhasi', [DashboardController::class, 'morakhasi'])->name('morakhasi')->middleware('badge');
    Route::post('/morakhasi', [DashboardController::class, 'morakhasiPost'])->name('morakhasi.post')->middleware('badge');
    Route::get('/morakhasi/accept/{id}', [DashboardController::class, 'morakhasiAccept'])->name('morakhasi.accept')->middleware('badge');
    Route::get('/morakhasi/reject/{id}', [DashboardController::class, 'morakhasiReject'])->name('morakhasi.reject')->middleware('badge');
});


// /*User Pages*/
Route::group(['middleware' => ['role:admin|manager|hamyar_admin']], function () {
    Route::get('/user/list', [UserController::class, 'userList'])->name('user.list');
    //        Route::get('/user/edit/{id}',[UserController::class,'editUserForm'])->name('user.edit.form')->middleware('badge');
    Route::get('/user/edit/{id}', [UserController::class, 'editUser'])->name('user.edit');
    Route::post('/user/store/{id?}', [UserController::class, 'userStore'])->name('user.store');
    Route::post('/user/status', [UserController::class, 'userCStatus'])->name('user.cstatus');
});
Route::group(['middleware' => ['role:manager|commerce|export']], function () {

    Route::get('/user/create', [UserController::class, 'userCreate'])->name('user.create');
    //    baresiiiii shavad
    Route::post('/user/show/inputs', [UserController::class, 'userSelectInputs'])->name('user.showinputs');
    //    ==================


    Route::get('/profile', [AuthController::class, 'getProfile'])->middleware('badge');
    Route::post('/profile', [AuthController::class, 'changeProfile']);
    Route::post('/token', [AuthController::class, 'getToken']);
});
Route::get('/payment/callback/{price}', [WalletController::class, 'callback'])->name('payment.callback');
Route::group(['prefix' => 'wallet', 'middleware' => ['role:admin|hamyar_admin|financial|manager|export']], function () {
    Route::get('list', [WalletController::class, 'getTransactions'])->name('wallet.list')->middleware('badge');
    Route::get('download/{id}', [WalletController::class, 'download'])->name('wallet.download')->middleware('badge');
    Route::get('list-input', [WalletController::class, 'getTransactionsInput'])->name('wallet.list.input')->middleware('badge');
    Route::get('list-output', [WalletController::class, 'getTransactionsOutput'])->name('wallet.list.output')->middleware('badge');
    Route::get('list-full', [WalletController::class, 'getTransactionsFactories'])->name('wallet.list.full')->middleware('badge');

    Route::get('charge', [WalletController::class, 'getChargeWallet'])->name('wallet.charge')->middleware('badge');
    Route::post('charge', [WalletController::class, 'postChargeWallet'])->middleware('badge');
    Route::post('code', [WalletController::class, 'code'])->middleware('badge');
});
Route::group(['prefix' => 'financial', 'middleware' => ['role:admin|hamyar_admin|financial|manager']], function () {
    Route::get('turnover/{id?}', [DashboardController::class, 'turnover'])->name('financial.turnover')->middleware('badge');
    Route::any('payment', [WalletController::class, 'payment'])->name('financial.payment')->middleware('badge', 'role:financial|manager');
    Route::get('report', [WalletController::class, 'financialReport'])->name('financial.report')->middleware('badge');
    Route::post('fee', [DashboardController::class, 'updateFee']);
});
Route::group(['prefix' => '/source'], function () {
    Route::get('/create', [SourceController::class, 'create'])->middleware('badge');
    Route::get('/show/{id}', [SourceController::class, 'show'])->middleware('badge');
    Route::get('/notverified_list', [SourceController::class, 'notverifiedList'])->middleware('badge');
    Route::get('/verified_list', [SourceController::class, 'verifiedList'])->middleware('badge');
    Route::post('/create', [SourceController::class, 'createPost']);
    Route::post('/recreate/{id}', [SourceController::class, 'recreatePost']);
    Route::post('/accept/{id}/{status}', [SourceController::class, 'accept']);
});

Route::get('request/{id}/excel', [DashboardController::class, 'downloadExcel']);
Route::get('baskol/{id}/{i}', [DashboardController::class, 'Baskol']);

Route::get('invoice/{id}/excel', [DashboardController::class, 'downloadInvoice']);
//import
Route::group(['prefix' => '/import', 'middleware' => ['badge']], function () {
    Route::get('/create', [ImportController::class, 'importCreate'])->name('import.create');
    Route::post('/store', [ImportController::class, 'importStore'])->name('import.store');
    Route::get('/list', [ImportController::class, 'importsList'])->name('import.list');
    Route::get('/list-verified', [ImportController::class, 'importsVrtifiedList'])->name('import.list_verified');
    Route::get('/show/{id}', [ImportController::class, 'importShow'])->name('import.show');
    Route::any('/edit/{id}', [ImportController::class, 'importEdit'])->name('import.edit');
    Route::post('/driver/{id}', [ImportController::class, 'importDriver'])->name('import.driver');
    Route::post('/message/{id}', [ImportController::class, 'sendMessage'])->name('import.message.send');
    Route::post('/optional/{id}', [ImportController::class, 'sendOptional'])->name('import.optional.send');
    Route::post('/confirm/{id}', [ImportController::class, 'confirm'])->name('import.confirm');
});

//letter
Route::group(['prefix' => '/letter', 'middleware' => ['badge']], function () {
    Route::any('/type/create', [LetterController::class, 'typecreate']);
    Route::any('/type/list/{id?}', [LetterController::class, 'typelist']);
    Route::any('/type/delete/{id}', [LetterController::class, 'deletev']);
    Route::any('/type/edit/{id}', [LetterController::class, 'edit']);

    Route::get('/notverified_list', [LetterController::class, 'notverifiedlist']);
    Route::any('/create', [LetterController::class, 'create']);
    Route::get('/show/{id}', [LetterController::class, 'show']);
    Route::post('/accept/{id}', [LetterController::class, 'accept']);
    Route::get('/final-accept/{id}', [LetterController::class, 'finalAccept']);
    Route::get('/merge/{id}', [LetterController::class, 'merge']);
});
//fee
Route::group(['prefix' => '/fee', 'middleware' => ['badge']], function () {
    Route::get('/{id}', [FeeController::class, 'list']);
    Route::post('/create/{id}', [FeeController::class, 'create']);
    Route::get('/delete/{id}', [FeeController::class, 'delete']);
});

//Inspection
Route::group(['prefix' => '/inspection', 'middleware' => ['badge']], function () {
    Route::get('/notverified_list', [InspectionController::class, 'notverifiedlist']);
    Route::get('/verified_list', [InspectionController::class, 'verifiedlist']);
    Route::any('/create', [InspectionController::class, 'create']);
    Route::get('/show/{id}', [InspectionController::class, 'show']);
    Route::post('/accept/{id}', [InspectionController::class, 'accept']);
});
//message dashboard
Route::group(['prefix' => '/message', 'middleware' => ['role:hamyar_admin']], function () {
    Route::any('/create', [DashboardMessageController::class, 'create'])->middleware('badge');
    Route::get('/list', [DashboardMessageController::class, 'all'])->middleware('badge');
    Route::get('/delete/{id}', [DashboardMessageController::class, 'delete'])->middleware('badge');
});
//jarime dashboard
Route::group(['prefix' => '/jarime'], function () {
    Route::get('/', [JarimeController::class, 'all'])->middleware('badge')->name('jarime');
    Route::post('/create', [JarimeController::class, 'create'])->middleware('badge');
});

Route::group(['middleware' => ['role:admin|manager|commerce|financial|export|tolidi|hamyar_admin']], function () {


    //    Route::group(['prefix' => '/border'], function () {
    // Route::group(['prefix' => '/border'], function () {
    Route::group(['middleware' => 'auth'], function () {
        Route::get('/border', [BorderController::class, 'list'])->name('border.list');
        Route::get('/border/edit/{id}', [BorderController::class, 'edit'])->middleware('badge');
        Route::post('border/edit/{id}', [BorderController::class, 'postEdit'])->middleware('badge');
        //        Route::get('/', 'BorderController@list');
        Route::post('border/add/{id}', [BorderController::class, 'add'])->middleware('badge');
        Route::post('border/country', [BorderController::class, 'country'])->middleware('badge');
    });
});
