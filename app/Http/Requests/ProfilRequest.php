<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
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
        $user = $this->route('user');

        return [
            'nama'  => 'nullable|string',
            'nip' => [
                'nullable',
                'string',
                Rule::unique('users', 'nip')->ignore(optional($user)->id),
            ],
            'password' => 'nullable|string|confirmed'
        ];
    }

    public function messages(){
        return [
            'password.confirmed' => 'Kata sandi tidak sama'
        ];
    }
}
