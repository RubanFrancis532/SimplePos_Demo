<?php

namespace App\Http\Requests\Admin\Api\Redeem;

use App\Models\Admin\Customer\Customer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RedeempointsendotpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $customer = Customer::where('phone', request('phone'))->first();
        return [
            'grandtotal' => 'bail|required|numeric',
            'redeem' => 'bail|required|lte:grandtotal' . $customer ? '|lte:' . $customer->credit_point : '',
            'phone' => 'bail|required|digits:10',
        ];
    }

    public function messages()
    {
        return [
            'redeem.required' => 'Enter Redeem point',
            'redeem.lte' => 'Redeem point Exceeds limit',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->error(['Validation Error.', $validator->errors()], 404)
        );
    }
}
