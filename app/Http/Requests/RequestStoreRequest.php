<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use function PHPUnit\Framework\isNull;

class RequestStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'is_yazd' =>['required'],
            'is_plomp' =>['required'],
            'packing.*.desc' => ['required'],
            'packing.*.grade' => ['required'],
            // 'packing.*.havale' => ['required'],
            'packing.*.height' => ['required'],
            'packing.*.width' => ['required'],
            'packing.*.qtyofpallet' => ['required'],
            'packing.*.qtyofcartons' => ['required'],
            'packing.*.qtyoftiles' => ['required'],
            'packing.*.weightofcarton' => ['required'],
            'packing.*.sqmeterincarton' => ['required'],
            'packing.*.cartons' => ['required'],
            'packing.*.qtysqm' => ['required'],
            'packing.*.unitprice' => ['required'],
            'packing.*.totalprice' => ['required'],
            'packing.*.netweight' => ['required'],
            'packing.*.grossweight' => ['required'],
            // 'rider.*.transit' => ['required'],
            'rider.*.code' => ['required', 'min_digits:10', 'max_digits:10'],
            'rider.*.name' => ['required'],
            'rider.*.mobile' => ['required', 'min_digits:11', 'max_digits:11'],
            'rider.*.carnum1' => ['nullable', 'min_digits:2', 'max_digits:2'],
            'rider.*.carnum3' => ['nullable', 'min_digits:3', 'max_digits:3'],
            'rider.*.carnum4' => ['nullable', 'min_digits:2', 'max_digits:2'],
            'rider.*.typecar' => ['required'],
            'rider.*.qtyofpallet' => ['required'],
            'rider.*.baskolnullweight' => ['required'],
            'rider.*.baskolfullweight' => ['required'],
            'rider.*.baskol_upload' => ['nullable', 'file'],
            'country' => ['required'],
            'border' => ['required'],
            'tarkhis_id' => ['required'],
            // 'factor_upload' => ['required'],
            'requester_rec_name' => ['required'],
            'requester_rec_mobile' => ['required'],
        ];
        if ($this->has('old')) {
            $rules['factor_upload'] = 'nullable';
        } else {
            $rules['factor_upload'] = 'nullable';
        }
        if ($this->has('rider.*.id')) {
            $rules['rider.*.baskol_upload'] = 'nullable';
        } else {
            $rules['rider.*.baskol_upload'] = 'nullable';
        }
        return $rules;
    }
    protected function withValidator($validator)
    {
        $validator->after(function ($validator) {
            foreach ($this->input('rider', []) as $index => $item) {
                if (isset($item['carnum2'])) {
                } elseif (isset($item['carnumber'])) {
                } else {
                    $validator->errors()->add("rider.$index.carnum2", 'Car number must be at least 5000.');
                }
            }
        });
    }
    public function messages()
    {
        return [
            'is_yazd' => 'لطفا یک گزینه را انتخاب کنید',
            'is_plomp' => 'لطفا یک گزینه را انتخاب کنید',
            'packing.*.desc.required' => 'شرح کالا الزامی است',
            'packing.*.grade.required' => 'درجه کالا الزامی است',
            'packing.*.havale.required' => 'حواله کالا الزامی است',
            'packing.*.height.required' => 'طول کالا الزامی است',
            'packing.*.width.required' => 'عرض کالا الزامی است',
            'packing.*.qtyofpallet.required' => 'تعداد پالت ها الزامی است',
            'packing.*.qtyofcartons.required' => 'این فیلد الزامی است',
            'packing.*.qtyoftiles.required' => 'این فیلد الزامی است',
            'packing.*.weightofcarton.required' => 'این فیلد الزامی است',
            'packing.*.sqmeterincarton.required' => 'این فیلد الزامی است',
            'packing.*.cartons.required' => 'این فیلد الزامی است',
            'packing.*.qtysqm.required' => 'این فیلد الزامی است',
            'packing.*.unitprice.required' => 'این فیلد الزامی است',
            'packing.*.totalprice.required' => 'این فیلد الزامی است',
            'packing.*.netweight.required' => 'این فیلد الزامی است',
            'packing.*.grossweight.required' => 'این فیلد الزامی است',
            'rider.*.transit.required' => 'این فیلد الزامی است',
            'rider.*.code.required' => 'این فیلد الزامی است',
            'rider.*.code.min_digits' => 'کد ملی را به درستی وارد کنید',
            'rider.*.code.max_digits' => 'کد ملی را به درستی وارد کنید',
            'rider.*.name.required' => 'این فیلد الزامی است',
            'rider.*.mobile.required' => 'این فیلد الزامی است',
            'rider.*.mobile.min_digits' => 'شماره موبایل را به درستی وارد کنید',
            'rider.*.mobile.max_digits' => 'شماره موبایل را به درستی وارد کنید',
            'rider.*.typecar.required' => 'این فیلد الزامی است',
            'rider.*.qtyofpallet.required' => 'این فیلد الزامی است',
            'rider.*.baskolnullweight.required' => 'این فیلد الزامی است',
            'rider.*.baskolfullweight.required' => 'این فیلد الزامی است',
            'rider.*.baskol_upload.required' => 'این فیلد الزامی است',
            'country.required' => 'این فیلد الزامی است',
            'border.required' => 'این فیلد الزامی است',
            'tarkhis_id.required' => 'این فیلد الزامی است',
            'factor_upload.required' => 'این فیلد الزامی است',
            'requester_rec_name.required' => 'این فیلد الزامی است',
            'requester_rec_mobile.required' => 'این فیلد الزامی است',
        ];
    }
}
