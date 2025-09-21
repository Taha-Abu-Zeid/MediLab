<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $password = request()->isMethod('put') ? 'nullable' : 'required';
        return [
            //
            'name' => 'required|min:4|max:255',
            'email' => 'required|min:4|max:255|email',
            'password' => "{$password}|min:4|max:255|confirmed",
        ];
    }
    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('admin.username'),
            'email' => __('admin.email'),
            'password' => __('admin.password'),

        ];
    }
}
