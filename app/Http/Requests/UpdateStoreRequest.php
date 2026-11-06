<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreRequest extends FormRequest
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
            'title' => 'sometimes|required |string|max:100',
            'description' => 'sometimes|nullable|string',
            'priority' => 'sometimes|required|integer|min:1|max:5'
        ];
    }



    public function messages()
    {
        return [
            'title.required' => 'title is required !',
            'title.string' => 'title must be a string !',
            'title.max' => 'title can\'t be more than 100 characters !',

            'description.string' => 'description must be a string !',

            'priority.reqired' => 'priority is required !',
            'priority.integer' => 'priority must be a number bih ahh niga !',
            'priority.min' => 'priority  can\'t be less than 1 !',
            'priority.max' => 'prioritycan\'t be more than 5 !',
        ];
    }
}
