<?php

namespace App\Http\Requests\Admin\Api\Sale;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SalecancelApiRequest extends FormRequest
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
            'salecancelmaster_uuid' => 'bail|required|string|max:70',
            'cancelnote' => 'required|string|min:3|max:255',
            'password' => 'required|min:8',
        ];
    }

    public function messages()
    {
        return [
            'salecancelmaster_uuid.required' => 'Select a Cancel Reason',
            'cancelnote.required' => 'Enter Cancel Note',
            'cancelnote.min' => 'Cancel Note must be minimum 3 characters',
            'cancelnote.max' => 'Cancel Note should not exceed 255 characters',
            'password.min' => 'Password must be minimum 3 characters',
            'password.required' => 'Enter Password',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->error(['Validation Error.', $validator->errors()->first()], 404)
        );
    }
}
