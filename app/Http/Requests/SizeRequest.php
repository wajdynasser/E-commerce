<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class SizeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $sizeId = $this->route('size') ? $this->route('size')->id : null;

        return [
            'name' => 'required|string|max:255|unique:sizes,name,' . $sizeId,
            'measurement_type' => 'required|in:basic,width,height,width_height',
            'width' => 'nullable|numeric|required_if:measurement_type,width|required_if:measurement_type,width_height',
            'height' => 'nullable|numeric|required_if:measurement_type,height|required_if:measurement_type,width_height',
        ];
    }

    public function messages()
    {
        return [
            'width.required_if' => 'حقل العرض مطلوب عند اختيار نوع القياس عرض أو عرض وطول.',
            'height.required_if' => 'حقل الطول مطلوب عند اختيار نوع القياس طول أو عرض وطول.',
        ];
    }
}
