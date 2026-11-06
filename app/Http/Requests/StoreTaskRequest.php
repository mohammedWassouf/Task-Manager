<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreTaskRequest extends FormRequest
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
            //'user_id'=>'required | exists:users,id',
            'title' => 'required |string|max:100',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high'
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'user_id.required'=>'no user to link with',
             'user_id.exists'=>'did not find user',
            'title.required' => 'title is required !',
            'title.string' => 'title must be a string !',
            'title.max' => 'title can\'t be more than 100 characters !',

            'description.string' => 'description must be a string !',

            'priority.reqired' => 'priority is required !'


        ];
    }
}
