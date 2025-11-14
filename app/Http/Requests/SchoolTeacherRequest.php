<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SchoolTeacherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow during development/testing; replace with proper authorization logic later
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
            //'schoolID' => ['required', 'exists:schools,id'],
            'teacherID' => ['required', 'exists:teachers,id'],
            'gradeID' => ['required', 'exists:grades,id'],
            'year' => ['required'],
        ];
    }
}
