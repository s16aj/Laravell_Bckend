<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuccessRateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow during testing; replace with proper authorization later.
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
            
            'schoolID' => ['required', 'exists:schools,id'],
            'gradeID' => ['required', 'exists:grades,id'],
            'allStudents' => ['required', 'integer', 'min:0'],
            'AStudents' => ['required', 'integer'],
            'BStudents' => ['required', 'integer'],
            'CStudents' => ['required', 'integer'],
            'DStudents' => ['required', 'integer'],

        ];
    }
}
