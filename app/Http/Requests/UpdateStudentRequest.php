<?php

namespace App\Http\Requests;

use App\Rules\EmailHasLetter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255', 'regex:/^[\pL ]+$/u'],
            'email'         => [
                'required',
                'email',
                'max:255',
                new EmailHasLetter(),
                Rule::unique('students', 'email')
                    ->ignore($this->route('student')),
            ],
            'phone'         => ['required', 'string', 'max:10', 'regex:/^[0-9]{1,10}$/'],
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
