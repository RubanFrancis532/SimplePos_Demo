<?php

namespace App\Http\Requests\Admin\Api\Sale;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AdminupdateordertransactionidApiRequest extends FormRequest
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
        return [
            'sale_uuid' => 'bail|required|string|max:70',
            'transaction_id' => 'bail|required|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'transaction_id.required' => 'Enter transaction id',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->error(['Validation Error.', $validator->errors()->first()], 404)
        );
    }
}
