<?php

namespace App\Http\Requests;

use App\Rules\EmailHasLetter;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255', 'regex:/^[\pL ]+$/u'],
            'email'         => ['required', 'email', 'max:255', 'unique:students,email', new EmailHasLetter()],
            'phone'         => ['required', 'string', 'max:10', 'regex:/^[0-9]{1,10}$/'],
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
