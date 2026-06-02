<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Border;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;

;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BorderController extends Controller
{
    //
    public function list()
    {
        // return Auth::user();
        $countries=Country::all();
        foreach ($countries as $country)
        {
            $country['borders']=Border::where('country_id',$country->id)->get();
        }
//        return $countries;
        return view('border.list',compact('countries'));
    }
    public function edit(Request $request,$id)
    {
        $border = Border::where('id' , $id)->firstOrFail();

        return view('border.edit_border' , compact('border'));
    }

    public function postEdit(Request $request , $id){

        $data = $request->all();
        $rule = [
            'name' => 'required',
            'price' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);

        $border = Border::where('id' , $id)->firstOrFail();
        $border->name=$request->name;
        $border->price=$request->price;
        $border->save();


        return redirect('/border')->with('success', 'مرز با موفقیت ویرایش شد');

    }

    public function country(Request $request)
    {
        $data = $request->all();
        $rule = [
            'name' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $country=new Country();
        $country->name=$request->name;
        $country->save();
        return redirect('/border');
    }
    public function add(Request $request,$id)
    {
        $data = $request->all();
        $rule = [
            'name' => 'required',
            'price' => 'required',
        ];
        $valid = Validator::make($data, $rule);
        if ($valid->fails())
            return redirect()->back()->withErrors($valid);
        $border=new Border();
        $border->name=$request->name;
        $border->price=$request->price;
        $border->country_id=$id;
        $border->save();
        return redirect()->back();
        return $id;
    }

}
