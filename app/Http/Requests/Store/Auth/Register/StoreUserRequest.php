<?php

namespace App\Http\Requests\Store\Auth\Register;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'login' => 'required|string',
            'email' => 'required|string|email:rfc,dns',
            'phone' => 'required|string|min:11|max:11',
            'password' => 'required|string',
        ];
    }
}
