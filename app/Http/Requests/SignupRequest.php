<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class SignupRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ["required", "confirmed"],
        ];
    }

    public function messages()
    {
        // add no9ta
        return [
            "name" => "finahiya smiya al kalb",
            "email" => "wach ana 3andi lkhayriya hna",
            "password" => "wach hada modpass wla achno ?",
            "password.confirmed" => "wach mkalkh, wla 7mar ?",
        ];
    }

    protected function passedValidation()
    {
        $this->merge(
            [
                "password" => Hash::make($this->password)
            ],
        );
    }
}
