<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProfileRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone' => 'required|string |max:10',
            'adress' => 'nullable|string',
            'date_of_birth ' => 'nullable|date',
            'bio' => 'nullable|text|max:20',
            'image'=>'required | image | mimes:png,jpg,jpeg,gif | max:3096'
        ];
    }
}
