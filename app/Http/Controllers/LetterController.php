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
use App\Models\Letter;
use App\Models\Transaction;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class LetterController extends Controller
{
    //
    public function typecreate(Request $request)
    {
        $data = $request->all();
        $rule = [
            'type' => 'required',
            'text' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        DB::beginTransaction();
        try {
            $subject = new Subject();

            $subject->name = $request->type;
            $subject->text = $request->text;
            $subject->save();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("danger", "خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success", "نوع با موفقیت ثبت شد");
    }
    public function typelist($id = null)
    {
        $subj = null;
        $subjects = Subject::orderBy('id', 'desc')->get();
        if ($id) {
            $subj = Subject::findOrFail($id);
        }
        return view('letter.typelist', compact('subjects', 'subj'));
    }
    public function delete($id)
    {
        $subject = Subject::findOrFail($id);
        DB::beginTransaction();
        try {
            $subject->delete();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("error", "خطایی در سرور رخ داده دوباره تلاش کنید");
        }
        return redirect()->back()->with("success", "نوع  با موفقیت حذف شد");

    }
    public function edit(Request $request, $id)
    {
        $data = $request->all();
        $rule = [
            'type' => 'required',
            'text' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $subject = Subject::findOrFail($id);
        $subject->name = $request->type;
        $subject->text = $request->text;
        DB::beginTransaction();
        try {
            $subject->save();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("danger", "خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect('letter/type/list')->with("success", "نوع با موفقیت ویرایش شد");
    }
    public function notverifiedlist()
    {
        $user = Auth::user();
        if (!$user->hasRole('admin|hamyar_admin')) {
            $factory = FactoryUser::where('user_id', $user->id)->first();
            // $letters = Letter::where('status', 0)->where('factory_id', $factory->factory_id)->orderBy('id','desc')->get();
            $letters = Letter::where('factory_id', $factory->factory_id)->orderBy('id','desc')->get();
        } else {
            // $letters = Letter::where('status', 0)->orderBy('id','desc')->get();
            $letters = Letter::orderBy('id','desc')->get();
        }
        foreach ($letters as $letter) {
            $letter->append(["jalalicreatedat", "jalaliupdatedat", "factoryname", "subjectname"]);
            if(!$letter->seener_id){
                $letter['seen']=null;
            }else {
                $seener = User::where('id', $letter->seener_id)->first();
                if ($seener)
                {
                    $letter['seen']=$seener->name . ' ' . $seener->family;
                }
                else{
                    $letter['seen']=null;

                }
            }

        }
        return view('letter.notverfiedList', compact('letters'));
    }
    public function create(Request $request)
    {
        if ($request->isMethod("get")) {
            $subjects = Subject::all();
            $subj=null;
            if($request->type)
            {
                $subj=Subject::findOrFail($request->type);
            }
            return view('letter.create', compact('subjects','subj'));
        } elseif ($request->isMethod("post")) {
            $data = $request->all();
            $rule = [
                'text' => 'required',
                'subject_id' => 'required',
                'kotaj' => 'required'

            ];
            $valid = Validator::make($data, $rule);
            if ($valid->fails())
                return redirect()->back()->withErrors($valid);
            $factory = Auth::user()->factory()->first();
            DB::beginTransaction();
            try {
                $letter = new Letter();
                $letter->text = $request->text;
                $letter->kotaj = $request->kotaj;
                $letter->subject = $request->subject_id;
                $letter->factory_id = $factory->id;
                $file = $request->file('upload');
                if ($file != null) {
                    $addr = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                    // $file->move('file/letter', $addr);


                    /*

                        try{

        $ftp = Storage::createFtpDriver([
            'driver'   => 'ftp',
            'host' => "dl.hamyartarkhis.com", // env('FTP_HOST'),
                'username' =>"hamyar",  //"dlhamya2", // env('FTP_USERNAME'),
                'password' =>'1234ManaReza4677@',//"xJ3p)FHt218.Yi",  // env('FTP_PASSWORD'),
                        'port'     => 21,
            'passive'  => false,
            'ignorePassiveAddress' => true,
        ]);

        // if connection is good then
        $ftp->put('public_html/file/letter/'.$addr, fopen($file, 'r+'));

    }
    catch (Exception $e){
        return 'Something went wrong with the connection ' . $e->getMessage();
    }

                        return "hj";

                        */

                    Storage::disk('ftp')->put('public_html/file/letter/'.$addr, fopen($file, 'r+'));

                    $letter->upload = $addr;
                }
                $letter->save();
                DB::commit();
            } catch (\Exception $exception) {
                DB::rollback();
                return redirect()->back()->with("danger", "خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
            }
            return redirect('/letter/notverified_list')->with("success", "درخواست با موفقیت ثبت شد");
        }
    }
    public function show($id)
    {
        $letter=Letter::findOrFail($id);

        if(!$letter->seener_id ){
            $user=Auth::user();
            if($user->hasRole('panelAdmin') || $user->hasRole('hamyar_admin')){
                $letter->seener_id=$user->id;
                $letter->save();
            }
        }

        $factory=Factory::find($letter->factory_id);
        $users = FactoryUser::where('factory_id', $factory->id)->pluck('user_id');
        $manager = User::whereHasRole('manager')->whereIn('id', $users)->first();

        $letter->append(["jalalicreatedat", "jalaliupdatedat", "factoryname", "subjectname"]);
//        return $letter;
        $path = asset('http://dl.hamyartarkhis.com/file/letter/answer');
        return view('letter.show', compact('letter', 'path','manager'));
    }

    public function accept(Request $request, $id)
    {
        $data = $request->all();
        $rule = [
//            'answer_upload' => 'required|file',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $letter = Letter::findOrFail($id);
        DB::beginTransaction();
        try {
            $letter->letter_id = $request->letter_id;
            $letter->penalty = $request->penalty;
            $letter->pardakht_id = $request->pardakht_id;
            $letter->vaziat = $request->vaziat;
            $letter->description = $request->description;
//            $letter->status = '1';
            $file = $request->file('answer_upload');
            if($file) {
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                // $file->move('file/letter/answer', $pathName . $file->getClientOriginalExtension());
                Storage::disk('ftp')->put('public_html/file/letter/answer/'.$pathName, fopen($file, 'r+'));

                $letter->answer_upload = "/" . $pathName . $file->getClientOriginalExtension();
            }
            $file2 = $request->file('jarime_upload');
            if($file2) {
                $pathName = Jalalian::now()->format('y_m_d_H_i_s') . '_' . rand(1000, 9999) . '.';
                // $file2->move('file/letter/answer', $pathName . $file2->getClientOriginalExtension());
                Storage::disk('ftp')->put('public_html/file/letter/answer/'.$pathName, fopen($file2, 'r+'));

                $letter->jarime_upload = "/" . $pathName . $file2->getClientOriginalExtension();
            }

            $letter->save();
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollback();
            return redirect()->back()->with("danger", "خطایی در سرور رخ داده است : " . $exception->getMessage())->withInput();
        }
        return redirect()->back()->with("success", "درخواست با موفقیت تائید شد");
    }

    public function finalAccept(Request $request, $id){
        $letter = Letter::findOrFail($id);
        $letter->status = '1';
        if(!$letter->secondary_id){
            $letter->secondary_id=Auth::user()->id;
        }
        $letter->save();
        return redirect()->back()->with("success", "درخواست با موفقیت تائید شد");

    }
    public function merge($id)
    {
//
        $letter=Letter::findOrFail($id);
        $factory=$letter->factory()->first();
        $users = FactoryUser::where('factory_id', $factory->id)->pluck('user_id');
        $manager = User::whereRoleIs('manager')->whereIn('id', $users)->first();

        if($manager->header_upload)
            $image=$manager->header_upload;
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();
//        $text = $section->addText('سلام');
//        $text = $section->addText('یشستنای یسشنت نشست شس ینی نتش سین');
        $phpWord->addFontStyle('r2Style', array('bold'=>false, 'italic'=>false, 'size'=>14 ,'name'=>'B Nazanin'));
        $phpWord->addParagraphStyle('p2Style', array('align'=>'right', 'spaceAfter'=>100));

        $text = $section->addText($letter->text,'r2Style', 'p2Style');
//        $text = $section->addText($letter->text,array('name'=>'B Nazanin','size' => 20,'bold' => true));

        $header = $section->addHeader();
        if($manager->header_upload) {
            $header->addWatermark(asset('/file/user/header/'.$image),
                array(
                    'width' => 596,
                    'marginTop' => -36,
                    'marginLeft' => -100,
                    'posHorizontal' => 'absolute',
                    'posVertical' => 'absolute',
                ));
        }
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $name=$factory->name."_".$letter->id."_".Jalalian::now()->format('y_m_d_H_i_s');
        $objWriter->save($name.'.docx');
//        return 'sa';
        return response()->download($name.'.docx')->deleteFileAfterSend(true);
    }
}
